<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    public const STATUSES = ['Pending', 'Confirmed', 'Done', 'Cancelled'];

    protected $fillable = ['requester_type', 'requester_name', 'email', 'student_no', 'preferred_date', 'reason', 'status'];

    protected $casts = ['preferred_date' => 'date'];
}
