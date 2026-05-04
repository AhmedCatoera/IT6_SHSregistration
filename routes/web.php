<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDocumentTypeController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminSchoolYearController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Registrar\RegistrarDashboardController;
use App\Http\Controllers\Registrar\RegistrarDocumentValidationController;
use App\Http\Controllers\Registrar\RegistrarExportController;
use App\Http\Controllers\Registrar\RegistrarNotificationController;
use App\Http\Controllers\Registrar\RegistrarRegistrationController;
use App\Http\Controllers\Registrar\RegistrarReportController;
use App\Http\Controllers\RegistrationWizardController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentDocumentController;
use App\Http\Controllers\Student\StudentNotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'index'])->name('landing');

Route::get('/register', [RegistrationWizardController::class, 'create'])->name('register');
Route::get('/register/check-lrn', [RegistrationWizardController::class, 'checkLrn'])->name('register.check-lrn');
Route::post('/register', [RegistrationWizardController::class, 'store'])
    ->middleware('registration.open')
    ->name('register.store');
Route::view('/register/success', 'register.success')->name('register.success');

Route::middleware('auth')->group(function () {
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])->name('notifications.poll');

    Route::middleware('student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::post('/intent-progress', [StudentDashboardController::class, 'intentProgress'])->name('intent-progress');

        Route::get('/documents', [StudentDocumentController::class, 'index'])->name('documents.index');
        Route::post('/documents/{document}/resubmit', [StudentDocumentController::class, 'resubmit'])->name('documents.resubmit');
        Route::get('/documents/{document}/view', [StudentDocumentController::class, 'view'])->name('documents.view');

        Route::get('/notifications', [StudentNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/read', [StudentNotificationController::class, 'markRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [StudentNotificationController::class, 'markAllRead'])->name('notifications.readAll');
    });

    Route::middleware('registrar')->prefix('registrar')->name('registrar.')->group(function () {
        Route::get('/dashboard', [RegistrarDashboardController::class, 'index'])->name('dashboard');

        Route::get('/registrations', [RegistrarRegistrationController::class, 'index'])->name('registrations.index');
        Route::get('/registrations/{registration}', [RegistrarRegistrationController::class, 'show'])->name('registrations.show');
        Route::post('/registrations/{registration}/approve', [RegistrarRegistrationController::class, 'approve'])->name('registrations.approve');
        Route::post('/registrations/{registration}/reject', [RegistrarRegistrationController::class, 'reject'])->name('registrations.reject');
        Route::post('/registrations/{registration}/revision', [RegistrarRegistrationController::class, 'requestRevision'])->name('registrations.revision');
        Route::post('/registrations/{registration}/archive', [RegistrarRegistrationController::class, 'archive'])->name('registrations.archive');
        Route::post('/registrations/{registration}/restore', [RegistrarRegistrationController::class, 'restore'])->name('registrations.restore');
        Route::post('/registrations/{registration}/progress', [RegistrarRegistrationController::class, 'progress'])->name('registrations.progress');

        Route::post('/documents/{document}/validate', [RegistrarDocumentValidationController::class, 'validateDocument'])->name('documents.validate');
        Route::get('/documents/{document}/view', [RegistrarDocumentValidationController::class, 'viewDocument'])->name('documents.view');

        Route::get('/reports', [RegistrarReportController::class, 'index'])->name('reports');
        Route::get('/registrations/{registration}/export', [RegistrarExportController::class, 'exportRegistration'])->name('registrations.export');
        Route::get('/reports/export', [RegistrarExportController::class, 'exportReport'])->name('reports.export');

        Route::get('/notifications', [RegistrarNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/read', [RegistrarNotificationController::class, 'markRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [RegistrarNotificationController::class, 'markAllRead'])->name('notifications.readAll');
    });

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::resource('school-years', AdminSchoolYearController::class);
        Route::post('/school-years/{schoolYear}/activate', [AdminSchoolYearController::class, 'activate'])->name('school-years.activate');

        Route::resource('document-types', AdminDocumentTypeController::class);
        Route::post('/document-types/{documentType}/toggle', [AdminDocumentTypeController::class, 'toggleActive'])->name('document-types.toggle');

        Route::get('/students', [AdminStudentController::class, 'index'])->name('students.index');
        Route::get('/students/{student}/edit', [AdminStudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [AdminStudentController::class, 'update'])->name('students.update');

        Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/read', [AdminNotificationController::class, 'markRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [AdminNotificationController::class, 'markAllRead'])->name('notifications.readAll');
    });
});
