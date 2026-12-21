<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->prefix('api')->group(function () {
    foreach ([
        'teachers' => \App\Http\Controllers\TeacherController::class,
        'classrooms' => \App\Http\Controllers\ClassroomController::class,
        'students' => \App\Http\Controllers\StudentController::class,
    ] as $name => $controller) {
        Route::apiResource($name, $controller)->only('index');
        Route::apiResource($name, $controller)
            ->only('store', 'update', 'destroy')->middleware('admin');
    }
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/api/guru-accounts', function () {
        return \App\Models\User::where('role', 'guru')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    });
});