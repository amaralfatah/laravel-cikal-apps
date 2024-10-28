<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\Budget;
use Modules\Budgeting\Entities\ShareBillRate;

class BusinessUnits extends Model
{
	use SoftDeletes;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'business_units';

	/**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = ['id'];

	/**
	 * The attributes that should be hidden for arrays.
	 *
	 * @var array
	 */
	protected $hidden = ['woocommerce_api_settings'];

	/**
	 * The attributes that should be cast to native types.
	 *
	 * @var array
	 */
	protected $casts = [
		'ref_no_prefixes'        => 'array',
		'enabled_modules'        => 'array',
		'email_settings'         => 'array',
		'sms_settings'           => 'array',
		'common_settings'        => 'array',
		'weighing_scale_setting' => 'array',
	];

	/**
	 * Returns the date formats
	 */
	public static function date_formats()
	{
		return [
			'd-m-Y' => 'dd-mm-yyyy',
			'm-d-Y' => 'mm-dd-yyyy',
			'd/m/Y' => 'dd/mm/yyyy',
			'm/d/Y' => 'mm/dd/yyyy',
		];
	}

	public function scopeActive($query)
	{
		return $query->where('is_active', 1);
	}

	/**
	 * Get the owner details
	 */
	public function owner()
	{
		return $this->hasOne(\App\User::class, 'id', 'owner_id');
	}

	/**
	 * Get the Business currency.
	 */
	public function currency()
	{
		return $this->belongsTo(\App\Currency::class);
	}

	/**
	 * Get the Business currency.
	 */
	public function locations()
	{
		return $this->hasMany(\App\BusinessLocation::class);
	}

	/**
	 * Get the Business printers.
	 */
	public function printers()
	{
		return $this->hasMany(\App\Printer::class);
	}

	/**
	 * Get the Business subscriptions.
	 */
	public function subscriptions()
	{
		return $this->hasMany('\Modules\Superadmin\Entities\Subscription');
	}

	/**
	 * Creates a new business based on the input provided.
	 *
	 * @return object
	 */
	public static function create_business($details)
	{
		$business = Business::create($details);

		return $business;
	}

	/**
	 * Updates a business based on the input provided.
	 *
	 * @param int $business_id
	 * @param array $details
	 * @return object
	 */
	public static function update_business($business_id, $details)
	{
		if (!empty($details)) {
			Business::where('id', $business_id)
				->update($details);
		}
	}

	public function getBusinessAddressAttribute()
	{
		$location = $this->locations->first();
		$address  = $location->landmark . ', ' . $location->city .
			', ' . $location->state . '<br>' . $location->country . ', ' . $location->zip_code;

		return $address;
	}

	/**
	 * Get the featured products.
	 *
	 * @return array/object
	 */
	public function getFeaturedProducts($is_array = false, $check_location = true)
	{
		if (empty($this->featured_products)) {
			return [];
		}
		$query = Variation::whereIn('variations.id', $this->featured_products)
			->join('product_locations as pl', 'pl.product_id', '=', 'variations.product_id')
			->join('products as p', 'p.id', '=', 'variations.product_id')
			->where('p.not_for_selling', 0)
			->with(['product_variation', 'product', 'media'])
			->select('variations.*');

		if ($check_location) {
			$query->where('pl.location_id', $this->id);
		}
		$featured_products = $query->get();
		if ($is_array) {
			$array = [];
			foreach ($featured_products as $featured_product) {
				$array[$featured_product->id] = $featured_product->full_name;
			}

			return $array;
		}

		return $featured_products;
	}

	public static function unitBysites($site = null)
	{
		return BusinessUnits::query()
			// ->where('business_sites_id', $site)
			->when($site, function ($q) use ($site) {
				$q->where('business_sites_id', $site);
			})
			->Active()
			->orderBy('unit_school_type', 'asc')
			->pluck('name', 'id');
	}

