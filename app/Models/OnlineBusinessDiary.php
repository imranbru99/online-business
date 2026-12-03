<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineBusinessDiary extends Model
{
    protected $table = 'b0957_diary';

    protected $fillable = ['entry_title', 'happened_on', 'entry_body', 'severity', 'cost_impact', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2'];
}
