
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_registrations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_profile_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('course_offering_id')
                ->constrained()
                ->restrictOnDelete();

            $table->timestamp('registered_at')->nullable();

            $table->string('status', 20)->default('registered');

            $table->timestamps();

            $table->unique(
                ['student_profile_id', 'course_offering_id'],
                'student_offering_unique'
            );

            $table->index(['course_offering_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_registrations');
    }
};
