<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\ConsultationController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\MilestoneController;
use App\Http\Controllers\Student\RecommendationController;
use App\Http\Controllers\Student\SupervisorRequestController;
use App\Http\Controllers\Student\TopicScreeningController;
use App\Http\Controllers\Supervisor\DashboardController as SupervisorDashboard;
use App\Http\Controllers\Supervisor\ProfileController as SupervisorProfile;
use App\Http\Controllers\Supervisor\RequestManagementController;
use App\Http\Controllers\Supervisor\SlotController;
use App\Http\Controllers\Supervisor\SubmissionReviewController;
use App\Http\Controllers\Coordinator\AllocationController;
use App\Http\Controllers\Coordinator\AnnouncementController;
use App\Http\Controllers\Coordinator\DashboardController as CoordinatorDashboard;
use App\Http\Controllers\Coordinator\MilestoneAdminController;
use App\Http\Controllers\Coordinator\PastFypController;
use App\Http\Controllers\Coordinator\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

if (app()->environment('local')) {
    Route::get('/demo-login/{role}', [\App\Http\Controllers\DemoLoginController::class, 'login'])
        ->whereIn('role', ['student', 'student-csp600', 'supervisor', 'coordinator'])
        ->name('demo.login');
}

Route::get('/dashboard', [StudentDashboard::class, 'index'])
    ->middleware(['auth', 'role:student'])
    ->name('dashboard');

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/screening', [TopicScreeningController::class, 'index'])->name('screening.index');
    Route::post('/screening', [TopicScreeningController::class, 'check'])->name('screening.check');
    Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');
    Route::post('/recommendations', [RecommendationController::class, 'recommend'])->name('recommendations.check');
    Route::get('/requests', [SupervisorRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/new/{supervisor}', [SupervisorRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [SupervisorRequestController::class, 'store'])->name('requests.store');
    Route::get('/milestones', [MilestoneController::class, 'index'])->name('milestones.index');
    Route::post('/milestones/{milestone}/submit', [MilestoneController::class, 'store'])->name('milestones.submit');
    Route::get('/consultations', [ConsultationController::class, 'index'])->name('consultations.index');
    Route::post('/consultations/book', [ConsultationController::class, 'book'])->name('consultations.book');
    Route::post('/consultations/{consultation}/cancel', [ConsultationController::class, 'cancel'])->name('consultations.cancel');
});

Route::get('/supervisor', [SupervisorDashboard::class, 'index'])
    ->middleware(['auth', 'role:supervisor'])
    ->name('supervisor.dashboard');

Route::middleware(['auth', 'role:supervisor'])->prefix('supervisor')->name('supervisor.')->group(function () {
    Route::get('/requests', [RequestManagementController::class, 'index'])->name('requests.index');
    Route::post('/requests/{supervisorRequest}/decide', [RequestManagementController::class, 'decide'])->name('requests.decide');
    Route::get('/submissions', [SubmissionReviewController::class, 'index'])->name('submissions.index');
    Route::post('/submissions/{submission}/review', [SubmissionReviewController::class, 'review'])->name('submissions.review');
    Route::get('/submissions/{submission}/download', [SubmissionReviewController::class, 'download'])->name('submissions.download');
    Route::get('/slots', [SlotController::class, 'index'])->name('slots.index');
    Route::post('/slots', [SlotController::class, 'store'])->name('slots.store');
    Route::delete('/slots/{slot}', [SlotController::class, 'destroy'])->name('slots.destroy');
    Route::post('/consultations/{consultation}/accept', [SlotController::class, 'accept'])->name('consultations.accept');
    Route::post('/consultations/{consultation}/decline', [SlotController::class, 'decline'])->name('consultations.decline');
    Route::post('/consultations/{consultation}/log', [SlotController::class, 'log'])->name('consultations.log');
    Route::get('/profile', [SupervisorProfile::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [SupervisorProfile::class, 'update'])->name('profile.update');
});

Route::get('/coordinator', [CoordinatorDashboard::class, 'index'])
    ->middleware(['auth', 'role:coordinator'])
    ->name('coordinator.dashboard');

Route::middleware(['auth', 'role:coordinator'])->prefix('coordinator')->name('coordinator.')->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    Route::get('/allocation', [AllocationController::class, 'index'])->name('allocation.index');
    Route::post('/allocation/{student}/assign', [AllocationController::class, 'assign'])->name('allocation.assign');
    Route::post('/allocation/{student}/unassign', [AllocationController::class, 'unassign'])->name('allocation.unassign');
    Route::get('/milestones', [MilestoneAdminController::class, 'index'])->name('milestones.index');
    Route::post('/milestones', [MilestoneAdminController::class, 'store'])->name('milestones.store');
    Route::put('/milestones/{milestone}', [MilestoneAdminController::class, 'update'])->name('milestones.update');
    Route::delete('/milestones/{milestone}', [MilestoneAdminController::class, 'destroy'])->name('milestones.destroy');
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::get('/past-fyps', [PastFypController::class, 'index'])->name('past-fyps.index');
    Route::post('/past-fyps', [PastFypController::class, 'store'])->name('past-fyps.store');
    Route::get('/past-fyps/{pastFypProject}/edit', [PastFypController::class, 'edit'])->name('past-fyps.edit');
    Route::put('/past-fyps/{pastFypProject}', [PastFypController::class, 'update'])->name('past-fyps.update');
    Route::delete('/past-fyps/{pastFypProject}', [PastFypController::class, 'destroy'])->name('past-fyps.destroy');
    Route::post('/past-fyps/import', [PastFypController::class, 'import'])->name('past-fyps.import');
    Route::get('/reports/progress/csv', [CoordinatorDashboard::class, 'exportCsv'])->name('reports.progress.csv');
    Route::get('/reports/progress/pdf', [CoordinatorDashboard::class, 'exportPdf'])->name('reports.progress.pdf');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
});

require __DIR__.'/auth.php';
