<?php

namespace Modules\Budgeting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BudgetSettings extends Model
{
     /**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'budget_settings';

	/**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = [ 'id' ];
}
