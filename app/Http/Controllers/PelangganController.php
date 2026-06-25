<?php

namespace App\Http\Controllers;
use App\Models\Pelanggan;//Import Model
use Illuminate\Http\Request;

class PelangganController extends Controller
{
     public function index() {
        $pelanggans = Pelanggan::all();
        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create() {
        return view('pelanggan.create');
    }

    public function store(Request $request) {
        Pelanggan::create($request->all());
        return redirect()->route('pelanggans.index')->with('success', 'Pelanggan berhasil ditambah');
    }

    public function edit($id) {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id) {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($request->all());
        return redirect()->route('pelanggans.index')->with('success', 'Data pelanggan diperbarui');
    }

    public function destroy($id) {
        Pelanggan::findOrFail($id)->delete();
        return redirect()->route('pelanggans.index')->with('success', 'Pelanggan dihapus');
    }
}
