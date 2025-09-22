<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;

use App\Livewire\AdminDashboard;
use App\Livewire\DeanDashboard;
use App\Livewire\ProgramHeadDashboard;
use App\Livewire\InstructorDashboard;
use App\Livewire\FacultySubjects;

use App\Http\Controllers\GradeController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\EnrolledController;
use App\Http\Controllers\AnnouncementController;

Route::middleware(['auth'])->group(function () {
    Route::resource('announcements', AnnouncementController::class);
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
});

/**
 * 🌍 Public Routes
 */
Route::view('/', 'welcome');

/**
 * 🔐 Authenticated Routes
 */
Route::middleware(['auth', 'verified'])->group(function () {

    // General Dashboard
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Profile Page
    Route::view('profile', 'profile')->name('profile');

    /**
     * 📂 Grades Module (Import + View)
     */
    Route::prefix('grades')->group(function () {
        Route::get('/', [GradeController::class, 'index'])->name('grades.index');
        Route::post('/import', [GradeController::class, 'import'])->name('grades.import');
        Route::get('/student/{id}', [GradeController::class, 'show'])->name('grades.show');
    });
    Route::resource('grades', GradeController::class);

    // 🔍 Dr. Oyando's Subject Filter View
    Route::get('/faculty/oyando', [GradeController::class, 'oyando'])->name('grades.oyando');

    /**
     * 📂 Student Routes
     */
    Route::prefix('students')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('students.index');
        Route::get('/import', [StudentController::class, 'importForm'])->name('students.import.form');
        Route::post('/import', [StudentController::class, 'importCsv'])->name('students.import.csv');
        Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        // Assign subjects
        Route::get('/{id}/assign', [StudentController::class, 'assignForm'])->name('students.assign.form');
        Route::post('/{id}/assign', [StudentController::class, 'assignSubjects'])->name('students.assign');

        // Instead of students.show → use grades.show
        Route::get('/{id}', [GradeController::class, 'show'])->name('students.show');
    });
    Route::resource('students', StudentController::class)->except(['show']);

    /**
     * 📂 Enrolled Routes
     */
    Route::resource('enrolled', EnrolledController::class);
    Route::get('/enrolled', [EnrolledController::class, 'index'])
        ->name('enrolled.index')
        ->middleware(['auth', 'verified']);

    Route::post('/students/import', [StudentController::class, 'import'])
        ->name('students.import')
        ->middleware(['auth', 'verified']);

    /**
     * 📂 Curriculum Routes
     */
    Route::get('/curriculum/import', [CurriculumController::class, 'importView'])->name('curriculum.import.view');
    Route::post('/curriculum/import-docx', [CurriculumController::class, 'importDocx'])->name('curriculum.import.docx');
    Route::resource('curriculum', CurriculumController::class);
    Route::get('/curriculum', [CurriculumController::class, 'index'])->name('curriculum.index');

    /**
     * 📂 Instructor Routes
     */
    Route::resource('instructors', InstructorController::class);


    Route::get('/faculty-subjects', FacultySubjects::class)->name('faculty-subjects');

    /**
     * 📂 Account Routes
     */
    Route::prefix('accounts')->middleware(['auth', 'verified'])->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('accounts.index');
        Route::get('/create', [AccountController::class, 'create'])->name('accounts.create');
        Route::post('/', [AccountController::class, 'store'])->name('accounts.store');
        Route::get('/{account}/edit', [AccountController::class, 'edit'])->name('accounts.edit');
        Route::put('/{account}', [AccountController::class, 'update'])->name('accounts.update');
        Route::delete('/{account}', [AccountController::class, 'destroy'])->name('accounts.destroy');
        Route::patch('/{account}/toggle', [AccountController::class, 'toggle'])->name('accounts.toggle');
    });

    /**
     * 📂 Subject Routes
     */
    Route::resource('subjects', SubjectController::class);

    /**
     * 🎯 Role-based Dashboards
     */
    Route::get('/admin', AdminDashboard::class)
        ->middleware('role:super_admin')
        ->name('admin.dashboard');

    Route::get('/dean', DeanDashboard::class)
        ->middleware('role:dean')
        ->name('dean.dashboard');

    Route::get('/program-head', ProgramHeadDashboard::class)
        ->middleware('role:program_head')
        ->name('program_head.dashboard');

    // Instructor dashboard: Serve a Blade view with Livewire component embedded
    Route::middleware(['auth', 'verified', 'role:instructor'])->group(function () {
        Livewire::component('instructor-dashboard', InstructorDashboard::class);

        Route::view('/instructor', 'instructor.dashboard')
            ->name('instructor.dashboard');
    });

    
// Route to show Dr. Oyando's subjects
Route::get('/faculty/oyando', [GradeController::class, 'oyando'])->name('grades.oyando');

    /**
     * 🛑 Logout Route (Added here inside auth middleware)
     */
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});

/**
 * 🔑 Authentication Routes
 */
require __DIR__ . '/auth.php';
