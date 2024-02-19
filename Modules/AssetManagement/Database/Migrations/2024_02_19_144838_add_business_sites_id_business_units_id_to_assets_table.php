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
        Schema::table('assets', function (Blueprint $table) {
            $table->integer ( 'business_sites_id' )->nullable ()->unsigned ()->after('location_id');
            $table->integer ( 'business_units_id' )->nullable ()->unsigned ()->after('business_sites_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['business_sites_id']);
            $table->dropColumn(['business_units_id']);
        });
    }
};
