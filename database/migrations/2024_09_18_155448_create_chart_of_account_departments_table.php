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
    Schema::create('chart_of_account_departments', function (Blueprint $table) {
      $table->id();
      $table->bigInteger('chart_of_account_id')->index();
      $table->bigInteger('category_id')->index();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('chart_of_account_departments');
  }
};
