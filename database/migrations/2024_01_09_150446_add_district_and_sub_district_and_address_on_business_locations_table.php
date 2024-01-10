<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table ( 'business_locations', function (Blueprint $table) {
            $table->string('sub_district')->nullable()->after('country');
            $table->string('district')->nullable()->after('country');
            $table->string('entity_type')->nullable()->after('country');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropColumns('business_locations',['sub_district', 'district','entity_type']);
    }
};
