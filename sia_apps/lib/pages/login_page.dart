import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';

import '../controllers/login_controller.dart';
import 'auth_verification_page.dart';
import 'change_password_page.dart';

class LoginPage extends StatefulWidget {
  const LoginPage({super.key});

  @override
  State<LoginPage> createState() => _LoginPageState();
}

class _LoginPageState extends State<LoginPage> {
  // Palet warna utama sesuai referensi desain Portal Nessly v2.5
  static const Color _bgDark = Color(0xFF090F1E);
  static const Color _bgBrandTop = Color(0xFF0A142F);
  static const Color _bgBrandBottom = Color(0xFF0C1A3D);
  static const Color _surfaceSegmented = Color(0xFF111A2E);
  static const Color _surfaceInput = Color(0xFF1A2234);
  static const Color _borderSubtle = Color(0x18FFFFFF);
  static const Color _borderInput = Color(0x24FFFFFF);
  static const Color _blueLight = Color(0xFF60A5FA);
  static const Color _bluePrimary = Color(0xFF3B82F6);
  static const Color _blueDeep = Color(0xFF2563EB);
  static const Color _goldAccent = Color(0xFFFBBF24);
  static const Color _textMuted = Color(0xFF94A3B8);
  static const Color _textDim = Color(0xFF64748B);

  late final LoginController loginC;
  late final TextEditingController _identifierController;
  late final TextEditingController _passwordController;
  Worker? _savedIdWorker;

  bool isPasswordVisible = false;

  @override
  void initState() {
    super.initState();
    loginC = Get.isRegistered<LoginController>()
        ? Get.find<LoginController>()
        : Get.put(LoginController());

    final initialId = loginC.selectedRole.value == LoginRole.siswa
        ? loginC.nisn.value
        : loginC.identifier.value;

    _identifierController = TextEditingController(text: initialId);
    _passwordController = TextEditingController(text: loginC.password.value);

    _savedIdWorker = ever<String>(loginC.savedIdentifier, (savedVal) {
      if (!mounted) return;
      if (loginC.selectedRole.value == LoginRole.siswa &&
          _identifierController.text.isEmpty &&
          savedVal.isNotEmpty) {
        _identifierController.text = savedVal;
      }
    });
  }

  @override
  void dispose() {
    _savedIdWorker?.dispose();
    _identifierController.dispose();
    _passwordController.dispose();
    super.dispose();
  }

  void _onRoleChanged(LoginRole role) {
    if (loginC.selectedRole.value == role) return;
    loginC.selectRole(role);

    if (role == LoginRole.siswa && loginC.savedIdentifier.value.isNotEmpty) {
      _identifierController.text = loginC.savedIdentifier.value;
      loginC.setIdentifier(loginC.savedIdentifier.value);
    } else {
      _identifierController.clear();
      loginC.setIdentifier('');
    }
  }

