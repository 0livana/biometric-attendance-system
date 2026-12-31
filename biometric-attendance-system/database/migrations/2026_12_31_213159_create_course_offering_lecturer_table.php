
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_offering_lecturer', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_offering_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('lecturer_profile_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['course_offering_id', 'lecturer_profile_id'],
                'offering_lecturer_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_offering_lecturer');
    }
};
