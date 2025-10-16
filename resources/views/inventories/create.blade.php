@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-xl border border-gray-200">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Form Tambah Barang</h2>
    
    <form action="{{ route('inventories.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-medium text-gray-700">Kode Barang</label>
                <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" required
                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required
                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori') }}" required
                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" required
                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Rusak">Rusak</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Lokasi Barang</label>
                <input type="text" name="lokasi_barang" value="{{ old('lokasi_barang') }}" required
                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

        </div>
{{-- Status Aktif --}}
<div>
    <label for="is_active" class="block text-sm font-medium text-gray-700">Status Aktif</label>
    <select name="is_active" id="is_active" required
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <option value="">Pilih Status</option>
        <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
    </select>
    @error('is_active')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('inventories.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan Barang</button>
        </div>
    </form>
</div>
@endsection
