<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicComplianceRecord extends Model
{
    protected $table = 'b0300_record';

    protected $fillable = ['control_name', 'rule_ref', 'next_due', 'finding_count', 'clinician_name', 'money_amount'];

    protected $casts = ['next_due' => 'date', 'money_amount' => 'decimal:2'];
}
