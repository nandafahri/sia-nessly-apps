import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../controllers/detail_profile_controller.dart';

const Color kPrimaryColor = Color(0xFF42A5F5);
const Color kBackgroundColor = Colors.black;
const Color kCardColor = Color(0xFF161616);

class DetailProfilePage extends StatefulWidget {
  const DetailProfilePage({super.key});

  @override
  State<DetailProfilePage> createState() => _DetailProfilePageState();
}

class _DetailProfilePageState extends State<DetailProfilePage> {
  late final DetailProfileController controller;

  @override
  void initState() {
    super.initState();

    controller = Get.isRegistered<DetailProfileController>()
        ? Get.find<DetailProfileController>()
        : Get.put(DetailProfileController());

    // Refresh setiap kali halaman dibuka
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) {
        controller.fetchProfile();
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: kBackgroundColor,
      appBar: AppBar(
        backgroundColor: Colors.black,
        elevation: 0,
        toolbarHeight: 62,
        automaticallyImplyLeading: false,
        titleSpacing: 0,
        title: Row(
          children: [
            Padding(
              padding: const EdgeInsets.only(left: 12),
              child: GestureDetector(
                onTap: () => Get.back(),
                child: Container(
                  width: 28,
                  height: 28,
                  decoration: BoxDecoration(
                    color: Colors.white10,
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(
                      color: Colors.white24,
                      width: 1,
                    ),
                  ),
                  child: const Center(
                    child: Icon(
                      Icons.arrow_back_rounded,
                      color: Colors.white,
                      size: 20,
                    ),
                  ),
                ),
              ),
            ),
            const SizedBox(width: 16),
            const Text(
              "Profil",
              style: TextStyle(
                color: Colors.white,
                fontSize: 18,
                fontWeight: FontWeight.w600,
              ),
            ),
          ],
        ),
      ),
      body: Obx(() {
        return Stack(
          children: [
            ListView(
              padding: const EdgeInsets.all(16),
              children: [
                _buildHeaderAvatar(),
                const SizedBox(height: 32),
                _buildSectionTitle("Informasi Pribadi"),
                _buildDetailCard([
                  _buildDetailItem(
                    Icons.credit_card_outlined,
                    "NISN",
                    controller.nisn.value,
                  ),
                  _buildDetailItem(
                    Icons.email_outlined,
                    "Email",
                    controller.email.value,
                  ),
                  _buildDetailItem(
                    Icons.school_outlined,
                    "Kelas",
                    "${controller.tingkat.value} ${controller.namaKelas.value}",
                  ),
                  _buildDetailItem(
                    Icons.wc_outlined,
                    "Jenis Kelamin",
                    controller.jenisKelamin.value,
                  ),
                ]),
                const SizedBox(height: 32),
                _buildSectionTitle("Informasi Kontak"),
                _buildDetailCard([
                  _buildDetailItem(
                    Icons.phone_outlined,
                    "Nomor Telepon",
                    controller.nomorTelepon.value,
                  ),
                  _buildDetailItem(
                    Icons.location_on_outlined,
                    "Alamat",
                    controller.alamat.value,
                    isMultiline: true,
                  ),
                ]),
                const SizedBox(height: 30),
                if (controller.errorMessage.value.isNotEmpty)
                  Text(
                    "Gagal memperbarui data: ${controller.errorMessage.value}",
                    style: const TextStyle(
                      color: Colors.orangeAccent,
                      fontSize: 12,
                    ),
                  ),
              ],
            ),
            if (controller.loading.value)
              const Positioned(
                top: 0,
                left: 0,
                right: 0,
                child: LinearProgressIndicator(
                  minHeight: 2,
                  color: kPrimaryColor,
                  backgroundColor: Colors.white12,
                ),
              ),
          ],
        );
      }),
    );
  }

  Widget _buildHeaderAvatar() {
    return Center(
      child: Column(
        children: [
          CircleAvatar(
            radius: 30,
            backgroundColor: Colors.grey[800],
            backgroundImage: controller.foto.value.isNotEmpty &&
                    controller.foto.value.startsWith("http")
                ? NetworkImage(controller.foto.value)
                : const AssetImage("assets/default_profile.png")
                    as ImageProvider,
          ),
          const SizedBox(height: 12),
          Text(
            controller.nama.value,
            style: const TextStyle(
              color: Colors.white,
              fontSize: 22,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 4),
          const Text(
            "Siswa",
            style: TextStyle(
              color: Colors.white54,
              fontSize: 14,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Text(
        title,
        style: const TextStyle(
          color: Colors.white54,
          fontSize: 14,
          fontWeight: FontWeight.w600,
        ),
      ),
    );
  }

  Widget _buildDetailCard(List<Widget> children) {
    return Container(
      decoration: BoxDecoration(
        color: kCardColor,
        borderRadius: BorderRadius.circular(15),
        border: Border.all(color: Colors.white10),
      ),
      child: Column(children: children),
    );
  }

  Widget _buildDetailItem(
    IconData icon,
    String label,
    String value, {
    bool isMultiline = false,
  }) {
    return Padding(
      padding: const EdgeInsets.symmetric(
        horizontal: 16,
        vertical: 12,
      ),
      child: Row(
        crossAxisAlignment:
            isMultiline ? CrossAxisAlignment.start : CrossAxisAlignment.center,
        children: [
          Icon(icon, color: kPrimaryColor, size: 24),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  label,
                  style: const TextStyle(
                    color: Colors.white54,
                    fontSize: 12,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  value.isEmpty ? "-" : value,
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                  ),
                  maxLines: isMultiline ? 5 : 1,
                  overflow: TextOverflow.ellipsis,
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
