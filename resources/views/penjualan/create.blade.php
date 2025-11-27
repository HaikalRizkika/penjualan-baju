@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Tambah Penjualan</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
              <li class="breadcrumb-item active">Tambah</li>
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
                <h3 class="card-title">Form Tambah Penjualan</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form action="{{ route('penjualan.store') }}" method="POST">
                  @csrf
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="pelanggan_id">Pelanggan</label>
                        <select name="pelanggan_id" id="pelanggan_id" class="form-control @error('pelanggan_id') is-invalid @enderror" required>
                          <option value="">Pilih Pelanggan</option>
                          @foreach($pelanggans as $pelanggan)
                          <option value="{{ $pelanggan->id }}">{{ $pelanggan->nama }}</option>
                          @endforeach
                        </select>
                        @error('pelanggan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="tanggal_penjualan">Tanggal Penjualan</label>
                        <input type="date" name="tanggal_penjualan" id="tanggal_penjualan" class="form-control @error('tanggal_penjualan') is-invalid @enderror" value="{{ old('tanggal_penjualan', date('Y-m-d')) }}" required>
                        @error('tanggal_penjualan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>
                  </div>
                  <hr>
                  <h4>Detail Produk</h4>
                  <div id="produk-container">
                    <div class="produk-item row">
                      <div class="col-md-5">
                        <div class="form-group">
                          <label>Produk</label>
                          <select name="produk_id[]" class="form-control produk-select" required>
                            <option value="">Pilih Produk</option>
                            @foreach($produks as $produk)
                            <option value="{{ $produk->id }}" data-harga="{{ $produk->harga }}">{{ $produk->nama }} - Rp {{ number_format($produk->harga, 0, ',', '.') }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="col-md-2">
                        <div class="form-group">
                          <label>Jumlah</label>
                          <input type="number" name="jumlah[]" class="form-control jumlah-input" min="1" required>
                        </div>
                      </div>
                      <div class="col-md-2">
                        <div class="form-group">
                          <label>Harga</label>
                          <input type="text" class="form-control harga-display" value="Rp 0" readonly>
                        </div>
                      </div>
                      <div class="col-md-2">
                        <div class="form-group">
                          <label>Diskon (%)</label>
                          <input type="number" name="diskon[]" class="form-control diskon-input" min="0" max="100" value="0">
                        </div>
                      </div>
                      <div class="col-md-2">
                        <div class="form-group">
                          <label>Subtotal</label>
                          <input type="text" class="form-control subtotal-display" value="Rp 0" readonly>
                        </div>
                      </div>
                      <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-sm remove-produk" style="margin-top: 32px;">-</button>
                      </div>
                    </div>
                  </div>
                  <button type="button" id="add-produk" class="btn btn-success btn-sm">+ Tambah Produk</button>
                  <hr>
                  <div class="form-group">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
                  </div>
                </form>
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
$(document).ready(function() {
    // Add produk
    $('#add-produk').click(function() {
        var produkItem = $('.produk-item').first().clone();
        produkItem.find('input').val('');
        produkItem.find('select').val('');
        produkItem.find('.harga-display').val('Rp 0');
        produkItem.find('.subtotal-display').val('Rp 0');
        $('#produk-container').append(produkItem);
    });

    // Remove produk
    $(document).on('click', '.remove-produk', function() {
        if ($('.produk-item').length > 1) {
            $(this).closest('.produk-item').remove();
        }
    });

    // Update harga
    $(document).on('change', '.produk-select', function() {
        var harga = $(this).find(':selected').data('harga');
        $(this).closest('.produk-item').find('.harga-display').val('Rp ' + harga.toLocaleString('id-ID'));
    });
});
</script>
@endpush
