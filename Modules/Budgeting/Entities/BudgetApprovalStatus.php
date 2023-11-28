<?php

namespace Modules\Budgeting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class BudgetApprovalStatus extends Model
{
    use Notifiable;
    protected $table = 'budget_approval_statuses';

    protected $guarded = ['id'];

     public static function forDropdown($business_id, $include_attributes = false)
    {
        $query = BudgetApprovalStatus::orderBy('id', 'asc')
                    ->get();

        $statuses = $query->pluck('name', 'id');

        $output = ['statuses' => $statuses];

        return $output;
    }
}
