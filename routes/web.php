<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfessorController;


Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

//added these below, need for each new thing

Route::resource('students', StudentController::class);
Route::resource('professors', ProfessorController::class);
Route::resource('courses', CourseController::class);



require __DIR__.'/settings.php';


// Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

// Route::get('/professors', [ProfessorController::class, 'index'])->name('professors.index');


