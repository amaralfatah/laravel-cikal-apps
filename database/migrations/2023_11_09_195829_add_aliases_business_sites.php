<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAliasesBusinessSites extends Migration
{
    public function up(): void
    {
        Schema::table('business_locations_sites', function (Blueprint $table) {
            $table->string('alias')->after('name')->nullable();
        });
    }
}
