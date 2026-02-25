<?php

use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Money Tracker API Routes
|--------------------------------------------------------------------------
|
| All routes here are prefixed with /api automatically by Laravel.
| No authentication middleware is applied – as per the requirements.
|
| Endpoint overview:
|
|  POST   /api/users                              – Create a new user
|  GET    /api/users/{user}                       – View user profile (all wallets + total balance)
|  POST   /api/users/{user}/wallets               – Create a wallet for a user
|  GET    /api/users/{user}/wallets/{wallet}      – View a single wallet (balance + transactions)
|  POST   /api/wallets/{wallet}/transactions      – Add a transaction to a wallet
|
*/

// -----------------------------------------------------------------------
// User routes
// -----------------------------------------------------------------------
Route::post('/users', [UserController::class, 'store']);          // Create user
Route::get('/users/{user}', [UserController::class, 'show']);     // View user profile

// -----------------------------------------------------------------------
// Wallet routes (nested under users)
// -----------------------------------------------------------------------
Route::post('/users/{user}/wallets', [WalletController::class, 'store']);             // Create wallet
Route::get('/users/{user}/wallets/{wallet}', [WalletController::class, 'show']);      // View single wallet

// -----------------------------------------------------------------------
// Transaction routes (nested under wallets)
// -----------------------------------------------------------------------
Route::post('/wallets/{wallet}/transactions', [TransactionController::class, 'store']); // Add transaction
