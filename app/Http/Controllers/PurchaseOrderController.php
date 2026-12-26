<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $ekspor = PurchaseOrder::where('category', 'Ekspor')
            ->orderBy('created_at', 'desc')
            ->get();

        $lokal = PurchaseOrder::where('category', 'Lokal')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalEksporAktif = $ekspor->where('status', 'Dalam Proses')->count();
        $totalLokalAktif = $lokal->where('status', 'Dalam Proses')->count();

        return view('purchase_orders.index', compact('ekspor', 'lokal', 'totalEksporAktif', 'totalLokalAktif'));
    }

    public function create()
    {
        return view('purchase_orders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'buyer_name' => 'required|string|max:100',
            'contract_number' => 'required|string|max:50|unique:purchase_orders,contract_number',
            'category' => 'required|in:Ekspor,Lokal',
            'variant' => 'required|string|max:100',
            'total_target_ton' => 'required|numeric|min:0',
            'shipped_ton' => 'nullable|numeric|min:0',
            'target_ship_date' => 'nullable|date',
            'shipping_scheme' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'address' => 'nullable|string',
            'status' => 'required|in:Dalam Proses,Selesai',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['shipped_ton'] = $validated['shipped_ton'] ?? 0;

        PurchaseOrder::create($validated);

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Pesanan PO baru berhasil disimpan ke daftar.');
    }

    public function show(PurchaseOrder $purchase_order)
    {
        return view('purchase_orders.show', compact('purchase_order'));
    }

    public function edit(PurchaseOrder $purchase_order)
    {
        return view('purchase_orders.edit', compact('purchase_order'));
    }

    public function update(Request $request, PurchaseOrder $purchase_order)
    {
        $validated = $request->validate([
            'buyer_name' => 'required|string|max:100',
            'contract_number' => 'required|string|max:50|unique:purchase_orders,contract_number,' . $purchase_order->id,
            'category' => 'required|in:Ekspor,Lokal',
            'variant' => 'required|string|max:100',
            'total_target_ton' => 'required|numeric|min:0',
            'shipped_ton' => 'nullable|numeric|min:0',
            'target_ship_date' => 'nullable|date',
            'shipping_scheme' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'address' => 'nullable|string',
            'status' => 'required|in:Dalam Proses,Selesai',
        ]);

        $purchase_order->update($validated);

        return redirect()->route('purchase-orders.show', $purchase_order->id)
            ->with('success', 'Perubahan data PO berhasil diperbarui.');
    }

    public function destroy(PurchaseOrder $purchase_order)
    {
        $purchase_order->delete();

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Pesanan PO telah berhasil dihapus dari daftar.');
    }

    public function apiIndex()
    {
        return response()->json(PurchaseOrder::orderBy('created_at', 'desc')->get());
    }
}