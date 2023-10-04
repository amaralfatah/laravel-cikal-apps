<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Business
 *
 * @property int $id
 * @property string $name
 * @property int $currency_id
 * @property string|null $start_date
 * @property string|null $tax_number_1
 * @property string|null $tax_label_1
 * @property string|null $tax_number_2
 * @property string|null $tax_label_2
 * @property string|null $code_label_1
 * @property string|null $code_1
 * @property string|null $code_label_2
 * @property string|null $code_2
 * @property int|null $default_sales_tax
 * @property float $default_profit_percent
 * @property int $owner_id
 * @property string $time_zone
 * @property int $fy_start_month
 * @property string $accounting_method
 * @property string|null $default_sales_discount
 * @property string $sell_price_tax
 * @property string|null $logo
 * @property string|null $sku_prefix
 * @property int $enable_product_expiry
 * @property string $expiry_type
 * @property string $on_product_expiry
 * @property int $stop_selling_before Stop selling expied item n days before expiry
 * @property int $enable_tooltip
 * @property int $purchase_in_diff_currency Allow purchase to be in different currency then the business currency
 * @property int|null $purchase_currency_id
 * @property string $p_exchange_rate
 * @property int $transaction_edit_days
 * @property int $stock_expiry_alert_days
 * @property string|null $keyboard_shortcuts
 * @property string|null $pos_settings
 * @property array $weighing_scale_setting used to store the configuration of weighing scale
 * @property int $enable_brand
 * @property int $enable_category
 * @property int $enable_sub_category
 * @property int $enable_price_tax
 * @property int|null $enable_purchase_status
 * @property int $enable_lot_number
 * @property int|null $default_unit
 * @property int $enable_sub_units
 * @property int $enable_racks
 * @property int $enable_row
 * @property int $enable_position
 * @property int $enable_editing_product_from_purchase
 * @property string|null $sales_cmsn_agnt
 * @property int $item_addition_method
 * @property int $enable_inline_tax
 * @property string $currency_symbol_placement
 * @property array|null $enabled_modules
 * @property string $date_format
 * @property string $time_format
 * @property int $currency_precision
 * @property int $quantity_precision
 * @property array|null $ref_no_prefixes
 * @property string|null $theme_color
 * @property int|null $created_by
 * @property string|null $accounting_settings
 * @property int $enable_rp rp is the short form of reward points
 * @property string|null $rp_name rp is the short form of reward points
 * @property string $amount_for_unit_rp rp is the short form of reward points
 * @property string $min_order_total_for_rp rp is the short form of reward points
 * @property int|null $max_rp_per_order rp is the short form of reward points
 * @property string $redeem_amount_per_unit_rp rp is the short form of reward points
 * @property string $min_order_total_for_redeem rp is the short form of reward points
 * @property int|null $min_redeem_point rp is the short form of reward points
 * @property int|null $max_redeem_point rp is the short form of reward points
 * @property int|null $rp_expiry_period rp is the short form of reward points
 * @property string $rp_expiry_type rp is the short form of reward points
 * @property array|null $email_settings
 * @property array|null $sms_settings
 * @property string|null $custom_labels
 * @property array|null $common_settings
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Currency $currency
 * @property-read mixed $business_address
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\BusinessLocation> $locations
 * @property-read int|null $locations_count
 * @property-read \App\User|null $owner
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Printer> $printers
 * @property-read int|null $printers_count
 * @method static \Illuminate\Database\Eloquent\Builder|Business newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Business newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Business query()
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereAccountingMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereAccountingSettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereAmountForUnitRp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCode1($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCode2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCodeLabel1($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCodeLabel2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCommonSettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCurrencyPrecision($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCurrencySymbolPlacement($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereCustomLabels($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereDateFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereDefaultProfitPercent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereDefaultSalesDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereDefaultSalesTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereDefaultUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEmailSettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableBrand($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableEditingProductFromPurchase($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableInlineTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableLotNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnablePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnablePriceTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableProductExpiry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnablePurchaseStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableRacks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableRow($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableRp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableSubCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableSubUnits($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnableTooltip($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereEnabledModules($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereExpiryType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereFyStartMonth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereItemAdditionMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereKeyboardShortcuts($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereMaxRedeemPoint($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereMaxRpPerOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereMinOrderTotalForRedeem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereMinOrderTotalForRp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereMinRedeemPoint($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereOnProductExpiry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business wherePExchangeRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business wherePosSettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business wherePurchaseCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business wherePurchaseInDiffCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereQuantityPrecision($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereRedeemAmountPerUnitRp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereRefNoPrefixes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereRpExpiryPeriod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereRpExpiryType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereRpName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereSalesCmsnAgnt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereSellPriceTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereSkuPrefix($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereSmsSettings($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereStockExpiryAlertDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereStopSellingBefore($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereTaxLabel1($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereTaxLabel2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereTaxNumber1($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereTaxNumber2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereThemeColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereTimeFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereTimeZone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereTransactionEditDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Business whereWeighingScaleSetting($value)
 * @mixin \Eloquent
 */
class Business extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'business';

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id', 'woocommerce_api_settings'];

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
        'ref_no_prefixes' => 'array',
        'enabled_modules' => 'array',
        'email_settings' => 'array',
        'sms_settings' => 'array',
        'common_settings' => 'array',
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
     * @param  int  $business_id
     * @param  array  $details
     * @return object
     */
    public static function update_business($business_id, $details)
    {
        if (! empty($details)) {
            Business::where('id', $business_id)
                ->update($details);
        }
    }

    public function getBusinessAddressAttribute()
    {
        $location = $this->locations->first();
        $address = $location->landmark.', '.$location->city.
        ', '.$location->state.'<br>'.$location->country.', '.$location->zip_code;

        return $address;
    }
}
