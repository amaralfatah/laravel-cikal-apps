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
    public function up(): void
    {
        Schema::table('transactions', static function (Blueprint $table) {
            $table->integer('is_coa_checked')->nullable()->after('journal_entry_id');
            $table->integer('coa_checked_by')->nullable()->after('is_coa_checked');
            $table->integer('is_coa_approved')->nullable()->after('coa_checked_by');
            $table->integer('coa_approved_by')->nullable()->after('is_coa_approved');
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
