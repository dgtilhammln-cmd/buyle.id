<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="{{ $canonical }}">

    @if(!empty($config['theme5_favicon']))
        <link rel="icon" href="{{ asset('storage/' . $config['theme5_favicon']) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=4">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=4">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --t5-emerald: #1eb349;
            --t5-emerald-dark: #15803d;
            --t5-emerald-light: #f0fdf4;
            --t5-emerald-border: #bbf7d0;
            --t5-slate-900: #0f172a;
            --t5-slate-700: #334155;
            --t5-slate-600: #475569;
            --t5-slate-500: #64748b;
            --t5-slate-200: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: var(--t5-slate-900);
            -webkit-font-smoothing: antialiased;
        }
        .t5-pb-wrap {
            max-width: 1120px;
            margin: 0 auto;
            padding: 1.5rem 1.25rem 4rem;
            min-height: 64vh;
        }
        .t5-pb-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        .t5-pb-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0 0 0.25rem;
            letter-spacing: -0.01em;
        }
        .t5-pb-sub {
            font-size: 0.82rem;
            color: var(--t5-slate-500);
            margin: 0;
        }
        .t5-pb-top-tabs {
            display: inline-flex;
            gap: 0.45rem;
            background: #ffffff;
            border: 1px solid var(--t5-slate-200);
            padding: 0.35rem;
            border-radius: 12px;
        }
        .t5-pb-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 9px;
            border: none;
            background: transparent;
            color: var(--t5-slate-600);
            font-family: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .t5-pb-tab-btn.active {
            background: linear-gradient(135deg, #1eb349 0%, #15803d 100%);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(30, 179, 73, 0.22);
        }
        .t5-pb-logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.48rem 0.9rem;
            border-radius: 10px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #dc2626;
            font-family: inherit;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
        }

        /* Status Filter Tabs (Persis /akun/pesanan) */
        .order-tabs {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 1rem;
            padding: 0.15rem 0.1rem 0.4rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .order-tabs::-webkit-scrollbar { display: none; }
        .ord-tab {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.42rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #475569;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 999px;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s ease;
            user-select: none;
        }
        .ord-tab.ord-active {
            background: linear-gradient(135deg, #1eb349 0%, #15803d 100%);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(30, 179, 73, 0.24);
        }
        .order-search-box {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.58rem 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        .order-search-box input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-family: inherit;
            font-size: 0.84rem;
            color: #0f172a;
        }

        .order-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            margin-bottom: 0.9rem;
            overflow: hidden;
            display: block;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 3px 14px rgba(15, 23, 42, 0.03);
            transition: all 0.2s ease;
        }
        .order-card:hover {
            border-color: #bbf7d0;
            box-shadow: 0 6px 20px rgba(30, 179, 73, 0.08);
            transform: translateY(-1px);
        }
        .order-card-header {
            padding: 0.7rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            background: #fafafa;
            flex-wrap: wrap;
        }
        .order-card-status {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.22rem 0.65rem;
            border-radius: 999px;
            white-space: nowrap;
        }
        .order-card-status.pending { background: #fef9c3; color: #854d0e; border: 1px solid #fef08a; }
        .order-card-status.confirmed, .order-card-status.processing, .order-card-status.shipped, .order-card-status.delivered {
            background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;
        }
        .order-card-status.cancelled, .order-card-status.refunded {
            background: #fee2e2; color: #dc2626; border: 1px solid #fecaca;
        }
        .order-card-body {
            padding: 0.85rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }
        .order-item-img {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            flex-shrink: 0;
        }
        .order-card-footer {
            padding: 0.65rem 1rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            background: #ffffff;
        }
        .btn-order-view {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 0.38rem 0.85rem;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            font-size: 0.74rem;
            font-weight: 600;
        }
        .order-card:hover .btn-order-view {
            background: #1eb349;
            color: #ffffff;
            border-color: #1eb349;
        }

        /* Profile Card */
        .t5-prof-card {
            background: #ffffff;
            border: 1px solid var(--t5-slate-200);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .t5-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
        .t5-input {
            width: 100%;
            min-height: 44px;
            padding: 0.65rem 0.9rem;
            border: 1.5px solid var(--t5-slate-200);
            border-radius: 11px;
            font-family: inherit;
            font-size: 0.9rem;
            color: var(--t5-slate-900);
            outline: none;
        }
        .t5-input:focus { border-color: var(--t5-emerald); }
        .t5-save-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 46px;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #1eb349 0%, #15803d 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 1.15rem;
        }

        @media (max-width: 640px) {
            .t5-pb-wrap { padding: 1.1rem 0.9rem 3.5rem; }
            .t5-form-grid { grid-template-columns: 1fr; }
            .t5-input { font-size: 16px; }
            .t5-pb-top-tabs { width: 100%; }
            .t5-pb-tab-btn { flex: 1; justify-content: center; }
        }
    </style>
</head>

<body>
    @include('bio.theme5.header', ['products' => $products, 'blocks' => $blocks, 'config' => $config, 'profile' => $profile, 'username' => $username])

    <main class="t5-pb-wrap">
        <div class="t5-pb-head">
            <div>
                <h1 class="t5-pb-title">Portal Pembeli | {{ $bioName }}</h1>
                <p class="t5-pb-sub">Kelola profil dan pantau status pesanan produk fisik serta makanan Anda.</p>
            </div>
            <div style="display:flex; align-items:center; gap:0.65rem; flex-wrap:wrap;">
                <div class="t5-pb-top-tabs">
                    <button type="button" class="t5-pb-tab-btn {{ $activeTab === 'pesanan' ? 'active' : '' }}" onclick="switchT5BuyerTab('pesanan', this)">
                        Pesanan ({{ $orders->count() }})
                    </button>
                    <button type="button" class="t5-pb-tab-btn {{ $activeTab === 'profil' ? 'active' : '' }}" onclick="switchT5BuyerTab('profil', this)">
                        Profil Saya
                    </button>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="t5-pb-logout-btn">Keluar</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:0.85rem 1rem; border-radius:12px; font-size:0.84rem; font-weight:600; margin-bottom:1.1rem;">
                ✓ {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:0.85rem 1rem; border-radius:12px; font-size:0.84rem; margin-bottom:1.1rem;">
                @foreach($errors->all() as $err)<div>• {{ $err }}</div>@endforeach
            </div>
        @endif

        {{-- TAB PESANAN (PRODUK FISIK & MAKANAN) --}}
        <div id="t5BuyerTabPesanan" style="{{ $activeTab === 'pesanan' ? '' : 'display:none;' }}">
            <div class="order-tabs" id="t5OrderStatusTabs">
                <div class="ord-tab ord-active" data-filter="all" onclick="filterT5Orders('all', this)">Semua</div>
                <div class="ord-tab" data-filter="pending" onclick="filterT5Orders('pending', this)">Belum Bayar</div>
                <div class="ord-tab" data-filter="processing" onclick="filterT5Orders('processing', this)">Sedang Dikemas</div>
                <div class="ord-tab" data-filter="shipped" onclick="filterT5Orders('shipped', this)">Dikirim</div>
                <div class="ord-tab" data-filter="delivered" onclick="filterT5Orders('delivered', this)">Selesai</div>
                <div class="ord-tab" data-filter="cancelled" onclick="filterT5Orders('cancelled', this)">Dibatalkan</div>
            </div>

            <div class="order-search-box">
                <svg width="16" height="16" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="t5OrderSearch" placeholder="Cari nomor pesanan, nama produk, atau nomor resi..." oninput="applyT5OrderFilters()">
            </div>

            @if($orders->isEmpty())
                <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; text-align:center; padding:3rem 1.25rem;">
                    <div style="font-size:1.05rem; font-weight:700; margin-bottom:0.4rem;">Belum Ada Pesanan Produk Fisik / Makanan</div>
                    <p style="font-size:0.84rem; color:#64748b; max-width:420px; margin:0 auto 1.25rem;">
                        Anda belum memiliki pesanan produk fisik atau makanan di toko {{ $bioName }}.
                    </p>
                    <a href="{{ $productsUrl }}" style="display:inline-flex; align-items:center; justify-content:center; padding:0.7rem 1.35rem; background:linear-gradient(135deg,#1eb349,#15803d); color:#fff; border-radius:11px; text-decoration:none; font-weight:600; font-size:0.86rem;">
                        Belanja Sekarang
                    </a>
                </div>
            @else
                <div id="t5OrdersList">
                    @foreach($orders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $otherCount = $order->items->count() - 1;
                            $statusVal = is_object($order->status) ? $order->status->value : (string) $order->status;
                            $statusLabel = is_object($order->status) && method_exists($order->status, 'label') ? $order->status->label() : ucfirst($statusVal);
                            $pImg = $firstItem?->product?->image
                                ? (\Illuminate\Support\Str::startsWith($firstItem->product->image, ['http://', 'https://']) ? $firstItem->product->image : asset('storage/' . ltrim($firstItem->product->image, '/')))
                                : asset('images/buyle-placeholder.svg');
                            $detailUrl = !empty($profile->custom_domain)
                                ? 'https://' . rtrim($profile->custom_domain, '/') . '/pembeli/pesanan/' . $order->id
                                : route('bio.buyer.order.show', ['username' => $username, 'order' => $order->id]);
                            $resiNo = $order->shipment?->tracking_number ?? '';
                        @endphp
                        <a href="{{ $detailUrl }}" class="order-card t5-order-item-card"
                           data-status="{{ $statusVal }}"
                           data-search="{{ strtolower($order->order_number . ' ' . ($firstItem?->product_name ?? '') . ' ' . $resiNo) }}">
                            <div class="order-card-header">
                                <div style="display:flex; align-items:center; gap:0.45rem; font-size:0.74rem; color:#64748b;">
                                    <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                                    <span>&middot;</span>
                                    <strong style="color:#0f172a; font-family:monospace;">#{{ $order->order_number }}</strong>
                                    @if($resiNo)
                                        <span style="background:#eff6ff; color:#1d4ed8; padding:1px 6px; border-radius:6px; font-weight:600;">Resi: {{ $resiNo }}</span>
                                    @endif
                                </div>
                                <span class="order-card-status {{ $statusVal }}">{{ $statusLabel }}</span>
                            </div>
                            <div class="order-card-body">
                                <img src="{{ $pImg }}" alt="{{ $firstItem?->product_name ?? 'Produk' }}" class="order-item-img">
                                <div style="flex:1; min-width:0;">
                                    <div style="font-size:0.88rem; font-weight:600; color:#0f172a; margin-bottom:0.2rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                        {{ $firstItem?->product_name ?? 'Pesanan Produk' }}
                                    </div>
                                    <div style="font-size:0.75rem; color:#64748b; display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
                                        <span>{{ $firstItem?->qty ?? 1 }} item</span>
                                        @if($firstItem?->variant_name)
                                            <span style="background:#f0fdf4; color:#15803d; padding:1px 6px; border-radius:4px; font-weight:600;">{{ $firstItem->variant_name }}</span>
                                        @endif
                                        @if($otherCount > 0)
                                            <span style="background:#dcfce7; color:#15803d; padding:1px 6px; border-radius:4px; font-weight:600;">+{{ $otherCount }} produk lain</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="order-card-footer">
                                <div style="font-size:0.78rem; color:#64748b;">
                                    Total Pesanan: <strong style="color:#0f172a; font-size:0.92rem;">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                                </div>
                                <span class="btn-order-view">Detail &amp; Lacak &rsaquo;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- TAB PROFIL SAYA --}}
        <div id="t5BuyerTabProfil" style="{{ $activeTab === 'profil' ? '' : 'display:none;' }}">
            <div class="t5-prof-card">
                <h2 style="font-size:1.05rem; font-weight:700; margin:0 0 0.25rem;">Informasi Profil Pembeli</h2>
                <p style="font-size:0.8rem; color:#64748b; margin:0 0 1.25rem;">Perbarui nama tampilan, foto profil, dan nomor WhatsApp Anda.</p>

                <form action="{{ $profilePostUrl }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1.25rem; flex-wrap:wrap;">
                        @php
                            $uAv = $user->avatar;
                            $uAvSrc = $uAv ? (\Illuminate\Support\Str::startsWith($uAv, ['http://', 'https://']) ? $uAv : asset('storage/' . $uAv)) : null;
                        @endphp
                        @if($uAvSrc)
                            <img id="t5AvatarPrev" src="{{ $uAvSrc }}" alt="{{ $user->name }}" style="width:68px; height:68px; border-radius:50%; object-fit:cover; border:2px solid #bbf7d0;">
                        @else
                            <div id="t5AvatarPrevFb" style="width:68px; height:68px; border-radius:50%; background:linear-gradient(135deg,#1eb349,#15803d); color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.35rem; font-weight:700;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <label for="t5_buyer_avatar" style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.48rem 0.9rem; border-radius:9px; border:1px solid #cbd5e1; background:#ffffff; font-size:0.78rem; font-weight:600; cursor:pointer;">
                                Ganti Foto Profil
                            </label>
                            <input type="file" id="t5_buyer_avatar" name="avatar" accept="image/*" style="display:none;" onchange="previewT5BuyerAvatar(this)">
                            <div style="font-size:0.72rem; color:#94a3b8; margin-top:4px;">JPG, PNG atau WEBP. Maks 2MB.</div>
                        </div>
                    </div>

                    <div class="t5-form-grid">
                        <div>
                            <label style="display:block; font-size:0.78rem; font-weight:600; color:#334155; margin-bottom:0.35rem;">Nama Lengkap</label>
                            <input type="text" name="name" class="t5-input" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.78rem; font-weight:600; color:#334155; margin-bottom:0.35rem;">Email Akun (Google)</label>
                            <input type="email" class="t5-input" value="{{ $user->email }}" disabled style="background:#f1f5f9; color:#64748b;">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.78rem; font-weight:600; color:#334155; margin-bottom:0.35rem;">No. Handphone (WhatsApp)</label>
                            <input type="tel" name="phone" class="t5-input" value="{{ old('phone', $user->phone) }}" placeholder="0812xxxxxxxx">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.78rem; font-weight:600; color:#334155; margin-bottom:0.35rem;">Username</label>
                            <input type="text" class="t5-input" value="{{ $user->username }}" disabled style="background:#f1f5f9; color:#64748b;">
                        </div>
                    </div>

                    <button type="submit" class="t5-save-btn">Simpan Perubahan Profil</button>
                </form>
            </div>
        </div>
    </main>

    @include('bio.theme5.footer', ['products' => $products, 'config' => $config, 'profile' => $profile, 'username' => $username])

    <script>
        let t5CurrentStatusFilter = 'all';

        function switchT5BuyerTab(tab, btn) {
            document.querySelectorAll('.t5-pb-tab-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            document.getElementById('t5BuyerTabPesanan').style.display = (tab === 'pesanan') ? 'block' : 'none';
            document.getElementById('t5BuyerTabProfil').style.display = (tab === 'profil') ? 'block' : 'none';
        }

        function filterT5Orders(status, el) {
            t5CurrentStatusFilter = status;
            document.querySelectorAll('#t5OrderStatusTabs .ord-tab').forEach(t => t.classList.remove('ord-active'));
            if (el) el.classList.add('ord-active');
            applyT5OrderFilters();
        }

        function applyT5OrderFilters() {
            const q = (document.getElementById('t5OrderSearch')?.value || '').toLowerCase().trim();
            document.querySelectorAll('.t5-order-item-card').forEach(card => {
                const st = card.dataset.status || '';
                const text = card.dataset.search || '';
                const matchStatus = (t5CurrentStatusFilter === 'all') || (st === t5CurrentStatusFilter) || (t5CurrentStatusFilter === 'delivered' && st === 'confirmed');
                const matchSearch = !q || text.includes(q);
                card.style.display = (matchStatus && matchSearch) ? 'block' : 'none';
            });
        }

        function previewT5BuyerAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    const img = document.getElementById('t5AvatarPrev');
                    if (img) {
                        img.src = e.target.result;
                    } else {
                        const fb = document.getElementById('t5AvatarPrevFb');
                        if (fb) {
                            const newImg = document.createElement('img');
                            newImg.id = 't5AvatarPrev';
                            newImg.src = e.target.result;
                            newImg.style.cssText = 'width:68px;height:68px;border-radius:50%;object-fit:cover;border:2px solid #bbf7d0;';
                            fb.parentNode.replaceChild(newImg, fb);
                        }
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>
