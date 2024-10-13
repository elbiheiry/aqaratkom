<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->enum('payment_type', ['cash', 'installment'])->nullable();
            $table->enum('rent_type', ['daily', 'monthly', 'yearly'])->nullable();
            $table->enum('furniture_type', ['none', 'half_finish', 'full_finish', 'full_furniture', 'half_furniture'])->nullable();
            $table->enum('usage', ['residential', 'commercial'])->nullable();
            $table->enum('owner_relation', ['owner', 'broker'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ads', function (Blueprint $table) {});
    }
};
