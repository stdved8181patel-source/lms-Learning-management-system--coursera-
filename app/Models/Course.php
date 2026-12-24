<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'instructor_id', 'category_id', 'title', 'slug', 
        'description', 'price', 'image', 'status'
    ];

    public function instructor() {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function sections() {
        return $this->hasMany(Section::class)->orderBy('order');
    }

    public function enrollments() {
        return $this->hasMany(Enrollment::class);
    }

    public function quizzes() {
        return $this->hasMany(Quiz::class);
    }

    public function certificates() {
        return $this->hasMany(Certificate::class);
    }
}
