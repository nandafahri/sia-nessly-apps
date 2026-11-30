import 'dart:convert';
import 'dart:async';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  // ==========================================
  // BASE URL LARAVEL
  // ==========================================

  // HP ANDROID FISIK - HOTSPOT IPHONE
  static const String baseUrl = "http://172.20.10.3:8000/api";

  // ANDROID EMULATOR
  // static const String baseUrl =
  //     "http://10.0.2.2:8000/api";

  static const Duration requestTimeout = Duration(seconds: 30);

  // ==========================================
  // HEADER AUTHENTIKASI
  // ==========================================

  static Map<String, String> authHeader(String token) => {
        "Accept": "application/json",
        "Content-Type": "application/json",
        "Authorization": "Bearer $token",
      };

  // ==========================================
  // DECODE JSON
  // ==========================================

  static Map<String, dynamic> decodeResponse(http.Response response) {
    try {
      final decoded = jsonDecode(response.body);

      if (decoded is Map<String, dynamic>) {
        return decoded;
      }

      throw Exception("Format JSON server tidak sesuai.");
    } catch (e) {
      debugPrint("JSON DECODE ERROR: $e");
      debugPrint("RESPONSE BODY: ${response.body}");

      rethrow;
    }
  }

  // ==========================================
  // UNIVERSAL GET REQUEST
  // ==========================================

  static Future<Map<String, dynamic>> getRequest(String endpoint) async {
    final url = Uri.parse("$baseUrl$endpoint");

    try {
      debugPrint("GET URL: $url");

      final response = await http.get(
        url,
        headers: {
          "Accept": "application/json",
        },
      ).timeout(requestTimeout);

      debugPrint("GET STATUS: ${response.statusCode}");

      return decodeResponse(response);
    } catch (e) {
      debugPrint("GET ERROR: $e");
      rethrow;
    }
  }

  // ==========================================
  // UNIVERSAL POST REQUEST
  // ==========================================

  static Future<Map<String, dynamic>> postRequest(
      String endpoint, Map<String, dynamic> body) async {
    final url = Uri.parse("$baseUrl$endpoint");

    try {
      final response = await http
          .post(
            url,
            headers: {
              "Content-Type": "application/json",
              "Accept": "application/json",
            },
            body: jsonEncode(body),
          )
          .timeout(requestTimeout);

      debugPrint("POST URL: $url");
      debugPrint("POST STATUS: ${response.statusCode}");

      return decodeResponse(response);
    } catch (e) {
      debugPrint("POST ERROR: $e");
      rethrow;
    }
  }

  // ==========================================
  // UNIVERSAL PUT REQUEST
  // ==========================================

  static Future<Map<String, dynamic>> putRequest(
      String endpoint, Map<String, dynamic> body) async {
    final url = Uri.parse("$baseUrl$endpoint");

    try {
      final response = await http
          .put(
            url,
            headers: {
              "Content-Type": "application/json",
              "Accept": "application/json",
            },
            body: jsonEncode(body),
          )
          .timeout(requestTimeout);

      debugPrint("PUT STATUS: ${response.statusCode}");

      return decodeResponse(response);
    } catch (e) {
      debugPrint("PUT ERROR: $e");
      rethrow;
    }
  }

  // ==========================================
  // UNIVERSAL DELETE REQUEST
  // ==========================================

  static Future<Map<String, dynamic>> deleteRequest(String endpoint) async {
    final url = Uri.parse("$baseUrl$endpoint");

    try {
      final response = await http.delete(
        url,
        headers: {
          "Accept": "application/json",
        },
      ).timeout(requestTimeout);

      debugPrint("DELETE STATUS: ${response.statusCode}");

      return decodeResponse(response);
    } catch (e) {
      debugPrint("DELETE ERROR: $e");
      rethrow;
    }
  }

  // ==========================================
  // LOGIN SISWA
  // ==========================================

  static Future<Map<String, dynamic>> loginSiswa({
    required String nisn,
    required String password,
  }) async {
    final url = Uri.parse("$baseUrl/login-siswa");

    try {
      debugPrint("========== LOGIN SISWA ==========");
      debugPrint("LOGIN URL: $url");
      debugPrint("NISN: $nisn");

      final response = await http
          .post(
            url,
            headers: {
              "Content-Type": "application/json",
              "Accept": "application/json",
            },
            body: jsonEncode({
              "nisn": nisn,
              "password": password,
            }),
          )
          .timeout(requestTimeout);

      debugPrint("LOGIN STATUS: ${response.statusCode}");
      debugPrint("LOGIN RESPONSE: ${response.body}");

      final data = decodeResponse(response);

      return {
        "statusCode": response.statusCode,
        "body": data,
      };
    } catch (e, stackTrace) {
      debugPrint("LOGIN ERROR: $e");
      debugPrint("LOGIN STACK TRACE: $stackTrace");

      rethrow;
    }
  }

  // ==========================================
  // PESAN HARI INI
  // ==========================================

  static Future<Map<String, dynamic>> getPesanHarian() async {
    return await getRequest("/pesan-hari-ini");
  }

  // ==========================================
  // ABSENSI SISWA
  // ==========================================

  static Future<Map<String, dynamic>> getAbsensi(
      String nisn, String token) async {
    final url = Uri.parse("$baseUrl/absensi/$nisn");

    try {
      final response = await http
          .get(
            url,
            headers: authHeader(token),
          )
          .timeout(requestTimeout);

      return {
        "statusCode": response.statusCode,
        "body": decodeResponse(response),
      };
    } catch (e) {
      debugPrint("GET ABSENSI ERROR: $e");
      rethrow;
    }
  }

  // ==========================================
  // JADWAL PELAJARAN
  // ==========================================

  static Future<List<dynamic>> getJadwal(String kelasId) async {
    final url = Uri.parse("$baseUrl/jadwal?kelas_id=$kelasId");

    try {
      final response = await http.get(
        url,
        headers: {
          "Accept": "application/json",
        },
      ).timeout(requestTimeout);

      if (response.statusCode != 200) {
        throw Exception(
          "Gagal memuat jadwal. Status: ${response.statusCode}",
        );
      }

      final body = jsonDecode(response.body);

      if (body is List) return body;

      if (body is Map<String, dynamic>) {
        return body["data"] ?? [];
      }

      return [];
    } catch (e) {
      debugPrint("GET JADWAL ERROR: $e");
      rethrow;
    }
  }

  // ==========================================
  // NILAI SISWA
  // ==========================================

  static Future<List<dynamic>> getNilai(int siswaId) async {
    final url = Uri.parse("$baseUrl/nilai?siswa_id=$siswaId");

    try {
      final response = await http.get(
        url,
        headers: {
          "Accept": "application/json",
        },
      ).timeout(requestTimeout);

      if (response.statusCode != 200) {
        throw Exception(
          "Gagal memuat nilai. Status: ${response.statusCode}",
        );
      }

      final body = jsonDecode(response.body);

      if (body is Map<String, dynamic>) {
        return body["data"] ?? [];
      }

      if (body is List) return body;

      return [];
    } catch (e) {
      debugPrint("GET NILAI ERROR: $e");
      rethrow;
    }
  }

  static Future<List<dynamic>> getNilaiAkhir(int siswaId) async {
    final url = Uri.parse(
      "$baseUrl/nilai-akhir?siswa_id=$siswaId",
    );

    try {
      final response = await http.get(
        url,
        headers: {
          "Accept": "application/json",
        },
      ).timeout(requestTimeout);

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);

        if (body is Map<String, dynamic>) {
          return body["data"] ?? [];
        }

        return [];
      } else {
        throw Exception(
          "Gagal memuat nilai akhir: ${response.statusCode}",
        );
      }
    } catch (e) {
      debugPrint("GET NILAI AKHIR ERROR: $e");
      rethrow;
    }
  }

  // ==========================================
  // NOTIFIKASI
  // ==========================================

  static Future<List<dynamic>> getNotifications() async {
    final response = await getRequest("/notifikasi");
    return response["data"] ?? [];
  }

  // ==========================================
  // LOGOUT SISWA
  // ==========================================

  static Future<bool> logout(String nisn) async {
    final url = Uri.parse("$baseUrl/siswa/logout");

    try {
      final token = await getToken();

      final response = await http.post(
        url,
        headers: token != null
            ? authHeader(token)
            : {
                "Accept": "application/json",
              },
        body: {
          "nisn": nisn,
        },
      ).timeout(requestTimeout);

      return response.statusCode == 200;
    } catch (e) {
      debugPrint("LOGOUT ERROR: $e");
      return false;
    }
  }

  // ==========================================
  // UPDATE EMAIL SISWA
  // ==========================================

  static Future<http.Response> updateEmail(String nisn, String email) async {
    final url = Uri.parse("$baseUrl/siswa/update-email");

    return await http
        .put(
          url,
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
          },
          body: jsonEncode({
            "nisn": nisn,
            "email": email,
          }),
        )
        .timeout(requestTimeout);
  }

  // ==========================================
  // GANTI PASSWORD SISWA
  // ==========================================

  static Future<http.Response> changePassword({
    required String nisn,
    required String oldPassword,
    required String newPassword,
  }) async {
    final url = Uri.parse("$baseUrl/siswa/change-password");

    return await http
        .post(
          url,
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
          },
          body: jsonEncode({
            "nisn": nisn,
            "old_password": oldPassword,
            "new_password": newPassword,
          }),
        )
        .timeout(requestTimeout);
  }

  // ==========================================
  // VERIFIKASI AKUN
  // ==========================================

  static Future<Map<String, dynamic>> verifyAccount({
    required String email,
    required String nomorTelepon,
  }) async {
    final url = Uri.parse("$baseUrl/siswa/verify");

    try {
      final response = await http
          .post(
            url,
            headers: {
              "Content-Type": "application/json",
              "Accept": "application/json",
            },
            body: jsonEncode({
              "email": email,
              "nomor_telepon": nomorTelepon,
            }),
          )
          .timeout(requestTimeout);

      return {
        "statusCode": response.statusCode,
        "body": decodeResponse(response),
      };
    } catch (e) {
      debugPrint("VERIFY ERROR: $e");
      rethrow;
    }
  }

  // ==========================================
  // GET TOKEN
  // ==========================================

  static Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString("auth_token");
  }

  // ==========================================
  // SUBMIT ABSENSI QR
  // ==========================================

  static Future<Map<String, dynamic>> submitAbsensi(String tokenQr) async {
    final token = await getToken();

    if (token == null) {
      return {
        "success": false,
        "message": "Token tidak ditemukan",
      };
    }

    final url = Uri.parse("$baseUrl/absen/$tokenQr");

    try {
      final response = await http
          .post(
            url,
            headers: authHeader(token),
          )
          .timeout(requestTimeout);

      return {
        "statusCode": response.statusCode,
        "body": decodeResponse(response),
      };
    } catch (e) {
      debugPrint("SUBMIT ABSENSI ERROR: $e");
      rethrow;
    }
  }

  // ==========================================
  // STATUS JUMLAH ABSENSI HARI INI
  // ==========================================

  static Future<int> getJumlahAbsenHariIni(String nisn) async {
    try {
      final token = await getToken();

      if (token == null) return 0;

      final url = Uri.parse(
        "$baseUrl/status/jumlah-absensi/$nisn",
      );

      final response = await http
          .get(
            url,
            headers: authHeader(token),
          )
          .timeout(requestTimeout);

      if (response.statusCode != 200) return 0;

      final body = jsonDecode(response.body);

      return int.tryParse(
            body["jumlah"].toString(),
          ) ??
          0;
    } catch (e) {
      debugPrint("ERROR getJumlahAbsenHariIni: $e");
      return 0;
    }
  }

  // ==========================================
  // STATUS JUMLAH MAPEL HARI INI
  // ==========================================

  static Future<int> getJumlahMapelHariIni(String nisn) async {
    try {
      final token = await getToken();

      if (token == null) return 0;

      final url = Uri.parse(
        "$baseUrl/status/jumlah-jadwal/$nisn",
      );

      final response = await http
          .get(
            url,
            headers: authHeader(token),
          )
          .timeout(requestTimeout);

      if (response.statusCode != 200) return 0;

      final body = jsonDecode(response.body);

      return int.tryParse(
            body["jumlah"].toString(),
          ) ??
          0;
    } catch (e) {
      debugPrint("ERROR getJumlahMapelHariIni: $e");
      return 0;
    }
  }

  // ==========================================
  // GET PROFIL SISWA TERBARU DARI LARAVEL
  // ==========================================

  static Future<Map<String, dynamic>> getProfile() async {
    final token = await getToken();

    if (token == null || token.isEmpty) {
      throw Exception("Token tidak ditemukan. Silakan login kembali.");
    }

    final url = Uri.parse("$baseUrl/siswa/profile");

    try {
      debugPrint("========== GET PROFILE SISWA ==========");
      debugPrint("PROFILE URL: $url");

      final response = await http
          .get(
            url,
            headers: authHeader(token),
          )
          .timeout(requestTimeout);

      debugPrint("PROFILE STATUS: ${response.statusCode}");
      debugPrint("PROFILE RESPONSE: ${response.body}");

      final data = decodeResponse(response);

      if (response.statusCode == 200 && data["success"] == true) {
        return data;
      }

      if (response.statusCode == 401) {
        throw Exception("Sesi login berakhir. Silakan login kembali.");
      }

      throw Exception(
        data["message"] ?? "Gagal mengambil data profil.",
      );
    } catch (e) {
      debugPrint("GET PROFILE ERROR: $e");
      rethrow;
    }
  }

  static Future<http.Response> sendPasswordResetCode({
    required String email,
    String purpose =
        'change_password', // 'change_password' atau 'auth_verification'
  }) async {
    final url = Uri.parse('$baseUrl/siswa/send-reset-code');

    return await http
        .post(
          url,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
          body: jsonEncode({
            'email': email,
            'purpose': purpose,
          }),
        )
        .timeout(requestTimeout);
  }

  static Future<http.Response> resetPasswordWithCode({
    required String email,
    required String code,
    required String newPassword,
    required String newPasswordConfirmation,
  }) async {
    final url = Uri.parse('$baseUrl/siswa/reset-password-code');

    return await http
        .post(
          url,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
          body: jsonEncode({
            'email': email,
            'code': code,
            'password': newPassword,
            'password_confirmation': newPasswordConfirmation,
          }),
        )
        .timeout(requestTimeout);
  }
}
