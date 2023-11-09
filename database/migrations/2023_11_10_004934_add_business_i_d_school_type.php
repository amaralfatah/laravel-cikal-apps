<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBusinessIDSchoolType extends Migration
{
    public function up(): void
    {
        Schema::table('business_school_types', function (Blueprint $table) {
            $table->integer('business_id')->after('name')->nullable();
        });
    }
}
