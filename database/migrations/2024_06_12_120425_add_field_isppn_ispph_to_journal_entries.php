<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->boolean('is_to_be_paid')->nullable()->after('active');
            $table->boolean('is_ppn')->nullable()->after('is_to_be_paid');
            $table->boolean('is_pph')->nullable()->after('is_ppn');
            $table->boolean('is_pph21')->nullable()->after('is_pph');
            $table->boolean('is_pph23')->nullable()->after('is_pph21');
            $table->boolean('is_pph26')->nullable()->after('is_pph23');
            $table->boolean('is_pph42')->nullable()->after('is_pph26');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropColumn('is_to_be_paid');
            $table->dropColumn('is_ppn');
            $table->dropColumn('is_pph');
            $table->dropColumn('is_pph21');
            $table->dropColumn('is_pph23');
            $table->dropColumn('is_pph26');
            $table->dropColumn('is_pph42');
        });
    }
};
