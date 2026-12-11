<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->index(['is_published', 'is_pinned', 'id'], 'idx_posts_pub_pin_id');
            $table->index(['is_published', 'likes_count', 'views_count'], 'idx_posts_pub_featured');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->index(['post_id', 'parent_id', 'id'], 'idx_comments_post_parent');
            $table->index('is_read', 'idx_comments_is_read');
        });

        Schema::table('user_notifications', function (Blueprint $table) {
            $table->index(['user_id', 'is_read', 'type', 'id'], 'idx_unotif_user_read_type');
        });

        Schema::table('bookmarks', function (Blueprint $table) {
            $table->index(['user_id', 'post_id'], 'idx_bookmarks_user_post');
        });

        Schema::table('proposals', function (Blueprint $table) {
            $table->index(['is_read', 'id'], 'idx_proposals_read_id');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex('idx_posts_pub_pin_id');
            $table->dropIndex('idx_posts_pub_featured');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex('idx_comments_post_parent');
            $table->dropIndex('idx_comments_is_read');
        });

        Schema::table('user_notifications', function (Blueprint $table) {
            $table->dropIndex('idx_unotif_user_read_type');
        });

        Schema::table('bookmarks', function (Blueprint $table) {
            $table->dropIndex('idx_bookmarks_user_post');
        });

        Schema::table('proposals', function (Blueprint $table) {
            $table->dropIndex('idx_proposals_read_id');
        });
    }
};
