
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attendance_session_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('student_profile_id')
                ->constrained()
                ->restrictOnDelete();

            // UUID generated once for each device attendance event.
            $table->uuid('event_uuid')->unique();

            $table->dateTime('captured_at');

            $table->dateTime('received_at');

            $table->string('verification_method', 30)->default('fingerprint');

            $table->string('status', 20)->default('present');

            $table->string('sync_status', 20)->default('synced');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique(
                ['attendance_session_id', 'student_profile_id'],
                'attendance_session_student_unique'
            );

            $table->index(['attendance_session_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
