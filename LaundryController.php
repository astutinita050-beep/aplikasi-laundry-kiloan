<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaundryController extends Controller
{
    // Halaman Utama Kasir / Admin
    public function index()
    {
        $services = Service::all();
        $orders = Order::with('service')->latest()->get();
        
        // Statistik ringkas
        $pendapatanHariIni = Order::whereDate('created_at', Carbon::today())
            ->where('status_bayar', 'Lunas')
            ->sum('total_harga');
        $cucianProses = Order::whereNotIn('status_cucian', ['Siap Diambil', 'Selesai'])->count();

        return view('laundry.index', compact('services', 'orders', 'pendapatanHariIni', 'cucianProses'));
    }

    // Simpan Transaksi Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'kategori_pelanggan' => 'required',
            'service_id' => 'required|exists:services,id',
            'berat_atau_jumlah' => 'required|numeric|min:0.5',
            'status_bayar' => 'required'
        ]);

        $service = Service::findOrFail($request->service_id);
        $totalHarga = $service->harga * $request->berat_atau_jumlah;
        $kodeInvoice = 'LND-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        Order::create([
            'kode_invoice' => $kodeInvoice,
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp' => $request->no_hp,
            'kategori_pelanggan' => $request->kategori_pelanggan,
            'service_id' => $service->id,
            'berat_atau_jumlah' => $request->berat_atau_jumlah,
            'total_harga' => $totalHarga,
            'estimasi_selesai' => Carbon::now()->addDays($service->estimasi_hari),
            'status_bayar' => $request->status_bayar,
        ]);

        return redirect()->back()->with('success', "Order berhasil dicatat! Kode Invoice: $kodeInvoice");
    }

    // Update Status Cucian & Pembayaran
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'status_cucian' => $request->status_cucian,
            'status_bayar' => $request->status_bayar,
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    // Halaman Cek Status untuk Pelanggan
    public function tracking(Request $request)
    {
        $order = null;
        if ($request->has('invoice')) {
            $order = Order::with('service')->where('kode_invoice', $request->invoice)->first();
        }
        return view('laundry.tracking', compact('order'));
    }
}