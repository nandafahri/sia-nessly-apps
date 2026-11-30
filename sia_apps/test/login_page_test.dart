import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:sia_nessly/controllers/login_controller.dart';
import 'package:sia_nessly/pages/login_page.dart';

void main() {
  setUp(() {
    Get.testMode = true;
    Get.reset();
    SharedPreferences.setMockInitialValues({});
  });

  tearDown(() {
    Get.reset();
  });

  Widget buildTestableLogin({Size size = const Size(390, 844)}) {
    return MediaQuery(
      data: MediaQueryData(size: size),
      child: const GetMaterialApp(
        home: LoginPage(),
      ),
    );
  }

  testWidgets('renders mobile portrait login page with expected branding and fields',
      (tester) async {
    tester.view.physicalSize = const Size(390, 844);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);
    addTearDown(tester.view.resetDevicePixelRatio);

    await tester.pumpWidget(buildTestableLogin());
    await tester.pumpAndSettle();

    expect(find.text('SISTEM INFORMASI AKADEMIK'), findsOneWidget);
    expect(find.text('SMA NEGERI 1'), findsOneWidget);
    expect(find.text('SLIYEG'), findsOneWidget);
    expect(find.text('PORTAL SISWA'), findsOneWidget);
    expect(find.text('Selamat Datang! 👋'), findsOneWidget);
    expect(find.text('NOMOR INDUK (NISN)'), findsOneWidget);
    expect(find.text('KATA SANDI'), findsOneWidget);
    expect(find.text('Ingat Saya di Perangkat Ini'), findsOneWidget);
    expect(find.text('Login Sebagai Siswa'), findsOneWidget);
    expect(find.text('Lupa Kata Sandi?'), findsOneWidget);
    expect(find.text('SMA Negeri 1 Sliyeg • Portal Akademik Terpadu'),
        findsOneWidget);
  });

  testWidgets('renders split two-column layout on wide screens',
      (tester) async {
    tester.view.physicalSize = const Size(900, 700);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);
    addTearDown(tester.view.resetDevicePixelRatio);

    await tester.pumpWidget(buildTestableLogin(size: const Size(900, 700)));
    await tester.pumpAndSettle();

    expect(find.text('Portal Nessly v2.5'), findsOneWidget);
    expect(find.text('© 2026 SMAN 1 Sliyeg'), findsOneWidget);
    expect(find.text('PORTAL SISWA'), findsOneWidget);
    expect(find.text('Login Sebagai Siswa'), findsOneWidget);
  });

  testWidgets('switching role tabs updates portal badge, field label, and CTA',
      (tester) async {
    tester.view.physicalSize = const Size(390, 844);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);
    addTearDown(tester.view.resetDevicePixelRatio);

    await tester.pumpWidget(buildTestableLogin());
    await tester.pumpAndSettle();

    await tester.tap(find.text('Admin'));
    await tester.pumpAndSettle();

    expect(find.text('PORTAL ADMIN'), findsOneWidget);
    expect(find.text('ALAMAT EMAIL'), findsOneWidget);
    expect(find.text('Login Sebagai Admin'), findsOneWidget);

    await tester.tap(find.text('Guru'));
    await tester.pumpAndSettle();

    expect(find.text('PORTAL GURU'), findsOneWidget);
    expect(find.text('NIP / ALAMAT EMAIL'), findsOneWidget);
    expect(find.text('Login Sebagai Guru'), findsOneWidget);

    await tester.tap(find.text('Siswa'));
    await tester.pumpAndSettle();

    expect(find.text('PORTAL SISWA'), findsOneWidget);
    expect(find.text('NOMOR INDUK (NISN)'), findsOneWidget);
    expect(find.text('Login Sebagai Siswa'), findsOneWidget);
  });

  testWidgets('toggles password visibility, remember me, and shows empty validation error',
      (tester) async {
    tester.view.physicalSize = const Size(390, 844);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);
    addTearDown(tester.view.resetDevicePixelRatio);

    await tester.pumpWidget(buildTestableLogin());
    await tester.pumpAndSettle();

    final passwordFieldFinder = find.byWidgetPredicate(
      (w) => w is TextField && w.decoration?.hintText == '••••••••••••',
    );
    expect(tester.widget<TextField>(passwordFieldFinder).obscureText, isTrue);

    await tester.tap(find.byIcon(Icons.visibility_off_outlined));
    await tester.pump();
    expect(tester.widget<TextField>(passwordFieldFinder).obscureText, isFalse);

    final controller = Get.find<LoginController>();
    expect(controller.rememberMe.value, isFalse);
    await tester.tap(find.text('Ingat Saya di Perangkat Ini'));
    await tester.pump();
    expect(controller.rememberMe.value, isTrue);

    await tester.ensureVisible(find.text('Login Sebagai Siswa'));
    await tester.tap(find.text('Login Sebagai Siswa'));
    await tester.pump();

    expect(find.text('NISN dan Kata Sandi wajib diisi.'), findsOneWidget);
  });

  testWidgets('tapping Lupa Kata Sandi opens Bantuan Kata Sandi sheet',
      (tester) async {
    tester.view.physicalSize = const Size(390, 844);
    tester.view.devicePixelRatio = 1.0;
    addTearDown(tester.view.resetPhysicalSize);
    addTearDown(tester.view.resetDevicePixelRatio);

    await tester.pumpWidget(buildTestableLogin());
    await tester.pumpAndSettle();

    await tester.ensureVisible(find.text('Lupa Kata Sandi?'));
    await tester.tap(find.text('Lupa Kata Sandi?'));
    await tester.pumpAndSettle();

    expect(find.text('Bantuan Kata Sandi'), findsOneWidget);
    expect(find.text('Verifikasi Akun Siswa'), findsOneWidget);
    expect(find.text('Ganti Kata Sandi'), findsOneWidget);
  });
}
