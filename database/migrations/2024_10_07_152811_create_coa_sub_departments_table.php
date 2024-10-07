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
        Schema::create('coa_sub_departments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('coa_id')->index();
            $table->bigInteger('coa_sub_id')->nullable()->index();
            $table->bigInteger('category_id')->nullable()->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coa_sub_departments');
    }
};
