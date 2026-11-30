import 'package:flutter/material.dart';
import 'package:get/get.dart';
import '../controllers/change_password_controller.dart';

class ChangePasswordPage extends StatefulWidget {
  const ChangePasswordPage({super.key});

  @override
  State<ChangePasswordPage> createState() => _ChangePasswordPageState();
}

class _ChangePasswordPageState extends State<ChangePasswordPage> {
  late final ChangePasswordController controller;
  late final TextEditingController emailTextCtrl;

  static const Color backgroundColor = Color(0xFF0D0D0D);
  static const Color cardColor = Color(0xFF161616);
  static const Color accentColor = Color(0xFF42A5F5);

  @override
  void initState() {
    super.initState();
    controller = Get.isRegistered<ChangePasswordController>()
        ? Get.find<ChangePasswordController>()
        : Get.put(ChangePasswordController());

    emailTextCtrl = TextEditingController(text: controller.emailCtrl.value);
    ever<String>(controller.emailCtrl, (val) {
      if (emailTextCtrl.text != val) {
        emailTextCtrl.text = val;
      }
    });
  }

  @override
  void dispose() {
    emailTextCtrl.dispose();
    super.dispose();
  }

  Widget _buildInputField({
    required String label,
    required String hint,
    required ValueChanged<String> onChanged,
    TextEditingController? textController,
    TextInputType keyboardType = TextInputType.text,
    bool obscureText = false,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            color: Colors.white70,
            fontSize: 14,
            fontWeight: FontWeight.w500,
          ),
        ),
        const SizedBox(height: 8),
        TextField(
          controller: textController,
          keyboardType: keyboardType,
          obscureText: obscureText,
          style: const TextStyle(
            color: Colors.white,
            fontSize: 14,
          ),
          onChanged: onChanged,
          decoration: InputDecoration(
            filled: true,
            fillColor: Colors.white.withOpacity(0.06),
            hintText: hint,
            hintStyle: const TextStyle(
              color: Colors.white30,
              fontSize: 14,
            ),
            contentPadding: const EdgeInsets.symmetric(
              horizontal: 14,
              vertical: 13,
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(10),
              borderSide: const BorderSide(color: Colors.white12),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(10),
              borderSide: const BorderSide(
                color: accentColor,
                width: 1.2,
              ),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildSubmitButton({
    required String text,
    required VoidCallback onPressed,
  }) {
    return Obx(
      () => SizedBox(
        width: double.infinity,
        height: 44,
        child: ElevatedButton(
          onPressed: controller.isLoading.value ? null : onPressed,
          style: ElevatedButton.styleFrom(
            backgroundColor: accentColor,
            foregroundColor: Colors.white,
            disabledBackgroundColor: Colors.blueGrey,
            elevation: 0,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(10),
            ),
          ),
          child: controller.isLoading.value
              ? const SizedBox(
                  width: 19,
                  height: 19,
                  child: CircularProgressIndicator(
                    strokeWidth: 2,
                    color: Colors.white,
                  ),
                )
              : Text(
                  text,
                  style: const TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
                  ),
                ),
        ),
      ),
    );
  }

  Widget _buildEmailStep() {
    return Column(
      key: const ValueKey('step_email'),
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text(
          'Verifikasi email Anda',
          style: TextStyle(
            fontSize: 17,
            color: Colors.white,
            fontWeight: FontWeight.w600,
          ),
        ),
        const SizedBox(height: 6),
        const Text(
          'Masukkan alamat email terdaftar untuk menerima kode unik verifikasi.',
          style: TextStyle(
            fontSize: 13,
            color: Colors.white54,
            height: 1.4,
          ),
        ),
        const SizedBox(height: 18),
        Container(
          width: double.infinity,
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: cardColor,
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: Colors.white12),
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildInputField(
                label: 'Email',
                hint: 'Masukkan email terdaftar',
                textController: emailTextCtrl,
                keyboardType: TextInputType.emailAddress,
                onChanged: (value) => controller.emailCtrl.value = value,
              ),
              const SizedBox(height: 22),
              _buildSubmitButton(
                text: 'Kirim Kode Unik',
                onPressed: controller.kirimKodeVerifikasi,
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _buildResetStep() {
    return Obx(
      () => Column(
        key: const ValueKey('step_reset'),
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Masukkan kode unik & password baru',
            style: TextStyle(
              fontSize: 17,
              color: Colors.white,
              fontWeight: FontWeight.w600,
            ),
          ),
          const SizedBox(height: 6),
          Text(
            'Kode unik telah dikirim ke ${controller.emailCtrl.value.trim()}.',
            style: const TextStyle(
              fontSize: 13,
              color: Colors.white54,
              height: 1.4,
            ),
          ),
          const SizedBox(height: 18),
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: cardColor,
              borderRadius: BorderRadius.circular(14),
              border: Border.all(color: Colors.white12),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                _buildInputField(
                  label: 'Kode Unik',
                  hint: 'Masukkan kode unik dari email',
                  onChanged: (value) => controller.uniqueCodeCtrl.value = value,
                ),
                const SizedBox(height: 16),
                _buildInputField(
                  label: 'Password Baru',
                  hint: 'Masukkan password baru',
                  obscureText: true,
                  onChanged: (value) => controller.newPassCtrl.value = value,
                ),
                const SizedBox(height: 16),
                _buildInputField(
                  label: 'Konfirmasi Password Baru',
                  hint: 'Ulangi password baru',
                  obscureText: true,
                  onChanged: (value) =>
                      controller.confirmPassCtrl.value = value,
                ),
                const SizedBox(height: 22),
                _buildSubmitButton(
                  text: 'Simpan Password Baru',
                  onPressed: controller.gantiPasswordDenganKode,
                ),
                const SizedBox(height: 10),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    TextButton(
                      onPressed: controller.isLoading.value
                          ? null
                          : controller.kembaliKeEmail,
                      child: const Text(
                        'Ganti Email',
                        style: TextStyle(color: Colors.white70, fontSize: 13),
                      ),
                    ),
                    TextButton(
                      onPressed: controller.isLoading.value
                          ? null
                          : controller.kirimKodeVerifikasi,
                      child: const Text(
                        'Kirim Ulang Kode',
                        style: TextStyle(color: accentColor, fontSize: 13),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: backgroundColor,
      resizeToAvoidBottomInset: true,
      appBar: AppBar(
        backgroundColor: Colors.black,
        elevation: 0,
        toolbarHeight: 58,
        automaticallyImplyLeading: false,
        titleSpacing: 0,
        title: Row(
          children: [
            Padding(
              padding: const EdgeInsets.only(left: 14),
              child: GestureDetector(
                onTap: () => Get.back(),
                child: Container(
                  width: 34,
                  height: 34,
                  decoration: BoxDecoration(
                    color: Colors.white10,
                    borderRadius: BorderRadius.circular(11),
                    border: Border.all(color: Colors.white12),
                  ),
                  child: const Icon(
                    Icons.arrow_back_rounded,
                    color: Colors.white,
                    size: 20,
                  ),
                ),
              ),
            ),
            const SizedBox(width: 14),
            const Text(
              'Ganti Password',
              style: TextStyle(
                color: Colors.white,
                fontSize: 18,
                fontWeight: FontWeight.w600,
              ),
            ),
          ],
        ),
      ),
      body: SafeArea(
        child: SingleChildScrollView(
          keyboardDismissBehavior: ScrollViewKeyboardDismissBehavior.onDrag,
          padding: const EdgeInsets.all(18),
          child: Obx(
            () => AnimatedSwitcher(
              duration: const Duration(milliseconds: 220),
              child: controller.isCodeSent.value
                  ? _buildResetStep()
                  : _buildEmailStep(),
            ),
          ),
        ),
      ),
    );
  }
}
