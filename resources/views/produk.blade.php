<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f7fa; }
    .card-centered { max-width: 720px; margin: 40px auto; border-radius: 8px; }
    .nav-btn { background: #2f4f5f; border-color: #2f4f5f; color: #fff; }
    .footer { font-size: 12px; color: #999; margin-top: 18px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card card-centered shadow-sm">
      <div class="card-body">
        <h3 class="text-center mb-4">Tambah Produk</h3>

        <div class="d-flex justify-content-center mb-3">
          <a href="{{ url('/') }}" class="btn nav-btn mx-2">Beranda</a>
          <a href="{{ route('read.produk') }}" class="btn btn-outline-secondary mx-2">Lihat Daftar Produk</a>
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

        <form action="{{ route('insert.produk') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="NamaProduk" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="NamaProduk" name="NamaProduk" placeholder="Nama Produk" value="{{ old('NamaProduk') }}" required>
          </div>

          <div class="mb-3">
            <label for="Harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="Harga" name="Harga" placeholder="Harga Produk" step="0.01" value="{{ old('Harga') }}" required>
          </div>

          <div class="mb-3">
            <label for="StokProduk" class="form-label">Stok Produk</label>
            <input type="number" class="form-control" id="StokProduk" name="StokProduk" placeholder="Stok Produk" value="{{ old('StokProduk') }}" required>
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('read.produk') }}" class="btn btn-secondary">Batal</a>
          </div>
        </form>

        <p class="text-center footer">© 2026 Contoh Halaman Pengelolaan Basis Data</p>
      </div>
    </div>
  </div>
</body>
</html>