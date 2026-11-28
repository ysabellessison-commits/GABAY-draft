<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_no', 'full_name', 'course_year', 'birthdate', 'sex', 'contact_no', 'address',
        'guardian_name', 'guardian_contact', 'concern', 'family_background', 'current_conditions',
        'career_info', 'date_visited', 'is_confidential', 'assigned_to', 'created_by',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'date_visited' => 'date',
        'is_confidential' => 'boolean',
    ];

    public function referrals()
    {
        return $this->hasMany(Referral::class);
    }

    public function counselor()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /** Admins see everything; staff see non-confidential records and confidential ones assigned to them. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where(fn ($q) => $q->where('is_confidential', false)->orWhere('assigned_to', $user->id));
    }
}
