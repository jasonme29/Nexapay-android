<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\StaffController;\nuse App\Http\Controllers\Api\V1\LedgerController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', function () {
        return response()->json([
            'service' => 'NEXAPAY Platform API',
            'status' => 'operational',
            'api_version' => 'v1',
            'environment' => app()->environment(),
        ]);
    });

    Route::prefix('auth')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
        Route::middleware('auth:sanctum')->group(function (): void {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    Route::post('/staff/invitations/accept', [StaffController::class, 'acceptInvitation'])->middleware('throttle:5,1');
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/staff', [StaffController::class, 'index']);
        Route::post('/staff/invitations', [StaffController::class, 'invite'])->middleware('throttle:10,1');
        Route::patch('/staff/{userId}/status', [StaffController::class, 'updateStatus']);\n\n        Route::get('/ledger/accounts', [LedgerController::class, 'accounts']);\n        Route::post('/ledger/accounts', [LedgerController::class, 'createAccount']);\n        Route::get('/ledger/transactions', [LedgerController::class, 'transactions']);\n        Route::get('/ledger/balances', [LedgerController::class, 'balances']);\n        Route::post('/ledger/journals', [LedgerController::class, 'postJournal']);\n\n        Route::get('/ledger/accounts', [LedgerController::class, 'accounts']);\n        Route::post('/ledger/accounts', [LedgerController::class, 'createAccount']);\n        Route::get('/ledger/transactions', [LedgerController::class, 'transactions']);\n        Route::get('/ledger/balances', [LedgerController::class, 'balances']);\n        Route::post('/ledger/journals', [LedgerController::class, 'postJournal']);
    });
});
