@extends('layouts.master')

@section('content')

<div class="content-wrapper">
  <section class="content-header">
    <h1>Data Pelanggan</h1>
  </section>

  <section class="content">

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-3">+ Tambah Pelanggan</a>

    <div class="card">
      <div class="card-body">

        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No HP</th>
              <th>Email</th>
              <th width="150px">Aksi</th>
            </tr>
          </thead>

          <tbody>
            @foreach($pelanggan as $key => $item)
              <tr>
                <td>{{ $pelanggan->firstItem() + $key }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>{{ $item->email }}</td>

                <td>
                  <a href="{{ route('pelanggan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                  <form action="{{ route('pelanggan.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        {{ $pelanggan->links() }}

      </div>
    </div>

  </section>
</div>

@endsection
