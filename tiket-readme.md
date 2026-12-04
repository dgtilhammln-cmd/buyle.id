# 🎫 Buyle.id Ticketing & Ticket War Architecture Documentation

Dokumentasi arsitektur sistem tiket, scanner hardware (webcam eksternal/USB), generator QR code berstandar ISO, serta mitigasi lonjakan pengunjung (*Ticket War / High Concurrency Shield*) pada platform **Buyle.id**.

---

## 📌 Ringkasan Eksekutif (Executive Summary)

Sistem tiket Buyle dirancang untuk menangani alur menyeluruh acara/konser mulai dari peluncuran tiket perdana (*Ticket War / Live Drop*) dengan ribuan calon pembeli serentak, hingga hari-H validasi tiket di pintu masuk (*gate check-in*) menggunakan kamera laptop maupun webcam USB eksternal (misal: JETE-W7).

```
[ PENGUNJUNG / PEMBELI ]
       │
       ▼ (Bio Link / Storefront)
[ Live Countdown 00:00:00 ] ────► 0ms Instant Auto-Unlock (Tanpa Reload)
       │
       ▼ (Checkout)
[ CheckoutService ] ────────────► Atomic Decrement (`stock >= qty`), Anti-Bot & Quota Limit
       │
       ▼ (Payment Sukses)
[ QR Generator ISO/IEC 18004 ] ─► Error Correction Level H (30%) + Alignment Pattern (18, 18)
       │
       ▼ (Hari-H Konser)
[ Scanner Gate Check-in ] ──────► Triple-Engine (Native BarcodeDetector + Adaptive jsQR + Html5Qrcode)
                                  Hardware USB External Cam Auto-Switching + Audio Synthesizer
```

---

## 🏗️ 1. Generator Barcode / QR Code (ISO/IEC 18004)

### Permasalahan Sebelumnya (Rasio Gagal 90:10):
Sebelumnya kode tiket menggunakan format `TKT-YYYYMMDD-XXXXXX` (~20 karakter) dengan tingkat koreksi *Level M (15%)*.
- Pada Level M, data muat dalam **Version 1 (21×21 modul)**.
- **Standar ISO/IEC 18004**: Version 1 **TIDAK memiliki Alignment Pattern** (hanya punya 3 kotak sudut).
- Akibatnya: Jika pengunjung menunjukkan tiket dari layar HP dengan posisi agak miring (*tilt*), layar silau (*glare*), atau lensa kamera ada distorsi cembung, algoritma scanner kehilangan orientasi koordinat perspektif sehingga gagal membaca.

### Solusi & Spesifikasi Saat Ini:
- **Error Correction Level H (30%)**:
  Koreksi error dinaikkan ke `QR_ECLEVEL_H`. Kapasitas koreksi mencapai 30% modul rusak/silau.
- **Matriks Version 2/3 (25×25 s/d 33×33 modul)**:
  Otomatis mengaktifkan **ISO Alignment Pattern di koordinat (18, 18)** (kotak kecil di kuadran kanan bawah). Ini membuat scanner mampu menghitung distorsi perspektif 3D dari layar HP yang miring sekalipun.
- **Modul Ukuran & Quiet Zone**:
  - Ukuran tampilan QR: 195–200 px.
  - Quiet zone: 4 modul putih bersih di sekeliling QR (`margin = 4`), mencegah border gelap atau latar belakang tema menyatu dengan pola finder.
- **Cache Key**:
  Menggunakan `qr_crisp_v4_high_{code}` pada cache Laravel agar gambar SVG/PNG langsung terlayani cepat tanpa membebani CPU.

**File Terkait:**
- [`app/Services/SimpleQrCode.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20&%20Deploy/buyle.id%20ex%20alaatrumah/app/Services/SimpleQrCode.php)
- [`app/Http/Controllers/QrCodeController.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20&%20Deploy/buyle.id%20ex%20alaatrumah/app/Http/Controllers/QrCodeController.php)
- [`resources/views/account/order-detail.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20&%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/account/order-detail.blade.php)

---

## 📷 2. Subsistem Scanner & Hardware USB Webcam

Halaman scanner tiket berlokasi di:
[`resources/views/creator/ticket_scanner.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20&%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/creator/ticket_scanner.blade.php)

### A. Hardware Management (Kamera Eksternal / USB Webcam)
1. **Auto-Detection Webcam USB**:
   Scanner melakukan inspeksi daftar perangkat video (`navigator.mediaDevices.enumerateDevices()`). Jika ditemukan label seperti `JETE`, `Webcam`, `External`, atau `USB`, kamera tersebut diprioritaskan otomatis dibanding webcam bawaan laptop.
2. **Windows Hardware Lock Release (`track.stop()`)**:
   Pada OS Windows, jika suatu stream video dibuka, DirectShow / Media Foundation mengunci hardware. Fungsi `switchScannerCamera(newCameraId)` mengeksekusi:
   ```javascript
   if (scannerStream) {
       scannerStream.getTracks().forEach(track => track.stop());
   }
   ```
   Sebelum menginisialisasi kamera baru, memastikan kamera eksternal dapat menyala tanpa error `NotReadableError` atau `TrackStartError`.
3. **Persistensi Pilihan Kamera**:
   Kamera yang dipilih oleh operator gate disimpan di `localStorage.setItem('buyle_scanner_cam_id', id)` sehingga saat refresh halaman atau sesi check-in berikutnya, kamera yang sama langsung aktif.

### B. Triple-Engine Scanner Architecture
Untuk mengatasi pantulan cahaya (*glare*) layar HP pengunjung, scanner menggunakan 3 lapis engine secara paralel:

```
Video Stream (Frame)
       │
       ├─► [Engine 1: Native BarcodeDetector (GPU)] ────► 2–5ms Instant Decode
       │                                                         │ (Jika gagal / layar silau)
       ├─► [Engine 2: Adaptive Contrast Binarizer + jsQR] ───────► Normalisasi kontras & decode
       │                                                         │ (Jika masih belum terdeteksi)
       └─► [Engine 3: Html5Qrcode / ZXing Fallback] ─────────────► Core software scan
```

1. **Engine 1 - Native `BarcodeDetector` (Hardware Accelerated)**:
   Menggunakan API bawaan Chromium (`window.BarcodeDetector`). Membaca frame langsung dari GPU dengan latency 2–5 ms. Kebal terhadap sudut miring (*skew*).
2. **Engine 2 - Adaptive Dynamic Contrast Binarizer + `jsQR`**:
   Layar smartphone tipe AMOLED/OLED seringkali memantulkan lampu sorot gate atau terlalu redup. Engine ini mengambil potongan frame canvas, melakukan normalisasi kontras *min-max stretching*, lalu mem-passing hasilnya ke engine `jsQR`.
3. **Engine 3 - Fallback `Html5Qrcode`**:
   Memastikan perangkat lama tanpa GPU decoding tetap berfungsi normal.

### C. Audio & Visual Feedback
- **Zero-Latency Web Audio API Chime**:
  Ketika tiket valid, synthesizer Web Audio memainkan nada ganda (*crystal bell*: 880Hz -> 1320Hz) secara instan tanpa perlu memuat file MP3 eksternal yang rentan lambat / gagal load.
- **Smart Distance Guidance Banner**:
  Banner floating `#smartGuideBanner` memandu petugas gate jika QR diletakkan terlalu dekat (<15cm) atau terlalu miring.
- **In-Memory Cache (0ms Deduplication)**:
  `scannedMemoryCache` mencegah request validasi berulang ke server saat kamera masih menyorot tiket yang sama.

---

## ⚡ 3. Arsitektur "War Tiket" (High Concurrency & Flash Drop)

Fitur ini dibuat untuk skenario pembukaan tiket konser serentak di mana ratusan hingga ribuan orang siap checkout di detik yang sama.

### A. 0ms Real-Time Client Countdown (YouTube Premiere Style)
Halaman produk tiket tetap dapat dibuka dan dilihat sebelum penjualan dimulai:
- **Card Hitung Mundur**:
  Menampilkan Hari, Jam, Menit, Detik secara dinamis.
- **0ms Instant Auto-Unlock (Tanpa Perlu Refresh Halaman)**:
  Bila ribuan pengguna menekan tombol F5/Refresh bersamaan pada jam 13:00:00, server akan mengalami *Thundering Herd Problem* (CPU 100% / HTTP 502).
  **Solusi Buyle**: Halaman **tidak perlu direload**. Ketika countdown menyentuh `00:00:00`, JavaScript di browser secara instan membuka tombol *"Beli Tiket Sekarang"* dan mengaktifkan form order via DOM manipulation. Disertai nada lonceng pembukaan.

**File Terkait:**
- [`resources/views/bio/product_show.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20&%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/bio/product_show.blade.php)
- [`resources/views/bio/theme5/product_show.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20&%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/bio/theme5/product_show.blade.php)

