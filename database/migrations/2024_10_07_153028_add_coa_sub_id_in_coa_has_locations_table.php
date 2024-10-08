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
        Schema::table('coa_has_locations', function (Blueprint $table) {
            $table->uuid('coa_sub_id')->nullable()->after('coa_id')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('coa_has_locations', function (Blueprint $table) {
            $table->dropColumn('coa_sub_id');
        });
    }
};
