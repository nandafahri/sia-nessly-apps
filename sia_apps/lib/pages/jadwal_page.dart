import 'package:flutter/material.dart';
import 'package:get/get.dart';
import '../controllers/jadwal_controller.dart';
import '../models/jadwal_model.dart';

const Color kPrimaryColor = Color(0xFF42A5F5);
const Color kBackgroundColor = Colors.black;
const Color kCardColor = Color(0xFF161616);

class JadwalPage extends StatefulWidget {
  final bool showBackButton;

  const JadwalPage({super.key, this.showBackButton = true});

  @override
  State<JadwalPage> createState() => _JadwalPageState();
}

class _JadwalPageState extends State<JadwalPage> {
  late final JadwalController c;

  @override
  void initState() {
    super.initState();
    c = Get.isRegistered<JadwalController>()
        ? Get.find<JadwalController>()
        : Get.put(JadwalController());

    WidgetsBinding.instance.addPostFrameCallback((_) {
      c.resetToToday();
    });
  }

  // ================= DAY SELECTOR =================
  Widget _buildDaySelector() {
    return Obx(() {
      final activeDay = c.selectedDay.value;

      return SizedBox(
        height: 46,
        child: ListView.builder(
          scrollDirection: Axis.horizontal,
          itemCount: c.days.length,
          itemBuilder: (_, index) {
            final day = c.days[index];
            final isActive = activeDay == day;

            return Padding(
              padding: const EdgeInsets.only(right: 10),
              child: Material(
                color: isActive ? kPrimaryColor : Colors.white10,
                borderRadius: BorderRadius.circular(14),
                child: InkWell(
                  borderRadius: BorderRadius.circular(14),
                  onTap: () => c.selectDay(day),
                  child: Container(
                    padding: const EdgeInsets.symmetric(horizontal: 16),
                    alignment: Alignment.center,
                    child: Text(
                      day,
                      style: TextStyle(
                        color: isActive ? Colors.black : Colors.white70,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                ),
              ),
            );
          },
        ),
      );
    });
  }

  // ================= JADWAL ITEM =================
  Widget _buildJadwalItem(JadwalModel item) {
    return Container(
      margin: const EdgeInsets.only(bottom: 14),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: kCardColor,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: Colors.white12),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                item.hari,
                style: const TextStyle(
                  color: kPrimaryColor,
                  fontWeight: FontWeight.bold,
                ),
              ),
              Text(
                "${item.jamMulai} - ${item.jamSelesai}",
                style: const TextStyle(color: Colors.white70),
              ),
            ],
          ),
          const SizedBox(height: 10),
          Text(
            item.namaMapel,
            style: const TextStyle(
              color: Colors.white,
              fontSize: 18,
              fontWeight: FontWeight.w600,
            ),
          ),
          if (item.qrActive == true) ...[
            const SizedBox(height: 8),
            Row(
              children: const [
                Icon(Icons.qr_code, color: Colors.greenAccent, size: 18),
                SizedBox(width: 6),
                Text(
                  "QR Aktif",
                  style: TextStyle(color: Colors.greenAccent),
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }

  // ================= EMPTY / ERROR STATE =================
  Widget _buildEmptyState() {
    final err = c.errorMessage.value;
    final currentKelas = c.kelasId.value;
    final dayName = c.selectedDay.value;

    return ListView(
      children: [
        const SizedBox(height: 80),
        Center(
          child: Column(
            children: [
              Icon(
                err.isNotEmpty ? Icons.error_outline : Icons.event_busy,
                color: err.isNotEmpty ? Colors.redAccent : Colors.white54,
                size: 42,
              ),
              const SizedBox(height: 12),
              Text(
                err.isNotEmpty ? err : "Tidak ada jadwal pada hari $dayName",
                textAlign: TextAlign.center,
                style: const TextStyle(color: Colors.white70, fontSize: 15),
              ),
              if (currentKelas.isNotEmpty) ...[
                const SizedBox(height: 6),
                Text(
                  "Kelas ID: $currentKelas • Total jadwal dimuat: ${c.jadwalList.length}",
                  style: const TextStyle(color: Colors.white38, fontSize: 12),
                ),
              ],
              const SizedBox(height: 16),
              ElevatedButton.icon(
                style: ElevatedButton.styleFrom(
                  backgroundColor: kPrimaryColor,
                  foregroundColor: Colors.black,
                ),
                onPressed: () {
                  if (c.kelasId.value.isEmpty) {
                    c.loadInitialData();
                  } else {
                    c.fetchJadwal();
                  }
                },
                icon: const Icon(Icons.refresh, size: 18),
                label: const Text("Muat Ulang"),
              ),
            ],
          ),
        ),
      ],
    );
  }

  // ================= MAIN UI =================
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: kBackgroundColor,
      appBar: AppBar(
        backgroundColor: Colors.black,
        elevation: 0,
        automaticallyImplyLeading: false,
        titleSpacing: 0,
        title: Row(
          children: [
            if (widget.showBackButton)
              Padding(
                padding: const EdgeInsets.only(left: 12),
                child: GestureDetector(
                  onTap: () => Get.back(),
                  child: Container(
                    width: 32,
                    height: 32,
                    decoration: BoxDecoration(
                      color: Colors.white10,
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: const Icon(
                      Icons.arrow_back_rounded,
                      color: Colors.white,
                    ),
                  ),
                ),
              ),
            const SizedBox(width: 16),
            const Text(
              "Jadwal",
              style: TextStyle(
                color: Colors.white,
                fontSize: 18,
                fontWeight: FontWeight.w600,
              ),
            ),
          ],
        ),
      ),
      body: Padding(
        padding: const EdgeInsets.all(20),
        child: Obx(() {
          if (c.isLoading.value) {
            return const Center(
              child: CircularProgressIndicator(
                color: kPrimaryColor,
              ),
            );
          }

          return Column(
            children: [
              _buildDaySelector(),
              const SizedBox(height: 20),
              Expanded(
                child: RefreshIndicator(
                  color: kPrimaryColor,
                  backgroundColor: kCardColor,
                  onRefresh: () async {
                    if (c.kelasId.value.isEmpty) {
                      await c.loadInitialData();
                    } else {
                      await c.fetchJadwal();
                    }
                  },
                  child: c.filteredJadwal.isEmpty
                      ? _buildEmptyState()
                      : ListView.builder(
                          itemCount: c.filteredJadwal.length,
                          itemBuilder: (_, i) =>
                              _buildJadwalItem(c.filteredJadwal[i]),
                        ),
                ),
              ),
            ],
          );
        }),
      ),
    );
  }
}
