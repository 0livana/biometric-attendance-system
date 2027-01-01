<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    protected $fillable = [
        'course_offering_id',
        'created_by',
        'title',
        'session_date',
        'scheduled_open_at',
        'scheduled_close_at',
        'opened_at',
        'closed_at',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'scheduled_open_at' => 'datetime',
            'scheduled_close_at' => 'datetime',
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function courseOffering()
    {
        return $this->belongsTo(CourseOffering::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
