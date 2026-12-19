<?php

namespace App\\Domain\\Ledger;

use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Str;
use InvalidArgumentException;
use RuntimeException;

final class LedgerPostingService
{
    /**
     * Post an immutable, balanced journal in integer minor units.
     *
     * Entries are intentionally append-only. The caller must provide a unique
     * business reference; retries with an existing reference are rejected.
     *
     * @param array<int, array{account_id:string, side:string, amount_minor:int}> $entries
     */
    public function post(
        string $organizationId,
        string $reference,
        string $description,
        string $currency,
        string $createdBy,
        array $entries
    ): string {
        if (count($entries) < 2) {
            throw new InvalidArgumentException('A journal requires at least two entries.');
        }

        $debits = 0;
        $credits = 0;

        foreach ($entries as $entry) {
            if (!in_array($entry['side'] ?? null, ['debit', 'credit'], true)) {
                throw new InvalidArgumentException('Entry side must be debit or credit.');
            }
            if (!is_int($entry['amount_minor'] ?? null) || $entry['amount_minor'] <= 0) {
                throw new InvalidArgumentException('Entry amounts must be positive integer minor units.');
            }

            if ($entry['side'] === 'debit') {
                $debits += $entry['amount_minor'];
            } else {
                $credits += $entry['amount_minor'];
            }
        }

        if ($debits !== $credits) {
            throw new InvalidArgumentException('Journal is not balanced.');
        }

        return DB::transaction(function () use (
            $organizationId, $reference, $description, $currency, $createdBy, $entries
        ): string {
            if (DB::table('ledger_transactions')->where('reference', $reference)->exists()) {
                throw new RuntimeException('Journal reference already exists.');
            }

            $accountIds = array_values(array_unique(array_column($entries, 'account_id')));
            $accounts = DB::table('ledger_accounts')
                ->where('organization_id', $organizationId)
                ->where('currency', $currency)
                ->where('is_active', true)
                ->whereIn('id', $accountIds)
                ->lockForUpdate()
                ->pluck('id')
                ->all();

            if (count($accounts) !== count($accountIds)) {
                throw new InvalidArgumentException('One or more ledger accounts are invalid for this organization or currency.');
            }

            $journalId = (string) Str::uuid();
            DB::table('ledger_transactions')->insert([
                'id' => $journalId,
                'organization_id' => $organizationId,
                'reference' => $reference,
                'description' => $description,
                'currency' => $currency,
                'status' => 'posted',
                'posted_at' => now(),
                'created_by' => $createdBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $now = now();
            $rows = array_map(static fn (array $entry): array => [
                'id' => (string) Str::uuid(),
                'ledger_transaction_id' => $journalId,
                'ledger_account_id' => $entry['account_id'],
                'side' => $entry['side'],
                'amount_minor' => $entry['amount_minor'],
                'currency' => $currency,
                'created_at' => $now,
                'updated_at' => $now,
            ], $entries);

            DB::table('ledger_entries')->insert($rows);

            return $journalId;
        }, attempts: 3);
    }
}