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
        Schema::create('coa_has_locations', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->bigInteger('coa_id')->unsigned()->nullable();
            $table->foreign('coa_id')->references('id')->on('chart_of_accounts');

            $table->integer('business_entities_id')->unsigned()->nullable();
            $table->foreign('business_entities_id')->references('id')->on('business_locations');
            $table->string('entity_alias')->nullable();

            $table->integer('business_sites_id')->unsigned()->nullable();
            $table->foreign('business_sites_id')->references('id')->on('business_locations_sites');
            $table->string('site_alias')->nullable();

            $table->integer('business_units_id')->unsigned()->nullable();
            $table->foreign('business_units_id')->references('id')->on('business_units');
            $table->string('unit_alias')->nullable();

            $table->softDeletes();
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
        Schema::dropIfExists('coa_has_locations');
    }
};
