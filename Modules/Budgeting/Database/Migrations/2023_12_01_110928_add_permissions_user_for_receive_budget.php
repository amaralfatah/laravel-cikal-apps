<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPermissionsUserForReceiveBudget extends Migration
{
    public function up(): void
    {
        Schema::create('budget_user_permissions', function (Blueprint $table) {
            $table->id();
            $table->integer('business_entities_id')->nullable()->index();
            $table->integer('business_sites_id')->nullable()->index();
            $table->integer('business_units_id')->nullable()->index();
            $table->string('owner')->nullable()->index();
            $table->string('creator')->nullable()->index();
            $table->string('requester')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
