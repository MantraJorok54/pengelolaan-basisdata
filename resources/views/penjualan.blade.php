<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f7fa; }
    .card-centered { max-width: 820px; margin: 40px auto; border-radius: 8px; }
    .nav-btn { background: #2f4f5f; border-color: #2f4f5f; color: #fff; }
    .footer { font-size: 12px; color: #999; margin-top: 18px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card card-centered shadow-sm">
      <div class="card-body">
        <h3 class="text-center mb-4">Tambah Penjualan</h3>

        <div class="d-flex justify-content-center mb-3">
          <a href="{{ url('/') }}" class="btn nav-btn mx-2">Beranda</a>
          <a href="{{ route('read.penjualan') }}" class="btn btn-outline-secondary mx-2">Lihat Daftar Penjualan</a>
        </div>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
          <div class="alert alert-warning">
            <ul class="mb-0">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('insert.penjualan') }}" method="POST">
          @csrf

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="PelangganID" class="form-label">Pelanggan</label>
              <select class="form-select" id="PelangganID" name="PelangganID" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach ($pelanggan as $p)
                  <option value="{{ $p->id }}" {{ old('PelangganID') == $p->id ? 'selected' : '' }}>{{ $p->NamaPelanggan }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label for="tanggal_penjualan" class="form-label">Tanggal Pembelian</label>
              <input type="date" class="form-control" id="tanggal_penjualan" name="tanggal_penjualan" value="{{ old('tanggal_penjualan', date('Y-m-d')) }}" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="produk" class="form-label">Produk</label>
              <select class="form-select" name="ProdukID" id="produk" required>
                <option value="">-- Pilih Produk --</option>
                @foreach ($produk as $prod)
                  <option value="{{ $prod->id }}" data-price="{{ $prod->Harga }}" {{ old('ProdukID') == $prod->id ? 'selected' : '' }}>{{ $prod->NamaProduk }} — Rp {{ number_format($prod->Harga,0,',','.') }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-3 mb-3">
              <label for="qty" class="form-label">Jumlah</label>
              <input type="number" class="form-control" name="qty" id="qty" min="1" value="{{ old('qty',1) }}">
            </div>

            <div class="col-md-3 mb-3">
              <label for="total_harga" class="form-label">Total Harga</label>
              <input type="number" class="form-control" name="total_harga" id="total_harga" step="0.01" value="{{ old('total_harga') }}">
            </div>
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('read.penjualan') }}" class="btn btn-secondary">Batal</a>
          </div>
        </form>

        <p class="text-center footer">© 2026 Contoh Halaman Pengelolaan Basis Data</p>
      </div>
    </div>
  </div>

  <script>
    (function(){
      var produkSel = document.getElementById('produk');
      var qtyInp = document.getElementById('qty');
      var totalInp = document.getElementById('total_harga');

      function updateTotal(){
        var opt = produkSel.options[produkSel.selectedIndex];
        var price = parseFloat(opt ? opt.dataset.price : 0) || 0;
        var qty = parseInt(qtyInp.value) || 1;
        totalInp.value = price * qty;
      }

      if(produkSel){
        produkSel.addEventListener('change', updateTotal);
      }
      if(qtyInp){
        qtyInp.addEventListener('input', updateTotal);
      }

      // init
      updateTotal();
    })();
  </script>
</body>
</html>