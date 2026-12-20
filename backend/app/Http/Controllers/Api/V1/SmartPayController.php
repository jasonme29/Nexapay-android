<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SmartPayController extends Controller
{

    public function assistant(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:2000'],
            'language' => ['required', 'in:en,am,om,ti'],
        ]);
        $message = mb_strtolower(trim($data['message']));
        $language = $data['language'];

        $transferTerms = ['transfer', 'send money', 'pay ', 'payment', 'ዝውውር', 'ገንዘብ ላክ', 'dabarsuu', 'maallaqa ergi', 'ወሰድ'];
        foreach ($transferTerms as $term) {
            if (str_contains($message, $term)) {
                return response()->json([
                    'intent' => 'money_movement_not_supported',
                    'response' => match ($language) {
                        'am' => 'እዚህ ውይይት ውስጥ ገንዘብ መላክ ወይም ክፍያ ማድረግ አልተፈቀደም። ምንም ግብይት አልተፈጸመም።',
                        'om' => 'As keessatti maallaqa erguun ykn kaffaltiin hin deeggaramu. Daldalli kamiyyuu hin raawwatamne.',
                        'ti' => 'ኣብዚ ዕላል ገንዘብ ምልኣኽ ወይ ክፍሊት ምፍጻም ኣይድገፍን። ዝኾነ ግብይት ኣይተፈጸመን።',
                        default => 'I cannot send money or execute payments from this assistant. No transaction was initiated.',
                    },
                    'money_movement_executed' => false,
                ]);
            }
        }

        $spendingIntent = preg_match('/\\b(spend|spent|expense|expenses|outgoing)\\b/u', $message) === 1
            || str_contains($message, 'ወጪ')
            || str_contains($message, 'ወጣ')
            || str_contains($message, 'baasii')
            || str_contains($message, 'baasi')
            || str_contains($message, 'ወጻኢ');
        $budgetIntent = str_contains($message, 'budget')
            || str_contains($message, 'በጀት')
            || str_contains($message, 'baajata')
            || str_contains($message, 'ባጀት');

        if ($spendingIntent) {
            abort_unless(in_array($request->user()->role, ['owner', 'accountant', 'auditor'], true), 403, 'Your role cannot access spending insights.');
            $summary = $this->spending($request)->getData(true);
            $sentences = [];
            foreach ($summary['currencies'] as $item) {
                $amount = number_format(((int) $item['expenses_minor']) / 100, 2, '.', ',');
                $currency = $item['currency'];
                $sentences[] = match ($language) {
                    'am' => 'ከ'.$summary['period']['from'].' እስከ '.$summary['period']['to'].' በመዝገብ የተመዘገበ ወጪ '.$amount.' '.$currency.' ነው።',
                    'om' => 'Baasiin galmee NEXAPAY irratti yeroo '.$summary['period']['from'].' hanga '.$summary['period']['to'].' galmaaʼe '.$amount.' '.$currency.' dha.',
                    'ti' => 'ካብ '.$summary['period']['from'].' ክሳብ '.$summary['period']['to'].' ኣብ መዝገብ ዝተመዝገበ ወጻኢ '.$amount.' '.$currency.' እዩ።',
                    default => 'Your posted ledger expenses from '.$summary['period']['from'].' to '.$summary['period']['to'].' are '.$amount.' '.$currency.'.',
                };
            }
            if ($sentences === []) {
                $sentences[] = match ($language) {
                    'am' => 'ለዚህ ጊዜ በመዝገብ የተመዘገበ ወጪ የለም።',
                    'om' => 'Yeroo kanaaf baasii galmee irratti galmaaʼe hin jiru.',
                    'ti' => 'ኣብዚ ግዜ እዚ ኣብ መዝገብ ዝተመዝገበ ወጻኢ የለን።',
                    default => 'There are no posted ledger expenses for this period.',
                };
            }
            return response()->json([
                'intent' => 'spending_summary',
                'response' => implode(' ', $sentences),
                'data' => $summary,
                'engine' => 'deterministic_rule_based_v1',
                'money_movement_executed' => false,
            ]);
        }

        if ($budgetIntent) {
            abort_unless(in_array($request->user()->role, ['owner', 'accountant', 'auditor'], true), 403, 'Your role cannot access budget insights.');
            $budgets = DB::table('budgets')
                ->where('organization_id', $request->user()->organization_id)
                ->orderByDesc('period_start')
                ->get(['name', 'currency', 'period_start', 'period_end']);
            $response = match ($language) {
                'am' => 'በድርጅትዎ ውስጥ '.$budgets->count().' በጀት(ቶች) ተመዝግበዋል።',
                'om' => 'Baajatawwan '.$budgets->count().' dhaabbata keessan keessatti galmaaʼaniiru.',
                'ti' => 'ኣብ ትካልኩም '.$budgets->count().' ባጀታት ተመዝጊቦም ኣለዉ።',
                default => 'Your organization has '.$budgets->count().' saved budget(s).',
            };
            return response()->json([
                'intent' => 'budget_summary',
                'response' => $response,
                'data' => ['budgets' => $budgets],
                'engine' => 'deterministic_rule_based_v1',
                'money_movement_executed' => false,
            ]);
        }

        return response()->json([
            'intent' => 'help',
            'response' => match ($language) {
                'am' => 'ስለ የተመዘገቡ ወጪዎችዎ ወይም ስለ በጀቶችዎ መጠየቅ ይችላሉ። ከውጭ ባንክ ወይም የሞባይል ገንዘብ መረጃ አልተካተተም።',
                'om' => 'Waaʼee baasii galmaaʼe ykn baajata keessanii gaafachuu dandeessu. Odeeffannoon baankii alaa ykn maallaqa moobaayilaa hin dabalamu.',
                'ti' => 'ብዛዕባ ዝተመዝገበ ወጻኢ ወይ ባጀትኩም ክትሓቱ ትኽእሉ። ናይ ደገ ባንኪ ወይ ሞባይል ገንዘብ ሓበሬታ ኣይተካተተን።',
                default => 'Ask about posted ledger spending or your saved budgets. External bank and mobile-money data is not included.',
            },
            'supported_intents' => ['spending_summary', 'budget_summary'],
            'engine' => 'deterministic_rule_based_v1',
            'money_movement_executed' => false,
        ]);
    }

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
