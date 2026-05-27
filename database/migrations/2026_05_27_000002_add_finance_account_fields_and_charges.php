<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            if (! Schema::hasColumn('accounts', 'amount')) {
                $table->decimal('amount', 12, 2)->default(0)->after('code');
            }
            if (! Schema::hasColumn('accounts', 'schedule')) {
                $table->string('schedule')->default('one_time')->after('amount');
            }
            if (! Schema::hasColumn('accounts', 'scope')) {
                $table->string('scope')->default('whole_school')->after('schedule');
            }
        });

        Schema::create('account_class_level', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_level_id')->constrained('class_levels')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['account_id', 'class_level_id']);
        });

        Schema::create('account_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('class_level_id')->nullable()->constrained('class_levels')->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('pending');
            $table->timestamp('due_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('receipt_serial')->nullable();
            $table->foreignId('logged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['account_id', 'student_id', 'status'], 'account_charge_student_status_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_charges');
        Schema::dropIfExists('account_class_level');

        Schema::table('accounts', function (Blueprint $table) {
            if (Schema::hasColumn('accounts', 'scope')) {
                $table->dropColumn('scope');
            }
            if (Schema::hasColumn('accounts', 'schedule')) {
                $table->dropColumn('schedule');
            }
            if (Schema::hasColumn('accounts', 'amount')) {
                $table->dropColumn('amount');
            }
        });
    }
};