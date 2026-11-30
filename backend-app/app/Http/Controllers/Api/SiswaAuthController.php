<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class SiswaAuthController extends Controller
{
    private function buildFotoUrl(?string $fotoProfil): string
    {
        if (empty($fotoProfil)) {
            return asset('uploads/siswa/default.png');
        }

        if (str_starts_with($fotoProfil, 'http://') || str_starts_with($fotoProfil, 'https://')) {
            return $fotoProfil;
        }

        $cleanPath = ltrim($fotoProfil, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            return asset($cleanPath);
        }

        return asset('storage/' . $cleanPath);
    }

    /**
     * REGISTER SISWA
     */
    public function register(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:150',
            'nisn'          => 'required|string|unique:siswa,nisn',
            'email'         => 'nullable|email|unique:siswa,email',
            'password'      => 'required|string|min:8',
            'kelas_id'      => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat'        => 'nullable|string',
            'nomor_telepon' => 'nullable|string|max:15',
        ]);

        $defaultFoto = 'uploads/siswa/default.png';

        $siswa = Siswa::create([
            'nama'          => $request->nama,
            'nisn'          => $request->nisn,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'kelas_id'      => $request->kelas_id,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
            'foto_profil'   => $defaultFoto,
        ]);

        $siswa->load('kelas');

        return response()->json([
            'success' => true,
            'message' => 'Siswa berhasil didaftarkan',
            'data'    => $siswa,
        ], 201);
    }

    /**
     * LOGIN SISWA
     */
    public function login(Request $request)
    {
        $request->validate([
            'nisn'     => 'required|string',
            'password' => 'required|string',
        ]);

        $siswa = Siswa::with('kelas')->where('nisn', $request->nisn)->first();

        if (!$siswa || !Hash::check($request->password, $siswa->password)) {
            return response()->json([
                'success' => false,
                'message' => 'NISN atau Password salah.',
            ], 401);
        }

        $fotoUrl = $this->buildFotoUrl($siswa->foto_profil);
        $token   = $siswa->createToken('authToken')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data'    => [
                'siswa' => [
                    'id'            => $siswa->id,
                    'nama'          => $siswa->nama,
                    'nisn'          => $siswa->nisn,
                    'email'         => $siswa->email,
                    'kelas_id'      => $siswa->kelas_id,
                    'kelas'         => $siswa->kelas?->nama_kelas,
                    'tingkat'       => $siswa->kelas?->tingkat,
                    'jenis_kelamin' => $siswa->jenis_kelamin,
                    'alamat'        => $siswa->alamat,
                    'nomor_telepon' => $siswa->nomor_telepon,
                    'foto'          => $fotoUrl,
                ],
                'token'      => $token,
                'token_type' => 'Bearer',
            ],
        ]);
    }

    /**
     * CHANGE PASSWORD
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'nisn'         => 'required|string',
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6|different:old_password',
        ]);

        $siswa = Siswa::where('nisn', $request->nisn)->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak ditemukan',
            ], 404);
        }

        if (!Hash::check($request->old_password, $siswa->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama salah',
            ], 400);
        }

        $siswa->password = Hash::make($request->new_password);
        $siswa->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui',
        ]);
    }

    /**
     * UPDATE EMAIL
     */
    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:siswa,email',
            'nisn'  => 'required',
        ]);

        $siswa = Siswa::where('nisn', $request->nisn)->first();

        if (!$siswa) {
            return response()->json(['message' => 'Siswa tidak ditemukan'], 404);
        }

        $siswa->update(['email' => $request->email]);

        return response()->json([
            'message' => 'Email berhasil diperbarui',
            'email'   => $siswa->email,
        ]);
    }

    /**
     * DETAIL USER LOGIN
     */
    public function user(Request $request)
    {
        $siswa = $request->user();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak terautentikasi.',
            ], 401);
        }

        $siswa->load('kelas');
        $fotoUrl = $this->buildFotoUrl($siswa->foto_profil);

        return response()->json([
            'success' => true,
            'message' => 'Data profil berhasil diambil.',
            'data'    => [
                'id'            => $siswa->id,
                'nama'          => $siswa->nama,
                'nisn'          => $siswa->nisn,
                'email'         => $siswa->email,
                'kelas_id'      => $siswa->kelas_id,
                'kelas'         => $siswa->kelas?->nama_kelas,
                'nama_kelas'    => $siswa->kelas?->nama_kelas,
                'tingkat'       => $siswa->kelas?->tingkat,
                'jenis_kelamin' => $siswa->jenis_kelamin,
                'nomor_telepon' => $siswa->nomor_telepon,
                'alamat'        => $siswa->alamat,
                'foto'          => $fotoUrl,
            ],
        ]);
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    /**
     * VERIFIKASI EMAIL + TELEPON
     */
    public function verifyAccount(Request $request)
    {
        $request->validate([
            'email'         => 'required|email',
            'nomor_telepon' => 'required',
        ]);

        $siswa = Siswa::where('email', $request->email)->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak ditemukan',
            ], 404);
        }

        if ($siswa->nomor_telepon !== $request->nomor_telepon) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor telepon salah',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Verifikasi berhasil',
            'data'    => [
                'id'            => $siswa->id,
                'nama'          => $siswa->nama,
                'nisn'          => $siswa->nisn,
                'nomor_telepon' => $siswa->nomor_telepon,
            ],
        ]);
    }

    /**
     * KIRIM KODE UNIK (GANTI PASSWORD vs VERIFIKASI AKUN)
     */
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email'   => 'required|email|exists:siswa,email',
            'purpose' => 'nullable|string|in:change_password,auth_verification',
        ]);

        $purpose = $request->input('purpose', 'change_password');
        $code    = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token'      => Hash::make($code),
                'created_at' => now(),
            ]
        );

        if ($purpose === 'auth_verification') {
            $subject = 'Verifikasi Akun — Portal Nessly';
            $body    = "Kode unik verifikasi akun Portal Nessly Anda adalah: {$code}\nBerlaku selama 15 menit.";
        } else {
            $subject = 'Ganti Password — Portal Nessly';
            $body    = "Kode unik ganti password akun Portal Nessly Anda adalah: {$code}\nBerlaku selama 15 menit.";
        }

        Mail::raw($body, function ($message) use ($request, $subject) {
            $message->to($request->email)
                ->subject($subject);
        });

        return response()->json([
            'success' => true,
            'purpose' => $purpose,
            'message' => $purpose === 'auth_verification'
                ? 'Kode unik verifikasi akun telah dikirim ke email Anda.'
                : 'Kode unik ganti password telah dikirim ke email Anda.',
        ]);
    }

    /**
     * VERIFIKASI KODE UNIK SAJA
     */
    public function verifyResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:siswa,email',
            'code'  => 'required|string',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->code, $record->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode unik tidak valid.',
            ], 400);
        }

        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Kode unik sudah kadaluarsa. Silakan kirim ulang kode.',
            ], 400);
        }

        $siswa = Siswa::where('email', $request->email)->first();

        return response()->json([
            'success' => true,
            'message' => 'Kode unik berhasil diverifikasi.',
            'data'    => [
                'id'    => $siswa?->id,
                'nama'  => $siswa?->nama,
                'nisn'  => $siswa?->nisn,
                'email' => $siswa?->email,
            ],
        ]);
    }

    /**
     * RESET PASSWORD DENGAN KODE UNIK
     */
    public function resetPasswordWithCode(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|exists:siswa,email',
            'code'     => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->code, $record->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode unik tidak valid.',
            ], 400);
        }

        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Kode unik sudah kadaluarsa. Silakan kirim ulang kode.',
            ], 400);
        }

        $siswa = Siswa::where('email', $request->email)->first();
        $siswa->password = Hash::make($request->password);
        $siswa->save();

        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui.',
        ]);
    }
}