# Social TIX Buyle (`/tix/social`) — Blueprint UI/UX & Backend

> **Status**: Rancangan Arsitektur & Spesifikasi Implementasi (Siap Eksekusi Bertahap)  
> **Target URL Utama**: `https://buyle.id/tix/social`  
> **Konsep Inti**: **Social Media Event (Photo-Only & Wajib Fast)** — 1 Akun Terpadu gaya **Facebook × Instagram**, terhubung langsung dengan katalog event (`/tix`), tiket pengunjung (`TicketPass`), dan panel promotor (`/creator/event-attendance`).

---

## 1. Visi Produk & Nilai Jual ke Promotor (Pitching B2B)

Berbeda dari platform ticketing konvensional yang hanya dipakai **1 kali saat membeli tiket**, **BuyleTIX Social (`/tix/social`)** mengubah penonton menjadi komunitas aktif dan mesin promosi organik untuk promotor:

1. **Organic FOMO & Ticket Conversion Engine**
   - Setiap foto momen wajib atau disarankan men-tag **Event (`/tix/{slug}`)**.
   - Kartu postingan selalu menampilkan pill event yang bisa diklik langsung ke halaman pembelian tiket (*"Beli Tiket / Lihat Event →"*).
2. **Verified Hadir Badge (Otentikasi Berbasis `TicketPass`)**
   - User yang membeli tiket dan/atau sudah melakukan scan check-in pada `ticket_passes` (`status` / `checked_in_at IS NOT NULL`) otomatis mendapat lencana **"✓ Hadir di Event"** pada postingan event terkait.
3. **Mode Live Wall / LED Big Screen untuk Venue**
   - Promotor bisa memproyeksikan URL layar penuh (`/tix/{slug}/live-wall`) ke videotron panggung saat jeda acara untuk menayangkan foto pengunjung yang telah disetujui secara *real-time*.
4. **Hemat Biaya & Wajib Fast (Photo-Only)**
   - **Tanpa upload video**: menjaga biaya storage & bandwidth tetap rendah di hosting, mempercepat loading feed di sinyal venue/konser yang padat, serta memastikan tampilan feed bersih ala galeri momen.

---

## 2. Arsitektur Akun Terpadu (1 Akun Tanpa Kebingungan)

### Prinsip Utama: Jangan Memisahkan Akun Pembeli & Creator untuk Posting Sosial
Di codebase saat ini, seluruh pengguna (`buyer`, `seller`, `pos_cashier`, `admin`) sudah berada di tabel `users`:
- **Publik / Guest**: Bisa membuka `/tix/social`, melihat feed foto, membaca komentar, dan membuka halaman event `/tix/{slug}` tanpa login (optimal untuk SEO & viralitas share WhatsApp).
- **User Login (`auth`) — Pembeli Maupun Creator**: Langsung bisa **Upload Foto, Like, Komentar, Bookmark/Save, dan Follow** di `/tix/social` **tanpa perlu mengaktifkan mode Creator/Seller terlebih dahulu** (`middleware(['auth'])`, tidak memakai `role:seller`).
- **Promotor / Creator (`role:seller`)**:
  - Di `/tix/social`, postingan atas nama event miliknya otomatis mendapat lencana **Official Promotor**.
  - Pengaturan moderasi & Live Wall LED tetap berada di **Creator Event Panel** (`/creator/event-attendance`) sehingga alur penonton dan alat kerja panitia tetap terpisah rapi.

---

## 3. Spesifikasi UI/UX (`/tix/social`)

Desain memadukan **familiaritas Facebook** (composer status + feed 3 kolom desktop) dengan **estetika bersih Photo-Only Mobile** (Stories atas + tab filter + tombol kamera mengambang di bawah).

### A. Tampilan Mobile (`< 960px`)
1. **Top Header Ringkas**: Logo `BuyleTIX Social`, pencarian cepat (event/user/caption), tombol notifikasi, dan avatar profil.
2. **Event Stories Bar (Horizontal Scroll)**:
   - Lingkaran pertama: `+ Momen Saya`.
   - Lingkaran berikutnya: Event yang sedang berlangsung atau paling aktif hari ini (menampilkan cover foto momen terbaru + ring warna hijau/oranye jika ada postingan < 24 jam). Klik story membuka Story Viewer foto-foto event tersebut.
