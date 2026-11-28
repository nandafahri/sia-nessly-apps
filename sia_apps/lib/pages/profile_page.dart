import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'package:sia_nessly/controllers/profile_controller.dart';
import 'package:sia_nessly/controllers/change_email_controller.dart';

import 'package:sia_nessly/pages/auth_verification_page.dart';
import 'package:sia_nessly/pages/change_email_page.dart';
import 'package:sia_nessly/pages/change_password_page.dart';
import 'package:sia_nessly/pages/detail_profile_page.dart';
import 'package:sia_nessly/pages/login_page.dart';

import 'notification_page.dart';
import 'update_info_page.dart';
import 'about_app_page.dart';

// Colors
const Color kPrimaryColor = Color(0xFF42A5F5);
const Color kBackgroundColor = Colors.black;
const Color kCardColor = Color(0xFF161616);

class ProfilePage extends StatefulWidget {
  const ProfilePage({super.key});

  @override
  State<ProfilePage> createState() => _ProfilePageState();
}

class _ProfilePageState extends State<ProfilePage> {
  late final ProfileController homeC;
  late final ChangeEmailController emailController;

  @override
  void initState() {
    super.initState();

    homeC = Get.isRegistered<ProfileController>()
        ? Get.find<ProfileController>()
        : Get.put(ProfileController());

    emailController = Get.isRegistered<ChangeEmailController>()
        ? Get.find<ChangeEmailController>()
        : Get.put(ChangeEmailController());

    // Refresh setiap halaman profil dibuka
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) {
        homeC.fetchProfile();
      }
    });
  }

  Future<void> _openDetailProfile() async {
    await Get.to(() => const DetailProfilePage());

    // Refresh ketika kembali dari Detail Profile
    if (mounted) {
      homeC.fetchProfile();
    }
  }

  Future<void> _openChangeEmail() async {
    await Get.to(() => const ChangeEmailPage());

    // Refresh ketika kembali dari Change Email
    if (mounted) {
      homeC.fetchProfile();
    }
  }

  Future<void> _logout() async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        backgroundColor: kCardColor,
        title: const Text(
          "Konfirmasi Keluar",
          style: TextStyle(color: Colors.white),
        ),
        content: const Text(
          "Apakah Anda yakin ingin keluar?",
          style: TextStyle(color: Colors.white70),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text(
              "Batal",
              style: TextStyle(color: kPrimaryColor),
            ),
          ),
          TextButton(
            onPressed: () => Navigator.pop(context, true),
            child: const Text(
              "Keluar",
              style: TextStyle(color: Colors.redAccent),
            ),
          ),
        ],
      ),
    );

    if (confirm == true) {
      final prefs = await SharedPreferences.getInstance();
      await prefs.clear();

      Get.delete<ProfileController>(force: true);
      Get.delete<ChangeEmailController>(force: true);

      if (!mounted) return;

      Navigator.pushAndRemoveUntil(
        context,
        MaterialPageRoute(builder: (_) => const LoginPage()),
        (_) => false,
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: kBackgroundColor,
      appBar: AppBar(
        title: const Text(
          "Akun Saya",
          style: TextStyle(
            color: Colors.white,
            fontSize: 18,
          ),
        ),
        backgroundColor: kBackgroundColor,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            _buildProfileHeader(),
            const SizedBox(height: 32),
            _buildSectionTitle("Pengaturan Akun"),
            _buildTile(
              Icons.email_outlined,
              "Ganti Email",
              _openChangeEmail,
            ),
            _buildTile(
              Icons.lock_outline,
              "Ganti Password",
              () => _openPage(const ChangePasswordPage()),
            ),
            _buildTile(
              Icons.verified_user_outlined,
              "Autentikasi Akun",
              () => _openPage(AuthVerificationPage()),
            ),
            const SizedBox(height: 32),
            _buildSectionTitle("Informasi & Aplikasi"),
            _buildTile(
              Icons.notifications_none,
              "Notifikasi",
              () => _openPage(NotificationPage()),
            ),
            _buildTile(
              Icons.update_outlined,
              "Pembaruan Aplikasi",
              () => _openPage(const UpdateInfoPage()),
            ),
            _buildTile(
              Icons.info_outline,
              "Tentang Aplikasi",
              () => _openPage(const AboutAppPage()),
            ),
            const SizedBox(height: 40),
            _buildLogoutTile(),
          ],
        ),
      ),
    );
  }

  Future<void> _openPage(Widget page) async {
    await Get.to(() => page);

    if (mounted) {
      homeC.fetchProfile();
    }
  }

  Widget _buildProfileHeader() {
    return GestureDetector(
      onTap: _openDetailProfile,
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: kCardColor,
          borderRadius: BorderRadius.circular(15),
          border: Border.all(color: Colors.white10),
        ),
        child: Obx(() {
          return Row(
            children: [
              CircleAvatar(
                radius: 30,
                backgroundColor: Colors.grey[800],
                backgroundImage: homeC.foto.value.isNotEmpty &&
                        homeC.foto.value.startsWith("http")
                    ? NetworkImage(homeC.foto.value)
                    : const AssetImage("assets/default_profile.png")
                        as ImageProvider,
              ),
              const SizedBox(width: 15),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      homeC.nama.value.isEmpty
                          ? "Pengguna Aplikasi"
                          : homeC.nama.value,
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                      overflow: TextOverflow.ellipsis,
                    ),
                    const SizedBox(height: 4),
                    Text(
                      "Kelas ${homeC.tingkat.value} ${homeC.namaKelas.value}",
                      style: const TextStyle(
                        color: Colors.white70,
                        fontSize: 14,
                      ),
                    ),
                  ],
                ),
              ),
              const Icon(
                Icons.chevron_right,
                color: Colors.white54,
              ),
            ],
          );
        }),
      ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Align(
      alignment: Alignment.centerLeft,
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

  Widget _buildTile(
    IconData icon,
    String title,
    VoidCallback onTap,
  ) {
    return Container(
      margin: const EdgeInsets.symmetric(vertical: 4),
      decoration: BoxDecoration(
        color: kCardColor,
        borderRadius: BorderRadius.circular(12),
      ),
      child: ListTile(
        leading: Icon(icon, color: Colors.white),
        title: Text(
          title,
          style: const TextStyle(color: Colors.white),
        ),
        trailing: const Icon(
          Icons.chevron_right,
          color: Colors.white54,
        ),
        onTap: onTap,
      ),
    );
  }

  Widget _buildLogoutTile() {
    return Container(
      decoration: BoxDecoration(
        color: kCardColor,
        borderRadius: BorderRadius.circular(12),
      ),
      child: ListTile(
        leading: const Icon(
          Icons.logout,
          color: Colors.redAccent,
        ),
        title: const Text(
          "Keluar Akun",
          style: TextStyle(
            color: Colors.white,
            fontWeight: FontWeight.w600,
          ),
        ),
        trailing: const Icon(
          Icons.chevron_right,
          color: Colors.white54,
        ),
        onTap: _logout,
      ),
    );
  }
}
