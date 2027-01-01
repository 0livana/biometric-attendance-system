<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceDevice extends Model
{
    protected $fillable = [
        'device_uid',
        'name',
        'serial_number',
        'hardware_model',
        'firmware_version',
        'device_secret',
        'assigned_lecturer_profile_id',
        'created_by',
        'status',
        'activated_at',
        'revoked_at',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'device_secret' => 'encrypted',
            'activated_at' => 'datetime',
            'revoked_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }

    public function assignedLecturer(): BelongsTo
    {
        return $this->belongsTo(
            LecturerProfile::class,
            'assigned_lecturer_profile_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }
}
