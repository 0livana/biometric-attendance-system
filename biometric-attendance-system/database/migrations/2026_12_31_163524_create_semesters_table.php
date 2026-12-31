<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('academic_session_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('name', 50);
            $table->string('code', 30);

            $table->date('start_date');
            $table->date('end_date');

            $table->string('status', 20)->default('planned');

            $table->timestamps();

            $table->unique(['academic_session_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semesters');
    }
};