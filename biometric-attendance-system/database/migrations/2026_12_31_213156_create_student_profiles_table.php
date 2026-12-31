
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('matric_number', 50)->unique();

            $table->foreignId('programme_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('academic_level_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedSmallInteger('admission_year');

            $table->string('status', 20)->default('active');

            $table->timestamps();

            $table->index(['programme_id', 'academic_level_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
