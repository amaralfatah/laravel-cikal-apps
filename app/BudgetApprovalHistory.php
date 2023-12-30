<?php

namespace App;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetApprovalHistory extends Model
{

    use HasFactory, HasUuids, SoftDeletes;
    protected $guarded = [];

    protected $casts = [
        "data" => "object"
    ];

}
