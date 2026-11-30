import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:sia_nessly/services/api_services.dart';
import '../models/jadwal_model.dart';

class JadwalController extends GetxController {
  final jadwalList = <JadwalModel>[].obs;
  final isLoading = false.obs;
  final errorMessage = "".obs;
  final kelasId = "".obs;
  final selectedDay = "Senin".obs;

  final List<String> days = [
    "Senin",
    "Selasa",
    "Rabu",
    "Kamis",
    "Jumat",
    "Sabtu",
  ];

  @override
  void onInit() {
    super.onInit();
    resetToToday();
    loadInitialData();
  }

  void resetToToday() {
    final now = DateTime.now().weekday;
    if (now >= 1 && now <= 6) {
      selectedDay.value = days[now - 1];
    } else {
      selectedDay.value = days.first;
    }
  }

  void selectDay(String day) {
    selectedDay.value = day;
  }

  String _readKelasIdFromPrefs(SharedPreferences prefs) {
    final Object? rawKelas = prefs.get("kelas_id");
    if (rawKelas == null) return "";

    if (rawKelas is int) {
      return rawKelas > 0 ? rawKelas.toString() : "";
    }

    if (rawKelas is String) {
      final trimmed = rawKelas.trim();
      if (trimmed.isEmpty || trimmed == "0") return "";
      final parsed = int.tryParse(trimmed);
      return parsed != null ? (parsed > 0 ? parsed.toString() : "") : trimmed;
    }

    return rawKelas.toString().trim();
  }

  Future<void> loadInitialData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final String resolvedKelasId = _readKelasIdFromPrefs(prefs);

      debugPrint("JADWAL CONTROLLER -> prefs kelas_id: $resolvedKelasId");

      if (resolvedKelasId.isEmpty) {
        errorMessage.value =
            "Data kelas siswa belum ditemukan. Silakan login ulang.";
        return;
      }

      kelasId.value = resolvedKelasId;
      await fetchJadwal();
    } catch (e) {
      errorMessage.value = "Gagal membaca data kelas: $e";
      debugPrint("LOAD INITIAL DATA ERROR: $e");
    }
  }

  List<dynamic> _extractList(dynamic rawResponse) {
    if (rawResponse is List) return rawResponse;
    if (rawResponse is Map) {
      if (rawResponse["data"] is List) return rawResponse["data"];
      if (rawResponse["jadwals"] is List) return rawResponse["jadwals"];
      if (rawResponse["jadwal"] is List) return rawResponse["jadwal"];
    }
    return const [];
  }

  Future<void> fetchJadwal() async {
    try {
      isLoading.value = true;
      errorMessage.value = "";

      final dynamic rawData = await ApiService.getJadwal(kelasId.value);
      final List<dynamic> listData = _extractList(rawData);

      jadwalList.value = listData
          .whereType()
          .map((e) => JadwalModel.fromJson(Map<String, dynamic>.from(e)))
          .toList();

      debugPrint("JADWAL PARSED COUNT: ${jadwalList.length}");
    } catch (e) {
      errorMessage.value = "Gagal memuat jadwal: $e";
      debugPrint("FETCH JADWAL ERROR: $e");
    } finally {
      isLoading.value = false;
    }
  }

  List<JadwalModel> get filteredJadwal => jadwalList
      .where((e) => e.hari.toLowerCase() == selectedDay.value.toLowerCase())
      .toList();
}
