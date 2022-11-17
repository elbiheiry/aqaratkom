<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->double('amount');
            $table->string('national_number');
            $table->enum('status', ['pending', 'approved', 'canceled'])->default('pending');
            $table->double('total')->nullable();
            $table->foreignId('user_id')->nullable()->constrained();
            $table->foreignId('auction_id')->nullable()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bids');
    }
};
