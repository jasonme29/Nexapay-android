<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BudgetController extends Controller
{
    private const READ_ROLES = ['owner', 'accountant', 'auditor'];
    private const WRITE_ROLES = ['owner', 'accountant'];

    public function index(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);
        $budgets = DB::table('budgets')
            ->where('organization_id', $request->user()->organization_id)
            ->orderByDesc('period_start')
            ->get();

        $result = [];
        foreach ($budgets as $budget) {
            $lines = DB::table('budget_lines as line')
                ->join('ledger_accounts as account', 'account.id', '=', 'line.ledger_account_id')
                ->where('line.budget_id', $budget->id)
                ->where('account.organization_id', $request->user()->organization_id)
                ->get(['line.id', 'line.ledger_account_id', 'line.budget_amount_minor', 'account.name as category']);

            $items = [];
            foreach ($lines as $line) {
                $actual = DB::table('ledger_entries as entry')
                    ->join('ledger_transactions as journal', 'journal.id', '=', 'entry.ledger_transaction_id')
                    ->where('journal.organization_id', $request->user()->organization_id)
                    ->where('journal.status', 'posted')
                    ->whereBetween('journal.posted_at', [$budget->period_start.' 00:00:00', $budget->period_end.' 23:59:59'])
                    ->where('entry.ledger_account_id', $line->ledger_account_id)
                    ->selectRaw("COALESCE(SUM(CASE WHEN entry.side = 'debit' THEN entry.amount_minor ELSE -entry.amount_minor END), 0) AS actual_minor")
                    ->value('actual_minor');

                $items[] = [
                    'id' => $line->id,
                    'ledger_account_id' => $line->ledger_account_id,
                    'category' => $line->category,
                    'budget_amount_minor' => (int) $line->budget_amount_minor,
                    'actual_amount_minor' => max(0, (int) $actual),
                    'remaining_minor' => (int) $line->budget_amount_minor - max(0, (int) $actual),
                ];
            }

            $result[] = [
                'id' => $budget->id,
                'name' => $budget->name,
                'currency' => $budget->currency,
                'period_start' => $budget->period_start,
                'period_end' => $budget->period_end,
                'lines' => $items,
            ];
        }

        return response()->json(['budgets' => $result]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'period_start' => ['required', 'date_format:Y-m-d'],
            'period_end' => ['required', 'date_format:Y-m-d', 'after_or_equal:period_start'],
            'lines' => ['required', 'array', 'min:1', 'max:50'],
            'lines.*.ledger_account_id' => ['required', 'uuid'],
            'lines.*.budget_amount_minor' => ['required', 'integer', 'min:1', 'max:100000000000'],
        ]);

        $organizationId = $request->user()->organization_id;
        $accountIds = collect($data['lines'])->pluck('ledger_account_id')->unique()->values();
        $accounts = DB::table('ledger_accounts')
            ->where('organization_id', $organizationId)
            ->whereIn('id', $accountIds)
            ->where('account_type', 'expense')
            ->where('currency', $data['currency'])
            ->where('is_active', true)
            ->pluck('id');

        if ($accounts->count() !== $accountIds->count()) {
            throw ValidationException::withMessages(['lines' => ['Every budget category must be an active expense account in this organization and currency.']]);
        }

        $id = (string) Str::uuid();
        DB::transaction(function () use ($data, $request, $organizationId, $id): void {
            DB::table('budgets')->insert([
                'id' => $id,
                'organization_id' => $organizationId,
                'name' => trim($data['name']),
                'currency' => $data['currency'],
                'period_start' => $data['period_start'],
                'period_end' => $data['period_end'],
                'created_by' => $request->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            foreach ($data['lines'] as $line) {
                DB::table('budget_lines')->insert([
                    'id' => (string) Str::uuid(),
                    'budget_id' => $id,
                    'ledger_account_id' => $line['ledger_account_id'],
                    'budget_amount_minor' => $line['budget_amount_minor'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return response()->json(['message' => 'Budget created.', 'budget_id' => $id], 201);
    }

    private function requireRole(Request $request, array $roles): void
    {
        abort_unless(in_array($request->user()->role, $roles, true), 403, 'Your role cannot access budget planning.');
    }
}
