<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Subject;
use App\Models\Question;
use App\Models\ExamResult;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $query = Exam::with(['subject', 'questions'])->latest();

        // Pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        // Filter subject
        if ($request->has('subject') && $request->subject != '') {
            $query->where('subject_id', $request->subject);
        }

        // Filter status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $exams = $query->paginate(10)->withQueryString();
        $subjects = Subject::all();

        return Inertia::render('Exams/Index', [
            'exams' => $exams,
            'subjects' => $subjects,
            'filters' => $request->only(['search', 'subject', 'status'])
        ]);
    }

    public function create()
    {
        $subjects = Subject::all();
        
        return Inertia::render('Exams/Create', [
            'subjects' => $subjects
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject_id' => 'required|exists:subjects,id',
            'class_level' => 'required|in:X,XI,XII', 
            'major' => 'required|in:IPA,IPS,Bahasa,Umum',
            'duration' => 'required|integer|min:1',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'passing_score' => 'required|integer|min:0|max:100',
            'show_score' => 'boolean',
            'randomize_questions' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['show_score'] = $request->boolean('show_score', true);
        $validated['randomize_questions'] = $request->boolean('randomize_questions', false);
        $validated['is_active'] = $request->boolean('is_active', true);

        $exam = Exam::create($validated);

        return redirect()->route('exams.edit', $exam->id)
            ->with('success', 'Ujian berhasil dibuat. Sekarang pilih soal untuk ujian ini.');
    }

    public function edit(Exam $exam)
{
    $exam->load(['subject', 'questions' => function($q) {
        $q->with('subject')->orderBy('exam_question.order_number');
    }]);
    
    $subjects = Subject::all();
    
    // Filter soal yang sesuai dengan Kelas & Jurusan ujian
    $availableQuestions = Question::where('subject_id', $exam->subject_id)
        ->where(function($query) use ($exam) {
            // Soal yang sesuai dengan kelas & jurusan ujian
            $query->where('class_level', $exam->class_level)
                  ->where('major', $exam->major);
        })
        ->orWhere(function($query) use ($exam) {
            // ATAU soal dengan jurusan Umum (bisa diakses semua)
            $query->where('subject_id', $exam->subject_id)
                  ->where('major', 'Umum');
        })
        ->orWhere(function($query) use ($exam) {
            // ATAU soal yang class_level-nya null (backward compatibility)
            $query->where('subject_id', $exam->subject_id)
                  ->whereNull('class_level');
        })
        ->with('subject')
        ->get();

    return Inertia::render('Exams/Edit', [
        'exam' => $exam,
        'subjects' => $subjects,
        'availableQuestions' => $availableQuestions
    ]);
}

    public function update(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject_id' => 'required|exists:subjects,id',
            'class_level' => 'required|in:X,XI,XII', 
            'major' => 'required|in:IPA,IPS,Bahasa,Umum',
            'duration' => 'required|integer|min:1',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'passing_score' => 'required|integer|min:0|max:100',
            'show_score' => 'boolean',
            'randomize_questions' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['show_score'] = $request->boolean('show_score', true);
        $validated['randomize_questions'] = $request->boolean('randomize_questions', false);
        $validated['is_active'] = $request->boolean('is_active', true);

        $exam->update($validated);

        return redirect()->route('exams.index')
            ->with('success', 'Ujian berhasil diperbarui');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        
        return redirect()->route('exams.index')
            ->with('success', 'Ujian berhasil dihapus');
    }

    public function addQuestions(Request $request, Exam $exam)
{
    $request->validate([
        'question_ids' => 'required|array',
        'question_ids.*' => 'exists:questions,id'
    ]);

    // Validasi: Soal harus sesuai dengan kelas & jurusan ujian (atau Umum)
    $validQuestions = Question::whereIn('id', $request->question_ids)
        ->where(function($query) use ($exam) {
            $query->where(function($q) use ($exam) {
                $q->where('class_level', $exam->class_level)
                  ->where('major', $exam->major);
            })
            ->orWhere('major', 'Umum')
            ->orWhereNull('class_level');
        })
        ->pluck('id')
        ->toArray();
    
    $invalidCount = count($request->question_ids) - count($validQuestions);
    
    if ($request->boolean('replace', false)) {
        $exam->questions()->detach();
    }

    $currentCount = $exam->questions()->count();
    
    foreach ($validQuestions as $index => $questionId) {
        $exam->questions()->attach($questionId, [
            'order_number' => $currentCount + $index + 1
        ]);
    }
    
    $message = count($validQuestions) . ' soal berhasil ditambahkan.';
    if ($invalidCount > 0) {
        $message .= " {$invalidCount} soal tidak sesuai dengan kelas/jurusan ujian.";
    }

    return back()->with('success', $message);
}

    public function removeQuestion(Exam $exam, Question $question)
    {
        $exam->questions()->detach($question->id);
        
        $questions = $exam->questions()->orderBy('exam_question.order_number')->get();
        foreach ($questions as $index => $q) {
            $exam->questions()->updateExistingPivot($q->id, [
                'order_number' => $index + 1
            ]);
        }

        return back()->with('success', 'Soal dihapus dari ujian');
    }

    public function reorderQuestions(Request $request, Exam $exam)
    {
        $request->validate([
            'questions' => 'required|array',
            'questions.*.id' => 'required|exists:questions,id',
            'questions.*.order' => 'required|integer'
        ]);

        foreach ($request->questions as $item) {
            $exam->questions()->updateExistingPivot($item['id'], [
                'order_number' => $item['order']
            ]);
        }

        return back()->with('success', 'Urutan soal berhasil diperbarui');
    }
    
    public function report(Request $request, Exam $exam = null)
    {
        $exams = Exam::with('subject')->latest()->get();
        $selectedExam = $exam ?? $exams->first();
        
        $results = collect();
        $stats = null;
        
        if ($selectedExam) {
            $query = ExamResult::with(['user', 'exam.subject'])
                ->where('exam_id', $selectedExam->id)
                ->where('is_completed', true);
            
            if ($request->has('class') && $request->class != '') {
                $query->whereHas('user', function($q) use ($request) {
                    $q->where('class', $request->class);
                });
            }
            
            $results = $query->latest('submitted_at')->get();
            
            $stats = [
                'totalStudents' => $results->count(),
                'averageScore' => round($results->avg('score') ?? 0, 2),
                'highestScore' => $results->max('score') ?? 0,
                'lowestScore' => $results->min('score') ?? 0,
                'passedCount' => $results->filter(fn($r) => $r->score >= $selectedExam->passing_score)->count(),
                'failedCount' => $results->filter(fn($r) => $r->score < $selectedExam->passing_score)->count(),
            ];
            
            $selectedExam->load('subject');
        }
        
        $classes = \App\Models\User::where('role', 'student')
            ->whereNotNull('class')
            ->distinct()
            ->pluck('class')
            ->filter();
        
        return Inertia::render('Exams/Report', [
            'exams' => $exams,
            'selectedExam' => $selectedExam,
            'results' => $results,
            'stats' => $stats,
            'classes' => $classes,
            'filters' => $request->only(['class'])
        ]);
    }
}