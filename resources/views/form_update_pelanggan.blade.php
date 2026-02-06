<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ubah Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f7fa; }
    .card-centered { max-width: 720px; margin: 40px auto; border-radius: 8px; }
    .nav-btn { background: #2f4f5f; border-color: #2f4f5f; color: #fff; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card card-centered shadow-sm">
      <div class="card-body">
        <h3 class="text-center mb-4">Ubah Data Pelanggan</h3>

        <div class="d-flex justify-content-center mb-3">
          <a href="{{ url('/') }}" class="btn nav-btn mx-2">Beranda</a>
          <a href="{{ route('read') }}" class="btn btn-outline-secondary mx-2">Daftar Pelanggan</a>
        </div>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @if($errors->any())
          <div class="alert alert-warning"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('update', $data->id) }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="NamaPelanggan" class="form-label">Nama Pelanggan</label>
            <input type="text" class="form-control" id="NamaPelanggan" name="NamaPelanggan" value="{{ old('NamaPelanggan', $data->NamaPelanggan) }}" required>
          </div>

          <div class="mb-3">
            <label for="Alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="Alamat" name="Alamat" rows="4">{{ old('Alamat', $data->Alamat) }}</textarea>
          </div>

          <div class="mb-3">
            <label for="NomorTelepon" class="form-label">Nomor Telepon</label>
            <input type="text" class="form-control" id="NomorTelepon" name="NomorTelepon" value="{{ old('NomorTelepon', $data->NomorTelepon) }}">
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('read') }}" class="btn btn-secondary">Batal</a>
          </div>
        </form>

      </div>
    </div>
  </div>
</body>
</html>