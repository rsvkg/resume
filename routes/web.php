<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicPortfolioController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', [PublicPortfolioController::class, 'landing'])->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated User Dashboard
Route::middleware(['auth', 'active'])->prefix('dashboard')->name('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('.profile.update');
    Route::post('/appearance', [DashboardController::class, 'updateAppearance'])->name('.appearance.update');
    Route::post('/toggle-publish', [DashboardController::class, 'togglePublish'])->name('.toggle-publish');

    // Skills
    Route::post('/skills', [DashboardController::class, 'storeSkill'])->name('.skills.store');
    Route::put('/skills/{skill}', [DashboardController::class, 'updateSkill'])->name('.skills.update');
    Route::delete('/skills/{skill}', [DashboardController::class, 'destroySkill'])->name('.skills.destroy');

    // Experiences & Educations
    Route::post('/experiences', [DashboardController::class, 'storeExperience'])->name('.experiences.store');
    Route::put('/experiences/{experience}', [DashboardController::class, 'updateExperience'])->name('.experiences.update');
    Route::delete('/experiences/{experience}', [DashboardController::class, 'destroyExperience'])->name('.experiences.destroy');
    Route::post('/educations', [DashboardController::class, 'storeEducation'])->name('.educations.store');
    Route::put('/educations/{education}', [DashboardController::class, 'updateEducation'])->name('.educations.update');
    Route::delete('/educations/{education}', [DashboardController::class, 'destroyEducation'])->name('.educations.destroy');

    // Projects & Services
    Route::post('/projects', [DashboardController::class, 'storeProject'])->name('.projects.store');
    Route::put('/projects/{project}', [DashboardController::class, 'updateProject'])->name('.projects.update');
    Route::delete('/projects/{project}', [DashboardController::class, 'destroyProject'])->name('.projects.destroy');
    Route::post('/services', [DashboardController::class, 'storeService'])->name('.services.store');
    Route::put('/services/{service}', [DashboardController::class, 'updateService'])->name('.services.update');
    Route::delete('/services/{service}', [DashboardController::class, 'destroyService'])->name('.services.destroy');

    // Certifications & Awards
    Route::post('/certifications', [DashboardController::class, 'storeCertification'])->name('.certifications.store');
    Route::put('/certifications/{certification}', [DashboardController::class, 'updateCertification'])->name('.certifications.update');
    Route::delete('/certifications/{certification}', [DashboardController::class, 'destroyCertification'])->name('.certifications.destroy');
    Route::post('/awards', [DashboardController::class, 'storeAward'])->name('.awards.store');
    Route::put('/awards/{award}', [DashboardController::class, 'updateAward'])->name('.awards.update');
    Route::delete('/awards/{award}', [DashboardController::class, 'destroyAward'])->name('.awards.destroy');

    // Testimonials, Socials, Stats
    Route::post('/testimonials', [DashboardController::class, 'storeTestimonial'])->name('.testimonials.store');
    Route::put('/testimonials/{testimonial}', [DashboardController::class, 'updateTestimonial'])->name('.testimonials.update');
    Route::delete('/testimonials/{testimonial}', [DashboardController::class, 'destroyTestimonial'])->name('.testimonials.destroy');
    Route::post('/socials', [DashboardController::class, 'storeSocial'])->name('.socials.store');
    Route::put('/socials/{social}', [DashboardController::class, 'updateSocial'])->name('.socials.update');
    Route::delete('/socials/{social}', [DashboardController::class, 'destroySocial'])->name('.socials.destroy');
    Route::post('/stats', [DashboardController::class, 'storeStat'])->name('.stats.store');
    Route::put('/stats/{stat}', [DashboardController::class, 'updateStat'])->name('.stats.update');
    Route::delete('/stats/{stat}', [DashboardController::class, 'destroyStat'])->name('.stats.destroy');

    // Messages
    Route::post('/messages/{message}/read', [DashboardController::class, 'markMessageRead'])->name('.messages.read');
    Route::delete('/messages/{message}', [DashboardController::class, 'destroyMessage'])->name('.messages.destroy');

    // Resume Upload, Builder & Download
    Route::post('/resume/upload', [ResumeController::class, 'upload'])->name('.resume.upload');
    Route::get('/resume/uploaded/preview', [ResumeController::class, 'previewUploaded'])->name('.resume.uploaded.preview');
    Route::get('/resume/uploaded/download', [ResumeController::class, 'downloadUploaded'])->name('.resume.uploaded.download');
    Route::delete('/resume/uploaded', [ResumeController::class, 'deleteUploaded'])->name('.resume.uploaded.delete');
    Route::post('/resume/settings', [ResumeController::class, 'updateSettings'])->name('.resume.settings');
    Route::get('/resume/preview', [ResumeController::class, 'previewGenerated'])->name('.resume.preview');
    Route::get('/resume/download/pdf', [ResumeController::class, 'downloadPdf'])->name('.resume.download.pdf');
    Route::get('/resume/download/docx', [ResumeController::class, 'downloadDocx'])->name('.resume.download.docx');
});

// Admin Panel
Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
    Route::post('/users/{user}/plan', [AdminController::class, 'updateUserPlan'])->name('users.plan');
    Route::post('/portfolios/{portfolio}/toggle', [AdminController::class, 'togglePortfolioPublish'])->name('portfolios.toggle');
    Route::post('/themes/{theme}/toggle', [AdminController::class, 'toggleThemeStatus'])->name('themes.toggle');
    Route::post('/themes/{theme}/premium', [AdminController::class, 'toggleThemePremium'])->name('themes.premium');
    Route::post('/plans', [AdminController::class, 'storePlan'])->name('plans.store');
    Route::post('/plans/{plan}/toggle', [AdminController::class, 'togglePlanStatus'])->name('plans.toggle');
});

// Dynamic Public Portfolio Routes (must remain last)
Route::get('/{username}', [PublicPortfolioController::class, 'show'])
    ->where('username', '[A-Za-z0-9_-]+')
    ->name('portfolio.show');
Route::post('/{username}/contact', [PublicPortfolioController::class, 'sendContact'])
    ->where('username', '[A-Za-z0-9_-]+')
    ->name('portfolio.contact');
Route::get('/{username}/resume', [PublicPortfolioController::class, 'downloadResume'])
    ->where('username', '[A-Za-z0-9_-]+')
    ->name('portfolio.resume');
