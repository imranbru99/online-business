<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineBusinessParty extends Model
{
    protected $table = 'b0957_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'due_on', 'window_end', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime', 'renewal_on' => 'date'];
}
