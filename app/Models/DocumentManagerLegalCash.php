<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerLegalCash extends Model
{
    protected $table = 'b0603_cash';

    protected $fillable = ['money_title', 'net_amount', 'money_state', 'chase_on', 'receipt_sent', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
