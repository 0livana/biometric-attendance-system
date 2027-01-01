
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_offering_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('title', 150);

            $table->date('session_date');

            $table->dateTime('scheduled_open_at');

            $table->dateTime('scheduled_close_at');

            $table->dateTime('opened_at')->nullable();

            $table->dateTime('closed_at')->nullable();

            $table->string('status', 20)->default('scheduled');

            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['course_offering_id', 'session_date']);

            $table->index(
                ['status', 'scheduled_open_at', 'scheduled_close_at'],
                'att_sessions_status_time_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_sessions');
    }
};
