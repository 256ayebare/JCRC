<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentLog extends Model
{
    protected $fillable = [
        'appointment_id',
        'user_id',
        'action',
        'old_status',
        'new_status',
        'remarks',
    ];
}