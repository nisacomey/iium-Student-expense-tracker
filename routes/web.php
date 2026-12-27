<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BudgetController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Authenticated routes
Route::middleware(['auth'])->group(function () {

    // Expenses
    Route::resource('expenses', ExpenseController::class)
        ->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ]);

    // Monthly Budget
    Route::get('/budget', [BudgetController::class, 'index'])
        ->name('budget.index');

    Route::post('/budget', [BudgetController::class, 'store'])
        ->name('budget.store');

    // Settings
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')
        ->name('settings.profile');

    Volt::route('settings/password', 'settings.password')
        ->name('settings.password');

    Volt::route('settings/appearance', 'settings.appearance')
        ->name('settings.appearance');

    // Media / Saving Tips
    Route::get('/tips', function () {
        return view('tips');
    })->name('tips');
});

require __DIR__.'/auth.php';
