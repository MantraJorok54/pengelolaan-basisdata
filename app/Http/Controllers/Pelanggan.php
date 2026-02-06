<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PelangganModel;

class Pelanggan extends Controller
{ 
   public function proses_data_pelanggan(Request $request)
    {
        try {
            $validation = $request->validate([
                'NamaPelanggan' => 'required|string',
                'Alamat' => 'required|string',
                'NomorTelepon' => 'required|string|min_digits:10|max_digits:12',
            ]);

            PelangganModel::create($validation);

            return redirect()->back()->with('success', 'Data disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function lihat_data_pelanggan()
    {
        $data = PelangganModel::get();
        return view('datapelanggan', compact('data'));
    }

    public function form_edit_pelanggan($id)
    {
        try {
            $data = PelangganModel::findOrFail($id);
            return view('form_update_pelanggan', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('read')->with('error', 'Data tidak ditemukan' . $e->getMessage());
        }
    }

    public function update_data_pelanggan(Request $request, $id) 
    {
        try {
            $validation = $request->validate([
                'NamaPelanggan' => 'required|string',
                'Alamat' => 'required|string',
                'NomorTelepon' => 'required|string|min_digits:10|max_digits:12'
            ]);
            

            $data_id = PelangganModel::findOrFail($id);
            $data_id->update([
                'NamaPelanggan' => $request->NamaPelanggan,
                'Alamat' => $request->Alamat,
                'NomorTelepon' => $request->NomorTelepon
            ]);

            return redirect()->route('read')->with('success', 'Data berhasil diupdate.');
        } catch (\Exception $e){
            return redirect()->route('read')->with('error', $e->getMessage());
        }
    }

    public function hapus_data_pelanggan($id)
    {
        try {
            $data = PelangganModel::findOrFail($id);
            $data->delete();
            return redirect()->route('read')->with('success', 'Data berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('read')->with('error', 'Gagal menghapus data' . $e->getMessage());
        }
    }
}