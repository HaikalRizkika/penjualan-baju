@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Detail Jenis Produk</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="{{ route('jenis.index') }}">Jenis Produk</a></li>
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
                <h3 class="card-title">Detail Jenis Produk</h3>
                <div class="card-tools">
                  <a href="{{ route('jenis.edit', $jenis->id) }}" class="btn btn-warning btn-sm">Edit</a>
                  <a href="{{ route('jenis.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <tbody>
                    <tr>
                      <th style="width: 150px">ID</th>
                      <td>{{ $jenis->id }}</td>
                    </tr>
                    <tr>
                      <th>Nama</th>
                      <td>{{ $jenis->nama }}</td>
                    </tr>
                    <tr>
                      <th>Dibuat Pada</th>
                      <td>{{ $jenis->created_at->format('d-m-Y H:i:s') }}</td>
                    </tr>
                    <tr>
                      <th>Diupdate Pada</th>
                      <td>{{ $jenis->updated_at->format('d-m-Y H:i:s') }}</td>
                    </tr>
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
