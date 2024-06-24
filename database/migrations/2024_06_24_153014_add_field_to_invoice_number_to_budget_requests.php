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
            $table->string('employee_name')->nullable()->after('category_id');
            $table->string('invoice_number')->nullable()->after('invoice_type');
            $table->date('invoice_date')->nullable()->after('invoice_number');
            $table->decimal('vat_invoice_number', 22, 4)->nullable()->after('invoice_date');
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
            $table->dropColumn('employee_name');
            $table->dropColumn('invoice_number');
            $table->dropColumn('invoice_date');
            $table->dropColumn('vat_invoice_number');
        });
    }
};
