<?php

namespace Modules\Accounting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseCategory extends Model
{
    use SoftDeletes;

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */


    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    public static function forDropDown($business_id)
    {
        return \App\ExpenseCategory::where('business_id', $business_id)
            ->whereNull('parent_id')
            ->pluck('name', 'id');

    }

    public static function forDropDownBudget($business_id, $append_code = true): \Illuminate\Support\Collection
    {
        $query = ExpenseCategory::where('business_id', $business_id)
        ->whereNull('parent_id')
        ->select('id', 'name');

    if ($append_code) {
        $query->selectRaw(
            "IF(id IS NULL OR id='', name, CONCAT(code, ' - ', name, '')) AS name"
        );
    }

    return $query->pluck('name', 'id');
    }
}
