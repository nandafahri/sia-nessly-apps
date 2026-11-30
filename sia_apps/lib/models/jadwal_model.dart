class JadwalModel {
  final int id;
  final String hari;
  final String jamMulai;
  final String jamSelesai;
  final String namaMapel;
  final String namaKelas;
  final bool qrActive;
  final String? qrUrl;
  final String? qrExpiredAt;

  JadwalModel({
    required this.id,
    required this.hari,
    required this.jamMulai,
    required this.jamSelesai,
    required this.namaMapel,
    required this.namaKelas,
    required this.qrActive,
    this.qrUrl,
    this.qrExpiredAt,
  });

  static String _formatJam(dynamic raw) {
    if (raw == null) return "-";
    final str = raw.toString().trim();
    if (str.isEmpty) return "-";

    // Jika format "2026-12-01 07:40:00" atau "2026-12-01T07:40:00"
    final match = RegExp(r'(\d{2}:\d{2})').firstMatch(str);
    return match != null ? match.group(1)! : str;
  }

  static bool _parseBool(dynamic raw) {
    if (raw is bool) return raw;
    if (raw is int) return raw == 1;
    if (raw is String) {
      return raw.toLowerCase() == 'true' || raw == '1';
    }
    return false;
  }

  factory JadwalModel.fromJson(Map<String, dynamic> json) {
    final mapelMap = json["mapel"] is Map ? json["mapel"] as Map : null;
    final kelasMap = json["kelas"] is Map ? json["kelas"] as Map : null;

    return JadwalModel(
      id: int.tryParse(json["id"]?.toString() ?? "0") ?? 0,
      hari: (json["hari"] ?? "-").toString().trim(),
      jamMulai: _formatJam(json["jam_mulai"]),
      jamSelesai: _formatJam(json["jam_selesai"]),
      namaMapel: (mapelMap?["nama"] ??
              mapelMap?["nama_mapel"] ??
              json["nama_mapel"] ??
              "-")
          .toString(),
      namaKelas: (kelasMap?["nama_kelas"] ??
              kelasMap?["nama"] ??
              json["nama_kelas"] ??
              "-")
          .toString(),
      qrActive: _parseBool(json["qr_active"]),
      qrUrl: json["qr_url"]?.toString(),
      qrExpiredAt: json["qr_expired_at"]?.toString(),
    );
  }
}
