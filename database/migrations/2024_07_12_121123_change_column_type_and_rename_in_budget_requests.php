<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('budget_requests', function (Blueprint $table) {
            // Rename the column
            // $table->renameColumn('vat_invoice_number', 'vat_invoice_no');
            // Change the column type from decimal to string
            // $table->string('vat_invoice_no')->nullable()->change();
            $table->string('vat_invoice_number')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('budget_requests', function (Blueprint $table) {
            // Change the column type back to decimal
            $table->decimal('vat_invoice_number', 22, 4)->nullable()->change();
            // Rename the column back to the original name
            // $table->renameColumn('vat_invoice_no', 'vat_invoice_number');
        });
    }
};
