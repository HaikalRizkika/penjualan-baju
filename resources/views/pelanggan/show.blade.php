@extends('layouts.master')

@section('content')
<div class="content-wrapper">

  <section class="content-header">
    <h3>Detail Pelanggan</h3>
  </section>

  <section class="content">

    <div class="card">
      <div class="card-body">
        <p><strong>Nama:</strong> {{ $pelanggan->nama }}</p>
        <p><strong>Alamat:</strong> {{ $pelanggan->alamat }}</p>
        <p><strong>No HP:</strong> {{ $pelanggan->no_hp }}</p>
        <p><strong>Email:</strong> {{ $pelanggan->email }}</p>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
      </div>
    </div>

  </section>
</div>
@endsection
