<?php  

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FoodListingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\DonorController;

/*
|--------------------------------------------------------------------------
| Web Routes - Zero Waste Orbit
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Smart Role Based Dashboard Redirect
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {

        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'volunteer') {
            return redirect()->route('volunteer.dashboard');
        }

        return redirect()->route('donor.dashboard');

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');


    // =========================
    // ADMIN PANEL
    // =========================
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/manage-food', [AdminController::class, 'manageFood'])->name('manage.food');

        Route::post('/approve-food/{id}', [AdminController::class, 'approveFood'])->name('approve.food');

        Route::delete('/reject-food/{id}', [AdminController::class, 'rejectFood'])->name('reject.food');

        Route::get('/users', [AdminController::class, 'users'])->name('users');

        Route::get('/users/{id}', [AdminController::class, 'showUser'])->name('users.show');

        Route::get('/system-overview', [AdminController::class, 'systemOverview'])->name('system.overview');
    });


    // =========================
    // VOLUNTEER PANEL
    // =========================
    Route::get('/volunteer/dashboard', [VolunteerController::class, 'dashboard'])
        ->name('volunteer.dashboard');

    Route::post('/volunteer/accept/{id}', [VolunteerController::class, 'acceptPickup'])
        ->name('volunteer.accept');

    Route::post('/volunteer/complete/{id}', [VolunteerController::class, 'markCompleted'])
        ->name('volunteer.complete');

    Route::get('/volunteer/history', [App\Http\Controllers\Volunteer\VolunteerHistoryController::class, 'index'])
        ->name('volunteer.history');

    Route::post('/volunteer/verify-otp/{id}', [VolunteerController::class, 'verifyPickupOtp'])
        ->name('volunteer.verify.otp');


    // =========================
    // DONOR PANEL
    // =========================
    Route::get('/donor/dashboard', [DonorController::class, 'dashboard'])
        ->name('donor.dashboard');

    Route::get('/donor/create', [DonorController::class, 'create'])
        ->name('donor.create');

    Route::post('/donor/store', [DonorController::class, 'store'])
        ->name('donor.store');

    Route::get('/donor/food/{id}', [DonorController::class, 'show'])
        ->name('donor.show');

    Route::get('/donor/edit/{id}', [DonorController::class, 'edit'])
        ->name('donor.edit');

    Route::post('/donor/update/{id}', [DonorController::class, 'update'])
        ->name('donor.update');

    Route::delete('/donor/delete/{id}', [DonorController::class, 'destroy'])
        ->name('donor.delete');

    Route::get('/donor/listings', [DonorController::class, 'listings'])
        ->name('donor.listings');


    // --------------------
    // LOGOUT
    // --------------------
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

require __DIR__.'/auth.php';