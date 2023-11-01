<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBusinessSchoolTypes extends Migration
{
	public function up(): void
	{
		Schema::create ( 'business_school_types', function (Blueprint $table) {
			$table->id ();
			$table->string ('name');
			$table->softDeletes ();
			$table->timestamps ();
		} );
	}
}
