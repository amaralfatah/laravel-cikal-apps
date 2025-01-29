<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVendorBankFieldsToTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('vendor_bank_type')->nullable()->after('payment_status')->comment('bank1 or bank2');
            $table->string('vendor_bank_account')->nullable()->after('vendor_bank_type');
            $table->string('vendor_bank_name')->nullable()->after('vendor_bank_account');
            $table->string('vendor_bank_holder')->nullable()->after('vendor_bank_name');
            $table->text('vendor_bank_address')->nullable()->after('vendor_bank_holder');
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'vendor_bank_type',
                'vendor_bank_account',
                'vendor_bank_name',
                'vendor_bank_holder',
                'vendor_bank_address'
            ]);
        });
    }
}