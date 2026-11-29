<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\TrustedDeviceToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_quick_login_authenticates_valid_trusted_device_and_rotates_token(): void
    {
        $role = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);

        $rawToken = bin2hex(random_bytes(32));
        $ua = 'SIAPZ-Test-Agent/1.0';
        $record = TrustedDeviceToken::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $rawToken),
            'user_agent_hash' => hash('sha256', $ua),
            'last_used_at' => now(),
            'expires_at' => now()->addDays(7),
        ]);

        $cookie = json_encode([(string) $user->id => $rawToken]);

        $this->withHeaders(['User-Agent' => $ua])
            ->withCookie('siapz_saved_accounts', $cookie)
            ->post(route('login.quick'), ['user_id' => $user->id])
            ->assertRedirect(route($user->homeRoute()));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame(hash('sha256', $rawToken), $record->fresh()->token_hash);
    }

    public function test_quick_login_rejects_mismatched_user_agent_and_inactive_user(): void
    {
        $role = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);

        $rawToken = bin2hex(random_bytes(32));
        $ua = 'SIAPZ-Original-Agent/1.0';
        $record = TrustedDeviceToken::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $rawToken),
            'user_agent_hash' => hash('sha256', $ua),
            'last_used_at' => now(),
            'expires_at' => now()->addDays(7),
        ]);
        $cookie = json_encode([(string) $user->id => $rawToken]);

        // Mismatched User-Agent fails
        $this->withHeaders(['User-Agent' => 'Different-Agent/2.0'])
            ->withCookie('siapz_saved_accounts', $cookie)
            ->post(route('login.quick'), ['user_id' => $user->id])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');
        $this->assertGuest();

        // Inactive user fails and deletes token
        $user->update(['is_active' => false]);
        $this->withHeaders(['User-Agent' => $ua])
            ->withCookie('siapz_saved_accounts', $cookie)
            ->post(route('login.quick'), ['user_id' => $user->id])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');
        $this->assertGuest();
        $this->assertDatabaseMissing('trusted_device_tokens', ['id' => $record->id]);
    }
}
