<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineBusinessCash extends Model
{
    protected $table = 'b0957_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'receipt_sent', 'currency_code', 'money_note'];

    protected $casts = ['due_on' => 'date', 'receipt_sent' => 'boolean'];
}
