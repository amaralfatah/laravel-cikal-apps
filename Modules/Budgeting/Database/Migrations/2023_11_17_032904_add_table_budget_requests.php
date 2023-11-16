<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTableBudgetRequests extends Migration
{
    public function up(): void
    {
         Schema::create('budget_requests', function (Blueprint $table) {
            $table->id();
            $table->integer('business_entities_id')->nullable()->index();
            $table->integer('business_sites_id')->nullable()->index();
            $table->integer('business_units_id')->nullable()->index();
            $table->longText('desc')->nullable();
            $table->string('status')->nullable();
            $table->text('budget_type')->nullable();
            $table->text('invoice_type')->nullable();
            $table->text('amount')->nullable();
            $table->integer('created_by')->nullable()->index();
            $table->integer('coa')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }
}
