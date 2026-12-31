<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('department_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('name', 180);
            $table->string('code', 40);

            $table->string('award_type', 50)->nullable();
            $table->unsignedTinyInteger('duration_years')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(['department_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programmes');
    }
};