3. **Quick Composer Card (*Gaya Facebook*)**:
   - Avatar user + tombol kolom *"Lagi di event mana? Upload foto momenmu..."* + tombol cepat ikon kamera.
   - Sekali klik membuka **Bottom Sheet Upload**:
     1. Pilih/ambil 1–4 foto (langsung dikompres ke WebP di browser).
     2. **Tag Event** (auto-sarankan event dari `ticket_passes` user atau event aktif terbaru dari `products`).
     3. Caption singkat (opsional, maks 400 karakter) + pilihan visibilitas/lokasi zona (*Stage, Festival, VIP, Backstage*, opsional).
     4. Tombol **Posting Momen** (`< 2 detik`).
4. **Filter Tab Pill**:
   - `Explore` (Semua momen terbaru & trending)
   - `Sedang Live` (Event hari ini)
   - `Verified Hadir` (Foto dari pemegang tiket terverifikasi)
   - `Diikuti` (Dari user/promotor yang di-follow)
5. **Feed Card Postingan (Photo-Only)**:
   - **Header Card**: Avatar + Nama + Username + Lencana (`✓ Hadir` / `Official Promotor`) + Tag Event klik-langsung (*"di Nama Event"* ) + waktu relatif (`5m lalu`) + menu `···` (Laporkan / Hapus).
   - **Media Foto**: Rasio rapi `4:5` / `1:1` / grid 2–4 foto, badge jumlah view pojok kiri atas & badge pill tiket/event di pojok kanan/bawah.
   - **Engagement Row**: `♥ Like`, `💬 Komentar`, `↗ Bagikan`, `🔖 Simpan` (Bookmark).
   - **Event Mini CTA**: Jika event masih punya stok tiket aktif, tampilkan strip tipis di bawah card (*"Tiket Tersedia · Mulai Rp XX.XXX →"* menuju `/tix/{slug}`).
6. **Bottom Navigation Bar (5 Slot)**:
   - `Feed` (`/tix/social`) · `Cari` · **`[+] Upload` (FAB Tengah)** · `Tiket Event` (`/tix`) · `Profil / Tiket Saya` (`/tix/social/@username` atau `/akun/pesanan`).

### B. Tampilan Desktop (`>= 960px`, 3 Kolom ala Facebook)
- **Kolom Kiri (Sticky Nav, ~260px)**:
  - Profil singkat user + statistik (`Postingan`, `Pengikut`, `Tiket Event`).
  - Menu cepat: `Beranda Momen`, `Eksplor Event (/tix)`, `Momen Tersimpan`, `Tiket Saya (/akun/pesanan)`, serta pintasan `Kelola Event (/creator/event-attendance)` khusus promotor/creator.
- **Kolom Tengah (`max-width: 620px`)**:
  - Stories Event + Quick Composer Facebook-style + Filter Tabs + Daftar Feed Card dengan *infinite scroll*.
- **Kolom Kanan (Discovery Rail, ~300px)**:
  - **Event Paling Ramai** (berdasarkan jumlah foto & jadwal terdekat + tombol lihat event).
  - **Top Kontributor / Fotografer Event**.

### C. Halaman Profil Sosial User & Integrasi `/tix/{slug}`
- **Profil Sosial Ringan (`/tix/social/@{username}`)**: Bio singkat, tombol `Follow / Ikuti`, total foto & event yang pernah dihadiri, serta grid galeri foto momen user tersebut.
- **Seksi "Momen Pengunjung" di Halaman Detail Event (`/tix/{slug}`)**:
  - Menampilkan grid/strip foto yang men-tag event tersebut (plus CTA *"Upload Momen Kamu di Event Ini"* menuju `/tix/social?event={slug}`).

---

## 4. Arsitektur Performa Tinggi (*Wajib Fast*)

