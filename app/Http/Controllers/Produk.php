<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukModel;

class Produk extends Controller
{
    public function proses_data_produk(Request $request)
    {
        try {
            $validation = $request->validate([
                'NamaProduk' => 'required|string',
                'Harga' => 'required|numeric|min:0',
                'StokProduk' => 'required|numeric|min:1|max:1000'
            ]);

            ProdukModel::create($validation);

            return redirect()->back()->with('success', 'Produk berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function lihat_data_produk()
    {
        $data = ProdukModel::get();
        return view('dataproduk', compact('data'));
    }
    
    public function form_edit_produk($id)
    {
        try {
            $data = ProdukModel::findOrFail($id);
            return view('form_update_produk', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('read.produk')->with('error', 'Data tidak ditemukan: ' . $e->getMessage());
        }
    }

    public function update_data_produk(Request $request, $id) 
    {
        try {
            $validation = $request->validate([
                'NamaProduk' => 'required|string',
                'Harga' => 'required|numeric|min:0',
                'StokProduk' => 'required|numeric|min:1|max:1000'
            ]);
            

            $data_id = ProdukModel::findOrFail($id);
            $data_id->update([
                'NamaProduk' => $request->NamaProduk,
                'Harga' => $request->Harga,
                'StokProduk' => $request->StokProduk
            ]);

            return redirect()->route('read.produk')->with('success', 'Data produk berhasil diupdate.');
        } catch (\Exception $e) {
            return redirect()->route('read.produk')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function hapus_data_produk($id)
    {
        try {
            $data_id = ProdukModel::findOrFail($id);

            // Hapus detail_penjualan terlebih dahulu jika ada (fallback jika FK tidak diset cascade)
            try {
                $data_id->detailPenjualan()->delete();
            } catch (\Exception $e) {
                \Log::warning('Gagal menghapus detail_penjualan sebelum menghapus produk: ' . $e->getMessage());
            }

            $data_id->delete();

            return redirect()->route('read.produk')->with('success', 'Data produk berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('read.produk')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

}
