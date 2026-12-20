<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SmartPayController extends Controller
{
    public function spending(Request $request): JsonResponse
    {
        abort_unless(in_array($request->user()->role, ['owner', 'accountant', 'auditor'], true), 403, 'Your role cannot access financial insights.');

        $data = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $from = isset($data['from']) ? CarbonImmutable::parse($data['from'])->startOfDay() : CarbonImmutable::now()->startOfMonth();
        $to = isset($data['to']) ? CarbonImmutable::parse($data['to'])->endOfDay() : CarbonImmutable::now()->endOfDay();

        $rows = DB::table('ledger_entries as entry')
            ->join('ledger_transactions as journal', 'journal.id', '=', 'entry.ledger_transaction_id')
            ->join('ledger_accounts as account', 'account.id', '=', 'entry.ledger_account_id')
            ->where('journal.organization_id', $request->user()->organization_id)
            ->where('account.organization_id', $request->user()->organization_id)
            ->where('journal.status', 'posted')
            ->whereNotNull('journal.posted_at')
            ->whereBetween('journal.posted_at', [$from, $to])
            ->select(['account.name', 'account.account_type', 'account.currency'])
            ->selectRaw("SUM(CASE WHEN entry.side = 'debit' THEN entry.amount_minor ELSE 0 END) AS debit_minor")
            ->selectRaw("SUM(CASE WHEN entry.side = 'credit' THEN entry.amount_minor ELSE 0 END) AS credit_minor")
            ->groupBy('account.name', 'account.account_type', 'account.currency')
            ->orderBy('account.currency')
            ->orderBy('account.name')
            ->get();

        $currencies = [];
        foreach ($rows->groupBy('currency') as $currency => $currencyRows) {
            $income = 0;
            $expenses = 0;
            $categories = [];
            foreach ($currencyRows as $row) {
                $debit = (int) $row->debit_minor;
                $credit = (int) $row->credit_minor;
                if ($row->account_type === 'income') {
                    $income += max(0, $credit - $debit);
                } elseif ($row->account_type === 'expense') {
                    $amount = max(0, $debit - $credit);
                    $expenses += $amount;
                    $categories[] = ['category' => $row->name, 'amount_minor' => $amount];
                }
            }
            $currencies[] = [
                'currency' => $currency,
                'income_minor' => $income,
                'expenses_minor' => $expenses,
                'net_minor' => $income - $expenses,
                'expense_categories' => $categories,
            ];
        }

        return response()->json([
            'period' => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'currencies' => $currencies,
            'data_scope' => 'posted NEXAPAY ledger entries only',
            'limitations' => [
                'Unlinked bank and mobile-money accounts are not included.',
                'Draft, pending and unposted transactions are excluded.',
                'This is a ledger summary, not a complete statement or forecast.',
            ],
        ]);
    }
}