  void _showForgotPasswordSheet() {
    showModalBottomSheet<void>(
      context: context,
      backgroundColor: const Color(0xFF0F172A),
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(22)),
      ),
      builder: (sheetContext) {
        return SafeArea(
          child: Padding(
            padding: const EdgeInsets.fromLTRB(20, 14, 20, 24),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Center(
                  child: Container(
                    width: 40,
                    height: 4,
                    decoration: BoxDecoration(
                      color: Colors.white24,
                      borderRadius: BorderRadius.circular(999),
                    ),
                  ),
                ),
                const SizedBox(height: 18),
                const Text(
                  'Bantuan Kata Sandi',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 18,
                    fontWeight: FontWeight.w700,
                  ),
                ),
                const SizedBox(height: 6),
                const Text(
                  'Pilih opsi pemulihan akun atau hubungi admin tata usaha SMA Negeri 1 Sliyeg jika Anda lupa kata sandi.',
                  style: TextStyle(
                    color: _textMuted,
                    fontSize: 13,
                    height: 1.45,
                  ),
                ),
                const SizedBox(height: 18),
                _buildSheetActionTile(
                  icon: Icons.verified_user_outlined,
                  title: 'Verifikasi Akun Siswa',
                  subtitle: 'Cocokkan email dan nomor telepon terdaftar',
                  onTap: () {
                    Navigator.pop(sheetContext);
                    Get.to(() => const AuthVerificationPage());
                  },
                ),
                const SizedBox(height: 10),
                _buildSheetActionTile(
                  icon: Icons.lock_reset_rounded,
                  title: 'Ganti Kata Sandi',
                  subtitle: 'Perbarui kata sandi dengan kata sandi lama',
                  onTap: () {
                    Navigator.pop(sheetContext);
                    Get.to(() => const ChangePasswordPage());
                  },
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Widget _buildSheetActionTile({
    required IconData icon,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
  }) {
    return Material(
      color: _surfaceInput,
      borderRadius: BorderRadius.circular(14),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(14),
        child: Container(
          padding: const EdgeInsets.all(14),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: _borderSubtle),
          ),
          child: Row(
            children: [
              Container(
                width: 40,
                height: 40,
                decoration: BoxDecoration(
                  color: _bluePrimary.withOpacity(0.15),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Icon(icon, color: _blueLight, size: 20),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      title,
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 14,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      subtitle,
                      style: const TextStyle(
                        color: _textMuted,
                        fontSize: 12,
                      ),
                    ),
                  ],
                ),
              ),
              const Icon(Icons.chevron_right_rounded, color: _textMuted),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.light.copyWith(
        statusBarColor: Colors.transparent,
      ),
      child: Scaffold(
        backgroundColor: _bgDark,
        resizeToAvoidBottomInset: true,
        body: LayoutBuilder(
          builder: (context, constraints) {
            final isSplitLayout = constraints.maxWidth >= 600;
            if (isSplitLayout) {
              return _buildSplitLayout();
            }
            return _buildMobileLayout();
          },
        ),
      ),
    );
  }

  // ===========================================================================
  // LAYOUT 2 KOLOM (TABLET / LANDSCAPE / LAYAR LEBAR)
  // ===========================================================================

  Widget _buildSplitLayout() {
    return Row(
      children: [
        Expanded(
          flex: 42,
          child: _buildBrandingPanel(isCompact: false),
        ),
        Expanded(
          flex: 58,
          child: SafeArea(
            left: false,
            child: Center(
              child: SingleChildScrollView(
                keyboardDismissBehavior:
                    ScrollViewKeyboardDismissBehavior.onDrag,
                padding: const EdgeInsets.symmetric(
                  horizontal: 32,
                  vertical: 28,
                ),
                child: ConstrainedBox(
                  constraints: const BoxConstraints(maxWidth: 440),
                  child: _buildFormSection(isCompact: false),
                ),
              ),
            ),
          ),
        ),
      ],
    );
  }

  // ===========================================================================
  // LAYOUT MOBILE PORTRAIT (HERO BRANDING DI ATAS, FORM DI BAWAH)
  // ===========================================================================

  Widget _buildMobileLayout() {
    return SingleChildScrollView(
      keyboardDismissBehavior: ScrollViewKeyboardDismissBehavior.onDrag,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          _buildBrandingPanel(isCompact: true),
          Padding(
            padding: const EdgeInsets.fromLTRB(22, 22, 22, 24),
            child: SafeArea(
              top: false,
              child: _buildFormSection(isCompact: true),
            ),
          ),
        ],
      ),
    );
  }

  // ===========================================================================
  // PANEL BRANDING SEKOLAH (KIRI / ATAS)
  // ===========================================================================

