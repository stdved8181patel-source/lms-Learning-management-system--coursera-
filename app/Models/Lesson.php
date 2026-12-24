<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['section_id', 'title', 'slug', 'content', 'video_url', 'video_path', 'order'];

    public function section() {
        return $this->belongsTo(Section::class);
    }

    public function progresses() {
        return $this->hasMany(LessonProgress::class);
    }
}
