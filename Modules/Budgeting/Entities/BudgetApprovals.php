<?php

namespace Modules\Budgeting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;


class BudgetApprovals extends Model
{
    use SoftDeletes;
    use Notifiable;

    /**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = [ 'id' ];

    public function budgetRequests(): hasOne
    {
        return $this->hasOne(BudgetRequests::class, 'budget_id', 'id');
    }
}
