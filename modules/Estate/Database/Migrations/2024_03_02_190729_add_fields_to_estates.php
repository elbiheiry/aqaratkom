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
        Schema::table('estates', function (Blueprint $table) {
            $table->json('rerBorders')->nullable();
            $table->boolean('is_constrained')->default(false);
            $table->boolean('is_pawned')->default(false);
            $table->boolean('is_halted')->default(false);
            $table->boolean('is_testment')->default(false);
            $table->json('rer_constraints')->nullable();
            // $table->string('district')->nullable();
            $table->unsignedBigInteger('street_width')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('', function (Blueprint $table) {
        });
    }
};
