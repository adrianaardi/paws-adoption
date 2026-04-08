<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AdoptionRequestController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminProfileController;
use Illuminate\Support\Facades\Mail;


Route::get('/test-mail', function () {
    Mail::raw('SMTP test from PAWS', function ($message) {
        $message->to('vienneblue@gmail.com')
                ->subject('PAWS SMTP Test');
    });

    return 'Mail sent!';
});/*
|--------------------------------------------------------------------------
| Public Routes (No Login Required)
|--------------------------------------------------------------------------
*/
Route::post('/adoptions/{id}/vote-approve', [AdoptionRequestController::class, 'voteApprove'])
     ->name('adoptions.vote.approve');

Route::post('/adoptions/{id}/vote-deny', [AdoptionRequestController::class, 'voteDeny'])
     ->name('adoptions.vote.deny');

     
Route::get('/', fn () => view('home'));

Route::get('/animals', [AnimalController::class, 'index']); // Animal list (view only)
Route::get('/adopt/{animal_id}', [AdoptionRequestController::class, 'create']);
Route::post('/adopt', [AdoptionRequestController::class, 'store']);

Route::get('/donate', [DonationController::class, 'create']);
Route::post('/donate', [DonationController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Staff/Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard (homepage for staff)
    Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard');

    // Profile Settings (Staff Only)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin: Manage Staff Accounts
    |--------------------------------------------------------------------------
    */
    Route::get('/profiles', [AdminProfileController::class, 'index'])->name('profiles.index');
    Route::post('/profiles/{id}/approve', [AdminProfileController::class, 'approve'])->name('profiles.approve');
    Route::post('/profiles/{id}/deny', [AdminProfileController::class, 'deny'])->name('profiles.deny');
    Route::delete('/profiles/{id}', [AdminProfileController::class, 'destroy'])->name('profiles.destroy');

    /*
    |--------------------------------------------------------------------------
    | Animal Management (Staff)
    |--------------------------------------------------------------------------
    */
    Route::get('/animals/create', [AnimalController::class, 'create']);
    Route::post('/animals', [AnimalController::class, 'store']);
    Route::get('/animals/{id}/edit', [AnimalController::class, 'edit']);
    Route::put('/animals/{id}', [AnimalController::class, 'update']);
    Route::delete('/animals/{id}', [AnimalController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | Adoption Requests (Staff)
    |--------------------------------------------------------------------------
    */
    Route::get('/adoptions', [AdoptionRequestController::class, 'index']);
    Route::get('/adoptions/{id}', [AdoptionRequestController::class, 'show'])->name('adoptions.show');
    Route::post('/adoptions/{id}/approve', [AdoptionRequestController::class, 'approve'])->name('adoptions.approve');
    Route::post('/adoptions/{id}/deny', [AdoptionRequestController::class, 'deny'])->name('adoptions.deny');

    /*
    |--------------------------------------------------------------------------
    | Donations (Staff View Only)
    |--------------------------------------------------------------------------
    */
    Route::get('/donations', [DonationController::class, 'index']);
    Route::get('/donations/export', [DonationController::class, 'export'])->name('donations.export');


    /*
    |--------------------------------------------------------------------------
    | Inventory Management (Staff)
    |--------------------------------------------------------------------------
    */
    Route::get('/inventory', [InventoryController::class, 'index']);
    Route::get('/inventory/create', [InventoryController::class, 'create']);
    Route::post('/inventory', [InventoryController::class, 'store']);
    Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit']);
    Route::put('/inventory/{id}', [InventoryController::class, 'update']);
    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy']);
     Route::post('/inventory/{id}/use', [InventoryController::class, 'useItem'])
    ->name('inventory.use');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
