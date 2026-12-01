<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->boolean('is_active')->default(false)->after('is_hunt');
            $table->boolean('is_published')->default(false)->after('is_active');
            $table->index(['is_active', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'is_published']);
            $table->dropColumn(['is_active', 'is_published']);
        });
    }
};
