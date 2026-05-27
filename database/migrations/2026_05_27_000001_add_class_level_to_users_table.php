<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'class_level_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('class_level_id')->nullable()->after('school_id')->constrained('class_levels')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'class_level_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['class_level_id']);
                $table->dropColumn('class_level_id');
            });
        }
    }
};