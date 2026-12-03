<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerLegalRecord extends Model
{
    protected $table = 'b0603_record';

    protected $fillable = ['matter_code', 'client_name', 'money_amount', 'window_end', 'condition_note', 'renewal_on'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_end' => 'datetime', 'renewal_on' => 'date'];
}
