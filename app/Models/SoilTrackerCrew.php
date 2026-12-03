<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoilTrackerCrew extends Model
{
    protected $table = 'b0547_crew';

    protected $fillable = ['crew_name', 'shift_name', 'station_name', 'review_on', 'badge_code', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
