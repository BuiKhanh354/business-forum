<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('posts') && Schema::hasColumn('posts', 'title')) {
            DB::statement('ALTER TABLE posts MODIFY title TEXT NOT NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('posts') && Schema::hasColumn('posts', 'title')) {
            DB::statement('ALTER TABLE posts MODIFY title VARCHAR(255) NOT NULL');
        }
    }
};
