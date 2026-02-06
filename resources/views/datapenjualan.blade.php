<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f7fa; }
    .card-centered { max-width: 980px; margin: 40px auto; border-radius: 8px; }
    .nav-btn { background: #2f4f5f; border-color: #2f4f5f; color: #fff; }
    .footer { font-size: 12px; color: #999; margin-top: 18px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card card-centered shadow-sm">
      <div class="card-body">
        <h3 class="text-center mb-4">Daftar Penjualan</h3>

        <div class="d-flex justify-content-between mb-3">
          <div>
            <a href="{{ url('/') }}" class="btn nav-btn">Beranda</a>
            <a href="{{ route('form.penjualan') }}" class="btn btn-outline-secondary ms-2">Tambah Penjualan</a>
          </div>
        </div>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Nama Pelanggan</th>
                <th>Tanggal Penjualan</th>
                <th>Total Harga</th>
                <th style="width:160px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($data as $pe)
                <tr>
                  <td>{{ $pe->pelanggan ? $pe->pelanggan->NamaPelanggan : '-' }}</td>
                  <td>{{ \Carbon\Carbon::parse($pe->tanggal_penjualan)->format('d-m-Y') }}</td>
                  <td>Rp {{ number_format($pe->total_harga,0,',','.') }}</td>
                  <td>
                    <a href="{{ route('edit.penjualan', $pe->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <a href="{{ route('delete.penjualan', $pe->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data penjualan ini?')">Hapus</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center">Tidak ada data penjualan.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <p class="text-center footer">© 2026 Contoh Halaman Pengelolaan Basis Data</p>
      </div>
    </div>
  </div>
</body>
</html>
