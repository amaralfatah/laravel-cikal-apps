<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('share_bill_rates')) {
            Schema::create('share_bill_rates', function (Blueprint $table) {
                $table->id();
                $table->decimal('share_rate',6,5);
                $table->unsignedBigInteger('business_unit_id');
                $table->unsignedBigInteger('category_id');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('share_bill_rates');
    }
};
