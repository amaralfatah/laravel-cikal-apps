<?php

namespace Modules\Accounting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use View;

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
        // $roleId = collect(auth()->user()->roles)->map(function ($role) {
        //     return $role->id;
        // })->first();
        $categoryId = auth()->user()->essentials_department_id;
        // $result = null;
        // if (!in_array($roleId, [1, 4, 6])) {
        // $result = ExpenseCategory::select('expense_categories.id', 'expense_categories.name')
        return ExpenseCategory::select('expense_categories.id', 'expense_categories.name')
            ->leftJoin('categories as cat', 'expense_categories.code', '=', 'cat.short_code')
            ->where('expense_categories.business_id', $business_id)
            ->where('cat.id', $categoryId)
            ->where('cat.category_type', 'hrm_department')
            ->orderBy('cat.short_code', 'asc')
            ->orderBy('expense_categories.name', 'asc')
            ->pluck('name', 'id');
        // } else {
        //     $result  =   \App\ExpenseCategory::where('business_id', $business_id)
        //         ->whereNull('parent_id')
        //         ->orderBy('code', 'asc')
        //         ->orderBy('name', 'asc')
        //         ->pluck('name', 'id');
        // }
        // return $result;
    }
    public static function forDropDownByCategoryId($business_id, $categoryId)
    {
        $expenseByCategories =  ExpenseCategory::select('expense_categories.id', 'expense_categories.name')
            ->leftJoin('categories as cat', 'expense_categories.code', '=', 'cat.short_code')
            ->where('expense_categories.business_id', $business_id)
            ->where('cat.id', $categoryId)
            ->where('cat.category_type', 'hrm_department')
            ->orderBy('cat.short_code', 'asc')
            ->orderBy('expense_categories.name', 'asc')
            ->pluck('name', 'id');

        return View::make('budgeting::core.expense_by_category')
            ->with(compact('expenseByCategories'))
            ->render();
    }

    public static function forDropDownBudget($business_id, $append_code = true): \Illuminate\Support\Collection
    {
        $query = ExpenseCategory::where('business_id', $business_id)
            ->whereNull('parent_id')
            ->orderBy('code', 'asc')
            ->orderBy('name', 'asc')
            ->select('id', 'name');

        if ($append_code) {
            $query->selectRaw(
                "IF(id IS NULL OR id='', name, CONCAT(COALESCE(code, ''), IF(code IS NULL,'',' - '), name, '')) AS name"
            );
        }

        return $query->pluck('name', 'id');
    }
}
