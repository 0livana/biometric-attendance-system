
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_api_nonces', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attendance_device_id')
                ->constrained('attendance_devices')
                ->cascadeOnDelete();

            $table->string('nonce', 100);
            $table->timestamp('expires_at');

            $table->timestamps();

            $table->unique(
                ['attendance_device_id', 'nonce'],
                'device_nonce_unique'
            );

            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_api_nonces');
    }
};
