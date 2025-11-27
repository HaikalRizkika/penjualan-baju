@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Detail Penjualan</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
              <li class="breadcrumb-item active">Detail</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Detail Penjualan</h3>
                <div class="card-tools">
                  <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                  </a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <table class="table table-borderless">
                      <tr>
                        <th>ID Penjualan</th>
                        <td>: {{ $penjualan->id }}</td>
                      </tr>
                      <tr>
                        <th>Pelanggan</th>
                        <td>: {{ $penjualan->pelanggan->nama }}</td>
                      </tr>
                      <tr>
                        <th>Tanggal Penjualan</th>
                        <td>: {{ $penjualan->tanggal_penjualan->format('d-m-Y') }}</td>
                      </tr>
                      <tr>
                        <th>Total</th>
                        <td>: Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                      </tr>
                    </table>
                  </div>
                </div>
                <hr>
                <h4>Detail Produk</h4>
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Produk</th>
                      <th>Harga</th>
                      <th>Jumlah</th>
                      <th>Diskon (%)</th>
                      <th>Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($penjualan->detailPenjualans as $detail)
                    <tr>
                      <td>{{ $detail->produk->nama }}</td>
                      <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                      <td>{{ $detail->jumlah }}</td>
                      <td>{{ number_format($detail->diskon, 0,',', '.') }}%</td>
                      <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="5" class="text-center">Tidak ada detail produk.</td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
@endsection
