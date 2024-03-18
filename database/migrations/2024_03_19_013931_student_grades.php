<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StudentGrades extends Migration
{
    public function up(): void
    {
        Schema::create('enrollment_student_grades', function (Blueprint $table) {
            $table->id();
            $table->text('name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
