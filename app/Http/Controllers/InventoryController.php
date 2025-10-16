<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::all();
        return view('inventories.index', compact('inventories'));
    }

    public function create()
    {
        return view('inventories.create');
    }

    public function store(Request $request)
    {
$request->validate([
    'kode_barang' => 'required',
    'nama_barang' => 'required',
    'kategori' => 'required',
    'deskripsi' => 'required',
    'status' => 'required',
    'lokasi_barang' => 'required',
    'is_active' => 'required',
]);

        Inventory::create($request->all());
        return redirect()->route('inventories.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function show(Inventory $inventory)
    {
        return view('inventories.show', compact('inventory'));
    }

    public function edit(Inventory $inventory)
    {
        return view('inventories.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
$request->validate([
    'kode_barang' => 'required',
    'nama_barang' => 'required',
    'kategori' => 'required',
    'deskripsi' => 'required',
    'status' => 'required',
    'lokasi_barang' => 'required',
    'is_active' => 'required',
]);
        $inventory->update($request->all());
        return redirect()->route('inventories.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventories.index')->with('success', 'Data berhasil dihapus!');
    }
}
