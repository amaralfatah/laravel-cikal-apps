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
        Schema::table('budget_approval_histories', function (Blueprint $table) {
            $table->boolean('is_re_submit')->default(0)->after('approval_by_budget_controller');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('budget_approval_histories', function (Blueprint $table) {
            $table->dropColumn('is_re_submit');
        });
    }
};
