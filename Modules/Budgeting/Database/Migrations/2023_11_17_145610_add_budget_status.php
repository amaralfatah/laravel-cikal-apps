<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBudgetStatus extends Migration
{
    public function up(): void
    {
        Schema::create('budget_statuses', function (Blueprint $table) {
            $table->id();
            $table->integer('status_id')->nullable();
            $table->string('name')->nullable();
            $table->string('color')->nullable();
        });
    }
}
