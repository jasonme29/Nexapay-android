<?php

namespace App\Domain\Audit;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuditEventLogger
{
    private const SENSITIVE_KEYS = [
        'password', 'token', 'secret', 'authorization', 'private_key',
        'access_key', 'api_key', 'raw_payload', 'credential',
    ];

    public function record(
        Request $request,
        ?string $organizationId,
        ?string $actorUserId,
        string $eventType,
        string $entityType,
        ?string $entityId = null,
        array $metadata = [],
    ): void {
        DB::table('audit_events')->insert([
            'id' => (string) Str::uuid(),
            'organization_id' => $organizationId,
            'actor_user_id' => $actorUserId,
            'event_type' => Str::limit($eventType, 80, ''),
            'entity_type' => Str::limit($entityType, 80, ''),
            'entity_id' => $entityId === null ? null : Str::limit($entityId, 64, ''),
            'request_id' => Str::limit((string) ($request->headers->get('X-Request-ID') ?: Str::uuid()), 64, ''),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
            'metadata' => json_encode($this->redact($metadata), JSON_THROW_ON_ERROR),
            'created_at' => now(),
        ]);
    }

    private function redact(array $metadata): array
    {
        $safe = [];
        foreach ($metadata as $key => $value) {
            $normalized = strtolower((string) $key);
            $sensitive = false;
            foreach (self::SENSITIVE_KEYS as $needle) {
                if (str_contains($normalized, $needle)) {
                    $sensitive = true;
                    break;
                }
            }
            if ($sensitive) {
                $safe[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $safe[$key] = $this->redact($value);
            } elseif (is_scalar($value) || $value === null) {
                $safe[$key] = $value;
            } else {
                $safe[$key] = '[OMITTED]';
            }
        }
        return $safe;
    }
}
