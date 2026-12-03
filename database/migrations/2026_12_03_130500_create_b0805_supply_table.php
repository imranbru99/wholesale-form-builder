<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0805_supply', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->boolean('preferred')->default(false);
            $table->string('contact_name');
            $table->date('contract_until')->nullable();
            $table->boolean('quality_ok')->default(false);
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0805_supply');
    }
};
