<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\Section;
use App\Models\Lesson;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class LmsSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@lms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $instructor = User::create([
            'name' => 'John Instructor',
            'email' => 'instructor@lms.com',
            'password' => Hash::make('password'),
            'role' => 'instructor',
            'status' => 'active',
            'bio' => 'Experienced Web Developer and Teacher.',
        ]);

        $student = User::create([
            'name' => 'Alice Student',
            'email' => 'student@lms.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'status' => 'active',
        ]);

        // Categories
        $webDev = Category::create(['name' => 'Web Development', 'slug' => 'web-development']);
        $design = Category::create(['name' => 'Design', 'slug' => 'design']);
        $business = Category::create(['name' => 'Business', 'slug' => 'business']);

        // Course 1
        $laravelCourse = Course::create([
            'instructor_id' => $instructor->id,
            'category_id' => $webDev->id,
            'title' => 'Mastering Laravel 12',
            'slug' => 'mastering-laravel-12',
            'description' => 'Learn the latest features of Laravel 12 and build powerful web applications. This course covers everything from routing to advanced Eloquent patterns.',
            'price' => 49.99,
            'status' => 'published',
        ]);

        $section1 = Section::create(['course_id' => $laravelCourse->id, 'title' => 'Getting Started', 'order' => 1]);
        Lesson::create([
            'section_id' => $section1->id,
            'title' => 'Introduction to Laravel 12',
            'slug' => 'intro-to-laravel-12',
            'content' => 'Laravel 12 is here with amazing new features...',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'order' => 1
        ]);
        Lesson::create([
            'section_id' => $section1->id,
            'title' => 'Installation & Setup',
            'slug' => 'installation-and-setup',
            'content' => 'To install Laravel 12, run composer create-project...',
            'order' => 2
        ]);

        $section2 = Section::create(['course_id' => $laravelCourse->id, 'title' => 'Deep Dive into Eloquent', 'order' => 2]);
        Lesson::create([
            'section_id' => $section2->id,
            'title' => 'Models & Relationships',
            'slug' => 'eloquent-models-relationships',
            'content' => 'Eloquent makes it easy to interact with your database...',
            'order' => 1
        ]);

        // Course 2 (Free)
        $designCourse = Course::create([
            'instructor_id' => $instructor->id,
            'category_id' => $design->id,
            'title' => 'UX Design Principles',
            'slug' => 'ux-design-principles',
            'description' => 'Master the fundamentals of User Experience design and create user-centered products.',
            'price' => 0,
            'status' => 'published',
        ]);

        $dSection = Section::create(['course_id' => $designCourse->id, 'title' => 'The Basics', 'order' => 1]);
        Lesson::create([
            'section_id' => $dSection->id,
            'title' => 'What is UX?',
            'slug' => 'what-is-ux',
            'content' => 'UX design is about more than just how something looks...',
            'order' => 1
        ]);
    }
}