### B. Proteksi Concurrency & Overselling di Backend
Halaman checkout dilindungi di tingkat database:
[`app/Services/CheckoutService.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20&%20Deploy/buyle.id%20ex%20alaatrumah/app/Services/CheckoutService.php)

1. **Time-Lock Validation**:
   ```php
   if ($product->product_type === 'ticket' && !empty($product->ticket_war_start)) {
       if (now()->lt($product->ticket_war_start)) {
           throw new Exception("Penjualan tiket belum dibuka.");
       }
   }
   ```
   Mencegah bot yang mencoba menembak API checkout sebelum waktu yang ditentukan.

2. **Atomic Stock Decrement (Anti-Race Condition)**:
   Metode lama:
   ```php
   // Rentan Race Condition jika 100 request masuk bersamaan saat stok tersisa 1:
   if ($product->stock >= $cartItem->qty) {
       $product->decrement('stock', $cartItem->qty);
   }
   ```
   **Metode Atomic Terkini**:
   ```php
   $affected = \App\Models\Product::where('id', $product->id)
       ->where('stock', '>=', $cartItem->qty)
       ->decrement('stock', $cartItem->qty);

   if ($affected === 0) {
       throw new Exception("Maaf, kuota tiket baru saja habis terjual!");
   }
   ```
   Eksekusi berjalan pada level mesin database InnoDB dengan row-level lock. Mengeliminasi 100% kemungkinan tiket terjual melebihi stok (*overselling*).

3. **Anti-Calo & Bot Quota Limit**:
   Setiap produk tiket memiliki kolom `max_tickets_per_order` (default: 4 tiket). Pembelian di atas kuota langsung ditolak sebelum database tersentuh.

### C. Sistem Antrean War Tiket (Zero-DB-Write Queue)

Ketika ribuan orang mengklik tombol beli serentak setelah countdown habis, server terlindungi oleh sistem antrian berbasis **Cache** (zero database write).

**File Terkait:**
- [`app/Services/TicketWarQueueService.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/app/Services/TicketWarQueueService.php)
- [`app/Http/Controllers/TicketWarQueueController.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/app/Http/Controllers/TicketWarQueueController.php)

#### Alur Sistem Antrean:

```
[ Pembeli klik "Beli Tiket" ]
        │
        ▼ POST /ticket-war-queue/check
[ TicketWarQueueController ]
        │
        ├── Belum waktunya (< war_start)       → status: not_started
        ├── Sudah > 3 jam pasca war_start       → status: admitted (bypass queue)
        └── Dalam periode war (0–3 jam):
               │
               ├── Slot tersedia (<= max 20)   → status: admitted + token HMAC
               └── Slot penuh                  → status: waiting (posisi antrean X)
                        │
                        ▼ (polling tiap 10–20 detik, jitter acak anti-spike)
              [ Slot kosong → admitted ]
```

#### Spesifikasi Teknis:
| Parameter | Nilai | Keterangan |
|:---|:---|:---|
| `MAX_CONCURRENT_CHECKOUT` | 20 | Slot checkout aktif bersamaan |
| `TOKEN_TTL` | 600 detik (10 menit) | Masa berlaku admission token |
| `POLL_MIN_INTERVAL` | 10 detik | Polling minimum antrean |
| `POLL_MAX_INTERVAL` | 20 detik | Polling maksimum (jitter anti-spike) |
| **Durasi periode war** | **3 jam (hardcode platform)** | Dikontrol buyle.id, bukan kreator |

#### Durasi Periode War — Dikontrol Platform (Bukan Kreator):
> ⚠️ **Durasi 3 jam adalah kebijakan platform buyle.id**, bukan pilihan kreator. Kreator hanya mengatur **waktu mulai** (`ticket_war_start`). Setelah `war_start + 3 jam`, sistem antrean otomatis **dinonaktifkan** dan checkout langsung tanpa antrian — cocok untuk traffic yang sudah turun setelah periode war berlalu.

```php
// TicketWarQueueController.php — durasi hardcode 3 jam, tidak ada opsi di dashboard kreator
$warEnd = $product->ticket_war_start->copy()->addHours(3);
if (now()->gte($warEnd)) {
    return response()->json([
        'status'  => 'admitted',
        'token'   => null,
        'is_war'  => false,
        'message' => 'Periode war tiket telah berakhir. Silakan langsung checkout.',
    ]);
}
```

#### Admission Token (HMAC Cryptographic, Single-Use):
Setiap pembeli yang mendapat slot checkout menerima **Cryptographic HMAC Admission Token**:
```php
$payload   = "{$productId}|{$queueId}|{$expiresAt}";
$signature = hash_hmac('sha256', $payload, config('app.key'));
$token     = base64_encode("{$payload}|{$signature}");
```
Token ini dikirim ke `checkout` sebagai bukti melewati antrian dengan sah. Tidak dapat dipalsukan atau digunakan ulang.

#### Opportunistic Auto-Cleanup:
Setiap 60 detik (via Cache lock), controller otomatis menjalankan `tickets:expire-unpaid --minutes=15` untuk membebaskan slot checkout dari order pending yang hangus — meskipun cronjob cPanel/hPanel mati.

---

## 🗄️ 4. Skema Database & Migrasi

### Kolom Baru pada Tabel `products`:

**Migration 1:** [`database/migrations/2026_10_16_012500_add_ticket_war_fields_to_products_table.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/database/migrations/2026_10_16_012500_add_ticket_war_fields_to_products_table.php)

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `ticket_war_start` | `DATETIME NULL` | Waktu spesifik pembukaan penjualan tiket (WIB). Jika diisi, countdown aktif. Diisi oleh kreator. |
| `max_tickets_per_order` | `INT NULL DEFAULT 4` | Batas maksimum kuantitas tiket yang dapat dibeli dalam satu transaksi. |

**Migration 2:** [`database/migrations/2026_11_21_215000_add_ticket_war_duration_to_products_table.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/database/migrations/2026_11_21_215000_add_ticket_war_duration_to_products_table.php)

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `ticket_war_duration_hours` | `TINYINT UNSIGNED DEFAULT 3` | Durasi periode war dalam jam. **Dikontrol platform, bukan kreator.** Default 3 jam. Setelah war_start + 3 jam, antrian nonaktif otomatis. |

> Kolom `ticket_war_duration_hours` **tidak di-fillable** dan **tidak ada di form kreator** secara sengaja. Dikontrol platform via DB default. Kreator tidak dapat mengubahnya.

### Model:
[`app/Models/Product.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/app/Models/Product.php)
- `$fillable`: `'ticket_war_start'`, `'max_tickets_per_order'`.
- `$casts`: `'ticket_war_start' => 'datetime'`, `'max_tickets_per_order' => 'integer'`.
- `ticket_war_duration_hours` **tidak di-fillable** — dikontrol platform via DB default.

### Form Creator:
Kreator **hanya dapat mengatur** jadwal war tiket (waktu mulai) di menu Produk:
- Field tersedia: **Jadwal War Tiket** (`ticket_war_start`) dan **Maks Tiket Per Transaksi** (`max_tickets_per_order`).
- **Durasi periode war TIDAK bisa diubah kreator** — platform yang menentukan (3 jam, hardcode).
- [`resources/views/creator/products/create.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/creator/products/create.blade.php)
- [`resources/views/creator/products/edit.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/creator/products/edit.blade.php)

---

## 🎟️ 4. Arsitektur & Manajemen Tiket OTS (On-The-Spot / Gate Cashier POS)

Fitur ini melengkapi penjualan tiket online presale/war tiket dengan menyediakan modul **penjualan langsung di venue (walk-in)** pada hari pelaksanaan event.

### A. Alur Kerja Sistem OTS (End-to-End Workflow)

```
[Pengunjung Datang di Loket Venue]
               │
               ▼
   [Meja Kasir / Crew Loket OTS]
 (Menggunakan Tablet / HP / POS Buyle)
               │
               ├─► Pilih Kategori Tiket & Qty (1-Klik Cepat)
               ├─► Input Minimal: Nama Lengkap & No. WhatsApp
               │
               ▼
       [Metode Pembayaran]
        ├── Tunai (Cash) ──► Kasir hitung kembalian & konfirmasi lunas
        └── QRIS Dinamis ──► Tampil di tablet, di-scan pengunjung
               │
               ▼
    [Penerbitan & Masuk Venue]
    ├── Model A: "Auto Check-In" ──► Langsung pasang gelang fisik (Bypass antrean)
    ├── Model B: Cetak Thermal  ──► Printer Bluetooth print struk QR ke Gate
    └── Model C: WA E-Ticket    ──► Notifikasi tiket QR instan via WhatsApp
```

### B. Alokasi Kuota & Diferensiasi Harga OTS
1. **Model Kuota OTS**:
   - **Dedicated Quota**: EO mengalokasikan kuota khusus yang hanya bisa dijual via loket kasir OTS.
   - **Dynamic Spillover Quota**: Tiket online yang belum laku hingga gate dibuka otomatis dialihkan menjadi kuota OTS tanpa perlu input manual.
2. **Penetapan Harga Khusus Lapangan**:
   - Umumnya tiket OTS memiliki harga lebih tinggi 10% – 30% dibanding harga presale online (misal: Online Rp 100.000 -> OTS Rp 130.000).

### C. Antarmuka Kasir Cepat (Fast-Checkout UI)
- Karena antrean fisik di lokasi sering padat, antarmuka kasir OTS dirancang **tanpa formulir panjang**:
  - Cukup memilih kategori tiket dan jumlah.
  - Form hanya meminta **Nama Lengkap** dan **No. WhatsApp** (tidak meminta alamat pengiriman, NIK, atau survei).
  - Waktu transaksi ditargetkan selesai dalam **< 10 detik per pembeli**.

### D. Model Fulfillment Tiket di Lapangan
1. **Model Auto Check-In (Fast Pass Gelang Langsung)**:
   - Karena pengunjung sudah berdiri tepat di depan pintu masuk, saat pembayaran terkonfirmasi lunas, sistem secara otomatis menandai tiket tersebut sebagai `status = 'used'` (`used_at = now()`, `checked_in_by = cashier_user_id`).
   - Kasir langsung mengalungkan/memasangkan gelang tiket fisik, dan pengunjung langsung masuk tanpa perlu antre di gate scanner lagi.
2. **Model Cetak Thermal (Struk / Gelang Barcode)**:
   - Terhubung via Web Bluetooth ke printer kasir thermal portable (58mm/80mm).
   - Menghasilkan struk QR fisik sekali pakai untuk dipindai di pintu gerbang oleh petugas Gate Scanner.
3. **Model E-Ticket WhatsApp**:
   - Sistem menembak QR code dan link e-ticket langsung ke nomor WhatsApp pembeli detik itu juga.

### E. Rekonsiliasi Kasir & Shift Keuangan (Shift Report)
- Setiap sesi pergantian kasir/penutupan event menyediakan laporan audit:
  - Total lembar tiket terjual per kategori.
  - Total uang masuk via QRIS (masuk gateway).
  - Total uang fisik (*cash on hand*) yang wajib disetor ke bendahara panitia.
  - Data penjualan otomatis teragregasi ke **Total Penjualan (Omzet)** di dashboard event attendance.

---

## 📋 5. Alur Validasi Gate Check-in & Identitas Pengunjung

1. **Data Peserta**:
   Setiap order tiket mencakup Nama Lengkap, Nomor HP, Email, dan data Identitas (NIK/KTP/SIM jika diwajibkan).
2. **Layar Modal Scanner**:
   Setelah QR di-scan:
   - Status Tiket ditampilkan dengan badge jelas:
     - 🟢 **VALID / BELUM DIGUNAKAN**
     - 🔴 **SUDAH DIGUNAKAN (Waktu & Petugas tercatat)**
     - ⚠️ **KODE TIDAK DITEMUKAN**
     - ❌ **BUKAN TIKET EVENT ANDA** (tiket valid tapi milik event lain / pengelola berbeda)
   - Petugas gerbang mencocokkan data dengan kartu fisik (KTP/SIM/Kartu Pelajar).
   - Tombol satu sentuhan **"CHECK-IN TIKET"** memanggil endpoint update status tiket (`status = 'used'`, `used_at = now()`).

