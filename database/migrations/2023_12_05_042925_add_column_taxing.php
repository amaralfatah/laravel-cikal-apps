<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnTaxing extends Migration
{
    public function up(): void
    {
        Schema::table('tax_rates', function (Blueprint $table) {
            $table->string('tax_object_desc')->after('name')->index();
            $table->string('tax_object_code')->after('amount')->index();
            $table->double('amount_non_npwp')->after('tax_object_code');
        });
    }
}
