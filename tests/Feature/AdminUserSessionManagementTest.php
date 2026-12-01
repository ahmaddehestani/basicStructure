<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\Support\DomainApiTestCase;

class AdminUserSessionManagementTest extends DomainApiTestCase
{
    public function test_admin_can_list_search_show_create_and_update_users_without_exposing_secrets(): void
    {
        $admin = $this->createAdmin();
        $member = User::query()->create([
            'name' => 'Nima Guest',
            'email' => 'nima@example.test',
            'password' => 'guest-password',
        ]);
        $this->actingAs($admin, 'sanctum');

        $this->getJson('/api/v1/admin/users?q=nima&per_page=1')
            ->assertOk()
            ->assertJsonPath('data.0.id', $member->id)
            ->assertJsonPath('data.0.email', 'nima@example.test')
            ->assertJsonStructure(['data', 'links', 'meta', 'message'])
            ->assertJsonMissingPath('data.0.password')
            ->assertJsonMissingPath('data.0.remember_token');

        $this->getJson('/api/v1/admin/users/'.$member->id)
            ->assertOk()
            ->assertJsonPath('data.name', 'Nima Guest');

        $this->postJson('/api/v1/admin/users', [
            'name' => 'Sara Guest',
            'email' => 'sara@example.test',
            'password' => 'a-long-test-password',
            'password_confirmation' => 'a-long-test-password',
        ])->assertCreated()
            ->assertJsonPath('data.email', 'sara@example.test')
            ->assertJsonMissingPath('data.password');

        $created = User::query()->where('email', 'sara@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('a-long-test-password', $created->password));
        $this->assertFalse($created->hasRole('admin'));

        $this->patchJson('/api/v1/admin/users/'.$member->id, ['name' => 'Nima Updated'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Nima Updated')
            ->assertJsonPath('data.email', 'nima@example.test');
    }

    public function test_user_management_validates_duplicate_email_and_rejects_password_or_role_changes(): void
    {
        $admin = $this->signInAsAdmin();
        $member = User::query()->create([
            'name' => 'Member',
            'email' => 'member@example.test',
            'password' => 'member-password',
        ]);

        $this->postJson('/api/v1/admin/users', [
            'name' => 'Duplicate',
            'email' => $admin->email,
            'password' => 'a-long-test-password',
            'password_confirmation' => 'a-long-test-password',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->postJson('/api/v1/admin/users', [
            'name' => 'Invalid',
            'email' => 'invalid-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);

        $this->patchJson('/api/v1/admin/users/'.$member->id, [
            'password' => 'new-password-value',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);

        $this->patchJson('/api/v1/admin/users/'.$member->id, [
            'role' => 'admin',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['role']);

        $this->assertFalse($member->fresh()->hasRole('admin'));
    }

    public function test_non_admin_cannot_manage_users_or_sessions(): void
    {
        $member = User::query()->create([
            'name' => 'Member',
            'email' => 'member@example.test',
            'password' => 'member-password',
        ]);
        $this->actingAs($member, 'sanctum');

        $this->getJson('/api/v1/admin/users')->assertForbidden();
        $this->getJson('/api/v1/admin/auth/sessions')->assertForbidden();
    }

    public function test_admin_can_list_and_revoke_only_owned_sessions_using_real_bearer_tokens(): void
    {
        $admin = $this->createAdmin();
        $current = $admin->createToken('current-device');
        $other = $admin->createToken('other-device');

        $response = $this->withToken($current->plainTextToken)
            ->getJson('/api/v1/admin/auth/sessions')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'name', 'created_at', 'last_used_at', 'expires_at', 'is_current']],
                'links',
                'meta',
                'message',
            ])
            ->assertJsonMissingPath('data.0.token')
            ->assertJsonMissingPath('data.0.token_hash');

        $this->assertSame(1, collect($response->json('data'))->where('is_current', true)->count());

        $this->withToken($current->plainTextToken)
            ->deleteJson('/api/v1/admin/auth/sessions/'.$other->accessToken->getKey())
            ->assertOk();
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $other->accessToken->getKey()]);

        $this->app['auth']->forgetGuards();
        $this->withToken($other->plainTextToken)->getJson('/api/v1/admin/auth/me')->assertUnauthorized();
        $this->withToken($current->plainTextToken)->getJson('/api/v1/admin/auth/me')->assertOk();
    }

    public function test_user_cannot_view_or_revoke_another_users_session(): void
    {
        $admin = $this->createAdmin();
        $adminToken = $admin->createToken('admin-device');
        $otherUser = User::query()->create([
            'name' => 'Other Admin',
            'email' => 'other-admin@example.test',
            'password' => 'other-password',
        ]);
        $otherRole = \Spatie\Permission\Models\Role::query()->firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        $otherUser->assignRole($otherRole);
        $otherToken = $otherUser->createToken('private-device');

        $ownSessions = $this->withToken($adminToken->plainTextToken)
            ->getJson('/api/v1/admin/auth/sessions')
            ->assertOk();
        $this->assertSame([$adminToken->accessToken->getKey()], collect($ownSessions->json('data'))->pluck('id')->all());

        $this->withToken($adminToken->plainTextToken)
            ->deleteJson('/api/v1/admin/auth/sessions/'.$otherToken->accessToken->getKey())
            ->assertNotFound();

        $this->assertDatabaseHas('personal_access_tokens', ['id' => $otherToken->accessToken->getKey()]);
    }

    public function test_logout_all_revokes_current_and_all_other_tokens(): void
    {
        $admin = $this->createAdmin();
        $current = $admin->createToken('current-device');
        $other = $admin->createToken('other-device');

        $this->withToken($current->plainTextToken)
            ->postJson('/api/v1/admin/auth/logout-all')
            ->assertOk();

        $this->assertSame(0, DB::table('personal_access_tokens')->count());
        $this->app['auth']->forgetGuards();
        $this->withToken($current->plainTextToken)->getJson('/api/v1/admin/auth/me')->assertUnauthorized();
        $this->withToken($other->plainTextToken)->getJson('/api/v1/admin/auth/me')->assertUnauthorized();
    }

    public function test_session_routes_require_a_valid_bearer_token(): void
    {
        $this->getJson('/api/v1/admin/auth/sessions')->assertUnauthorized();
        $this->withToken('invalid-token')->getJson('/api/v1/admin/auth/sessions')->assertUnauthorized();
        $this->getJson('/api/v1/admin/users')->assertUnauthorized();
    }

    public function test_expired_sanctum_token_is_rejected(): void
    {
        $admin = $this->createAdmin();
        $expired = $admin->createToken('expired-device', ['*'], now()->subMinute());

        $this->withToken($expired->plainTextToken)
            ->getJson('/api/v1/admin/auth/me')
            ->assertUnauthorized();
    }
}