1. **Dual-Stage Image Pipeline (Client + Server WebP)**:
   - **Client-side (`<canvas>`)**: Sebelum dikirim ke server, foto otomatis di-resize maksimal sisi `1280px` dan di-encode ke `image/webp` kualitas `0.82` (~80–180 KB per foto). Upload tetap tembus di jaringan seluler venue yang padat.
   - **Server-side (`HandlesImageUpload`)**: Memanfaatkan `App\Http\Controllers\Admin\HandlesImageUpload` (`gdLoad`, `gdScaleDown`, `gdEncodeWebP`) untuk memvalidasi file dan menghasilkan **2 varian WebP**:
     - `thumb_path` (maks lebar `480px`, kualitas `75`) → dipakai di Feed grid, Story, & Profil.
     - `image_path` (maks lebar `1280px`, kualitas `82`) → dipakai saat Lightbox/Detail & Live Wall LED.
2. **Cursor-Based Pagination (Bukan `OFFSET`)**:
   - Endpoint JSON feed menggunakan `cursor` berbasis `(id)` (`WHERE id < :cursor ORDER BY id DESC LIMIT 12`) agar query tetap konstan `O(1)` meski sudah ada puluhan ribu foto.
3. **Denormalized Counters**:
   - Kolom `likes_count`, `comments_count`, `saves_count`, `views_count` disimpan langsung pada `event_moments` (di-update atomik dengan `increment()`/`decrement()`), menghindari `COUNT(*)` berulang tiap halaman dimuat.
4. **Frontend Optimization**:
   - Skeleton loader saat memuat batch berikutnya (`IntersectionObserver`), `loading="lazy"`, `decoding="async"`, *optimistic UI* saat user menekan Like atau Bookmark agar terasa instan (`0ms` perceived latency).

---

## 5. Desain Database & Skema Migrasi

### 5.1 Tabel `event_moments`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `user_id` | `foreignId -> users` | Pemilik postingan (indexed) |
| `product_id` | `foreignId nullable -> products` | Event yang di-tag (indexed) |
| `caption` | `text nullable` | Caption singkat maks 400 char |
| `zone_label` | `string(60) nullable` | Label area/momen opsional (mis. Stage, Festival, Gate) |
| `cover_thumb_path` | `string` | Path WebP thumbnail utama (480px) untuk feed super cepat |
| `photo_count` | `unsignedTinyInteger default 1` | Jumlah foto (1–4) |
| `is_verified_attendee` | `boolean default false` | `true` jika user punya `TicketPass` valid / sudah check-in pada `product_id` tersebut |
| `is_official_organizer` | `boolean default false` | `true` jika `user_id === product->seller_id` |
| `moderation_status` | `enum('approved','pending','rejected') default 'approved'` | Mengikuti setting moderasi event promotor |
| `likes_count` | `unsignedInteger default 0` | Counter denormalisasi |
| `comments_count` | `unsignedInteger default 0` | Counter denormalisasi |
| `saves_count` | `unsignedInteger default 0` | Counter denormalisasi |
| `views_count` | `unsignedInteger default 0` | Counter denormalisasi |
| `created_at`, `updated_at`, `deleted_at` | `timestamps + softDeletes` | Audit & hapus aman |

**Indeks Wajib `event_moments`**:
- `INDEX idx_feed_cursor (moderation_status, deleted_at, id)`
- `INDEX idx_event_feed (product_id, moderation_status, id)`
- `INDEX idx_user_feed (user_id, id)`

### 5.2 Tabel `event_moment_photos`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `moment_id` | `foreignId -> event_moments` (`cascadeOnDelete`) | Relasi postingan |
| `thumb_path` | `string` | WebP 480px |
| `image_path` | `string` | WebP 1280px |
| `width` | `unsignedSmallInteger nullable` | Lebar asli untuk mencegah CLS |
| `height` | `unsignedSmallInteger nullable` | Tinggi asli untuk aspect-ratio placeholder |
| `sort_order` | `unsignedTinyInteger default 0` | Urutan 0–3 |

### 5.3 Tabel Interaksi & Relasi Sosial
- **`event_moment_likes`**: `id`, `moment_id`, `user_id`, `created_at` + `UNIQUE(moment_id, user_id)`.
- **`event_moment_saves`**: `id`, `moment_id`, `user_id`, `created_at` + `UNIQUE(moment_id, user_id)`.
- **`event_moment_comments`**: `id`, `moment_id`, `user_id`, `parent_id nullable` (balasan 1 tingkat), `body` (`string(500)`), `created_at`, `deleted_at`.
- **`user_follows`**: `id`, `follower_id -> users`, `following_id -> users`, `created_at` + `UNIQUE(follower_id, following_id)`.

