import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:sia_nessly/services/api_services.dart';
import 'dart:async';

class AuthVerificationController extends GetxController {
  final email = ''.obs;
  final uniqueCode = ''.obs;
  final isLoading = false.obs;
  final isCodeSent = false.obs;
  final verifiedData = Rx<Map<String, dynamic>?>(null);
  bool _isValidEmail(String value) {
    return RegExp(r'^[^@\s]+@[^@\s]+\.[^@\s]+$').hasMatch(value);
  }

  Map<String, dynamic> _parseBody(String body) {
    if (body.trim().isEmpty) return <String, dynamic>{};
    final decoded = jsonDecode(body);
    return decoded is Map<String, dynamic> ? decoded : <String, dynamic>{};
  }

  Future<void> sendUniqueCode() async {
    final trimmedEmail = email.value.trim();

    if (trimmedEmail.isEmpty) {
      _showError('Email wajib diisi');
      return;
    }

    if (!_isValidEmail(trimmedEmail)) {
      _showError('Format email tidak valid');
      return;
    }

    isLoading.value = true;

    try {
      final res = await ApiService.sendPasswordResetCode(
        email: trimmedEmail,
        purpose: 'auth_verification',
      );
      final data = _parseBody(res.body);

      if ((res.statusCode == 200 || res.statusCode == 201) &&
          data['success'] != false) {
        uniqueCode.value = '';
        isCodeSent.value = true;
        _showSuccess(
          data['message']?.toString() ??
              'Kode unik verifikasi akun telah dikirim ke email Anda.',
        );
      } else {
        _showError(
          data['message']?.toString() ?? 'Gagal mengirim kode unik.',
        );
      }
    } catch (e) {
      debugPrint('SEND UNIQUE CODE ERROR: $e');
      _showError('Terjadi kesalahan koneksi saat mengirim kode unik.');
    } finally {
      isLoading.value = false;
    }
  }

  void backToEmailStep() {
    isCodeSent.value = false;
    uniqueCode.value = '';
  }

  Future<void> verifyUniqueCode() async {
    final trimmedEmail = email.value.trim();
    final trimmedCode = uniqueCode.value.trim();

    if (trimmedEmail.isEmpty) {
      _showError('Email tidak ditemukan. Silakan ulangi.');
      isCodeSent.value = false;
      return;
    }

    if (trimmedCode.isEmpty) {
      _showError('Kode unik wajib diisi');
      return;
    }

    isLoading.value = true;

    try {
      final res = await ApiService.postRequest(
        '/siswa/verify-code',
        {
          'email': trimmedEmail,
          'code': trimmedCode,
        },
      );

      final bool isSuccess = res['success'] == true;

      if (isSuccess) {
        if (res['data'] is Map) {
          verifiedData.value = Map<String, dynamic>.from(res['data'] as Map);
        }
        _showSuccess(
          res['message']?.toString() ?? 'Autentikasi kode unik berhasil.',
        );
      } else {
        _showError(
          res['message']?.toString() ??
              'Kode unik tidak valid atau kadaluarsa.',
        );
      }
    } catch (e) {
      debugPrint('VERIFY UNIQUE CODE ERROR: $e');
      _showError('Terjadi kesalahan saat memverifikasi kode unik.');
    } finally {
      isLoading.value = false;
    }
  }

  void _showSuccess(String message) {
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

  void _showError(String message) {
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
