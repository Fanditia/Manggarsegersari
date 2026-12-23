@php $v = fn ($f) => old($f, isset($mitra) ? $mitra->$f : ''); @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="nama_perusahaan">Nama mitra <span class="text-danger">*</span></label>
        <input type="text" id="nama_perusahaan" name="nama_perusahaan" class="form-control @error('nama_perusahaan') is-invalid @enderror" value="{{ $v('nama_perusahaan') }}" placeholder="Contoh: Koperasi Berkah Manggar Satria">
        @error('nama_perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="jenis">Jenis mitra <span class="text-danger">*</span></label>
        <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror">
            <option value="">-- Pilih jenis --</option>
            @foreach(['petani_nira' => 'Petani Nira', 'pengepul' => 'Pengepul', 'buyer' => 'Buyer', 'supplier' => 'Supplier'] as $k => $l)
                <option value="{{ $k }}" @selected($v('jenis') === $k)>{{ $l }}</option>
            @endforeach
        </select>
        @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="tipe">Tipe pasar (khusus buyer)</label>
        <select id="tipe" name="tipe" class="form-select @error('tipe') is-invalid @enderror">
            <option value="">-</option>
            @foreach(['Ekspor', 'Lokal'] as $t) <option value="{{ $t }}" @selected($v('tipe') === $t)>{{ $t }}</option> @endforeach
        </select>
        @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="kontak">Nomor kontak</label>
        <input type="text" id="kontak" name="kontak" class="form-control @error('kontak') is-invalid @enderror" value="{{ $v('kontak') }}" placeholder="Contoh: 0812-3456-7890">
        @error('kontak') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="alamat">Lokasi / Hub</label>
        <input type="text" id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ $v('alamat') }}" placeholder="Contoh: Cilongok Hub">
        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="deskripsi">Deskripsi</label>
        <input type="text" id="deskripsi" name="deskripsi" maxlength="255" class="form-control @error('deskripsi') is-invalid @enderror" value="{{ $v('deskripsi') }}" placeholder="Contoh: Penyuplai nira curah dan gula cetak">
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn-accent">Simpan</button>
    <a href="{{ route('mitra.index') }}" class="btn btn-light">Batal</a>
</div>