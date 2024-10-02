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
        Schema::table('account_subtypes', function (Blueprint $table) {
            $table->string('accounting_code')->nullable()->after('name');
        });

        Schema::table('account_detail_types', function (Blueprint $table) {
            $table->string('accounting_code')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('account_subtypes', function (Blueprint $table) {
            $table->dropColumn('accounting_code');
        });

        Schema::table('account_detail_types', function (Blueprint $table) {
            $table->dropColumn('accounting_code');
        });
    }
};
