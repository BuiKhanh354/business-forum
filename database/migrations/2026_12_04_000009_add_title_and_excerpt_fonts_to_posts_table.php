<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'title_font')) {
                $table->string('title_font', 120)->nullable()->after('title');
            }
            if (!Schema::hasColumn('posts', 'excerpt_font')) {
                $table->string('excerpt_font', 120)->nullable()->after('excerpt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'title_font')) {
                $table->dropColumn('title_font');
            }
            if (Schema::hasColumn('posts', 'excerpt_font')) {
                $table->dropColumn('excerpt_font');
            }
        });
    }
};
