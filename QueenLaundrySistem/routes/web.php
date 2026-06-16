<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ============ AUTH ============

Route::get('/debug-session', function () {
    return response()->json([
        'user' => auth()->user(),
        'session_id' => session()->getId(),
        'guard' => config('auth.defaults.guard'),
    ]);
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'loginWeb'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logoutWeb'])->name('logout');

Route::get('/', function () {
    return redirect()->route('login');
});

// ============ WEB ROUTES PROTECTED ============
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CUSTOMER
    Route::get('/customers', [CustomerController::class, 'indexWeb'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'createWeb'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'storeWeb'])->name('customers.store');
    Route::get('/customers/{id}/edit', [CustomerController::class, 'editWeb'])->name('customers.edit');
    Route::put('/customers/{id}', [CustomerController::class, 'updateWeb'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroyWeb'])->name('customers.destroy');

    // SERVICE
    Route::get('/services', [ServiceController::class, 'indexWeb'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'createWeb'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'storeWeb'])->name('services.store');
    Route::get('/services/{id}/edit', [ServiceController::class, 'editWeb'])->name('services.edit');
    Route::put('/services/{id}', [ServiceController::class, 'updateWeb'])->name('services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroyWeb'])->name('services.destroyWeb');

    // TRANSACTION
    Route::get('/transactions', [TransactionController::class, 'indexWeb'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'createWeb'])->name('transactions.create');
    Route::get('/transactions/report', [TransactionController::class, 'reportWeb'])->name('transactions.report');
    Route::post('/transactions', [TransactionController::class, 'storeWeb'])->name('transactions.store');
    Route::get('/transactions/{id}', [TransactionController::class, 'showWeb'])->name('transactions.show');
    Route::get('/transactions/{id}/edit', [TransactionController::class, 'editWeb'])->name('transactions.edit');
    Route::put('/transactions/{id}', [TransactionController::class, 'updateWeb'])->name('transactions.update');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroyWeb'])->name('transactions.destroy');
    Route::put('/transactions/{id}/status', [TransactionController::class, 'updateStatusWeb'])->name('transactions.updateStatus');

    // PERBAIKAN: Gunakan PATCH untuk payment-status
    Route::patch('/transactions/{id}/payment-status', [TransactionController::class, 'updatePaymentStatus'])->name('transactions.updatePaymentStatus');
});

// ============ API ROUTES (untuk Mobile) ============
Route::prefix('api')->group(function () {
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::put('/transactions/{id}/status', [TransactionController::class, 'updateStatus']);
    Route::get('/status-laundry', [TransactionController::class, 'statusLaundry'])->middleware('auth:sanctum');
    Route::post('/transactions/{id}/payment-proof', [TransactionController::class, 'uploadPaymentProof'])->middleware('auth:sanctum');
});