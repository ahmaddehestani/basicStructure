<?php

namespace Tests\Unit;

use App\Http\Resources\AttractionResource;
use App\Models\Attraction;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Http\Request;
use Tests\TestCase;

class HotelAttractionResourceTest extends TestCase
{
    public function test_distance_is_converted_without_turning_null_into_zero(): void
    {
        $attraction = new Attraction(['name' => 'Museum']);
        $pivot = new Pivot();
        $pivot->setTable('attraction_hotel');
        $pivot->distance_meters = 1250;
        $attraction->setRelation('pivot', $pivot);
        $resource = new AttractionResource($attraction);
        $this->assertSame(1.25, $resource->resolve(Request::create('/'))['distance_kilometers']);
        $pivot->distance_meters = null;
        $this->assertNull($resource->resolve(Request::create('/'))['distance_kilometers']);
        $pivot->distance_meters = 0;
        $this->assertEquals(0, $resource->resolve(Request::create('/'))['distance_kilometers']);
    }
}
