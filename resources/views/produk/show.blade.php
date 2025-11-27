@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Detail Produk</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Produk</a></li>
              <li class="breadcrumb-item active">Detail</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Detail Produk</h3>
                <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning float-right">Edit</a>
              </div>

              <div class="card-body">
                <table class="table table-bordered">
                  <tr>
                    <th>Nama Produk</th>
                    <td>{{ $produk->nama }}</td>
                  </tr>

                  <tr>
                    <th>Harga</th>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                  </tr>

                  <tr>
                    <th>Jenis</th>
                    <td>{{ $produk->jenis->nama ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <th>Foto Produk</th>
                    <td>
                      @if($produk->foto)
                        <img src="{{ asset('storage/' . $produk->foto) }}" alt="Foto Produk" style="max-width: 200px; max-height: 200px;">
                      @else
                        <span class="text-muted">Tidak ada foto</span>
                      @endif
                    </td>
                  </tr>
                </table>

                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
              </div>

            </div>

          </div>
        </div>
      </div>
    </section>

</div>
@endsection
