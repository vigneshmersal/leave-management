<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'department',
    ];

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function pendingLeaves(): HasMany
    {
        return $this->hasMany(LeaveRequest::class)->where('status', 'pending');
    }

    public function approvedLeaves(): HasMany
    {
        return $this->hasMany(LeaveRequest::class)->where('status', 'approved');
    }
}
