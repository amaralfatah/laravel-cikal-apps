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
        try {
            \Illuminate\Support\Facades\DB::beginTransaction();
            Schema::create('coa_subs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->bigInteger('coa_id')->unsigned()->nullable();
                $table->foreign('coa_id')->references('id')->on('chart_of_accounts');
                $table->string('name');
                $table->string('description')->nullable();
                $table->boolean('is_master')->default(1);
                $table->boolean('is_active')->default(1);
                $table->string('business_id')->nullable();
                $table->string('business_entities_id')->nullable();
                $table->string('business_units_id')->nullable();
                $table->string('business_sites_id')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
            \Illuminate\Support\Facades\DB::rollBack();
        }catch (Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            dd($e->getMessage());
        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coa_subs');
    }
};
