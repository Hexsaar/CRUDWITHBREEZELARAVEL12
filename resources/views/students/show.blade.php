@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-xl border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center border-b pb-4">Detail Data Siswa</h2>
        
        <div class="space-y-4">
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">ID:</div>
                <div class="col-span-2 text-sm text-gray-900 font-semibold">{{ $student->id }}</div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">NISN:</div>
                <div class="col-span-2 text-sm text-gray-900">{{ $student->nisn }}</div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">Nama Lengkap:</div>
                <div class="col-span-2 text-sm text-gray-900">{{ $student->nama_lengkap }}</div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">Tempat/Tanggal Lahir:</div>
                <div class="col-span-2 text-sm text-gray-900">{{ $student->tempat_lahir }}, {{ \Carbon\Carbon::parse($student->tanggal_lahir)->format('d F Y') }}</div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">Alamat:</div>
                <div class="col-span-2 text-sm text-gray-900">{{ $student->alamat }}</div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">Jurusan:</div>
                <div class="col-span-2 text-sm text-indigo-600 font-medium">{{ $student->jurusan }}</div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">Angkatan:</div>
                <div class="col-span-2 text-sm text-gray-900">{{ $student->angkatan }}</div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">No. HP:</div>
                <div class="col-span-2 text-sm text-gray-900">{{ $student->no_hp ?? '-' }}</div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">Ditambahkan Oleh:</div>
                <div class="col-span-2 text-sm text-gray-900">{{ $student->user->name ?? 'N/A' }}</div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-sm font-medium text-gray-500">Status:</div>
                <div class="col-span-2 text-sm text-gray-900">
                     @if ($student->status == 'Aktif')
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                    @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Tidak Aktif</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-center">
            <a href="{{ route('students.index') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg shadow-md hover:bg-indigo-700 transition duration-150">
                Kembali ke Daftar Siswa
            </a>
        </div>
    </div>
@endsection