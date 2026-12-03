<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicComplianceParty extends Model
{
    protected $table = 'b0300_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'account_note', 'handler_name'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
