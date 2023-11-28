<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddControllerOwnerColumn extends Migration
{
    public function up(): void
    {
        Schema::table('budget_requests', function (Blueprint $table) {
            $table->string('recipient_owner')->after('recipient')->nullable();
            $table->string('recipient_controller')->after('recipient_owner')->nullable();
        });
    }
}
