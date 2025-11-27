@extends('layouts.master')

@section('content')
<div class="content-wrapper">

  <section class="content-header">
    <h3>Tambah Pelanggan</h3>
  </section>

  <section class="content">

    <form action="{{ route('pelanggan.store') }}" method="POST">
      @csrf

      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control">
      </div>

      <div class="form-group">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Email </label>
        <input type="email" name="email" class="form-control">
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>

    </form>

  </section>
</div>
@endsection
