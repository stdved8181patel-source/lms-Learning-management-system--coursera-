<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Student Model
 * 
 * Represents a student profile linked to a User.
 * Each student belongs to a user and can have many attendance records.
 */
class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'roll_number',
        'class',
        'section',
        'phone',
        'date_of_birth',
        'gender',
        'address',
    ];

    /**
     * Student belongs to a User (one-to-one inverse).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Student has many Attendance records.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
