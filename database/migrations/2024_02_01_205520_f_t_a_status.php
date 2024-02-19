<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FTAStatus extends Migration
{
    public function up(): void
    {
        Schema::create('fta_status', function (Blueprint $table) {
            $table->uuid('status_id')->primary();
            $table->text('name');
            $table->text('color');
            $table->timestamps();
        });
    }
}
