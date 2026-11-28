<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FieldOption extends Model
{
    public const GROUPS = ['course' => 'Courses', 'diagnosis' => 'Diagnosis / Concerns', 'referral_source' => 'Referral sources'];

    protected $fillable = ['group', 'label'];

    public static function labels(string $group): array
    {
        return static::where('group', $group)->orderBy('label')->pluck('label')->all();
    }
}
