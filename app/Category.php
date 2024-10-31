<?php

namespace App;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Category extends Model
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

	/**
	 * Combines Category and sub-category
	 *
	 * @param int $business_id
	 * @return array
	 */
	public static function catAndSubCategories($business_id)
	{
		$all_categories = Category::where('business_id', $business_id)
			->where('category_type', 'product')
			->orderBy('name', 'asc')
			->get()
			->toArray();

		if (empty($all_categories)) {
			return [];
		}
		$categories     = [];
		$sub_categories = [];

		foreach ($all_categories as $category) {
			if ($category['parent_id'] == 0) {
				$categories[] = $category;
			} else {
				$sub_categories[] = $category;
			}
		}

		$sub_cat_by_parent = [];
		if (!empty($sub_categories)) {
			foreach ($sub_categories as $sub_category) {
				if (empty($sub_cat_by_parent[$sub_category['parent_id']])) {
					$sub_cat_by_parent[$sub_category['parent_id']] = [];
				}

				$sub_cat_by_parent[$sub_category['parent_id']][] = $sub_category;
			}
		}

		foreach ($categories as $key => $value) {
			if (!empty($sub_cat_by_parent[$value['id']])) {
				$categories[$key]['sub_categories'] = $sub_cat_by_parent[$value['id']];
			}
		}

		return $categories;
	}

	/**
	 * Category Dropdown
	 *
	 * @param int $business_id
	 * @param string $type category type
	 * @return array
	 */
	public static function forDropdown($business_id, $type)
	{
		$categories = Category::where('business_id', $business_id)
			->where('parent_id', 0)
			->where('category_type', $type)
			->select(DB::raw('IF(short_code IS NOT NULL, CONCAT(name, "-", short_code), name) as name'), 'id')
			->orderBy('name', 'asc')
			->get();

		$dropdown = $categories->pluck('name', 'id');

		return $dropdown;
	}

	public function sub_categories()
	{
		return $this->hasMany(\App\Category::class, 'parent_id');
	}

	public function subCategory()
	{
		return $this->belongsTo(\App\Category::class, 'parent_id');
	}

	/**
	 * Scope a query to only include main categories.
	 *
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeOnlyParent($query)
	{
		return $query->where('parent_id', 0);
	}

	public function scopeOnlyUserDepartments(Builder $builder): Builder
	{
		if (!auth()->user()->can_access_all_departments) {
			return $builder->where('id', auth()->user()->essentials_department_id);
		}

		return $builder;
	}

	/**
	 * Get list of categories/departments for dropdown options.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  bool  $checkPermission
	 * @param  bool  $paginate
	 * @return \Illuminate\Database\Eloquent\Collection
	 */
	public static function forOptions(Request $request, bool $checkPermission = true, bool $paginate = true)
	{
		$query = Category::select(['categories.*'])
			->when($request->filled('search'), function ($query) use ($request) {
				$query->where(function ($query) use ($request) {
					$query->where('name', 'like', '%' . $request->search . '%');
				});
			})->when($request->filled('exclude_id'), function ($query) use ($request) {
				$query->where('id', '!=', $request->exclude_id);
			})->when($request->filled('include_id'), function ($query) use ($request) {
				$query->orWhere('id', $request->include_id);
			});

		if ($checkPermission) {
			$query = $query->onlyUserDepartments();
		}

		if (!$paginate) {
			return $query->get();
		}

		return $query->paginate($request->size ?? 99999999);
	}
}
