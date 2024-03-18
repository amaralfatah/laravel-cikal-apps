<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enrollment_student_registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->dateTime('req_date')->nullable();
            $table->dateTime('validation_date')->nullable();
            $table->dateTime('first_start_year')->nullable();
            $table->dateTime('first_end_year')->nullable();
            $table->integer('term')->nullable();
            $table->text('student_status')->nullable();
            $table->text('pic_membership')->nullable();
            $table->integer('is_billed')->nullable();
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

    }
};
