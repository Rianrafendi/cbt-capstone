<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Imports\StudentsImport;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    // Tampilkan daftar siswa
    public function index(Request $request)
    {
        $query = User::students()->latest();

        // Pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('class', 'like', "%{$search}%")
                  ->orWhere('major', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kelas
        if ($request->has('class') && $request->class != '') {
            $query->where('class', $request->class);
        }

        // Filter berdasarkan jurusan
        if ($request->has('major') && $request->major != '') {
            $query->where('major', $request->major);
        }

        $students = $query->paginate(10)->withQueryString();
        
        // Ambil daftar kelas unik untuk filter
        $classes = User::students()->distinct()->pluck('class')->filter();
        
        // Ambil daftar jurusan unik untuk filter
        $majors = User::students()->distinct()->pluck('major')->filter();

        return Inertia::render('Students/Index', [
            'students' => $students,
            'classes' => $classes,
            'majors' => $majors,
            'filters' => $request->only(['search', 'class', 'major'])
        ]);
    }

    // Form tambah siswa
    public function create()
    {
        return Inertia::render('Students/Create');
    }

    // Simpan siswa baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nisn' => 'required|string|unique:users,nisn',
            'class' => 'required|in:X,XI,XII',
            'major' => 'required|in:IPA,IPS,Bahasa',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'gender' => 'required|in:L,P',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nisn' => $request->nisn,
            'class' => $request->class,
            'major' => $request->major,
            'phone' => $request->phone,
            'address' => $request->address,
            'gender' => $request->gender,
            'role' => 'student',
            'password' => Hash::make($request->nisn ?? 'password123'),
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Siswa berhasil ditambahkan');
    }

    // Form edit siswa
    public function edit(User $student)
    {
        return Inertia::render('Students/Edit', [
            'student' => $student
        ]);
    }

    // Update data siswa
    public function update(Request $request, User $student)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->id,
            'nisn' => 'required|string|unique:users,nisn,' . $student->id,
            'class' => 'required|in:X,XI,XII',
            'major' => 'required|in:IPA,IPS,Bahasa',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'gender' => 'required|in:L,P',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $student->update($request->only([
            'name', 'email', 'nisn', 'class', 'major', 'phone', 'address', 'gender'
        ]));

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil diperbarui');
    }

    // Hapus siswa
    public function destroy(User $student)
    {
        $student->delete();
        
        return redirect()->route('students.index')
            ->with('success', 'Siswa berhasil dihapus');
    }

    // Import siswa dari Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            $import = new StudentsImport;
            Excel::import($import, $request->file('file'));
            
            $importedCount = $import->getImportedCount();
            
            \Log::info("Import completed. Imported: {$importedCount}");
            
            return redirect()->route('students.index')
                ->with('success', "Data siswa berhasil diimport! ($importedCount data)");
                
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errors = [];
            
            foreach ($failures as $failure) {
                $errors[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
            }
            
            \Log::error('Import validation failed: ' . implode(' | ', $errors));
            
            return back()->with('error', 'Validasi gagal: ' . implode(' | ', $errors));
            
        } catch (\Exception $e) {
            \Log::error('Import error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return back()->with('error', 'Gagal import data: ' . $e->getMessage());
        }
    }
}