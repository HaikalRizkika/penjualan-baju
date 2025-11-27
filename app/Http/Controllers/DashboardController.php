<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Jenis;
class DashBoardController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::all();
        $penjualan = Penjualan::all();
        $produk = Produk::all();
        $jenis = Jenis::all();

        return view('dashboard', compact('pelanggan', 'penjualan', 'produk', 'jenis'));
    }
}
