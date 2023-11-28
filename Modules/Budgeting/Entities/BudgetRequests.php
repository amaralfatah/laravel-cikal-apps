<?php

namespace Modules\Budgeting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class BudgetRequests extends Model
{
    use Notifiable;
     /**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'budget_requests';

	/**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = [ 'id' ];

   // protected $fillable = ['*'];

    public function approval(): BelongsToMany
    {
       return $this->belongsToMany(BudgetRequests::class, 'budget_approvals', 'budget_id', 'id');
    }
}
