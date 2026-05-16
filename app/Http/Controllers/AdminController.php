<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin()
    {
        return view('admin.beranda');
    }

    // CRUD Barang

    public function barang()
    {
        $data = Barang::orderBy('id', 'desc')->paginate(10);
        return view('admin.barang.index', compact('data'));
    }

    public function tambah_barang()
    {
        return view('admin.barang.tambah');
    }

    public function edit_barang($id)
    {
        $data = Barang::findOrFail($id);
        return view('admin.barang.edit', compact('data'));
    }

    public function delete_barang($id)
    {
        Barang::where('id', $id)->delete();
        return redirect('/admin/barang');
    }

    public function simpan_barang(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'stok' => 'required',
        ]);

        Barang::create([
            'kode' => $validated['kode'],
            'nama' => $validated['nama'],
            'stok' => $validated['stok'],
        ]);

        return redirect('/admin/barang');
    }

    public function update_barang(Request $request, $id)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'stok' => 'required',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->kode = $validated['kode'];
        $barang->nama = $validated['nama'];
        $barang->stok = $validated['stok'];
        $barang->save();

        return redirect('/admin/barang');
    }
}

