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
        Schema::create('enrolment_managements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enrolment_detail_id')->nullable();
            $table->unsignedBigInteger('registration_no')->nullable();
            $table->unsignedBigInteger('grade_id')->nullable();
            $table->text('progress')->nullable();
            $table->unsignedBigInteger('is_accept')->nullable();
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
        //
    }
};
