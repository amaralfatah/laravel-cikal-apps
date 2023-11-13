<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeBusinessSitesEntitiesUnitsColumnType extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('business_sites_id')->change();
            $table->string('business_entities_id')->change();
            $table->string('business_units_id')->change();
        });
    }
}
