<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserBusinesSides extends Migration
{
	public function up(): void
	{
		Schema::create ( 'business_locations_sides', function (Blueprint $table) {
			$table->id ();


			$table->timestamps ();
		} );
	}
}
