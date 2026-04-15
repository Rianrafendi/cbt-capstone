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

    public function model(array $row)
    {
        // Log data yang diterima untuk debugging
        \Log::info('Importing row:', array_keys($row));
        
        // Konversi ke string untuk field yang perlu
        $phone = isset($row['telepon']) ? (string) $row['telepon'] : null;
        $nisn = isset($row['nisn']) ? (string) $row['nisn'] : null;
        
        // Cek apakah user sudah ada
        $existingUser = User::where('email', $row['email'])
                            ->orWhere('nisn', $nisn)
                            ->first();
        
        if ($existingUser) {
            $existingUser->update([
                'name'     => $row['nama'],
                'class'    => $row['kelas'] ?? null,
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
            'class'    => $row['kelas'] ?? null,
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
            'kelas' => 'nullable|max:50',
            'telepon' => 'nullable',
            'alamat' => 'nullable',
            'jenis_kelamin' => 'nullable|in:L,P',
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
}