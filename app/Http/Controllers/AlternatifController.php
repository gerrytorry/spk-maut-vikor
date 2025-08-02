<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Alternatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class AlternatifController extends Controller
{

    public function index()
    {
        $alternatif = Alternatif::all();
        return view('menu.alternatif.index', compact('alternatif'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $this->validate($request, [
            'kode_alternatif' => 'required|string',
            'nama_alternatif' => 'required|string'
        ]);

        try {
            // Simpan data ke tabel alternatifs
            $alternatif = new Alternatif();
            $alternatif->kode_alternatif = $request->kode_alternatif;
            $alternatif->nama_alternatif = $request->nama_alternatif;
            $alternatif->save();

            return redirect()->back()->with('success', 'Data Alternatif berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menambahkan data Alternatif.');
        }
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $alternatif = Alternatif::where('id', $id)->firstOrFail();
        return view('menu.alternatif.edit', compact('alternatif'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $this->validate($request, [
            'kode_alternatif' => 'required|string',
            'nama_alternatif' => 'required|string'
        ]);

        try {

            $alternatif = Alternatif::findOrFail($id);

            $alternatif->update([
                'kode_alternatif' => $request->kode_alternatif,
                'nama_alternatif' => $request->nama_alternatif
            ]);

            return redirect()->back()->with('success', 'Data Alternatif berhasil diupdate.');
        } catch (\Exception $e) {
            Log::emergency("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengupdate data Alternatif.');
        }
    }

    public function delete($id)
    {
        try {
            $alternatif = Alternatif::where('id', $id)->firstOrFail();
            $alternatif->delete();

            return redirect()->back()->with('success', 'Data Alternatif  berhasil dihapus.');
        } catch (\Exception $e) {
            // Jika terjadi error, log pesan error
            Log::error("File: " . $e->getFile() . " Line: " . $e->getLine() . " Message: " . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data Alternatif.');
        }
    }
}
