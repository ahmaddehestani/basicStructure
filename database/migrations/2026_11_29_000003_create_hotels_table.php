<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('street_id')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->mediumText('description')->nullable();
            $table->boolean('is_hunt')->default(false);
            $table->timestamps();

            $table->foreign(['city_id', 'street_id'])
                ->references(['city_id', 'id'])
                ->on('streets')
                ->restrictOnDelete();
            $table->index(['city_id', 'street_id']);
            $table->index('is_hunt');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
