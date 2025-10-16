@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')

    <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Data Siswa</h2>
    
 <div class="flex justify-between mb-4">
    <!-- Form Search -->
    <form action="{{ route('students.index') }}" method="GET" class="flex items-center space-x-2">
        <input type="text" name="search" value="{{ request('search') }}" 
            placeholder="Cari nama, NISN, jurusan..." 
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        <button type="submit" 
            class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition">
            Cari
        </button>
    </form>

    <!-- Tombol Tambah Data -->
    <a href="{{ route('students.create') }}" 
       class="flex items-center space-x-2 px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        <span>Tambah Data Siswa</span>
    </a>
</div>



    <div class="overflow-x-auto bg-white shadow-xl rounded-xl border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NISN</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tempat Lahir</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Lahir</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider max-w-xs">Alamat</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Angkatan</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. HP</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Added By</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Action</th> 
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($students as $student)
                    <tr class="hover:bg-indigo-50 transition duration-150 ease-in-out">
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student->id }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->nisn }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">{{ $student->nama_lengkap }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->tempat_lahir }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($student->tanggal_lahir)->format('d/m/Y') }}</td>
                        <td class="px-4 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $student->alamat }}">{{ $student->alamat }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-indigo-600 font-medium">{{ $student->jurusan }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->angkatan }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->no_hp ?? '-' }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->user->name ?? 'N/A' }}</td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            @if ($student->status == 'Aktif')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('students.show', $student) }}" title="Lihat Detail" class="text-blue-600 hover:text-blue-900 transition duration-150 p-1 rounded-full hover:bg-blue-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                <a href="{{ route('students.edit', $student) }}" title="Edit Data" class="text-yellow-600 hover:text-yellow-900 transition duration-150 p-1 rounded-full hover:bg-yellow-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data siswa {{ $student->nama_lengkap }}?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Data" class="text-red-600 hover:text-red-900 transition duration-150 p-1 rounded-full hover:bg-red-100">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="px-4 py-8 text-center text-gray-500">
                            Tidak ada data siswa yang ditemukan. Silakan tambahkan data baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection