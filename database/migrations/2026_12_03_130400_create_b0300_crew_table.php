<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0300_crew', function (Blueprint $table) {
            $table->id();
            $table->string('skill_name');
            $table->boolean('overtime_ok')->default(false);
            $table->string('badge_code');
            $table->string('emergency_name');
            $table->string('shift_name');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0300_crew');
    }
};
