<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    public const STATUSES = ['Pending', 'Ongoing', 'Closed'];

    protected $fillable = ['student_id', 'referred_by', 'concern', 'notes', 'referral_date', 'status', 'handled_by'];

    protected $casts = ['referral_date' => 'date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
