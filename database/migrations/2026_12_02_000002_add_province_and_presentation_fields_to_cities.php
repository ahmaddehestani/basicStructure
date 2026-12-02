<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cities', function (Blueprint $table): void {
            $table->foreignId('province_id')->nullable()->after('id')->constrained()->restrictOnDelete();
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();
            $table->boolean('is_featured_homepage')->default(false);
            $table->boolean('is_featured_blog')->default(false);
            $table->unsignedInteger('homepage_sort_order')->default(0);
            $table->unsignedInteger('blog_sort_order')->default(0);
            $table->index(['province_id', 'name']);
            $table->index(['is_featured_homepage', 'homepage_sort_order']);
            $table->index(['is_featured_blog', 'blog_sort_order']);
        });
    }

    public function down(): void
    {
        Schema::table('cities', function (Blueprint $table): void {
            $table->dropForeign(['province_id']);
            $table->dropIndex(['province_id', 'name']);
            $table->dropIndex(['is_featured_homepage', 'homepage_sort_order']);
            $table->dropIndex(['is_featured_blog', 'blog_sort_order']);
            $table->dropColumn(['province_id', 'description', 'short_description', 'is_featured_homepage', 'is_featured_blog', 'homepage_sort_order', 'blog_sort_order']);
        });
    }
};
