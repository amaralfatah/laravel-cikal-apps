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
        Schema::table('coa_mapping_tuitions', function (Blueprint $table) {
            // Drop existing columns
            $table->dropForeign(['coa_id']);
            $table->dropColumn(['billing_type', 'coa_id', 'category']);

            // Add new columns
            $table->foreignId('billing_debet_coa_id')->after('discount_type')->constrained('chart_of_accounts');
            $table->foreignId('billing_credit_coa_id')->after('billing_debet_coa_id')->constrained('chart_of_accounts');
            $table->foreignId('revenue_debet_coa_id')->after('billing_credit_coa_id')->constrained('chart_of_accounts');
            $table->foreignId('revenue_credit_coa_id')->after('revenue_debet_coa_id')->constrained('chart_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('coa_mapping_tuitions', function (Blueprint $table) {
            // Drop new foreign keys
            $table->dropForeign(['billing_debet_coa_id']);
            $table->dropForeign(['billing_credit_coa_id']);
            $table->dropForeign(['revenue_debet_coa_id']);
            $table->dropForeign(['revenue_credit_coa_id']);

            // Drop new columns
            $table->dropColumn([
                'billing_debet_coa_id',
                'billing_credit_coa_id',
                'revenue_debet_coa_id',
                'revenue_credit_coa_id'
            ]);

            // Restore old columns
            $table->string('category');
            $table->string('billing_type')->after('category');
            $table->foreignId('coa_id')->after('billing_type')->constrained('chart_of_accounts');
        });
    }
};