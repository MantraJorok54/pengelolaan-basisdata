<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenjualanModel;
use App\Models\PelangganModel;
use App\Models\ProdukModel;

class Penjualan extends Controller
{
    public function index()
    {
        $pelanggan = PelangganModel::all();
        $produk = \App\Models\ProdukModel::all();
        return view('penjualan', compact('pelanggan', 'produk'));
    }

    public function halaman()
    {
        $rows = \DB::table('penjualan')
            ->leftJoin('pelanggan', 'penjualan.PelangganID', '=', 'pelanggan.id')
            ->select(
                'penjualan.id',
                'pelanggan.NamaPelanggan',
                \DB::raw('(SELECT GROUP_CONCAT(p.NamaProduk SEPARATOR ", ") FROM detail_penjualan dp JOIN produk p ON dp.ProdukID = p.id WHERE dp.PenjualanID = penjualan.id) as Produk'),
                'penjualan.tanggal_penjualan',
                'penjualan.total_harga'
            )
            ->orderBy('penjualan.tanggal_penjualan', 'desc')
            ->paginate(10);

        return view('halaman', compact('rows'));
    }

    public function proses_data_penjualan(Request $request)
    {
        try {

            $validation = $request->validate([
                'PelangganID' => 'required|numeric|exists:pelanggan,id',
                'tanggal_penjualan' => 'required|date',
            ]);

            if ($request->has('products') && is_array($request->products)) {
                $products = $request->input('products', []);
                $qtys = $request->input('qty', []);

                $total = 0;
                $details = [];

                foreach ($products as $pid) {
                    $q = isset($qtys[$pid]) ? intval($qtys[$pid]) : 0;
                    if ($q <= 0) continue;
                    $product = \App\Models\ProdukModel::find($pid);
                    if (!$product) continue;

                    $subtotal = $product->Harga * $q;
                    $details[] = [
                        'ProdukID' => $pid,
                        'jumlah_produk' => $q,
                        'subtotal' => $subtotal,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $total += $subtotal;
                }

                if (empty($details)) {
                    return redirect()->back()->with('error', 'Tidak ada produk yang valid dipilih.');
                }

                $penjualan = PenjualanModel::create([
                    'PelangganID' => $request->PelangganID,
                    'tanggal_penjualan' => $request->tanggal_penjualan,
                    'total_harga' => $total,
                ]);

                foreach ($details as &$d) {
                    $d['PenjualanID'] = $penjualan->id;
                }

                \DB::table('detail_penjualan')->insert($details);

                return redirect()->back()->with('success', 'Data penjualan disimpan.');
            }

            if ($request->filled('ProdukID')) {
                $produk = \App\Models\ProdukModel::find($request->ProdukID);
                if (!$produk) return redirect()->back()->with('error', 'Produk tidak ditemukan.');

                $qty = intval($request->input('qty', 1));
                if ($qty <= 0) $qty = 1;

                $subtotal = $produk->Harga * $qty;

                $penjualan = PenjualanModel::create([
                    'PelangganID' => $request->PelangganID,
                    'tanggal_penjualan' => $request->tanggal_penjualan,
                    'total_harga' => $subtotal,
                ]);

                \DB::table('detail_penjualan')->insert([
                    'PenjualanID' => $penjualan->id,
                    'ProdukID' => $produk->id,
                    'jumlah_produk' => $qty,
                    'subtotal' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return redirect()->back()->with('success', 'Penjualan dengan 1 produk disimpan.');
            }

            $validation2 = $request->validate([
                'total_harga' => 'required|numeric|min:0'
            ]);

            PenjualanModel::create([
                'PelangganID' => $request->PelangganID,
                'tanggal_penjualan' => $request->tanggal_penjualan,
                'total_harga' => $request->total_harga,
            ]);

            return redirect()->back()->with('success', 'Data disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function lihat_data_penjualan()
    {
        $data = PenjualanModel::with('pelanggan')->get();
        return view('datapenjualan', compact('data'));
    }

    public function form_edit_penjualan($id)
    {
        try {
            $data = PenjualanModel::findOrFail($id);
            $pelanggan = PelangganModel::all();
            $produk = ProdukModel::all();
            return view('form_update_penjualan', compact('data', 'pelanggan', 'produk'));
        } catch (\Exception $e) {
            return redirect()->route('read.penjualan')->with('error', 'Data tidak ditemukan' . $e->getMessage());
        }
    }

    public function update_data_penjualan(Request $request, $id) 
    {
        try {
            $validation = $request->validate([
                'PelangganID' => 'required|numeric',
                'tanggal_penjualan' => 'required|date',
                'total_harga' => 'required|numeric|min:0'
            ]);
            

            $data_id = PenjualanModel::findOrFail($id);
            $data_id->update([
                'PelangganID' => $request->PelangganID,
                'tanggal_penjualan' => $request->tanggal_penjualan,
                'total_harga' => $request->total_harga
            ]);

            return redirect()->route('read.penjualan')->with('success', 'Data berhasil diupdate.');
        } catch (\Exception $e) {
            return redirect()->route('read.penjualan')->with('error', 'Terjadi kesalahan' . $e->getMessage());
        }
    }

    public function hapus_data_penjualan($id)
    {
        try {
            $data_id = PenjualanModel::findOrFail($id);

            try {
                $data_id->detailPenjualan()->delete();
            } catch (\Exception $e) {
                
                \Log::warning('Gagal menghapus detail_penjualan sebelum menghapus penjualan: ' . $e->getMessage());
            }

            $data_id->delete();

            return redirect()->route('read.penjualan')->with('success', 'Data penjualan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('read.penjualan')->with('error', 'Terjadi kesalahan' . $e->getMessage());
        }
    }   
}
