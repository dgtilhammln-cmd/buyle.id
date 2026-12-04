<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleTranslation;
use App\Models\Author;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class TixTopicClusterArticleSeeder extends Seeder
{
    public function run(): void
    {
        $author = Author::first();
        if (!$author) {
            $author = Author::create([
                'name'       => 'Tim Editorial BuyleTIX',
                'slug'       => 'tim-editorial-buyletix',
                'is_active'  => true,
            ]);
        }

        $articles = [
            // 1. Platform ticketing & Platform tiket event
            [
                'slug'         => 'rekomendasi-platform-ticketing-terbaik-kelola-event-indonesia',
                'category'     => 'Event & Ticketing',
                'tags'         => ['platform ticketing', 'platform tiket event', 'sistem tiket event online', 'aplikasi jual tiket event', 'buyletix'],
                'title'        => '7 Rekomendasi Platform Ticketing Terbaik untuk Kelola Event di Indonesia',
                'excerpt'      => 'Perbandingan kriteria penting memilih platform ticketing di Indonesia—mulai dari QR check-in, pembayaran QRIS/VA, pencairan dana, hingga keunggulan praktis BuyleTIX dengan 0% platform fee untuk EO.',
                'meta_title'   => '7 Rekomendasi Platform Ticketing Terbaik di Indonesia',
                'meta_desc'    => 'Bandingkan fitur sistem tiket event online seperti QR check-in, QRIS/VA, dan biaya platform. Temukan keunggulan BuyleTIX 0% potongan untuk EO.',
                'meta_keywords'=> 'platform ticketing, platform tiket event, sistem tiket event online, aplikasi jual tiket event, buyletix, buyle tix',
                'featured_snippet' => 'Memilih platform ticketing terbaik di Indonesia perlu melihat dukungan pembayaran otomatis (QRIS & Virtual Account), validasi E-Tiket QR anti-duplikasi di pintu gate, transparansi biaya admin, serta keamanan pencairan dana. BuyleTIX hadir dengan 0% platform fee bagi Event Organizer, gate scanner berbasis browser HP tanpa sewa alat, dan sistem escrow terverifikasi.',
                'cta_text'     => 'Coba Platform Ticketing BuyleTIX (0% Fee EO)',
                'cta_url'      => '/tix/info',
                'faqs'         => [
                    [
                        'q' => 'Apa fitur terpenting saat memilih aplikasi jual tiket event?',
                        'a' => 'Pastikan platform memiliki kuota real-time anti-oversell, metode pembayaran lengkap (QRIS & Virtual Account), pengiriman E-Tiket QR otomatis, gate scanner cepat di smartphone panitia, serta alur pencairan dana yang jelas.'
                    ],
                    [
                        'q' => 'Berapa potongan biaya untuk Event Organizer di BuyleTIX?',
                        'a' => 'Platform fee di BuyleTIX adalah 0% (gratis potongan platform bagi EO). Biaya admin payment gateway sebesar 3% dihitung transparan, dan untuk event/seminar gratis tidak dikenakan biaya sama sekali.'
                    ],
                    [
                        'q' => 'Apakah panitia harus menyewa scanner barcode khusus saat hari-H?',
                        'a' => 'Tidak harus. Panitia dapat memakai Gate Scanner BuyleTIX langsung melalui kamera browser smartphone, dan juga tersedia opsi cetak gelang tiket (wristband barcode/QR/RFID) jika acara membutuhkan akses fisik.'
                    ],
                ],
                'content'      => <<<'HTML'
<p>Mengelola penjualan tiket secara manual lewat chat dan verifikasi bukti transfer satu per satu sering kali menjadi sumber kesalahan rekap, kuota jebol, hingga antrean panjang di pintu masuk venue. Karena itu, memilih <strong>platform ticketing</strong> yang tepat menjadi fondasi utama keberhasilan acara—baik konser musik, seminar, workshop, maupun pameran.</p>

<p>Sebelum menentukan pilihan, penyelenggara perlu memahami fitur inti dari sebuah <strong>sistem tiket event online</strong> modern serta membandingkan opsi yang tersedia di Indonesia.</p>

<h2>Kriteria Wajib Memilih Platform Tiket Event</h2>
<ul>
    <li><strong>Pengelolaan Kuota &amp; Multi-Tier Real-Time:</strong> Mendukung kategori bertingkat seperti <em>Early Bird</em>, <em>Presale</em>, <em>Regular</em>, <em>VIP</em>, hingga <em>Bundling</em> dengan pengurangan stok otomatis saat checkout.</li>
    <li><strong>Metode Pembayaran Otomatis:</strong> Pembeli di Indonesia sangat mengandalkan QRIS (e-wallet &amp; m-banking) serta Virtual Account bank besar (BCA, Mandiri, BRI, BNI) agar transaksi terkonfirmasi instan tanpa verifikasi manual.</li>
    <li><strong>E-Tiket QR &amp; Gate Scanner Cepat:</strong> Tiket otomatis terkirim ke email setelah lunas dan hanya bisa di-scan satu kali di pintu masuk guna mencegah pemalsuan atau duplikasi tangkapan layar.</li>
    <li><strong>Transparansi Biaya &amp; Keamanan Pencairan Dana:</strong> Rincian biaya administrasi jelas di awal serta terlindungi mekanisme escrow atau verifikasi identitas penyelenggara (e-KYC).</li>
</ul>

<h2>7 Rekomendasi Platform Ticketing &amp; Opsi Pengelolaan Event</h2>

<h3>1. BuyleTIX (buyle.id/tix)</h3>
<p><strong>BuyleTIX</strong> adalah ekosistem tiket digital di bawah platform <a href="https://buyle.id/tix">buyle.id/tix</a> yang dirancang khusus untuk membantu Event Organizer (EO), promotor musik, kampus, maupun komunitas menjalankan acara secara efisien. Keunggulan praktis BuyleTIX meliputi:</p>
<ul>
    <li><strong>0% Biaya Platform untuk EO:</strong> Penyelenggara menerima 100% harga pokok tiket tanpa potongan platform, dengan biaya admin payment gateway 3% yang tampil transparan (bisa disimulasikan langsung di <a href="https://buyle.id/tix/info#simulasi-biaya">kalkulator biaya BuyleTIX</a>).</li>
    <li><strong>Gratis Penuh untuk Event Rp 0:</strong> Cocok bagi panitia webinar, seminar kampus, maupun meetup komunitas gratis.</li>
    <li><strong>Gate Scanner Tanpa Sewa Alat:</strong> Panitia cukup membuka kamera browser smartphone dengan kecepatan respon check-in di bawah 0,2 detik serta proteksi 1 tiket hanya untuk 1 kali scan.</li>
    <li><strong>Multi-Gate &amp; Mode Kru:</strong> Pembagian tugas staf lapangan terpisah dari dashboard keuangan utama EO dan tersinkronisasi real-time antar pintu masuk.</li>
    <li><strong>Pembayaran Lengkap &amp; Escrow e-KYC:</strong> Terintegrasi QRIS dan Virtual Account (BCA, Mandiri, BRI, BNI) serta verifikasi e-KYC untuk pencairan dana yang aman.</li>
</ul>

<h3>2. Loket.com</h3>
<p>Loket.com merupakan salah satu penyedia layanan ticketing berskala besar di Indonesia yang kerap menangani konser artis internasional, festival musik utama, dan acara hiburan komersial dengan kebutuhan distribusi masif.</p>

<h3>3. KiosTix</h3>
<p>KiosTix dikenal melayani penjualan tiket konser besar, pertunjukan hiburan, dan acara olahraga nasional dengan dukungan distribusi online maupun integrasi penukaran tiket fisik di lokasi acara.</p>

<h3>4. Eventbrite</h3>
<p>Eventbrite adalah platform manajemen acara global yang banyak dipakai untuk konferensi internasional, seminar bisnis, dan komunitas lintas negara yang audiensnya sudah terbiasa bertransaksi dalam ekosistem global.</p>

<h3>5. YesPlis</h3>
<p>YesPlis populer di kalangan promotor musik independen, festival kreatif, dan gigs anak muda di Indonesia untuk distribusi tiket pertunjukan langsung.</p>

<h3>6. TipTip</h3>
<p>TipTip berfokus pada ekosistem kreator dan komunitas di Indonesia, memfasilitasi penyelenggaraan acara berbayar maupun sesi interaksi kreator bersama pengikutnya.</p>

<h3>7. Formulir Online + Konfirmasi Manual (Untuk Skala Mikro Internal)</h3>
<p>Untuk acara internal yang pesertanya terbatas di bawah beberapa puluh orang (misalnya arisan komunitas atau pertemuan tertutup), panitia terkadang masih memakai formulir gratis dan pencatatan manual—meski cara ini tidak disarankan untuk acara publik karena rawan salah rekap dan tidak memiliki QR anti-duplikasi.</p>

<h2>Ringkasan Checklist Sebelum Memilih Aplikasi Jual Tiket Event</h2>
<table>
    <thead>
        <tr>
            <th>Aspek Evaluasi</th>
            <th>Yang Harus Dipastikan Penyelenggara</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Struktur Biaya</strong></td>
            <td>Pastikan apakah ada potongan platform untuk EO (di BuyleTIX: 0% potongan platform, admin gateway 3%).</td>
        </tr>
        <tr>
            <td><strong>Check-in Venue</strong></td>
            <td>Mendukung scan QR dari browser smartphone panitia tanpa biaya sewa alat tambahan.</td>
        </tr>
        <tr>
            <td><strong>Akses Tim Lapangan</strong></td>
            <td>Memiliki pemisahan akses kru pintu masuk agar data finansial penyelenggara tetap terjaga.</td>
        </tr>
        <tr>
            <td><strong>Rekap &amp; Analitik</strong></td>
            <td>Tersedia pantauan kuota terjual, rasio kehadiran real-time, dan ekspor daftar peserta.</td>
        </tr>
    </tbody>
</table>

<p>Ingin menguji estimasi pendapatan bersih acara Anda sekarang? Kunjungi halaman <a href="https://buyle.id/tix/info">Platform Ticketing EO BuyleTIX</a> atau langsung daftarkan akun penyelenggara di <a href="https://buyle.id/tix/auth">Portal BuyleTIX</a>.</p>
HTML
            ],

            // 2. Platform ticketing gratis
            [
                'slug'         => 'cara-jual-tiket-event-online-platform-ticketing-gratis',
                'category'     => 'Event & Ticketing',
                'tags'         => ['platform ticketing gratis', 'buat tiket event gratis', 'website jual tiket online', 'manajemen tiket acara', 'buyletix'],
                'title'        => 'Cara Jual Tiket Event Online Tanpa Ribet Pakai Platform Ticketing Gratis',
                'excerpt'      => 'Panduan langkah demi langkah bagi EO pemula, panitia kampus, dan komunitas untuk membuat halaman event, mengatur kuota, hingga membagikan e-tiket QR tanpa biaya sistem mahal.',
                'meta_title'   => 'Cara Jual Tiket Event Online Pakai Platform Gratis',
                'meta_desc'    => 'Panduan lengkap EO pemula membuat halaman acara, atur kuota kategori tiket, & bagikan e-tiket QR gratis pakai platform ticketing BuyleTIX.',
                'meta_keywords'=> 'platform ticketing gratis, buat tiket event gratis, website jual tiket online, manajemen tiket acara, seminar gratis, buyletix',
                'featured_snippet' => 'EO pemula dan komunitas dapat menjual maupun membagikan tiket event secara online tanpa biaya langganan melalui BuyleTIX. Pembuatan tiket acara gratis (Rp 0) bebas biaya penuh, sementara tiket berbayar menerapkan 0% platform fee bagi penyelenggara dengan E-Tiket QR otomatis dan check-in lewat browser HP.',
                'cta_text'     => 'Buat Event Gratis Sekarang di BuyleTIX',
                'cta_url'      => '/tix/auth',
                'faqs'         => [
                    [
                        'q' => 'Apakah membuat halaman event dan tiket gratis di BuyleTIX dipungut biaya?',
                        'a' => 'Tidak. Pendaftaran penyelenggara gratis, pembuatan tiket gratis (Rp 0) tidak dikenakan biaya, dan untuk tiket berbayar berlaku 0% potongan platform bagi EO.'
                    ],
                    [
                        'q' => 'Berapa lama proses pendaftaran sampai link tiket siap disebar?',
                        'a' => 'Setelah mendaftar di portal buyle.id/tix/auth, mengisi detail acara, dan melengkapi verifikasi e-KYC untuk event berbayar, halaman tiket online langsung aktif dan tautannya bisa dibagikan ke media sosial.'
                    ],
                ],
                'content'      => <<<'HTML'
<p>Bagi Event Organizer (EO) pemula, panitia acara kampus, maupun penggerak komunitas, anggaran awal sering kali menjadi kendala terbesar saat ingin mendigitalisasi penjualan tiket. Menyewa developer untuk membangun <strong>website jual tiket online</strong> sendiri jelas memakan waktu dan biaya, sedangkan mencatat pendaftar secara manual lewat spreadsheet rawan menimbulkan tiket ganda.</p>

<p>Solusinya adalah memanfaatkan <strong>platform ticketing gratis</strong> yang tidak memungut biaya sewa sistem bulanan. Di <a href="https://buyle.id/tix/info">BuyleTIX</a>, Anda dapat membuat halaman event gratis maupun berbayar dengan potongan platform <strong>0%</strong>.</p>

<h2>Persiapan Sebelum Membuka Penjualan Tiket</h2>
<ul>
    <li><strong>Detail Acara Jelas:</strong> Siapkan nama acara, poster berukuran proporsional, tanggal &amp; jam (WIB), serta alamat venue (atau info akses online untuk webinar).</li>
    <li><strong>Struktur Kuota &amp; Harga:</strong> Tentukan apakah seluruh tiket bersifat gratis (Rp 0) atau terbagi menjadi beberapa kategori harga seperti Presale dan Regular.</li>
    <li><strong>Data Peserta yang Dibutuhkan:</strong> Tentukan informasi yang perlu diisi pembeli saat checkout—misalnya nama lengkap pemegang tiket, nomor WhatsApp, dan identitas resmi (KTP/Kartu Pelajar) bila diperlukan saat check-in.</li>
</ul>

<h2>Langkah demi Langkah Jual &amp; Distribusi Tiket di BuyleTIX</h2>

<h3>Langkah 1: Daftar Akun Penyelenggara</h3>
<p>Buka halaman <a href="https://buyle.id/tix/auth">buyle.id/tix/auth</a> untuk mendaftarkan akun EO atau kreator. Prosesnya cepat dan tidak memerlukan biaya aktivasi.</p>

<h3>Langkah 2: Lengkapi Verifikasi e-KYC (Khusus Event Berbayar)</h3>
<p>Jika Anda menjual tiket berbayar, lengkapi verifikasi identitas <strong>e-KYC</strong> di dashboard. Langkah ini melindungi dana pembeli sekaligus memastikan pencairan omzet ke rekening penyelenggara berjalan aman.</p>

<h3>Langkah 3: Buat Produk Tiket &amp; Atur Kuota Otomatis</h3>
<p>Pada menu tambah produk tiket, masukkan deskripsi acara, pilih kategori yang sesuai (seperti Seminar, Workshop, Musik, atau Komunitas), lalu atur:</p>
<ul>
    <li>Harga tiket (isi <code>0</code> jika ingin <a href="https://buyle.id/tix/gratis">buat tiket event gratis</a>).</li>
    <li>Jumlah kuota per tier variasi agar sistem otomatis menandai <em>Sold Out</em> saat kuota habis.</li>
    <li>Mode acara (<strong>Offline</strong> dengan alamat venue atau <strong>Online</strong> untuk webinar).</li>
</ul>

<h3>Langkah 4: Publikasikan &amp; Sebarkan Link Acara</h3>
<p>Begitu diterbitkan, event Anda langsung memiliki halaman khusus yang mudah diakses dari smartphone dan otomatis terindeks di katalog <a href="https://buyle.id/tix">buyle.id/tix</a>. Bagikan tautan tersebut ke bio Instagram, TikTok, dan grup komunitas.</p>

<h3>Langkah 5: Pantau Transaksi &amp; Check-In Hari-H Tanpa Modal Alat</h3>
<p>Pembeli yang berhasil mendaftar atau melunasi pembayaran via QRIS/Virtual Account langsung menerima <strong>E-Tiket ber-QR Code</strong> di email mereka. Pada hari pelaksanaan, panitia tinggal membuka dashboard <strong>Gate Scanner</strong> dari browser HP masing-masing untuk memindai tiket masuk dalam hitungan kurang dari 0,2 detik.</p>

<h2>Tips Tambahan agar Manajemen Tiket Acara Lebih Efisien</h2>
<ul>
    <li>Simulasikan terlebih dahulu perhitungan harga jual dan biaya admin 3% menggunakan <a href="https://buyle.id/tix/info#simulasi-biaya">Simulasi Biaya Tiket BuyleTIX</a> agar margin acara tetap aman.</li>
    <li>Jika melibatkan panitia lapangan tambahan untuk berjaga di pintu masuk, aktifkan <strong>Mode Kru</strong> supaya kru bisa fokus melakukan scan tiket tanpa harus mengakses menu keuangan penyelenggara.</li>
</ul>
HTML
            ],

            // 3. Tiket event
            [
                'slug'         => 'panduan-manajemen-tiket-event-early-bird-hingga-checkin-qr',
                'category'     => 'Event & Ticketing',
                'tags'         => ['tiket event', 'jual tiket event', 'sistem check-in tiket', 'e-ticket acara', 'manajemen peserta event'],
                'title'        => 'Panduan Lengkap Manajemen Tiket Event: Dari Pricing Early Bird hingga Check-in QR',
                'excerpt'      => 'Strategi teknis mengatur kategori tiket bertingkat (Early Bird, Presale, VIP), mengunci data peserta yang akurat, mencegah kecurangan tiket ganda, serta mempercepat antrean gate masuk.',
                'meta_title'   => 'Manajemen Tiket Event: Pricing Early Bird s/d Check-in QR',
                'meta_desc'    => 'Pelajari strategi manajemen peserta & tiket event: pembagian kuota Early Bird/Presale/VIP, validasi identitas, pencegahan fraud, & check-in QR.',
                'meta_keywords'=> 'tiket event, jual tiket event, sistem check-in tiket, e-ticket acara, manajemen peserta event, early bird, qr scanner',
                'featured_snippet' => 'Manajemen tiket event yang efektif mencakup strategi tiering harga (Early Bird, Presale, VIP, Bundling) dengan kuota ketat, pencatatan identitas pemegang tiket saat checkout, penggunaan E-Tiket QR sekali scan untuk mencegah duplikasi, dan sinkronisasi multi-gate kru secara real-time.',
                'cta_text'     => 'Kelola Sistem Check-In Event Anda',
                'cta_url'      => '/tix/info',
                'faqs'         => [
                    [
                        'q' => 'Bagaimana cara mencegah 1 E-Tiket QR dipakai masuk oleh beberapa orang?',
                        'a' => 'Sistem check-in digital BuyleTIX memvalidasi setiap QR Code secara unik dan langsung menandainya sudah terpakai (1 kali scan). Upaya pemindaian ulang kode yang sama akan otomatis ditolak oleh aplikasi scanner panitia.'
                    ],
                    [
                        'q' => 'Mengapa penting membedakan kuota Early Bird, Presale, dan VIP?',
                        'a' => 'Pembagian tier harga menciptakan urgensi pembelian lebih awal (membantu arus kas persiapan event) sekaligus memberi pilihan nilai tambah seperti seating khusus atau paket bundling.'
                    ],
                ],
                'content'      => <<<'HTML'
<p>Keberhasilan operasional sebuah acara sangat ditentukan oleh seberapa rapi <strong>manajemen peserta event</strong> dari fase pre-event hingga hari pelaksanaan. Penjualan <strong>tiket event</strong> yang ramai bisa berubah menjadi kekacauan di pintu masuk apabila kuota tidak terkunci otomatis atau validasi tiket masih mengandalkan daftar nama cetak.</p>

<p>Berikut panduan teknis mengatur siklus ticketing secara menyeluruh, mulai dari struktur harga hingga orkestrasi <strong>sistem check-in tiket</strong> berbasis QR.</p>

<h2>1. Merancang Strategi Pricing &amp; Variasi Tier Tiket</h2>
<p>Memecah kuota menjadi beberapa gelombang harga jauh lebih efektif dibanding menjual satu harga datar sejak hari pertama:</p>
<ul>
    <li><strong>Early Bird (Kuota Ketat):</strong> Harga paling ekonomis dengan jumlah terbatas untuk memancing gelombang pembeli pertama sekaligus validasi minat audiens.</li>
    <li><strong>Presale &amp; Regular:</strong> Kategori utama untuk menjaga momentum penjualan stabil menjelang minggu pelaksanaan acara.</li>
    <li><strong>VIP &amp; Paket Bundling:</strong> Disediakan untuk segmen penonton yang menginginkan fasilitas lebih (misalnya akses tempat duduk khusus atau paket grup isi 2–5 tiket sekaligus).</li>
    <li><strong>Kuota OTS (On The Spot):</strong> Disiapkan terpisah hanya jika kapasitas venue masih mencukupi di hari-H.</li>
</ul>

<h2>2. Mengamankan Data Pemegang Tiket Saat Checkout</h2>
<p>Pastikan <strong>e-ticket acara</strong> terhubung ke data pemegang tiket yang valid. Pada halaman pembelian tiket di <a href="https://buyle.id/tix">BuyleTIX</a>, pembeli melengkapi nama lengkap, kontak aktif, serta nomor identitas (seperti KTP, SIM, Paspor, atau Kartu Pelajar) bila dibutuhkan oleh penyelenggara. Data ini memudahkan verifikasi di lokasi jika peserta mengalami kendala perangkat.</p>

<h2>3. Mencegah Tiket Ganda (Fraud) di Pintu Masuk</h2>
<p>Celah terbesar pada tiket PDF statis tanpa validasi sistem adalah pembajakan kode lewat tangkapan layar (<em>screenshot</em>) yang dibagikan ke beberapa orang. Untuk menutup celah tersebut:</p>
<ul>
    <li>Setiap transaksi sukses menghasilkan QR Code unik yang tercatat di database real-time.</li>
    <li>Begitu tiket dipindai di pintu masuk oleh panitia, statusnya langsung berubah menjadi sudah check-in (<em>anti-passback</em> / hanya berlaku 1 kali scan).</li>
    <li>Jika ada kode QR yang sama dipindai ulang di gate lain, layar scanner panitia seketika menampilkan penolakan.</li>
</ul>

<h2>4. Mempercepat Antrean Venue dengan Multi-Gate &amp; Mode Kru</h2>
<p>Pada acara berkapasitas ratusan hingga ribuan orang, penumpukan di satu pintu masuk adalah hambatan utama. Dengan fitur <strong>Gate Scanner</strong> berbasis browser HP di <a href="https://buyle.id/tix/info">BuyleTIX</a>:</p>
<ul>
    <li>Penyelenggara dapat membagi petugas ke Gate 1, Gate 2, Gate VIP, dan seterusnya tanpa menyewa mesin barcode tambahan.</li>
    <li>Petugas lapangan cukup masuk lewat <strong>Mode Kru</strong> sesuai gate penugasannya, sehingga seluruh data check-in langsung tersinkronisasi real-time di dashboard pusat.</li>
    <li>EO dapat memantau metrik krusial kapan saja: total tiket terbit, jumlah hadir (<em>checked-in</em>), persentase kehadiran, serta ekspor rekap CSV peserta.</li>
</ul>

<p>Siap menerapkan manajemen ticketing yang lebih rapi untuk acara Anda berikutnya? Pelajari seluruh modulnya di <a href="https://buyle.id/tix/info">halaman informasi EO BuyleTIX</a>.</p>
HTML
            ],

            // 4. Platform tiket musik
            [
                'slug'         => 'tips-mengelola-penjualan-tiket-konser-gigs-platform-tiket-musik',
                'category'     => 'Musik & Konser',
                'tags'         => ['platform tiket musik', 'jual tiket konser online', 'tiket gigs', 'sistem tiket konser', 'ticketing musik'],
                'title'        => 'Tips Mengelola Penjualan Tiket Konser & Gigs Skala Menengah dengan Platform Tiket Musik',
                'excerpt'      => 'Cara mengatasi lonjakan trafik saat war tiket, mengatur tier area penonton, mempercepat transaksi QRIS/VA, hingga validasi QR & gelang wristband di gate konser.',
                'meta_title'   => 'Tips Jual Tiket Konser & Gigs di Platform Tiket Musik',
                'meta_desc'    => 'Atasi war tiket konser & gigs skala menengah: kuota tier penonton anti-jebol, bayar QRIS/VA instan, multi-gate scanner & wristband di BuyleTIX.',
                'meta_keywords'=> 'platform tiket musik, jual tiket konser online, tiket gigs, sistem tiket konser, ticketing musik, war tiket, buyletix',
                'featured_snippet' => 'Mengelola penjualan tiket konser dan gigs skala menengah memerlukan platform tiket musik yang mengunci kuota otomatis saat war tiket, menyediakan checkout cepat QRIS & Virtual Account, memisahkan tier area penonton, dan mendukung validasi QR multi-gate maupun penukaran gelang event.',
                'cta_text'     => 'Jelajahi Konser & Buat Event Musik',
                'cta_url'      => '/tix/musik',
                'faqs'         => [
                    [
                        'q' => 'Bagaimana mencegah kuota oversell saat war tiket gigs dibuka?',
                        'a' => 'Gunakan sistem ticketing digital dengan penguncian stok real-time per variasi tiket dan verifikasi pembayaran otomatis QRIS/VA, bukan pemesanan manual lewat chat yang rentan double-booking.'
                    ],
                    [
                        'q' => 'Apakah BuyleTIX mendukung kebutuhan gelang konser (wristband)?',
                        'a' => 'Ya. Selain validasi E-Tiket QR di pintu masuk lewat smartphone panitia, tersedia layanan dukungan cetak gelang tiket fisik (wristband barcode/QR/RFID) yang dapat dikonsultasikan langsung dengan tim BuyleTIX.'
                    ],
                ],
                'content'      => <<<'HTML'
<p>Acara musik—mulai dari showcase band independen, gigs kampus, hingga konser festival skala menengah—memiliki dinamika penjualan tiket yang sangat berbeda dengan seminar biasa. Begitu line-up musisi diumumkan, ratusan hingga ribuan penggemar bisa mengakses halaman pembelian secara bersamaan dalam hitungan menit.</p>

<p>Tanpa dukungan <strong>platform tiket musik</strong> yang stabil, tim promotor kerap kewalahan menghadapi lonjakan trafik saat pembukaan penjualan maupun penumpukan penonton menjelang open gate.</p>

<h2>Tantangan Utama Penjualan Tiket Konser &amp; Gigs Menengah</h2>

<h3>1. Lonjakan Trafik &amp; Risiko Oversell Saat War Tiket</h3>
<p>Saat fase <em>Early Bird</em> atau <em>Presale 1</em> dibuka, pembeli berlomba menyelesaikan transaksi secepat mungkin. Jika stok tiket tidak dikelola oleh sistem real-time, promotor berisiko menjual tiket melebihi kapasitas venue yang aman.</p>
<p>Di kategori <a href="https://buyle.id/tix/musik">event &amp; konser musik BuyleTIX</a>, kuota tiap kategori tiket dihitung per variasi sehingga panitia dapat membatasi secara presisi kapasitas gelombang pertama sebelum lanjut ke gelombang harga berikutnya.</p>

<h3>2. Hambatan Konfirmasi Pembayaran</h3>
<p>Proses transfer manual dengan unggah bukti bayar membuat pembeli menunggu lama dan memicu antrean konfirmasi admin. Solusinya adalah mengandalkan <strong>sistem tiket konser</strong> dengan pembayaran otomatis QRIS serta Virtual Account (BCA, Mandiri, BRI, BNI). Begitu saldo masuk, E-Tiket QR langsung terbit otomatis ke email penonton.</p>

<h3>3. Pembagian Tier Area &amp; Kategori Penonton</h3>
<p>Untuk menjaga keamanan dan kenyamanan alur penonton, pisahkan kategori variasi tiket secara jelas sejak halaman acara:</p>
<ul>
    <li><strong>Festival / Standing:</strong> Area utama di depan panggung dengan kuota sesuai kapasitas keamanan venue.</li>
    <li><strong>Seated / VIP Lounge:</strong> Kategori dengan fasilitas tambahan atau area duduk khusus.</li>
    <li><strong>Tiket Bundling:</strong> Paket berpasangan atau rombongan (misalnya paket 2 atau 4 tiket) untuk mendorong nilai keranjang transaksi lebih tinggi sekaligus mempercepat habisnya kuota.</li>
</ul>

<h3>4. Antrean Panjang Saat Penukaran Gelang &amp; Open Gate</h3>
<p>Pada gigs dan festival musik, penumpukan sering terjadi saat pemeriksaan E-Tiket atau penukaran gelang masuk. Praktik terbaik di lapangan meliputi:</p>
<ul>
    <li><strong>Buka Beberapa Jalur Gate Scanner:</strong> Gunakan beberapa smartphone panitia sekaligus di pintu masuk memakai Mode Kru agar pemindaian QR tetap di bawah 0,2 detik per penonton dan sinkron mencegah tiket duplikat.</li>
    <li><strong>Pisahkan Jalur Penonton VIP &amp; Regular:</strong> Tugaskan kru khusus per gate agar arus masuk tetap mengalir lancar sebelum penampil utama naik panggung.</li>
    <li><strong>Pertimbangkan Gelang Wristband Event:</strong> Untuk konser skala menengah yang penontonnya boleh keluar-masuk area festival, tim penyelenggara dapat menggabungkan check-in QR awal dengan penukaran gelang fisik (barcode/QR/RFID) yang informasinya tersedia di <a href="https://buyle.id/tix/info#simulasi-biaya">portal BuyleTIX EO</a>.</li>
</ul>

<p>Lihat contoh jadwal dan halaman event konser aktif di <a href="https://buyle.id/tix/konser">BuyleTIX Konser</a> atau siapkan sistem <strong>ticketing musik</strong> acara Anda dengan 0% platform fee di <a href="https://buyle.id/tix/auth">BuyleTIX</a>.</p>
HTML
            ],

            // 5. Platform tiket pameran
            [
                'slug'         => 'sistem-registrasi-platform-tiket-pameran-expo-bazaar-workshop',
                'category'     => 'Pameran & Expo',
                'tags'         => ['platform tiket pameran', 'tiket expo online', 'sistem tiket pameran', 'registrasi pengunjung pameran', 'workshop'],
                'title'        => 'Sistem Registrasi & Platform Tiket Pameran Modern untuk Expo, Bazaar, dan Workshop',
                'excerpt'      => 'Solusi registrasi pengunjung pameran, tiket terusan harian expo, transaksi walk-in cepat via QRIS, bundling kelas/workshop, dan laporan traffic pengunjung untuk tenant serta sponsor.',
                'meta_title'   => 'Platform Tiket Pameran & Registrasi Expo/Bazaar Modern',
                'meta_desc'    => 'Kelola registrasi pengunjung pameran, tiket harian expo, walk-in QRIS instan, & bundling workshop dengan rekap traffic akurat di BuyleTIX.',
                'meta_keywords'=> 'platform tiket pameran, tiket expo online, sistem tiket pameran, registrasi pengunjung pameran, tiket workshop, buyletix',
                'featured_snippet' => 'Platform tiket pameran modern membantu penyelenggara expo, art exhibition, bazaar, dan workshop mengatur tiket harian maupun bundling kelas, melayani registrasi pengunjung walk-in lewat QRIS atau tiket gratis Rp 0, serta menghasilkan data traffic check-in akurat bagi tenant dan sponsor.',
                'cta_text'     => 'Lihat Event Pameran & Buat Tiket Expo',
                'cta_url'      => '/tix/pameran',
                'faqs'         => [
                    [
                        'q' => 'Bagaimana cara menangani pengunjung walk-in di pameran tanpa antrean meja registrasi?',
                        'a' => 'Pasang tautan atau QR halaman acara di pintu masuk pameran agar pengunjung walk-in dapat langsung mengisi registrasi (tiket gratis Rp 0 atau bayar via QRIS instan) dari HP sendiri dan langsung men-scan E-Tiket QR di gate.'
                    ],
                    [
                        'q' => 'Apakah panitia bisa memisahkan tiket masuk pameran dengan tiket kelas/workshop berbayar?',
                        'a' => 'Bisa. Anda dapat membuat beberapa variasi kategori tiket dalam satu halaman event—misalnya Tiket Masuk Pameran Harian (gratis/berbayar), All-Day Pass, hingga Paket Bundling Masuk + Workshop.'
                    ],
                ],
                'content'      => <<<'HTML'
<p>Berbeda dengan konser yang penontonnya datang bersamaan di satu malam, penyelenggaraan pameran seni, business expo, bazaar kreatif, dan rangkaian workshop memiliki pola kunjungan sepanjang hari—sering kali berlangsung 2 hingga beberapa hari berturut-turut.</p>

<p>Mengandalkan buku tamu kertas di meja depan menyulitkan penyelenggara menghitung traffic pengunjung yang akurat bagi sponsor dan tenant. Inilah alasan <strong>platform tiket pameran</strong> modern kini menjadi standar baru untuk expo dan bazaar.</p>

<h2>Kebutuhan Khusus Sistem Tiket Pameran &amp; Expo</h2>

<h3>1. Pengaturan Tiket Terusan &amp; Sesi Harian</h3>
<p>Dalam pameran berskala besar, kepadatan hall harus tetap nyaman bagi pengunjung untuk berinteraksi dengan tenant. Melalui variasi kategori tiket di <a href="https://buyle.id/tix/pameran">BuyleTIX Pameran</a>, EO dapat membagi jenis akses secara fleksibel:</p>
<ul>
    <li><strong>Daily Pass (Day 1 / Day 2 / Day 3):</strong> Mengontrol sebaran kunjungan harian sehingga tidak menumpuk di satu hari saja.</li>
    <li><strong>Full Expo Pass:</strong> Tiket terusan bagi pengunjung bisnis atau kolektor yang hadir sepanjang rangkaian acara.</li>
    <li><strong>Bundling Pameran + Kelas/Seminar:</strong> Menggabungkan akses area bazaar gratis atau ekonomis dengan sesi khusus <a href="https://buyle.id/tix/workshop">workshop praktik</a> maupun talkshow berkuota kursi terbatas.</li>
</ul>

<h3>2. Registrasi Pengunjung Walk-In di Lokasi Lebih Cepat</h3>
<p>Sebagian pengunjung expo dan bazaar datang secara spontan tanpa membeli <strong>tiket expo online</strong> sebelumnya. Agar tidak terjadi antrean panjang pengisian formulir di meja registrasi:</p>
<ul>
    <li>Cetak banner kecil berisi QR Code link halaman registrasi event di area pre-function.</li>
    <li>Pengunjung walk-in langsung memindai QR memakai HP pribadi, memilih tiket (gratis Rp 0 atau berbayar dengan checkout QRIS instan), dan dalam hitungan detik langsung menerima E-Tiket QR untuk di-scan petugas gate.</li>
</ul>

<h3>3. Pendataan Traffic Pengunjung Akurat untuk Sponsor &amp; Tenant</h3>
<p>Nilai jual utama sebuah expo di mata sponsor dan peserta pameran (exhibitor) adalah bukti jumlah kunjungan nyata, bukan sekadar perkiraan kasar. Dengan <strong>sistem tiket pameran</strong> berbasis scan QR:</p>
<ul>
    <li>Setiap check-in pengunjung di pintu hall langsung terekam waktunya di dashboard statistik penyelenggara.</li>
    <li>EO bisa mengetahui perbandingan antara jumlah pendaftar (<em>tiket terbit</em>) dan pengunjung yang benar-benar hadir (<em>checked-in</em>).</li>
    <li>Rekap data peserta (nama, kontak, kategori tiket yang diambil) dapat diunduh sebagai bahan evaluasi maupun laporan resmi pasca-acara.</li>
</ul>

<h2>Mulai Kelola Tiket Expo &amp; Workshop Tanpa Biaya Platform</h2>
<p>Dengan <strong>0% potongan platform</strong> untuk EO dan dukungan penuh tiket gratis Rp 0 di <a href="https://buyle.id/tix/info">BuyleTIX</a>, panitia pameran kampus, ekshibisi seni, hingga penyelenggara expo industri dapat menghemat biaya operasional sambil mengantongi data traffic pengunjung yang profesional.</p>
HTML
            ],
        ];

        $now = now();
        foreach ($articles as $idx => $item) {
            $article = Article::firstOrNew(['slug' => $item['slug']]);
            $isNew = !$article->exists;

            $article->author_id = $article->author_id ?: $author->id;
            $article->category  = $item['category'];
            $article->tags      = $item['tags'];
            $article->show_toc  = true;
            $article->alt_text  = $article->alt_text ?: $item['title'];

            if ($isNew) {
                // Terbit langsung dengan fallback OG image aman (tix-og.png), image db tetap null agar admin tinggal upload cover custom
                $article->image        = null;
                $article->is_published = true;
                $article->published_at = $now->copy()->subMinutes(5 - $idx);
            }

            $article->save();

            ArticleTranslation::firstOrCreate(
                ['article_id' => $article->id, 'locale' => 'id'],
                [
                    'title'            => $item['title'],
                    'excerpt'          => $item['excerpt'],
                    'content'          => $item['content'],
                    'faqs'             => $item['faqs'],
                    'cta_button'       => [
                        'text' => $item['cta_text'],
                        'url'  => $item['cta_url'],
                        'type' => 'url',
                    ],
                    'meta_title'       => $item['meta_title'],
                    'meta_desc'        => $item['meta_desc'],
                    'meta_keywords'    => $item['meta_keywords'],
                    'featured_snippet' => $item['featured_snippet'],
                    'thumbnail_alt'    => $item['title'],
                    'is_complete'      => true,
                ]
            );

            Cache::forget("article.{$article->slug}");
            Cache::forget("article.{$article->slug}.id");
            Cache::forget("article.related.{$article->id}");
            Cache::forget("article.related.{$article->id}.id");
        }

        Cache::forget('articles.categories');
        Cache::forget('articles.categories.id');
        Cache::forget('articles.popular');
        Cache::forget('articles.popular.id');

        $this->call(TixEoEducationArticleSeeder::class);
    }
}
