<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ad_licenses', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->bigInteger('user_id')->unsigned()->nullable();
            $table->bigInteger('estate_id')->unsigned();
            $table->enum('type', ['sell', 'rent']);
            $table->enum('status', ['pending', 'approved', 'cancelled', 'closed'])->default('pending');
            $table->string('price', 191);
            $table->dateTime('accepted_at')->nullable();
            $table->string('owner_name', 191);
            $table->string('owner_phone', 191);
            $table->unsignedBigInteger('price_of_meters')->unsigned()->nullable();
            $table->string('instrument_number', 191)->nullable();
            $table->enum('advertiser_relation', ['owner', 'agent', 'marketer'])->default('owner');
            $table->string('license_number', 191)->nullable();
            $table->double('license_cost', 8, 2)->default(0.00);
            $table->string('nationality_id', 191)->nullable();
            $table->string('building_number', 191)->nullable();
            $table->string('additional_number', 191)->nullable();
            $table->string('postal_number', 191)->nullable();
            $table->json('ownership_data')->nullable();
            $table->string('nationality_type', 191)->nullable();
            $table->string('user_price', 191)->nullable();
            $table->foreign('estate_id')->references('id')->on('estates')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
        });
        DB::statement("ALTER TABLE estates MODIFY type ENUM('ad', 'ad_request','ad_license')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_licenses');
    }
};
