<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource (READ).
     */
public function index(Request $request)
{
    $query = Student::query();

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama_lengkap', 'like', "%{$search}%")
              ->orWhere('nisn', 'like', "%{$search}%")
              ->orWhere('jurusan', 'like', "%{$search}%")
              ->orWhere('angkatan', 'like', "%{$search}%");
        });
    }

    $students = $query->latest()->get();

    return view('students.index', compact('students'));
}


    /**
     * Show the form for creating a new resource (CREATE Form).
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage (CREATE Save).
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nisn' => 'required|string|max:15|unique:students,nisn',
            'nama_lengkap' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'jurusan' => 'required|string|max:50',
            'angkatan' => 'required|numeric|digits:4',
            'no_hp' => 'nullable|string|max:15',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $student = Student::create([
            'nisn' => $validatedData['nisn'],
            'nama_lengkap' => $validatedData['nama_lengkap'],
            'tempat_lahir' => $validatedData['tempat_lahir'],
            'tanggal_lahir' => $validatedData['tanggal_lahir'],
            'alamat' => $validatedData['alamat'],
            'jurusan' => $validatedData['jurusan'],
            'angkatan' => $validatedData['angkatan'],
            'no_hp' => $validatedData['no_hp'],
            'status' => $validatedData['status'],
            'user_id' => Auth::id(), // Menyimpan ID user yang sedang login
        ]);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan! 🎉');
    }

    /**
     * Display the specified resource (READ Detail - opsional).
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource (UPDATE Form).
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage (UPDATE Save).
     */
    public function update(Request $request, Student $student)
    {
        $validatedData = $request->validate([
            'nisn' => 'required|string|max:15|unique:students,nisn,' . $student->id,
            'nama_lengkap' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'jurusan' => 'required|string|max:50',
            'angkatan' => 'required|numeric|digits:4',
            'no_hp' => 'nullable|string|max:15',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $student->update($validatedData);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui! ✅');
    }

    /**
     * Remove the specified resource from storage (DELETE).
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus! 🗑️');
    }
}