<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\Support\DomainApiTestCase;

class AdminAuthenticationTest extends DomainApiTestCase
{
    public function test_admin_can_login_and_use_the_bearer_token_to_read_current_user(): void
    {
        $admin = $this->createAdmin();

        $login = $this->postJson('/api/v1/admin/auth/login', [
            'email' => $admin->email,
            'password' => 'test-password',
            'device_name' => 'test-dashboard',
        ]);

        $login->assertOk()
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.email', $admin->email)
            ->assertJsonMissingPath('data.user.password');

        $token = $login->json('data.token');
        $this->assertIsString($token);
        $this->assertSame(1, DB::table('personal_access_tokens')->count());

        $this->withToken($token)
            ->getJson('/api/v1/admin/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $admin->email)
            ->assertJsonMissingPath('data.password');
    }

    public function test_invalid_password_and_non_admin_login_are_rejected_without_tokens(): void
    {
        $admin = $this->createAdmin();

        $this->postJson('/api/v1/admin/auth/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertUnauthorized();

        $member = User::query()->create([
            'name' => 'Test Member',
            'email' => 'member@example.test',
            'password' => 'member-password',
        ]);

        $this->postJson('/api/v1/admin/auth/login', [
            'email' => $member->email,
            'password' => 'member-password',
        ])->assertUnauthorized();

        $this->assertSame(0, DB::table('personal_access_tokens')->count());
    }

    public function test_login_rate_limit_returns_too_many_requests_after_five_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/v1/admin/auth/login', [
                'email' => 'missing@example.test',
                'password' => 'invalid-password',
            ])->assertUnauthorized();
        }

        $this->postJson('/api/v1/admin/auth/login', [
            'email' => 'missing@example.test',
            'password' => 'invalid-password',
        ])->assertTooManyRequests();
    }

    public function test_logout_revokes_the_current_token_and_me_requires_a_token(): void
    {
        $this->getJson('/api/v1/admin/auth/me')->assertUnauthorized();

        $admin = $this->createAdmin();
        $plainTextToken = $admin->createToken('test-dashboard')->plainTextToken;

        $this->withToken($plainTextToken)
            ->postJson('/api/v1/admin/auth/logout')
            ->assertOk();

        $this->assertSame(0, DB::table('personal_access_tokens')->count());
        $this->app['auth']->forgetGuards();
        $this->withToken($plainTextToken)->getJson('/api/v1/admin/auth/me')->assertUnauthorized();
    }

    public function test_authenticated_user_without_admin_role_cannot_use_management_routes(): void
    {
        $member = User::query()->create([
            'name' => 'Test Member',
            'email' => 'member@example.test',
            'password' => 'member-password',
        ]);

        $this->actingAs($member, 'sanctum')
            ->getJson('/api/v1/admin/auth/me')
            ->assertForbidden();
    }
}
