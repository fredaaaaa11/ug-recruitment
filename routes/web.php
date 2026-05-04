<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Applicant\PostingController;
use App\Http\Controllers\Applicant\ApplicationController;
use App\Http\Controllers\Applicant\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostingController as AdminPostingController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\ShortlistController;
use App\Http\Controllers\Admin\TestController;
use App\Http\Controllers\Admin\InterviewController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\BankDetailController;
 use App\Http\Controllers\Auth\ChangePinController;

Route::get('/', fn() => redirect()->route('login'));

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register',             [RegisterController::class, 'showStep'])->name('register');
    Route::post('/register/account',    [RegisterController::class, 'storeAccount'])->name('register.account');
    Route::post('/register/personal',   [RegisterController::class, 'storePersonal'])->name('register.personal');
    Route::post('/register/education',  [RegisterController::class, 'storeEducation'])->name('register.education');
    Route::post('/register/employment', [RegisterController::class, 'storeEmployment'])->name('register.employment');
    Route::post('/register/referees',   [RegisterController::class, 'storeReferees'])->name('register.referees');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

   

Route::middleware('auth')->group(function () {
    Route::get('/change-pin', [ChangePinController::class, 'show'])->name('change-pin');
    Route::post('/change-pin', [ChangePinController::class, 'update'])->name('change-pin.update');
});

// ─── Applicant ────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:applicant'])->prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/dashboard', fn() => view('applicant.dashboard'))->name('dashboard');

    // Postings
    Route::get('/postings',               [PostingController::class, 'index'])->name('postings.index');
    Route::get('/postings/{posting}',     [PostingController::class, 'show'])->name('postings.show');
    Route::post('/postings/{posting}/apply', [PostingController::class, 'apply'])->name('postings.apply');

    // Applications
    Route::get('/applications',                          [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}',            [ApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/accept',    [ApplicationController::class, 'accept'])->name('applications.accept');

    // Profile
    Route::get('/profile',      [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',      [ProfileController::class, 'update'])->name('profile.update');

    // Bank details
    Route::get('/bank-details',  [ProfileController::class, 'bankDetails'])->name('bank-details');
    Route::post('/bank-details', [ProfileController::class, 'storeBankDetails'])->name('bank-details.store');
});

// ─── Admin ────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:rps,head_rps'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/appointments/{appointment}/employment', [AppointmentController::class, 'setEmploymentDetails'])->name('appointments.employment');
    Route::post('/appointments/{appointment}/ug-email', [AppointmentController::class, 'createUgEmail'])->name('appointments.ug-email');
    Route::get('/applications/{application}/print', [AdminApplicationController::class, 'printForm'])->name('applications.print');
    Route::post('/postings/{posting}/criteria', [AdminPostingController::class, 'storeCriteria'])->name('postings.criteria.store');
Route::delete('/postings/{posting}/criteria/{criterion}', [AdminPostingController::class, 'destroyCriteria'])->name('postings.criteria.destroy');
Route::post('/postings/{posting}/auto-shortlist', [ShortlistController::class, 'autoShortlist'])->name('shortlist.auto');
    // Postings
    Route::resource('postings', AdminPostingController::class);

    // Applications
    Route::get('/applications',                           [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}',             [AdminApplicationController::class, 'show'])->name('applications.show');
    Route::patch('/applications/{application}/status',    [AdminApplicationController::class, 'updateStatus'])->name('applications.status');

    // Shortlisting
    Route::get('/postings/{posting}/shortlist',           [ShortlistController::class, 'index'])->name('shortlist.index');
    Route::post('/postings/{posting}/shortlist/qualify',  [ShortlistController::class, 'qualify'])->name('shortlist.qualify');
    Route::post('/postings/{posting}/shortlist/reject',   [ShortlistController::class, 'reject'])->name('shortlist.reject');

    // Tests
    Route::get('/postings/{posting}/test',    [TestController::class, 'show'])->name('tests.show');
    Route::post('/postings/{posting}/test',   [TestController::class, 'schedule'])->name('tests.schedule');
    Route::delete('/postings/{posting}/test', [TestController::class, 'cancel'])->name('tests.cancel');

    // Interviews
    Route::get('/postings/{posting}/interview',           [InterviewController::class, 'show'])->name('interviews.show');
    Route::post('/postings/{posting}/interview',          [InterviewController::class, 'schedule'])->name('interviews.schedule');
    Route::delete('/postings/{posting}/interview',        [InterviewController::class, 'cancel'])->name('interviews.cancel');
    Route::post('/postings/{posting}/interview/qualify',  [InterviewController::class, 'qualify'])->name('interviews.qualify');
    Route::get('/postings/{posting}/results',             [InterviewController::class, 'results'])->name('interviews.results');
    Route::get('/applications/{application}/score',       [InterviewController::class, 'scoreForm'])->name('interviews.scoreForm');
    Route::post('/applications/{application}/score',      [InterviewController::class, 'storeScore'])->name('interviews.storeScore');

    // Appointments
    Route::get('/appointments',                                [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/applications/{application}/appoint',         [AppointmentController::class, 'appoint'])->name('appointments.appoint');
    Route::post('/appointments/{appointment}/assumption',      [AppointmentController::class, 'uploadAssumption'])->name('appointments.assumption');

    // Bank details
    Route::get('/bank-details',                          [BankDetailController::class, 'index'])->name('bank-details.index');
    Route::post('/bank-details/{bankDetail}/approve',    [BankDetailController::class, 'approve'])->name('bank-details.approve');
});