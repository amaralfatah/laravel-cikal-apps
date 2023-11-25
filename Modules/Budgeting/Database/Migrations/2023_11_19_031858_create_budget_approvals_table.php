<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBudgetApprovalsTable extends Migration
{
    public function up(): void
    {
        Schema::create('budget_approvals', function (Blueprint $table) {
            $table->id();
            $table->integer('budget_id');
            $table->string('approval_type')->nullable();
            $table->integer('approval_by_budget_creator')->nullable();
            $table->integer('approval_by_budget_owner')->nullable();
            $table->integer('approval_by_budget_controller')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }
}
