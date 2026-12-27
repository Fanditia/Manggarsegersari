<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('category', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('transaction_date', $request->date('date'));
        }

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth   = now()->endOfMonth()->toDateString();

        $incomeThisMonth = (float) Transaction::where('type', 'income')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $expenseThisMonth = (float) Transaction::where('type', 'expense')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $totalIncome    = (float) Transaction::where('type', 'income')->sum('amount');
        $totalExpense   = (float) Transaction::where('type', 'expense')->sum('amount');
        $runningBalance = $totalIncome - $totalExpense;

        $categories = collect();
        if (Schema::hasTable('kategori_transaksi')) {
            $categories = DB::table('kategori_transaksi')
                ->orderBy('nama')
                ->pluck('nama');
        }

        if ($categories->isEmpty()) {
            $categories = collect([
                'Pembelian Bahan',
                'Ekspor/Penjualan',
                'Gaji & Operasional',
                'Pengiriman & Logistik',
                'Lainnya',
            ]);
        }

        return view('transaksi.index', compact(
            'transactions',
            'incomeThisMonth',
            'expenseThisMonth',
            'runningBalance',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'             => ['required', 'in:income,expense'],
            'transaction_date' => ['required', 'date'],
            'category'         => ['required', 'string', 'max:100'],
            'description'      => ['required', 'string', 'max:255'],
            'amount'           => ['required', 'numeric', 'min:1'],
        ], [
            'type.required'             => 'Tipe transaksi wajib dipilih.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'category.required'         => 'Kategori wajib dipilih.',
            'description.required'      => 'Keterangan wajib diisi.',
            'amount.required'           => 'Nominal wajib diisi.',
            'amount.min'                => 'Nominal minimal Rp 1.',
        ]);

        Transaction::create([
            ...$validated,
            'created_by' => $request->user()?->id,
        ]);

        return redirect()
            ->route('transaksi-keuangan.index')
            ->with('success', 'Transaksi baru berhasil disimpan ke daftar.');
    }

    public function update(Request $request, Transaction $transaksi_keuangan)
    {
        $validated = $request->validate([
            'type'             => ['required', 'in:income,expense'],
            'transaction_date' => ['required', 'date'],
            'category'         => ['required', 'string', 'max:100'],
            'description'      => ['required', 'string', 'max:255'],
            'amount'           => ['required', 'numeric', 'min:1'],
        ]);

        $transaksi_keuangan->update($validated);

        return redirect()
            ->route('transaksi-keuangan.index')
            ->with('success', 'Perubahan data Transaksi berhasil diperbarui');
    }

    public function destroy(Transaction $transaksi_keuangan)
    {
        $transaksi_keuangan->delete();

        return redirect()
            ->route('transaksi-keuangan.index')
            ->with('success', 'Transaksi telah berhasil dihapus dari daftar.');
    }

    public function apiIndex()
    {
        return response()->json(\App\Models\Transaction::orderByDesc('transaction_date')->get());
    }

}