@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-xl border border-gray-200">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Detail Barang</h2>

    <div class="space-y-4">
        <p><strong>Kode Barang:</strong> {{ $inventory->kode_barang }}</p>
        <p><strong>Nama Barang:</strong> {{ $inventory->nama_barang }}</p>
        <p><strong>Kategori:</strong> {{ $inventory->kategori }}</p>
        <p><strong>Status:</strong> {{ $inventory->status }}</p>
        <p><strong>Lokasi Barang:</strong> {{ $inventory->lokasi_barang }}</p>
        <p><strong>Deskripsi:</strong> {{ $inventory->deskripsi ?? '-' }}</p>
    </div>

    <div class="mt-8 flex justify-end space-x-4">
        <a href="{{ route('inventories.edit', $inventory->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Edit</a>
        <a href="{{ route('inventories.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Kembali</a>
    </div>
</div>
@endsection
