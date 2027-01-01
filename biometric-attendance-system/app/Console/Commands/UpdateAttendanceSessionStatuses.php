<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateAttendanceSessionStatuses extends Command
{
    protected $signature = 'attendance:update-session-statuses';

    protected $description = 'Automatically open and close attendance sessions';

    public function handle(): int
    {
        $now = now();

        $opened = DB::table('attendance_sessions')
            ->where('status', 'scheduled')
            ->where('scheduled_open_at', '<=', $now)
            ->where('scheduled_close_at', '>', $now)
            ->update([
                'status' => 'open',
                'opened_at' => $now,
                'updated_at' => $now,
            ]);

        $closed = DB::table('attendance_sessions')
            ->whereIn('status', ['scheduled', 'open'])
            ->where('scheduled_close_at', '<=', $now)
            ->update([
                'status' => 'closed',
                'closed_at' => $now,
                'updated_at' => $now,
            ]);

        $this->info("Attendance sessions opened: {$opened}");
        $this->info("Attendance sessions closed: {$closed}");

        return self::SUCCESS;
    }
}
