<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_offering_programme', function (Blueprint $table) {
            $table->foreignId('course_offering_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('programme_id')
                ->constrained()
                ->restrictOnDelete();

            $table->primary([
                'course_offering_id',
                'programme_id',
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_offering_programme');
    }
};