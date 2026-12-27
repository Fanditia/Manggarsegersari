@extends('layouts.admin')
@section('title', 'Gaji Pekerja & Kas Operasional')
@section('page-title', 'Administrasi & Mitra')

@push('styles')
<style>
    .seg { display:inline-flex; background:#F9C12E; border-radius:999px; padding:3px; }
    .seg a { padding:7px 18px; border-radius:999px; color:#1F2937; text-decoration:none; font-weight:600; font-size:13px; min-height:36px; display:inline-flex; align-items:center; }
    .seg a.active { background:#0F172A; color:#fff; }
    .hint { background:#EFF6FF; color:#1E3A8A; font-size:13px; padding:12px 16px; border-top:1px solid #DBEAFE; }
    .hl { background:#FFF4CC !important; }
</style>
@endpush

@section('content')
@php
    $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, ',', '.'), '0'), ',');
    $rp  = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $label = ['Dapur' => 'Dapur Pemasak', 'Oven' => 'Operator Oven'];
    $opsiDivisi = $tampilan === 'bulanan' ? ['Oven', 'Mixing'] : $divisiList;
    $dipilih = $tampilan === 'harian' ? request('divisi') : $divisi;
@endphp

@include('partials.administrasi-tabs')

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h5 class="mb-1 fw-bold">Rekap Gaji &amp; Output Pekerja</h5>
        <small class="text-secondary">Pencatatan harian tonase/output kerja pabrik pengolahan gula semut dan kalkulasi upah borongan langsung.</small>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn-accent" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Data Harian</button>
        <a href="{{ route('pekerja.index') }}" class="btn btn-outline-secondary fw-semibold d-inline-flex align-items-center">Kelola Pekerja</a>
    </div>
</div>

<div class="panel p-0 overflow-hidden">
    <form method="GET" class="d-flex flex-wrap gap-2 justify-content-between align-items-center p-3">
        <input type="hidden" name="tampilan" value="{{ $tampilan }}">
        <div class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:220px" placeholder="Cari nama pekerja" aria-label="Cari nama pekerja">
            <select name="divisi" class="form-select w-auto" onchange="this.form.submit()" aria-label="Filter divisi">
                @if($tampilan === 'harian') <option value="">Semua Divisi</option> @endif
                @foreach($opsiDivisi as $d)
                    <option value="{{ $d }}" @selected($dipilih === $d)>{{ $label[$d] ?? $d }}</option>
                @endforeach
            </select>
            @if($tampilan === 'harian')
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control w-auto" onchange="this.form.submit()" aria-label="Tanggal">
            @elseif($tampilan === 'mingguan')
                <input type="date" name="minggu" value="{{ $awal->toDateString() }}" class="form-control w-auto" onchange="this.form.submit()" aria-label="Pekan (pilih hari apa saja)">
            @else
                <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" class="form-control w-auto" onchange="this.form.submit()" aria-label="Bulan">
            @endif
        </div>
        <div class="seg" role="group" aria-label="Tampilan rekap">
            @foreach(['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $k => $v)
                <a href="{{ route('output-pekerja.index', ['tampilan' => $k]) }}" class="{{ $tampilan === $k ? 'active' : '' }}" @if($tampilan === $k) aria-current="true" @endif>{{ $v }}</a>
            @endforeach
        </div>
    </form>

    {{-- ================= HARIAN (CRUD) ================= --}}
    @if($tampilan === 'harian')
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>NAMA PEKERJA</th><th>DIVISI / AREA</th><th class="text-end">HASIL HARIAN</th><th>TARIF / TIPE UPAH</th><th class="text-end">TOTAL UPAH (RP)</th><th>AKSI</th></tr>
            </thead>
            <tbody>
                @forelse($rows as $r)
                    @php
                        $item = [
                            'id' => $r->id, 'tanggal' => $r->tanggal->toDateString(),
                            'tanggal_label' => $r->tanggal->translatedFormat('l, d F Y'),
                            'pekerja_id' => $r->pekerja_id, 'pekerja' => $r->pekerja->nama, 'divisi' => $r->pekerja->divisi_label,
                            'hasil_kg' => (float) $r->hasil_kg, 'hasil' => $fmt($r->hasil_kg).' Kg',
                            'tarif' => $rp($r->tarif_per_kg).' / Kg', 'total' => $rp($r->total_upah),
                            'catatan' => $r->catatan_batch, 'pencatat' => ($r->pencatat->name ?? '-').', '.$r->created_at->format('d M Y H:i'),
                        ];
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $r->pekerja->nama }}</td>
                        <td>{{ $r->pekerja->divisi_label }}</td>
                        <td class="text-end">{{ $fmt($r->hasil_kg) }} Kg</td>
                        <td>{{ $rp($r->tarif_per_kg) }} / Kg</td>
                        <td class="text-end fw-bold">{{ $rp($r->total_upah) }}</td>
                        <td><a href="#" class="btn-detail d-inline-flex align-items-center gap-1 px-2 py-1 border rounded" style="border-color:#D1D5DB !important; color:#374151; font-size:12px; text-decoration:none;" data-item="{{ json_encode($item) }}" data-bs-toggle="modal" data-bs-target="#modalDetail"><i class="bi bi-eye"></i> Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada catatan pada tanggal ini. Klik "Tambah Data Harian".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $rows->links() }}</div>
    @endif

    {{-- ================= MINGGUAN (rekap, tanpa Aksi) ================= --}}
    @if($tampilan === 'mingguan')
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>NAMA PEKERJA</th>
                    @foreach(['SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB', 'MIN'] as $i => $h)
                        <th class="text-end">{{ $h }}<br><small class="fw-normal">{{ $awal->copy()->addDays($i)->format('d/m') }}</small></th>
                    @endforeach
                    <th class="text-end hl">TOTAL MINGGU (KG)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($baris as $b)
                    <tr>
                        <td class="fw-semibold">{{ $b['nama'] }}</td>
                        @foreach($b['hari'] as $v) <td class="text-end">{{ $fmt($v) }}</td> @endforeach
                        <td class="text-end fw-bold hl">{{ $fmt($b['total']) }} KG</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-secondary py-4">Tidak ada pekerja di divisi ini.</td></tr>
                @endforelse
                @if($baris->count())
                    <tr class="fw-bold">
                        <td>TOTAL DIVISI</td>
                        @foreach($totalHari as $v) <td class="text-end">{{ $fmt($v) }}</td> @endforeach
                        <td class="text-end hl">{{ $fmt(array_sum($totalHari)) }} KG</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="hint">Rekap otomatis dari catatan Harian, tanpa kolom Aksi. Untuk mengubah data, buka tampilan <a href="{{ route('output-pekerja.index', ['tampilan' => 'harian']) }}">Harian</a>.</div>
    @endif

    {{-- ================= BULANAN (rekap, tanpa Aksi) ================= --}}
    @if($tampilan === 'bulanan')
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    @foreach($pekerja as $p) <th class="text-end">{{ strtoupper($p->nama) }} (KG)</th> @endforeach
                    <th class="text-end">TOTAL HARIAN (KG)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($baris as $b)
                    <tr>
                        <td>{{ $b['tanggal']->translatedFormat('j M Y') }}</td>
                        @foreach($pekerja as $p) <td class="text-end">{{ $fmt($b['nilai'][$p->id]) }} KG</td> @endforeach
                        <td class="text-end fw-bold">{{ $fmt($b['total']) }} KG</td>
                    </tr>
                @endforeach
                <tr class="fw-bold hl">
                    <td class="hl">TOTAL BULAN INI ({{ strtoupper($bulan->translatedFormat('F Y')) }})</td>
                    @foreach($pekerja as $p) <td class="text-end hl">{{ $fmt($totalPekerja[$p->id]) }} KG</td> @endforeach
                    <td class="text-end hl">{{ $fmt($totalPekerja->sum()) }} KG</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="hint">Tampilan Bulanan tersedia untuk divisi dengan sedikit pekerja (Oven dan Mixing). Untuk mengubah data, buka tampilan <a href="{{ route('output-pekerja.index', ['tampilan' => 'harian']) }}">Harian</a>.</div>
    @endif
