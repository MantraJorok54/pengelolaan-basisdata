<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Pelanggan</title>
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
        <h3 class="text-center mb-4">Tambah Pelanggan</h3>

        <div class="d-flex justify-content-center mb-3">
          <a href="{{ url('/') }}" class="btn nav-btn mx-2">Beranda</a>
          <a href="{{ route('read') }}" class="btn btn-outline-secondary mx-2">Lihat Daftar Pelanggan</a>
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

        <form action="{{ route('insert') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="NamaPelanggan" class="form-label">Nama Pelanggan</label>
            <input type="text" class="form-control" id="NamaPelanggan" name="NamaPelanggan" placeholder="Nama Pelanggan" value="{{ old('NamaPelanggan') }}" required>
          </div>

          <div class="mb-3">
            <label for="Alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="Alamat" name="Alamat" rows="4" placeholder="Alamat">{{ old('Alamat') }}</textarea>
          </div>

          <div class="mb-3">
            <label for="NomorTelepon" class="form-label">Nomor Telepon</label>
            <input type="text" class="form-control" id="NomorTelepon" name="NomorTelepon" placeholder="Nomor Telepon" value="{{ old('NomorTelepon') }}">
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('read') }}" class="btn btn-secondary">Batal</a>
          </div>
        </form>

        <p class="text-center footer">© 2026 Contoh Halaman Pengelolaan Basis Data</p>
      </div>
    </div>
  </div>
</body>
</html>