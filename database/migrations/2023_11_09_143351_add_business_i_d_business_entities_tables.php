<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBusinessIDBusinessEntitiesTables extends Migration
{
    public function up(): void
    {
        Schema::table('business_locations_sites', function (Blueprint $table) {
            $table->integer('business_id')->after('business_sites_id')->nullable();
        });
    }
}
