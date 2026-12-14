<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            // Kode prodi pemilik (5025/5053/5054). NULL = mata kuliah bersama, misalnya TPB.
            $table->char('program_code', 4)->nullable()->index();
            $table->string('name');
            $table->unsignedTinyInteger('semester')->index();
            $table->unsignedTinyInteger('sks');
            $table->boolean('is_elective')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('material_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->string('slug', 60)->unique();
            $table->string('icon', 40)->default('file-earmark-text');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('course_moderators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['course_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_moderators');
        Schema::dropIfExists('material_types');
        Schema::dropIfExists('courses');
    }
};
