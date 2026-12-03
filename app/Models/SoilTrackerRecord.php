<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoilTrackerRecord extends Model
{
    protected $table = 'b0547_record';

    protected $fillable = ['field_code', 'crop_name', 'field_note', 'owner_name', 'external_ref', 'sequence_no'];

    protected $casts = [];
}
