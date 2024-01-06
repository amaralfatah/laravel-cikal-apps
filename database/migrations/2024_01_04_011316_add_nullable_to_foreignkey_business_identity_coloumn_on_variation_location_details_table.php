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
        if (Schema::hasColumn('variation_location_details', 'business_sites_id')) {
            Schema::table('variation_location_details', function (Blueprint $table) {
                $table->foreignId('business_sites_id')->nullable()->change();
            });
        }

        if (Schema::hasColumn('variation_location_details', 'business_units_id')) {
            Schema::table('variation_location_details', function (Blueprint $table) {
                $table->dropForeign('variation_location_details_business_units_id_foreign');
                $table->dropConstrainedForeignId('business_units_id');
                $table->foreign('business_units')->references('id')->references('business_units');
                $table->foreignId('business_units_id')->nullable()->change();
            });
        }

        DB::table('variation_location_details')->where('business_sites_id', 0)->update(['business_sites_id' => null]);
        DB::table('variation_location_details')->where('business_units_id', 0)->update(['business_units_id' => null]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
};
