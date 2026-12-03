<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0805_crew', function (Blueprint $table) {
            $table->id();
            $table->string('station_name');
            $table->boolean('overtime_ok')->default(false);
            $table->string('emergency_name');
            $table->string('shift_name');
            $table->unsignedInteger('hours_week')->default(0);
            $table->boolean('active_crew')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0805_crew');
    }
};
