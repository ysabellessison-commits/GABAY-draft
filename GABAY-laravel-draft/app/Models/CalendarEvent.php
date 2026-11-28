<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    protected $fillable = ['title', 'type', 'event_date', 'body', 'created_by'];

    protected $casts = ['event_date' => 'date'];
}
