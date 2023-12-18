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
        if (!Schema::hasColumn('transactions', 'business_sites_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->integer('business_sites_id')->unsigned()->after('location_id');
                $table->foreign('business_sites_id')->references('id')->on('business_locations_sites');
                $table->index('business_sites_id');
            });
        }

        if (!Schema::hasColumn('transactions', 'business_units_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->integer('business_units_id')->unsigned()->after('business_sites_id');
                $table->foreign('business_units_id')->references('id')->on('business_units');
                $table->index('business_units_id');
            });
        }

        DB::table('transactions')->whereNull('business_sites_id')->update(['business_sites_id' => null]);
        DB::table('transactions')->whereNull('business_units_id')->update(['business_units_id' => null]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Rollback - hapus kolom jika diperlukan
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['business_sites_id', 'business_units_id']);
        });
    }
};
