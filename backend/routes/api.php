<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DeviceActivationController;
use App\Http\Controllers\Api\V1\AuditController;
use App\Http\Controllers\Api\V1\BudgetController;
use App\Http\Controllers\Api\V1\ConditionalPaymentController;
use App\Http\Controllers\Api\V1\LedgerController;
use App\Http\Controllers\Api\V1\FamilyBankController;
use App\Http\Controllers\Api\V1\FxController;
use App\Http\Controllers\Api\V1\MerchantInventoryController;
use App\Http\Controllers\Api\V1\MerchantContactController;
use App\Http\Controllers\Api\V1\MerchantDashboardController;
use App\Http\Controllers\Api\V1\MerchantCreditController;
use App\Http\Controllers\Api\V1\MerchantSalesOrderController;
use App\Http\Controllers\Api\V1\MerchantQrController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\LinkedAccountController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\SafePayController;
use App\Http\Controllers\Api\V1\StaffController;
use App\Http\Controllers\Api\V1\SavingsGoalController;
use App\Http\Controllers\Api\V1\SmartPayController;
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

    Route::post('/devices/activate', [DeviceActivationController::class, 'redeem'])->middleware('throttle:5,1');

    Route::post('/webhooks/chapa', [PaymentController::class, 'chapaWebhook'])->middleware('throttle:120,1');

    Route::prefix('auth')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
        Route::middleware('auth:sanctum')->group(function (): void {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/sessions', [AuthController::class, 'sessions']);
            Route::delete('/sessions/{sessionId}', [AuthController::class, 'revokeSession']);
            Route::post('/sessions/revoke-others', [AuthController::class, 'revokeOtherSessions'])->middleware('throttle:5,1');
        });
    });

    Route::post('/staff/invitations/accept', [StaffController::class, 'acceptInvitation'])->middleware('throttle:5,1');
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/devices/activation-codes', [DeviceActivationController::class, 'issue'])->middleware('throttle:5,1');
        Route::get('/staff', [StaffController::class, 'index']);
        Route::post('/staff', [StaffController::class, 'store'])->middleware('throttle:10,1');
        Route::post('/staff/invitations', [StaffController::class, 'invite'])->middleware('throttle:10,1');
        Route::patch('/staff/{userId}/status', [StaffController::class, 'updateStatus']);

        Route::get('/providers', [PaymentController::class, 'providers']);
        Route::get('/audit/events', [AuditController::class, 'index']);
        Route::get('/conditional-payments', [ConditionalPaymentController::class, 'index']);
        Route::post('/conditional-payments', [ConditionalPaymentController::class, 'store'])->middleware('throttle:10,1');
        Route::post('/conditional-payments/accept-seller', [ConditionalPaymentController::class, 'acceptSeller'])->middleware('throttle:5,1');
        Route::get('/conditional-payments/{transactionId}', [ConditionalPaymentController::class, 'show']);
        Route::post('/conditional-payments/{transactionId}/cancel', [ConditionalPaymentController::class, 'cancel'])->middleware('throttle:10,1');
        Route::get('/family/spaces', [FamilyBankController::class, 'index']);
        Route::post('/family/spaces', [FamilyBankController::class, 'store'])->middleware('throttle:10,1');
        Route::post('/family/spaces/{familySpaceId}/invitations', [FamilyBankController::class, 'invite'])->middleware('throttle:10,1');
        Route::post('/family/invitations/accept', [FamilyBankController::class, 'acceptInvitation'])->middleware('throttle:5,1');
        Route::post('/family/spaces/{familySpaceId}/budgets', [FamilyBankController::class, 'storeBudget'])->middleware('throttle:20,1');
        Route::delete('/family/spaces/{familySpaceId}/members/{membershipId}', [FamilyBankController::class, 'removeMember']);
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::patch('/notifications/{notificationId}/read', [NotificationController::class, 'markRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->middleware('throttle:20,1');
        Route::get('/merchant/dashboard', [MerchantDashboardController::class, 'show']);
        Route::get('/merchant/qr-codes', [MerchantQrController::class, 'index']);
        Route::post('/merchant/qr-codes', [MerchantQrController::class, 'store'])->middleware('throttle:20,1');
        Route::delete('/merchant/qr-codes/{qrId}', [MerchantQrController::class, 'revoke'])->middleware('throttle:20,1');
        Route::post('/qr/resolve', [MerchantQrController::class, 'resolve'])->middleware('throttle:30,1');
        Route::get('/merchant/contacts', [MerchantContactController::class, 'index']);
        Route::post('/merchant/contacts', [MerchantContactController::class, 'store'])->middleware('throttle:30,1');
        Route::patch('/merchant/contacts/{contactId}', [MerchantContactController::class, 'update'])->middleware('throttle:30,1');
        Route::delete('/merchant/contacts/{contactId}', [MerchantContactController::class, 'deactivate'])->middleware('throttle:20,1');
        Route::get('/merchant/credit/receivables', [MerchantCreditController::class, 'index']);
        Route::get('/merchant/contacts/{contactId}/credit/entries', [MerchantCreditController::class, 'entries']);
        Route::post('/merchant/contacts/{contactId}/credit/entries', [MerchantCreditController::class, 'store'])->middleware('throttle:30,1');
        Route::get('/merchant/products', [MerchantInventoryController::class, 'index']);
        Route::get('/merchant/orders', [MerchantSalesOrderController::class, 'index']);
        Route::post('/merchant/orders', [MerchantSalesOrderController::class, 'store'])->middleware('throttle:20,1');
        Route::post('/merchant/orders/{orderId}/confirm', [MerchantSalesOrderController::class, 'confirm'])->middleware('throttle:20,1');
        Route::post('/merchant/orders/{orderId}/cancel', [MerchantSalesOrderController::class, 'cancel'])->middleware('throttle:20,1');
        Route::post('/merchant/products', [MerchantInventoryController::class, 'store'])->middleware('throttle:20,1');
        Route::post('/merchant/products/{productId}/movements', [MerchantInventoryController::class, 'moveStock'])->middleware('throttle:30,1');
        Route::get('/merchant/products/{productId}/movements', [MerchantInventoryController::class, 'history']);
        Route::get('/budgets', [BudgetController::class, 'index']);
        Route::post('/budgets', [BudgetController::class, 'store'])->middleware('throttle:20,1');
        Route::get('/universal-money/providers', [LinkedAccountController::class, 'providers']);
        Route::get('/universal-money/accounts', [LinkedAccountController::class, 'index']);
        Route::get('/universal-money/summary', [LinkedAccountController::class, 'summary']);
        Route::get('/fx/quote', [FxController::class, 'quote'])->middleware('throttle:30,1');
        Route::post('/universal-money/accounts', [LinkedAccountController::class, 'requestConnection'])->middleware('throttle:10,1');
        Route::delete('/universal-money/accounts/{accountId}', [LinkedAccountController::class, 'revoke']);
        Route::post('/smartpay/assistant', [SmartPayController::class, 'assistant'])->middleware('throttle:30,1');
        Route::get('/smartpay/spending', [SmartPayController::class, 'spending']);
        Route::get('/savings/goals', [SavingsGoalController::class, 'index']);
        Route::post('/savings/goals', [SavingsGoalController::class, 'store'])->middleware('throttle:20,1');
        Route::post('/savings/goals/{goalId}/entries', [SavingsGoalController::class, 'addEntry'])->middleware('throttle:20,1');
        Route::get('/safepay/assessments', [SafePayController::class, 'index']);
        Route::post('/safepay/assessments', [SafePayController::class, 'assess'])->middleware('throttle:20,1');
        Route::get('/payments', [PaymentController::class, 'index']);
        Route::post('/payments/checkout', [PaymentController::class, 'createCheckout'])->middleware('throttle:10,1');
        Route::get('/payments/{paymentId}', [PaymentController::class, 'show']);

        Route::get('/ledger/accounts', [LedgerController::class, 'accounts']);
        Route::post('/ledger/accounts', [LedgerController::class, 'createAccount']);
        Route::get('/ledger/transactions', [LedgerController::class, 'transactions']);
        Route::get('/ledger/balances', [LedgerController::class, 'balances']);
        Route::post('/ledger/journals', [LedgerController::class, 'postJournal']);
    });
});
