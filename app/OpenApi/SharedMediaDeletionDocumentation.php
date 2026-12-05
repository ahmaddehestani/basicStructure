<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Operation(method: 'delete', path: '/api/v1/admin/gallery/media/{media}', operationId: 'api_v1_admin_gallery_media_destroy_delete', summary: 'حذف صریح رسانهٔ بلااستفاده', description: 'مدیر و توکن Sanctum لازم است. رسانه باید متعلق به مالک مستقل و از مجموعهٔ تصاویر گالری باشد. در صورت وجود ارتباط گالری پاسخ 409 است.', tags: ['Admin / Media'], parameters: [new OA\Parameter(name: 'media', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))], responses: [new OA\Response(response: '200', description: 'رسانه حذف شد.', content: [new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiEmptySuccess'))]), new OA\Response(response: '401', description: 'توکن معتبر لازم است.', content: [new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiError'))]), new OA\Response(response: '403', description: 'نقش مدیر لازم است.', content: [new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiError'))]), new OA\Response(response: '404', description: 'رسانهٔ مستقل یافت نشد.', content: [new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiError'))]), new OA\Response(response: '409', description: 'رسانه در حال استفاده است.', content: [new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiError'))])], security: [new OA\Security\Requirement(scheme: 'sanctumBearer')])]
final class SharedMediaDeletionDocumentation
{
}