</div>

{{-- ================= MODAL: TAMBAH ================= --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="judulTambah" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
        <form action="{{ route('output-pekerja.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_modal" value="tambah">
            <div class="modal-header"><h5 class="modal-title" id="judulTambah">Tambah Data Output Pekerja Harian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">@include('output_pekerja._form', ['mode' => 'tambah', 'p' => 't'])</div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-accent">Simpan</button></div>
        </form>
    </div></div>
</div>

{{-- ================= MODAL: DETAIL ================= --}}
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="judulDetail" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="judulDetail">Detail Output Harian</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-6"><small class="text-secondary d-block">Tanggal kerja</small><span id="d_tanggal"></span></div>
                <div class="col-6"><small class="text-secondary d-block">Nama pekerja</small><span id="d_pekerja"></span></div>
                <div class="col-6"><small class="text-secondary d-block">Divisi / area</small><span id="d_divisi"></span></div>
                <div class="col-6"><small class="text-secondary d-block">Output harian</small><span id="d_hasil"></span></div>
                <div class="col-6"><small class="text-secondary d-block">Tarif</small><span id="d_tarif"></span></div>
                <div class="col-6"><small class="text-secondary d-block">Total upah</small><b id="d_total"></b></div>
                <div class="col-12"><small class="text-secondary d-block">Catatan / batch</small><span id="d_catatan"></span></div>
                <div class="col-12"><small class="text-secondary d-block">Dicatat oleh</small><span id="d_pencatat"></span></div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            <button type="button" class="btn btn-sm btn-light border" id="btnEdit" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
            <button type="button" class="btn btn-sm" style="border:1px solid #FECACA; color:#DC2626; background:#FEE2E2;" id="btnHapus" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
        </div>
    </div></div>
</div>

{{-- ================= MODAL: EDIT ================= --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="judulEdit" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
        <form id="formEdit" action="" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="_modal" value="edit">
            <input type="hidden" name="_edit_id" id="e_id" value="{{ old('_edit_id') }}">
            <div class="modal-header"><h5 class="modal-title" id="judulEdit">Edit Output Harian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">@include('output_pekerja._form', ['mode' => 'edit', 'p' => 'e'])</div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-accent">Simpan Perubahan</button></div>
        </form>
    </div></div>
</div>

{{-- ================= MODAL: HAPUS ================= --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <form id="formHapus" action="" method="POST">
            @csrf @method('DELETE')
            <div class="modal-header"><h5 class="modal-title" id="judulHapus">Hapus catatan output ini?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                <div class="bg-light rounded p-3 mb-2" id="h_ringkas"></div>
                <small class="text-secondary">Total upah di rekap Mingguan dan Bulanan akan ikut berubah.</small>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-danger">Ya, hapus</button></div>
        </form>
    </div></div>
</div>
@endsection

@push('scripts')
<script>
    const urlDasar = "{{ url('output-pekerja') }}/";
    let item = null;
    const $ = (id) => document.getElementById(id);
    const modal = (id) => bootstrap.Modal.getOrCreateInstance($(id));

    // Tutup satu modal, lalu buka modal lain setelah animasi selesai
    function ganti(dari, ke) {
        $(dari).addEventListener('hidden.bs.modal', () => modal(ke).show(), { once: true });
        modal(dari).hide();
    }

    function hitung(p) {
        const opsi = $(p + '_pekerja').selectedOptions[0];
        const tarif = opsi ? parseFloat(opsi.dataset.tarif || 0) : 0;
        const kg = parseFloat($(p + '_kg').value || 0);
        $(p + '_divisi').value = opsi ? (opsi.dataset.divisi || '') : '';
        $(p + '_tarif').value = tarif ? 'Rp ' + tarif.toLocaleString('id-ID') + ' / Kg' : '';
        $(p + '_estimasi').textContent = 'Rp ' + Math.round(tarif * kg).toLocaleString('id-ID');
    }
    ['t', 'e'].forEach((p) => {
        $(p + '_pekerja').addEventListener('change', () => hitung(p));
        $(p + '_kg').addEventListener('input', () => hitung(p));
        hitung(p);
    });

    document.querySelectorAll('.btn-detail').forEach((a) => a.addEventListener('click', () => {
        item = JSON.parse(a.dataset.item);
        $('d_tanggal').textContent = item.tanggal_label;
        $('d_pekerja').textContent = item.pekerja;
        $('d_divisi').textContent = item.divisi;
        $('d_hasil').textContent = item.hasil;
        $('d_tarif').textContent = item.tarif;
        $('d_total').textContent = item.total;
        $('d_catatan').textContent = item.catatan || '-';
        $('d_pencatat').textContent = item.pencatat;
    }));

    $('btnEdit').addEventListener('click', () => {
        $('formEdit').action = urlDasar + item.id;
        $('e_id').value = item.id;
        $('e_tanggal').value = item.tanggal;
        $('e_pekerja').value = item.pekerja_id;
        $('e_kg').value = item.hasil_kg;
        $('e_catatan').value = item.catatan || '';
        hitung('e');
        ganti('modalDetail', 'modalEdit');
    });

    $('btnHapus').addEventListener('click', () => {
        $('formHapus').action = urlDasar + item.id;
        $('h_ringkas').innerHTML = '';
        const b = document.createElement('b'); b.textContent = item.pekerja;
        $('h_ringkas').append(b, document.createElement('br'),
            document.createTextNode(item.tanggal_label + ', ' + item.hasil + ', ' + item.total));
        ganti('modalDetail', 'modalHapus');
    });

    // Buka kembali modal yang gagal validasi
    @if($errors->any() && old('_modal'))
        @if(old('_modal') === 'edit')
            $('formEdit').action = urlDasar + "{{ old('_edit_id') }}";
            modal('modalEdit').show();
        @else
            modal('modalTambah').show();
        @endif
    @endif
</script>
@endpush