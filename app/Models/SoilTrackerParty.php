<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoilTrackerParty extends Model
{
    protected $table = 'b0547_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'opened_on', 'approved_flag', 'source_name'];

    protected $casts = ['opened_on' => 'date', 'approved_flag' => 'boolean'];
}
