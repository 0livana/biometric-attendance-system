
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_devices', function (Blueprint $table) {
            $table->id();

            $table->string('device_uid', 100)->unique();
            $table->string('name', 150);
            $table->string('serial_number', 100)->nullable()->unique();

            $table->string('hardware_model', 100)->nullable();
            $table->string('firmware_version', 50)->nullable();

            // Encrypted device secret. Store as TEXT.
            $table->text('device_secret');

            $table->foreignId('assigned_lecturer_profile_id')
                ->nullable()
                ->constrained('lecturer_profiles')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('status', 20)->default('pending');

            $table->timestamp('activated_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'last_seen_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_devices');
    }
};
