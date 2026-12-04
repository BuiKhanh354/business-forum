<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            if (!Schema::hasColumn('comments', 'is_reported')) {
                $table->boolean('is_reported')->default(false)->after('is_author_liked');
            }
            if (!Schema::hasColumn('comments', 'report_reason')) {
                $table->string('report_reason', 255)->nullable()->after('is_reported');
            }
            if (!Schema::hasColumn('comments', 'reports_count')) {
                $table->unsignedInteger('reports_count')->default(0)->after('report_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            foreach (['reports_count', 'report_reason', 'is_reported'] as $col) {
                if (Schema::hasColumn('comments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
