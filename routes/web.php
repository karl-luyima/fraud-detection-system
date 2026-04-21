<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TransactionController;

// Homepage → redirect to transactions dashboard
Route::get('/', function () {
    return redirect('/transactions');
});

// Transactions dashboard (GET)
Route::get('/transactions', [TransactionController::class, 'index']);

// Fraud prediction endpoint (POST)
Route::post('/transactions/predict', [TransactionController::class, 'predict']);