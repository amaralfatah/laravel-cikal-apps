<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSettlementDateForFTA extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', static function (Blueprint $table) {
            $table->date('settlement_date')->after('processing_date')->nullable();
        });
    }
}
