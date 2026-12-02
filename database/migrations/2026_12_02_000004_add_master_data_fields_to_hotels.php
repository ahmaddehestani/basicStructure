<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table): void {
            $table->foreignId('hotel_type_id')->nullable()->after('city_id')->constrained('hotel_types')->restrictOnDelete();
            $table->string('full_name', 255)->nullable();
            $table->unsignedTinyInteger('star_rating')->nullable();
            $table->text('address')->nullable();
            $table->unsignedSmallInteger('year_built')->nullable();
            $table->unsignedSmallInteger('year_renovated')->nullable();
            $table->unsignedSmallInteger('floor_count')->nullable();
            $table->unsignedInteger('total_rooms')->nullable();
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->string('short_description', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->index('star_rating');
            $table->index(['is_active', 'is_published', 'is_hunt', 'sort_order', 'name'], 'hotels_public_order_index');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table): void {
            $table->dropForeign(['hotel_type_id']);
            $table->dropIndex(['star_rating']);
            $table->dropIndex('hotels_public_order_index');
            $table->dropColumn(['hotel_type_id', 'full_name', 'star_rating', 'address', 'year_built', 'year_renovated', 'floor_count', 'total_rooms', 'check_in_time', 'check_out_time', 'short_description', 'sort_order']);
        });
    }
};
