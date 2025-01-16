<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tuitions', function (Blueprint $table) {
            $table->id();

            $table->integer('business_location_id')->unsigned()->references('id')->on('business_locations');
            $table->integer('business_locations_sites_id')->unsigned()->references('id')->on('business_locations_sites');
            $table->integer('business_units_id')->unsigned()->references('id')->on('business_units');
            $table->integer('business_id')->unsigned()->references('id')->on('business');

            $table->string('student_id');
            $table->string('student_name');
            $table->string('academic_year');
            $table->string('school_location');
            $table->string('alias_school');
            $table->string('bu');
            $table->string('grade');
            $table->string('payment_term');
            $table->decimal('discounts_ctm', 10, 2)->nullable();
            $table->decimal('discounts_siblings', 10, 2)->nullable();
            $table->decimal('discounts_marketing', 10, 2)->nullable();
            $table->decimal('discounts_annual', 10, 2)->nullable();
            $table->decimal('discounts_others', 10, 2)->nullable();
            $table->date('invoice_date');
            $table->string('invoice_number');
            $table->date('due_date');
            $table->decimal('invoice_amount', 15, 2);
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
            ]);
            $table->string('period');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tuitions');
    }
};
