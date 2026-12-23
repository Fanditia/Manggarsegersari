<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Requests\StoreOutputPekerjaRequest;
use App\Http\Requests\UpdateOutputPekerjaRequest;
use App\Models\OutputPekerja;
use App\Models\Pekerja;

class OutputPekerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tampilan = in_array($request->tampilan, ['harian', 'mingguan', 'bulanan']) ? $request->tampilan : 'harian';

        $umum = [
            'tampilan' => $tampilan,
            'divisiList' => Pekerja::DIVISI,
            'pekerjaList' => Pekerja::orderBy('nama')->get(),
        ];

        $khusus = match ($tampilan) {
            'mingguan' => $this->dataMingguan($request),
            'bulanan'  => $this->dataBulanan($request),
            default    => $this->dataHarian($request),
        };

        return view('output_pekerja.index', $umum + $khusus);
    }

    private function tanggalAman(?string $nilai): Carbon
    {
        try {
            return $nilai ? Carbon::parse($nilai) : now();
        } catch (\Throwable) {
            return now();
        }
    }

    private function dataHarian(Request $request): array
    {
        $tanggal = $this->tanggalAman($request->tanggal)->toDateString();

        $rows = OutputPekerja::with('pekerja')
            ->whereDate('tanggal', $tanggal)
            ->when($request->q, fn ($q, $k) => $q->whereHas('pekerja', fn ($p) => $p->where('nama', 'like', "%{$k}%")))
            ->when($request->divisi, fn ($q, $d) => $q->whereHas('pekerja', fn ($p) => $p->where('divisi', $d)))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return compact('tanggal', 'rows');
    }

    private function dataMingguan(Request $request): array
    {
        $divisi = in_array($request->divisi, Pekerja::DIVISI) ? $request->divisi : 'Dapur';
        $awal   = $this->tanggalAman($request->minggu)->startOfWeek(Carbon::MONDAY);
        $akhir  = $awal->copy()->endOfWeek(Carbon::SUNDAY);

        $pekerja = Pekerja::where('divisi', $divisi)
            ->when($request->q, fn ($q, $k) => $q->where('nama', 'like', "%{$k}%"))
            ->orderBy('nama')->get();

        $output = OutputPekerja::whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->whereIn('pekerja_id', $pekerja->pluck('id'))
            ->get()->groupBy('pekerja_id');

        $baris = $pekerja->map(function ($p) use ($output, $awal) {
            $hari = [];
            for ($i = 0; $i < 7; $i++) {
                $tgl = $awal->copy()->addDays($i)->toDateString();
                $hari[] = (float) $output->get($p->id, collect())
                    ->filter(fn ($o) => $o->tanggal->toDateString() === $tgl)
                    ->sum('hasil_kg');
            }
            return ['nama' => $p->nama, 'hari' => $hari, 'total' => array_sum($hari)];
        });

        $totalHari = collect(range(0, 6))->map(fn ($i) => $baris->sum(fn ($b) => $b['hari'][$i]))->all();

        return compact('divisi', 'awal', 'akhir', 'baris', 'totalHari');
    }

    private function dataBulanan(Request $request): array
    {
        $divisi = in_array($request->divisi, ['Oven', 'Mixing']) ? $request->divisi : 'Oven';
        $bulan  = $this->tanggalAman($request->bulan ? $request->bulan.'-01' : null)->startOfMonth();

        $pekerja = Pekerja::where('divisi', $divisi)->orderBy('nama')->get();

        $output = OutputPekerja::whereBetween('tanggal', [$bulan->toDateString(), $bulan->copy()->endOfMonth()->toDateString()])
            ->whereIn('pekerja_id', $pekerja->pluck('id'))
            ->get()->groupBy(fn ($o) => $o->tanggal->toDateString());

        $baris = [];
        for ($t = $bulan->copy(); $t->month === $bulan->month; $t->addDay()) {
            $harian = $output->get($t->toDateString(), collect());
            $nilai  = $pekerja->mapWithKeys(fn ($p) => [$p->id => (float) $harian->where('pekerja_id', $p->id)->sum('hasil_kg')]);
            $baris[] = ['tanggal' => $t->copy(), 'nilai' => $nilai, 'total' => $nilai->sum()];
        }

        $totalPekerja = $pekerja->mapWithKeys(fn ($p) => [$p->id => collect($baris)->sum(fn ($b) => $b['nilai'][$p->id])]);

        return compact('divisi', 'bulan', 'pekerja', 'baris', 'totalPekerja');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOutputPekerjaRequest $request)
    {
        $pekerja = Pekerja::findOrFail($request->pekerja_id);

        OutputPekerja::create($request->validated() + [
            'tarif_per_kg' => $pekerja->tarif_upah,
            'user_id'      => Auth::id(),
        ]);

        return redirect()->route('output-pekerja.index', ['tampilan' => 'harian', 'tanggal' => $request->tanggal])
            ->with('success', 'Data output berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOutputPekerjaRequest $request, OutputPekerja $output_pekerja)
    {
        $data = $request->validated();

        if ((int) $data['pekerja_id'] !== $output_pekerja->pekerja_id) {
            $data['tarif_per_kg'] = Pekerja::findOrFail($data['pekerja_id'])->tarif_upah;
        }

        $output_pekerja->update($data);

        return redirect()->route('output-pekerja.index', ['tampilan' => 'harian', 'tanggal' => $data['tanggal']])
            ->with('success', 'Data output berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OutputPekerja $output_pekerja)
    {
        $tanggal = $output_pekerja->tanggal->toDateString();
        $output_pekerja->delete();

        return redirect()->route('output-pekerja.index', ['tampilan' => 'harian', 'tanggal' => $tanggal])
            ->with('success', 'Data output dihapus'); 
    }

    public function apiIndex()
    {
        return response()->json(
            OutputPekerja::with('pekerja:id,nama,divisi')->latest('tanggal')->get()->append('total_upah')
        );
    }
}
