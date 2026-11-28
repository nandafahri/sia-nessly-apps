import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:sia_nessly/services/api_services.dart';
import 'package:sia_nessly/controllers/detail_profile_controller.dart';

class ProfileController extends GetxController {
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
    loadLocalProfile();
  }

  // ==========================================
  // LOAD CACHE LOKAL
  // ==========================================

  Future<void> loadLocalProfile() async {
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
  // AMBIL PROFIL TERBARU DARI SERVER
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

      // Update cache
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

      // Sinkronkan controller lain jika sudah tersedia
      if (Get.isRegistered<DetailProfileController>()) {
        final detail = Get.find<DetailProfileController>();
        detail.updateProfileLocal(
          newNama: nama.value,
          newEmail: email.value,
          newFoto: foto.value,
          newNamaKelas: namaKelas.value,
          newJenisKelamin: jenisKelamin.value,
          newNomorTelepon: nomorTelepon.value,
          newAlamat: alamat.value,
          newTingkat: tingkat.value,
        );
      }

      print("PROFILE BERHASIL DISINKRONKAN");
    } catch (e) {
      errorMessage.value = e.toString();
      print("FETCH PROFILE ERROR: $e");
    } finally {
      loading.value = false;
    }
  }

  Future<void> logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
  }
}
