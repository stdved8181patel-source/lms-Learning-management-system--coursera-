<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Subject Model
 * 
 * Represents a subject/course in the system.
 * A subject can have many attendance records.
 */
class Subject extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'code',
    ];

    /**
     * Subject has many Attendance records.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
