@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Jenis Produk</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active">Jenis Produk</li>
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
                <h3 class="card-title"></h3>
                <div class="card-tools">
                  <a href="{{ route('jenis.create') }}" class="btn btn-success btn-sm">
                   <i class="fas fa-plus"></i> Tambah Jenis
                  </a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="jenisTable" class="table table-bordered table-striped">
                 <thead>
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Foto</th>
    <th>Dibuat Pada</th>
    <th>Diupdate Pada</th>
    <th>Aksi</th>
  </tr>
</thead>
                 <tbody>
@forelse($jenis as $item)
<tr>
  <td>{{ $item->id }}</td>
  <td>{{ $item->nama }}</td>

  <!-- FOTO -->
  <td>
    @if($item->foto)
     <img src="{{ asset('storage/' . $item->foto) }}" width="80">
    @else
      Tidak ada foto
    @endif
  </td>

  <td>{{ $item->created_at->format('d-m-Y H:i:s') }}</td>
  <td>{{ $item->updated_at->format('d-m-Y H:i:s') }}</td>

  <td>
    <a href="{{ route('jenis.show', $item->id) }}" class="btn btn-info btn-sm">
      <i class="fas fa-eye"></i> Lihat
    </a>
    <a href="{{ route('jenis.edit', $item->id) }}" class="btn btn-warning btn-sm">
      <i class="fas fa-edit"></i> Edit
    </a>
     <form action="{{ route('jenis.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
    </form>
  </td>
</tr>
@empty
<tr>
  <td colspan="6" class="text-center">Tidak ada data jenis produk.</td>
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

@push('scripts')
<script>
  $(function () {
    $("#jenisTable").DataTable({
      "responsive": true,
      "lengthChange": false,
      "autoWidth": false
    });
  });
</script>
@endpush
