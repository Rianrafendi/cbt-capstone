<?php

namespace App\Http\Controllers\Student;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Question;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    // Halaman daftar ujian yang tersedia untuk siswa
    public function index()
    {
        $user = Auth::user();
        
        // Ujian yang sedang berlangsung atau akan datang
        // HANYA ujian yang sesuai dengan kelas & jurusan siswa
        $availableExams = Exam::with(['subject', 'questions'])
            ->where('is_active', true)
            ->where('end_time', '>=', now())
            ->where(function($query) use ($user) {
                // Ujian yang sesuai dengan kelas & jurusan siswa
                $query->where(function($q) use ($user) {
                    $q->where('class_level', $user->class)
                      ->where('major', $user->major);
                })
                // ATAU ujian untuk Umum (bisa diakses semua)
                ->orWhere('major', 'Umum')
                // ATAU ujian yang class_level-nya null (backward compatibility)
                ->orWhereNull('class_level');
            })
            ->get()
            ->map(function ($exam) use ($user) {
                $result = ExamResult::where('exam_id', $exam->id)
                    ->where('user_id', $user->id)
                    ->first();
                
                $exam->is_completed = $result && $result->is_completed;
                $exam->score = $result ? $result->score : null;
                $exam->can_access = $exam->start_time <= now();
                
                return $exam;
            });
        
        // Ujian yang sudah selesai (riwayat)
        $completedExams = ExamResult::with(['exam.subject'])
            ->where('user_id', $user->id)
            ->where('is_completed', true)
            ->latest('submitted_at')
            ->get();
        
        return Inertia::render('Student/Exams/Index', [
            'availableExams' => $availableExams,
            'completedExams' => $completedExams,
        ]);
    }
    
    // Halaman konfirmasi sebelum mulai ujian
    public function show(Exam $exam)
    {
        $user = Auth::user();
        
        // Cek apakah ujian bisa diakses
        if (!$exam->is_active) {
            return redirect()->route('student.exams.index')
                ->with('error', 'Ujian tidak aktif.');
        }
        
        if (now() < $exam->start_time) {
            return redirect()->route('student.exams.index')
                ->with('error', 'Ujian belum dimulai.');
        }
        
        if (now() > $exam->end_time) {
            return redirect()->route('student.exams.index')
                ->with('error', 'Ujian sudah berakhir.');
        }
        
        // Cek apakah ujian sesuai dengan kelas & jurusan siswa
        if ($exam->class_level && $exam->major && $exam->major !== 'Umum') {
            if ($exam->class_level !== $user->class || $exam->major !== $user->major) {
                return redirect()->route('student.exams.index')
                    ->with('error', 'Ujian ini tidak tersedia untuk kelas/jurusan Anda.');
            }
        }
        
        // Cek apakah sudah pernah mengerjakan
        $existingResult = ExamResult::where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->where('is_completed', true)
            ->first();
        
        if ($existingResult) {
            return redirect()->route('student.exams.result', $exam->id)
                ->with('info', 'Anda sudah menyelesaikan ujian ini.');
        }
        
        $exam->load(['subject', 'questions']);
        
        return Inertia::render('Student/Exams/Confirmation', [
            'exam' => $exam,
            'totalQuestions' => $exam->questions->count(),
        ]);
    }
    
    // Halaman pengerjaan ujian
    public function start(Exam $exam)
    {
        $user = Auth::user();
        
        // Cek apakah ujian sesuai dengan kelas & jurusan siswa
        if ($exam->class_level && $exam->major && $exam->major !== 'Umum') {
            if ($exam->class_level !== $user->class || $exam->major !== $user->major) {
                return redirect()->route('student.exams.index')
                    ->with('error', 'Ujian ini tidak tersedia untuk kelas/jurusan Anda.');
            }
        }
        
        if (!$exam->isAvailable()) {
            return redirect()->route('student.exams.index')
                ->with('error', 'Ujian tidak dapat diakses.');
        }
        
        $result = ExamResult::firstOrCreate(
            [
                'exam_id' => $exam->id,
                'user_id' => $user->id,
            ],
            [
                'started_at' => now(),
                'is_completed' => false,
            ]
        );
        
        if ($result->is_completed) {
            return redirect()->route('student.exams.result', $exam->id);
        }
        
        // AMBIL SOAL DENGAN URUTAN YANG BENAR
        $questions = $exam->questions()
            ->with('subject')
            ->orderBy('exam_question.order_number')
            ->get();
        
        // Acak soal jika diperlukan
        if ($exam->randomize_questions) {
            $questions = $questions->shuffle();
        }
        
        // Format soal (sembunyikan kunci jawaban)
        $formattedQuestions = $questions->map(function ($question) {
            return [
                'id' => $question->id,
                'question' => $question->question,
                'option_a' => $question->option_a,
                'option_b' => $question->option_b,
                'option_c' => $question->option_c,
                'option_d' => $question->option_d,
                'option_e' => $question->option_e,
            ];
        })->values();
        
        $savedAnswers = $result->answers ?? [];
        
        return Inertia::render('Student/Exams/Take', [
            'exam' => [
                'id' => $exam->id,
                'title' => $exam->title,
                'duration' => $exam->duration,
                'end_time' => $exam->end_time,
            ],
            'questions' => $formattedQuestions,
            'resultId' => $result->id,
            'savedAnswers' => $savedAnswers,
            'timeRemaining' => (int) now()->diffInSeconds($exam->end_time, false),
        ]);
    }
    
    // Simpan jawaban (AJAX)
    public function saveAnswer(Request $request, $result)
    {
        $result = ExamResult::findOrFail($result);
    
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer' => 'nullable|string|in:A,B,C,D,E',
        ]);
    
        $answers = $result->answers ?? [];
        $answers[$request->question_id] = $request->answer;
    
        $result->update(['answers' => $answers]);
    
        return back();
    }
    
    // Submit ujian
    public function submit(Request $request, Exam $exam)
    {
        $user = Auth::user();
        
        $result = ExamResult::where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        // Hitung nilai
        $questions = $exam->questions()->get();
        $answers = $result->answers ?? [];
        
        $correct = 0;
        foreach ($questions as $question) {
            if (isset($answers[$question->id]) && $answers[$question->id] === $question->answer_key) {
                $correct++;
            }
        }
        
        $totalQuestions = $questions->count();
        $score = $totalQuestions > 0 ? round(($correct / $totalQuestions) * 100, 2) : 0;
        
        $result->update([
            'score' => $score,
            'correct_answers' => $correct,
            'total_questions' => $totalQuestions,
            'submitted_at' => now(),
            'is_completed' => true,
        ]);
        
        return redirect()->route('student.exams.result', $exam->id)
            ->with('success', 'Ujian berhasil diselesaikan!');
    }
    
    // Halaman hasil ujian
    public function result(Exam $exam)
    {
        $user = Auth::user();
        
        $result = ExamResult::with(['exam.subject'])
            ->where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->where('is_completed', true)
            ->firstOrFail();
        
        $showScore = $exam->show_score;
        $passed = $result->score >= $exam->passing_score;
        
        return Inertia::render('Student/Exams/Result', [
            'result' => $result,
            'exam' => $exam,
            'showScore' => $showScore,
            'passed' => $passed,
        ]);
    }
    
    // Halaman riwayat nilai
    public function history(Request $request)
    {
        $user = Auth::user();
        
        // Query hasil ujian
        $query = ExamResult::with(['exam.subject'])
            ->where('user_id', $user->id)
            ->where('is_completed', true)
            ->latest('submitted_at');
        
        // Filter mata pelajaran
        if ($request->has('subject') && $request->subject != '') {
            $query->whereHas('exam', function($q) use ($request) {
                $q->where('subject_id', $request->subject);
            });
        }
        
        $results = $query->paginate(10)->withQueryString();
        
        // Statistik - HANYA HITUNG DARI UJIAN YANG show_score = true
        $visibleResults = $results->filter(fn($r) => $r->exam->show_score);
        
        $stats = [
            'totalExams' => $results->total(),
            'averageScore' => round($visibleResults->avg('score') ?? 0, 2),
            'highestScore' => $visibleResults->max('score') ?? 0,
            'lowestScore' => $visibleResults->min('score') ?? 0,
            'passedCount' => $visibleResults->filter(fn($r) => $r->score >= $r->exam->passing_score)->count(),
            'failedCount' => $visibleResults->filter(fn($r) => $r->score < $r->exam->passing_score)->count(),
        ];
        
        // Data untuk grafik (10 ujian terakhir) - Hanya yang show_score = true
        $chartData = ExamResult::with('exam.subject')
            ->where('user_id', $user->id)
            ->where('is_completed', true)
            ->whereHas('exam', fn($q) => $q->where('show_score', true))
            ->latest('submitted_at')
            ->take(10)
            ->get()
            ->map(function($result) {
                return [
                    'exam_title' => $result->exam->title,
                    'subject' => $result->exam->subject->name ?? 'Umum',
                    'score' => $result->score,
                    'passed' => $result->score >= $result->exam->passing_score,
                    'date' => $result->submitted_at->format('d M Y'),
                    'showScore' => $result->exam->show_score,
                ];
            })
            ->reverse()
            ->values();
        
        // Daftar mata pelajaran untuk filter
        $subjects = \App\Models\Subject::whereIn('id', function($query) use ($user) {
            $query->select('exams.subject_id')
                ->from('exams')
                ->join('exam_results', 'exams.id', '=', 'exam_results.exam_id')
                ->where('exam_results.user_id', $user->id)
                ->where('exam_results.is_completed', true)
                ->whereNotNull('exams.subject_id');
        })->get();
        
        return Inertia::render('Student/History/Index', [
            'results' => $results,
            'stats' => $stats,
            'chartData' => $chartData,
            'subjects' => $subjects,
            'filters' => $request->only(['subject'])
        ]);
    }
}