<?php

use App\Models\Hotel;
use App\Models\SharedMediaOwner;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hotelTypes = array_unique([Hotel::class, (new Hotel)->getMorphClass()]);
        $unlinked = DB::table('media')->whereIn('model_type', $hotelTypes)->where('collection_name', 'hotel-images')
            ->whereNotExists(function ($query): void {
                $query->selectRaw('1')->from('hotel_gallery_media')
                    ->whereColumn('hotel_gallery_media.media_id', 'media.id')
                    ->whereColumn('hotel_gallery_media.hotel_id', 'media.model_id');
            })->exists();
        if ($unlinked) {
            throw new RuntimeException('Legacy hotel gallery media without matching links must be resolved before migration.');
        }

        Schema::create('shared_media_owners', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });

        DB::transaction(function () use ($hotelTypes): void {
            $ownerId = DB::table('shared_media_owners')->insertGetId(['created_at' => now(), 'updated_at' => now()]);
            $ownerType = (new SharedMediaOwner)->getMorphClass();
            DB::table('media')->whereIn('model_type', $hotelTypes)->where('collection_name', 'hotel-images')
                ->orderBy('id')->chunkById(500, function ($items) use ($ownerId, $ownerType): void {
                    DB::table('media')->whereIn('id', $items->pluck('id'))->update(['model_type' => $ownerType, 'model_id' => $ownerId]);
                });
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Automatic rollback is unsafe for shared gallery media; use a reviewed restoration procedure.');
    }
};
