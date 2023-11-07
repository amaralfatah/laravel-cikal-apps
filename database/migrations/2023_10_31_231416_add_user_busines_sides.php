<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserBusinesSides extends Migration
{
	public function up(): void
	{
		Schema::create ( 'business_locations_sites', function (Blueprint $table) {
			$table->increments ( 'id' );
			$table->integer ( 'business_sites_id' )->unsigned ();
			$table->foreign ( 'business_sites_id' )->references ( 'id' )->on ( 'business_locations' )->onDelete ( 'cascade' );
			$table->string ( 'name', 256 );
			$table->text ( 'landmark' )->nullable ();
			$table->string ( 'country', 100 )->nullable();
			$table->string ( 'state', 100 )->nullable();
			$table->string ( 'city', 100 )->nullable();
			$table->char ( 'zip_code', 7 )->nullable();
			$table->string ( 'mobile' )->nullable ();
			$table->string ( 'alternate_number' )->nullable ();
			$table->string ( 'email' )->nullable ();
			$table->softDeletes ();
			$table->timestamps ();

			//Indexing
			$table->index ( 'business_sites_id' );
		} );
	}
}
