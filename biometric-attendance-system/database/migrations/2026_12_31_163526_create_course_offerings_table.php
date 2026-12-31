<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_offerings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('semester_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('department_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('section', 30)->default('A');

            $table->unsignedSmallInteger('capacity')->nullable();

            $table->string('status', 20)->default('planned');

            $table->timestamps();

            $table->unique(
                ['course_id', 'semester_id', 'section'],
                'course_offering_unique_section'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_offerings');
    }
};