<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * StudentController
 * 
 * Full CRUD operations for managing students.
 * Admin can Add, Edit, Delete, and View student records.
 */
class StudentController extends Controller
{
    /**
     * Display a listing of all students with search and pagination.
     */
    public function index(Request $request)
    {
        // Build query with search functionality
        $query = Student::with('user');

        // Search by name, email, roll number, or class
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('roll_number', 'like', "%{$search}%")
                  ->orWhere('class', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Paginate results (10 per page)
        $students = $query->latest()->paginate(10)->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('admin.students.create');
    }

    /**
     * Store a newly created student in the database.
     */
    public function store(Request $request)
    {
        // Validate form input
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:8|confirmed',
            'roll_number'   => 'required|string|unique:students,roll_number',
            'class'         => 'required|string|max:50',
            'section'       => 'nullable|string|max:10',
            'phone'         => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender'        => 'nullable|in:male,female,other',
            'address'       => 'nullable|string|max:500',
        ]);

        // Create the user account first (with 'student' role)
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'student',
        ]);

        // Create the student profile linked to the user
        Student::create([
            'user_id'       => $user->id,
            'roll_number'   => $request->roll_number,
            'class'         => $request->class,
            'section'       => $request->section,
            'phone'         => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender'        => $request->gender,
            'address'       => $request->address,
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student created successfully!');
    }

    /**
     * Display the specified student's details.
     */
    public function show(Student $student)
    {
        $student->load('user', 'attendances.subject');
        return view('admin.students.show', compact('student'));
    }

    /**
     * Show the form for editing a student.
     */
    public function edit(Student $student)
    {
        $student->load('user');
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update the specified student in the database.
     */
    public function update(Request $request, Student $student)
    {
        // Validate (email unique except for the current user)
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $student->user_id,
            'roll_number'   => 'required|string|unique:students,roll_number,' . $student->id,
            'class'         => 'required|string|max:50',
            'section'       => 'nullable|string|max:10',
            'phone'         => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender'        => 'nullable|in:male,female,other',
            'address'       => 'nullable|string|max:500',
        ]);

        // Update the user details
        $student->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // Update password only if provided
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $student->user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        // Update student profile
        $student->update([
            'roll_number'   => $request->roll_number,
            'class'         => $request->class,
            'section'       => $request->section,
            'phone'         => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender'        => $request->gender,
            'address'       => $request->address,
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified student from the database.
     * Also deletes the associated user account.
     */
    public function destroy(Student $student)
    {
        // Delete user (student profile will be cascade-deleted)
        $student->user->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
