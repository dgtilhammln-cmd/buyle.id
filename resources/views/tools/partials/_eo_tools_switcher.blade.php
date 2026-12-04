@include('tools.partials._eo_desktop_sidebar', ['activeTool' => $activeTool ?? ''])
@php
    $eoNavTools = [
        ['route' => 'tools.kalkulator_anggaran', 'label' => 'Kalkulator Anggaran'],
        ['route' => 'tools.kapasitas_venue',   'label' => 'Kapasitas Venue'],
        ['route' => 'tools.layout_venue',      'label' => 'Layout Venue'],
        ['route' => 'tools.rundown',           'label' => 'Rundown'],
        ['route' => 'tools.bagan_organisasi',  'label' => 'Bagan Organisasi'],
        ['route' => 'tools.jadwal_volunteer',  'label' => 'Jadwal Volunteer'],
    ];
@endphp
<nav class="eo-tools-switcher" aria-label="Menu Tools Event Organizer">
    @foreach($eoNavTools as $tool)
        <a href="{{ route($tool['route']) }}"
           class="eo-tool-pill {{ ($activeTool ?? '') === $tool['route'] ? 'active' : '' }}">
            <span>{{ $tool['label'] }}</span>
        </a>
    @endforeach
</nav>
