@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Data Penjualan</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Penjualan</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Penjualan</h3>
                <div class="card-tools">
                  <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">+ Tambah Penjualan</a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="penjualanTable" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Tanggal Penjualan</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Diskon</th>
                    <th>Subtotal</th>
                    <th>Total</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                  @foreach($penjualans as $penjualan)
                  @foreach($penjualan->detailPenjualans as $detail)
                  <tr>
                    <td>{{ $loop->parent->iteration }}</td>
                    <td>{{ $penjualan->pelanggan->nama }}</td>
                    <td>{{ $penjualan->tanggal_penjualan->format('d/m/Y') }}</td>
                    <td>{{ $detail->produk->nama }}</td>
                    <td>{{ $detail->jumlah }}</td>
                    <td>{{ $detail->diskon}}% </td>
                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    @if($loop->first)
                    <td rowspan="{{ $penjualan->detailPenjualans->count() }}">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                    <td rowspan="{{ $penjualan->detailPenjualans->count() }}">
                      <a href="{{ route('penjualan.show', $penjualan) }}" class="btn btn-info btn-sm">Detail</a>
                      <a href="{{ route('penjualan.edit', $penjualan) }}" class="btn btn-warning btn-sm">Edit</a>
                      <form action="{{ route('penjualan.destroy', $penjualan) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                      </form>
                    </td>
                    @endif
                  </tr>
                  @endforeach
                  @endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
@endsection

@push('scripts')
<script>
  $(function () {
    $("#penjualanTable").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "ordering": false
    });
  });
</script>
@endpush
