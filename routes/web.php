<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\Student\ExamController as StudentExamController;

// Public routes
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
});

// Dashboard route
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, '11destroy'])->name('profile.destroy');
    
    // Student Management (Admin)
    Route::resource('students', StudentController::class);
    Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
    
    // Question Management (Admin)
    Route::resource('questions', QuestionController::class);
    Route::post('questions/import', [QuestionController::class, 'import'])->name('questions.import');
    Route::get('questions/template/download', [QuestionController::class, 'downloadTemplate'])->name('questions.template.download');
    Route::post('questions/bulk-delete', [QuestionController::class, 'bulkDelete'])->name('questions.bulk-delete');
    
    // Exam Management (Admin)
    // Laporan Nilai - HARUS DI ATAS RESOURCE
    Route::get('exams/report', [ExamController::class, 'report'])->name('exams.report.default');
    Route::get('exams/{exam}/report', [ExamController::class, 'report'])->name('exams.report');
    
    // Resource routes
    Route::resource('exams', ExamController::class);
    Route::post('exams/{exam}/questions', [ExamController::class, 'addQuestions'])->name('exams.questions.add');
    Route::delete('exams/{exam}/questions/{question}', [ExamController::class, 'removeQuestion'])->name('exams.questions.remove');
    Route::post('exams/{exam}/questions/reorder', [ExamController::class, 'reorderQuestions'])->name('exams.questions.reorder');
    
    // Student Exam Routes
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/exams', [StudentExamController::class, 'index'])->name('exams.index');
        Route::get('/exams/{exam}', [StudentExamController::class, 'show'])->name('exams.show');
        Route::get('/exams/{exam}/start', [StudentExamController::class, 'start'])->name('exams.start');
        Route::post('/exams/{exam}/submit', [StudentExamController::class, 'submit'])->name('exams.submit');
        Route::get('/exams/{exam}/result', [StudentExamController::class, 'result'])->name('exams.result');
        Route::post('/results/{result}/answer', [StudentExamController::class, 'saveAnswer'])->name('results.saveAnswer');
        Route::get('/history', [StudentExamController::class, 'history'])->name('history');
    });
    
    // Placeholder routes
    Route::get('/my-exams', function () {
        return Inertia::render('UnderConstruction', ['title' => 'Ujian Saya']);
    })->name('student.exams');
    
    Route::get('/my-scores', function () {
        return Inertia::render('UnderConstruction', ['title' => 'Riwayat Nilai']);
    })->name('student.scores');
    
});

require __DIR__.'/auth.php';