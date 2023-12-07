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
        Schema::table('budget_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('tax_rate_id')->after('budget_type')->nullable();
            $table->unsignedBigInteger('category_id')->after('budget_type')->nullable();
            $table->string('payment_type')->after('budget_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('', function (Blueprint $table) {

        });
    }
};
