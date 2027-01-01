<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    protected $fillable = [
        'attendance_session_id',
        'student_profile_id',
        'event_uuid',
        'captured_at',
        'received_at',
        'verification_method',
        'status',
        'sync_status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'captured_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function attendanceSession()
    {
        return $this->belongsTo(AttendanceSession::class);
    }

    public function student()
    {
        return $this->belongsTo(StudentProfile::class, 'student_profile_id');
    }

    public function attendanceDevice()
    {
        return $this->belongsTo(AttendanceDevice::class);
    }
}
