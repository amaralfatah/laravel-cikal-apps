<?php

namespace Modules\Budgeting\Entities;

use Illuminate\Database\Eloquent\Model;

class BudgetApprovalStatus extends Model
{
    protected $table = 'budget_approval_statuses';

    protected $guarded = ['id'];
}
