<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class SwaggerDocumentationTest extends TestCase
{
    private ?string $swaggerDocsPath = null;

    protected function tearDown(): void
    {
        if ($this->swaggerDocsPath !== null) {
            File::deleteDirectory($this->swaggerDocsPath);
        }

        parent::tearDown();
    }

    public function test_swagger_ui_is_available_in_testing_environment(): void
    {
        $this->get('/api/documentation')->assertOk();
    }

    public function test_swagger_is_hidden_in_production_unless_explicitly_enabled(): void
    {
        $this->app['env'] = 'production';
        config(['l5-swagger.defaults.access.production_enabled' => false]);

        $this->get('/api/documentation')->assertNotFound();

        config(['l5-swagger.defaults.access.production_enabled' => true]);

        $this->get('/api/documentation')->assertOk();
    }

    public function test_openapi_json_is_generated_as_openapi_31(): void
    {
        $spec = $this->generatedSpecification();

        $this->assertSame('3.1.0', $spec['openapi']);
        $this->assertSame('Hotel API', $spec['info']['title']);
        $this->assertSame('{scheme}://{host}', $spec['servers'][0]['url']);
        $this->assertArrayHasKey('sanctumBearer', $spec['components']['securitySchemes']);
        $this->assertSame('http', $spec['components']['securitySchemes']['sanctumBearer']['type']);
        $this->assertSame('bearer', $spec['components']['securitySchemes']['sanctumBearer']['scheme']);
        $this->assertArrayHasKey('ApiSuccessEnvelope', $spec['components']['schemas']);
        $this->assertArrayHasKey('ApiPaginatedEnvelope', $spec['components']['schemas']);
        $this->assertArrayHasKey('ApiError', $spec['components']['schemas']);
        $this->assertArrayHasKey('PaginationLinks', $spec['components']['schemas']);
        $this->assertArrayHasKey('PaginationMeta', $spec['components']['schemas']);
    }

    public function test_every_named_v1_route_method_is_documented_and_security_matches_middleware(): void
    {
        $spec = $this->generatedSpecification();
        $apiRoutes = collect(app('router')->getRoutes()->getRoutes())
            ->filter(fn ($route): bool => str_starts_with((string) $route->getName(), 'api.v1.'));

        $this->assertNotEmpty($apiRoutes);

        $expectedOperations = [];

        foreach ($apiRoutes as $route) {
            $path = '/'.$route->uri();
            $requiresAdmin = str_starts_with((string) $route->getName(), 'api.v1.admin.')
                && $route->getName() !== 'api.v1.admin.auth.login';

            foreach ($route->methods() as $method) {
                $method = strtolower($method);
                if (! in_array($method, ['get', 'head', 'post', 'put', 'patch', 'delete', 'options', 'trace'], true)) {
                    continue;
                }

                $expectedOperations[] = $method.' '.$path;
                $this->assertArrayHasKey($path, $spec['paths'], $route->getName());
                $this->assertArrayHasKey($method, $spec['paths'][$path], $route->getName());
                $operation = $spec['paths'][$path][$method];

                if ($requiresAdmin) {
                    $this->assertSame('sanctumBearer', array_key_first($operation['security'][0] ?? []), $route->getName());
                } else {
                    $this->assertEmpty($operation['security'] ?? [], $route->getName());
                }
            }
        }

        $actualOperations = [];
        foreach ($spec['paths'] as $path => $pathItem) {
            foreach ($pathItem as $method => $operation) {
                if (isset($operation['operationId']) && str_starts_with($operation['operationId'], 'api_v1_')) {
                    $actualOperations[] = strtolower($method).' '.$path;
                }
            }
        }

        sort($expectedOperations);
        sort($actualOperations);
        $this->assertSame($expectedOperations, $actualOperations, 'OpenAPI operations must match the complete named v1 Route Collection in both directions.');
    }

    public function test_attraction_management_contract_is_documented(): void
    {
        $spec = $this->generatedSpecification();
        foreach (['AttractionTypeCreateRequest', 'AttractionTypeUpdateRequest', 'AttractionCreateRequest', 'AttractionUpdateRequest', 'AdminAttractionTypeResource', 'AdminAttractionResource', 'ApiPaginatedAdminAttractionResource'] as $schema) {
            $this->assertArrayHasKey($schema, $spec['components']['schemas']);
        }
        $this->assertArrayHasKey('409', $spec['paths']['/api/v1/admin/attraction-types/{attraction_type}']['delete']['responses']);
        $this->assertSame(['name', 'city_id', 'attraction_type_id'], $spec['components']['schemas']['AttractionCreateRequest']['required']);
    }

    public function test_hotel_attraction_operations_are_documented(): void
    {
        $spec = $this->generatedSpecification();
        $path = '/api/v1/admin/hotels/{hotel}/attractions/{attraction}';
        foreach (['post', 'put', 'patch', 'delete'] as $method) {
            $this->assertArrayHasKey($method, $spec['paths'][$path]);
            $this->assertSame('sanctumBearer', array_key_first($spec['paths'][$path][$method]['security'][0]));
        }
        $this->assertArrayHasKey('409', $spec['paths'][$path]['post']['responses']);
        $this->assertArrayHasKey('HotelAttractionResource', $spec['components']['schemas']);
        $this->assertArrayHasKey('HotelAttractionWriteRequest', $spec['components']['schemas']);
    }

    public function test_request_and_resource_schema_components_exist_and_are_used(): void
    {
        $spec = $this->generatedSpecification();
        $schemas = $spec['components']['schemas'];

        foreach ([
            'AdminLoginRequest', 'AdminUserCreateRequest', 'AdminUserUpdateRequest',
            'ProvinceWriteRequest', 'ProvinceUpdateRequest', 'CityWriteRequest', 'CityUpdateRequest',
            'StreetWriteRequest', 'StreetUpdateRequest', 'HotelTypeWriteRequest', 'HotelTypeUpdateRequest',
            'AmenityCategoryWriteRequest', 'AmenityCategoryUpdateRequest', 'AmenityWriteRequest', 'AmenityUpdateRequest',
            'GalleryCategoryWriteRequest', 'GalleryCategoryUpdateRequest', 'HotelWriteRequest', 'HotelUpdateRequest',
            'RoomWriteRequest', 'RoomUpdateRequest', 'MealPlanWriteRequest', 'MealPlanUpdateRequest',
            'HotelPolicyWriteRequest', 'HotelPolicyUpdateRequest', 'HotelReviewUpdateRequest', 'GalleryReorderRequest',
            'AmenityCategoryResource', 'AmenityResource', 'CityResource', 'CityDetailResource', 'AdminCityResource', 'ProvinceResource',
            'AdminProvinceResource', 'HotelTypeResource', 'AdminHotelTypeResource', 'StreetResource', 'AdminStreetResource',
            'MediaResource', 'GalleryCategoryResource', 'AdminGalleryCategoryResource', 'GalleryMediaResource',
            'HotelPolicyResource', 'AdminHotelPolicyResource', 'RoomMealPlanResource', 'AdminRoomMealPlanResource',
            'RoomResource', 'HotelListResource', 'HotelResource', 'AdminHotelResource', 'HotelReviewResource',
            'AdminHotelReviewResource', 'AdminUserResource', 'SessionResource',
        ] as $schema) {
            $this->assertArrayHasKey($schema, $schemas, $schema.' must be present in OpenAPI components.');
        }

        foreach ($spec['paths'] as $pathItem) {
            foreach ($pathItem as $operation) {
                $this->assertArrayHasKey('429', $operation['responses'] ?? [], $operation['operationId'] ?? 'operation');

                if (in_array($operation['operationId'] ?? '', [
                    'api_v1_admin_cities_update_put',
                    'api_v1_admin_cities_update_patch',
                    'api_v1_admin_cities_destroy_delete',
                    'api_v1_admin_provinces_destroy_delete',
                    'api_v1_admin_hotel_types_destroy_delete',
                    'api_v1_admin_streets_destroy_delete',
                    'api_v1_admin_amenity_categories_destroy_delete',
                ], true)) {
                    $this->assertArrayHasKey('409', $operation['responses']);
                }

                $validatedQuery = array_filter(
                    $operation['parameters'] ?? [],
                    fn (array $parameter): bool => $parameter['in'] === 'query'
                        && in_array($parameter['name'], [
                            'q', 'per_page', 'is_approved', 'is_hunt', 'is_active', 'is_published',
                            'city_id', 'hotel_type_id', 'meal_plan', 'category_id',
                            'is_featured_homepage', 'is_featured_blog',
                        ], true)
                );

                if (isset($operation['requestBody']) || $validatedQuery !== []) {
                    $this->assertArrayHasKey('422', $operation['responses'] ?? [], $operation['operationId'] ?? 'validated operation');
                }

                $successSchema = $operation['responses']['200']['content']['application/json']['schema']['$ref']
                    ?? $operation['responses']['201']['content']['application/json']['schema']['$ref']
                    ?? null;

                if ($successSchema !== null && str_contains($successSchema, 'ApiPaginated')) {
                    $queryNames = array_column(
                        array_filter($operation['parameters'] ?? [], fn (array $parameter): bool => $parameter['in'] === 'query'),
                        'name'
                    );
                    $this->assertContains('page', $queryNames, $operation['operationId'] ?? 'paginated operation');
                }

                $body = $operation['requestBody']['content']['application/json']['schema']['$ref'] ?? null;
                if ($body !== null) {
                    $this->assertNotSame('#/components/schemas/JsonObject', $body);
                    $this->assertArrayHasKey(substr($body, strlen('#/components/schemas/')), $schemas);
                }
            }
        }

        $this->assertSame(['province_id', 'name', 'slug'], $schemas['CityWriteRequest']['required']);
        $this->assertArrayNotHasKey('required', $schemas['CityUpdateRequest']);
        $this->assertContains('null', $schemas['HotelWriteRequest']['properties']['street_id']['type']);
        $this->assertArrayNotHasKey('hotel_id', $schemas['RoomWriteRequest']['properties']);
        $this->assertSame(['name', 'base_capacity'], $schemas['RoomWriteRequest']['required']);
        $this->assertArrayHasKey('ApiPaginatedHotelListResource', $schemas);
        $this->assertArrayHasKey('ApiSuccessHotelResource', $schemas);
        $this->assertSame(
            ['#/components/schemas/PaginationLinks', '#/components/schemas/PaginationMeta'],
            [
                $schemas['ApiPaginatedEnvelope']['properties']['links']['$ref'],
                $schemas['ApiPaginatedEnvelope']['properties']['meta']['$ref'],
            ]
        );

        $cityList = $spec['paths']['/api/v1/cities']['get']['parameters'];
        $cityQueryNames = array_column(array_filter($cityList, fn (array $parameter): bool => $parameter['in'] === 'query'), 'name');
        $this->assertContains('is_featured_homepage', $cityQueryNames);
        $this->assertContains('is_featured_blog', $cityQueryNames);

        $adminCityList = $spec['paths']['/api/v1/admin/cities']['get']['parameters'];
        $adminCityQueryNames = array_column(array_filter($adminCityList, fn (array $parameter): bool => $parameter['in'] === 'query'), 'name');
        $this->assertNotContains('province_id', $adminCityQueryNames);

        $reviewQueryNames = array_column(
            array_filter($spec['paths']['/api/v1/admin/hotels/{hotel}/reviews']['get']['parameters'], fn (array $parameter): bool => $parameter['in'] === 'query'),
            'name'
        );
        $this->assertContains('is_approved', $reviewQueryNames);
    }

    public function test_success_responses_use_route_specific_resource_envelopes(): void
    {
        $spec = $this->generatedSpecification();
        $schemas = $spec['components']['schemas'];

        $this->assertSame(
            '#/components/schemas/ApiPaginatedHotelListResource',
            $spec['paths']['/api/v1/hotels']['get']['responses']['200']['content']['application/json']['schema']['$ref']
        );
        $this->assertSame(
            '#/components/schemas/ApiSuccessHotelResource',
            $spec['paths']['/api/v1/hotels/{hotel}']['get']['responses']['200']['content']['application/json']['schema']['$ref']
        );
        $this->assertSame(
            '#/components/schemas/ApiArrayGalleryMediaResource',
            $spec['paths']['/api/v1/admin/hotels/{hotel}/gallery/media/order']['put']['responses']['200']['content']['application/json']['schema']['$ref']
        );

        foreach ($spec['paths'] as $pathItem) {
            foreach ($pathItem as $operation) {
                foreach ($operation['responses'] ?? [] as $status => $response) {
                    if (! str_starts_with((string) $status, '2')) {
                        continue;
                    }

                    if (str_ends_with($operation['operationId'] ?? '', '_head')) {
                        $this->assertArrayNotHasKey('content', $response);
                        continue;
                    }

                    $reference = $response['content']['application/json']['schema']['$ref'] ?? null;
                    $this->assertNotNull($reference, $operation['operationId'] ?? 'operation');
                    $this->assertNotContains($reference, [
                        '#/components/schemas/ApiSuccessEnvelope',
                        '#/components/schemas/ApiPaginatedEnvelope',
                    ], $operation['operationId'] ?? 'operation');
                    $this->assertArrayHasKey(substr($reference, strlen('#/components/schemas/')), $schemas);
                }
            }
        }
    }

    public function test_pagination_and_media_upload_schemas_are_present(): void
    {
        $spec = $this->generatedSpecification();

        $this->assertArrayHasKey('meta', $spec['components']['schemas']['ApiPaginatedEnvelope']['properties']);
        $upload = $spec['paths']['/api/v1/admin/hotels/{hotel}/gallery/media']['post'];
        $this->assertArrayHasKey('multipart/form-data', $upload['requestBody']['content']);
        $this->assertSame('binary', $upload['requestBody']['content']['multipart/form-data']['schema']['properties']['file']['format']);
    }

    public function test_generated_openapi_does_not_contain_runtime_secrets(): void
    {
        $json = json_encode($this->generatedSpecification(), JSON_THROW_ON_ERROR);
        $secrets = [config('app.key'), config('database.connections.mysql.password')];

        foreach ($secrets as $secret) {
            if (is_string($secret) && $secret !== '') {
                $this->assertStringNotContainsString($secret, $json);
            }
        }
    }

    private function generatedSpecification(): array
    {
        $this->swaggerDocsPath ??= sys_get_temp_dir().DIRECTORY_SEPARATOR.'hotel-api-openapi-'.Str::uuid();

        config([
            'l5-swagger.defaults.paths.docs' => $this->swaggerDocsPath,
            'l5-swagger.defaults.generate_always' => true,
        ]);

        $response = $this->get('/docs');
        $response->assertOk();

        $spec = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR);

        return $spec;
    }
}
