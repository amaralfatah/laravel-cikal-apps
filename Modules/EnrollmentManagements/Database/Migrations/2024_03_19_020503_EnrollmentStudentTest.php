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
        Schema::create('enrollment_student_tests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('registration_student_id')->nullable();
            $table->text('type')->nullable();
            $table->text('admission_test_name')->nullable();
            $table->dateTime('start_at')->nullable();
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
