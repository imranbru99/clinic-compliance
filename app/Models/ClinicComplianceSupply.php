<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicComplianceSupply extends Model
{
    protected $table = 'b0300_supply';

    protected $fillable = ['sku_code', 'last_cost', 'lead_days', 'contract_until', 'supply_note', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
