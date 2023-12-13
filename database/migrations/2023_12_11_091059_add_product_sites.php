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
        // Check if the table exists
        if (Schema::hasTable('product_sites')) {
            // Check if the column exists
            Schema::table('product_sites', function (Blueprint $table) {
                if (!Schema::hasColumn('product_sites', 'product_id')) {
                    $table->integer('product_id')->index();
                }

                if (!Schema::hasColumn('product_sites', 'business_sites_id')) {
                    $table->integer('business_sites_id')->index();
                }
            });
        } else {
            // If the table does not exist, create it with the new column
            Schema::create('product_sites', function (Blueprint $table) {
                $table->integer('product_id')->index();
                $table->integer('business_sites_id')->index();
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
        Schema::dropIfExists('product_sites');
    }
};
