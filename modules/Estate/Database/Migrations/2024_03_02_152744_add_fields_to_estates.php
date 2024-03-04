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
            $table->string('district')->nullable();
            $table->string('street')->nullable();
            $table->string('brokerage_license_number')->nullable();
            $table->foreignId('region_id')->nullable()->constrained('regions')->onDelete('SET NULL');
            $table->foreignId('authority_city_id')->nullable()->constrained('authority_cities')->onDelete('SET NULL');
            $table->foreignId('age_id')->nullable()->constrained('ages')->onDelete('SET NULL');
            $table->foreignId('property_face_id')->nullable()->constrained('property_faces')->onDelete('SET NULL');
            $table->foreignId('property_instrument_paper_id')->nullable()->constrained('property_instrument_papers')->onDelete('SET NULL');
            $table->json('authority_response')->nullable();
            $table->string('qr_code')->nullable();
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
