<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UpdateController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\TestDbController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| Routes are organized, grouped, and optimized for maintainability.
|
*/

// --------------------------
// Public/Utility Routes
// --------------------------

Route::get('/calculateAverageCost', [UpdateController::class, 'calculateAverageCost']);
Route::get('/updateSaleDetailId', [UpdateController::class, 'updateSaleDetailId']);
Route::get('/setMovingAvgCost', [UpdateController::class, 'setMovingAvgCost']);
Route::get('/updateIdentifiers', [UpdateController::class, 'updateIdentifiers']);
Route::get('/runCommands', [UpdateController::class, 'runCommands'])->name('runCommands');

// Tracking routes
Route::prefix('tracking')->group(function () {
     Route::get('/{any?}', [TrackController::class, 'viewTracking'])
        ->where('any', '.*')
        ->name('tracking');
    Route::post('/search', [TrackController::class, 'track'])->name('tracking.search');
});

// API routes
Route::prefix('api')->group(function () {
    Route::get('/track/{tracking_number}', [TrackController::class, 'track']);
});

// Authentication
Route::post('/login', [LoginController::class, 'login'])->middleware('Is_Active');

// Show login form
Route::get('/login', [LoginController::class, function(){
    return view('auth.login');
}])->name('login');

// Password reset
Route::get('password/find/{token}', [PasswordResetController::class, 'find']);

// --------------------------
// Setup Routes
// --------------------------

$installed = Storage::disk('public')->exists('installed');

if (!$installed) {
    Route::prefix('setup')->group(function () {
        Route::get('/', [SetupController::class, 'viewCheck'])->name('setup');

        Route::get('/step-1', [SetupController::class, 'viewStep1']);
        Route::post('/step-2', [SetupController::class, 'setupStep1'])->name('setupStep1');
        Route::post('/testDB', [TestDbController::class, 'testDB'])->name('testDB');
        Route::get('/step-2', [SetupController::class, 'viewStep2']);

        Route::get('/step-3', [SetupController::class, 'viewStep3']);
        Route::post('/step-3', [SetupController::class, 'setupStep2'])->name('setupStep2');

        Route::post('/step-4', [SetupController::class, 'setupStep3'])->name('setupStep3');
        Route::get('/step-5', [SetupController::class, 'viewStep4']);
        Route::post('/step-5', [SetupController::class, 'storeStep4'])->name('setupStep4');

        Route::post('/lastStep', [SetupController::class, 'lastStep'])->name('lastStep');
        Route::get('/lastStep', fn() => redirect('/setup', 301));

        Route::get('/finish', fn() => view('setup.finishedSetup'));

        // Utility setup routes
        Route::get('/getNewAppKey', [SetupController::class, 'getNewAppKey'])->name('getNewAppKey');
        Route::get('/getPassport', [SetupController::class, 'getPassport'])->name('getPassport');
        Route::get('/getMegrate', [SetupController::class, 'getMegrate'])->name('getMegrate');
    });
} else {
    Route::any('/setup/{any}', fn() => abort(403));
}

// --------------------------
// Expired Middleware Route
// --------------------------
Route::get('/expired', fn() => view('expired'))->name('expired');

// --------------------------
// Authenticated Routes
// --------------------------
Route::middleware(['auth', 'Is_Active', 'check.expiration'])->group(function () {
    
    // Default Vue app catch-all route
    Route::get('/{vue?}', function () {
        $installed = Storage::disk('public')->exists('installed');
        if (!$installed) return redirect('/setup');
        return view('layouts.master');
    })->where('vue', '^(?!api|setup|update|password).*$');


    // Update routes
    Route::prefix('update')->group(function () {
        Route::get('/', [UpdateController::class, 'viewStep1']);
        Route::get('/finish', fn() => view('update.finishedUpdate'));
        Route::post('/lastStep', [UpdateController::class, 'lastStep'])->name('update_lastStep');
    });
});

