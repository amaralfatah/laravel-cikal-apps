<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnStatusApproval extends Migration
{
    public function up(): void
    {
        Schema::table('budget_approval_statuses', function (Blueprint $table) {
            $table->integer('status_approval_id')->nullable()->after('status_id');
        });
    }
}
