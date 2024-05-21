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
            $table->unsignedBigInteger('financial_year')->nullable()->after('coa_sub_id');
            $table->unsignedTinyInteger('financial_month')->nullable()->after('financial_year');
            $table->string('budget_detail_id')->nullable()->after('financial_month');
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
            $table->dropColumn('financial_year');
            $table->dropColumn('financial_month');
            $table->dropColumn('budget_detail_id');
        });
    }
};
