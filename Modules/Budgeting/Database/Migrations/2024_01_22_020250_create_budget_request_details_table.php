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
        Schema::dropIfExists('budget_request_details');
        Schema::create('budget_request_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('business_entities_id')->nullable();
            $table->string('business_units_id')->nullable();
            $table->string('business_sites_id')->nullable();
            $table->string('budget_request_id')->nullable();
            $table->string('coa_id')->nullable();
            $table->string('coa_sub_id')->nullable();
            $table->string('parent_id')->nullable();
            $table->string('expense_id')->nullable();
            $table->string('category_id')->nullable();
            $table->string('invoice_type')->nullable();
            $table->tinyInteger('status_credit')->default(-1);
            $table->unsignedBigInteger('amount')->default(0);
            $table->unsignedBigInteger('quantity')->default(1);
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
        Schema::dropIfExists('budget_request_details');
    }
};
