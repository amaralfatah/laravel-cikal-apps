<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TransactionPaymentForEnrollments extends Migration
{
    public function up(): void
    {
        Schema::table('transaction_payments', function (Blueprint $table) {
            $table->text('note_by_amr')->after('note')->nullable();
            $table->text('note_by_fta')->after('note_by_amr')->nullable();
        });
    }
}
