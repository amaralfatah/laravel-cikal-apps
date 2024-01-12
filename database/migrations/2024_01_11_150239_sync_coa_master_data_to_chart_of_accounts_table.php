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
            $table->string('account_type')->nullable()->change();
            $table->string('depreciation_period')->nullable();
            $table->string('group')->nullable();
            $table->string('accounting_code')->nullable();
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
            $table->string('account_type')->nullable(false)->change();
            $table->dropColumn(['depreciation_period', 'group', 'accounting_code']);
        });
    }
};
