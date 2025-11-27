@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit Penjualan</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
              <li class="breadcrumb-item active">Edit</li>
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
                <h3 class="card-title"> Edit Penjualan</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                  <div class="form-group">
                    <label for="pelanggan_id">Pelanggan</label>
                    <select class="form-control @error('pelanggan_id') is-invalid @enderror" id="pelanggan_id" name="pelanggan_id" required>
                      <option value="">Pilih Pelanggan</option>
                      @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" {{ old('pelanggan_id', $penjualan->pelanggan_id) == $pelanggan->id ? 'selected' : '' }}>{{ $pelanggan->nama }}</option>
                      @endforeach
                    </select>
                    @error('pelanggan_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                  </div>
                  <div class="form-group">
                    <label for="tanggal_penjualan">Tanggal Penjualan</label>
                    <input type="date" class="form-control @error('tanggal_penjualan') is-invalid @enderror" id="tanggal_penjualan" name="tanggal_penjualan" value="{{ old('tanggal_penjualan', $penjualan->tanggal_penjualan->format('Y-m-d')) }}" required>
                    @error('tanggal_penjualan')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                  </div>

                  <div id="produk-container">
                    @foreach($penjualan->detailPenjualans as $detail)
                    <div class="produk-item border p-3 mb-3">
                      <div class="row">
                        <div class="col-md-3">
                          <label>Produk</label>
                          <select class="form-control produk-select" name="produk_id[]" required>
                            <option value="">Pilih Produk</option>
                            @foreach($produks as $produk)
                              <option value="{{ $produk->id }}" data-harga="{{ $produk->harga }}" {{ $detail->produk_id == $produk->id ? 'selected' : '' }}>{{ $produk->nama }} - Rp {{ number_format($produk->harga, 0, ',', '.') }}</option>
                            @endforeach
                          </select>
                        </div>
                        <div class="col-md-2">
                          <label>Harga</label>
                          <input type="number" class="form-control harga-input" name="harga[]" step="0.01" value="{{ $detail->harga }}" readonly required>
                        </div>
                        <div class="col-md-2">
                          <label>Jumlah</label>
                          <input type="number" class="form-control jumlah-input" name="jumlah[]" min="1" value="{{ $detail->jumlah }}" required>
                        </div>
                        <div class="col-md-2">
                          <label>Diskon (%)</label>
                          <input type="number" class="form-control diskon-input" name="diskon[]" min="0" max="100" value="{{ $detail->diskon }}">
                        </div>
                        <div class="col-md-2">
                          <label>Subtotal</label>
                          <input type="number" class="form-control subtotal-input" step="0.01" value="{{ $detail->subtotal }}" readonly>
                        </div>
                        <div class="col-md-1">
                          <label>&nbsp;</label>
                          <button type="button" class="btn btn-danger btn-block remove-produk">Hapus</button>
                        </div>
                      </div>
                    </div>
                    @endforeach
                  </div>

                  <button type="button" id="add-produk" class="btn btn-secondary">Tambah Produk</button>

                  <div class="form-group mt-3">
                    <label for="total">Total</label>
                    <input type="number" class="form-control" id="total" step="0.01" value="{{ $penjualan->total }}" readonly>
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Update</button>
                  <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
              </form>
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
$(document).ready(function() {
    // Function to calculate subtotal
    function calculateSubtotal(row) {
        var harga = parseFloat(row.find('.harga-input').val()) || 0;
        var jumlah = parseInt(row.find('.jumlah-input').val()) || 0;
        var diskon = parseFloat(row.find('.diskon-input').val()) || 0;
        var subtotal = harga * jumlah * (1 - diskon / 100);
        row.find('.subtotal-input').val(subtotal.toFixed(2));
        calculateTotal();
    }

    // Function to calculate total
    function calculateTotal() {
        var total = 0;
        $('.subtotal-input').each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        $('#total').val(total.toFixed(2));
    }

    // When product is selected
    $(document).on('change', '.produk-select', function() {
        var row = $(this).closest('.produk-item');
        var selectedOption = $(this).find('option:selected');
        var harga = selectedOption.data('harga');
        row.find('.harga-input').val(harga);
        calculateSubtotal(row);
    });

    // When quantity or discount changes
    $(document).on('input', '.jumlah-input, .diskon-input', function() {
        var row = $(this).closest('.produk-item');
        calculateSubtotal(row);
    });

    // Add new product row
    $('#add-produk').click(function() {
        var newRow = $('.produk-item').first().clone();
        newRow.find('input').val('');
        newRow.find('select').val('');
        $('#produk-container').append(newRow);
    });

    // Remove product row
    $(document).on('click', '.remove-produk', function() {
        if ($('.produk-item').length > 1) {
            $(this).closest('.produk-item').remove();
            calculateTotal();
        }
    });
});
</script>
@endpush
