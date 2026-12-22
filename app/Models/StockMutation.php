<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMutation extends Model
{
    protected $fillable = [
        'production_stock_id', 'tanggal', 'tipe',
        'jenis_stok', 'jumlah_ton', 'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah_ton' => 'decimal:2',
    ];

    public function productionStock(): BelongsTo
    {
        return $this->belongsTo(ProductionStock::class);
    }

    public static function catatMutasi($productionStockId, $tanggal, $data)
    {
        self::create([
            'production_stock_id' => $productionStockId,
            'tanggal' => $tanggal,
            'tipe' => 'masuk',
            'jenis_stok' => 'Bahan Baku',
            'jumlah_ton' => $data['bahan_baku_masuk_ton'],
            'keterangan' => 'Bahan baku masuk',
        ]);

        self::create([
            'production_stock_id' => $productionStockId,
            'tanggal' => $tanggal,
            'tipe' => 'keluar',
            'jenis_stok' => 'Bahan Baku',
            'jumlah_ton' => $data['bahan_diproses_ton'],
            'keterangan' => 'Bahan diproses',
        ]);

        self::create([
            'production_stock_id' => $productionStockId,
            'tanggal' => $tanggal,
            'tipe' => 'produksi',
            'jenis_stok' => 'Gula Jadi',
            'jumlah_ton' => $data['hasil_gula_ton'],
            'keterangan' => 'Hasil produksi',
        ]);

        self::create([
            'production_stock_id' => $productionStockId,
            'tanggal' => $tanggal,
            'tipe' => 'susut',
            'jenis_stok' => 'Bahan Baku',
            'jumlah_ton' => $data['susut_ton'],
            'keterangan' => 'Susut produksi',
        ]);
    }
}