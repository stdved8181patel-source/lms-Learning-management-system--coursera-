<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Attendance Model
 * 
 * Tracks attendance for each student per subject.
 * Belongs to both Student and Subject models.
 */
class Attendance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_id',
        'subject_id',
        'date',
        'time',
        'status',
    ];

    /**
     * Cast date fields properly.
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Attendance belongs to a Student.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Attendance belongs to a Subject.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
