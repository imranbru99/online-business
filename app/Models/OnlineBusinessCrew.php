<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineBusinessCrew extends Model
{
    protected $table = 'b0957_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'station_name', 'overtime_ok', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
