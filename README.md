# Laravel Learning Management System (LMS)

A full-featured Learning Management System built with **Laravel 12**, supporting three roles: **Admin**, **Instructor**, and **Student**.

## Features

### 👑 Admin
- Dashboard with stats (users, courses, enrollments)
- User management (students, instructors) with role & status control
- Course & category management
- Student profiles, subjects, and attendance tracking
- Attendance reports with PDF export
- Certificate issuance

### 🏫 Instructor
- Course creation and management (sections, lessons, quizzes)
- Video lessons (URL embed or file upload)
- Quiz builder with multiple-choice questions

### 🎓 Student
- Browse and enroll in courses (free & paid)
- Watch lessons and track progress
- Take quizzes and view results
- Download certificates on completion
- Attendance tracker portal (subject-wise & date-wise)

## Tech Stack

- **Backend:** Laravel 12 (PHP 8.2)
- **Frontend:** Blade templates, Tailwind CSS, Bootstrap 5
- **Database:** MySQL
- **PDF:** barryvdh/laravel-dompdf
- **Auth:** Laravel Breeze

## Setup

```bash
# Clone the repo
git clone https://github.com/stdved8181patel-source/stdved8181patel-source.git
cd stdved8181patel-source

# Install PHP dependencies
composer install

# Copy environment file and configure DB
cp .env.example .env
php artisan key:generate

# Edit .env — set DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Run migrations
php artisan migrate

# Link storage
php artisan storage:link

# Start server
php artisan serve
```

Then open **http://127.0.0.1:8000**

## Roles

| Role | Default Route |
|------|--------------|
| Admin | `/admin/dashboard` |
| Instructor | `/instructor/dashboard` |
| Student | `/dashboard` |

Create an admin user manually in DB or via tinker:
```php
php artisan tinker
User::create(['name'=>'Admin','email'=>'admin@lms.com','password'=>bcrypt('password'),'role'=>'admin','status'=>'active']);
```
