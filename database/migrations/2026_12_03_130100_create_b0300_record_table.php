<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0300_record', function (Blueprint $table) {
            $table->id();
            $table->string('control_name');
            $table->string('rule_ref');
            $table->date('next_due')->nullable();
            $table->unsignedInteger('finding_count')->default(0);
            $table->string('clinician_name');
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0300_record');
    }
};
