<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SavingsGoalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $goals = DB::table('savings_goals')
            ->where('organization_id', $request->user()->organization_id)
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        $result = [];
        foreach ($goals as $goal) {
            $entries = DB::table('savings_goal_entries')
                ->where('savings_goal_id', $goal->id)
                ->orderBy('entry_date')
                ->get();
            $current = (int) $entries->sum('amount_minor');
            $firstDate = $entries->first()?->entry_date;
            $lastDate = $entries->last()?->entry_date;
            $estimate = null;
            if ($current > 0 && $firstDate && $lastDate && $lastDate > $firstDate && $current < (int) $goal->target_amount_minor) {
                $days = max(1, CarbonImmutable::parse($firstDate)->diffInDays(CarbonImmutable::parse($lastDate)));
                $averageDaily = $current / $days;
                $remaining = (int) $goal->target_amount_minor - $current;
                if ($averageDaily > 0) {
                    $estimate = CarbonImmutable::now()->addDays((int) ceil($remaining / $averageDaily))->toDateString();
                }
            }

            $result[] = [
                'id' => $goal->id,
                'name' => $goal->name,
                'category' => $goal->category,
                'target_amount_minor' => (int) $goal->target_amount_minor,
                'current_amount_minor' => $current,
                'remaining_minor' => max(0, (int) $goal->target_amount_minor - $current),
                'currency' => $goal->currency,
                'target_date' => $goal->target_date,
                'estimated_completion_date' => $estimate,
                'projection_basis' => $estimate ? 'linear extrapolation of user-entered contributions; not guaranteed' : 'insufficient contribution history',
                'status' => $current >= (int) $goal->target_amount_minor ? 'completed' : $goal->status,
                'entries' => $entries,
            ];
        }

        return response()->json(['goals' => $result, 'funds_notice' => 'These are planning records only. NEXAPAY does not hold, receive or transfer savings through this feature.']);
    }

    public function store(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:emergency,education,home,business,travel,general'],
            'target_amount_minor' => ['required', 'integer', 'min:1', 'max:100000000000'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'target_date' => ['nullable', 'date_format:Y-m-d', 'after:today'],
        ]);

        $id = (string) Str::uuid();
        DB::table('savings_goals')->insert([
            'id' => $id,
            'organization_id' => $request->user()->organization_id,
            'user_id' => $request->user()->id,
            'name' => trim($data['name']),
            'category' => $data['category'],
            'target_amount_minor' => $data['target_amount_minor'],
            'currency' => $data['currency'],
            'target_date' => $data['target_date'] ?? null,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'savings.goal.created', 'savings_goal', $id, [
            'target_amount_minor' => (int) $data['target_amount_minor'],
            'currency' => $data['currency'],
        ]);
        return response()->json(['message' => 'Savings goal created. No funds were moved.', 'goal_id' => $id], 201);
    }

    public function addEntry(Request $request, string $goalId, AuditEventLogger $audit): JsonResponse
    {
        $data = $request->validate([
            'amount_minor' => ['required', 'integer', 'min:1', 'max:100000000000'],
            'entry_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:160'],
        ]);

        $goal = DB::table('savings_goals')
            ->where('id', $goalId)
            ->where('organization_id', $request->user()->organization_id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->first();
        abort_unless($goal, 404, 'Savings goal not found.');

        $id = (string) Str::uuid();
        DB::table('savings_goal_entries')->insert([
            'id' => $id,
            'savings_goal_id' => $goal->id,
            'amount_minor' => $data['amount_minor'],
            'entry_date' => $data['entry_date'],
            'source_type' => 'self_reported',
            'note' => $data['note'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'savings.contribution_recorded', 'savings_goal_entry', $id, [
            'goal_id' => $goal->id,
            'amount_minor' => (int) $data['amount_minor'],
            'source_type' => 'self_reported',
        ]);
        return response()->json(['message' => 'Tracking entry recorded. This does not move or verify money.', 'entry_id' => $id], 201);
    }
}
