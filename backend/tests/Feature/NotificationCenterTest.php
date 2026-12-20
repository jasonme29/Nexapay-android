<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationCenterTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email): User
    {
        $organization = Organization::query()->create([
            'legal_name' => 'Notification Test PLC', 'display_name' => 'Notification Test',
            'country_code' => 'ET', 'default_currency' => 'ETB', 'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id, 'name' => 'Notification User',
            'email' => $email, 'password' => 'A-Strong-Password-2026', 'role' => 'owner',
        ]);
    }

    private function notification(User $user, ?string $readAt = null): string
    {
        $id = (string) Str::uuid();
        \Illuminate\Support\Facades\DB::table('notifications')->insert([
            'id' => $id, 'type' => 'App\\Notifications\\NexaEvent',
            'notifiable_type' => User::class, 'notifiable_id' => $user->id,
            'data' => json_encode(['title' => 'Test alert', 'message' => 'Notification content']),
            'read_at' => $readAt, 'created_at' => now(), 'updated_at' => now(),
        ]);
        return $id;
    }

    public function test_user_can_list_and_mark_own_notifications_read(): void
    {
        $user = $this->user('notifications@example.test');
        $id = $this->notification($user);

        $this->actingAs($user, 'sanctum')->getJson('/api/v1/notifications')
            ->assertOk()->assertJsonPath('unread_count', 1)
            ->assertJsonPath('notifications.data.0.data.title', 'Test alert');

        $this->actingAs($user, 'sanctum')->patchJson('/api/v1/notifications/'.$id.'/read')
            ->assertOk();

        $this->actingAs($user, 'sanctum')->getJson('/api/v1/notifications')
            ->assertOk()->assertJsonPath('unread_count', 0);
    }

    public function test_user_cannot_mark_another_users_notification_read(): void
    {
        $owner = $this->user('owner-notify@example.test');
        $other = $this->user('other-notify@example.test');
        $id = $this->notification($other);

        $this->actingAs($owner, 'sanctum')
            ->patchJson('/api/v1/notifications/'.$id.'/read')
            ->assertNotFound();
    }

    public function test_user_can_mark_all_notifications_read(): void
    {
        $user = $this->user('all-notifications@example.test');
        $this->notification($user);
        $this->notification($user);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/notifications/read-all')
            ->assertOk()->assertJsonPath('updated', 2);
    }
}
