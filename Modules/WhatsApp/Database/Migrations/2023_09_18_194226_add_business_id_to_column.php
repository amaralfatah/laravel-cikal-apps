<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBusinessIdToColumn extends Migration
{
	public function up(): void
	{
		Schema::table( 'whatsapp_gateway', function (Blueprint $table) {
			$table->integer( 'business_id')->after( 'sources')->nullable()->comment( 'Add Business ID for SaaS');
		} );
	}
}
