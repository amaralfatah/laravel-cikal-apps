<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTuitionsDetailColoumn extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->text('grade')->after('contact_id');
            $table->text('period')->after('grade');
            $table->float('discount_ctm', 22)->after('discount_amount');
            $table->float('discount_sibling', 22)->after('discount_ctm');
            $table->float('discount_annual', 22)->after('discount_sibling');
            $table->float('discount_other', 22)->after('discount_annual');
            $table->text('invoice_type')->after('type');
        });
    }
}
