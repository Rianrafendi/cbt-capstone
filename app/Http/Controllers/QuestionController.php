<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Subject;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Imports\QuestionsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::with('subject')->latest();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('question', 'like', "%{$search}%");
        }

        if ($request->has('subject') && $request->subject != '') {
            $query->where('subject_id', $request->subject);
        }

        if ($request->has('class_level') && $request->class_level != '') {
            $query->where('class_level', $request->class_level);
        }

        if ($request->has('major') && $request->major != '') {
            $query->where('major', $request->major);
        }

        $questions = $query->paginate(10)->withQueryString();
        $subjects = Subject::all();
        $classLevels = ['X', 'XI', 'XII'];
        $majors = ['IPA', 'IPS', 'Bahasa', 'Umum'];

        return Inertia::render('Questions/Index', [
            'questions' => $questions,
            'subjects' => $subjects,
            'classLevels' => $classLevels,
            'majors' => $majors,
            'filters' => $request->only(['search', 'subject', 'class_level', 'major'])
        ]);
    }

    public function create()
    {
        $subjects = Subject::all();
        $classLevels = ['X', 'XI', 'XII'];
        $majors = ['IPA', 'IPS', 'Bahasa', 'Umum'];
        
        return Inertia::render('Questions/Create', [
            'subjects' => $subjects,
            'classLevels' => $classLevels,
            'majors' => $majors,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'option_e' => 'nullable|string',
            'answer_key' => 'required|in:A,B,C,D,E',
            'class_level' => 'required|in:X,XI,XII',
            'major' => 'required|in:IPA,IPS,Bahasa,Umum',
            'explanation' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        Question::create($validated);

        return redirect()->route('questions.index')
            ->with('success', 'Soal berhasil ditambahkan');
    }

    public function edit(Question $question)
    {
        $subjects = Subject::all();
        $classLevels = ['X', 'XI', 'XII'];
        $majors = ['IPA', 'IPS', 'Bahasa', 'Umum'];
        
        return Inertia::render('Questions/Edit', [
            'question' => $question->load('subject'),
            'subjects' => $subjects,
            'classLevels' => $classLevels,
            'majors' => $majors,
        ]);
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'option_e' => 'nullable|string',
            'answer_key' => 'required|in:A,B,C,D,E',
            'class_level' => 'required|in:X,XI,XII',
            'major' => 'required|in:IPA,IPS,Bahasa,Umum',
            'explanation' => 'nullable|string',
        ]);

        $question->update($validated);

        return redirect()->route('questions.index')
            ->with('success', 'Soal berhasil diperbarui');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        
        return redirect()->route('questions.index')
            ->with('success', 'Soal berhasil dihapus');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            $import = new QuestionsImport;
            Excel::import($import, $request->file('file'));
            
            $imported = $import->getImportedCount();
            $skipped = $import->getSkippedCount();
            
            $message = "Berhasil mengimport {$imported} soal.";
            if ($skipped > 0) {
                $message .= " {$skipped} soal dilewati.";
            }
            
            return redirect()->route('questions.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            Log::error('Import error: ' . $e->getMessage());
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = ['kode_mapel', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e', 'kunci_jawaban', 'kelas', 'jurusan', 'pembahasan'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }
        
        $examples = [
            ['MTK', 'Berapakah hasil dari 2 + 2?', '3', '4', '5', '6', '', 'B', 'X', 'IPA', '2 + 2 = 4'],
            ['MTK', 'Berapakah hasil dari 3 × 3?', '6', '9', '12', '15', '', 'B', 'XI', 'IPS', '3 × 3 = 9'],
            ['BIN', 'Sinonim kata "cantik"?', 'Indah', 'Jelek', 'Buruk', 'Rusak', 'Elok', 'E', 'XII', 'Bahasa', 'Cantik bersinonim dengan indah dan elok'],
        ];
        
        $row = 2;
        foreach ($examples as $example) {
            $col = 'A';
            foreach ($example as $value) {
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }
        
        $headerStyle = $sheet->getStyle('A1:K1');
        $headerStyle->getFont()->setBold(true);
        $headerStyle->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $headerStyle->getFill()->getStartColor()->setARGB('FF4472C4');
        $headerStyle->getFont()->getColor()->setARGB('FFFFFFFF');
        
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $fileName = 'template_soal_cbt.xlsx';
        $tempPath = storage_path('app/public/' . $fileName);
        
        if (!file_exists(storage_path('app/public'))) {
            mkdir(storage_path('app/public'), 0755, true);
        }
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($tempPath);
        
        return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required_without_all:subject_id,delete_all|array',
            'ids.*' => 'exists:questions,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'delete_all' => 'nullable|boolean',
        ]);

        $count = 0;

        if ($request->boolean('delete_all')) {
            $count = Question::count();
            Question::truncate();
            return redirect()->route('questions.index')
                ->with('success', "Semua soal ({$count} soal) berhasil dihapus!");
        }

        if ($request->has('subject_id') && $request->subject_id) {
            $count = Question::where('subject_id', $request->subject_id)->delete();
            $subject = Subject::find($request->subject_id);
            return redirect()->route('questions.index')
                ->with('success', "{$count} soal dari mata pelajaran {$subject->name} berhasil dihapus!");
        }

        if ($request->has('ids') && count($request->ids) > 0) {
            $count = Question::whereIn('id', $request->ids)->delete();
            return redirect()->route('questions.index')
                ->with('success', "{$count} soal berhasil dihapus!");
        }

        return back()->with('error', 'Tidak ada soal yang dipilih.');
    }
}