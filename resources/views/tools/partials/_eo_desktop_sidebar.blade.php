{{-- Floating Interactive Hover Sidebar for Desktop (>=901px), hidden on Mobile --}}
@php
    $curTool = $activeTool ?? '';
    $eventTools = [
        ['route' => 'tools.kalkulator_anggaran', 'label' => 'Kalkulator Anggaran', 'icon' => '<path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
        ['route' => 'tools.kapasitas_venue',   'label' => 'Kapasitas Venue',     'icon' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>'],
        ['route' => 'tools.layout_venue',      'label' => 'Layout Venue',        'icon' => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>'],
        ['route' => 'tools.rundown',           'label' => 'Rundown Acara',       'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
        ['route' => 'tools.bagan_organisasi',  'label' => 'Bagan Organisasi',    'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['route' => 'tools.jadwal_volunteer',  'label' => 'Jadwal Volunteer',    'icon' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>'],
    ];
    $digitalTools = [
        ['route' => 'tools.convert_file',      'label' => 'Convert File',        'icon' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>'],
        ['route' => 'tools.social_downloader', 'label' => 'Social Downloader',   'icon' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>'],
    ];
@endphp

<style>
    .eo-side-dock {
        display: none;
    }
    @media (min-width: 901px) {
        .eo-tools-switcher {
            display: none !important;
        }
        @media (max-width: 1320px) {
            .convert-page-wrapper,
            .dl-page-wrapper {
                padding-left: 5.5rem !important;
            }
        }
        .eo-side-dock {
            position: fixed;
            left: 1.15rem;
            top: 52%;
            transform: translateY(-50%);
            z-index: 70;
            display: flex;
            flex-direction: column;
            gap: 1.1rem;
            width: 58px;
            font-family: 'Montserrat', sans-serif;
            transition: width 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: auto;
        }
        .eo-side-dock:hover,
        .eo-side-dock:focus-within {
            width: 238px;
        }
        .eo-dock-pod {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid #e2e8f0;
            border-radius: 30px;
            padding: 0.45rem;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
            gap: 0.28rem;
            overflow: hidden;
            transition: border-radius 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
        }
        .eo-side-dock:hover .eo-dock-pod,
        .eo-side-dock:focus-within .eo-dock-pod {
            border-radius: 22px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14);
        }

        /* Hub Avatar Circle (Matches reference dark circle with 4 lime squares) */
        .eo-dock-hub {
            display: flex;
            align-items: center;
            text-decoration: none;
            padding: 0.15rem;
            border-radius: 999px;
            color: #0f172a;
            margin-bottom: 0.2rem;
            transition: background 0.15s ease;
        }
        .eo-dock-hub:hover {
            background: #f8fafc;
        }
        .eo-dock-hub-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #18181b;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.18);
        }
        .eo-dock-group-tag {
            max-width: 0;
            opacity: 0;
            overflow: hidden;
            white-space: nowrap;
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 0;
            margin: 0;
            transition: max-width 0.25s ease, opacity 0.2s ease, padding 0.25s ease;
        }
        .eo-side-dock:hover .eo-dock-group-tag,
        .eo-side-dock:focus-within .eo-dock-group-tag {
            max-width: 190px;
            opacity: 1;
            padding: 0.2rem 0.65rem 0.1rem;
        }

        /* Link Items */
        .eo-dock-item {
            display: flex;
            align-items: center;
            height: 40px;
            padding: 0 0.55rem;
            border-radius: 999px;
            color: #64748b;
            text-decoration: none;
            transition: background 0.18s ease, color 0.18s ease, border-radius 0.2s ease;
            overflow: hidden;
        }
        .eo-side-dock:hover .eo-dock-item,
        .eo-side-dock:focus-within .eo-dock-item {
            border-radius: 12px;
        }
        .eo-dock-item:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        .eo-dock-item.active {
            background: linear-gradient(135deg, #475569, #1e293b);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
        }
        .eo-dock-ico {
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .eo-dock-txt {
            max-width: 0;
            opacity: 0;
            overflow: hidden;
            white-space: nowrap;
            font-size: 0.78rem;
            font-weight: 700;
            margin-left: 0;
            transition: max-width 0.25s ease, opacity 0.2s ease, margin-left 0.25s ease;
        }
        .eo-side-dock:hover .eo-dock-txt,
        .eo-side-dock:focus-within .eo-dock-txt {
            max-width: 165px;
            opacity: 1;
            margin-left: 0.7rem;
        }
    }
    @media print {
        .eo-side-dock { display: none !important; }
    }
</style>

<aside class="eo-side-dock no-print" aria-label="Navigasi Tools Event dan Digital">
    {{-- Pod 1: Event Organizer Tools --}}
    <div class="eo-dock-pod">
        <a href="{{ route('tools.index') }}" class="eo-dock-hub" title="Semua Buyle Tools">
            <span class="eo-dock-hub-circle">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#b4e33d">
                    <rect x="3" y="3" width="8" height="8" rx="2.5"/>
                    <rect x="13" y="3" width="8" height="8" rx="2.5"/>
                    <rect x="3" y="13" width="8" height="8" rx="2.5"/>
                    <circle cx="17" cy="17" r="4"/>
                </svg>
            </span>
            <span class="eo-dock-txt" style="font-weight:800; color:#0f172a;">Pusat Tools EO</span>
        </a>

        <div class="eo-dock-group-tag">Event Tools</div>

        @foreach($eventTools as $item)
            <a href="{{ route($item['route']) }}"
               class="eo-dock-item {{ $curTool === $item['route'] ? 'active' : '' }}"
               title="{{ $item['label'] }}">
                <span class="eo-dock-ico">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                </span>
                <span class="eo-dock-txt">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- Pod 2: Digital Creator Tools (Separated Cleanly) --}}
    <div class="eo-dock-pod">
        <div class="eo-dock-group-tag">Digital Tools</div>

        @foreach($digitalTools as $item)
            @if(Route::has($item['route']))
            <a href="{{ route($item['route']) }}"
               class="eo-dock-item {{ $curTool === $item['route'] ? 'active' : '' }}"
               title="{{ $item['label'] }}">
                <span class="eo-dock-ico">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                </span>
                <span class="eo-dock-txt">{{ $item['label'] }}</span>
            </a>
            @endif
        @endforeach

        <a href="{{ route('tools.index') }}"
           class="eo-dock-item {{ $curTool === 'tools.index' ? 'active' : '' }}"
           title="Katalog Semua Tools">
            <span class="eo-dock-ico">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </span>
            <span class="eo-dock-txt">Semua Tools</span>
        </a>
    </div>
</aside>
