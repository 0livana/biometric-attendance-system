<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateAcademicCalendarStatuses extends Command
{
    protected $signature = 'academic-calendar:update-statuses';

    protected $description = 'Automatically update academic session and semester statuses based on their dates';

    public function handle(): int
    {
        $today = now()->toDateString();

        // Update academic sessions that have not started.
        $plannedSessions = DB::table('academic_sessions')
            ->whereDate('start_date', '>', $today)
            ->update(['status' => 'planned']);

        // Activate academic sessions within their date ranges.
        $activeSessions = DB::table('academic_sessions')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->update(['status' => 'active']);

        // Close academic sessions after their end dates.
        $closedSessions = DB::table('academic_sessions')
            ->whereDate('end_date', '<', $today)
            ->update(['status' => 'closed']);

        // Update semesters that have not started.
        $plannedSemesters = DB::table('semesters')
            ->whereDate('start_date', '>', $today)
            ->update(['status' => 'planned']);

        // Activate semesters within their date ranges.
        $activeSemesters = DB::table('semesters')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->update(['status' => 'active']);

        // Close semesters after their end dates.
        $closedSemesters = DB::table('semesters')
            ->whereDate('end_date', '<', $today)
            ->update(['status' => 'closed']);

        $this->info('Academic calendar statuses updated successfully.');

        $this->table(
            ['Record', 'Planned', 'Active', 'Closed'],
            [
                [
                    'Academic Sessions',
                    $plannedSessions,
                    $activeSessions,
                    $closedSessions,
                ],
                [
                    'Semesters',
                    $plannedSemesters,
                    $activeSemesters,
                    $closedSemesters,
                ],
            ]
        );

        return self::SUCCESS;
    }
}
