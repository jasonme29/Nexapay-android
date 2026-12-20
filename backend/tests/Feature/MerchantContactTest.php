<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MerchantContactTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email, string $role = 'owner'): User
    {
        $organization = Organization::query()->create([
            'id' => (string) Str::uuid(),
            'legal_name' => 'Merchant Contact '.$email,
            'display_name' => 'Merchant Contact',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);

        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Merchant User',
            'email' => $email,
            'password' => 'A-Strong-Password-2026',
            'role' => $role,
        ]);
    }

    public function test_owner_can_create_list_update_and_deactivate_customer_and_supplier_records(): void
    {
        $user = $this->user('merchant-contacts@example.test');

        $created = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/merchant/contacts', [
                'type' => 'customer',
                'name' => '  Abebe Trading  ',
                'email' => ' SALES@EXAMPLE.TEST ',
                'phone' => '+251911000000',
                'tax_identifier' => 'TIN-123',
                'city' => 'Addis Ababa',
                'country_code' => 'ET',
            ])
            ->assertCreated()
            ->assertJsonPath('contact.name', 'Abebe Trading')
            ->assertJsonPath('contact.email', 'sales@example.test');

        $contactId = $created->json('contact.id');

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/merchant/contacts', [
                'type' => 'supplier',
                'name' => 'Supplier PLC',
            ])
            ->assertCreated()
            ->assertJsonPath('contact.contact_type', 'supplier');

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/merchant/contacts?type=customer&search=Abebe')
            ->assertOk()
            ->assertJsonPath('contacts.total', 1)
            ->assertJsonPath('contacts.data.0.id', $contactId);

        $this->actingAs($user, 'sanctum')
            ->patchJson('/api/v1/merchant/contacts/'.$contactId, [
                'phone' => '+251922000000',
                'notes' => 'Preferred customer',
            ])
            ->assertOk()
            ->assertJsonPath('contact.phone', '+251922000000');

        $this->actingAs($user, 'sanctum')
            ->deleteJson('/api/v1/merchant/contacts/'.$contactId)
            ->assertOk();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/merchant/contacts?type=customer')
            ->assertOk()
            ->assertJsonPath('contacts.total', 0);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/merchant/contacts?type=customer&include_inactive=1')
            ->assertOk()
            ->assertJsonPath('contacts.total', 1)
            ->assertJsonPath('contacts.data.0.is_active', false);
    }

    public function test_contact_records_are_tenant_isolated(): void
    {
        $owner = $this->user('merchant-owner-one@example.test');
        $other = $this->user('merchant-owner-two@example.test');

        $created = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/merchant/contacts', [
                'type' => 'supplier',
                'name' => 'Private Supplier',
            ])
            ->assertCreated();

        $contactId = $created->json('contact.id');

        $this->actingAs($other, 'sanctum')
            ->getJson('/api/v1/merchant/contacts')
            ->assertOk()
            ->assertJsonPath('contacts.total', 0);

        $this->actingAs($other, 'sanctum')
            ->patchJson('/api/v1/merchant/contacts/'.$contactId, ['name' => 'Hijack'])
            ->assertNotFound();

        $this->actingAs($other, 'sanctum')
            ->deleteJson('/api/v1/merchant/contacts/'.$contactId)
            ->assertNotFound();
    }

    public function test_read_only_roles_can_list_but_cannot_mutate_contacts(): void
    {
        $auditor = $this->user('merchant-auditor@example.test', 'auditor');

        $this->actingAs($auditor, 'sanctum')
            ->getJson('/api/v1/merchant/contacts')
            ->assertOk();

        $this->actingAs($auditor, 'sanctum')
            ->postJson('/api/v1/merchant/contacts', [
                'type' => 'customer',
                'name' => 'Should Not Be Created',
            ])
            ->assertForbidden();
    }

    public function test_contact_input_is_validated_and_search_is_bounded(): void
    {
        $owner = $this->user('merchant-validation@example.test');

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/merchant/contacts', [
                'type' => 'bank',
                'name' => '',
                'email' => 'not-an-email',
                'country_code' => 'ETH',
            ])
            ->assertUnprocessable();

        $this->actingAs($owner, 'sanctum')
            ->getJson('/api/v1/merchant/contacts?per_page=1000')
            ->assertUnprocessable();
    }
}
