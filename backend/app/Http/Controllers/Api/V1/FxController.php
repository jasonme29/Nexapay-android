<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Fx\IndicativeExchangeRateService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FxController extends Controller
{
    public function quote(Request $request, IndicativeExchangeRateService $rates): JsonResponse
    {
        $data = $request->validate([
            'base_currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'quote_currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'amount_minor' => ['required', 'integer', 'min:1', 'max:100000000000'],
        ]);

        return response()->json([
            'quote' => $rates->quote($data['base_currency'], $data['quote_currency'], (int) $data['amount_minor']),
        ]);
    }
}
