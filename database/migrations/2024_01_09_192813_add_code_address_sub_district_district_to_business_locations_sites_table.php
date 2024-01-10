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
        Schema::table('business_locations_sites', function (Blueprint $table) {
            $table->string('sub_district')->nullable()->after('country');
            $table->string('district')->nullable()->after('country');
            $table->string('code')->nullable()->after('alias');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('business_locations_sites', function (Blueprint $table) {
            Schema::dropColumns('business_locations_sites',['sub_district', 'district','code']);
        });
    }
};
