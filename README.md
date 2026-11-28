# sia-nessly-apps

====================================================================

SIA NESSLY APPS (SISTEM INFORMASI AKADEMIK)

====================================================================


Repositori ini berisi kode sumber lengkap untuk SIA Nessly Apps, 

yang terdiri dari dua direktori utama:

- backend-app/ : Backend API dan Panel Administrator (Laravel)

- sia_apps/    : Aplikasi mobile siswa (Flutter)



--------------------------------------------------------------------

1. MENGAMBIL KODE SUMBER

--------------------------------------------------------------------


A. Menggunakan Git (Disarankan)

   Jalankan perintah berikut di terminal pada direktori tujuan:



   git clone https://github.com/nandafahri/sia-nessly-apps.git

   cd sia-nessly-apps



B. Unduh Manual (ZIP)

   1. Buka halaman repositori: https://github.com/nandafahri/sia-nessly-apps

   2. Klik tombol "<> Code" > "Download ZIP".

   3. Ekstrak file arsip tersebut ke komputer Anda.





--------------------------------------------------------------------

2. SETUP BACKEND (backend-app)

--------------------------------------------------------------------



1. Masuk ke folder backend-app dan instal dependensi PHP:



   cd backend-app

   composer install



2. Salin file konfigurasi .env dan buat application key:



   # Windows (PowerShell / CMD)

   copy .env.example .env



   # macOS / Linux

   cp .env.example .env



   # Generate key aplikasi

   php artisan key:generate



3. Buat database baru di MySQL (misalnya: sia-nessly-apps), lalu 

   sesuaikan konfigurasi database di dalam file .env:



   DB_CONNECTION=mysql

   DB_HOST=127.0.0.1

   DB_PORT=3306

   DB_DATABASE=sia-nessly-apps (terserah kalian)

   DB_USERNAME=root

   DB_PASSWORD=



4. Jalankan migrasi database dan tautkan penyimpanan publik:



   php artisan migrate

   php artisan storage:link





--------------------------------------------------------------------

3. MEMBUAT AKUN ADMIN DENGAN TINKER

--------------------------------------------------------------------



Karena panel administrator tidak memiliki halaman registrasi publik, 

buat akun admin pertama melalui Laravel Tinker:



1. Pastikan terminal berada di dalam folder backend-app, lalu jalankan:



   php artisan tinker



2. Masukkan perintah berikut untuk membuat data admin baru 

   (silakan ubah name, email, dan password sesuai kebutuhan):



   \App\Models\Admin::create([

       'name' => 'Administrator',

       'email' => 'admin@sia.com', 

       'password' => \Illuminate\Support\Facades\Hash::make('password123'),

   ]);



3. Keluar dari sesi Tinker:



   exit



4. Jalankan server lokal Laravel:



   php artisan serve



   Buka http://127.0.0.1:8000 di browser dan login menggunakan email 

   serta kata sandi yang baru saja dibuat.





--------------------------------------------------------------------

4. SETUP APLIKASI MOBILE (sia_apps)

--------------------------------------------------------------------



1. Buka terminal baru pada folder sia_apps dan unduh seluruh 

   package Flutter:



   cd sia_apps

   flutter pub get



2. Pastikan alamat base URL API di dalam proyek Flutter sudah 

   mengarah ke alamat IP / server Laravel yang sedang aktif, lalu 

   jalankan aplikasi:



   flutter run

====================================================================
