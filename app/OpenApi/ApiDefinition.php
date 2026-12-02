<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\OpenApi(version: '3.1.0')]
#[OA\Info(title: 'Hotel API', version: '1.0.0', description: 'مستندات API نسخه ۱. جزئیات قرارداد هر endpoint در صفحه Markdown مستقل route نگهداری می‌شود.')]
#[OA\Server(url: '{scheme}://{host}', description: 'آدرس پایه API برای محیط انتخاب‌شده.', variables: [new OA\ServerVariable(serverVariable: 'scheme', default: 'http', enum: ['http', 'https']), new OA\ServerVariable(serverVariable: 'host', default: 'localhost:8000')])]
#[OA\Security\Scheme(component: 'sanctumBearer', type: 'http', scheme: 'bearer', description: 'Sanctum Personal Access Token؛ این توکن JWT نیست.')]
#[OA\Components(schemas: [new OA\Schema(component: 'ApiSuccessEnvelope', type: 'object', required: ['data', 'message'], properties: [new OA\Property(property: 'data', schema: new OA\Schema()), new OA\Property(property: 'message', schema: new OA\Schema(type: 'string'))]), new OA\Schema(component: 'ApiPaginatedEnvelope', type: 'object', required: ['data', 'links', 'meta', 'message'], properties: [new OA\Property(property: 'data', schema: new OA\Schema(type: 'array', items: new OA\Schema())), new OA\Property(property: 'links', schema: new OA\Schema(ref: '#/components/schemas/PaginationLinks')), new OA\Property(property: 'meta', schema: new OA\Schema(ref: '#/components/schemas/PaginationMeta')), new OA\Property(property: 'message', schema: new OA\Schema(type: 'string'))]), new OA\Schema(component: 'ApiError', type: 'object', required: ['message'], properties: [new OA\Property(property: 'message', schema: new OA\Schema(type: 'string')), new OA\Property(property: 'errors', schema: new OA\Schema(type: 'object', additionalProperties: new OA\Schema\AdditionalProperties(type: 'array', items: new OA\Schema(type: 'string'))))])])]
#[OA\Tag(name: 'Admin / Amenities')]
#[OA\Tag(name: 'Admin / Amenity Categories')]
#[OA\Tag(name: 'Admin / Authentication & Sessions')]
#[OA\Tag(name: 'Admin / Cities')]
#[OA\Tag(name: 'Admin / Hotel Types')]
#[OA\Tag(name: 'Admin / Hotels')]
#[OA\Tag(name: 'Admin / Media')]
#[OA\Tag(name: 'Admin / Policies')]
#[OA\Tag(name: 'Admin / Provinces')]
#[OA\Tag(name: 'Admin / Reviews')]
#[OA\Tag(name: 'Admin / Rooms & Meal Plans')]
#[OA\Tag(name: 'Admin / Streets')]
#[OA\Tag(name: 'Admin / Users')]
#[OA\Tag(name: 'Public / Amenities')]
#[OA\Tag(name: 'Public / Amenity Categories')]
#[OA\Tag(name: 'Public / Cities')]
#[OA\Tag(name: 'Public / Health')]
#[OA\Tag(name: 'Public / Hotel Types')]
#[OA\Tag(name: 'Public / Hotels')]
#[OA\Tag(name: 'Public / Provinces')]
final class ApiDefinition
{
}
