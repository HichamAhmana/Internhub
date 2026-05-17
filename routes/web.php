<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InternshipController;





Route::resource('internships', InternshipController::class)
    ->middleware('auth');
Route::get('/', function () {
    $internships = \App\Models\Internship::latest()->take(6)->get();
    return view('welcome', compact('internships'));
});

Route::get('/dashboard', function () {
    $myInternships = [];
    $latestInternships = [];
    $receivedApplications = [];
    $myApplications = [];

    if (auth()->user()->role === 'company') {
        $myInternships = \App\Models\Internship::where('user_id', auth()->id())->latest()->get();
        $receivedApplications = \App\Models\Application::whereIn('internship_id', $myInternships->pluck('id'))
            ->with(['user', 'internship'])
            ->latest()
            ->get();
    } else {
        $latestInternships = \App\Models\Internship::latest()->take(6)->get();
        $myApplications = \App\Models\Application::where('user_id', auth()->id())
            ->with('internship')
            ->latest()
            ->get();
    }

    return view('dashboard', compact('myInternships', 'latestInternships', 'receivedApplications', 'myApplications'));
})->middleware(['auth', 'verified'])->name('dashboard');

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ConventionController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/onboard', [ProfileController::class, 'onboard'])->name('profile.onboard');

    // Student Placement Applications
    Route::post('/internships/{internship}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    Route::patch('/applications/{application}', [ApplicationController::class, 'update'])->name('applications.update');
    Route::get('/applications/{application}/resume', [ApplicationController::class, 'downloadResume'])->name('applications.resume');

    // Convention de Stage Workflows
    Route::get('/applications/{application}/convention/create', [ConventionController::class, 'create'])->name('conventions.create');
    Route::post('/applications/{application}/convention', [ConventionController::class, 'store'])->name('conventions.store');
    Route::get('/conventions/{convention}', [ConventionController::class, 'show'])->name('conventions.show');
    Route::post('/conventions/{convention}/sign/{party}', [ConventionController::class, 'sign'])->name('conventions.sign');
});
Route::get('/company/dashboard', function () {
    return 'Company Dashboard';
})->middleware('company');

require __DIR__.'/auth.php';
