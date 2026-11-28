import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:sia_nessly/services/api_services.dart';

class DetailProfileController extends GetxController {
  var loading = false.obs;
  var errorMessage = "".obs;

  var nama = "".obs;
  var email = "".obs;
  var foto = "".obs;
  var namaKelas = "".obs;
  var nisn = "".obs;
  var jenisKelamin = "".obs;
  var nomorTelepon = "".obs;
  var alamat = "".obs;
  var tingkat = "-".obs;

  @override
  void onInit() {
    super.onInit();
    loadLocalDetail();
  }

  // ==========================================
  // LOAD CACHE LOKAL
  // ==========================================

  Future<void> loadLocalDetail() async {
    final prefs = await SharedPreferences.getInstance();

    nisn.value = prefs.getString("nisn") ?? "";
    nama.value = prefs.getString("nama") ?? "";
    email.value = prefs.getString("email") ?? "";
    foto.value = prefs.getString("foto") ?? "";
    namaKelas.value = prefs.getString("nama_kelas") ?? "";
    jenisKelamin.value = prefs.getString("jenis_kelamin") ?? "";
    nomorTelepon.value = prefs.getString("nomor_telepon") ?? "";
    alamat.value = prefs.getString("alamat") ?? "";
    tingkat.value = prefs.getString("tingkat") ?? "-";
  }

  // ==========================================
  // AMBIL DATA TERBARU DARI LARAVEL
  // ==========================================

  Future<void> fetchProfile() async {
    if (loading.value) return;

    loading.value = true;
    errorMessage.value = "";

    try {
      final response = await ApiService.getProfile();

      final dynamic rawData = response["data"];

      if (rawData is! Map) {
        throw Exception("Format data profil tidak sesuai.");
      }

      final data = Map<String, dynamic>.from(rawData);

      // Update data pada tampilan
      nama.value = data["nama"]?.toString() ?? "";
      nisn.value = data["nisn"]?.toString() ?? "";
      email.value = data["email"]?.toString() ?? "";

      namaKelas.value =
          data["nama_kelas"]?.toString() ?? data["kelas"]?.toString() ?? "";

      tingkat.value = data["tingkat"]?.toString() ?? "-";
      jenisKelamin.value = data["jenis_kelamin"]?.toString() ?? "";
      nomorTelepon.value = data["nomor_telepon"]?.toString() ?? "";
      alamat.value = data["alamat"]?.toString() ?? "";
      foto.value = data["foto"]?.toString() ?? "";

      // Simpan data terbaru ke SharedPreferences
      final prefs = await SharedPreferences.getInstance();

      await prefs.setString("nama", nama.value);
      await prefs.setString("nisn", nisn.value);
      await prefs.setString("email", email.value);
      await prefs.setString("foto", foto.value);
      await prefs.setString("nama_kelas", namaKelas.value);
      await prefs.setString("tingkat", tingkat.value);
      await prefs.setString("jenis_kelamin", jenisKelamin.value);
      await prefs.setString("nomor_telepon", nomorTelepon.value);
      await prefs.setString("alamat", alamat.value);

      if (data["kelas_id"] != null) {
        await prefs.setString(
          "kelas_id",
          data["kelas_id"].toString(),
        );
      }

      print("DATA DETAIL PROFIL BERHASIL DIPERBARUI");
    } catch (e) {
      errorMessage.value = e.toString();
      print("FETCH DETAIL PROFILE ERROR: $e");
    } finally {
      loading.value = false;
    }
  }

  // ==========================================
  // UPDATE EMAIL LOKAL
  // ==========================================

  void updateEmailLocal(String newEmail) {
    email.value = newEmail;
  }

  // ==========================================
  // UPDATE PROFIL LOKAL
  // ==========================================

  void updateProfileLocal({
    String? newNama,
    String? newEmail,
    String? newFoto,
    String? newNamaKelas,
    String? newJenisKelamin,
    String? newNomorTelepon,
    String? newAlamat,
    String? newTingkat,
  }) {
    if (newNama != null) nama.value = newNama;
    if (newEmail != null) email.value = newEmail;
    if (newFoto != null) foto.value = newFoto;
    if (newNamaKelas != null) namaKelas.value = newNamaKelas;
    if (newJenisKelamin != null) jenisKelamin.value = newJenisKelamin;
    if (newNomorTelepon != null) nomorTelepon.value = newNomorTelepon;
    if (newAlamat != null) alamat.value = newAlamat;
    if (newTingkat != null) tingkat.value = newTingkat;
  }
}
