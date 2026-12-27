@extends('layouts.admin')

@section('title', 'Administrasi & Mitra - Catatan Transaksi')
@section('page-title', 'Administrasi & Mitra')

@push('styles')
<style>
    .summary-card {
        background: #fff;
        border-radius: 14px;
        padding: 22px 24px;
        border: 1px solid #eef0f2;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }
    .dot-income { width: 9px; height: 9px; border-radius: 50%; background: #22c55e; display: inline-block; }
    .dot-expense { width: 9px; height: 9px; border-radius: 50%; background: #f97316; display: inline-block; }
    .btn-mass-gold {
        background-color: #f5b932;
        border-color: #f5b932;
        color: #1f2937;
        font-weight: 600;
    }
    .btn-mass-gold:hover {
        background-color: #e5a920;
        border-color: #e5a920;
        color: #1f2937;
    }
    .table-header-gold th {
        background-color: #f5c842 !important;
        color: #1f2937;
        font-weight: 700;
        border: none;
        padding: 14px 16px;
    }
    .type-toggle .btn-check:checked + .btn {
        background-color: #f5b932;
        border-color: #f5b932;
        color: #1f2937;
        font-weight: 600;
    }
    .toast-floating {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 1090;
        min-width: 320px;
    }
</style>
@endpush

@section('content')
    @include('partials.administrasi-tabs')

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Periksa kembali input transaksi:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 3 Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="summary-card">
                <div class="small fw-semibold text-secondary mb-2">
                    <span class="dot-income me-1"></span> Pemasukan Bulan Ini
                </div>
                <div class="fs-2 fw-bold text-dark">
                    Rp {{ number_format($incomeThisMonth, 0, ',', '.') }}
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card">
                <div class="small fw-semibold text-secondary mb-2">
                    <span class="dot-expense me-1"></span> Pengeluaran Bulan Ini
                </div>
                <div class="fs-2 fw-bold text-dark">
                    Rp {{ number_format($expenseThisMonth, 0, ',', '.') }}
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card">
                <div class="small fw-semibold text-secondary mb-2">
                    Saldo Berjalan (Kas Perusahaan)
                </div>
                <div class="fs-2 fw-bold" style="color: #f5b932;">
                    Rp {{ number_format($runningBalance, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & CTA --}}
    <form method="GET" action="{{ route('transaksi-keuangan.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-md-4">
            <div class="input-group bg-white rounded-3 border">
                <span class="input-group-text bg-transparent border-0 text-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control border-0 bg-transparent"
                       placeholder="Cari Kategori, keterangan...">
            </div>
        </div>
        <div class="col-md-3">
            <input type="date" name="date" value="{{ request('date') }}"
                   class="form-control bg-white rounded-3 border"
                   onchange="this.form.submit()">
        </div>
        <div class="col-md-auto">
            @if (request()->hasAny(['search', 'date']))
                <a href="{{ route('transaksi-keuangan.index') }}" class="btn btn-outline-secondary rounded-3">Reset</a>
            @endif
        </div>
        <div class="col-md text-md-end">
            <button type="button" class="btn btn-mass-gold px-4 py-2 rounded-3"
                    data-bs-toggle="modal" data-bs-target="#createTransactionModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi Baru
            </button>
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-3 shadow-sm border">
    <div class="table-responsive">
        <table class="table align-middle mb-0 text-center" style="table-layout: fixed; width: 100%;">
            <thead class="table-header-gold">
                <tr>
                    <th style="width: 14%;">Tanggal</th>
                    <th style="width: 18%;">Kategori</th>
                    <th style="width: 22%;">Keterangan</th>
                    <th style="width: 15%;">Pemasukan</th>
                    <th style="width: 16%;">Pengeluaran</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $trx)
                    <tr>
                        <td>{{ $trx->transaction_date->format('d/m/Y') }}</td>
                        <td class="fw-medium">{{ $trx->category }}</td>
                        <td>{{ $trx->description }}</td>
                        <td>
                            @if ($trx->type === 'income')
                                Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if ($trx->type === 'expense')
                                Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <div class="d-inline-flex gap-2 justify-content-center">
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary rounded-2 btn-edit-trx"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editTransactionModal"
                                        data-update-url="{{ route('transaksi-keuangan.update', $trx) }}"
                                        data-destroy-url="{{ route('transaksi-keuangan.destroy', $trx) }}"
                                        data-type="{{ $trx->type }}"
                                        data-date="{{ $trx->transaction_date->format('Y-m-d') }}"
                                        data-amount="{{ (int) $trx->amount }}"
                                        data-category="{{ $trx->category }}"
                                        data-description="{{ $trx->description }}"
                                        data-updated-at="{{ $trx->updated_at?->format('d/m/Y H:i') }} wib">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-2 btn-delete-trx"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteTransactionModal"
                                        data-destroy-url="{{ route('transaksi-keuangan.destroy', $trx) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-5 text-secondary">
                            Belum ada catatan transaksi. Klik <strong>+ Tambah Transaksi Baru</strong>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    <div class="mt-3">
        {{ $transactions->links() }}
    </div>

    {{-- Modal: Tambah Transaksi Baru --}}
    <div class="modal fade" id="createTransactionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('transaksi-keuangan.store') }}" class="modal-content border-0 rounded-4 p-2">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title fw-bold">Tambah Transaksi Baru</h5>
                        <div class="small text-secondary">Input pencatatan transaksi baru.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tipe Transaksi</label>
                        <div class="d-flex gap-2 type-toggle">
                            <input type="radio" class="btn-check" name="type" id="createTypeIncome" value="income" {{ old('type') === 'income' ? 'checked' : '' }}>
                            <label class="btn btn-light border flex-fill py-2 rounded-3" for="createTypeIncome">Pemasukan</label>

                            <input type="radio" class="btn-check" name="type" id="createTypeExpense" value="expense" {{ old('type', 'expense') === 'expense' ? 'checked' : '' }}>
                            <label class="btn btn-light border flex-fill py-2 rounded-3" for="createTypeExpense">Pengeluaran</label>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal</label>
                            <input type="date" name="transaction_date" class="form-control rounded-3"
                                   value="{{ old('transaction_date', now()->toDateString()) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nominal (Rp)</label>
                            <input type="number" name="amount" min="1" step="1" class="form-control rounded-3"
                                   value="{{ old('amount') }}" placeholder="2000000" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="category" class="form-select rounded-3" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category', 'Pembelian Bahan') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-1">
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <input type="text" name="description" class="form-control rounded-3"
                               value="{{ old('description') }}" placeholder="Pembayaran Nira" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-between">
                    <button type="button" class="btn btn-light border px-4 rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-mass-gold px-4 rounded-3">
                        <i class="bi bi-check-lg me-1"></i> Simpan Transaksi Baru
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Edit Transaksi --}}
    <div class="modal fade" id="editTransactionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="editTransactionForm" method="POST" action="" class="modal-content border-0 rounded-4 p-2">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pb-0 align-items-start">
                    <div>
                        <h5 class="modal-title fw-bold">Edit Transaksi</h5>
                        <div class="small text-secondary">Ubah data transaksi. Perubahan tercatat di riwayat.</div>
                    </div>
                    <div class="text-end me-2">
                        <div class="small fw-semibold" style="color:#f5b932;">
                            Terakhir Diperbarui: <span id="editUpdatedAt">-</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tipe Transaksi</label>
                        <div class="d-flex gap-2 type-toggle">
                            <input type="radio" class="btn-check" name="type" id="editTypeIncome" value="income">
                            <label class="btn btn-light border flex-fill py-2 rounded-3" for="editTypeIncome">Pemasukan</label>

                            <input type="radio" class="btn-check" name="type" id="editTypeExpense" value="expense">
                            <label class="btn btn-light border flex-fill py-2 rounded-3" for="editTypeExpense">Pengeluaran</label>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal</label>
                            <input type="date" id="editDate" name="transaction_date" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nominal (Rp)</label>
                            <input type="number" id="editAmount" name="amount" min="1" step="1" class="form-control rounded-3" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select id="editCategory" name="category" class="form-select rounded-3" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-1">
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <input type="text" id="editDescription" name="description" class="form-control rounded-3" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-between">
                    <button type="button" id="openDeleteFromEditBtn" class="btn btn-outline-danger rounded-3">
                        <i class="bi bi-trash me-1"></i> Hapus Transaksi
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light border px-3 rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-mass-gold px-4 rounded-3">
                            <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Konfirmasi Hapus --}}
    <div class="modal fade" id="deleteTransactionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="deleteTransactionForm" method="POST" action="" class="modal-content border-0 rounded-4 p-4 text-center">
                @csrf
                @method('DELETE')
                <div class="mx-auto mb-3 rounded-3 bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center" style="width:52px;height:52px;">
                    <i class="bi bi-exclamation-triangle fs-4"></i>
                </div>
                <h5 class="fw-bold mb-2">Konfirmasi Hapus Transaksi</h5>
                <p class="small text-secondary mb-4">
                    Data transaksi serta pengaruhnya pada saldo kas dan rekap laporan akan dihapus secara permanen.<br>
                    <strong>Apakah Anda yakin ingin menghapus transaksi ini?</strong>
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light border px-4 rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4 rounded-3">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editForm = document.getElementById('editTransactionForm');
    const deleteForm = document.getElementById('deleteTransactionForm');
    const openDeleteFromEditBtn = document.getElementById('openDeleteFromEditBtn');
    let currentDeleteUrl = '';

    document.querySelectorAll('.btn-edit-trx').forEach((btn) => {
        btn.addEventListener('click', () => {
            editForm.action = btn.dataset.updateUrl;
            currentDeleteUrl = btn.dataset.destroyUrl;

            const isIncome = btn.dataset.type === 'income';
            document.getElementById('editTypeIncome').checked = isIncome;
            document.getElementById('editTypeExpense').checked = !isIncome;

            document.getElementById('editDate').value = btn.dataset.date;
            document.getElementById('editAmount').value = btn.dataset.amount;
            document.getElementById('editCategory').value = btn.dataset.category;
            document.getElementById('editDescription').value = btn.dataset.description;
            document.getElementById('editUpdatedAt').textContent = btn.dataset.updatedAt || '-';
        });
    });

    openDeleteFromEditBtn?.addEventListener('click', () => {
        if (!currentDeleteUrl) return;
        deleteForm.action = currentDeleteUrl;
        bootstrap.Modal.getInstance(document.getElementById('editTransactionModal'))?.hide();
        new bootstrap.Modal(document.getElementById('deleteTransactionModal')).show();
    });

    document.querySelectorAll('.btn-delete-trx').forEach((btn) => {
        btn.addEventListener('click', () => {
            deleteForm.action = btn.dataset.destroyUrl;
        });
    });
});
</script>
@endpush
