<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration to create the attendances table.
 * Tracks attendance for each student per subject with date, time, and status.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade'); // Links to students
            $table->foreignId('subject_id')->constrained()->onDelete('cascade'); // Links to subjects
            $table->date('date');                                                 // Attendance date
            $table->time('time')->nullable();                                     // Attendance time
            $table->enum('status', ['present', 'absent'])->default('present');    // Present or Absent
            $table->timestamps();

            // Prevent duplicate attendance entries
            $table->unique(['student_id', 'subject_id', 'date'], 'unique_attendance');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
