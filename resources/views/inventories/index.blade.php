@extends('layouts.app')

@section('title', 'Data Inventory')

@section('content')
<div class="bg-white shadow-lg rounded-xl p-8 border border-gray-200">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📦 Data Inventory</h2>
        <a href="{{ route('inventories.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
           ➕ Tambah Barang
        </a>
    </div>

    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-blue-600 text-white">
            <tr>
                <th class="px-4 py-2">Kode Barang</th>
                <th class="px-4 py-2">Nama Barang</th>
                <th class="px-4 py-2">Kategori</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Lokasi</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($inventories as $item)
                <tr class="border-b hover:bg-gray-100">
                    <td class="px-4 py-2">{{ $item->kode_barang }}</td>
                    <td class="px-4 py-2">{{ $item->nama_barang }}</td>
                    <td class="px-4 py-2">{{ $item->kategori }}</td>
                    <td class="px-4 py-2">{{ $item->status }}</td>
                    <td class="px-4 py-2">{{ $item->lokasi_barang }}</td>
                    <td class="px-4 py-2 flex space-x-2">
                        <a href="{{ route('inventories.show', $item->id) }}" class="text-blue-600 hover:underline">Detail</a>
                        <a href="{{ route('inventories.edit', $item->id) }}" class="text-yellow-500 hover:underline">Edit</a>
                        <form action="{{ route('inventories.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
