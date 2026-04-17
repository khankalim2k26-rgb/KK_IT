<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AdminController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [CourseController::class, 'index']);


// Student registration and login routes
Route::post('/register-student', [CourseController::class, 'registerStudent']);
Route::post('/login-student', [CourseController::class, 'loginStudent']);
Route::post('/mark-attendance', [CourseController::class, 'markAttendance']);
// Add these routes to your web.php or api.php
Route::get('/api/courses', [CourseController::class, 'getCourses']);
Route::get('/api/classes', [CourseController::class, 'getClasses']);
Route::get('/about', [CourseController::class, 'about'])->name('about');
Route::get('/privacy-policy', [CourseController::class, 'privacy'])->name('privacy');
Route::post('/verify-qr-attendance', [CourseController::class, 'verifyQrAndMarkAttendance']);

// Admin routes (using session for authentication)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin']);
    Route::post('/login', [AdminController::class, 'login']);
    Route::get('/logout', [AdminController::class, 'logout']);
    
    // Protected routes (check via session)
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/courses', [AdminController::class, 'coursesPage']);
    Route::get('/classes', [AdminController::class, 'classesPage']);
    
    // API endpoints for CRUD
    Route::post('/add-course', [AdminController::class, 'addCourse']);
    Route::put('/update-course/{id}', [AdminController::class, 'updateCourse']);
    Route::delete('/delete-course/{id}', [AdminController::class, 'deleteCourse']);
    
    Route::post('/add-class', [AdminController::class, 'addClass']);
    Route::put('/update-class/{id}', [AdminController::class, 'updateClass']);
    Route::delete('/delete-class/{id}', [AdminController::class, 'deleteClass']);
});

// Trainer Management Routes
Route::get('/admin/trainers', [AdminController::class, 'trainersPage']);
Route::post('/admin/add-trainer', [AdminController::class, 'addTrainer']);
Route::put('/admin/update-trainer/{id}', [AdminController::class, 'updateTrainer']);
Route::delete('/admin/delete-trainer/{id}', [AdminController::class, 'deleteTrainer']);
Route::post('/admin/update-kyc-status/{id}', [AdminController::class, 'updateKycStatus']);

// Student Management Routes
Route::get('/admin/students', [AdminController::class, 'studentsPage']);
Route::post('/admin/add-student', [AdminController::class, 'addStudent']);
Route::put('/admin/update-student/{id}', [AdminController::class, 'updateStudent']);
Route::delete('/admin/delete-student/{id}', [AdminController::class, 'deleteStudent']);


// Attendance Management Routes
Route::get('/admin/attendance', [AdminController::class, 'attendancePage']);
Route::get('/admin/student-attendance/{studentId}', [AdminController::class, 'getStudentAttendance']);
Route::delete('/admin/delete-attendance/{id}', [AdminController::class, 'deleteAttendance']);
Route::post('/admin/filter-attendance', [AdminController::class, 'filterAttendance']);