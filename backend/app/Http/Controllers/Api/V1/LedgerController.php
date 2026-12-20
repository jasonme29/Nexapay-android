<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Domain\Ledger\LedgerPostingService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use RuntimeException;

class LedgerController extends Controller
{
    private const READ_ROLES = ['owner', 'accountant', 'auditor'];
    private const WRITE_ROLES = ['owner', 'accountant'];
    private const ACCOUNT_TYPES = ['asset', 'liability', 'equity', 'income', 'expense'];

    public function accounts(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);

        $accounts = DB::table('ledger_accounts')
            ->where('organization_id', $request->user()->organization_id)
            ->orderBy('account_code')
            ->get(['id', 'account_code', 'name', 'account_type', 'currency', 'is_active', 'created_at']);

        return response()->json(['accounts' => $accounts]);
    }

    public function createAccount(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);

        $data = $request->validate([
            'account_code' => ['required', 'string', 'max:32', 'regex:/^[A-Za-z0-9._-]+$/'],
            'name' => ['required', 'string', 'max:120'],
            'account_type' => ['required', 'in:asset,liability,equity,income,expense'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
        ]);

        $organizationId = $request->user()->organization_id;
        $exists = DB::table('ledger_accounts')
            ->where('organization_id', $organizationId)
            ->where('account_code', $data['account_code'])
            ->where('currency', $data['currency'])
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'account_code' => ['An account with this code and currency already exists.'],
            ]);
        }

        $id = (string) Str::uuid();
        DB::table('ledger_accounts')->insert([
            'id' => $id,
            'organization_id' => $organizationId,
            'account_code' => $data['account_code'],
            'name' => trim($data['name']),
            'account_type' => $data['account_type'],
            'currency' => $data['currency'],
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $organizationId, $request->user()->id, 'ledger.account.created', 'ledger_account', $id, [
            'account_code' => $data['account_code'],
            'account_type' => $data['account_type'],
            'currency' => $data['currency'],
        ]);

        return response()->json([
            'message' => 'Ledger account created.',
            'account' => DB::table('ledger_accounts')->where('id', $id)->first(),
        ], 201);
    }

    public function postJournal(Request $request, LedgerPostingService $ledger, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);

        $data = $request->validate([
            'reference' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:255'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'entries' => ['required', 'array', 'min:2', 'max:100'],
            'entries.*.account_id' => ['required', 'uuid'],
            'entries.*.side' => ['required', 'in:debit,credit'],
            'entries.*.amount_minor' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $journalId = $ledger->post(
                $request->user()->organization_id,
                trim($data['reference']),
                trim($data['description']),
                $data['currency'],
                $request->user()->id,
                $data['entries']
            );
        } catch (InvalidArgumentException|RuntimeException $exception) {
            throw ValidationException::withMessages([
                'entries' => [$exception->getMessage()],
            ]);
        }

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'ledger.journal.posted', 'ledger_transaction', $journalId, [
            'reference' => trim($data['reference']),
            'currency' => $data['currency'],
            'entry_count' => count($data['entries']),
        ]);

        return response()->json([
            'message' => 'Journal posted.',
            'journal' => $this->journalPayload($journalId, $request->user()->organization_id),
        ], 201);
    }

    public function transactions(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);

        $page = DB::table('ledger_transactions')
            ->where('organization_id', $request->user()->organization_id)
            ->orderByDesc('posted_at')
            ->orderByDesc('id')
            ->paginate(25);

        $ids = $page->getCollection()->pluck('id')->all();
        $entries = empty($ids) ? collect() : DB::table('ledger_entries as entry')
            ->join('ledger_accounts as account', 'account.id', '=', 'entry.ledger_account_id')
            ->whereIn('entry.ledger_transaction_id', $ids)
            ->where('account.organization_id', $request->user()->organization_id)
            ->select([
                'entry.ledger_transaction_id',
                'entry.ledger_account_id',
                'entry.side',
                'entry.amount_minor',
                'entry.currency',
                'account.account_code',
                'account.name as account_name',
            ])->get()->groupBy('ledger_transaction_id');

        $page->getCollection()->transform(function (object $journal) use ($entries): array {
            $journal->entries = $entries->get($journal->id, collect())->values();
            return (array) $journal;
        });

        return response()->json(['transactions' => $page]);
    }

    public function balances(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);
        $organizationId = $request->user()->organization_id;

        $balances = DB::table('ledger_entries as entry')
            ->join('ledger_transactions as journal', 'journal.id', '=', 'entry.ledger_transaction_id')
            ->join('ledger_accounts as account', 'account.id', '=', 'entry.ledger_account_id')
            ->where('journal.organization_id', $organizationId)
            ->where('account.organization_id', $organizationId)
            ->where('journal.status', 'posted')
            ->select([
                'account.id',
                'account.account_code',
                'account.name',
                'account.account_type',
                'account.currency',
            ])
            ->selectRaw("SUM(CASE WHEN entry.side = 'debit' THEN entry.amount_minor ELSE 0 END) AS debit_minor")
            ->selectRaw("SUM(CASE WHEN entry.side = 'credit' THEN entry.amount_minor ELSE 0 END) AS credit_minor")
            ->groupBy('account.id', 'account.account_code', 'account.name', 'account.account_type', 'account.currency')
            ->orderBy('account.account_code')
            ->get();

        return response()->json(['balances' => $balances]);
    }

    private function journalPayload(string $journalId, string $organizationId): array
    {
        $journal = DB::table('ledger_transactions')
            ->where('id', $journalId)
            ->where('organization_id', $organizationId)
            ->first();

        $entries = DB::table('ledger_entries as entry')
            ->join('ledger_accounts as account', 'account.id', '=', 'entry.ledger_account_id')
            ->where('entry.ledger_transaction_id', $journalId)
            ->where('account.organization_id', $organizationId)
            ->select([
                'entry.ledger_account_id',
                'entry.side',
                'entry.amount_minor',
                'entry.currency',
                'account.account_code',
                'account.name as account_name',
            ])->get();

        return ['id' => $journal->id, 'reference' => $journal->reference,
            'description' => $journal->description, 'currency' => $journal->currency,
            'status' => $journal->status, 'posted_at' => $journal->posted_at,
            'entries' => $entries];
    }

    private function requireRole(Request $request, array $roles): void
    {
        abort_unless(in_array($request->user()->role, $roles, true), 403, 'Your role cannot access this ledger operation.');
    }
}
