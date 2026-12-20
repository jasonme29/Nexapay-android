<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless(in_array($request->user()->role, ['owner', 'accountant', 'auditor'], true), 403, 'Your role cannot access the audit trail.');

        $filters = $request->validate([
            'event_type' => ['nullable', 'string', 'max:80'],
            'entity_type' => ['nullable', 'string', 'max:80'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $query = DB::table('audit_events')
            ->where('organization_id', $request->user()->organization_id)
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if (!empty($filters['event_type'])) {
            $query->where('event_type', $filters['event_type']);
        }
        if (!empty($filters['entity_type'])) {
            $query->where('entity_type', $filters['entity_type']);
        }
        if (!empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        $page = $query->paginate(50);
        $page->getCollection()->transform(fn (object $event): array => [
            'id' => $event->id,
            'actor_user_id' => $event->actor_user_id,
            'event_type' => $event->event_type,
            'entity_type' => $event->entity_type,
            'entity_id' => $event->entity_id,
            'request_id' => $event->request_id,
            'ip_address' => $event->ip_address,
            'user_agent' => $event->user_agent,
            'metadata' => is_array($event->metadata) ? $event->metadata : (json_decode((string) $event->metadata, true) ?: []),
            'created_at' => $event->created_at,
        ]);

        return response()->json(['events' => $page, 'integrity' => 'append_only']);
    }
}
