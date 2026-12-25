@once
@push('styles')
<style>
    .admin-tabs { display:flex; flex-wrap:wrap; gap:8px; background:#fff; border-radius:12px; padding:10px 12px; margin-bottom:20px; }
    .admin-tabs a, .admin-tabs span { display:inline-flex; align-items:center; gap:8px; min-height:40px; padding:8px 14px; border-radius:8px; font-size:14px; font-weight:600; text-decoration:none; color:#334155; background:#E5E7EB; }
    .admin-tabs a:hover { background:#D1D5DB; color:#1F2937; }
    .admin-tabs a.active, .admin-tabs span.active { background:#F9C12E; color:#1F2937; }
    .admin-tabs span.disabled { background:#F1F5F9; color:#94A3B8; font-weight:500; cursor:default; }
    .admin-tabs small { font-size:11px; }
    @media (max-width: 767.98px) {
        .admin-tabs { flex-wrap:nowrap; overflow-x:auto; -webkit-overflow-scrolling:touch; }
        .admin-tabs a, .admin-tabs span { white-space:nowrap; flex:0 0 auto; }
    }
</style>
@endpush
@endonce

@php
    $labelSegera = true;
    $tabs = [
        ['label' => 'Gaji Pekerja & Kas Operasional', 'icon' => 'bi-cash-coin',        'route' => 'output-pekerja.index',     'match' => ['output-pekerja*', 'pekerja*']], // Fandi (+ Data Pekerja)
        ['label' => 'Laporan Rekapitulasi Owner',     'icon' => 'bi-bar-chart',         'route' => 'laporan.index',            'match' => ['laporan*']],                    // Inggar
        ['label' => 'Catatan Transaksi',              'icon' => 'bi-file-earmark-text', 'route' => 'transaksi-keuangan.index', 'match' => ['transaksi-keuangan*']],         // Inggar
        ['label' => 'Kontak Mitra',                   'icon' => 'bi-person-vcard',      'route' => 'mitra.index',              'match' => ['mitra*']],                      // Fandi
    ];
@endphp
<nav class="admin-tabs" aria-label="Bagian Administrasi &amp; Mitra">
    @foreach($tabs as $t)
        @php $on = request()->is(...$t['match']); @endphp
        @if(Route::has($t['route']))
            <a href="{{ route($t['route']) }}" class="{{ $on ? 'active' : '' }}" @if($on) aria-current="page" @endif>
                <i class="bi {{ $t['icon'] }}"></i> {{ $t['label'] }}
            </a>
        @else
            <span class="disabled {{ $on ? 'active' : '' }}">
                <i class="bi {{ $t['icon'] }}"></i> {{ $t['label'] }} @if($labelSegera)<small>segera</small>@endif
            </span>
        @endif
    @endforeach
</nav>