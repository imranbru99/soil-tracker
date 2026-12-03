<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoilTrackerCash extends Model
{
    protected $table = 'b0547_cash';

    protected $fillable = ['money_title', 'issued_on', 'paid_amount', 'money_state', 'reference_code', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2'];
}
