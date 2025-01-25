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
        Schema::create('enrollments_coa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_student_grade_id')->constrained();
            $table->foreignId('debet_chart_id')->constrained('chart_of_accounts');
            $table->foreignId('credit_chart_id')->constrained('chart_of_accounts');
            $table->foreignId('revenue_debet_chart_id')->constrained('chart_of_accounts'); 
            $table->foreignId('revenue_credit_chart_id')->constrained('chart_of_accounts');
            $table->text('revenue_recognition');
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
        Schema::dropIfExists('enrollments_coa');
    }
};
