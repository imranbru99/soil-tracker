<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoilTrackerDiary extends Model
{
    protected $table = 'b0547_diary';

    protected $fillable = ['entry_title', 'owner_name', 'follow_up_on', 'entry_body', 'witness_name', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
