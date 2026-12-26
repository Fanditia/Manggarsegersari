@extends('layouts.admin')
@section('title', 'Edit PO Buyer')
@section('page-title', 'Edit PO Buyer')

@section('content')
<div class="mb-3">
    <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar PO
    </a>
</div>

<div class="panel">
    <h5 class="fw-bold mb-2">Edit PO Buyer</h5>
    <p class="text-muted small mb-4">Ubah data kontrak pesanan B2B ekspor atau lokal</p>

    <form action="{{ route('purchase-orders.update', $purchase_order->id) }}" method="POST">
        @csrf @method('PUT')

        {{-- Kategori Pasar --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Kategori Pasar</label>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-check border rounded p-3">
                        <input class="form-check-input" type="radio" name="category" id="categoryEkspor" value="Ekspor" @checked($purchase_order->category === 'Ekspor')>
                        <label class="form-check-label w-100" for="categoryEkspor">
                            <strong>Ekspor (Mitra B2B)</strong>
                            <small class="text-muted d-block mt-1">Standar organik internasional (EU/USDA-NOP), palet kontainer</small>
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check border rounded p-3">
                        <input class="form-check-input" type="radio" name="category" id="categoryLokal" value="Lokal" @checked($purchase_order->category === 'Lokal')>
                        <label class="form-check-label w-100" for="categoryLokal">
                            <strong>Lokal (Distributor & F&B Industri)</strong>
                            <small class="text-muted d-block mt-1">Standar SNI & Halal Kemenag, kemasan curah zak 25 Kg, logistik FCL, inspeksi Sucofindo</small>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        {{-- Form Fields --}}
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Perusahaan/Buyer <span class="text-danger">*</span></label>
                <input type="text" name="buyer_name" class="form-control @error('buyer_name') is-invalid @enderror" value="{{ old('buyer_name', $purchase_order->buyer_name) }}" required>
                @error('buyer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nomor Kontrak/PO <span class="text-danger">*</span></label>
                <input type="text" name="contract_number" class="form-control @error('contract_number') is-invalid @enderror" value="{{ old('contract_number', $purchase_order->contract_number) }}" required>
                @error('contract_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Varian Gula Semut <span class="text-danger">*</span></label>
                <select name="variant" class="form-select @error('variant') is-invalid @enderror" required>
                    <option value="Gula Nira Asli" @selected(old('variant', $purchase_order->variant) === 'Gula Nira Asli')>Gula Nira Asli</option>
                    <option value="Gula Nira Kelapa Aren" @selected(old('variant', $purchase_order->variant) === 'Gula Nira Kelapa Aren')>Gula Nira Kelapa Aren</option>
                </select>
                @error('variant') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Total Target Pesanan <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" step="0.1" name="total_target_ton" class="form-control @error('total_target_ton') is-invalid @enderror" value="{{ old('total_target_ton', $purchase_order->total_target_ton) }}" required>
                    <span class="input-group-text">Ton</span>
                </div>
                @error('total_target_ton') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Sudah Terkirim (Ton)</label>
                <input type="number" step="0.1" name="shipped_ton" class="form-control @error('shipped_ton') is-invalid @enderror" value="{{ old('shipped_ton', $purchase_order->shipped_ton) }}">
                @error('shipped_ton') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Target Kirim</label>
                <input type="date" name="target_ship_date" class="form-control @error('target_ship_date') is-invalid @enderror" value="{{ old('target_ship_date', $purchase_order->target_ship_date?->format('Y-m-d')) }}">
                @error('target_ship_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Skema Pengiriman</label>
                <select name="shipping_scheme" class="form-select @error('shipping_scheme') is-invalid @enderror">
                    <option value="">-- Pilih Skema --</option>
                    <option value="Dikirim Ekspedisi" @selected(old('shipping_scheme', $purchase_order->shipping_scheme) === 'Dikirim Ekspedisi')>Dikirim Ekspedisi</option>
                    <option value="Pickup Buyer" @selected(old('shipping_scheme', $purchase_order->shipping_scheme) === 'Pickup Buyer')>Pickup Buyer</option>
                </select>
                @error('shipping_scheme') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Catatan/Instruksi Pengiriman</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $purchase_order->notes) }}</textarea>
                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Alamat Pengiriman</label>
                <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $purchase_order->address) }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="Dalam Proses" @selected(old('status', $purchase_order->status) === 'Dalam Proses')>Dalam Proses</option>
                    <option value="Selesai" @selected(old('status', $purchase_order->status) === 'Selesai')>Selesai</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn-accent">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection