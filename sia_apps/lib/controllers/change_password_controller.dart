import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:sia_nessly/pages/login_page.dart';
import 'package:sia_nessly/services/api_services.dart';

class ChangePasswordController extends GetxController {
  final isLoading = false.obs;
  final isCodeSent = false.obs;

  final emailCtrl = ''.obs;
  final uniqueCodeCtrl = ''.obs;
  final newPassCtrl = ''.obs;
  final confirmPassCtrl = ''.obs;

  @override
  void onInit() {
    super.onInit();
    _prefillSavedEmail();
  }

  Future<void> _prefillSavedEmail() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final savedEmail = prefs.getString('email')?.trim() ?? '';
      if (savedEmail.isNotEmpty && emailCtrl.value.isEmpty) {
        emailCtrl.value = savedEmail;
      }
    } catch (e) {
      debugPrint('PREFILL EMAIL ERROR: $e');
    }
  }

  bool _isValidEmail(String email) {
    return RegExp(r'^[^@\s]+@[^@\s]+\.[^@\s]+$').hasMatch(email);
  }

  Map<String, dynamic> _parseResponseBody(String body) {
    if (body.trim().isEmpty) return <String, dynamic>{};
    final decoded = jsonDecode(body);
    return decoded is Map<String, dynamic> ? decoded : <String, dynamic>{};
  }

  Future<void> kirimKodeVerifikasi() async {
    final email = emailCtrl.value.trim();

    if (email.isEmpty) {
      showError('Email wajib diisi.');
      return;
    }

    if (!_isValidEmail(email)) {
      showError('Format email tidak valid.');
      return;
    }

    isLoading.value = true;

    try {
      final res = await ApiService.sendPasswordResetCode(
        email: email,
        purpose: 'change_password',
      );
      final data = _parseResponseBody(res.body);
      final statusCode = res.statusCode;

      if ((statusCode == 200 || statusCode == 201) &&
          data['success'] != false) {
        uniqueCodeCtrl.value = '';
        newPassCtrl.value = '';
        confirmPassCtrl.value = '';
        isCodeSent.value = true;

        showSuccess(
          data['message']?.toString() ??
              'Kode unik verifikasi ganti password telah dikirim ke email Anda.',
        );
      } else {
        showError(
          data['message']?.toString() ?? 'Gagal mengirim kode verifikasi.',
        );
      }
    } catch (e) {
      debugPrint('SEND CODE ERROR: $e');
      showError('Terjadi kesalahan saat mengirim kode ke email.');
    } finally {
      isLoading.value = false;
    }
  }

  void kembaliKeEmail() {
    isCodeSent.value = false;
    uniqueCodeCtrl.value = '';
  }

  Future<void> gantiPasswordDenganKode() async {
    final email = emailCtrl.value.trim();
    final code = uniqueCodeCtrl.value.trim();
    final newPass = newPassCtrl.value;
    final confirmPass = confirmPassCtrl.value;

    if (email.isEmpty) {
      showError('Email tidak ditemukan. Silakan ulangi dari awal.');
      isCodeSent.value = false;
      return;
    }

    if (code.isEmpty || newPass.isEmpty || confirmPass.isEmpty) {
      showError(
        'Kode unik, password baru, dan konfirmasi password wajib diisi.',
      );
      return;
    }

    if (newPass.length < 6) {
      showError('Password baru minimal 6 karakter.');
      return;
    }

    if (newPass != confirmPass) {
      showError('Konfirmasi password baru tidak cocok.');
      return;
    }

    isLoading.value = true;

    try {
      final res = await ApiService.resetPasswordWithCode(
        email: email,
        code: code,
        newPassword: newPass,
        newPasswordConfirmation: confirmPass,
      );

      final data = _parseResponseBody(res.body);
      final statusCode = res.statusCode;

      if (statusCode == 200 && data['success'] != false) {
        showSuccess(data['message']?.toString() ?? 'Password berhasil diubah.');

        final prefs = await SharedPreferences.getInstance();
        await prefs.remove('auth_token');
        await prefs.remove('nisn');
        await prefs.remove('email');
        await prefs.remove('kelas_id');

        Get.offAll(() => const LoginPage());
      } else {
        showError(
          data['message']?.toString() ?? 'Kode unik salah atau kadaluarsa.',
        );
      }
    } catch (e) {
      debugPrint('RESET PASSWORD WITH CODE ERROR: $e');
      showError('Terjadi kesalahan saat memperbarui password.');
    } finally {
      isLoading.value = false;
    }
  }

  void showSuccess(String message) {
    Get.snackbar(
      'Berhasil',
      message,
      backgroundColor: Colors.green.shade600,
      colorText: Colors.white,
      snackPosition: SnackPosition.TOP,
      margin: const EdgeInsets.all(16),
      borderRadius: 14,
      icon: const Icon(
        Icons.check_circle_rounded,
        color: Colors.white,
      ),
      duration: const Duration(seconds: 3),
      isDismissible: true,
      forwardAnimationCurve: Curves.easeOutBack,
    );
  }

  void showError(String message) {
    Get.snackbar(
      'Gagal',
      message,
      backgroundColor: Colors.red.shade600,
      colorText: Colors.white,
      snackPosition: SnackPosition.TOP,
      margin: const EdgeInsets.all(16),
      borderRadius: 14,
      icon: const Icon(
        Icons.error_rounded,
        color: Colors.white,
      ),
      duration: const Duration(seconds: 3),
      isDismissible: true,
      forwardAnimationCurve: Curves.easeOutBack,
    );
  }
}
