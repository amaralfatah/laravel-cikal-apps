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
        Schema::table('tuitions', function (Blueprint $table) {
            // Ubah kolom invoice_type dari enum menjadi string
            $table->string('invoice_type')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tuitions', function (Blueprint $table) {
            // Kembalikan kolom invoice_type ke enum
            $table->enum('invoice_type', [
                'Tuition Fee',
                'Annual Fee',
                'Fieldtrips',
                'Late Charges',
                'Sales of Merchandise & Uniform',
                'Others',
                'Psikotes',
                'Events',
                'Student Development',
                'Daycare & Pop Up'
            ])->change();
        });
    }
};