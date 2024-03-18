<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ContactEnrollment extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->text('parent_name')->after('name')->nullable();
            $table->text('parent_email')->after('parent_name')->nullable();
            $table->text('unit_id')->after('contact_id')->nullable();
        });
    }
}