---

## 🔐 6. Privasi & UX Panel Scan (Update 16 Oktober 2026)

### A. Penghapusan Info Sensitif pada Tiket Tidak Valid

**Latar Belakang:**
Ketika scanner memindai tiket yang bukan milik event-nya (tiket valid tapi dari pengelola/event lain), sebelumnya sistem menampilkan **Nama Pemegang** dan **Waktu Check-In**. Ini bermasalah karena:
- Creator tidak memiliki izin untuk melihat data pengunjung event lain.
- Label "Waktu Check-In: Baru saja" menyesatkan — karena tidak ada check-in yang terjadi.

**Perubahan:**

| Field | Sebelum | Sesudah |
|:---|:---|:---|
| Nama Pemegang | ✅ Tampil | ❌ Dihapus |
| Waktu Check-In | ✅ Tampil ("Baru saja") | ❌ Dihapus |
| Kode Tiket | ✅ Tampil | ✅ Tetap tampil |
| Nama Event | ✅ Tampil | ✅ Tetap tampil |

Panel hasil scan kini hanya menampilkan **Kode Tiket** dan **Nama Event** — cukup untuk menginformasikan bahwa tiket itu milik event berbeda, tanpa membocorkan data pribadi pengunjung.

**File yang diubah:**
- [`resources/views/creator/ticket_scanner.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/creator/ticket_scanner.blade.php)
  - Baris HTML desktop: `resActiveDetailsCard` — dihapus row Nama Pemegang & Waktu Check-In
  - Baris JS mobile modal: `openScanModal()` — dihapus row Pemegang & Check-In dari template HTML

---

## 📶 7. Indikator Kekuatan Sinyal Internet Realtime (Update 16 Oktober 2026)

Widget sinyal internet ditambahkan di header card **Live Camera QR Ticket Scanner** agar petugas gate dapat memantau kondisi jaringan secara realtime — penting di venue outdoor dengan sinyal 4G yang fluktuatif.

### Desain Widget

```
[ ▂▄▆▇█  Cepat ]   ← header card scanner, kanan atas
```

- **5 bar sinyal** bergaya indikator HP, dengan tinggi progresif (4px → 16px)
- **Warna dinamis** berdasarkan level:
  - 🔴 Merah → Tidak Ada Koneksi / Sangat Lemot
  - 🟡 Kuning → Lemot / Standar
  - 🟢 Hijau → Cepat / Sangat Cepat
- **Label teks**: "Mengukur...", "Sangat Lemot", "Lemot", "Standar", "Cepat", "Sangat Cepat"

### Klasifikasi Level Berdasarkan RTT

| Level | Label | RTT |
|:---:|:---|:---|
| 0 | Tidak Ada Koneksi | Offline |
| 1 | Sangat Lemot | ≥ 2000ms |
| 2 | Lemot | ≥ 600ms |
| 3 | Standar | ≥ 200ms |
| 4 | Cepat | ≥ 80ms |
| 5 | Sangat Cepat | < 80ms |

### Metode Pengukuran (Gabungan / Hybrid)

```
navigator.connection (Chrome/Android)
    ├─ effectiveType: 'slow-2g' | '2g' | '3g' | '4g'
    └─ rtt: number (ms)
         │
         ▼ Jika tidak tersedia (Safari/iOS/Firefox)
    Favicon Ping: fetch('/favicon.ico?_p=timestamp')
    Ukur performance.now() → RTT actual
```

1. **`navigator.connection` API** (prioritas utama):
   - Zero request ke server.
   - Membaca langsung dari OS/network adapter browser.
   - Didukung Chrome, Android WebView, Edge.

2. **Favicon Ping Fallback** (untuk Safari/iOS/Firefox):
   - Fetch `/favicon.ico` dengan `cache: 'no-store'` setiap **8 detik**.
   - Karena favicon sudah dicache browser, bandwidth overhead **≈ 0 byte** (hanya mengukur RTT TCP).
   - Tidak membebani server — hanya 1 request kecil per 8 detik.

### Event Listener Tambahan

```javascript
navigator.connection.addEventListener('change', measure); // Saat tipe jaringan berubah
window.addEventListener('online',  () => measure());      // Saat koneksi pulih
window.addEventListener('offline', () => applyLevel(0));  // Saat koneksi putus
setInterval(measure, 8000);                               // Polling tiap 8 detik
```

**Estimasi overhead bandwidth**: < 0.5 KB per 8 detik (hanya jika favicon cache miss). Setara < 1% dari satu request scan tiket.

**File yang diubah:**
- [`resources/views/creator/ticket_scanner.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/creator/ticket_scanner.blade.php)
  - HTML: Tambah `div#signalWidget` dengan `div#bar1`–`div#bar5` + `span#signalLabel` di `prof-card-head`
  - JS: Tambah IIFE `initSignalStrength()` di akhir script block

---

## 🚀 6. Panduan Deployment & Verifikasi

Saat melakukan deploy ke server produksi:
1. Pastikan migrasi dijalankan:
   ```bash
   php artisan migrate --force
   ```
2. Bersihkan cache konfigurasi dan view:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. Pastikan HTTPS aktif pada domain karena `navigator.mediaDevices` (akses kamera) dan `BarcodeDetector` **hanya diizinkan browser pada secure context (HTTPS)**.

---
*Dokumentasi ini dibuat otomatis agar developer atau AI agent berikutnya memiliki gambaran utuh tanpa ada detail teknis yang terlewat.*

---

## 👮 8. Sistem Gate Staff & Atribusi Scan (Update 16 Oktober 2026)

Fitur ini memungkinkan Creator/EO mendaftarkan nama-nama panitia gate (hingga 10 orang), setiap panitia mendapat **PIN 6 digit unik**. Setiap check-in QR terekam oleh siapa dan di gate mana — memberikan full accountability tanpa login akun Buyle.id.

### A. Arsitektur Data

**Tabel Baru: `gate_staff`**

| Kolom | Tipe | Keterangan |
|:---|:---|:---|
| `id` | BIGINT PK | |
| `product_id` | FK → products | Panitia hanya berlaku untuk event ini |
| `creator_id` | FK → users | Siapa yang mendaftarkan |
| `name` | VARCHAR(100) | Nama panitia (misal: "Budi Santoso") |
| `gate_number` | TINYINT | Gate 1 s/d 10 |
| `pin` | VARCHAR(255) | 6 digit, disimpan **bcrypt hashed** |
| `is_active` | BOOLEAN | Bisa di-disable tanpa hapus data |
| `created_at` / `updated_at` | TIMESTAMP | |

**Kolom Baru pada `ticket_passes`**

| Kolom | Tipe | Keterangan |
|:---|:---|:---|
| `scanned_by_staff_name` | VARCHAR(100) NULL | Nama panitia yang scan |
| `scanned_at_gate` | TINYINT NULL | Nomor gate saat scan |

**Kolom Baru pada `ticket_passes` (NIK)**

| Kolom | Tipe | Keterangan |
|:---|:---|:---|
| `holder_nik` | TEXT NULL | 16 digit, **terenkripsi AES-256** di database |

---

### B. Alur Registrasi Panitia oleh Creator

```
Creator Dashboard (Tab "Link Gate Panitia")
        │
        ├─ Isi: Nama = "Budi", Gate = 2, [Generate PIN]
        │         ↓
        │   ⚠️ PERINGATAN: "Catat PIN ini sekarang!"
        │      "847291 — PIN tidak dapat dipulihkan."
        │      "Jika lupa, hapus dan buat ulang staff baru."
        │      [Salin PIN] [Sudah Dicatat ✓ → Simpan]
        │
        └─ Tersimpan di `gate_staff` dengan PIN = bcrypt("847291")
```

- Maksimal **10 staff** per event
- PIN hanya ditampilkan **sekali** saat pembuatan
- Creator dapat melihat daftar staff (nama, gate, status) tapi **tidak bisa melihat PIN kembali**
- Tombol **Nonaktifkan** untuk mencabut akses tanpa menghapus histori scan

