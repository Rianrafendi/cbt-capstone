<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\Subject;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Validators\Failure;
use Illuminate\Support\Facades\Log;

class QuestionsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;
    
    private $imported = 0;
    private $skipped = 0;

    public function model(array $row)
    {
        $subject = Subject::where('code', strtoupper(trim($row['kode_mapel'])))->first();
        
        if (!$subject) {
            $this->skipped++;
            Log::warning('Subject tidak ditemukan: ' . $row['kode_mapel']);
            return null;
        }
        
        $this->imported++;
        
        return new Question([
            'subject_id'   => $subject->id,
            'question'     => trim((string) ($row['pertanyaan'] ?? '')),
            'option_a'     => trim((string) ($row['opsi_a'] ?? '')),
            'option_b'     => trim((string) ($row['opsi_b'] ?? '')),
            'option_c'     => trim((string) ($row['opsi_c'] ?? '')),
            'option_d'     => trim((string) ($row['opsi_d'] ?? '')),
            'option_e'     => isset($row['opsi_e']) && $row['opsi_e'] !== '' ? trim((string) $row['opsi_e']) : null,
            'answer_key'   => strtoupper(trim((string) ($row['kunci_jawaban'] ?? ''))),
            'class_level'  => $row['kelas'] ?? 'X',
            'major'        => $row['jurusan'] ?? 'Umum',
            'explanation'  => isset($row['pembahasan']) && $row['pembahasan'] !== '' ? trim((string) $row['pembahasan']) : null,
            'created_by'   => auth()->id(),
        ]);
    }

    public function rules(): array
    {
        return [
            'kode_mapel' => 'required',
            'pertanyaan' => 'required',
            'opsi_a' => 'required',
            'opsi_b' => 'required',
            'opsi_c' => 'required',
            'opsi_d' => 'required',
            'kunci_jawaban' => 'required|in:A,B,C,D,E,a,b,c,d,e',
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            Log::error('Import validation failed - Row ' . $failure->row() . ': ' . json_encode([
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