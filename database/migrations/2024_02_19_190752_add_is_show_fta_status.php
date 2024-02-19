<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsShowFtaStatus extends Migration
{
    public function up(): void
    {
        Schema::table('fta_status', function (Blueprint $table) {
            $table->integer('is_show')->after('color')->nullable();
        });
    }
}
