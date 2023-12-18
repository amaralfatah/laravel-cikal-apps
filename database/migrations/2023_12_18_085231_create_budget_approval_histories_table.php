<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('budget_rejects')) {
            Schema::dropIfExists('budget_rejects');
        }
        Schema::create('budget_approval_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedBigInteger('budget_id');
            $table->unsignedBigInteger('budget_approval_id');
            $table->string('change_by')->nullable();
            $table->string('approval_type');
            $table->string('approval_by_budget_creator');
            $table->string('approval_by_budget_owner');
            $table->string('approval_by_budget_controller');
            $table->text('note')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('budget_approval_histories');
    }
};
