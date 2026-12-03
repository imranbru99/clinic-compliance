<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0300_party', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('chart_no');
            $table->unsignedInteger('visit_count')->default(0);
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->text('account_note')->nullable();
            $table->string('handler_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0300_party');
    }
};
