@extends('layouts.master')

@section('content')
<div class="content-wrapper">

  <section class="content-header">
    <h3>Edit Pelanggan</h3>
  </section>

  <section class="content">

    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $pelanggan->nama }}" required>
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" value="{{ $pelanggan->alamat }}">
      </div>

      <div class="form-group">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ $pelanggan->no_hp }}" required>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $pelanggan->email }}">
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>

    </form>

  </section>
</div>
@endsection
