<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasColumn('budget_approval_histories', 'data'))
        Schema::table('budget_approval_histories', function (Blueprint $table) {
            $table->json('data')->after('note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if(Schema::hasColumn('budget_approval_histories', 'data'))
        Schema::table('budget_approval_histories', function (Blueprint $table) {
            $table->dropColumn('data');
        });
    }
};
