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
        Schema::create('coa_mapping_tuitions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_type');
            $table->string('grade');
            $table->string('payment_term');
            $table->string('discount_type');
            $table->string('category');
            $table->string('billing_type');
            $table->foreignId('coa_id')->constrained('chart_of_accounts');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coa_mapping_tuitions');
    }
};
