<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('posts', 'is_hidden')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->boolean('is_hidden')->default(false)->after('is_pinned');
            });
        }

        if (! Schema::hasColumn('comments', 'is_hidden')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->boolean('is_hidden')->default(false)->after('likes_count');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('comments', 'is_hidden')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->dropColumn('is_hidden');
            });
        }

        if (Schema::hasColumn('posts', 'is_hidden')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->dropColumn('is_hidden');
            });
        }
    }
};
