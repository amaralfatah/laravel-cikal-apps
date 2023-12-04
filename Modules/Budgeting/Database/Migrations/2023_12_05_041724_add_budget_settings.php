<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBudgetSettings extends Migration
{
    public function up(): void
    {
        Schema::create('budget_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('business_entities_id')->index();
            $table->integer('business_sites_id')->index();
            $table->integer('business_units_id')->index();
            $table->float('allocation_percentage');
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
