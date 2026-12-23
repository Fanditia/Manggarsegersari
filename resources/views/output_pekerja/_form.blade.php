@php
    $err  = old('_modal') === $mode;                       // true bila form ini yang baru gagal validasi
    $inv  = fn ($f) => ($err && $errors->has($f)) ? 'is-invalid' : '';
    $msg  = fn ($f) => $err ? $errors->first($f) : '';
    $val  = fn ($f, $default = '') => $err ? old($f) : $default;
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="{{ $p }}_tanggal">Tanggal kerja <span class="text-danger">*</span></label>
        <input type="date" id="{{ $p }}_tanggal" name="tanggal" class="form-control {{ $inv('tanggal') }}"
               value="{{ $val('tanggal', $mode === 'tambah' ? now()->toDateString() : '') }}" max="{{ now()->toDateString() }}">
        @if($msg('tanggal')) <div class="invalid-feedback">{{ $msg('tanggal') }}</div> @endif
    </div>
    <div class="col-md-6">
        <label class="form-label" for="{{ $p }}_pekerja">Nama pekerja <span class="text-danger">*</span></label>
        <select id="{{ $p }}_pekerja" name="pekerja_id" class="form-select {{ $inv('pekerja_id') }}">
            <option value="">-- Pilih pekerja --</option>
            @foreach($pekerjaList as $k)
                <option value="{{ $k->id }}" data-tarif="{{ (int) $k->tarif_upah }}" data-divisi="{{ $k->divisi_label }}"
                        @selected((string) $val('pekerja_id') === (string) $k->id)>{{ $k->nama }}{{ $k->aktif ? '' : ' (nonaktif)' }}</option>
            @endforeach
        </select>
        @if($msg('pekerja_id')) <div class="invalid-feedback">{{ $msg('pekerja_id') }}</div> @endif
    </div>
    <div class="col-md-6">
        <label class="form-label" for="{{ $p }}_divisi">Divisi / area kerja (otomatis)</label>
        <input type="text" id="{{ $p }}_divisi" class="form-control bg-light" readonly tabindex="-1">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="{{ $p }}_kg">Output harian (Kg) <span class="text-danger">*</span></label>
        <input type="number" step="0.1" min="0" id="{{ $p }}_kg" name="hasil_kg" class="form-control {{ $inv('hasil_kg') }}" value="{{ $val('hasil_kg') }}">
        @if($msg('hasil_kg')) <div class="invalid-feedback">{{ $msg('hasil_kg') }}</div> @endif
    </div>
    <div class="col-md-6">
        <label class="form-label" for="{{ $p }}_tarif">Tarif / tipe upah (otomatis)</label>
        <input type="text" id="{{ $p }}_tarif" class="form-control bg-light" readonly tabindex="-1">
    </div>
    <div class="col-md-6">
        <div class="rounded p-2 px-3" style="background:#FFF4CC">
            <small class="text-secondary d-block">Estimasi total upah (otomatis)</small>
            <span class="fs-4 fw-bold" id="{{ $p }}_estimasi">Rp 0</span>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $p }}_catatan">Catatan / batch nira olahan</label>
        <input type="text" id="{{ $p }}_catatan" name="catatan_batch" maxlength="255" class="form-control {{ $inv('catatan_batch') }}" value="{{ $val('catatan_batch') }}">
        @if($msg('catatan_batch')) <div class="invalid-feedback">{{ $msg('catatan_batch') }}</div> @endif
    </div>
</div>