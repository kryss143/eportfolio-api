<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\MetricController;
use App\Http\Controllers\Admin\ProfileCardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SecurityQuestionController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\TechSkillController;
use App\Http\Controllers\Admin\WorkHistoryController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');

// API documentation: the raw OpenAPI spec and a browsable reference.
Route::get('/openapi.yaml', fn () => response()->file(base_path('docs/openapi.yaml'), [
    'Content-Type' => 'application/yaml',
]))->name('openapi');

Route::view('/docs', 'api-docs')->name('api-docs');

// Admin auth (guest)
Route::middleware('guest')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Bug #6 (2026-09-25): rate-limit credential attempts — 5 per minute per
    // IP; Auth::attempt() does no throttling of its own.
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    // Forgot password (guest) — security-question flow
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'lookupSecurityQuestions'])->name('password.email')->middleware('throttle:5,1');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset')->middleware('throttle:5,1');
});

// Admin authenticated
Route::middleware(['auth', 'admin', 'security_questions_enrolled'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Security questions enrollment / change
    Route::get('/security-questions', [SecurityQuestionController::class, 'show'])->name('security-questions.show');
    Route::post('/security-questions', [SecurityQuestionController::class, 'store'])->name('security-questions.store');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'show'])->name('profile.edit');
    Route::get('/profile/index', [ProfileController::class, 'show'])->name('profile.index');
    Route::get('/profile/create', [ProfileController::class, 'show'])->name('profile.create');
    Route::match(['post', 'put', 'patch'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::match(['post', 'put', 'patch'], '/profile/update', [ProfileController::class, 'update'])->name('profile.update-alt');
    Route::match(['post', 'put', 'patch'], '/profile/store', [ProfileController::class, 'update'])->name('profile.store');

    // Floating profile-card badge content
    Route::get('/profile-card/edit', [ProfileCardController::class, 'edit'])->name('profile-card.edit');
    Route::put('/profile-card', [ProfileCardController::class, 'update'])->name('profile-card.update');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Resource CRUD
    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/toggle-featured', [ProjectController::class, 'toggleFeatured'])->name('projects.toggle-featured');
    Route::post('projects/bulk-delete', [ProjectController::class, 'bulkDelete'])->name('projects.bulk-delete');

    Route::resource('blogs', BlogController::class);
    Route::post('blogs/{blog}/toggle-publish', [BlogController::class, 'togglePublish'])->name('blogs.toggle-publish');
    Route::post('blogs/bulk-delete', [BlogController::class, 'bulkDelete'])->name('blogs.bulk-delete');

    Route::resource('experiences', ExperienceController::class)->only(['index', 'create', 'store', 'edit', 'update']);

    Route::resource('metrics', MetricController::class)->only(['index', 'create', 'store', 'edit', 'update']);

    // Skills is a singleton (one settings-style record, no per-item routes)
    Route::get('skills', [SkillController::class, 'index'])->name('skills.index');
    Route::get('skills/edit', [SkillController::class, 'edit'])->name('skills.edit');
    Route::put('skills', [SkillController::class, 'update'])->name('skills.update');

    Route::resource('tech-skills', TechSkillController::class);
    Route::post('tech-skills/bulk-delete', [TechSkillController::class, 'bulkDelete'])->name('tech-skills.bulk-delete');

    Route::match(['post', 'patch', 'put'], 'work-histories/reorder', [WorkHistoryController::class, 'reorder'])->name('work-histories.reorder');
    Route::match(['post', 'patch', 'put'], 'work-histories/order', [WorkHistoryController::class, 'reorder'])->name('work-histories.order');
    Route::match(['post', 'patch', 'put'], 'work-histories/update-order', [WorkHistoryController::class, 'reorder'])->name('work-histories.update-order');
    Route::resource('work-histories', WorkHistoryController::class)->except(['show']);
    Route::post('work-histories/bulk-delete', [WorkHistoryController::class, 'bulkDelete'])->name('work-histories.bulk-delete');

    // Activity log
    Route::get('activity', [ActivityController::class, 'index'])->name('activity.index');
});

// TEMP-TOAST-PREVIEW: throwaway route used to screenshot the toast, removed after.
Route::get('/_toast-preview', function () {
    \Illuminate\Support\Facades\Auth::setUser(new \App\Models\User([
        'name' => 'Preview Admin',
        'email' => 'preview@example.com',
        'is_admin' => true,
    ]));
    session()->flash('success', 'Profile card updated.');
    return app(\App\Http\Controllers\Admin\DashboardController::class)->index();
});
