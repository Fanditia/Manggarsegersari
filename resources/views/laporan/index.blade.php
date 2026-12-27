@extends('layouts.admin')

@section('title', 'Administrasi & Mitra - Laporan Rekapitulasi Owner')
@section('page-title', 'Administrasi & Mitra')

@push('styles')
<style>
    .report-card {
        background: #ffffff;
        border-radius: 18px;
        max-width: 680px;
        margin: 12px auto 0;
        padding: 44px 40px 38px;
        border: 1px solid #eef0f2;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        text-align: center;
    }
    .report-icon-box {
        width: 64px;
        height: 64px;
        border-radius: 14px;
        background: #f5b932;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 18px;
    }
    .report-divider {
        width: 340px;
        max-width: 100%;
        height: 2px;
        background: #e2e8f0;
        margin: 18px auto 26px;
    }
    .period-pill-btn {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 13px;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 8px;
    }
    .period-pill-btn.active,
    .period-pill-btn:hover {
        background: #fef9e7;
        border-color: #f5b932;
        color: #0f172a;
    }
    .btn-download-gold {
        background: #f5b932;
        border: 1px solid #f5b932;
        color: #0f172a;
        font-weight: 600;
        padding: 13px 34px;
        border-radius: 10px;
        min-width: 340px;
        max-width: 100%;
    }
    .btn-download-gold:hover {
        background: #e5a920;
        border-color: #e5a920;
        color: #0f172a;
    }
    .format-radio .form-check-input:checked {
        background-color: #f5b932;
        border-color: #f5b932;
    }
</style>
@endpush

@section('content')
    @include('partials.administrasi-tabs')

    <div class="report-card">
        <div class="report-icon-box">
            <i class="bi bi-clipboard-check"></i>
        </div>

        <h4 class="fw-bold text-dark mb-1">Laporan Rekapitulasi Penjualan &amp; Produksi</h4>
        <div class="text-secondary small">Unduh laporan resmi bulanan untuk diserahkan kepada owner</div>

        <div class="report-divider"></div>

        <form id="laporanExportForm" method="GET" action="{{ route('laporan.export') }}">
            <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 mb-3">
                <label for="periodSelect" class="fw-medium text-dark mb-0">Pilih Periode:</label>
                <select id="periodSelect" name="period" class="form-select rounded-3" style="width: 240px;" onchange="syncPeriodFilter(this.value)">
                    @foreach ($periods as $p)
                        <option value="{{ $p['value'] }}" @selected($p['value'] === $selectedPeriod)>{{ $p['label'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                <button type="button"
                        class="btn period-pill-btn {{ $selectedPeriod === $currentPeriod ? 'active' : '' }}"
                        onclick="selectPresetPeriod('{{ $currentPeriod }}')">
                    Bulan Ini ({{ \Carbon\Carbon::createFromFormat('Y-m', $currentPeriod)->locale('id')->translatedFormat('F Y') }})
                </button>
                <button type="button"
                        class="btn period-pill-btn {{ $selectedPeriod === $prevPeriod ? 'active' : '' }}"
                        onclick="selectPresetPeriod('{{ $prevPeriod }}')">
                    Bulan Lalu ({{ \Carbon\Carbon::createFromFormat('Y-m', $prevPeriod)->locale('id')->translatedFormat('F Y') }})
                </button>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-4 mb-4 format-radio">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="format" id="formatPdf" value="pdf" checked>
                    <label class="form-check-label fw-medium text-dark" for="formatPdf">
                        Buku Audit PDF (Siap Cetak A4)
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="format" id="formatXlsx" value="xlsx">
                    <label class="form-check-label fw-medium text-dark" for="formatXlsx">
                        Spreadsheet Excel (.XLSX)
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-download-gold mb-3">
                <i class="bi bi-download me-2"></i> Unduh Rekap Laporan (PDF / Excel)
            </button>

            <div class="small text-secondary lh-base">
                Ukuran file 2.4 MB &bull; Termasuk Rekap Nira Masuk, Rendemen<br>
                Oven, Saldo Stok Silo, dan Pengiriman PO Ekspor/Lokal.
            </div>

            <div class="small fw-semibold text-success mt-3">
                <i class="bi bi-check-circle me-1"></i> Data Terakhir Diverifikasi: {{ $verifiedText }} oleh Mas Ade (Mandor)
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function selectPresetPeriod(ym) {
        const select = document.getElementById('periodSelect');
        if (!Array.from(select.options).some(o => o.value === ym)) {
            const opt = new Option(ym, ym, true, true);
            select.add(opt);
        }
        select.value = ym;
        syncPeriodFilter(ym);
    }

    function syncPeriodFilter(ym) {
        const url = new URL("{{ route('laporan.index') }}", window.location.origin);
        url.searchParams.set('period', ym);
        window.location.href = url.toString();
    }
</script>
@endpush
