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
            $table->string('business_entities_id')->nullable()->after('budget_approval_id');
            $table->string('business_units_id')->nullable()->after('business_entities_id');
            $table->string('business_sites_id')->nullable()->after('business_units_id');
            $table->string('coa_id')->nullable()->after('business_sites_id');
            $table->string('coa_sub_id')->nullable()->after('coa_id');
            $table->unsignedTinyInteger('month')->nullable()->after('coa_sub_id');
            $table->unsignedBigInteger('year')->nullable()->after('month');
            $table->unsignedBigInteger('qty')->nullable(1)->after('year');
            $table->unsignedBigInteger('amount')->nullable(0)->after('qty');
            $table->string('note_history')->nullable()->after('note');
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
            $table->dropColumn('business_entities_id');
            $table->dropColumn('business_units_id');
            $table->dropColumn('business_sites_id');
            $table->dropColumn('coa_id');
            $table->dropColumn('coa_sub_id');
            $table->dropColumn('month');
            $table->dropColumn('year');
            $table->dropColumn('qty');
            $table->dropColumn('amount');
            $table->dropColumn('note_history');
        });
    }
};
