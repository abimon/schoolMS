<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'admission_number')) {
                $table->string('admission_number')->nullable()->after('class_level_id');
            }
            if (! Schema::hasColumn('users', 'guardian_name')) {
                $table->string('guardian_name')->nullable()->after('admission_number');
            }
            if (! Schema::hasColumn('users', 'guardian_email')) {
                $table->string('guardian_email')->nullable()->after('guardian_name');
            }
            if (! Schema::hasColumn('users', 'enrollment_date')) {
                $table->date('enrollment_date')->nullable()->after('guardian_email');
            }
            if (! Schema::hasColumn('users', 'relationship')) {
                $table->string('relationship')->nullable()->after('guardian_email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'admission_number')) {
                $table->dropColumn('admission_number');
            }
            if (Schema::hasColumn('users', 'guardian_name')) {
                $table->dropColumn('guardian_name');
            }
            if (Schema::hasColumn('users', 'guardian_email')) {
                $table->dropColumn('guardian_email');
            }
            if (Schema::hasColumn('users', 'enrollment_date')) {
                $table->dropColumn('enrollment_date');
            }
            if (Schema::hasColumn('users', 'relationship')) {
                $table->dropColumn('relationship');
            }
        });
    }
};