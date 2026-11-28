import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'package:sia_nessly/controllers/home_controller.dart';
import 'package:sia_nessly/pages/home_page.dart';
import 'package:sia_nessly/services/api_services.dart';

class LoginController extends GetxController {
  var nisn = ''.obs;
  var password = ''.obs;
  var loading = false.obs;

  // ==========================================
  // INPUT NISN DAN PASSWORD
  // ==========================================

  void setNisn(String value) {
    nisn.value = value.trim();
  }

  void setPassword(String value) {
    // Jangan trim password secara otomatis.
    // Password dapat mengandung spasi yang valid.
    password.value = value;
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
    if (nisn.value.trim().isEmpty || password.value.isEmpty) {
      _showError("NISN dan Password wajib diisi.");
      return;
    }

    if (loading.value) return;

    loading.value = true;

    try {
      debugPrint("================================");
      debugPrint("MEMULAI LOGIN SISWA");
      debugPrint("NISN: ${nisn.value.trim()}");
      debugPrint("================================");

      // REQUEST LOGIN KE LARAVEL
      final res = await ApiService.loginSiswa(
        nisn: nisn.value.trim(),
        password: password.value,
      );

      final int statusCode = res["statusCode"] ?? 0;

      final Map<String, dynamic> data = res["body"] as Map<String, dynamic>;

      debugPrint("LOGIN STATUS CODE: $statusCode");

      // ======================================
      // JIKA LOGIN GAGAL
      // ======================================

      if (statusCode != 200 || data["success"] != true) {
        final message =
            data["message"]?.toString() ?? "NISN atau password salah.";

        _showError(message);
        return;
      }

      // ======================================
      // AMBIL DATA SISWA DAN TOKEN
      // ======================================

      final responseData = data["data"];

      if (responseData is! Map) {
        _showError("Format data login dari server tidak sesuai.");
        return;
      }

      final userData = responseData["siswa"];
      final tokenData = responseData["token"];

      if (userData is! Map) {
        _showError("Data siswa tidak ditemukan.");
        return;
      }

      if (tokenData == null || tokenData.toString().isEmpty) {
        _showError("Token autentikasi tidak diterima server.");
        return;
      }

      final Map<String, dynamic> user = Map<String, dynamic>.from(userData);

      final String token = tokenData.toString();

      // ======================================
      // SIMPAN DATA LOGIN
      // ======================================

      await _saveUserData(user, token);

      // VERIFIKASI TOKEN TERSIMPAN
      final savedToken = await ApiService.getToken();

      if (savedToken == null || savedToken.isEmpty) {
        _showError("Gagal menyimpan token login.");
        return;
      }

      debugPrint("TOKEN BERHASIL DISIMPAN");
      debugPrint("ID SISWA: ${user["id"]}");
      debugPrint("NAMA SISWA: ${user["nama"]}");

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
        "Login berhasil! Selamat datang ${user["nama"] ?? "Siswa"}",
      );

      await Future.delayed(
        const Duration(milliseconds: 800),
      );

      Get.offAll(() => HomePage());
    } catch (e, stackTrace) {
      debugPrint("================================");
      debugPrint("LOGIN CONTROLLER ERROR: $e");
      debugPrint("STACK TRACE: $stackTrace");
      debugPrint("================================");

      String errorMessage;

      if (e.toString().contains("SocketException")) {
        errorMessage =
            "Tidak dapat menghubungi server. Periksa jaringan dan IP laptop.";
      } else if (e.toString().contains("TimeoutException")) {
        errorMessage = "Koneksi ke server terlalu lama. Silakan coba kembali.";
      } else if (e.toString().contains("FormatException")) {
        errorMessage = "Format respons server tidak valid.";
      } else {
        errorMessage = "Terjadi kesalahan saat login: $e";
      }

      _showError(errorMessage);
    } finally {
      loading.value = false;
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

    await prefs.setString("auth_token", token);

    await prefs.setInt(
      "id",
      _safeIntParse(user["id"]),
    );

    await prefs.setString(
      "nama",
      user["nama"]?.toString() ?? "",
    );

    await prefs.setString(
      "nisn",
      user["nisn"]?.toString() ?? "",
    );

    await prefs.setString(
      "email",
      user["email"]?.toString() ?? "",
    );

    await prefs.setInt(
      "kelas_id",
      _safeIntParse(user["kelas_id"]),
    );

    await prefs.setString(
      "nama_kelas",
      user["kelas"]?.toString() ?? "Tidak Ada Kelas",
    );

    await prefs.setString(
      "jenis_kelamin",
      user["jenis_kelamin"]?.toString() ?? "",
    );

    await prefs.setString(
      "alamat",
      user["alamat"]?.toString() ?? "",
    );

    await prefs.setString(
      "nomor_telepon",
      user["nomor_telepon"]?.toString() ?? "",
    );

    await prefs.setString(
      "foto",
      user["foto"]?.toString() ?? "",
    );

    await prefs.setString(
      "tingkat",
      user["tingkat"]?.toString() ?? "",
    );

    debugPrint("DATA SISWA BERHASIL DISIMPAN");
    debugPrint("TINGKAT SISWA: ${user["tingkat"]}");
  }

  // ==========================================
  // SNACKBAR ERROR
  // ==========================================

  void _showError(String message) {
    Get.snackbar(
      "Login Gagal",
      message,
      backgroundColor: Colors.red.withOpacity(0.9),
      colorText: Colors.white,
      snackPosition: SnackPosition.TOP,
      margin: const EdgeInsets.all(15),
      duration: const Duration(seconds: 3),
      borderRadius: 12,
      icon: const Icon(
        Icons.error,
        color: Colors.white,
      ),
    );
  }

  // ==========================================
  // SNACKBAR SUCCESS
  // ==========================================

  void _showSuccess(String message) {
    Get.snackbar(
      "Berhasil",
      message,
      backgroundColor: Colors.green.withOpacity(0.9),
      colorText: Colors.white,
      snackPosition: SnackPosition.TOP,
      margin: const EdgeInsets.all(15),
      duration: const Duration(seconds: 2),
      borderRadius: 12,
      icon: const Icon(
        Icons.check_circle,
        color: Colors.white,
      ),
    );
  }
}
