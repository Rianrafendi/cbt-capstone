<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Validators\Failure;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;
    
    private $imported = 0;
    private $skipped = 0;

    public function model(array $row)
    {
        // Log data yang diterima untuk debugging
        \Log::info('Importing row:', array_keys($row));
        
        // Konversi ke string untuk field yang perlu
        $phone = isset($row['telepon']) ? (string) $row['telepon'] : null;
        $nisn = isset($row['nisn']) ? (string) $row['nisn'] : null;
        
        // Validasi kelas (harus X, XI, atau XII)
        $class = $row['kelas'] ?? null;
        if ($class && !in_array($class, ['X', 'XI', 'XII'])) {
            $this->skipped++;
            \Log::warning("Row skipped: Invalid class '{$class}'");
            return null;
        }
        
        // Validasi jurusan (harus IPA, IPS, Bahasa, atau Umum)
        $major = $row['jurusan'] ?? 'Umum';
        if (!in_array($major, ['IPA', 'IPS', 'Bahasa', 'Umum'])) {
            $major = 'Umum';
        }
        
        // Cek apakah user sudah ada
        $existingUser = User::where('email', $row['email'])
                            ->orWhere('nisn', $nisn)
                            ->first();
        
        if ($existingUser) {
            $existingUser->update([
                'name'     => $row['nama'],
                'class'    => $class,
                'major'    => $major,
                'phone'    => $phone,
                'address'  => $row['alamat'] ?? null,
                'gender'   => $row['jenis_kelamin'] ?? null,
            ]);
            $this->imported++;
            return null;
        }
        
        $this->imported++;
        
        return new User([
            'name'     => $row['nama'],
            'email'    => $row['email'],
            'nisn'     => $nisn,
            'class'    => $class,
            'major'    => $major,
            'phone'    => $phone,
            'address'  => $row['alamat'] ?? null,
            'gender'   => $row['jenis_kelamin'] ?? null,
            'role'     => 'student',
            'password' => Hash::make($nisn ?? 'password123'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|max:255',
            'email' => 'required|email',
            'nisn' => 'required',
            'kelas' => 'nullable|in:X,XI,XII',
            'jurusan' => 'nullable|in:IPA,IPS,Bahasa,Umum',
            'telepon' => 'nullable',
            'alamat' => 'nullable',
            'jenis_kelamin' => 'nullable|in:L,P',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nama.required' => 'Nama siswa wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'nisn.required' => 'NISN wajib diisi',
            'kelas.in' => 'Kelas harus X, XI, atau XII',
            'jurusan.in' => 'Jurusan harus IPA, IPS, Bahasa, atau Umum',
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            \Log::error('Import failure: ' . json_encode([
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values(),
            ]));
        }
    }
    
    public function getImportedCount()
    {
        return $this->imported;
    }
    
    public function getSkippedCount()
    {
        return $this->skipped;
    }
}