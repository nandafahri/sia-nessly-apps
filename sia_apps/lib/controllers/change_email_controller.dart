import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'package:sia_nessly/services/api_services.dart';
import 'package:sia_nessly/controllers/detail_profile_controller.dart';
import 'package:sia_nessly/controllers/profile_controller.dart';

class ChangeEmailController extends GetxController {
  var loading = false.obs;
  var loadingEmail = false.obs;
  var currentEmail = "".obs;

  @override
  void onInit() {
    super.onInit();
    loadLocalEmail();
  }

  // ==========================================
  // LOAD EMAIL DARI CACHE
  // ==========================================

  Future<void> loadLocalEmail() async {
    final prefs = await SharedPreferences.getInstance();
    currentEmail.value = prefs.getString("email") ?? "";
  }

  // ==========================================
  // AMBIL EMAIL TERBARU DARI LARAVEL
  // ==========================================

  Future<void> refreshCurrentEmail() async {
    if (loadingEmail.value) return;

    loadingEmail.value = true;

    try {
      final response = await ApiService.getProfile();
      final data = response["data"];

      if (data is! Map) {
        throw Exception("Data email tidak ditemukan.");
      }

      final emailTerbaru = data["email"]?.toString() ?? "";

      currentEmail.value = emailTerbaru;

      final prefs = await SharedPreferences.getInstance();
      await prefs.setString("email", emailTerbaru);

      // Sinkronkan Detail Profile
      if (Get.isRegistered<DetailProfileController>()) {
        Get.find<DetailProfileController>().updateEmailLocal(emailTerbaru);
      }

      // Sinkronkan ProfileController
      if (Get.isRegistered<ProfileController>()) {
        Get.find<ProfileController>().email.value = emailTerbaru;
      }

      debugPrint("EMAIL TERBARU: $emailTerbaru");
    } catch (e) {
      debugPrint("GAGAL REFRESH EMAIL: $e");

      // Gunakan cache jika server tidak dapat diakses
      await loadLocalEmail();
    } finally {
      loadingEmail.value = false;
    }
  }

  // ==========================================
  // UPDATE EMAIL
  // ==========================================

  Future<void> updateEmail(String newEmail) async {
    newEmail = newEmail.trim();

    if (newEmail.isEmpty || !newEmail.contains("@")) {
      Get.snackbar(
        "Error",
        "Email tidak valid",
        backgroundColor: Colors.redAccent,
        colorText: Colors.white,
        snackPosition: SnackPosition.BOTTOM,
        margin: const EdgeInsets.all(16),
        borderRadius: 12,
      );
      return;
    }

    loading.value = true;

    try {
      final prefs = await SharedPreferences.getInstance();
      final nisn = prefs.getString("nisn");

      if (nisn == null || nisn.isEmpty) {
        throw Exception("NISN tidak ditemukan!");
      }

      final response = await ApiService.updateEmail(nisn, newEmail);

      debugPrint("UPDATE EMAIL RESPONSE: ${response.body}");

      final data = jsonDecode(response.body);

      if (response.statusCode == 200 && data["email"] != null) {
        final emailTerbaru = data["email"].toString();

        // Simpan email terbaru
        await prefs.setString("email", emailTerbaru);

        // Update controller ini
        currentEmail.value = emailTerbaru;

        // Update Detail Profile
        if (Get.isRegistered<DetailProfileController>()) {
          Get.find<DetailProfileController>().updateEmailLocal(emailTerbaru);
        }

        // Update Profile
        if (Get.isRegistered<ProfileController>()) {
          Get.find<ProfileController>().email.value = emailTerbaru;
        }

        Get.snackbar(
          "Berhasil",
          data["message"] ?? "Email berhasil diperbarui!",
          backgroundColor: Colors.green,
          colorText: Colors.white,
          snackPosition: SnackPosition.BOTTOM,
          margin: const EdgeInsets.all(16),
          borderRadius: 12,
        );

        Get.back();
      } else {
        Get.snackbar(
          "Gagal",
          data["message"] ?? "Terjadi kesalahan!",
          backgroundColor: Colors.orange,
          colorText: Colors.white,
          snackPosition: SnackPosition.BOTTOM,
          margin: const EdgeInsets.all(16),
          borderRadius: 12,
        );
      }
    } catch (e) {
      debugPrint("ERROR UPDATE EMAIL: $e");

      Get.snackbar(
        "Error",
        e.toString(),
        backgroundColor: Colors.redAccent,
        colorText: Colors.white,
        snackPosition: SnackPosition.BOTTOM,
        margin: const EdgeInsets.all(16),
        borderRadius: 12,
      );
    } finally {
      loading.value = false;
    }
  }
}
