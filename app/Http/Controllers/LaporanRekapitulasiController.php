<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LaporanRekapitulasiController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();
        $currentPeriod = $now->format('Y-m');
        $prevPeriod    = $now->copy()->subMonth()->format('Y-m');

        $selectedPeriod = $request->input('period', $currentPeriod);
        if (!preg_match('/^\d{4}-\d{2}$/', (string) $selectedPeriod)) {
            $selectedPeriod = $currentPeriod;
        }

        $periodDates = Transaction::query()
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as ym")
            ->distinct()
            ->orderByDesc('ym')
            ->pluck('ym');

        $periods = collect([$currentPeriod, $prevPeriod, '2026-10', '2026-09'])
            ->merge($periodDates)
            ->unique()
            ->sortDesc()
            ->values()
            ->map(function (string $ym) {
                $dt = Carbon::createFromFormat('Y-m', $ym)->locale('id');
                return [
                    'value' => $ym,
                    'label' => $dt->translatedFormat('F Y'),
                ];
            });

        $startDate = Carbon::createFromFormat('Y-m', $selectedPeriod)->startOfMonth()->toDateString();
        $endDate   = Carbon::createFromFormat('Y-m', $selectedPeriod)->endOfMonth()->toDateString();

        $income = (float) Transaction::where('type', 'income')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->sum('amount');

        $expense = (float) Transaction::where('type', 'expense')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->sum('amount');

        $netCashflow = $income - $expense;

        $lastUpdated = Transaction::max('updated_at');
        $verifiedText = $lastUpdated
            ? Carbon::parse($lastUpdated)->locale('id')->translatedFormat('d F Y, H:i') . ' WIB'
            : '25 Oktober 2026, 17:00 WIB';

        $productionSummary = [
            'stock_rows' => Schema::hasTable('production_stocks') ? DB::table('production_stocks')->count() : 0,
            'oven_rows'  => Schema::hasTable('oven_results') ? DB::table('oven_results')->count() : 0,
        ];

        $selectedLabel = Carbon::createFromFormat('Y-m', $selectedPeriod)
            ->locale('id')
            ->translatedFormat('F Y');

        return view('laporan.index', compact(
            'periods',
            'selectedPeriod',
            'selectedLabel',
            'currentPeriod',
            'prevPeriod',
            'income',
            'expense',
            'netCashflow',
            'verifiedText',
            'productionSummary'
        ));
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'period' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'format' => ['required', 'in:pdf,xlsx'],
        ]);

        $startDate = Carbon::createFromFormat('Y-m', $validated['period'])->startOfMonth()->toDateString();
        $endDate   = Carbon::createFromFormat('Y-m', $validated['period'])->endOfMonth()->toDateString();
        $label     = Carbon::createFromFormat('Y-m', $validated['period'])->locale('id')->translatedFormat('F Y');

        $transactions = Transaction::whereBetween('transaction_date', [$startDate, $endDate])
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        $income  = (float) $transactions->where('type', 'income')->sum('amount');
        $expense = (float) $transactions->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        if ($validated['format'] === 'xlsx') {
            $filename = "rekap-laporan-{$validated['period']}.csv";
            $headers  = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function () use ($transactions, $income, $expense, $balance, $label) {
                $out = fopen('php://output', 'w');
                fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($out, ["Laporan Rekapitulasi - {$label}"]);
                fputcsv($out, ['Tanggal', 'Tipe', 'Kategori', 'Keterangan', 'Nominal (Rp)']);
                foreach ($transactions as $trx) {
                    fputcsv($out, [
                        Carbon::parse($trx->transaction_date)->format('d/m/Y'),
                        $trx->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                        $trx->category,
                        $trx->description,
                        (int) $trx->amount,
                    ]);
                }
                fputcsv($out, []);
                fputcsv($out, ['Total Pemasukan', (int) $income]);
                fputcsv($out, ['Total Pengeluaran', (int) $expense]);
                fputcsv($out, ['Saldo Periode', (int) $balance]);
                fclose($out);
            };

            return response()->stream($callback, 200, $headers);
        }

        $pdf = Pdf::loadView('laporan.audit-print', compact(
            'label',
            'transactions',
            'income',
            'expense',
            'balance'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("buku-audit-{$validated['period']}.pdf");
    }
}
