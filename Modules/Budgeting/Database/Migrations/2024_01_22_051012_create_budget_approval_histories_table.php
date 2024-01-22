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
            Schema::dropIfExists('budget_rejects');
            Schema::dropIfExists('budget_approval_histories');

            Schema::create('budget_approval_histories', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->unsignedBigInteger('budget_id');
                $table->foreignUuid('budget_detail_id')->nullable();
                $table->unsignedBigInteger('budget_approval_id');
                $table->string('change_by')->nullable();
                $table->string('approval_type');
                $table->string('approval_by_budget_creator');
                $table->string('approval_by_budget_owner');
                $table->string('approval_by_budget_controller');
                $table->text('note')->nullable();
                $table->json('data')->nullable();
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
