<?php

use App\Http\Controllers\ClinicalHistoryController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\ExerciseMediaController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientExecutionController;
use App\Http\Controllers\PatientCalendarController;
use App\Http\Controllers\PatientExerciseMediaController;
use App\Http\Controllers\PatientPortalController;
use App\Http\Controllers\PatientProfessionalController;
use App\Http\Controllers\PatientProgressController;
use App\Http\Controllers\ProfessionalDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoutineController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        if (request()->user()->hasRole('professional')) {
            return redirect()->route('professional.dashboard');
        }

        if (request()->user()->hasRole('patient')) {
            return redirect()->route('patient.dashboard');
        }

        abort(403);
    })->name('dashboard');

    Route::get('/professional', ProfessionalDashboardController::class)
        ->middleware('permission:access professional portal')->name('professional.dashboard');
    Route::middleware('permission:access professional portal')->prefix('professional')->name('professional.')->group(function () {
        Route::get('agenda', [AppointmentController::class, 'index'])->name('agenda');
        Route::resource('appointments', AppointmentController::class)->except('show');
        Route::get('tracking', TrackingController::class)->name('tracking');
        Route::resource('patients', PatientController::class);
        Route::resource('exercises', ExerciseController::class);
        Route::post('routines/{routine}/duplicate', [RoutineController::class, 'duplicate'])->name('routines.duplicate');
        Route::post('routines/{routine}/assignments', [RoutineController::class, 'assign'])->name('routines.assignments.store');
        Route::resource('routines', RoutineController::class);
        Route::get('exercise-media/{media}', ExerciseMediaController::class)->name('exercise-media.show');
        Route::get('evaluations', [EvaluationController::class, 'index'])->name('evaluations');
        Route::get('evolutions', [ClinicalHistoryController::class, 'index'])->name('evolutions');
        Route::scopeBindings()->group(function () {
            Route::resource('patients.evaluations', EvaluationController::class)->except(['index']);
            Route::resource('patients.histories', ClinicalHistoryController::class)->except(['index', 'show']);
        });
    });
    Route::get('/patient', [PatientPortalController::class, 'dashboard'])
        ->middleware('permission:access patient portal')->name('patient.dashboard');
    Route::middleware('permission:access patient portal')->prefix('patient')->name('patient.')->group(function () {
        Route::get('calendar', PatientCalendarController::class)->name('calendar');
        Route::get('professional', PatientProfessionalController::class)->name('professional');
        Route::get('progress', PatientProgressController::class)->name('progress');
        Route::get('routines', [PatientPortalController::class, 'index'])->name('routines.index');
        Route::get('routines/{assignment}', [PatientPortalController::class, 'show'])->name('routines.show');
        Route::put('routines/{assignment}/log', [PatientExecutionController::class, 'log'])->name('routines.log');
        Route::post('routines/{assignment}/feedback', [PatientExecutionController::class, 'feedback'])->name('routines.feedback');
        Route::get('exercise-media/{media}', PatientExerciseMediaController::class)->name('exercise-media.show');
    });
});

Route::middleware(['auth', 'role:professional'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
use App\Http\Controllers\AppointmentController;
