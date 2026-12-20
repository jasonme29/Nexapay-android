<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MerchantContactController extends Controller
{
    private const READ_ROLES = ['owner', 'accountant', 'auditor', 'cashier', 'operator'];
    private const WRITE_ROLES = ['owner', 'accountant'];

    public function index(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);
        $data = $request->validate([
            'type' => ['sometimes', 'in:customer,supplier'],
            'search' => ['sometimes', 'string', 'max:120'],
            'include_inactive' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $query = DB::table('merchant_contacts')
            ->where('organization_id', $request->user()->organization_id)
            ->when(!($data['include_inactive'] ?? false), fn ($q) => $q->where('is_active', true))
            ->when(isset($data['type']), fn ($q) => $q->where('contact_type', $data['type']))
            ->when(isset($data['search']), function ($q) use ($data): void {
                $term = trim($data['search']);
                $q->where(function ($nested) use ($term): void {
                    $nested->where('name', 'like', '%'.$term.'%')
                        ->orWhere('email', 'like', '%'.$term.'%')
                        ->orWhere('phone', 'like', '%'.$term.'%');
                });
            })
            ->orderBy('name');

        $contacts = $query->paginate($data['per_page'] ?? 25);
        $contacts->getCollection()->transform(function (object $contact): object {
            $contact->is_active = (bool) $contact->is_active;
            return $contact;
        });

        return response()->json(['contacts' => $contacts]);
    }

    public function store(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        $data = $request->validate([
            'type' => ['required', 'in:customer,supplier'],
            'name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'tax_identifier' => ['nullable', 'string', 'max:80'],
            'address_line' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'country_code' => ['nullable', 'string', 'size:2', 'regex:/^[A-Z]{2}$/'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $id = (string) Str::uuid();
        DB::table('merchant_contacts')->insert([
            'id' => $id,
            'organization_id' => $request->user()->organization_id,
            'contact_type' => $data['type'],
            'name' => trim($data['name']),
            'email' => isset($data['email']) ? mb_strtolower(trim($data['email'])) : null,
            'phone' => isset($data['phone']) ? trim($data['phone']) : null,
            'tax_identifier' => isset($data['tax_identifier']) ? trim($data['tax_identifier']) : null,
            'address_line' => $data['address_line'] ?? null,
            'city' => $data['city'] ?? null,
            'country_code' => $data['country_code'] ?? null,
            'notes' => $data['notes'] ?? null,
            'is_active' => true,
            'created_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'merchant.contact.created', 'merchant_contact', $id, [
            'contact_type' => $data['type'],
        ]);

        return response()->json([
            'message' => ucfirst($data['type']).' record created.',
            'contact' => $this->find($request, $id),
        ], 201);
    }

    public function update(Request $request, string $contactId, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:160'],
            'email' => ['sometimes', 'nullable', 'email:rfc', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:40'],
            'tax_identifier' => ['sometimes', 'nullable', 'string', 'max:80'],
            'address_line' => ['sometimes', 'nullable', 'string', 'max:255'],
            'city' => ['sometimes', 'nullable', 'string', 'max:120'],
            'country_code' => ['sometimes', 'nullable', 'string', 'size:2', 'regex:/^[A-Z]{2}$/'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $contact = DB::table('merchant_contacts')
            ->where('id', $contactId)
            ->where('organization_id', $request->user()->organization_id)
            ->first();
        abort_unless($contact, 404, 'Contact not found.');

        $updates = $data;
        if (array_key_exists('name', $updates)) {
            $updates['name'] = trim($updates['name']);
        }
        if (array_key_exists('email', $updates) && $updates['email'] !== null) {
            $updates['email'] = mb_strtolower(trim($updates['email']));
        }
        if (array_key_exists('phone', $updates) && $updates['phone'] !== null) {
            $updates['phone'] = trim($updates['phone']);
        }
        $updates['updated_at'] = now();

        DB::table('merchant_contacts')
            ->where('id', $contactId)
            ->where('organization_id', $request->user()->organization_id)
            ->update($updates);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'merchant.contact.updated', 'merchant_contact', $contactId, [
            'fields' => array_values(array_diff(array_keys($data), ['notes', 'tax_identifier', 'address_line'])),
        ]);

        return response()->json(['message' => 'Contact updated.', 'contact' => $this->find($request, $contactId)]);
    }

    public function deactivate(Request $request, string $contactId, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        $contact = DB::table('merchant_contacts')
            ->where('id', $contactId)
            ->where('organization_id', $request->user()->organization_id)
            ->first();
        abort_unless($contact, 404, 'Contact not found.');

        DB::table('merchant_contacts')
            ->where('id', $contactId)
            ->where('organization_id', $request->user()->organization_id)
            ->update(['is_active' => false, 'updated_at' => now()]);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'merchant.contact.deactivated', 'merchant_contact', $contactId, [
            'contact_type' => $contact->contact_type,
        ]);

        return response()->json(['message' => 'Contact deactivated.']);
    }

    private function find(Request $request, string $contactId): object
    {
        $contact = DB::table('merchant_contacts')
            ->where('id', $contactId)
            ->where('organization_id', $request->user()->organization_id)
            ->first();
        abort_unless($contact, 404, 'Contact not found.');

        $contact->is_active = (bool) $contact->is_active;

        return $contact;
    }

    private function requireRole(Request $request, array $roles): void
    {
        abort_unless(in_array($request->user()->role, $roles, true), 403, 'Your role cannot access merchant contacts.');
    }
}
