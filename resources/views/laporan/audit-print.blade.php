<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Audit - {{ $label }}</title>
    <style>
        @page { margin: 24px 28px; }
        body {
            font-family: "DejaVu Sans", sans-serif;
            color: #111827;
            font-size: 12px;
        }
        .header {
            border-bottom: 2px solid #00703c;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h2 {
            margin: 0 0 4px;
            font-size: 18px;
            color: #0f172a;
        }
        .header .sub {
            color: #475569;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 7px 9px;
            font-size: 11px;
        }
        th {
            background: #f5c842;
            color: #111827;
            text-align: left;
        }
        .right { text-align: right; }
        .center { text-align: center; }
        .summary {
            margin-top: 16px;
            padding: 10px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 11.5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Buku Audit Manggarsegersari — {{ $label }}</h2>
        <div class="sub">Pabrik Gula Semut Cilongok | Dokumen Rekapitulasi Owner</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 16%;">Tipe</th>
                <th style="width: 22%;">Kategori</th>
                <th style="width: 30%;">Keterangan</th>
                <th class="right" style="width: 18%;">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $trx)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d/m/Y') }}</td>
                    <td>{{ $trx->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                    <td>{{ $trx->category }}</td>
                    <td>{{ $trx->description }}</td>
                    <td class="right">{{ number_format($trx->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <strong>Total Pemasukan:</strong> Rp {{ number_format($income, 0, ',', '.') }} &nbsp;|&nbsp;
        <strong>Total Pengeluaran:</strong> Rp {{ number_format($expense, 0, ',', '.') }} &nbsp;|&nbsp;
        <strong>Saldo Periode:</strong> Rp {{ number_format($balance, 0, ',', '.') }}
    </div>
</body>
</html>
