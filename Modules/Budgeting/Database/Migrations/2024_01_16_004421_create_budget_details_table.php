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
        Schema::create('budget_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('business_entities_id')->nullable();
            $table->string('business_units_id')->nullable();
            $table->string('business_sites_id')->nullable();
            $table->string('budget_id')->nullable();
            $table->string('coa_id')->nullable();
            $table->string('sub_coa_id')->nullable();
            $table->unsignedTinyInteger('month')->nullable();
            $table->unsignedTinyInteger('year')->nullable();
            $table->unsignedBigInteger('quantity')->default(1);
            $table->text('note')->nullable();
            $table->date('budget_date')->nullable();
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
