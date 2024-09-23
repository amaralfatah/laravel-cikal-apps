<?php

namespace Modules\Accounting\Entities;

use Illuminate\Database\Eloquent\Model;

class AccountType extends Model
{
	protected $fillable = [];

	/**
	 * Get old account types (for documentation only).
	 * 
	 * @deprecated use getTypes() instead
	 * @return \Illuminate\Support\Collection
	 */
	public static function getOldTypes()
	{
		return collect([
			(object)['id' => 'asset', 'name' => trans_choice('accounting::lang.asset', 1), 'plural_name' => trans_choice('accounting::lang.asset', 2)],
			(object)['id' => 'expense', 'name' => trans_choice('accounting::lang.expense', 1), 'plural_name' => trans_choice('accounting::lang.expense', 2)],
			(object)['id' => 'income', 'name' => trans_choice('accounting::lang.income', 1), 'plural_name' => trans_choice('accounting::lang.income', 2)],
			(object)['id' => 'equity', 'name' => trans_choice('accounting::lang.equity', 1), 'plural_name' => trans_choice('accounting::lang.equity', 2)],
			(object)['id' => 'liability', 'name' => trans_choice('accounting::lang.liability', 1), 'plural_name' => trans_choice('accounting::lang.liability', 2)],
			(object)['id' => 'revenue', 'name' => trans_choice('Revenue', 1), 'plural_name' => trans_choice('Revenue', 2)],
			(object)['id' => 'cost_of_revenue', 'name' => trans_choice('Cost of Revenue', 1), 'plural_name' => trans_choice('Cost of Revenue', 2)],
			(object)['id' => 'other_incomes', 'name' => trans_choice('Other Income', 1), 'plural_name' => trans_choice('Other Income', 2)],
			(object)['id' => 'other_expense', 'name' => trans_choice('Other Expenses', 1), 'plural_name' => trans_choice('Other Expenses', 2)],
		]);
	}

	/**
	 * Get the account types.
	 * 
	 * @return \Illuminate\Support\Collection
	 */
	public static function getTypes()
	{
		return collect([
			(object)['id' => 'asset', 'name' => trans_choice('accounting::lang.asset', 2), 'plural_name' => trans_choice('accounting::lang.asset', 2)],
			(object)['id' => 'liability', 'name' => trans_choice('accounting::lang.liability', 1), 'plural_name' => trans_choice('accounting::lang.liability', 2)],
			(object)['id' => 'equity', 'name' => trans_choice('accounting::lang.equity', 1), 'plural_name' => trans_choice('accounting::lang.equity', 2)],
			(object)['id' => 'retained_earning', 'name' => trans_choice('accounting::lang.retained_earning', 2), 'plural_name' => trans_choice('accounting::lang.retained_earning', 2)],
			(object)['id' => 'revenue', 'name' => trans_choice('accounting::lang.revenue', 1), 'plural_name' => trans_choice('accounting::lang.revenue', 2)],
			(object)['id' => 'cost_of_revenue', 'name' => trans_choice('accounting::lang.cost_of_revenue', 1), 'plural_name' => trans_choice('accounting::lang.cost_of_revenue', 2)],
			(object)['id' => 'operating_expense', 'name' => trans_choice('accounting::lang.operating_expense', 2), 'plural_name' => trans_choice('accounting::lang.operating_expense', 2)],
			(object)['id' => 'non_operating_expense', 'name' => trans_choice('accounting::lang.non_operating_expense', 2), 'plural_name' => trans_choice('accounting::lang.non_operating_expense', 2)],
			(object)['id' => 'non_operating_income', 'name' => trans_choice('accounting::lang.non_operating_income', 1), 'plural_name' => trans_choice('accounting::lang.non_operating_income', 2)],
		]);
	}
}
