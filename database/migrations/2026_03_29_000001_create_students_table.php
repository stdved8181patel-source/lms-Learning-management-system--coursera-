<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration to create the students table.
 * Each student belongs to a user (one-to-one relationship).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Links to users table
            $table->string('roll_number')->unique();    // Unique roll number
            $table->string('class');                     // Class/grade of the student
            $table->string('section')->nullable();       // Section (A, B, C, etc.)
            $table->string('phone')->nullable();         // Contact phone
            $table->date('date_of_birth')->nullable();   // Date of birth
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->text('address')->nullable();         // Address
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
