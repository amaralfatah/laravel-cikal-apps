<?php

namespace Modules\Budgeting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetStatus extends Model
{
     /**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'budget_statuses';

	/**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = [ 'id' ];

    public static function forDropdown($business_id, $include_attributes = false)
    {
        $query = BudgetStatus::orderBy('id', 'asc')
                    ->get();

        $statuses = $query->pluck('name', 'id');

        $output = ['statuses' => $statuses];

        return $output;
    }
}
