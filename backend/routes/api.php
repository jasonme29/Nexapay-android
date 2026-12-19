<?php

use Illuminate\\Support\\Facades\\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', function () {
        return response()->json([
            'service' => 'NEXAPAY Platform API',
            'status' => 'operational',
            'api_version' => 'v1',
            'environment' => app()->environment(),
        ]);
    });

    // Authenticated business operations are registered in the next implementation slice.
});