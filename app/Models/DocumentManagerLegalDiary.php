<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerLegalDiary extends Model
{
    protected $table = 'b0603_diary';

    protected $fillable = ['entry_title', 'entry_body', 'severity', 'witness_name', 'attachment_ref', 'diary_note'];

    protected $casts = [];
}
