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
        Schema::table('budget_request_details', function (Blueprint $table) {
            $table->foreignUuid('request_coa_sub_id')->nullable()->after('coa_sub_id');
            $table->integer('request_coa_id')->nullable()->after('coa_sub_id');
            $table->unsignedBigInteger('final_amount')->default(0)->after('quantity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('budget_request_details', function (Blueprint $table) {
            $table->dropColumn('request_coa_id');
            $table->dropColumn('request_coa_sub_id');
            $table->dropColumn('final_amount');
        });
    }
};
