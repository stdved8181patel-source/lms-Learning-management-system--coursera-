<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Section;

class SectionController extends Controller
{
    public function index(Course $course)
    {
        $this->authorizeOwner($course);
        $sections = $course->sections()->with('lessons')->get();
        return view('instructor.courses.sections.index', compact('course', 'sections'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeOwner($course);

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $order = $course->sections()->max('order') + 1;

        $course->sections()->create([
            'title' => $request->title,
            'order' => $order,
        ]);

        return redirect()->route('instructor.courses.sections.index', $course)->with('success', 'Section added successfully.');
    }

    public function update(Request $request, Course $course, Section $section)
    {
        $this->authorizeOwner($course);
        
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $section->update([
            'title' => $request->title,
        ]);

        return redirect()->route('instructor.courses.sections.index', $course)->with('success', 'Section updated successfully.');
    }

    public function destroy(Course $course, Section $section)
    {
        $this->authorizeOwner($course);
        $section->delete();
        return redirect()->route('instructor.courses.sections.index', $course)->with('success', 'Section deleted successfully.');
    }

    protected function authorizeOwner(Course $course)
    {
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }
    }
}
