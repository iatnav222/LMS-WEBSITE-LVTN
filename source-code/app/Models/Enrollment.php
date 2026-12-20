<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory;

    protected $table = 'enrollments';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'course_id',
        'enrolled_at',
        'completed_at',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Compute progress percentage for this enrollment
     */
    public function getProgressPercentageAttribute(): int
    {
        $totalLessons = Lesson::whereHas('chapter', function ($q) {
            $q->where('course_id', $this->course_id);
        })->count();

        if ($totalLessons === 0) {
            return 0;
        }

        $completedLessons = LessonProgress::where('user_id', $this->user_id)
            ->where('is_completed', true)
            ->whereHas('lesson.chapter', function ($q) {
                $q->where('course_id', $this->course_id);
            })->count();

        return min(100, (int) round(($completedLessons / $totalLessons) * 100));
    }

    /**
     * Get completed lessons count
     */
    public function getCompletedLessonsCountAttribute(): int
    {
        return LessonProgress::where('user_id', $this->user_id)
            ->where('is_completed', true)
            ->whereHas('lesson.chapter', function ($q) {
                $q->where('course_id', $this->course_id);
            })->count();
    }
}
