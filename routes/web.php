<?php

use App\Http\Controllers\ConsentController;
use App\Http\Controllers\ConsentStaffController;
use App\Http\Middleware\RequireConsentStaff;
use Illuminate\Support\Facades\Route;

Route::view('/', 'eyedle.home')->name('home');
Route::view('/work', 'eyedle.work')->name('work');
Route::view('/about', 'eyedle.about')->name('about');
Route::view('/contact', 'eyedle.contact')->name('contact');
Route::view('/aftercare', 'eyedle.aftercare')->name('aftercare');

Route::redirect('/my-work', '/work', 301);
Route::redirect('/contact-me', '/contact', 301);
Route::redirect('/aftercare-instructions', '/aftercare', 301);

Route::middleware('cache.headers:private;no_store')->group(function (): void {
    Route::view('/consent', 'eyedle.consent')->name('consent.form');
    Route::post('/consent', [ConsentController::class, 'store'])->middleware('throttle:8,1')->name('consent.store');
    Route::view('/consent/received', 'eyedle.consent-received')->name('consent.received');

    Route::view('/staff/login', 'eyedle.staff.login')->name('login');
    Route::post('/staff/login', [ConsentStaffController::class, 'login'])->middleware('throttle:5,1')->name('staff.login');
    Route::post('/staff/logout', [ConsentStaffController::class, 'logout'])->middleware('auth')->name('staff.logout');

    Route::middleware(['auth', RequireConsentStaff::class])->prefix('staff/consents')->group(function (): void {
        Route::get('/', [ConsentStaffController::class, 'index'])->name('staff.records');
        Route::get('/{record}', [ConsentStaffController::class, 'show'])->whereNumber('record')->name('staff.record');
        Route::get('/{record}/download', [ConsentStaffController::class, 'download'])->whereNumber('record')->name('staff.download');
        Route::get('/{record}/identification', [ConsentStaffController::class, 'identification'])->whereNumber('record')->name('staff.identification');
    });
});
