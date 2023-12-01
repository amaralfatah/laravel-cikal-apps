<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnSplitBudgetNo extends Migration
{
    public function up(): void
    {
        Schema::table('budget_requests', function (Blueprint $table) {
            $table->string('budget_no')->after('id');
            $table->string('expense_id')->after('budget_no')->nullable();
            $table->integer('is_split')->after('budget_type')->index()->nullable();
            $table->integer('split_business_entities_id')->after('business_units_id')->nullable();
            $table->integer('split_business_sites_id')->after('split_business_entities_id')->nullable();
            $table->integer('split_business_units_id')->after('split_business_sites_id')->nullable();
        });
    }
}
