<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerLegalCrew extends Model
{
    protected $table = 'b0603_crew';

    protected $fillable = ['crew_name', 'hired_on', 'hours_week', 'overtime_ok', 'crew_note', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
