<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\User;
use App\Models\Exam;
use App\Models\Question;
use App\Models\ExamResult;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->role === 'admin') {
            // Hitung rata-rata nilai dari semua ujian yang sudah selesai
            $averageScore = ExamResult::where('is_completed', true)->avg('score') ?? 0;
            
            return Inertia::render('Dashboard', [
                'stats' => [
                    'totalStudents' => User::where('role', 'student')->count(),
                    'totalQuestions' => Question::count(),
                    'activeExams' => Exam::where('is_active', true)->count(),
                    'averageScore' => round($averageScore, 2),
                ],
                'recentExams' => Exam::with('subject')->latest()->take(5)->get(),
                'recentStudents' => User::where('role', 'student')
                                        ->latest()
                                        ->take(5)
                                        ->get(['id', 'name', 'nisn', 'class', 'created_at'])
            ]);
        } else {
            // Data untuk Siswa
            // HANYA HITUNG DARI UJIAN YANG show_score = true
            $userResults = ExamResult::where('user_id', $user->id)
                ->where('is_completed', true)
                ->whereHas('exam', function($q) {
                    $q->where('show_score', true);
                });
            
            $examsTaken = $userResults->count();
            $averageScore = round($userResults->avg('score') ?? 0, 2);
            $highestScore = $userResults->max('score') ?? 0;
            
            // Total ujian yang pernah diikuti (termasuk yang nilainya disembunyikan)
            $totalExamsTaken = ExamResult::where('user_id', $user->id)
                ->where('is_completed', true)
                ->count();
            
            // Ujian mendatang - HANYA yang sesuai dengan kelas & jurusan siswa
            $upcomingExams = Exam::with('subject')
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
                ->whereDoesntHave('results', function($q) use ($user) {
                    $q->where('user_id', $user->id)->where('is_completed', true);
                })
                ->take(5)
                ->get();
            
            return Inertia::render('Dashboard', [
                'stats' => [
                    'examsTaken' => $totalExamsTaken,
                    'averageScore' => $averageScore,
                    'highestScore' => $highestScore,
                ],
                'upcomingExams' => $upcomingExams,
                'completedExams' => []
            ]);
        }
    }
}