	/**
	 * Return list of locations for a business
	 *
	 * @param int $business_id
	 * @param bool $show_all = false
	 * @param array $receipt_printer_type_attribute =
	 * @return array
	 */
	public static function forDropdown($business_id, $show_all = false, $receipt_printer_type_attribute = false, $append_id = true, $check_permission = true, $full_id = null)
	{
		$query = BusinessUnits::where('business_id', $business_id)
			// ->whereNotNull('business_id')
			->Active();

		if ($check_permission) {
			$permitted_locations = auth()->user()->permitted_locations_units();
			if ($permitted_locations != 'all') {
				$query->whereIn('id', $permitted_locations);
			}
		}

		if ($append_id) {
			$query->select(
				DB::raw("CONCAT('location_units.', id) as full_id"),
				'id',
				DB::raw("IF(business_sites_id IS NULL OR business_sites_id='', name, CONCAT(name, ' (', alias, ')')) AS name"),
				'name',
				'receipt_printer_type',
				'selling_price_group_id',
				'default_payment_accounts',
				'invoice_scheme_id',
				'invoice_layout_id',
				'sale_invoice_scheme_id'
			);
		}

		$result = $query->get();
		$price_groups = SellingPriceGroup::forDropdown($business_id);


		if ($full_id != null) {
			$locations = $result->pluck('name', 'full_id');
		} else {
			$locations = $result->pluck('name', 'id');
		}

		if ($show_all) {
			$locations->prepend(__('report.all_locations'), '');
		}

		if ($receipt_printer_type_attribute) {
			$attributes = collect($result)->mapWithKeys(function ($item) use ($price_groups) {
				$default_payment_accounts            = json_decode($item->default_payment_accounts, true);
				if (empty($default_payment_accounts)) {
					$default_payment_accounts = [];
				}
				$default_payment_accounts['advance'] = [
					'is_enabled' => 1,
					'account'    => null,
				];

				return [
					$item->id => [
						'data-receipt_printer_type'           => $item->receipt_printer_type,
						'data-default_price_group'            => !empty($item->selling_price_group_id) && array_key_exists($item->selling_price_group_id, $price_groups) ? $item->selling_price_group_id : null,
						'data-default_payment_accounts'       => json_encode($default_payment_accounts),
						'data-default_sale_invoice_scheme_id' => $item->sale_invoice_scheme_id,
						'data-default_invoice_scheme_id'      => $item->invoice_scheme_id,
						'data-default_invoice_layout_id'      => $item->invoice_layout_id,
					],
				];
			})->all();

			return ['locations' => $locations, 'attributes' => $attributes];
		} else {
			return $locations;
		}
	}

	/**
	 * Get list of business units for dropdown options.
	 * 
	 * @param  \Illuminate\Http\Request  $request
	 * @param  bool  $checkPermission
	 * @param  bool  $paginate
	 * @return \Illuminate\Database\Eloquent\Collection
	 */
	public static function forOptions(Request $request, bool $checkPermission = true, bool $paginate = true)
	{
		$user = User::findOrFail(Auth::id());
		$businessId = session('business.id');

		$query = BusinessUnits::select(['business_units.*'])
			->addSelect(DB::raw("CONCAT('location_units.', business_units.id) as full_id"))
			->addSelect(DB::raw("IF(business_units.alias IS NULL OR business_units.alias='', business_units.name, CONCAT(business_units.name, ' (', business_units.alias, ')')) AS label"))
			->leftJoin('business_locations_sites', 'business_locations_sites.id', '=', 'business_units.business_sites_id')
			->where('business_units.business_id', $businessId)
			->when($request->filled('business_location_id'), function ($query) use ($request) {
				$query->where('business_locations_sites.business_sites_id', $request->business_location_id); // @note: business_sites_id is the entity id
			})->when($request->filled('business_site_id'), function ($query) use ($request) {
				$query->where('business_units.business_sites_id', $request->business_site_id);
			})->when($request->filled('search'), function ($query) use ($request) {
				$query->where(function ($query) use ($request) {
					$query->where('business_units.name', 'like', '%' . $request->search . '%')
						->orWhere('business_units.alias', 'like', '%' . $request->search . '%')
						->orWhereRaw("CONCAT(business_units.name, ' (', business_units.alias, ')') like ?", ['%' . $request->search . '%']);
				});
			})
			->when($request->filled('exclude_id'), function ($query) use ($request) {
				$query->where('id', '!=', $request->exclude_id);
			})
			->when($request->filled('include_id'), function ($query) use ($request) {
				$query->orWhere('id', $request->include_id);
			});

		if ($checkPermission) {
			$permittedUnitIds = $user->permitted_locations_units();

			if ($permittedUnitIds != 'all') {
				$query->whereIn('business_units.id', $permittedUnitIds);
			}
		}

		if (!$paginate) {
			return $query->get();
		}

		return $query->paginate($request->size ?? 99999999);
	}

	public function shareBillRates(): HasMany
	{
		return $this->hasMany(ShareBillRate::class, 'business_unit_id');
	}

	public function shareBillRate(): HasOne
	{
		return $this->hasOne(ShareBillRate::class, 'business_unit_id');
	}

	public function businessEntity(): BelongsTo
	{
		return $this->belongsTo(BusinessEntities::class, 'business_sites_id', 'id');
	}

	public function businessSite(): BelongsTo
	{
		return $this->belongsTo(BusinessEntities::class, 'business_sites_id', 'id');
	}

	public function budget(): HasOne
	{
		return $this->HasOne(Budget::class, 'business_units_id', 'id');
	}

	public function budgets(): HasMany
	{
		return $this->HasMany(Budget::class, 'business_units_id', 'id');
	}
}
