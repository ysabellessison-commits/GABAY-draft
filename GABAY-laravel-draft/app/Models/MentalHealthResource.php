<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentalHealthResource extends Model
{
    protected $table = 'mental_health_resources';

    protected $fillable = ['type', 'name', 'specialty', 'contact', 'address'];
}
