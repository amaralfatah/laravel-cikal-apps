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
    Schema::table('chart_of_accounts', function (Blueprint $table) {
      $table->dropColumn('business_entities_id');
      $table->dropColumn('business_sites_id');
      $table->dropColumn('business_units_id');
      $table->dropColumn('payment_type_id');
      $table->dropColumn('account_subtype_id');
      $table->dropColumn('detail_type_id');
      $table->dropColumn('entity_type');
      $table->dropColumn('account_type');
      $table->dropColumn('opening_balance');
      $table->dropColumn('reconcile_opening_balance');

      $table->integer('sub_parent_id')->nullable()->after('parent_id');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('chart_of_accounts', function (Blueprint $table) {
      $table->integer('business_entities_id')->nullable();
      $table->integer('business_sites_id')->nullable();
      $table->integer('business_units_id')->nullable();
      $table->integer('payment_type_id')->nullable();
      $table->integer('account_subtype_id')->nullable();
      $table->integer('detail_type_id')->nullable();
      $table->string('entity_type')->nullable();
      $table->string('account_type')->nullable();
      $table->decimal('opening_balance', 11, 2)->nullable();
      $table->integer('reconcile_opening_balance')->nullable();

      $table->dropColumn('sub_parent_id');
    });
  }
};
