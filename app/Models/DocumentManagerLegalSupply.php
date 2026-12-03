<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerLegalSupply extends Model
{
    protected $table = 'b0603_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'warehouse_name', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = [];
}
