<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoilTrackerSupply extends Model
{
    protected $table = 'b0547_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'last_cost', 'preferred', 'contact_name', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
