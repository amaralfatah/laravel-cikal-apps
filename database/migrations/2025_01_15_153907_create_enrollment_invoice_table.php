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
        Schema::create('enrollment_invoice', function (Blueprint $table) {
            $table->id();
            $table->string('registration_id')->nullable();
            $table->string('academic_year')->nullable();
            $table->string('school_location')->nullable();
            $table->string('alias_school')->nullable();
            $table->string('bu')->nullable();
            $table->string('student_name')->nullable();
            $table->string('student_status')->nullable();
            $table->string('pic_membership')->nullable();
            $table->string('apply_for_grade')->nullable();
            $table->string('package')->nullable();
            $table->decimal('total_enrollment', 15, 2)->nullable();
            $table->string('mkt_discount_1')->nullable();
            $table->decimal('mkt_discount_1_amount', 15, 2)->nullable();
            $table->string('mkt_discount_2')->nullable();
            $table->decimal('mkt_discount_2_amount', 15, 2)->nullable();
            $table->string('ctm_discount')->nullable();
            $table->decimal('ctm_discount_amount', 15, 2)->nullable();
            $table->string('other_discount')->nullable();
            $table->decimal('other_discount_amount', 15, 2)->nullable();
            $table->decimal('total_to_be_paid', 15, 2)->nullable();
            $table->integer('half_enrollment')->nullable();
            $table->date('invoice_date')->nullable();
            $table->string('invoice_no')->nullable();
            $table->date('due_date')->nullable();
            $table->decimal('invoice_amount', 15, 2)->nullable();
            $table->string('installment')->nullable();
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
        Schema::dropIfExists('enrollment_invoice');
    }
};
