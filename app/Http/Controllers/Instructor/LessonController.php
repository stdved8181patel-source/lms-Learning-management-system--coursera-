<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Section;
use App\Models\Lesson;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function index(Section $section)
    {
        $this->authorizeOwner($section->course);
        $lessons = $section->lessons()->orderBy('order')->get();
        return view('instructor.lessons.index', compact('section', 'lessons'));
    }

    public function create(Section $section)
    {
        $this->authorizeOwner($section->course);
        return view('instructor.lessons.create', compact('section'));
    }

    public function store(Request $request, Section $section)
    {
        $this->authorizeOwner($section->course);

        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'nullable|string',
            'video_type'  => 'nullable|in:url,upload',
            'video_url'   => 'nullable|url|required_if:video_type,url',
            'video_file'  => 'nullable|file|mimetypes:video/mp4,video/webm,video/ogg|max:512000|required_if:video_type,upload',
        ]);

        $order = $section->lessons()->max('order') + 1;

        $videoUrl  = null;
        $videoPath = null;

        if ($request->video_type === 'url') {
            $videoUrl = $request->video_url;
        } elseif ($request->video_type === 'upload' && $request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('lessons/videos', 'public');
        }

        Lesson::create([
            'section_id' => $section->id,
            'title'      => $request->title,
            'slug'       => Str::slug($request->title) . '-' . time(),
            'content'    => $request->content,
            'video_url'  => $videoUrl,
            'video_path' => $videoPath,
            'order'      => $order,
        ]);

        return redirect()->route('instructor.sections.lessons.index', $section)->with('success', 'Lesson added successfully.');
    }

    public function edit(Section $section, Lesson $lesson)
    {
        $this->authorizeOwner($section->course);
        return view('instructor.lessons.edit', compact('section', 'lesson'));
    }

    public function update(Request $request, Section $section, Lesson $lesson)
    {
        $this->authorizeOwner($section->course);

        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'nullable|string',
            'video_type'  => 'nullable|in:url,upload',
            'video_url'   => 'nullable|url|required_if:video_type,url',
            'video_file'  => 'nullable|file|mimetypes:video/mp4,video/webm,video/ogg|max:512000',
        ]);

        $data = [
            'title'   => $request->title,
            'content' => $request->content,
        ];

        if ($request->video_type === 'url') {
            // Delete old uploaded video if switching to URL
            if ($lesson->video_path) {
                Storage::disk('public')->delete($lesson->video_path);
            }
            $data['video_url']  = $request->video_url;
            $data['video_path'] = null;
        } elseif ($request->video_type === 'upload') {
            if ($request->hasFile('video_file')) {
                // Delete old uploaded video
                if ($lesson->video_path) {
                    Storage::disk('public')->delete($lesson->video_path);
                }
                $data['video_path'] = $request->file('video_file')->store('lessons/videos', 'public');
                $data['video_url']  = null;
            }
            // If no new file uploaded, keep existing video_path as-is
        } else {
            // None selected — clear both
            if ($lesson->video_path) {
                Storage::disk('public')->delete($lesson->video_path);
            }
            $data['video_url']  = null;
            $data['video_path'] = null;
        }

        $lesson->update($data);

        return redirect()->route('instructor.sections.lessons.index', $section)->with('success', 'Lesson updated successfully.');
    }

    public function destroy(Section $section, Lesson $lesson)
    {
        $this->authorizeOwner($section->course);
        if ($lesson->video_path) {
            Storage::disk('public')->delete($lesson->video_path);
        }
        $lesson->delete();
        return redirect()->route('instructor.sections.lessons.index', $section)->with('success', 'Lesson deleted successfully.');
    }

    protected function authorizeOwner($course)
    {
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }
    }
}
