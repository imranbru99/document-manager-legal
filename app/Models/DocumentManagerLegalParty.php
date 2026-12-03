<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerLegalParty extends Model
{
    protected $table = 'b0603_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'opened_on', 'window_end', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'window_end' => 'datetime'];
}
