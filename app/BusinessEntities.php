<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessEntities extends Model
{

	use SoftDeletes;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'business_locations_sites';

	/**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = ['id'];

	/**
	 * Return list of locations for a business
	 *
	 * @param int $business_id
	 * @param bool $show_all = false
	 * @param array $receipt_printer_type_attribute =
	 * @return array
	 */
	public static function forDropdown($business_id, $show_all = false, $receipt_printer_type_attribute = false, $append_id = true, $check_permission = true)
	{
		$query = BusinessEntities::where('business_locations_sites.business_id', $business_id)
			->where('business_locations_sites.is_active', '1')
			->leftjoin('business_locations as bl', 'business_locations_sites.business_sites_id', '=', 'bl.id')
			// ->orderBy('bl.name', 'asc')
			->orderBy('business_locations_sites.name', 'asc')
			->orderBy('bl.name', 'asc');
		// ->Active();

		if ($check_permission) {
			$permitted_locations = auth()->user()->permitted_locations_entities();

			if ($permitted_locations != 'all') {
				$query->whereIn('business_locations_sites.id', $permitted_locations);
			}
		}

		if ($append_id) {
			$query->select(
				DB::raw("IF(business_locations_sites.business_sites_id IS NULL OR business_locations_sites.business_sites_id='', business_locations_sites.name, CONCAT(business_locations_sites.name, ' (', CONCAT(business_locations_sites.alias,' - ',bl.location_id), ')')) AS name"),
				'business_locations_sites.id',
				'business_locations_sites.receipt_printer_type',
				'business_locations_sites.selling_price_group_id',
				'business_locations_sites.default_payment_accounts',
				'business_locations_sites.invoice_scheme_id',
				'business_locations_sites.invoice_layout_id',
				'business_locations_sites.sale_invoice_scheme_id'
			);
		}

		$result = $query->get();

		$locations = $result->pluck('name', 'id');

		$price_groups = SellingPriceGroup::forDropdown($business_id);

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

	public function price_group()
	{
		return $this->belongsTo(\App\SellingPriceGroup::class, 'selling_price_group_id');
	}

	/**
	 * Scope a query to only include active location.
	 *
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeActive($query)
	{
		return $query->where('is_active', 1);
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

	public function getLocationAddressAttribute()
	{
		$location       = $this;
		$address_line_1 = [];
		if (!empty($location->landmark)) {
			$address_line_1[] = $location->landmark;
		}
		if (!empty($location->city)) {
			$address_line_1[] = $location->city;
		}
		if (!empty($location->state)) {
			$address_line_1[] = $location->state;
		}
		if (!empty($location->zip_code)) {
			$address_line_1[] = $location->zip_code;
		}
		$address        = implode(', ', $address_line_1);
		$address_line_2 = [];
		if (!empty($location->country)) {
			$address_line_2[] = $location->country;
		}
		$address .= '<br>';
		$address .= implode(', ', $address_line_2);

		return $address;
	}

	public static function siteByEntities($entities = null)
	{
		return BusinessEntities::query()
			->select(
				DB::raw("CONCAT(business_locations_sites.name, ' (', CONCAT(business_locations_sites.alias,' - ',bl.location_id), ')') AS name"),
				'business_locations_sites.id'
			)
			->leftjoin('business_locations as bl', 'business_locations_sites.business_sites_id', '=', 'bl.id')
			// ->where('business_locations_sites.business_sites_id', $entities)
			->when($entities, function ($q) use ($entities) {
				$q->where('business_locations_sites.business_sites_id', $entities);
			})
			->where('business_locations_sites.is_active', '1')
			->orderBy('bl.name', 'asc')
			->orderBy('business_locations_sites.name', 'asc')
			->pluck('name', 'id');
	}

	public function businessUnits(): HasMany
	{
		return $this->hasMany(BusinessUnits::class, 'business_sites_id', 'id');
	}

	public function businessLocation(): BelongsTo
	{
		return $this->belongsTo(BusinessLocation::class, 'business_sites_id', 'id');
	}
}
