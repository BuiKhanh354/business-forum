<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('posts', 'is_pinned')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->boolean('is_pinned')->default(false)->after('is_featured');
                $table->index(['is_published', 'is_pinned', 'id'], 'posts_feed_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('posts', 'is_pinned')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->dropIndex('posts_feed_idx');
                $table->dropColumn('is_pinned');
            });
        }
    }
};
