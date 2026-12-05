<?php

use App\Models\Hotel;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_gallery_media', function (Blueprint $table): void {
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->foreignId('gallery_category_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->primary(['hotel_id', 'media_id']);
            $table->index(['hotel_id', 'is_active', 'sort_order']);
        });

        DB::table('media')
            ->whereIn('model_type', array_unique(['App\\Models\\Hotel', (new Hotel)->getMorphClass()]))
            ->where('collection_name', 'hotel-images')
            ->orderBy('id')
            ->chunkById(500, function ($items): void {
                foreach ($items as $item) {
                    DB::table('hotel_gallery_media')->insert([
                        'hotel_id' => $item->model_id,
                        'media_id' => $item->id,
                        'gallery_category_id' => $item->gallery_category_id,
                        'is_active' => true,
                        'sort_order' => $item->order_column ?? 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_gallery_media');
    }
};
