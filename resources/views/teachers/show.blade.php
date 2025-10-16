@extends('layouts.app')

@section('title', 'Detail Data Guru')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-xl border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Detail Data Guru</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700">
            <div>
                <p class="font-semibold">NIP:</p>
                <p>{{ $teacher->nip }}</p>
            </div>

            <div>
                <p class="font-semibold">Nama Lengkap:</p>
                <p>{{ $teacher->nama_lengkap }}</p>
            </div>

            <div>
                <p class="font-semibold">Jabatan:</p>
                <p>{{ $teacher->jabatan }}</p>
            </div>

            <div>
                <p class="font-semibold">Nomor HP:</p>
                <p>{{ $teacher->no_hp }}</p>
            </div>

            <div>
                <p class="font-semibold">Email:</p>
                <p>{{ $teacher->email }}</p>
            </div>

            <div>
                <p class="font-semibold">Status:</p>
                <span class="px-2 py-1 rounded-full text-sm 
                    {{ $teacher->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $teacher->is_active ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </div>

            <div class="md:col-span-2">
                <p class="font-semibold">Alamat:</p>
                <p>{{ $teacher->alamat }}</p>
            </div>
        </div>

        <div class="mt-8 flex justify-end space-x-4">
            <a href="{{ route('teachers.index') }}" 
               class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition duration-150">
               Kembali
            </a>
            <a href="{{ route('teachers.edit', $teacher->id) }}" 
               class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 transition duration-150">
               Edit Data
            </a>
        </div>
    </div>
@endsection
