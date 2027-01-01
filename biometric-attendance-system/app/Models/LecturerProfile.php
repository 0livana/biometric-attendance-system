<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LecturerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'staff_number',
        'department_id',
        'designation',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function courseOfferings()
    {
        return $this->belongsToMany(
            CourseOffering::class,
            'course_offering_lecturer'
        )
            ->withPivot('assigned_by')
            ->withTimestamps();
    }


    public function attendanceDevices()
    {
        return $this->hasMany(
            AttendanceDevice::class,
            'assigned_lecturer_profile_id'
        );
    }

}
