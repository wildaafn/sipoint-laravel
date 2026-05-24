<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ViolationCategoryController;

use App\Http\Controllers\ViolationRecordController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\CounselingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Role: Super Admin Only
    Route::group(['middleware' => ['role:super-admin']], function () {
        // Teacher Management
        Route::get('teachers/export', [TeacherController::class, 'export'])->name('teachers.export');
        Route::get('teachers/template', [TeacherController::class, 'downloadTemplate'])->name('teachers.template');
        Route::post('teachers/import', [TeacherController::class, 'import'])->name('teachers.import');
        Route::resource('teachers', TeacherController::class)->names('teachers');

        // Logs
        Route::get('/activity-logs', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');

        // Letters & Counselings
        Route::resource('letters', LetterController::class);
        Route::resource('counselings', CounselingController::class);

        // Student Management
        Route::get('students/export', [StudentController::class, 'export'])->name('students.export');
        Route::get('students/template', [StudentController::class, 'downloadTemplate'])->name('students.template');
        Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
        Route::post('students/promote', [StudentController::class, 'promote'])->name('students.promote');
        Route::resource('students', StudentController::class)->names('students');
        Route::resource('student-moves', App\Http\Controllers\StudentMoveController::class)->only(['index', 'store']);
        Route::post('student-moves/reset', [App\Http\Controllers\StudentMoveController::class, 'reset'])->name('student-moves.reset');
        Route::post('student-moves/graduate-12', [App\Http\Controllers\StudentMoveController::class, 'graduateAll12'])->name('student-moves.graduate-12');
        Route::post('student-moves/mass-promote', [App\Http\Controllers\StudentMoveController::class, 'massPromote'])->name('student-moves.mass-promote');

        // Classroom Management
        Route::get('classrooms/export', [ClassroomController::class, 'export'])->name('classrooms.export');
        Route::get('classrooms/template', [ClassroomController::class, 'downloadTemplate'])->name('classrooms.template');
        Route::post('classrooms/import', [ClassroomController::class, 'import'])->name('classrooms.import');
        Route::resource('classrooms', ClassroomController::class)->names('classrooms');

        // Violation Category Management
        Route::get('violation-categories/export', [ViolationCategoryController::class, 'export'])->name('violation-categories.export');
        Route::get('violation-categories/template', [ViolationCategoryController::class, 'downloadTemplate'])->name('violation-categories.template');
        Route::post('violation-categories/import', [ViolationCategoryController::class, 'import'])->name('violation-categories.import');
        Route::resource('violation-categories', ViolationCategoryController::class);
    });

    // Violation Records Writing: Super Admin, GDS (Guru Binos), and Guru BK only
    Route::group(['middleware' => ['role:super-admin|gds|guru-bk']], function () {
        Route::get('violation-records/scan', [ViolationRecordController::class, 'scan'])->name('violation-records.scan');
        Route::post('violation-records/search-student', [ViolationRecordController::class, 'searchStudent'])->name('violation-records.search-student');
        Route::post('violation-records/search-students-manual', [ViolationRecordController::class, 'searchStudentsManual'])->name('violation-records.search-students-manual');
        Route::resource('violation-records', ViolationRecordController::class)->except(['index', 'show']);
    });

    // Violation Records Reading: All Authenticated Users (Wali Kelas, GDS, BK, Super Admin)
    Route::resource('violation-records', ViolationRecordController::class)->only(['index'])->names('violation-records');

    // Reporting (All Authenticated - Logic inside Controller)
    Route::get('/reporting', [ReportingController::class, 'index'])->name('reporting.index');
    Route::get('/reporting/{classroom}', [ReportingController::class, 'show'])->name('reporting.show');


});

require __DIR__ . '/auth.php';
