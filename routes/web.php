<?php

use App\Http\Controllers\Admin\AppealController as AdminAppealController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\GradingRuleController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\ScoreHistoryController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherAssignmentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Student\AppealController as StudentAppealController;
use App\Http\Controllers\Student\TranscriptController;
use App\Http\Controllers\Teacher\ScoreController as TeacherScoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/admin', 'dashboards.admin')->middleware('role:admin')->name('admin.dashboard');
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/create', [NotificationController::class, 'create'])->name('notifications.create');
    Route::post('notifications', [NotificationController::class, 'store'])->name('notifications.store');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('students', StudentController::class)->except('show');
    Route::get('students/export', [StudentController::class, 'export'])->name('students.export');
    Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
    Route::resource('teachers', TeacherController::class)->except('show');
    Route::get('teachers/export', [TeacherController::class, 'export'])->name('teachers.export');
    Route::post('teachers/import', [TeacherController::class, 'import'])->name('teachers.import');
    Route::resource('subjects', SubjectController::class)->except('show');
    Route::get('subjects/export', [SubjectController::class, 'export'])->name('subjects.export');
    Route::post('subjects/import', [SubjectController::class, 'import'])->name('subjects.import');
    Route::resource('classes', SchoolClassController::class)->except('show');
    Route::get('classes/export', [SchoolClassController::class, 'export'])->name('classes.export');
    Route::post('classes/import', [SchoolClassController::class, 'import'])->name('classes.import');
    Route::resource('exams', ExamController::class)->except('show');
    Route::post('exams/{exam}/lock', [ExamController::class, 'lock'])->name('exams.lock');
    Route::post('exams/{exam}/unlock', [ExamController::class, 'unlock'])->name('exams.unlock');
    Route::get('exams/{exam}/export', [ExamController::class, 'exportScores'])->name('exams.export');
    Route::post('exams/{exam}/import', [ExamController::class, 'importScores'])->name('exams.import');
    Route::resource('assignments', TeacherAssignmentController::class)->except('show');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('reports/recalculate', [ReportController::class, 'recalculateScores'])->name('reports.recalculate');
    Route::get('reports/transcript/export', [ReportController::class, 'exportTranscript'])->name('reports.transcript.export');
    Route::post('reports/transcript/import', [ReportController::class, 'importTranscript'])->name('reports.transcript.import');
    Route::get('appeals', [AdminAppealController::class, 'index'])->name('appeals.index');
    Route::get('appeals/{appeal}/edit', [AdminAppealController::class, 'edit'])->name('appeals.edit');
    Route::put('appeals/{appeal}', [AdminAppealController::class, 'update'])->name('appeals.update');
    Route::get('score-histories', [ScoreHistoryController::class, 'index'])->name('score_histories.index');
    Route::resource('grading-rules', GradingRuleController::class)->except('show');
});

Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('scores', [TeacherScoreController::class, 'index'])->name('scores.index');
    Route::get('scores/{exam}/edit', [TeacherScoreController::class, 'edit'])->name('scores.edit');
    Route::put('scores/{exam}', [TeacherScoreController::class, 'update'])->name('scores.update');
    Route::get('scores/{exam}/export', [TeacherScoreController::class, 'export'])->name('scores.export');
    Route::post('scores/{exam}/import', [TeacherScoreController::class, 'import'])->name('scores.import');
});

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('transcript', [TranscriptController::class, 'index'])->name('transcript');
    Route::get('transcript/pdf', [TranscriptController::class, 'exportPdf'])->name('transcript.pdf');
    Route::get('appeals', [StudentAppealController::class, 'index'])->name('appeals.index');
    Route::get('appeals/create', [StudentAppealController::class, 'create'])->name('appeals.create');
    Route::post('appeals', [StudentAppealController::class, 'store'])->name('appeals.store');
});
