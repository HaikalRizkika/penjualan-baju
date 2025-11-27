<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('pelanggan', 'detailPenjualans.produk')->paginate(10);
        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $produks = Produk::all();
        return view('penjualan.create', compact('pelanggans', 'produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_penjualan' => 'required|date',
            'produk_id' => 'required|array',
            'produk_id.*' => 'exists:produk_models,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'integer|min:1',
            'diskon' => 'nullable|array',
            'diskon.*' => 'numeric|min:0|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;
            foreach ($request->produk_id as $key => $produkId) {
                $produk = Produk::find($produkId);
                $jumlah = $request->jumlah[$key];
                $diskon = $request->diskon[$key] ?? 0;
                $subtotal = $produk->harga * $jumlah * (1 - $diskon / 100);
                $total += $subtotal;
            }

            $penjualan = Penjualan::create([
                'pelanggan_id' => $request->pelanggan_id,
                'tanggal_penjualan' => $request->tanggal_penjualan,
                'total' => $total,
            ]);

            foreach ($request->produk_id as $key => $produkId) {
                $produk = Produk::find($produkId);
                $jumlah = $request->jumlah[$key];
                $diskon = $request->diskon[$key] ?? 0;
                $subtotal = $produk->harga * $jumlah * (1 - $diskon / 80);

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $produkId,
                    'jumlah' => $jumlah,
                    'harga' => $produk->harga,
                    'diskon' => $diskon,
                    'subtotal' => $subtotal,
                ]);
            }
        });

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan');
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load('pelanggan', 'detailPenjualans.produk');
        return view('penjualan.show', compact('penjualan'));
    }

    public function edit(Penjualan $penjualan)
    {
        $penjualan->load('detailPenjualans');
        $pelanggans = Pelanggan::all();
        $produks = Produk::all();
        return view('penjualan.edit', compact('penjualan', 'pelanggans', 'produks'));
    }

    public function update(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_penjualan' => 'required|date',
            'produk_id' => 'required|array',
            'produk_id.*' => 'exists:produk_models,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'integer|min:1',
            'diskon' => 'nullable|array',
            'diskon.*' => 'numeric|min:0|max:100',
        ]);

        // Ensure diskon array has values for each produk_id
        $diskon = $request->diskon ?? [];
        while (count($diskon) < count($request->produk_id)) {
            $diskon[] = 0;
        }
        $request->merge(['diskon' => $diskon]);

        DB::transaction(function () use ($request, $penjualan) {
            $total = 0;
            foreach ($request->produk_id as $key => $produkId) {
                $produk = Produk::find($produkId);
                $jumlah = $request->jumlah[$key];
                $diskon = $request->diskon[$key] ?? 0;
                $subtotal = $produk->harga * $jumlah * (1 - $diskon / 100);
                $total += $subtotal;
            }

            $penjualan->update([
                'pelanggan_id' => $request->pelanggan_id,
                'tanggal_penjualan' => $request->tanggal_penjualan,
                'total' => $total,
            ]);

            $penjualan->detailPenjualans()->delete();

            foreach ($request->produk_id as $key => $produkId) {
                $produk = Produk::find($produkId);
                $jumlah = $request->jumlah[$key];
                $diskon = $request->diskon[$key] ?? 0;
                $subtotal = $produk->harga * $jumlah * (1 - $diskon / 100);

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $produkId,
                    'jumlah' => $jumlah,
                    'harga' => $produk->harga,
                    'diskon' => $diskon,
                    'subtotal' => $subtotal,
                ]);
            }
        });

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diupdate');
    }

    public function destroy(Penjualan $penjualan)
    {
        $penjualan->detailPenjualans()->delete();
        $penjualan->delete();
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus');
    }
}
