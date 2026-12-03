<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicComplianceCrew extends Model
{
    protected $table = 'b0300_crew';

    protected $fillable = ['skill_name', 'overtime_ok', 'badge_code', 'emergency_name', 'shift_name', 'hourly_rate'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
