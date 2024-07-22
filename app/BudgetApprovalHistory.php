<?php

namespace App;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Budgeting\Entities\BudgetApprovalStatus;

class BudgetApprovalHistory extends Model
{

    use HasFactory, HasUuids, SoftDeletes;
    protected $guarded = [];

    protected $casts = [
        "data" => "object"
    ];

    public function status(): BelongsTo
    {
        return $this->belongsTo(BudgetApprovalStatus::class, 'approval_by_budget_controller', 'id');
    }

    public function userApproval(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