### 5.4 Penambahan Kolom Opsional di `products` (Setting Promotor per Event)
- `social_wall_enabled` (`boolean default true`) — aktifkan/nonaktifkan tagging sosial untuk event tersebut.
- `social_require_approval` (`boolean default false`) — jika `true`, foto masuk status `pending` sebelum muncul di feed publik & Live Wall LED.

---

## 6. Routing, Middleware & Backend Controllers

> ⚠️ **Perhatian Kritis di `routes/web.php`**:
> Saat ini baris `114` memiliki `Route::get('/tix/{category}', [TixController::class, 'category'])->name('tix.category');`.
> Maka seluruh route `/tix/social*` **HARUS** didaftarkan **DI ATAS** `/tix/{category}` agar string `social` tidak terbaca sebagai parameter `{category}`.

### 6.1 Daftar Route yang Direncanakan (`routes/web.php`)
```php
// Publik (Guest & User Login bisa lihat tanpa hambatan; throttling aman)
Route::get('/tix/social',                 [TixSocialController::class, 'index'])->name('tix.social');
Route::get('/tix/social/feed',            [TixSocialController::class, 'feed'])->name('tix.social.feed');
Route::get('/tix/social/stories',         [TixSocialController::class, 'stories'])->name('tix.social.stories');
Route::get('/tix/social/events/search',   [TixSocialController::class, 'searchEvents'])->name('tix.social.events.search');
Route::get('/tix/social/m/{moment}',      [TixSocialController::class, 'show'])->name('tix.social.show');
Route::get('/tix/social/m/{moment}/comments', [TixSocialController::class, 'comments'])->name('tix.social.comments');
Route::get('/tix/social/@{username}',     [TixSocialController::class, 'profile'])->name('tix.social.profile');
Route::get('/tix/{slug}/live-wall',       [TixSocialController::class, 'liveWall'])->name('tix.social.live-wall');

// Aksi Sosial Terautentikasi (1 Akun: buyer maupun seller/creator boleh langsung!)
Route::middleware(['auth'])->group(function () {
    Route::post('/tix/social/moments',              [TixSocialController::class, 'store'])->middleware('throttle:15,1')->name('tix.social.store');
    Route::delete('/tix/social/m/{moment}',         [TixSocialController::class, 'destroy'])->name('tix.social.destroy');
    Route::post('/tix/social/m/{moment}/like',      [TixSocialController::class, 'toggleLike'])->middleware('throttle:60,1')->name('tix.social.like');
    Route::post('/tix/social/m/{moment}/save',      [TixSocialController::class, 'toggleSave'])->middleware('throttle:60,1')->name('tix.social.save');
    Route::post('/tix/social/m/{moment}/comments',  [TixSocialController::class, 'storeComment'])->middleware('throttle:30,1')->name('tix.social.comment.store');
    Route::delete('/tix/social/comments/{comment}', [TixSocialController::class, 'destroyComment'])->name('tix.social.comment.destroy');
    Route::post('/tix/social/follow/{user}',        [TixSocialController::class, 'toggleFollow'])->middleware('throttle:40,1')->name('tix.social.follow');
});

// Panel Moderasi Promotor (di bawah prefix 'creator' role:seller)
Route::prefix('creator')->name('creator.')->middleware(['auth', 'role:seller'])->group(function () {
    Route::get('/social-moderation',                  [CreatorSocialModerationController::class, 'index'])->name('social.moderation');
    Route::post('/social-moderation/{moment}/status', [CreatorSocialModerationController::class, 'updateStatus'])->name('social.moderation.status');
    Route::post('/social-moderation/event/{product}', [CreatorSocialModerationController::class, 'updateEventSettings'])->name('social.moderation.settings');
});
```

