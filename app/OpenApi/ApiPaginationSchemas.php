<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'PaginationLinks', type: 'object', required: ['first', 'last', 'prev', 'next'], properties: [new OA\Property(property: 'first', schema: new OA\Schema(type: ['string', 'null'], format: 'uri')), new OA\Property(property: 'last', schema: new OA\Schema(type: ['string', 'null'], format: 'uri')), new OA\Property(property: 'prev', schema: new OA\Schema(type: ['string', 'null'], format: 'uri')), new OA\Property(property: 'next', schema: new OA\Schema(type: ['string', 'null'], format: 'uri'))])]
#[OA\Schema(component: 'PaginationLink', type: 'object', required: ['url', 'label', 'active'], properties: [new OA\Property(property: 'url', schema: new OA\Schema(type: ['string', 'null'], format: 'uri')), new OA\Property(property: 'label', schema: new OA\Schema(type: 'string')), new OA\Property(property: 'active', schema: new OA\Schema(type: 'boolean'))])]
#[OA\Schema(component: 'PaginationMeta', type: 'object', required: ['current_page', 'from', 'last_page', 'links', 'path', 'per_page', 'to', 'total'], properties: [new OA\Property(property: 'current_page', schema: new OA\Schema(type: 'integer')), new OA\Property(property: 'from', schema: new OA\Schema(type: ['integer', 'null'])), new OA\Property(property: 'last_page', schema: new OA\Schema(type: 'integer')), new OA\Property(property: 'links', schema: new OA\Schema(type: 'array', items: new OA\Schema(ref: '#/components/schemas/PaginationLink'))), new OA\Property(property: 'path', schema: new OA\Schema(type: 'string', format: 'uri')), new OA\Property(property: 'per_page', schema: new OA\Schema(type: 'integer')), new OA\Property(property: 'to', schema: new OA\Schema(type: ['integer', 'null'])), new OA\Property(property: 'total', schema: new OA\Schema(type: 'integer'))])]
final class ApiPaginationSchemas
{
}
