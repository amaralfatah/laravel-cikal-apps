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
        Schema::table('coa_subs', function (Blueprint $table) {
            $table->string('gl_code')->nullable();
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
        Schema::table('coa_subs', function (Blueprint $table) {
            $table->dropColumn('gl_code');
            $table->dropColumn('accounting_code');
        });
    }
};
