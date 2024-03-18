<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCoaSubId extends Migration
{
    public function up(): void
    {
        Schema::table('budget_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('budget_requests', 'coa_sub_id')) {
                $table->uuid('coa_sub_id')->after('coa')->nullable();
            }
        });
    }
}
