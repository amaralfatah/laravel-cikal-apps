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
        Schema::table('contacts', function (Blueprint $table) {
            $table->foreignId('business_entities_id')->nullable()->after('business_id')->index();
            $table->foreignId('business_sites_id')->nullable()->after('business_entities_id')->index();
            $table->foreignId('business_units_id')->nullable()->after('business_sites_id')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['business_entities_id', 'business_sites_id', 'business_units_id']);
        });
    }
};