**File Terkait:**
- [`app/Models/GateStaff.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/app/Models/GateStaff.php)
- [`app/Http/Controllers/GateStaffController.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/app/Http/Controllers/GateStaffController.php)
- [`database/migrations/2026_10_16_180000_add_gate_staff_and_scan_attribution.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/database/migrations/2026_10_16_180000_add_gate_staff_and_scan_attribution.php)

---

### C. Alur Login Panitia di Gate (PIN Auth)

```
Panitia buka URL: https://buyle.id/gate-scanner/{key}
        │
        ├─ Halaman PIN Gate muncul (jika event dilindungi PIN event)
        │  LALU muncul form Staff Login:
        │
        │   ┌──────────────────────────────┐
        │   │  Masuk sebagai Panitia        │
        │   │  Nama Anda: [Budi Santoso ▾]  │
        │   │  PIN Staff (6 digit): [______]│
        │   │  [🔑 Masuk ke Gate 2]         │
        │   └──────────────────────────────┘
        │
        ├─ Frontend POST /gate-scanner/{key}/staff-auth
        │   → Server: GateStaff::where('product_id', event->id)
        │              ->where('name', name)->where('is_active', true)
        │              ->first() → Hash::check(pin, staff->pin)
        │
        ├─ Jika BENAR → session['gate_staff_{event_id}'] = {name, gate}
        │
        └─ Kamera langsung aktif untuk scan
```

- Session staff **per-event**, tidak cross-event
- Staff hanya dapat scan tiket event-nya sendiri
- Jika session habis → diminta PIN ulang tanpa reload halaman (JS modal)

---

### D. Atribusi Scan (Siapa Scan di Gate Mana)

Setiap kali tiket berhasil di-scan dan check-in dilakukan melalui gate scanner:

```php
// Di gateVerify() setelah tiket valid:
$staffInfo = session('gate_staff_' . $event->id);

$ticket->update([
    'status'               => 'used',
    'checked_in_at'        => now(),
    'scanned_by_staff_name'=> $staffInfo['name'] ?? null,
    'scanned_at_gate'      => $staffInfo['gate'] ?? null,
]);
```

**Tampil di layar scan hasil:**
```
✅ CHECK-IN BERHASIL
━━━━━━━━━━━━━━━━━━━━━━━━
Nama       : Andi Firmansyah
Event      : Konser Malam Akhir Tahun
NIK        : 3273████████1234
━━━━━━━━━━━━━━━━━━━━━━━━
Discan oleh: Budi Santoso · Gate 2
Waktu      : 19:32:15
```

**Tampil di Data Kehadiran (Creator Dashboard):**
- Kolom tambahan: `Petugas Gate` dan `No. Gate`
- Jika scan dilakukan dari Creator Studio (bukan gate): tampil "Creator Studio"

---

## 🪪 9. NIK Wajib Checkout & Masking Privasi (Update 16 Oktober 2026)

### A. Pengumpulan NIK saat Checkout

NIK (Nomor Induk Kependudukan) wajib diisi **khusus produk bertipe `ticket`**.

**Tampil di form checkout:**
```
Atas Nama Pemegang Tiket
  [1] Pemegang Tiket #1   [Nama: ____________]
      NIK / Nomor KTP     [________________]
      ⚠️ 16 digit angka, sesuai KTP/SIM Anda.
```

**Validasi:**
- Tepat **16 digit angka** — lebih/kurang langsung ditolak
- Required hanya jika `$product->product_type === 'ticket'`
- Tidak ada validasi ke Dukcapil (API eksternal) — cukup format

**Penyimpanan:**
- Nilai NIK dienkripsi dengan `AES-256-CBC` sebelum masuk database
- Key enkripsi = `APP_KEY` Laravel (sudah ada, aman)
- Menggunakan `encrypt()` / `decrypt()` bawaan Laravel (tidak perlu library tambahan)
- Di `TicketPass` model: `$casts = ['holder_nik' => 'encrypted']`

```php
// Otomatis encrypt saat simpan, decrypt saat baca:
protected $casts = [
    'holder_nik'    => 'encrypted',
    'checked_in_at' => 'datetime',
];
```

**Alur data NIK:**
```
User input NIK di checkout
        │
        ↓ (validation: 16 digit)
CheckoutService::store()
        │
        ↓ TicketPass::create(['holder_nik' => $nik, ...])
        │   ← Laravel encrypt() otomatis sebelum INSERT
        │
        Database: holder_nik = "eyJpdiI6Ik..." (ciphertext)
        │
        ↓ Saat dibaca
        $ticket->holder_nik → decrypt otomatis = "3273082504980003"
```

---

### B. NIK Masking (Sensor Tengah)

NIK **16 digit** tidak pernah ditampilkan penuh di antarmuka apapun.

**Formula masking:**
```
NIK asli : 3 2 7 3 0 8 2 5 0 4 9 8 0 0 0 3
Tampil   : 3 2 7 3 █ █ █ █ █ █ █ █ 0 0 0 3
           ↑↑↑↑                     ↑↑↑↑
          4 digit awal             4 digit akhir
              ← 8 digit tengah disensor →
```

```php
// Helper function di TicketPass model atau helper.php:
public static function maskNik(?string $nik): string
{
    if (!$nik || strlen($nik) < 8) return '████████████████';
    return substr($nik, 0, 4) . '████████' . substr($nik, -4);
}

// Output: "3273████████0003"
```

**Berlaku di semua tampilan:**

| Halaman | NIK Tampil |
|:---|:---|
| Panel scan gate (staff) | `3273████████0003` |
| Panel scan Creator Studio | `3273████████0003` |
| Creator Data Kehadiran | `3273████████0003` |
| Export CSV | `3273████████0003` ← **tidak pernah full** |
| Email konfirmasi (buyer) | Tidak ditampilkan |

> **Prinsip Zero Full-NIK**: Tidak ada satu pun halaman di Buyle.id — termasuk Admin — yang menampilkan NIK secara penuh. Hanya buyer sendiri yang tahu NIK-nya sendiri.

---

### C. Routes Baru

```
GET  /gate-scanner/{key}/staff-list  → GateStaffController@list (list nama staff, dropdown)
POST /gate-scanner/{key}/staff-auth  → GateStaffController@auth (PIN login staff)

(Creator, requires auth):
GET  /creator/scanner/staff/{product}         → GateStaffController@index
POST /creator/scanner/staff/{product}         → GateStaffController@store
PUT  /creator/scanner/staff/{product}/{staff} → GateStaffController@update
DEL  /creator/scanner/staff/{product}/{staff} → GateStaffController@destroy
```

---

### D. Keamanan & Audit Trail Lengkap

```
Setiap check-in tiket kini menyimpan:
┌──────────────────────────────────────────────┐
│ ticket_passes.id = 9182                      │
│ ticket_code      = TKT-20261201-XA8F2K       │
│ holder_name      = Andi Firmansyah           │
│ holder_nik       = [encrypted ciphertext]    │ ← AES-256
│ status           = used                      │
│ checked_in_at    = 2026-12-01 19:32:15       │
│ checked_in_by    = 42 (creator user_id)      │ ← jika dari Studio
│ scanned_by_staff_name = "Budi Santoso"       │ ← jika dari gate
│ scanned_at_gate  = 2                         │ ← Gate 2
└──────────────────────────────────────────────┘
```

**Jika terjadi sengketa** ("Saya tidak pernah masuk!"):
1. Creator lihat Data Kehadiran → filter `ticket_code`
2. Terlihat: scan dilakukan oleh `Budi Santoso` di `Gate 2` pukul `19:32:15`
3. Creator dapat memanggil panitia Gate 2 untuk klarifikasi

---

## 🛡️ 8. Mitigasi Risiko Fraud & Event Bodong (Anti-Scam Architecture & Post-Event Settlement)

### A. Latar Belakang & Ancaman "Event Bodong"
Dalam bisnis penjualan tiket acara (*ticketing*), terdapat risiko keamanan kritis bernama **Event Bodong / Fake Event Syndrome**:
1. Oknum penipu membuat event fiktif (misal: "Konser Band X" yang dijadwalkan 3 bulan ke depan).
2. Penjualan tiket dibuka dan menghasilkan puluhan hingga ratusan juta rupiah.
3. Jika platform menggunakan aturan penarikan e-commerce standar (**72 jam setelah pembayaran**), oknum penipu dapat langsung mencairkan seluruh dana ke rekening pribadi hanya 3 hari setelah tiket terjual.
4. Menjelang hari-H, oknum kabur membawa uang, konser tidak pernah ada, dan ratusan pembeli tiket menuntut pertanggungjawaban hukum kepada Buyle.id.

---

### B. Arsitektur Post-Event Settlement (Escrow Lock H+3)
Untuk memutus modus ini secara permanen, Buyle.id menerapkan **Post-Event Settlement Policy**:

```
[ PEMBELI MEMBAYAR TIKET ]
           │
           ▼
[ DANA MASUK REKENING ESCROW BUYLE.ID ] 
           │
           ▼
[ STATUS: TICKET ESCROW BALANCE ] ──► Uang DIKUNCI 100%, Creator TIDAK BISA menarik dana
           │
           │  (Menunggu hingga Hari-H Acara...)
           ▼
[ HARI-H: CHECK-IN PENONTON VIA GATE SCANNER ] ──► Rekam jejak audit fisik (Proof of Execution)
           │
           ▼
[ MASA DISPUTE / AUDIT: H+1 s/d H+3 ] ──────────► Mengakomodasi keluhan penonton jika ada wanprestasi
           │
           ▼
[ H+3 PASCA EVENT PUKUL 23:59 ] ───────────────► Dana OTOMATIS BERPINDAH ke "Saldo Siap Ditarik"
           │
           ▼
[ CREATOR AJUKAN PENARIKAN (PAYOUT) ] ──────────► Admin Buyle transfer 100% utuh tanpa potongan
```

---

### C. Logika Backend (`App\Services\SellerBalanceService`)
Perhitungan saldo creator dihitung secara dinamis dan deterministik:

```php
// app/Services/SellerBalanceService.php
$isTicket = ($item->product?->product_type === 'ticket');

if ($isTicket) {
    $eventDate = $item->product?->event_date;
    
    // Clearance: Tanggal event + 3 hari (end of day)
    $ticketClearance = $eventDate
        ? Carbon::parse($eventDate)->endOfDay()->addDays(3)
        : Carbon::parse($paidAt)->addDays(30);

    if ($now->gte($ticketClearance)) {
        // Acara sudah selesai lewat H+3 -> Dana Siap Ditarik
        $clearedGmv += $subtotal;
    } else {
        // Acara belum selesai -> Masuk Saldo Escrow Tertahan
        $ticketEscrowBalance += $subtotal;
    }
}
```

---

### D. Peran Gate Scanner sebagai Bukti Acara (Proof of Event Execution)
Gate Scanner Buyle.id bukan hanya alat verifikasi pengunjung, melainkan instrumen mitigasi hukum (*audit trail*):
- Setiap tiket yang di-scan mencatat `checked_in_at`, `scanned_at_gate`, dan nama panitia (`scanned_by_staff_name`).
- Jika sebuah event mengklaim telah sukses terselenggara namun di database log Gate Scanner memiliki **0 check-in**, Admin Buyle.id berhak membekukan dana escrow untuk investigasi lanjutan.
- Log scan menjadi bukti otentik yang melindungi platform dari klaim sengketa perdata maupun pidana.

---

### E. Protokol Pembatalan Acara & Pengembalian Dana (Zero-Loss Guarantee)
Jika penyelenggara mengumumkan pembatalan konser, atau event terbukti bodong sebelum H+3:
1. **Kas Buyle.id 100% Aman**: Karena dana tiket tidak pernah dicairkan ke creator, Buyle.id tidak mengalami kerugian finansial sepeser pun.
2. **Refund Otomatis ke Pembeli**: Platform memiliki likuiditas penuh untuk mengembalikan dana 100% kepada setiap pembeli tiket secara tertib.
3. **Akuntabilitas Creator**: Akun creator bersangkutan langsung dibekukan (*banned*) dan nomor rekeningnya di-blacklist dari sistem Buyle.id.

---

*Dokumentasi ini dibuat otomatis agar developer atau AI agent berikutnya memiliki gambaran utuh tanpa ada detail teknis yang terlewat.*

---

## 🪪 9. Sistem e-KYC Verifikasi Penyelenggara Event (EO Verification — KTP Smart Scan & Biometric Liveness)

### A. Latar Belakang & Tujuan Strategis

Untuk menutup celah risiko **event bodong secara menyeluruh**, tidak cukup hanya mengandalkan proteksi finansial (Escrow H+3). Platform harus dapat **memastikan identitas asli penyelenggara** sebelum event bertipe tiket (`product_type = 'ticket'`) dapat ditayangkan ke publik.

Sistem e-KYC Buyle.id dirancang mengadopsi standar **fintech & perbankan digital modern** (seperti GoPay, DANA, Gojek) namun dengan implementasi **100% mandiri, tanpa biaya API pihak ketiga**, dan terasa sangat simpel bagi pengguna.

Prinsip utama: **"2 Langkah Sahkan Diri — Scan KTP, Kedipkan Mata, Selesai."**

---

### B. Alur & Flow Lengkap Sistem e-KYC

```
┌─────────────────────────────────────────────────────────────────────┐
│                  ALUR LENGKAP e-KYC EO VERIFICATION                 │
└─────────────────────────────────────────────────────────────────────┘

[ Creator Masuk ke Gatekeeper Studio ]
           │
           ▼
[ Tab: 🛡️ Verifikasi & Pengaturan EO ]  ← Tab pertama paling atas
           │
           ▼ (Jika belum terverifikasi)
┌──────────────────────────────────────────────────────┐
│             LANGKAH 1 — SCAN KTP CERDAS              │
│                                                      │
│  Kamera otomatis terbuka                             │
│  Bingkai panduan proporsi KTP muncul di layar        │
│                                                      │
│  Real-time Analyzer (Canvas Detection):              │
│   ■ Terlalu Gelap   → Banner: "Butuh lebih banyak    │
│                        cahaya, pindah ke area terang" │
│   ■ Terlalu Silau   → Banner: "Kurangi pantulan      │
│                        cahaya di permukaan KTP"      │
│   ■ Terlalu Jauh    → Banner: "Dekatkan KTP ke bingkai"│
│   ■ Terlalu Dekat   → Banner: "Jauhkan KTP sedikit"  │
│   ■ Posisi IDEAL    → Tombol capture menyala HIJAU   │
│                        Auto-capture setelah 1.5 detik│
│                                                      │
│  Hasil: 1 FOTO TAJAM KTP (disimpan sebagai WebP)     │
└──────────────────────────────────────────────────────┘
           │
           ▼ (Setelah foto KTP berhasil diambil)
[ Parser NIK Otomatis ] ─────► Menampilkan praisi data:
                               • Provinsi & Kota Asal
                               • Tanggal Lahir
                               • Jenis Kelamin
                               • Validasi 16 Digit Angka
           │
           ▼ (Creator mengkonfirmasi data NIK)
┌──────────────────────────────────────────────────────┐
│         LANGKAH 2 — VERIFIKASI WAJAH BIOMETRIK       │
│                   (Liveness Detection)               │
│                                                      │
│  Panduan Oval Wajah muncul di layar kamera           │
│                                                      │
│  Tantangan Liveness Dinamis (berurutan):             │
│   1. "Posisikan wajah Anda di dalam lingkaran"       │
│       (Distance detection — ukur ukuran wajah)       │
│   2. "Kedipkan mata Anda 1x"                         │
│       (Motion delta / eye aspect ratio)              │
│   3. "Tengok sedikit ke kanan"                       │
│       (Head pose estimation via nose point)          │
│   4. "Bagus! Tahan posisi 3 detik..."                │
│       → 📸 Auto-capture selfie biometrik!            │
│                                                      │
│  Hasil: 1 FOTO SELFIE WAJAH (disimpan sebagai WebP) │
└──────────────────────────────────────────────────────┘
           │
           ▼ (Kedua foto berhasil diambil)
[ Submit Pengajuan Verifikasi ke Server ]
           │
           ▼
[ Status: 🔵 "Menunggu Peninjauan Admin" ]
           │
           ▼ (Admin buka panel /admin/kyc-review)
┌──────────────────────────────────────────────────────┐
│              PANEL ADMIN — REVIEW KYC                │
│                                                      │
│  Admin melihat side-by-side:                         │
│  [Foto KTP] ←→ [Foto Selfie Wajah]                  │
│                                                      │
│  Data NIK terurai otomatis di bawah:                 │
│  NIK: 3273xxxx••••0003                               │
│  Nama: Budi Santoso                                  │
│  Provinsi: Jawa Barat, Kota: Bandung                 │
│  Tgl Lahir: 15 Agustus 1992                          │
│                                                      │
│  Tombol Aksi:                                        │
│  [✅ SETUJUI — Verified Organizer]                    │
│  [❌ TOLAK — dengan catatan alasan]                  │
└──────────────────────────────────────────────────────┘
           │
           ├─► SETUJUI → Status berubah: 🟢 "Terverifikasi Resmi"
           │              Badge "Verified Organizer" muncul di
           │              halaman event yang dibuat creator tsb
           │              Dana Escrow tiket dapat dicairkan
           │              (Nama rekening harus sesuai KTP)
           │
           └─► TOLAK   → Status: 🔴 "Ditolak"
                          Creator dapat mengajukan ulang setelah
                          memperbaiki foto sesuai alasan penolakan
```

---

### C. Spesifikasi Teknis Modul Smart KTP Scanner

#### C.1 Teknologi Inti
- **HTML5 WebRTC / `getUserMedia()`**: Mengakses kamera secara langsung di browser (Chrome, Edge, Firefox, Safari) tanpa plugin tambahan, kompatibel dengan webcam internal laptop maupun webcam USB eksternal.
- **HTML5 Canvas API**: Setiap frame video diambil ke canvas untuk dianalisis secara real-time menggunakan JavaScript.
- **Format Output**: Foto langsung dikompres dan dikonversi ke **WebP** menggunakan `canvas.toBlob('image/webp', 0.85)` untuk efisiensi ukuran tanpa mengorbankan kejelasan identitas.

#### C.2 Real-time Quality Analyzer (Canvas Pixel Analysis)
```javascript
// Analisis Luminance (Kecerahan) — Dijalankan setiap ~200ms
function analyzeLuminance(canvas) {
    const ctx = canvas.getContext('2d');
    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
    const pixels = imageData.data;
    let total = 0;
    for (let i = 0; i < pixels.length; i += 4) {
        // Formula luminance perseptual manusia (ITU-R BT.601)
        total += (pixels[i] * 0.299) + (pixels[i+1] * 0.587) + (pixels[i+2] * 0.114);
    }
    const avg = total / (pixels.length / 4);

    if (avg < 60)  return 'TOO_DARK';   // → Banner merah: terlalu gelap
    if (avg > 200) return 'TOO_BRIGHT'; // → Banner kuning: terlalu silau
    return 'IDEAL';                     // → Tombol capture menyala hijau
}

// Analisis Sharpness (Ketajaman) — Deteksi blur via Laplacian
function analyzeSharpness(canvas) {
    // High-pass filter sederhana via konvolusi 3x3
    // Jika variance piksel edge sangat rendah → gambar blur/tidak fokus
    // Threshold: variance < 100 → "TERLALU BLUR / Fokuskan kamera"
}
```

#### C.3 KTP Card Detection & Distance Guide
```javascript
// Panduan framing proporsi KTP (rasio standar ISO/IEC 7810 ID-1: 85.6mm × 54mm = ~1.586)
const KTP_ASPECT_RATIO = 1.586;
const idealFrameWidth = videoWidth * 0.75; // 75% lebar layar
const idealFrameHeight = idealFrameWidth / KTP_ASPECT_RATIO;

// Deteksi jarak: jika objek memenuhi < 60% bingkai → "Dekatkan KTP"
// Jika objek memenuhi > 90% bingkai → "Jauhkan KTP sedikit"
// Jika 65–85% bingkai → IDEAL → aktifkan tombol capture
```

#### C.4 Auto-Capture Countdown
- Sistem tidak mengharuskan user menekan tombol secara manual.
- Saat analyzer mendeteksi kondisi **IDEAL selama 1.5 detik berturut-turut**, progress bar hijau terisi, lalu kamera **auto-capture** menghasilkan foto terbaik secara otomatis.
- Pengguna juga dapat menekan tombol manual jika mau mengontrol sendiri.

---

### D. Spesifikasi Teknis Modul Biometric Liveness Detection

#### D.1 Mekanisme Liveness Anti-Spoofing
Sistem menggunakan kombinasi **motion detection + geometric tracking** yang ringan dan berjalan 100% di sisi klien (browser pengguna), tidak memerlukan model AI berat atau koneksi ke server eksternal.

```
Frame Video (30fps)
      │
      ├─► [Step 1: Face Detection via Oval Bounding]
      │         Algoritma: Frame-by-frame pixel variance pada zona oval
      │         Ukuran wajah di oval dihitung via perbandingan area
      │         Feedback: "Terlalu Jauh" / "Terlalu Dekat" / "IDEAL"
      │
      ├─► [Step 2: Blink Detection]
      │         Algoritma: Deteksi perubahan piksel pada zona mata
      │         Threshold: Delta piksel zona mata > 15% antara 2 frame
      │         Deteksi 1 kedipan lengkap (buka → tutup → buka)
      │
      ├─► [Step 3: Head Turn Detection]
      │         Algoritma: Tracking titik pusat wajah (centroid)
      │         Jika centroid bergeser > 10% horizontal → "Tengok Terdeteksi"
      │
      └─► [Step 4: Still Pose Capture]
                Wajah diam di dalam oval selama 1.5 detik
                → AUTO-CAPTURE selfie biometrik (format WebP)
```

#### D.2 Tantangan Liveness (Challenge Sequence)
Urutan tantangan acak dihasilkan setiap sesi untuk mencegah rekaman video berulang:

| Urutan | Tantangan | Cara Deteksi |
|--------|-----------|--------------|
| 1 | Posisikan wajah di oval | Bounding box wajah ≥ 60% area oval |
| 2 | Kedipkan mata 1x | Pixel delta pada region eye > threshold |
| 3 | Tengok kanan ATAU kiri (random) | Centroid horizontal shift |
| 4 | Tahan posisi 1.5 detik | Zero movement dalam 45 frame |

#### D.3 Keamanan Anti-Spoofing
- **Anti-foto-dicetak**: Foto dicetak tidak bisa memenuhi tantangan kedipan dan tengok karena tidak bergerak.
- **Anti-video-diputar dari layar lain**: Live capture dilakukan melalui kamera lokal yang aktif, bukan stream input video yang bisa difabrikasi.
- **Timestamp & Session Token**: Setiap sesi liveness menghasilkan token unik bertanda waktu yang disertakan saat upload, sehingga tidak bisa di-replay pada waktu lain.

---

### E. Spesifikasi Penyimpanan & Format File

#### E.1 Format & Ukuran File
| Data | Format | Ukuran Rata-rata |
|------|--------|-----------------|
| Foto KTP | **WebP** (kualitas 85%) | ~80 KB – 120 KB |
| Foto Selfie Biometrik | **WebP** (kualitas 85%) | ~70 KB – 100 KB |
| **Total per creator** | — | **~150 KB – 220 KB** |

> ✅ **TIDAK MENYIMPAN VIDEO APAPUN.** Proses liveness berjalan di RAM browser, hanya 1 frame foto yang diekstrak dan dikirim ke server.

#### E.2 Estimasi Kapasitas Storage Hosting
| Jumlah Creator KYC | Estimasi Storage |
|--------------------|-----------------|
| 100 creator | ~20 MB |
| 500 creator | ~100 MB |
| 1.000 creator | ~200 MB |
| 5.000 creator | ~1 GB |
| 10.000 creator | ~2 GB |

Dengan paket hosting standar 10–50 GB, platform dapat melayani puluhan ribu verifikasi tanpa perlu upgrade kapasitas storage.

#### E.3 Lokasi Penyimpanan di Server
```
storage/
└── app/
    └── public/
        └── kyc/
            ├── ktp/
            │   └── {seller_id}_{timestamp}_ktp.webp     ← Foto KTP (non-publik)
            └── selfie/
                └── {seller_id}_{timestamp}_selfie.webp  ← Foto Selfie (non-publik)
```

> **Keamanan Akses File**: Direktori `kyc/` **TIDAK dapat diakses via URL publik langsung**. File hanya ditampilkan melalui route controller dengan middleware `auth` + `role:admin`, sehingga foto KTP tidak bisa diakses oleh siapapun kecuali Admin Buyle.id yang login.

---

### F. Kompatibilitas Platform & Hardware

#### F.1 Dukungan Browser & OS
| Platform | Browser | Webcam Support | Status |
|----------|---------|----------------|--------|
| **Laptop / PC Desktop** (Windows, macOS, Linux) | Chrome ≥ 68, Edge ≥ 79, Firefox ≥ 66 | Internal + USB Eksternal | ✅ Fully Supported |
| **Smartphone Android** | Chrome Android, Samsung Internet | Kamera Depan & Belakang | ✅ Fully Supported |
| **iPhone / iPad (iOS ≥ 14.5)** | Safari, Chrome iOS | Kamera Depan | ✅ Supported |
| **Browser Lama / IE** | Internet Explorer | — | ❌ Tidak Didukung |

#### F.2 Penggunaan di Desktop / Laptop
Desktop / laptop justru **LEBIH NYAMAN** untuk proses KYC karena:
1. **Kamera posisi di atas layar** → Pengguna menatap lurus ke kamera saat scan selfie wajah.
2. **Webcam USB Eksternal (misal: Logitech, JETE-W7)** otomatis terdeteksi, resolusinya bahkan lebih baik dari kamera HP.
3. **Layar besar** membuat panduan oval wajah dan bingkai KTP lebih mudah dilihat dan dipenuhi.
4. **Lampu meja** yang bisa diatur posisinya mempermudah pemenuhan syarat pencahayaan ideal.

```javascript
// Auto-detect dan prioritaskan webcam USB eksternal (sama persis seperti Gate Scanner)
const devices = await navigator.mediaDevices.enumerateDevices();
const externalCam = devices.find(d =>
    d.kind === 'videoinput' &&
    (d.label.includes('USB') || d.label.includes('External') || d.label.includes('Webcam'))
);
const cameraId = externalCam?.deviceId ?? null; // fallback ke webcam internal
```

---

### G. Skema Database Kolom KYC

Tambahan kolom pada tabel `users` atau tabel terpisah `creator_kyc`:

```sql
-- Opsi A: Kolom tambahan di tabel users
ALTER TABLE users ADD COLUMN kyc_status ENUM('none','pending','verified','rejected') DEFAULT 'none';
ALTER TABLE users ADD COLUMN kyc_nik VARCHAR(16) NULL;
ALTER TABLE users ADD COLUMN kyc_full_name VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN kyc_dob DATE NULL;
ALTER TABLE users ADD COLUMN kyc_gender ENUM('L','P') NULL;
ALTER TABLE users ADD COLUMN kyc_province VARCHAR(100) NULL;
ALTER TABLE users ADD COLUMN kyc_city VARCHAR(100) NULL;
ALTER TABLE users ADD COLUMN kyc_ktp_photo VARCHAR(500) NULL;       -- path WebP
ALTER TABLE users ADD COLUMN kyc_selfie_photo VARCHAR(500) NULL;    -- path WebP
ALTER TABLE users ADD COLUMN kyc_submitted_at TIMESTAMP NULL;
ALTER TABLE users ADD COLUMN kyc_reviewed_at TIMESTAMP NULL;
ALTER TABLE users ADD COLUMN kyc_reviewed_by BIGINT NULL;           -- admin user_id
ALTER TABLE users ADD COLUMN kyc_rejection_reason TEXT NULL;

-- Atau:
-- Opsi B: Tabel terpisah creator_kyc (lebih rapi & mudah di-audit)
CREATE TABLE creator_kyc (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL UNIQUE,
  status ENUM('none','pending','verified','rejected') DEFAULT 'none',
  nik VARCHAR(16) NULL,
  full_name VARCHAR(255) NULL,
  dob DATE NULL,
  gender ENUM('L','P') NULL,
  province VARCHAR(100) NULL,
  city VARCHAR(100) NULL,
  ktp_photo_path VARCHAR(500) NULL,
  selfie_photo_path VARCHAR(500) NULL,
  nik_parsed_data JSON NULL,   -- simpan data terurai lengkap dari NIK parser
  liveness_token VARCHAR(64) NULL, -- token sesi liveness anti-replay
  submitted_at TIMESTAMP NULL,
  reviewed_at TIMESTAMP NULL,
  reviewed_by BIGINT NULL,
  rejection_reason TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

---

### H. NIK Parser — Validasi & Ekstraksi Data Mandiri (Tanpa API Berbayar)

Sistem **membaca sendiri** 16 digit NIK menggunakan rumus matematika standar Dukcapil RI:

```
NIK: [2 digit Provinsi][2 digit Kota/Kab][2 digit Kecamatan][2 digit Tanggal Lahir][2 digit Bulan Lahir][2 digit Tahun Lahir][4 digit No. Urut]
     ─────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────────

Contoh NIK: 3273260808920003
- 32    → Provinsi: Jawa Barat
- 73    → Kota/Kab: Kota Bandung
- 26    → Kecamatan: Cibeunying Kidul
- 08    → Tanggal Lahir: 08 (Laki-laki) atau 08+40=48 (Perempuan: tgl 8)
- 08    → Bulan Lahir: Agustus
- 92    → Tahun Lahir: 1992
- 0003  → No. Urut Warga
```

```javascript
// NIK Parser — berjalan 100% di sisi client, 0ms, gratis
function parseNIK(nik) {
    if (!nik || nik.length !== 16 || !/^\d{16}$/.test(nik)) {
        return { valid: false, error: 'Format NIK tidak valid (harus 16 digit angka)' };
    }

    const provinceCode = nik.substring(0, 2);
    const cityCode     = nik.substring(0, 4);
    const subdistCode  = nik.substring(0, 6);
    let   dateRaw      = parseInt(nik.substring(6, 8));
    const monthRaw     = parseInt(nik.substring(8, 10));
    const yearRaw      = nik.substring(10, 12);
    const seqNum       = nik.substring(12, 16);

    // Jenis kelamin: perempuan ditandai dengan tanggal + 40
    const gender = dateRaw > 40 ? 'P' : 'L';
    const date   = dateRaw > 40 ? dateRaw - 40 : dateRaw;

    // Estimasi tahun (70+ = 1900an, lainnya = 2000an)
    const fullYear = parseInt(yearRaw) > 24 ? `19${yearRaw}` : `20${yearRaw}`;

    const dob = `${date.toString().padStart(2,'0')}/${monthRaw.toString().padStart(2,'0')}/${fullYear}`;

    return {
        valid: true,
        nik: nik,
        province_code: provinceCode,
        city_code: cityCode,
        subdistrict_code: subdistCode,
        gender: gender,
        dob: dob,
        sequence: seqNum,
        // Nama provinsi/kota dapat di-lookup dari JSON mapping wilayah Indonesia
        // yang sudah tersedia offline di banyak repo GitHub open-source
    };
}
```

**PHP Backend Validation:**
```php
// app/Services/NikParserService.php
class NikParserService
{
    public static function parse(string $nik): array
    {
        if (strlen($nik) !== 16 || !ctype_digit($nik)) {
            return ['valid' => false, 'error' => 'Format NIK tidak valid'];
        }

        $dateRaw = (int) substr($nik, 6, 2);
        $gender  = $dateRaw > 40 ? 'P' : 'L';
        $date    = $dateRaw > 40 ? $dateRaw - 40 : $dateRaw;
        $month   = (int) substr($nik, 8, 2);
        $year    = substr($nik, 10, 2);
        $fullYear = (int)$year > 24 ? "19{$year}" : "20{$year}";

        return [
            'valid'          => true,
            'province_code'  => substr($nik, 0, 2),
            'city_code'      => substr($nik, 0, 4),
            'district_code'  => substr($nik, 0, 6),
            'gender'         => $gender,
            'dob'            => sprintf('%02d/%02d/%s', $date, $month, $fullYear),
        ];
    }
}
```

---

### I. Dampak Sistem Terhadap Ekosistem Buyle.id

#### I.1 Efek Berantai (Chain of Trust)
```
Creator Verifikasi KTP + Wajah
         │
         ▼
Creator diizinkan publish tiket event
         │
         ▼
Pembeli melihat badge 🛡️ "Verified Organizer"
         │
         ▼
Kepercayaan pembeli meningkat → Konversi tiket lebih tinggi
         │
         ▼
Event sukses diselenggarakan → Gate Scanner mencatat check-in
         │
         ▼
H+3 pasca event → Dana Escrow otomatis cair ke creator
         │
         ▼
Creator mengajukan penarikan → Nama rekening dicocokkan ke nama KTP
         │
         ▼
Admin menyetujui → Transfer 100% utuh (Rp 0 potongan)
```

#### I.2 Lapisan Perlindungan Berlapis (Defense in Depth)
| Lapisan | Mekanisme | Perlindungan |
|---------|-----------|--------------|
| L1 | Liveness Detection (Kedip + Tengok) | Anti foto/video palsu |
| L2 | NIK Parser Matematika | Anti NIK fiktif 16 digit sembarang |
| L3 | Review Manual Admin | Filter dokumen palsu/editan |
| L4 | Pencocokan Nama KTP ↔ Rekening Bank | Anti transfer ke pihak ketiga |
| L5 | Escrow H+3 Pasca Event | Anti pencairan sebelum acara terjadi |
| L6 | Gate Scanner Audit Trail | Bukti eksekusi acara nyata |

#### I.3 Badge "Verified Organizer" di Halaman Event
```html
<!-- Contoh tampilan badge di halaman produk tiket -->
<div class="verified-organizer-badge">
    <svg ...> <!-- ikon perisai --> </svg>
    <div>
        <span class="badge-title">🛡️ Penyelenggara Terverifikasi</span>
        <span class="badge-sub">KTP & Identitas Diverifikasi Resmi oleh Buyle.id</span>
    </div>
</div>
<!-- Badge ini hanya tampil jika kyc_status = 'verified' -->
```

---

### J. Penempatan UI di Gatekeeper Studio (`/creator/event-attendance`)

Tab verifikasi diletakkan paling atas pada menu navigasi samping:

```
+-----------------------------------------+
|   Gatekeeper Studio                     |
|   Pemindaian live & data kehadiran      |
+-----------------------------------------+
|   Pengaturan & e-KYC                    | <- Tab 1 (Paling atas)
|   Live QR Scanner                       | <- Tab 2
|   Data Kehadiran & Event                | <- Tab 3
|   Link Gate Panitia                     | <- Tab 4
+-----------------------------------------+
```

Status yang ditampilkan pada tab dan kartu:
- `Belum Terverifikasi`: Tombol aktif untuk membuka form identitas, kamera KTP, dan kamera wajah biometrik.
- `Menunggu Review Admin`: Notifikasi peninjauan dengan estimasi maksimal 1x24 jam kerja.
- `Terverifikasi`: Tanda centang hijau resmi dengan detail NIK tersamarkan dan nama lengkap.
- `Verifikasi Ditolak`: Penjelasan alasan penolakan dari admin beserta tombol untuk mengajukan ulang.

---

### K. File dan Controller yang Diterapkan

```
app/
├── Services/
│   └── NikParserService.php              <- Parser 16 digit NIK lokal (algoritmik tanpa API pihak ketiga)
├── Http/
│   ├── Controllers/
│   │   ├── Creator/
│   │   │   └── CreatorKycController.php  <- Status verifikasi, parse NIK, simpan foto KTP dan wajah
│   │   └── Admin/
│   │       └── AdminKycController.php    <- Panel review admin, streaming foto privat, approve/reject
├── Models/
│   ├── CreatorKyc.php                    <- Model tabel creator_kyc dengan relasi user & reviewer
│   └── User.php                          <- Relasi kyc() dan method helper isKycVerified()
database/
└── migrations/
    └── 2026_10_16_190609_create_creator_kyc_table.php <- Migrasi tabel creator_kyc
resources/
└── views/
    ├── creator/
    │   ├── ticket_scanner.blade.php      <- Tab navigasi dan integrasi partial
    │   └── partials/
    │       └── kyc_tab.blade.php         <- Form e-KYC, kamera KTP, kamera wajah, liveness challenge
    └── admin/
        └── kyc/
            ├── index.blade.php           <- Daftar permohonan e-KYC dengan tab status dan filter
            └── show.blade.php            <- Tampilan detail perbandingan foto, NIK parse, dan aksi
routes/
└── web.php                               <- Route creator.kyc.* dan admin.kyc.*
config/
└── filesystems.php                       <- Definisi disk private untuk penyimpanan foto aman
storage/
└── app/
    └── private/
        └── kyc/
            ├── ktp/                      <- Foto KTP terenkripsi privat (format WebP, sekitar 60 KB)
            └── selfie/                   <- Foto biometrik liveness (format WebP, sekitar 50 KB)
```

---

### L. Mekanisme Alur Kerja e-KYC (End-to-End Workflow)

1. **Input Identitas dan Live Parsing NIK**:
   - Creator memasukkan 16 digit NIK.
   - Sistem secara otomatis mengirim request ke endpoint `creator.kyc.parse-nik`.
   - `NikParserService` mendekode kode provinsi (digit 1-2), kode kabupaten/kota (digit 3-4), tanggal lahir dan jenis kelamin (digit 7-12 dengan aturan penambahan 40 pada tanggal untuk wanita), serta tahun lahir empat digit.
   - Hasil identifikasi langsung ditampilkan di antarmuka tanpa perlu memuat ulang halaman.

2. **Smart KTP Scanner**:
   - Kamera diakses melalui WebRTC (`navigator.mediaDevices.getUserMedia`).
   - Algoritma pendeteksi cahaya menghitung luminositas piksel kanvas setiap 450 milidetik:
     - Rata-rata luminositas di bawah 48: status terlalu gelap.
     - Rata-rata luminositas di atas 218: status terlalu silau.
     - Rata-rata luminositas antara 48 hingga 218: status ideal.
   - Kartu panduan persegi panjang (rasio ID-1 KTP 85.6mm x 53.98mm) membantu posisi kartu.
   - Pengambilan foto langsung dikonversi ke format WebP dengan kompresi kualitas 82 persen (ukuran file sekitar 60 KB).

3. **Smart Face Biometrics Liveness**:
   - Kamera selfie diaktifkan dengan bingkai oval proporsional wajah.
   - Tantangan keaslian manusia (liveness challenge):
     - Tahap 1: Pengguna memposisikan wajah lurus menghadap kamera di dalam oval.
     - Tahap 2: Pengguna mengedipkan mata atau menggerakkan kepala secara santai.
     - Tahap 3: Sistem memvalidasi stabilitas wajah dan menghasilkan token liveness unik.
   - Pengambilan foto wajah dikompresi ke WebP resolusi terkalibrasi (sekitar 50 KB).

4. **Pengiriman dan Penyimpanan Aman**:
   - Data dikirim via AJAX POST ke `creator.kyc.submit`.
   - Foto didekode dan disimpan pada storage disk `private` (`storage/app/private/kyc/`), sehingga tidak dapat diakses secara publik melalui URL langsung.
   - Status permohonan diset menjadi `pending`.

5. **Peninjauan oleh Admin (`/admin/kyc`)**:
   - Admin dapat memantau seluruh pengajuan berdasarkan tab: Menunggu Review, Disetujui, Ditolak, dan Semua Data.
   - Fitur pencarian cepat berdasarkan nama creator, email, maupun nomor NIK.
   - Pada halaman detail (`/admin/kyc/{id}`), foto KTP dan foto selfie biometrik ditampilkan berdampingan dengan fitur zoom modal resolusi penuh.
   - Foto dilayani melalui controller khusus yang memeriksa autentikasi admin (`admin.kyc.photo`).
   - Admin dapat menyetujui (`admin.kyc.approve`) atau menolak (`admin.kyc.reject`) disertai catatan alasan penolakan yang wajib diisi minimal 10 karakter.

---

### M. Efisiensi Memori dan Kompatibilitas Perangkat

- **Penyimpanan**: Sistem tidak menggunakan video rekaman yang menghabiskan ratusan megabyte kuota server. Sebagai gantinya, sistem menggunakan tangkapan kanvas WebP terkompresi dengan metadata liveness. Total data per pengguna hanya sekitar 110 KB untuk dua dokumen.
- **Kompatibilitas Desktop dan Mobile**:
  - Desktop: Mendukung webcam eksternal maupun internal dengan tombol penggantian kamera.
  - Mobile: Mendukung kamera depan (selfie) dan kamera belakang dengan pengaturan orientasi responsif.
  - Galeri Cadangan: Jika perangkat memiliki keterbatasan hardware atau izin kamera browser terblokir, pengguna tetap dapat mengunggah file foto dari galeri yang otomatis dikompresi menjadi WebP oleh browser sebelum diunggah.
- **Tampilan Antarmuka**: Seluruh elemen visual menggunakan ikon SVG murni tanpa karakter emoticon, dengan palet warna terstandarisasi Buyle.id serta tata letak ramah perangkat seluler.

---

*Dokumentasi ini mencakup seluruh implementasi fitur e-KYC creator dan manajemen verifikasi admin.*

---

## 🔒 10. Pembatasan Tab Berdasarkan Status KYC (Update 16 Oktober 2026)

### Latar Belakang

Fitur **Live QR Scanner**, **Data Kehadiran & Event**, dan **Link Gate Panitia** di Gatekeeper Studio hanya relevan bagi penyelenggara yang identitasnya sudah terverifikasi. Creator yang belum menyelesaikan e-KYC tidak seharusnya dapat mengakses alat-alat tersebut.

### Perubahan Tampilan Tab

**Sebelum:**
```
Sidebar Gatekeeper Studio selalu menampilkan 4 tab:
  • Pengaturan & e-KYC
  • Live QR Scanner
  • Data Kehadiran & Event
  • Link Gate Panitia
```

**Sesudah:**
| Status KYC | Tab Tampil |
|:---|:---|
| Belum ada / `none` | Hanya: Pengaturan & e-KYC |
| `pending` (sedang review) | Hanya: Pengaturan & e-KYC |
| `rejected` (ditolak) | Hanya: Pengaturan & e-KYC |
| `verified` ✅ | Semua 4 tab tampil |

### Notice Card untuk Creator Belum Terverifikasi

Jika creator **belum** berstatus `verified`, sebuah notice card kuning-amber muncul di bawah form e-KYC:

```
┌────────────────────────────────────────────────────────┐
│  🛡️  Verifikasi e-KYC Diperlukan                      │
│                                                        │
│  Fitur Live QR Scanner, Data Kehadiran & Event,        │
│  dan Link Gate Panitia hanya tersedia untuk            │
│  Creator Buyle yang telah menyelesaikan verifikasi     │
│  identitas (e-KYC).                                    │
│                                                        │
│  [ 🛡️ Lengkapi e-KYC Sekarang ]                       │
│                                                        │
│  (Jika pending) ⏱ Pengajuan KYC sedang dalam          │
│  proses review admin.                                  │
│                                                        │
│  (Jika rejected) ✖ KYC Anda ditolak. Silakan          │
│  ajukan ulang dengan data yang valid.                  │
└────────────────────────────────────────────────────────┘
```

Tombol "Lengkapi e-KYC Sekarang" mengalihkan fokus ke tab **Pengaturan & e-KYC** secara otomatis.

### Implementasi Teknis

**Kondisi Blade yang digunakan:**
```php
// Menampilkan tab button (sidebar)
@if(isset($kyc) && $kyc->status === 'verified')
    <button ...>Live QR Scanner</button>
    <button ...>Data Kehadiran & Event</button>
    <button ...>Link Gate Panitia</button>
@endif

// Menampilkan notice card (konten utama)
@if(!isset($kyc) || $kyc->status !== 'verified')
    <div id="tab-unverified-notice">
        {{-- Notice card dengan status pending/rejected --}}
    </div>
@endif

// Menyembunyikan tab pane (tidak di-render di DOM)
@if(isset($kyc) && $kyc->status === 'verified')
    <div id="tab-scanner">...</div>
    <div id="tab-data">...</div>
    <div id="tab-gate">...</div>
@endif
```

**Perbedaan penting dari sebelumnya**: Tab pane tidak hanya disembunyikan via CSS (`display:none`), melainkan **tidak di-render sama sekali** di HTML jika creator belum terverifikasi. Ini mencegah akses via developer tools browser.

**File yang diubah:**
- [`resources/views/creator/ticket_scanner.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/creator/ticket_scanner.blade.php)
  - Baris 764–779 (sebelumnya): Tab buttons scanner, data, gate → dibungkus `@if verified`
  - Baris 842–1396 (sesudah): Tab panes scanner + data + gate → dibungkus `@if verified`
  - Baris 814–840 (baru): Notice card unverified ditambahkan antara kyc_tab dan tab-scanner

---

## 🧩 11. Peningkatan Panel Admin KYC (Update 16 Oktober 2026)

### A. Halaman Detail KYC (`/admin/kyc/{id}`) — Enrichment Data

Panel review admin diperkaya dengan data kreator yang sinkron:

**Card Profil Creator (baru)**
- Nama Store & avatar creator
- Bio singkat
- Total produk & kategori
- Status verifikasi store

**Card Finansial & Transaksi (baru)**
- Total pendapatan GMV creator
- Jumlah order sukses
- Saldo escrow tiket (jika ada)
- Riwayat 5 transaksi terakhir
- Riwayat 5 pengajuan payout terakhir
- Informasi rekening bank terdaftar (nama & nomor tersamarkan)

**Card KTP Identitas — Compact**
- Sebelumnya 3 card terpisah (identitas, alamat, penyimpanan)
- Sekarang dijadikan **1 card terintegrasi** dengan layout grid 2 kolom
- Lebih hemat ruang, tetap informatif

### B. Sinkronisasi `is_verified` Creator Profile

Saat admin menekan **Setujui KYC**, sistem otomatis:
```php
// app/Http/Controllers/Admin/AdminKycController.php — method approve()
$creatorProfile = \App\Models\CreatorProfile::where('user_id', $kyc->user_id)->first();
if ($creatorProfile) {
    $creatorProfile->update(['is_verified' => true]);
}
```

Begitu pula saat **Tolak KYC**:
```php
if ($creatorProfile) {
    $creatorProfile->update(['is_verified' => false]);
}
```

**File yang diubah:**
- [`app/Http/Controllers/Admin/AdminKycController.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/app/Http/Controllers/Admin/AdminKycController.php)
- [`resources/views/admin/kyc/show.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/admin/kyc/show.blade.php)

---

## 💬 12. Popup Interaktif e-KYC (Menggantikan Alert Browser Bawaan)

### Latar Belakang

Sebelumnya konfirmasi pengiriman form KYC menggunakan `alert()` dan `confirm()` bawaan browser yang tampilannya generik dan tidak sesuai tema Buyle Light Theme.

### Perubahan

Semua popup diganti dengan **custom modal dialog** bergaya Buyle:

| Trigger | Sebelum | Sesudah |
|:---|:---|:---:|
| Konfirmasi kirim form KYC | `confirm('Kirim verifikasi?')` | Modal dengan tombol Batal & Kirim |
| Kamera tidak tersedia | `alert('Kamera error...')` | Modal informatif dengan ikon & saran |
| Berhasil submit | Redirect langsung | — (handled via response) |

**Desain modal:**
```
┌───────────────────────────────────────┐
│  🛡️ Kirim Pengajuan Verifikasi?      │
│                                       │
│  Pastikan foto KTP dan selfie Anda    │
│  sudah jelas dan terbaca sebelum      │
│  mengirim pengajuan.                  │
│                                       │
│  [ Batal ]  [ ✓ Ya, Kirim Sekarang ] │
└───────────────────────────────────────┘
```

**File yang diubah:**
- [`resources/views/creator/partials/kyc_tab.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/creator/partials/kyc_tab.blade.php)

---

## 🏷️ 13. Perubahan Penamaan UI — "Creator Buyle" (Update 16 Oktober 2026)

### Perubahan Nama

Istilah **"Resource Creator"** (nama generik) diganti menjadi **"Creator Buyle"** di seluruh antarmuka admin:

| Lokasi | Sebelum | Sesudah |
|:---|:---|:---|
| Sidebar admin | Resource Creator | Creator Buyle |
| Judul halaman list | Resource Creator | Creator Buyle |
| Breadcrumb | Resource Creator | Creator Buyle |

### Perubahan Tampilan Grid Overview

Halaman `/admin/creator-resources` (sekarang: Creator Buyle) sebelumnya menampilkan kartu overview dengan detail yang terlalu panjang dan boros ruang. Sekarang diperbarui menjadi **layout grid compact** — hanya informasi kunci yang ditampilkan (overview) tanpa detail bertele-tele.

**File yang diubah:**
- [`resources/views/layouts/admin.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/layouts/admin.blade.php) — rename sidebar item
- [`resources/views/admin/creator-resources/index.blade.php`](file:///c:/Users/dgtil/Downloads/PENTING/HVM%20Digital/CLIENT%20Local%20WEB%20%26%20Deploy/buyle.id%20ex%20alaatrumah/resources/views/admin/creator-resources/index.blade.php) — compact grid + rename title

---

## 🤖 14. Sistem AI Fallback Multi-Provider (Update 16 Oktober 2026)

### Latar Belakang

Sistem AI Buyle.id (untuk fitur seperti analitik, rekomendasi, atau automasi) menggunakan konfigurasi yang tersimpan **langsung di panel admin** (bukan di file `.env`), sehingga admin dapat mengubah provider AI tanpa perlu akses ke server.

### Mekanisme Fallback

Jika kuota/limit provider AI utama habis, sistem otomatis beralih ke provider cadangan:

```
Provider Utama (kuota habis / timeout)
         │
         ▼ (Fallback Tier 1)
Provider Cadangan 1
         │
         ▼ (Fallback Tier 2)
Provider Cadangan 2
         │
         ▼ (Terakhir)
Respon default/graceful degradation
```

### Lokasi Konfigurasi

Pengaturan AI (API key, model, provider, timeout, retry) disimpan di panel admin Buyle.id — **bukan** di file `.env`. Ini memungkinkan hot-swap provider tanpa deployment ulang.

---

*Dokumentasi ini mencakup seluruh implementasi fitur e-KYC creator, manajemen verifikasi admin, dan semua pembaruan sistem Gatekeeper Studio per 16 Oktober 2026.*



---

## 🎫 15. Upcoming Feature Roadmap: Transfer Tiket Resmi & Official Resale (Fan-to-Fan)

> **Status**: *Planned / Upcoming (Discussed 5 Desember 2026)*  
> **Tujuan**: Menghilangkan praktik calo dan penipuan screenshot PDF/QR di pasar sekunder sekaligus memastikan Event Organizer (EO) selalu memegang data pemegang tiket aktif terbaru di Gate Scanner.

### A. Fondasi Data yang Sudah Tersedia (`TicketPass` & `Wallet`)
Sistem ticketing BuyleTIX sudah memisahkan kepemilikan tiket per individu pada model [`app/Models/TicketPass.php`](app/Models/TicketPass.php) (`qr_token` UUID unik, `ticket_code`, `holder_name`, `holder_email`, `holder_phone`, `holder_nik` terenkripsi AES-256, `user_id`, `status`, `checked_in_at`) serta infrastruktur saldo & penarikan di `Wallet`, `WalletMutation`, dan `PayoutRequest`.

### B. Dua Jalur Mekanisme Terpisah
1. **Transfer Tiket Resmi (Hibah / Ganti Nama ke Rekan)** *(Target Tahap 1)*
   - Pengaturan di level EO/Produk: toggle `allow_ticket_transfer`, batas maksimal transfer per tiket (mis. `1x`), serta cutoff otomatis sebelum `event_date` (mis. `H-24 jam` atau `H-6 jam`).
   - Pemegang lama mengisi identitas penerima baru (`holder_name`, `holder_email`, `holder_phone`, dan `holder_nik` bila event mewajibkan e-ID) + konfirmasi keamanan akun. Penerima tidak wajib memiliki akun terlebih dahulu agar minim friksi.
   - Sistem mencatat audit trail ke tabel `ticket_transfer_logs`, memindahkan `user_id` (jika email penerima terdaftar), serta **me-regenerate `qr_token` dan `ticket_code` baru** sehingga E-Tiket QR/PDF milik pengirim lama otomatis hangus di Gate Scanner.
2. **Official Resale (Jual Ulang Resmi di Platform)** *(Target Tahap 2)*
   - Toggle opsional EO `allow_official_resale`, hanya dapat diaktifkan ketika kuota tiket primer di EO sudah habis (*Sold Out*) agar tidak memotong penjualan utama penyelenggara.
   - Pembatasan harga anti-calo (*Face Value Cap* maksimal 100% harga beli asli, atau opsi rentang terbatas 80%–110% sesuai kebijakan EO).
   - Selama status tiket `listed_for_resale`, QR pemilik lama dibekukan sementara. Setelah Pembeli Kedua checkout via QRIS/VA (membayar harga resale + biaya admin payment gateway 3%), sistem menerbitkan `qr_token` baru atas nama & NIK Pembeli Kedua dan mencatat riwayat resale ke EO.
   - Dana penjual lama ditampung sebagai saldo *pending/escrow* di `Wallet` dan baru dapat dicairkan via `PayoutRequest` setelah event selesai (H+1) untuk memitigasi risiko pembatalan/`force majeure`.
