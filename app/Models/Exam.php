<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'subject_id',
        'class_level',
        'major',
        'duration',
        'start_time',
        'end_time',
        'passing_score',
        'show_score',
        'randomize_questions',
        'is_active',
        'created_by'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'show_score' => 'boolean',
        'randomize_questions' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'exam_question')
                    ->withPivot('order_number')
                    ->orderBy('order_number');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function results()
    {
        return $this->hasMany(ExamResult::class);
    }

    // Scope untuk ujian aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope untuk ujian yang sedang berlangsung
    public function scopeOngoing($query)
    {
        $now = now();
        return $query->where('start_time', '<=', $now)
                     ->where('end_time', '>=', $now)
                     ->where('is_active', true);
    }

    // Cek apakah ujian bisa dikerjakan
    public function isAvailable()
    {
        $now = now();
        return $this->is_active && 
               $this->start_time <= $now && 
               $this->end_time >= $now;
    }
}