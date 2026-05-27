<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code')->nullable();
            $table->text('address')->nullable();
            $table->string('website')->nullable();
            $table->json('options')->nullable();
            $table->timestamps();
        });

        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('school_module', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['school_id', 'module_id']);
        });

        Schema::create('curricula', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('class_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('grading_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('grade');
            $table->integer('min_score');
            $table->integer('max_score');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('curriculum_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_level_id')->constrained('class_levels')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['curriculum_id', 'class_level_id', 'subject_id'], 'curriculum_class_subject_unique');
        });

        Schema::create('school_curriculum', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('curriculum_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['school_id', 'curriculum_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_curriculum');
        Schema::dropIfExists('curriculum_subject');
        Schema::dropIfExists('grading_criteria');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('class_levels');
        Schema::dropIfExists('curriculums');
        Schema::dropIfExists('school_module');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('schools');
    }
};
