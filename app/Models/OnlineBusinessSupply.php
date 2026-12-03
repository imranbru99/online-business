<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineBusinessSupply extends Model
{
    protected $table = 'b0957_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
