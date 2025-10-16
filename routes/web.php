<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\TherapistController;
use Illuminate\Support\Facades\Route;

// Beranda (home) - uses existing HomeController
Route::get('/', [HomeController::class, 'index'])->name('beranda');

// Dashboard provided by Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Services & Posts
Route::get('/services', [ServicesController::class, 'index'])->name('services.index');
Route::get('/services/{id}', [ServicesController::class, 'show'])->name('services.show');

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');

// Contact page
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Testimonials
Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');

// Booking, check-in and therapist/reception areas
Route::middleware('auth')->group(function () {
    // Patient booking
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/available-slots', [AppointmentController::class, 'availableSlots'])->name('appointments.available-slots');

    // Check-in endpoint (used by patient self-checkin or receptionist)
    Route::post('/appointments/{id}/checkin', [CheckinController::class, 'checkin'])->name('appointments.checkin');

    // Therapist area - restrict to users with role 'terapis' or 'admin'
    Route::get('/therapist/queue', [TherapistController::class, 'todaysQueue'])
        ->name('therapist.queue')
        ->middleware(\Spatie\Permission\Middleware\RoleMiddleware::class.':terapis|admin');

    // Receptionist quick check-in page (staff). Non-staff users will be redirected to self-checkin page.
    Route::get('/reception/checkin', function(){
        $user = auth()->user();
        if ($user && ($user->hasRole('admin') || $user->hasRole('reception') || $user->hasRole('terapis'))) {
            return view('reception.checkin');
        }

        // redirect patients to their self-checkin page
        return redirect()->route('appointments.self-checkin');
    })->name('reception.checkin');

    Route::post('/reception/checkin', [CheckinController::class, 'checkin'])
        ->name('reception.checkin.post')->middleware(\Spatie\Permission\Middleware\RoleMiddleware::class.':admin|reception|terapis');

    // Patient self-checkin page: shows today's appointments for the authenticated user
    Route::get('/appointments/self-checkin', [\App\Http\Controllers\AppointmentController::class, 'selfCheckinView'])
        ->name('appointments.self-checkin');

    // Debug helper: create a demo appointment for the current user (local only)
    Route::get('/appointments/debug-create', [\App\Http\Controllers\AppointmentController::class, 'debugCreate'])
        ->name('appointments.debug-create');

    // Dev-only: auto-login demo patient and create appointment (local only)
    Route::get('/appointments/debug-auto', function(){
        if (app()->environment() !== 'local' && !str_contains(request()->getHost(),'127.0.0.1')) {
            abort(404);
        }

        $patient = \App\Models\User::where('email','patient@local.test')->first();
        if (! $patient) {
            return redirect('/')->with('error','Demo patient not found. Run AuthSeeder.');
        }

        // Login the patient for the current session
        auth()->login($patient);

        // Create a demo appointment for now
        $therapist = \App\Models\User::where('email','therapist@local.test')->first();
        if (! $therapist) {
            return redirect('/')->with('error','Demo therapist not found. Run AuthSeeder.');
        }

        \App\Models\Appointment::create([
            'user_id' => $patient->id,
            'therapist_id' => $therapist->id,
            'scheduled_at' => now()->format('Y-m-d H:00'),
            'status' => 'booked',
            'duration' => 60,
            'patient_name' => $patient->name,
            'patient_contact' => $patient->email,
        ]);

        return redirect()->route('appointments.self-checkin');
    })->name('appointments.debug-auto');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Therapist center and Admin area (simple views)
    Route::get('/therapist-center', function () {
        return view('therapist.center');
    })->name('therapist.center');

    Route::get('/admin', function () {
        return view('admin.index');
    })->name('admin.index');
});

require __DIR__.'/auth.php';
