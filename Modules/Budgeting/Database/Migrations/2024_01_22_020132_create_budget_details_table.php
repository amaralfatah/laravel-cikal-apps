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
        Schema::dropIfExists('budget_details');

        Schema::create('budget_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('business_id')->nullable();
            $table->string('business_entities_id')->nullable();
            $table->string('business_units_id')->nullable();
            $table->string('business_sites_id')->nullable();
            $table->string('budget_id')->nullable();
            $table->string('chart_of_account_id')->nullable();
            $table->string('coa_sub_id')->nullable();
            $table->unsignedTinyInteger('financial_month')->nullable();
            $table->unsignedBigInteger('financial_year')->nullable();
            $table->unsignedBigInteger('quantity')->default(1);
            $table->unsignedBigInteger('amount')->default(0);
            $table->boolean('is_approve')->default(0);
            $table->boolean('status_id')->nullable();
            $table->date('budget_date')->nullable();
            $table->text('note')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('budget_details');
    }
};
