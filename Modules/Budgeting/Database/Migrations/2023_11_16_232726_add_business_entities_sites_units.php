<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBusinessEntitiesSitesUnits extends Migration
{
    public function up(): void
    {
        Schema::table('budgets', function (Blueprint $table) {
            $table->integer('business_sites_id')->nullable()->after('chart_of_account_id');
            $table->integer('business_entities_id')->nullable()->after('business_sites_id');
            $table->integer('business_units_id')->nullable()->after('business_entities_id');
        });
    }
}
