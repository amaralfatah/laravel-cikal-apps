<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run()
	{
		$this->call ( [
			BusinessSitesSeeder::class,
			BusinessEntitiesSeeder::class,
			DepartementSeeder::class,
			ContactSeeder::class,
			BarcodesTableSeeder::class,
			PermissionsTableSeeder::class,
			CurrenciesTableSeeder::class,
			TaxRateSeeder::class,
            ShareBillRateSeeder::class,
            BudgetApprovalStatusSeeder::class,
            PermissionsSeeder::class
		] );
	}
}
