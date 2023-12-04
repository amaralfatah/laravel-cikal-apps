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
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('business_sites_id')->after('id')->nullable();
            $table->unsignedBigInteger('business_entities_id')->after('id')->nullable();
            $table->unsignedBigInteger('business_units_id')->after('id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('business_sites_id');
            $table->dropColumn('business_entities_id');
            $table->dropColumn('business_units_id');
        });
    }
};