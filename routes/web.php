<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\ExpertController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ProgramsPageController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReviewController;

// Public Routes
Route::get('/register/{Program_id}', [RegisterController::class, 'index'])->name('ProgramRegisterView');
Route::post('/program/{id}/register', [RegisterController::class, 'RegisterProgram'])->name('program.register');

// Authenticated User Routes
Route::middleware('auth')->group(function () {

    // Pages
    Route::get('/', [HomePageController::class, 'index'])->name('home.index');
    Route::get('/home', [HomePageController::class, 'home'])->name('home');
    Route::get('/programs', [ProgramsPageController::class, 'index'])->name('programs');
    Route::get('/program/{id}/view', [ProgramsPageController::class, 'show'])->name('program.view');

    // Application
    Route::get('/application/editpage', [RegisterController::class, 'EditApplicationPage'])->name('application.edit');
    Route::post('/application/editpage/update', [RegisterController::class, 'UpdateApplication'])->name('program.update');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Client
    Route::get('/clientdashboard', [ClientController::class, 'dashboard'])->name('dashclient');
    Route::post('/client/after-image', [ClientController::class, 'uploadAfterImage'])->name('client.upload.after.image');

    // Contact
    Route::get('/contact-us', [ContactUsController::class, 'index'])->name('contactus.index');
    Route::post('/contact-us', [ContactUsController::class, 'store'])->name('contactus.store');
    Route::get('/my-messages', [ContactUsController::class, 'userMessages'])->name('client.messages');
});

// Public Pages
Route::get('/aboutus', [AboutUsController::class, 'index'])->name('AboutUs');
Route::get('/contactus', [ContactUsController::class, 'index'])->name('ContactUs')->middleware('auth');
Route::post('/contactus/store', [ContactUsController::class, 'store'])->name('ContactUs.Store')->middleware('auth');
Route::get('/bmi', fn() => view('BmiCalculater'))->name('bmi')->middleware('auth');

// Auth & Verified Routes
Route::get('/dashboard', fn() => view('dashboard'))->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware('admin')->group(function () {

    // Admin Panel
    Route::get('/admin', fn() => view('Admin.Login'))->name('admin.login');
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Applications
    Route::get('/admin/applications', [AdminController::class, 'GetApplications'])->name('admin.applications');
    Route::get('/admin/application/{id}/view', [AdminController::class, 'ViewApplication'])->name('admin.viewapplication');
    Route::post('/admin/application/{id}/reject', [AdminController::class, 'RejectApplication'])->name('admin.rejectapplication');
    Route::post('/admin/application/{id}/meals', [AdminController::class, 'StoreMeals'])->name('admin.verify');
    Route::post('/admin/application/{id}/workouts', [AdminController::class, 'storeWorkoutPlan'])->name('admin.workout');
    Route::get('/admin/verified-applications/{registrationId}', [AdminController::class, 'showVerifiedUserData'])->name('admin.applications.verified.meals');
    Route::get('/admin/rejected-applications', [AdminController::class, 'showRejectedApplications'])->name('admin.applications.rejected');
    Route::patch('/admin/applications/{id}/unreject', [AdminController::class, 'unreject'])->name('admin.applications.unreject');
    Route::get('/admin/applications/{id}/verify', [AdminController::class, 'Verify'])->name('admin.rejected.verify');

    // Experts
    Route::get('/experts', [ExpertController::class, 'index'])->name('experts.index');
    Route::get('/experts/create', [ExpertController::class, 'create'])->name('experts.create');
    Route::post('/experts', [ExpertController::class, 'store'])->name('experts.store');
    Route::get('/experts/{id}/edit', [ExpertController::class, 'edit'])->name('experts.edit');
    Route::put('/experts/{id}', [ExpertController::class, 'update'])->name('experts.update');
    Route::delete('/experts/{id}', [ExpertController::class, 'destroy'])->name('experts.destroy');

    // Certificates
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/create', [CertificateController::class, 'create'])->name('certificates.create');
    Route::post('/certificates', [CertificateController::class, 'store'])->name('certificates.store');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/edit', [CertificateController::class, 'edit'])->name('certificates.edit');
    Route::put('/certificates/{certificate}', [CertificateController::class, 'update'])->name('certificates.update');
    Route::delete('/certificates/{certificate}', [CertificateController::class, 'destroy'])->name('certificates.destroy');

    // Reviews
    Route::get('/review', [ReviewController::class, 'index'])->name('admin.review.index');
    Route::post('/review/{id}/toggle-verify', [ReviewController::class, 'toggleVerify'])->name('admin.review.toggleVerify');
    Route::delete('/admin/reviews/{id}', [ReviewController::class, 'destroy'])->name('admin.review.destroy');

    // Meals
    Route::get('meals', [MealController::class, 'index'])->name('admin.meals.index');
    Route::get('meals/create', [MealController::class, 'create'])->name('admin.meals.create');
    Route::post('meals', [MealController::class, 'store'])->name('admin.meals.store');
    Route::get('meals/{meal}/edit', [MealController::class, 'edit'])->name('admin.meals.edit');
    Route::put('meals/{meal}', [MealController::class, 'update'])->name('admin.meals.update');
    Route::delete('meals/{meal}', [MealController::class, 'destroy'])->name('admin.meals.destroy');

    // Meal Options
    Route::get('meals/{meal}/options/create', [MealController::class, 'createOption'])->name('admin.meals.options.create');
    Route::post('meals/{meal}/options', [MealController::class, 'storeOption'])->name('admin.meals.options.store');
    Route::put('meals/options/{option}', [MealController::class, 'updateOption'])->name('admin.meals.options.update');
    Route::delete('meals/options/{option}', [MealController::class, 'destroyOption'])->name('admin.meals.options.destroy');

    // Contact Messages
    Route::get('/admin/messages', [ContactUsController::class, 'adminIndex'])->name('admin.contacts.index');
    Route::get('/admin/messages/{id}', [ContactUsController::class, 'adminShow'])->name('admin.contacts.show');
    Route::post('/admin/messages/{id}/response', [ContactUsController::class, 'adminRespond'])->name('admin.contacts.respond');

    // Programs
    Route::get('/admin/programs', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('/admin/programs/create', [ProgramController::class, 'create'])->name('programs.create');
    Route::post('/admin/programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::get('/admin/programs/{program}/edit', [ProgramController::class, 'edit'])->name('programs.edit');
    Route::put('/admin/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
    Route::delete('/admin/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');
});

require __DIR__ . '/auth.php';
