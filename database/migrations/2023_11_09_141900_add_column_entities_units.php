<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnEntitiesUnits extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('business_sites_id')->after('business_id')->nullable();
            $table->integer('business_units_id')->after('business_sites_id')->nullable();
            $table->integer('business_entities_id')->after('business_units_id')->nullable();
        });
    }
}
