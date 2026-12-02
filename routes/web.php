<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\MatchingController;
use App\Http\Controllers\MentorSessionController;
use App\Http\Controllers\ProfileSkillController;
use App\Http\Middleware\EnsureIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile/skills', [ProfileSkillController::class, 'edit'])->name('profile.skills.edit');
    Route::post('/profile/skills', [ProfileSkillController::class, 'update'])->name('profile.skills.update');
    Route::delete('/profile/availabilities/{availability}', [ProfileSkillController::class, 'destroyAvailability'])->name('profile.availabilities.destroy');

    Route::get('/matching', [MatchingController::class, 'index'])->name('matching.index');
    Route::post('/matching/find', [MatchingController::class, 'find'])->name('matching.find');
    Route::post('/matching/{match}/accept', [MatchingController::class, 'accept'])->name('matching.accept');
    Route::post('/matching/{match}/complete', [MatchingController::class, 'complete'])->name('matching.complete');
    Route::post('/matching/{match}/messages', [MatchingController::class, 'sendMessage'])->name('matching.messages.store');

    Route::get('/sessions', [MentorSessionController::class, 'index'])->name('sessions.index');
    Route::post('/sessions', [MentorSessionController::class, 'store'])->name('sessions.store');
    Route::post('/sessions/{session}/join', [MentorSessionController::class, 'join'])->name('sessions.join');
    Route::post('/sessions/{session}/checkin', [MentorSessionController::class, 'checkIn'])->name('sessions.checkin');

    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    Route::middleware([EnsureIsAdmin::class])->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::post('/mentors/{user}/verify', [AdminController::class, 'verifyMentor'])->name('admin.mentors.verify');
    });
});

require __DIR__.'/auth.php';