  Widget _buildBrandingPanel({required bool isCompact}) {
    final logoBoxSize = isCompact ? 84.0 : 106.0;

    return Container(
      width: double.infinity,
      decoration: BoxDecoration(
        color: _bgBrandTop,
        border: Border(
          right: isCompact
              ? BorderSide.none
              : const BorderSide(color: _borderSubtle, width: 1),
          bottom: isCompact
              ? const BorderSide(color: _borderSubtle, width: 1)
              : BorderSide.none,
        ),
      ),
      child: Stack(
        fit: isCompact ? StackFit.loose : StackFit.expand,
        children: [
          Positioned.fill(
            child: Opacity(
              opacity: 0.20,
              child: ColorFiltered(
                colorFilter: const ColorFilter.mode(
                  Color(0xFF1E3A8A),
                  BlendMode.saturation,
                ),
                child: Image.asset(
                  'assets/bg_school.jpg',
                  fit: BoxFit.cover,
                ),
              ),
            ),
          ),
          Positioned.fill(
            child: DecoratedBox(
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  begin: Alignment.topCenter,
                  end: Alignment.bottomCenter,
                  colors: [
                    _bgBrandTop.withOpacity(0.84),
                    _bgBrandBottom.withOpacity(0.92),
                    _bgDark.withOpacity(0.96),
                  ],
                ),
              ),
            ),
          ),
          if (isCompact)
            SafeArea(
              bottom: false,
              child: Padding(
                padding: const EdgeInsets.symmetric(
                  horizontal: 20,
                  vertical: 18,
                ),
                child: _buildBrandingContent(
                  isCompact: true,
                  logoBoxSize: logoBoxSize,
                ),
              ),
            )
          else
            SafeArea(
              right: false,
              child: CustomScrollView(
                slivers: [
                  SliverFillRemaining(
                    hasScrollBody: false,
                    child: Padding(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 24,
                        vertical: 24,
                      ),
                      child: _buildBrandingContent(
                        isCompact: false,
                        logoBoxSize: logoBoxSize,
                      ),
                    ),
                  ),
                ],
              ),
            ),
        ],
      ),
    );
  }

  Widget _buildBrandingContent({
    required bool isCompact,
    required double logoBoxSize,
  }) {
    return Column(
      mainAxisAlignment: isCompact
          ? MainAxisAlignment.center
          : MainAxisAlignment.spaceBetween,
      children: [
        _buildAcademicPill(),
        SizedBox(height: isCompact ? 18 : 24),
        Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            _buildSchoolLogoCard(logoBoxSize),
            SizedBox(height: isCompact ? 14 : 20),
            const Text(
              'SMA NEGERI 1',
              textAlign: TextAlign.center,
              style: TextStyle(
                color: Colors.white,
                fontSize: 21,
                fontWeight: FontWeight.w800,
                letterSpacing: 0.8,
                height: 1.15,
              ),
            ),
            const SizedBox(height: 2),
            const Text(
              'SLIYEG',
              textAlign: TextAlign.center,
              style: TextStyle(
                color: _goldAccent,
                fontSize: 19,
                fontWeight: FontWeight.w800,
                letterSpacing: 2.2,
              ),
            ),
            const SizedBox(height: 10),
            Container(
              width: 54,
              height: 3.5,
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(999),
                gradient: const LinearGradient(
                  colors: [_bluePrimary, _goldAccent],
                ),
              ),
            ),
            const SizedBox(height: 10),
            Text(
              '"UDYOGA VINAYASCA\nKAMADUGHA"',
              textAlign: TextAlign.center,
              style: TextStyle(
                color: Colors.white.withOpacity(0.68),
                fontSize: 11.5,
                fontStyle: FontStyle.italic,
                letterSpacing: 0.6,
                height: 1.4,
              ),
            ),
          ],
        ),
        if (!isCompact) ...[
          const SizedBox(height: 24),
          const Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Flexible(
                child: Text(
                  'Portal Nessly v2.5',
                  style: TextStyle(
                    color: _textDim,
                    fontSize: 11,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ),
              SizedBox(width: 8),
              Flexible(
                child: Text(
                  '© 2026 SMAN 1 Sliyeg',
                  textAlign: TextAlign.end,
                  style: TextStyle(
                    color: _textDim,
                    fontSize: 11,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ),
            ],
          ),
        ],
      ],
    );
  }

  Widget _buildAcademicPill() {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 7),
      decoration: BoxDecoration(
        color: const Color(0xFF13244A).withOpacity(0.85),
        borderRadius: BorderRadius.circular(999),
        border: Border.all(
          color: _bluePrimary.withOpacity(0.35),
        ),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: const [
          Icon(
            Icons.school_rounded,
            size: 14,
            color: _blueLight,
          ),
          SizedBox(width: 7),
          Text(
            'SISTEM INFORMASI AKADEMIK',
            style: TextStyle(
              color: Color(0xFFBFDBFE),
              fontSize: 10.5,
              fontWeight: FontWeight.w700,
              letterSpacing: 1.0,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSchoolLogoCard(double size) {
    return Container(
      width: size,
      height: size,
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(22),
        gradient: const LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [
            Color(0xFF3E568C),
            Color(0xFF233560),
          ],
        ),
        border: Border.all(
          color: Colors.white.withOpacity(0.22),
          width: 1.2,
        ),
        boxShadow: [
          BoxShadow(
            color: _blueDeep.withOpacity(0.28),
            blurRadius: 24,
            offset: const Offset(0, 10),
          ),
        ],
      ),
      child: Image.asset(
        'assets/logo_sma.png',
        fit: BoxFit.contain,
      ),
    );
  }

  // ===========================================================================
  // PANEL FORM LOGIN (KANAN / BAWAH)
  // ===========================================================================

  Widget _buildFormSection({required bool isCompact}) {
    return Obx(() {
      final role = loginC.selectedRole.value;
      final isLoading = loginC.loading.value;
      final err = loginC.errorMessage.value;

      return Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          // Badge Portal + Versi ringkas di mobile
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              _buildPortalBadge(role),
              if (isCompact)
                const Text(
                  'Portal Nessly v2.5',
                  style: TextStyle(
                    color: _textDim,
                    fontSize: 11,
                    fontWeight: FontWeight.w500,
                  ),
                ),
            ],
          ),
          const SizedBox(height: 16),

          // Tab Role: Admin | Guru | Siswa
          _buildRoleSelector(role),
          const SizedBox(height: 22),

          // Judul & Subjudul
          const Text(
            'Selamat Datang! 👋',
            style: TextStyle(
              color: Colors.white,
              fontSize: 25,
              fontWeight: FontWeight.w800,
              letterSpacing: -0.4,
            ),
          ),
          const SizedBox(height: 6),
          Text(
            role.subtitle,
            style: const TextStyle(
              color: _textMuted,
              fontSize: 13.5,
              height: 1.45,
            ),
          ),
          const SizedBox(height: 20),

          // Banner Error (jika ada)
          if (err.isNotEmpty) ...[
            _buildErrorBanner(err),
            const SizedBox(height: 16),
          ],

          // Field Identitas (NISN / NIP / Email)
          _buildFieldLabel(role.identifierLabel),
          const SizedBox(height: 8),
          TextField(
            controller: _identifierController,
            onChanged: loginC.setIdentifier,
            keyboardType: role.keyboardType,
            textInputAction: TextInputAction.next,
            style: const TextStyle(
              color: Colors.white,
              fontSize: 14,
              fontWeight: FontWeight.w500,
            ),
            decoration: _inputDecoration(
              hint: role.identifierHint,
              icon: role.fieldIcon,
            ),
          ),
          const SizedBox(height: 16),

          // Field Kata Sandi
          _buildFieldLabel('KATA SANDI'),
          const SizedBox(height: 8),
          TextField(
            controller: _passwordController,
            onChanged: loginC.setPassword,
            obscureText: !isPasswordVisible,
            textInputAction: TextInputAction.done,
            onSubmitted: (_) {
              if (!isLoading) loginC.login();
            },
            style: const TextStyle(
              color: Colors.white,
              fontSize: 14,
              fontWeight: FontWeight.w500,
            ),
            decoration: _inputDecoration(
              hint: '••••••••••••',
              icon: Icons.lock_outline_rounded,
              suffix: IconButton(
                onPressed: () {
                  setState(() {
                    isPasswordVisible = !isPasswordVisible;
                  });
                },
                icon: Icon(
                  isPasswordVisible
                      ? Icons.visibility_outlined
                      : Icons.visibility_off_outlined,
                  color: _textMuted,
                  size: 20,
                ),
              ),
            ),
          ),
          const SizedBox(height: 14),

          // Checkbox Ingat Saya di Perangkat Ini
          _buildRememberMeRow(),
          const SizedBox(height: 18),

          // Tombol Utama Login
          _buildLoginButton(role, isLoading),
          const SizedBox(height: 22),

          // Pembatas
          const Divider(
            color: _borderSubtle,
            height: 1,
            thickness: 1,
          ),
          const SizedBox(height: 18),

          // Lupa Kata Sandi?
          Center(
            child: InkWell(
              onTap: _showForgotPasswordSheet,
              borderRadius: BorderRadius.circular(8),
              child: Padding(
                padding: const EdgeInsets.symmetric(
                  horizontal: 10,
                  vertical: 6,
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: const [
                    Icon(
                      Icons.vpn_key_rounded,
                      size: 16,
                      color: Color(0xFFCBD5E1),
                    ),
                    SizedBox(width: 8),
                    Text(
                      'Lupa Kata Sandi?',
                      style: TextStyle(
                        color: Color(0xFFCBD5E1),
                        fontSize: 13.5,
                        fontWeight: FontWeight.w500,
                        decoration: TextDecoration.underline,
                        decorationColor: Color(0xFFCBD5E1),
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ),
          const SizedBox(height: 18),

          // Footer
          const Text(
            'SMA Negeri 1 Sliyeg • Portal Akademik Terpadu',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: _textDim,
              fontSize: 11.5,
            ),
          ),
          if (isCompact) ...[
            const SizedBox(height: 4),
            const Text(
              '© 2026 SMAN 1 Sliyeg',
              textAlign: TextAlign.center,
              style: TextStyle(
                color: _textDim,
                fontSize: 11,
              ),
            ),
          ],
        ],
      );
    });
  }

  Widget _buildPortalBadge(LoginRole role) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
      decoration: BoxDecoration(
        color: const Color(0xFF112143),
        borderRadius: BorderRadius.circular(999),
        border: Border.all(
          color: _bluePrimary.withOpacity(0.38),
        ),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(
            role.portalIcon,
            size: 14,
            color: _blueLight,
          ),
          const SizedBox(width: 7),
          Text(
            role.portalBadge,
            style: const TextStyle(
              color: Color(0xFFBFDBFE),
              fontSize: 11,
              fontWeight: FontWeight.w700,
              letterSpacing: 0.9,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildRoleSelector(LoginRole activeRole) {
    return Container(
      padding: const EdgeInsets.all(4),
      decoration: BoxDecoration(
        color: _surfaceSegmented,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: _borderSubtle),
      ),
      child: Row(
        children: LoginRole.values.map((role) {
          final isSelected = role == activeRole;
          return Expanded(
            child: GestureDetector(
              onTap: () => _onRoleChanged(role),
              child: AnimatedContainer(
                duration: const Duration(milliseconds: 200),
                curve: Curves.easeOut,
                padding: const EdgeInsets.symmetric(vertical: 10),
                decoration: BoxDecoration(
                  borderRadius: BorderRadius.circular(10),
                  gradient: isSelected
                      ? const LinearGradient(
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                          colors: [_bluePrimary, _blueDeep],
                        )
                      : null,
                  boxShadow: isSelected
                      ? [
                          BoxShadow(
                            color: _blueDeep.withOpacity(0.4),
                            blurRadius: 12,
                            offset: const Offset(0, 4),
                          ),
                        ]
                      : null,
                ),
                child: FittedBox(
                  fit: BoxFit.scaleDown,
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Icon(
                        role.tabIcon,
                        size: 16,
                        color: isSelected ? Colors.white : _textMuted,
                      ),
                      const SizedBox(width: 6),
                      Text(
                        role.label,
                        style: TextStyle(
                          color: isSelected ? Colors.white : _textMuted,
                          fontSize: 13,
                          fontWeight:
                              isSelected ? FontWeight.w700 : FontWeight.w500,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
          );
        }).toList(),
      ),
    );
  }

  Widget _buildErrorBanner(String message) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
      decoration: BoxDecoration(
        color: const Color(0xFF7F1D1D).withOpacity(0.32),
        borderRadius: BorderRadius.circular(12),
        border: Border.all(
          color: const Color(0xFFEF4444).withOpacity(0.45),
        ),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Padding(
            padding: EdgeInsets.only(top: 1),
            child: Icon(
              Icons.error_outline_rounded,
              color: Color(0xFFFCA5A5),
              size: 18,
            ),
          ),
          const SizedBox(width: 10),
          Expanded(
            child: Text(
              message,
              style: const TextStyle(
                color: Color(0xFFFECACA),
                fontSize: 12.5,
                height: 1.4,
              ),
            ),
          ),
          GestureDetector(
            onTap: loginC.clearError,
            child: const Icon(
              Icons.close_rounded,
              color: Color(0xFFFCA5A5),
              size: 16,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildFieldLabel(String text) {
    return Text(
      text,
      style: const TextStyle(
        color: _textMuted,
        fontSize: 11.5,
        fontWeight: FontWeight.w700,
        letterSpacing: 0.9,
      ),
    );
  }

  Widget _buildRememberMeRow() {
    final checked = loginC.rememberMe.value;
    return InkWell(
      onTap: () => loginC.toggleRememberMe(!checked),
      borderRadius: BorderRadius.circular(8),
      child: Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            AnimatedContainer(
              duration: const Duration(milliseconds: 160),
              width: 20,
              height: 20,
              decoration: BoxDecoration(
                color: checked ? Colors.white : Colors.transparent,
                borderRadius: BorderRadius.circular(6),
                border: Border.all(
                  color: checked ? Colors.white : _textDim,
                  width: 1.5,
                ),
              ),
              child: checked
                  ? const Icon(
                      Icons.check_rounded,
                      size: 15,
                      color: _bgDark,
                    )
                  : null,
            ),
            const SizedBox(width: 10),
            const Flexible(
              child: Text(
                'Ingat Saya di Perangkat Ini',
                style: TextStyle(
                  color: Color(0xFFCBD5E1),
                  fontSize: 13,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildLoginButton(LoginRole role, bool isLoading) {
    return Container(
      height: 52,
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(14),
        gradient: isLoading
            ? LinearGradient(
                colors: [
                  _bluePrimary.withOpacity(0.45),
                  _blueDeep.withOpacity(0.45),
                ],
              )
            : const LinearGradient(
                begin: Alignment.centerLeft,
                end: Alignment.centerRight,
                colors: [_bluePrimary, _blueDeep],
              ),
        boxShadow: isLoading
            ? null
            : [
                BoxShadow(
                  color: _blueDeep.withOpacity(0.38),
                  blurRadius: 18,
                  offset: const Offset(0, 8),
                ),
              ],
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: isLoading ? null : loginC.login,
          borderRadius: BorderRadius.circular(14),
          child: Center(
            child: isLoading
                ? const SizedBox(
                    width: 22,
                    height: 22,
                    child: CircularProgressIndicator(
                      strokeWidth: 2.4,
                      color: Colors.white,
                    ),
                  )
                : Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Text(
                        role.buttonText,
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 15,
                          fontWeight: FontWeight.w700,
                          letterSpacing: 0.2,
                        ),
                      ),
                      const SizedBox(width: 10),
                      const Icon(
                        Icons.arrow_forward_rounded,
                        color: Colors.white,
                        size: 18,
                      ),
                    ],
                  ),
          ),
        ),
      ),
    );
  }

  InputDecoration _inputDecoration({
    required String hint,
    required IconData icon,
    Widget? suffix,
  }) {
    return InputDecoration(
      hintText: hint,
      hintStyle: const TextStyle(
        color: _textDim,
        fontSize: 13.5,
      ),
      filled: true,
      fillColor: _surfaceInput,
      contentPadding: const EdgeInsets.symmetric(
        horizontal: 16,
        vertical: 15,
      ),
      prefixIcon: Icon(
        icon,
        color: _textMuted,
        size: 20,
      ),
      suffixIcon: suffix,
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: _borderInput),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: _borderInput),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(
          color: _bluePrimary,
          width: 1.5,
        ),
      ),
    );
  }
}
