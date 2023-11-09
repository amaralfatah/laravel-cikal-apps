<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMoreColumnBusinessUnits extends Migration
{
    public function up(): void
    {
        Schema::table('business_units', function (Blueprint $table) {
            $table->integer('invoice_scheme_id')->nullable();
            $table->integer('business_id')->nullable();
            $table->integer('business_units_id')->nullable();
            $table->integer('sale_invoice_scheme_id')->nullable();
            $table->integer('invoice_layout_id')->nullable();
            $table->integer('sale_invoice_layout_id')->nullable();
            $table->integer('selling_price_group_id')->nullable();
            $table->integer('print_receipt_on_invoice')->nullable();
            $table->integer('receipt_printer_type')->nullable();
            $table->integer('printer_id')->nullable();
            $table->integer('featured_products')->nullable();
            $table->integer('is_active')->nullable();
            $table->integer('default_payment_accounts')->nullable();
            $table->string('custom_field1')->nullable();
            $table->string('custom_field2')->nullable();
            $table->string('custom_field3')->nullable();
            $table->string('custom_field4')->nullable();
        });
    }
}
