<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineBusinessRecord extends Model
{
    protected $table = 'b0957_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'desk_note', 'quantity_count', 'condition_note'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date'];
}