### 6.2 Pengecekan Keamanan & Integritas
1. **Validasi Upload Ketat**: `image|mimes:jpeg,png,jpg,webp|max:6144`, maks `4` foto per postingan. Server selalu re-encode melalui PHP GD (`HandlesImageUpload`) untuk membersihkan payload EXIF berbahaya & memastikan format WebP seragam.
2. **Otorisasi Kepemilikan**:
   - `destroy` hanya boleh oleh pemilik `moment->user_id`, pemilik event (`product->seller_id`), atau `admin`/`super_admin`.
   - `CreatorSocialModerationController` memverifikasi bahwa `product->seller_id === auth()->id()`.
3. **Auto-Deteksi Badge Verified Hadir (Saat `store`)**:
   ```php
   $isAttendee = TicketPass::where('product_id', $productId)
       ->where(function ($q) use ($user) {
           $q->where('user_id', $user->id)
             ->orWhere('holder_email', $user->email);
       })
       ->whereIn('status', ['valid', 'used', 'checked_in'])
       ->exists();
   ```
4. **Onboarding Middleware (`EnsureOnboardingCompleted`)**:
   - Pastikan path `tix/social*` tidak memaksa guest login, dan bila user baru selesai checkout tiket atau daftar via `/tix/auth` langsung ingin post di `/tix/social`, siapkan pengecualian jika diperlukan atau arahkan mulus.
5. **Pelaporan Konten**: Integrasi langsung dengan tombol lapor ke `ReportAbuseController` (pola yang sudah dipakai di `partials/report_modal.blade.php`).

---

## 7. Struktur File Baru yang Akan Dibuat Saat Eksekusi

- **Migrations**:
  - `database/migrations/xxxx_create_event_moments_tables.php`
- **Models**:
  - `app/Models/EventMoment.php`
  - `app/Models/EventMomentPhoto.php`
  - `app/Models/EventMomentComment.php`
- **Controllers**:
  - `app/Http/Controllers/TixSocialController.php`
  - `app/Http/Controllers/Creator/CreatorSocialModerationController.php`
- **Views**:
  - `resources/views/tix/social/index.blade.php` (Feed utama Facebook × IG Photo-Only)
  - `resources/views/tix/social/profile.blade.php` (Profil sosial user & event yang dihadiri)
  - `resources/views/tix/social/show.blade.php` (Detail postingan foto + OG meta untuk preview share WhatsApp)
  - `resources/views/tix/social/live_wall.blade.php` (Fullscreen slideshow untuk proyektor/LED panggung venue)
  - `resources/views/tix/social/partials/_moment_card.blade.php`
  - `resources/views/tix/social/partials/_composer_modal.blade.php`
  - `resources/views/creator/social_moderation.blade.php`

---

## 8. Roadmap Implementasi Bertahap

### Fase 1 — MVP Core (`/tix/social` Aktif & Cepat)
- [ ] Migrasi tabel `event_moments`, `event_moment_photos`, `likes`, `comments`, `saves`, `follows`.
- [ ] Backend `TixSocialController` (`index`, `feed` cursor JSON, `store` dual-WebP, `toggleLike`, `storeComment`, `toggleSave`).
- [ ] Frontend `/tix/social`: Mobile-first Photo-Only + Desktop 3 kolom ala Facebook, Story Bar Event, Composer Upload WebP di HP, dan tag event.
- [ ] Integrasi strip "Momen Pengunjung" pada halaman detail event `/tix/{slug}` (`resources/views/services/show.blade.php` / partial TIX) + link shortcut dari `/tix` ke `/tix/social`.

### Fase 2 — Selling Point Promotor (Live Wall & Moderasi)
- [ ] Halaman `/tix/{slug}/live-wall` (slideshow fullscreen WebSocket/polling 5 detik untuk LED venue).
- [ ] Panel moderasi di `/creator/social-moderation` (toggle auto-publish vs approval-required, approve/reject sekali klik).
- [ ] Lencana **✓ Hadir di Event** otomatis berbasis `TicketPass` dan lencana **Official Promotor**.

### Fase 3 — Komunitas & Monetisasi B2B
- [ ] Halaman profil `/tix/social/@{username}` & fitur `Follow`.
- [ ] **Official Photographer Album** (upload batch oleh promotor/fotografer event dengan watermark logo event + fitur unlock/download untuk pengunjung).
- [ ] Laporan analitik konversi untuk promotor (*Impressions Momen → Klik Beli Tiket*).
