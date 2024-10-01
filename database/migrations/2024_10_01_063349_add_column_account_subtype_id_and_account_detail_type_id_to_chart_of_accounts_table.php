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
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->foreignId('account_subtype_id')->nullable()->index('coa_asi')->after('account_type');
            $table->foreignId('account_detail_type_id')->nullable()->index('coa_adti')->after('account_subtype_id');
            $table->dropColumn('parent_id');
            $table->dropColumn('sub_parent_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->dropColumn('account_subtype_id');
            $table->dropColumn('account_detail_type_id');
            $table->foreignId('parent_id')->nullable()->index('coa_pi')->after('account_type');
            $table->foreignId('sub_parent_id')->nullable()->index('coa_sp')->after('parent_id');
        });
    }
};
