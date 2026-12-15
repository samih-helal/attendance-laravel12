<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceDayController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('lectures.index'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth', 'session.valid', 'department'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/lectures/search', [LectureController::class, 'search'])->name('lectures.search');

    Route::middleware('role:employee,manager')->group(function () {
        Route::resource('lectures', LectureController::class)->except(['edit', 'update']);
        Route::post('lectures/{lecture}/attendance', [AttendanceController::class, 'store'])
            ->name('lectures.attendance.store');
        Route::get('attendance/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::patch('attendance/{attendance}', [AttendanceController::class, 'update'])
            ->name('attendance.update');

        // Attendance days: start a new day + browse previous days
        Route::get('attendance/days', [AttendanceDayController::class, 'index'])->name('attendance.days.index');
        Route::post('attendance/days', [AttendanceDayController::class, 'start'])->name('attendance.days.start');
        Route::get('attendance/days/{date}', [AttendanceDayController::class, 'show'])->name('attendance.days.show');

        Route::resource('courses', CourseController::class)->only(['index', 'create', 'store']);
        Route::post('courses/{course}/sections', [CourseController::class, 'storeSection'])->name('courses.sections.store');
        Route::resource('students', StudentController::class)->only(['index', 'create', 'store']);
        Route::resource('exams', ExamController::class)->only(['index', 'create', 'store']);
    });

    Route::middleware('role:manager')->group(function () {
        Route::get('/reports/absence', [ReportController::class, 'absence'])->name('reports.absence');
        Route::delete('lectures/{lecture}', [LectureController::class, 'destroy'])->name('lectures.destroy');
        Route::resource('users', UserController::class)->only(['index', 'create', 'store']);

        // Department head: edit & delete
        Route::get('lectures/{lecture}/edit', [LectureController::class, 'edit'])->name('lectures.edit');
        Route::put('lectures/{lecture}', [LectureController::class, 'update'])->name('lectures.update');
        Route::delete('lectures/{lecture}/attendance', [AttendanceController::class, 'destroyForLecture'])
            ->name('lectures.attendance.destroy');
        Route::delete('attendance/days/{date}', [AttendanceDayController::class, 'destroy'])->name('attendance.days.destroy');
        Route::delete('attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::resource('courses', CourseController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('students', StudentController::class)->only(['edit', 'update', 'destroy']);
    });
});
