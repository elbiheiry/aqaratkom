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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('marketer_profile_id')->after('type')->nullable()->constrained();
            $table->foreignId('company_profile_id')->after('marketer_profile_id')->nullable()->constrained();
        });

        Schema::table('marketer_profiles', function (Blueprint $table) {
            $table->foreignId('user_id')->after('advertisement_number')->nullable()->constrained();
        });

        Schema::table('company_profiles', function (Blueprint $table) {
            $table->foreignId('user_id')->after('commercial_register_number')->nullable()->constrained();
        });
    }

    public function down(){}
};
