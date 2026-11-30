import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'package:sia_nessly/controllers/home_controller.dart';
import 'package:sia_nessly/pages/home_page.dart';
import 'package:sia_nessly/services/api_services.dart';

class LoginController extends GetxController {
  static const String _rememberMeKey = 'remember_me';
  static const String _savedNisnKey = 'saved_nisn';

  var nisn = ''.obs;
  var password = ''.obs;
  var loading = false.obs;
  var rememberMe = false.obs;
  var errorMessage = ''.obs;
  var savedNisn = ''.obs;

  @override
  void onInit() {
    super.onInit();
    loadSavedCredentials();
  }

  // ==========================================
  // MUAT DATA INGAT SAYA
  // ==========================================

  Future<void> loadSavedCredentials() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final isRemembered = prefs.getBool(_rememberMeKey) ?? false;
      final storedNisn = prefs.getString(_savedNisnKey) ?? '';

      rememberMe.value = isRemembered;
      if (isRemembered && storedNisn.isNotEmpty) {
        nisn.value = storedNisn;
        savedNisn.value = storedNisn;
      }
    } catch (e) {
      debugPrint('LOAD SAVED CREDENTIALS ERROR: $e');
    }
  }

  // ==========================================
  // INPUT NISN DAN PASSWORD
  // ==========================================

  void setNisn(String value) {
    nisn.value = value.trim();
    if (errorMessage.value.isNotEmpty) {
      clearError();
    }
  }

  void setPassword(String value) {
    // Jangan trim password secara otomatis.
    // Password dapat mengandung spasi yang valid.
    password.value = value;
    if (errorMessage.value.isNotEmpty) {
      clearError();
    }
  }

  void toggleRememberMe(bool? value) {
    rememberMe.value = value ?? false;
  }

  void clearError() {
    errorMessage.value = '';
  }

  // ==========================================
  // KONVERSI INTEGER
  // ==========================================

  int _safeIntParse(dynamic value) {
    if (value == null) return 0;

    if (value is int) return value;

    return int.tryParse(value.toString()) ?? 0;
  }

  // ==========================================
  // LOGIN SISWA
  // ==========================================

  Future<void> login() async {
    clearError();

    final activeNisn = nisn.value.trim();
    if (activeNisn.isEmpty || password.value.isEmpty) {
      _showError('NISN dan Password wajib diisi.');
      return;
    }

    if (loading.value) return;

    loading.value = true;

    try {
      debugPrint('================================');
      debugPrint('MEMULAI LOGIN SISWA');
      debugPrint('NISN: $activeNisn');
      debugPrint('================================');

      // REQUEST LOGIN KE LARAVEL
      final res = await ApiService.loginSiswa(
        nisn: activeNisn,
        password: password.value,
      );

      final int statusCode = res['statusCode'] ?? 0;
      final Map<String, dynamic> data = res['body'] as Map<String, dynamic>;

      debugPrint('LOGIN STATUS CODE: $statusCode');

      // ======================================
      // JIKA LOGIN GAGAL
      // ======================================

      if (statusCode != 200 || data['success'] != true) {
        final message =
            data['message']?.toString() ?? 'NISN atau password salah.';

        _showError(message);
        return;
      }

      // ======================================
      // AMBIL DATA SISWA DAN TOKEN
      // ======================================

      final responseData = data['data'];

      if (responseData is! Map) {
        _showError('Format data login dari server tidak sesuai.');
        return;
      }

      final userData = responseData['siswa'];
      final tokenData = responseData['token'];

      if (userData is! Map) {
        _showError('Data siswa tidak ditemukan.');
        return;
      }

      if (tokenData == null || tokenData.toString().isEmpty) {
        _showError('Token autentikasi tidak diterima server.');
        return;
      }

      final Map<String, dynamic> user = Map<String, dynamic>.from(userData);
      final String token = tokenData.toString();

      // ======================================
      // SIMPAN DATA LOGIN & INGAT SAYA
      // ======================================

      await _saveUserData(user, token);
      await _saveRememberPreference(activeNisn);

      // VERIFIKASI TOKEN TERSIMPAN
      final savedToken = await ApiService.getToken();

      if (savedToken == null || savedToken.isEmpty) {
        _showError('Gagal menyimpan token login.');
        return;
      }

      debugPrint('TOKEN BERHASIL DISIMPAN');
      debugPrint('ID SISWA: ${user['id']}');
      debugPrint('NAMA SISWA: ${user['nama']}');

      // ======================================
      // LOAD DATA USER
      // ======================================

      if (Get.isRegistered<HomeController>()) {
        await Get.find<HomeController>().loadUser();
      }

      // ======================================
      // LOGIN BERHASIL
      // ======================================

      _showSuccess(
        'Login berhasil! Selamat datang ${user['nama'] ?? 'Siswa'}',
      );

      await Future.delayed(
        const Duration(milliseconds: 800),
      );

      Get.offAll(() => const HomePage());
    } catch (e, stackTrace) {
      debugPrint('================================');
      debugPrint('LOGIN CONTROLLER ERROR: $e');
      debugPrint('STACK TRACE: $stackTrace');
      debugPrint('================================');

      String msg;

      if (e.toString().contains('SocketException')) {
        msg =
            'Tidak dapat menghubungi server. Periksa jaringan dan IP laptop.';
      } else if (e.toString().contains('TimeoutException')) {
        msg = 'Koneksi ke server terlalu lama. Silakan coba kembali.';
      } else if (e.toString().contains('FormatException')) {
        msg = 'Format respons server tidak valid.';
      } else {
        msg = 'Terjadi kesalahan saat login: $e';
      }

      _showError(msg);
    } finally {
      loading.value = false;
    }
  }

  Future<void> _saveRememberPreference(String nisnValue) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setBool(_rememberMeKey, rememberMe.value);
    if (rememberMe.value) {
      await prefs.setString(_savedNisnKey, nisnValue);
      savedNisn.value = nisnValue;
    } else {
      await prefs.remove(_savedNisnKey);
      savedNisn.value = '';
    }
  }

  // ==========================================
  // SIMPAN DATA SISWA
  // ==========================================

  Future<void> _saveUserData(
    Map<String, dynamic> user,
    String token,
  ) async {
    final prefs = await SharedPreferences.getInstance();

    await prefs.setString('auth_token', token);

    await prefs.setInt(
      'id',
      _safeIntParse(user['id']),
    );

    await prefs.setString(
      'nama',
      user['nama']?.toString() ?? '',
    );

    await prefs.setString(
      'nisn',
      user['nisn']?.toString() ?? '',
    );

    await prefs.setString(
      'email',
      user['email']?.toString() ?? '',
    );

    await prefs.setInt(
      'kelas_id',
      _safeIntParse(user['kelas_id']),
    );

    await prefs.setString(
      'nama_kelas',
      user['kelas']?.toString() ?? 'Tidak Ada Kelas',
    );

    await prefs.setString(
      'jenis_kelamin',
      user['jenis_kelamin']?.toString() ?? '',
    );

    await prefs.setString(
      'alamat',
      user['alamat']?.toString() ?? '',
    );

    await prefs.setString(
      'nomor_telepon',
      user['nomor_telepon']?.toString() ?? '',
    );

    await prefs.setString(
      'foto',
      user['foto']?.toString() ?? '',
    );

    await prefs.setString(
      'tingkat',
      user['tingkat']?.toString() ?? '',
    );

    debugPrint('DATA SISWA BERHASIL DISIMPAN');
    debugPrint('TINGKAT SISWA: ${user['tingkat']}');
  }

  // ==========================================
  // SNACKBAR ERROR & SUCCESS
  // ==========================================

  void _showError(String message) {
    errorMessage.value = message;
    if (!Get.testMode && Get.overlayContext != null) {
      Get.snackbar(
        'Login Gagal',
        message,
        backgroundColor: Colors.red.shade600,
        colorText: Colors.white,
        snackPosition: SnackPosition.TOP,
        margin: const EdgeInsets.all(16),
        duration: const Duration(seconds: 3),
        borderRadius: 14,
        icon: const Icon(
          Icons.error_rounded,
          color: Colors.white,
        ),
      );
    }
  }

  void _showSuccess(String message) {
    if (!Get.testMode && Get.overlayContext != null) {
      Get.snackbar(
        'Berhasil',
        message,
        backgroundColor: Colors.green.shade600,
        colorText: Colors.white,
        snackPosition: SnackPosition.TOP,
        margin: const EdgeInsets.all(16),
        duration: const Duration(seconds: 2),
        borderRadius: 14,
        icon: const Icon(
          Icons.check_circle_rounded,
          color: Colors.white,
        ),
      );
    }
  }
}
