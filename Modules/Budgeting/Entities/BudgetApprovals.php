<?php

namespace Modules\Budgeting\Entities;

use App\BudgetApprovalHistory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    public function budgetApprovalHistories(): HasMany
    {
        return $this->hasMany(BudgetApprovalHistory::class, 'budget_approval_id', 'id');
    }

    public function budgetApprovalHistory(): HasOne
    {
        return $this->hasOne(BudgetApprovalHistory::class, 'budget_approval_id', 'id');
    }
}
