<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentService extends Model
{
    protected $fillable = [
        'name',
        'description',
        'duration_minutes',
        'is_active',
    ];
}