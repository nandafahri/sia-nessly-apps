import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'package:sia_nessly/pages/login_page.dart';
import 'package:sia_nessly/controllers/login_controller.dart';

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

Widget _wrapPage() {
  return const GetMaterialApp(home: LoginPage());
}

void _setUp() {
  Get.testMode = true;
  SharedPreferences.setMockInitialValues({});
}

void _tearDown() {
  Get.reset();
  Get.testMode = false;
}

// ---------------------------------------------------------------------------
// Tests
// ---------------------------------------------------------------------------

void main() {
  setUp(_setUp);
  tearDown(_tearDown);

  // ── 1. Render semua elemen utama ────────────────────────────────────────
  testWidgets('Renders logo, title, fields, checkbox, button, and lupa link',
      (tester) async {
    await tester.pumpWidget(_wrapPage());
    await tester.pumpAndSettle();

    // Logo
    expect(find.byType(Image), findsOneWidget);

    // Judul
    expect(find.text('SMA Negeri 1 Sliyeg'), findsOneWidget);
    expect(find.text('Portal Siswa Nessly'), findsWidgets);

    // Label input
    expect(find.text('NISN'), findsOneWidget);
    expect(find.text('Kata Sandi'), findsOneWidget);

    // TextField: NISN + Password
    expect(find.byType(TextField), findsNWidgets(2));

    // Ingat Saya
    expect(find.text('Ingat Saya di Perangkat Ini'), findsOneWidget);

    // LOGIN button
    expect(find.text('LOGIN'), findsOneWidget);

    // Lupa Kata Sandi?
    expect(find.text('Lupa Kata Sandi?'), findsOneWidget);
  });

  // ── 2. Error banner ditampilkan saat field kosong ───────────────────────
  testWidgets('Shows inline error banner when fields are empty on login',
      (tester) async {
    await tester.pumpWidget(_wrapPage());
    await tester.pumpAndSettle();

    // Tap login tanpa isi field
    await tester.tap(find.text('LOGIN'));
    await tester.pumpAndSettle();

    final loginC = Get.find<LoginController>();
    expect(loginC.errorMessage.value, isNotEmpty);
    expect(find.text('NISN dan Password wajib diisi.'), findsOneWidget);
  });

  // ── 3. Toggle visibilitas password ─────────────────────────────────────
  testWidgets('Toggles password visibility when eye icon tapped',
      (tester) async {
    await tester.pumpWidget(_wrapPage());
    await tester.pumpAndSettle();

    // Password field awalnya obscure – cari icon visibility_off
    expect(find.byIcon(Icons.visibility_off_outlined), findsOneWidget);

    await tester.tap(find.byIcon(Icons.visibility_off_outlined));
    await tester.pumpAndSettle();

    // Setelah tap, icon berganti jadi visibility
    expect(find.byIcon(Icons.visibility_outlined), findsOneWidget);
    expect(find.byIcon(Icons.visibility_off_outlined), findsNothing);
  });

  // ── 4. Toggle Ingat Saya ─────────────────────────────────────────────
  testWidgets('Toggles rememberMe when Ingat Saya row is tapped',
      (tester) async {
    await tester.pumpWidget(_wrapPage());
    await tester.pumpAndSettle();

    final loginC = Get.find<LoginController>();
    expect(loginC.rememberMe.value, isFalse);

    await tester.tap(find.text('Ingat Saya di Perangkat Ini'));
    await tester.pumpAndSettle();

    expect(loginC.rememberMe.value, isTrue);

    // Tap lagi → kembali false
    await tester.tap(find.text('Ingat Saya di Perangkat Ini'));
    await tester.pumpAndSettle();

    expect(loginC.rememberMe.value, isFalse);
  });

  // ── 5. Bottom sheet Lupa Kata Sandi ─────────────────────────────────
  testWidgets('Tapping Lupa Kata Sandi shows bottom sheet with two options',
      (tester) async {
    await tester.pumpWidget(_wrapPage());
    await tester.pumpAndSettle();

    await tester.tap(find.text('Lupa Kata Sandi?'));
    await tester.pumpAndSettle();

    // Sheet harus muncul dengan judul dan dua opsi
    expect(find.text('Bantuan Kata Sandi'), findsOneWidget);
    expect(find.text('Verifikasi Akun Siswa'), findsOneWidget);
    expect(find.text('Ganti Kata Sandi'), findsOneWidget);
  });

  // ── 6. Error banner bisa ditutup ────────────────────────────────────
  testWidgets('Error banner closes when X is tapped', (tester) async {
    await tester.pumpWidget(_wrapPage());
    await tester.pumpAndSettle();

    // Trigger error
    await tester.tap(find.text('LOGIN'));
    await tester.pumpAndSettle();

    expect(find.byIcon(Icons.close_rounded), findsOneWidget);

    await tester.tap(find.byIcon(Icons.close_rounded));
    await tester.pumpAndSettle();

    // Error banner harus hilang
    final loginC = Get.find<LoginController>();
    expect(loginC.errorMessage.value, isEmpty);
    expect(find.byIcon(Icons.close_rounded), findsNothing);
  });
}
