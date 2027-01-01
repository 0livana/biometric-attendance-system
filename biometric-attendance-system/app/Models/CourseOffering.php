<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CourseOffering extends Model
{
    protected $fillable = [
        'course_id',
        'semester_id',
        'department_id',
        'section',
        'capacity',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function programmes(): BelongsToMany
    {
        return $this->belongsToMany(Programme::class, 'course_offering_programme')
            ->withTimestamps();
    }

    public function lecturers()
    {
        return $this->belongsToMany(
            LecturerProfile::class,
            'course_offering_lecturer'
        )
            ->withPivot('assigned_by')
            ->withTimestamps();
    }

    public function registrations()
    {
        return $this->hasMany(CourseRegistration::class);
    }

    public function attendanceSessions()
    {
        return $this->hasMany(AttendanceSession::class);
    }
}