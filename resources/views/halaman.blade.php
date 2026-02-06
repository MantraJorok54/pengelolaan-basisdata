<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Halaman</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #0079c4; }
    .card-centered { max-width: 980px; margin: 60px auto; border-radius: 8px; }
    .nav-btn { background: #2f4f5f; border-color: #2f4f5f; color: #fff; }
    .small-btn { background: #2f4f5f; border-color: #2f4f5f; color: #fff; }
    thead th { background: #2f4f5f; color: #fff; }
    .footer { font-size: 12px; color: #999; margin-top: 18px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card card-centered shadow-sm">
      <div class="card-body">
        <h1 class="text-center display-6 fw-bold">Pengelolaan Data Penjualan</h1>

        <div class="text-center my-4">
          <a href="{{ route('form.pelanggan') }}" class="btn nav-btn mx-2">Pelanggan</a>
          <a href="{{ route('form.produk') }}" class="btn nav-btn mx-2">Produk</a>
          <a href="{{ route('form.penjualan') }}" class="btn nav-btn mx-2">Penjualan</a>
        </div>

        <hr>

        <div class="row mt-3">
          <div class="col-12">
            <h4>Data Penjualan</h4>

            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th style="width:60px">No.</th>
                    <th>Nama Pelanggan</th>
                    <th>Produk</th>
                    <th>Tanggal Pembelian</th>
                    <th>Total Harga</th>
                  </tr>
                </thead>
                <tbody>
                  @if(isset($rows) && $rows->count())
                    @foreach($rows as $i => $row)
                      <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->NamaPelanggan }}</td>
                        <td>{{ $row->Produk ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($row->tanggal_penjualan)->format('d-m-Y') }}</td>
                        <td>Rp {{ number_format($row->total_harga ?? 0, 0, ',', '.') }}</td>
                      </tr>
                    @endforeach
                  @else
                    <tr>
                      <td colspan="5" class="text-center">Tidak ada data penjualan.</td>
                    </tr>
                  @endif
                </tbody>
              </table>
            </div>

            @if(isset($rows) && $rows->total() > 0)
              <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="small text-muted">
                  Menampilkan {{ $rows->firstItem() }} - {{ $rows->lastItem() }} dari {{ $rows->total() }} penjualan
                </div>
                <div>
                  {{ $rows->links('pagination::bootstrap-5') }}
                </div>
              </div>
            @endif

          </div>
        </div>

        <p class="text-center footer">© 2026 Contoh Halaman Pengelolaan Basis Data</p>
      </div>
    </div>
  </div>
</body>
</html>