<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Province;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\Support\DomainApiTestCase;

class ApiExceptionResponseTest extends DomainApiTestCase
{
    public function test_api_success_resource_and_pagination_shapes_remain_unchanged(): void
    {
        $city = $this->createCity(['name' => 'Shiraz', 'slug' => 'shiraz']);

        $this->getJson('/api/v1/cities?per_page=1')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'name', 'slug']],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'from', 'last_page', 'links', 'path', 'per_page', 'to', 'total'],
                'message',
            ])
            ->assertJsonPath('data.0.slug', 'shiraz');

        $this->signInAsAdmin();
        $created = $this->postJson('/api/v1/admin/cities', [
            'province_id' => Province::query()->firstOrCreate(['slug' => 'api-province'], ['name' => 'API Province'])->getKey(),
            'name' => 'Rasht',
            'slug' => 'rasht',
        ])->assertCreated()
            ->assertJsonStructure(['data' => ['id', 'name', 'slug'], 'message']);

        $this->patchJson('/api/v1/admin/cities/'.$created->json('data.id'), ['name' => 'Updated Rasht'])
            ->assertOk()
            ->assertJsonStructure(['data' => ['id', 'name', 'slug'], 'message'])
            ->assertJsonPath('data.name', 'Updated Rasht');

        $this->deleteJson('/api/v1/admin/cities/'.$created->json('data.id'))
            ->assertOk()
            ->assertExactJson(['data' => [], 'message' => 'City deleted successfully.']);
    }

    public function test_api_errors_are_json_without_accept_header_and_auth_does_not_redirect(): void
    {
        $unauthenticated = $this->get('/api/v1/admin/auth/me');
        $unauthenticated->assertUnauthorized()
            ->assertHeader('content-type', 'application/json');
        $this->assertNull($unauthenticated->headers->get('Location'));
        $unauthenticated->assertExactJson(['message' => 'Unauthenticated.']);

        $member = User::query()->create([
            'name' => 'Test Member',
            'email' => 'member@example.test',
            'password' => 'member-password',
        ]);
        $this->actingAs($member, 'sanctum')
            ->get('/api/v1/admin/auth/me')
            ->assertForbidden()
            ->assertHeader('content-type', 'application/json')
            ->assertExactJson(['message' => 'Forbidden.']);
    }

    public function test_api_validation_errors_are_json_without_accept_for_json_and_multipart_requests(): void
    {
        $this->signInAsAdmin();

        $json = $this->call(
            'POST',
            '/api/v1/admin/cities',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{}'
        );
        $json->assertUnprocessable()
            ->assertHeader('content-type', 'application/json')
            ->assertJsonStructure(['message', 'errors' => ['name', 'slug']]);

        $hotel = $this->createHotel($this->createCity());
        $category = \App\Models\GalleryCategory::query()->create([
            'name' => 'Test Gallery',
            'slug' => 'test-gallery',
            'sort_order' => 0,
        ]);
        $multipart = $this->post('/api/v1/admin/hotels/'.$hotel->getKey().'/gallery/media', [
            'gallery_category_id' => $category->getKey(),
            'file' => UploadedFile::fake()->createWithContent('invalid.png', 'not-an-image'),
        ]);
        $multipart->assertUnprocessable()
            ->assertHeader('content-type', 'application/json')
            ->assertJsonStructure(['message', 'errors' => ['file']]);
    }

    public function test_api_not_found_and_method_not_allowed_keep_their_status_and_headers(): void
    {
        $this->get('/api/v1/not-a-real-endpoint')
            ->assertNotFound()
            ->assertHeader('content-type', 'application/json')
            ->assertExactJson(['message' => 'Not found.']);

        $methodNotAllowed = $this->post('/api/v1/health');
        $methodNotAllowed->assertStatus(405)
            ->assertHeader('content-type', 'application/json')
            ->assertExactJson(['message' => 'Method not allowed.']);
        $this->assertStringContainsString('GET', (string) $methodNotAllowed->headers->get('Allow'));
    }

    public function test_conflict_and_rate_limit_keep_their_status_and_required_headers(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $this->createStreet($city);

        $this->delete('/api/v1/admin/cities/'.$city->getKey())
            ->assertStatus(409)
            ->assertHeader('content-type', 'application/json')
            ->assertExactJson(['message' => 'City is in use and cannot be deleted.']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/api/v1/admin/auth/login', [
                'email' => 'missing@example.test',
                'password' => 'invalid-password',
            ])->assertUnauthorized();
        }

        $limited = $this->post('/api/v1/admin/auth/login', [
            'email' => 'missing@example.test',
            'password' => 'invalid-password',
        ]);
        $limited->assertTooManyRequests()
            ->assertHeader('content-type', 'application/json')
            ->assertJson(['message' => 'Too many requests.']);
        $this->assertNotNull($limited->headers->get('Retry-After'));
    }

    public function test_api_internal_errors_are_generic_while_web_errors_remain_html(): void
    {
        Route::get('/api/v1/__testing/exception', static function () {
            throw new RuntimeException('Sensitive SQL and database connection detail.');
        });
        Route::get('/api/v1/__testing/payload-too-large', static function () {
            abort(413, 'Internal request detail.');
        });
        Route::get('/api/v1/__testing/unsupported-media', static function () {
            abort(415, 'Internal media detail.');
        });
        Route::get('/api/v1/__testing/bad-request', static function () {
            abort(400, 'Internal request detail.');
        });
        Route::get('/api/v1/__testing/unavailable', static function () {
            abort(503, 'Internal service detail.');
        });
        Route::get('/api/v1/__testing/database-error', static function () {
            throw new QueryException('mysql', 'select secret from private_table', [], new RuntimeException('Connection detail.'));
        });

        $internal = $this->get('/api/v1/__testing/exception');
        $internal->assertStatus(500)
            ->assertHeader('content-type', 'application/json')
            ->assertExactJson(['message' => 'An unexpected error occurred.'])
            ->assertDontSee('Sensitive SQL')
            ->assertDontSee('database connection');

        $this->get('/api/v1/__testing/payload-too-large')
            ->assertStatus(413)
            ->assertExactJson(['message' => 'Payload too large.'])
            ->assertDontSee('Internal request detail.');

        $this->get('/api/v1/__testing/unsupported-media')
            ->assertStatus(415)
            ->assertExactJson(['message' => 'Unsupported media type.'])
            ->assertDontSee('Internal media detail.');

        $this->get('/api/v1/__testing/bad-request')
            ->assertBadRequest()
            ->assertExactJson(['message' => 'Bad request.'])
            ->assertDontSee('Internal request detail.');

        $this->get('/api/v1/__testing/unavailable')
            ->assertStatus(503)
            ->assertExactJson(['message' => 'Service unavailable.'])
            ->assertDontSee('Internal service detail.');

        $databaseError = $this->get('/api/v1/__testing/database-error');
        $databaseError->assertStatus(500)
            ->assertExactJson(['message' => 'An unexpected error occurred.'])
            ->assertDontSee('private_table')
            ->assertDontSee('Connection detail.');

        $this->get('/route-does-not-exist')
            ->assertNotFound()
            ->assertHeader('content-type', 'text/html; charset=UTF-8');
    }

    public function test_cors_preflight_headers_are_preserved_on_api_responses(): void
    {
        $this->call('OPTIONS', '/api/v1/health', [], [], [], [
            'HTTP_ORIGIN' => 'https://frontend.example.test',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
        ])->assertNoContent()
            ->assertHeader('access-control-allow-origin', '*');
    }
}
