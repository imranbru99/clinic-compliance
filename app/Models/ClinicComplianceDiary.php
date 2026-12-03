<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicComplianceDiary extends Model
{
    protected $table = 'b0300_diary';

    protected $fillable = ['location_name', 'entry_body', 'witness_name', 'public_flag', 'diary_note', 'happened_at'];

    protected $casts = ['public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
