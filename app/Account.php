<?php

namespace App;

use App\Utils\Util;
use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB as FacadesDB;
use Modules\Accounting\Entities\ChartOfAccount;

class Account extends Model
{
	use SoftDeletes;

	protected $guarded = ['id'];

	/**
	 * The attributes that should be cast to native types.
	 *
	 * @var array
	 */
	protected $casts = [
		'account_details' => 'array',
	];

    /**
     *! don't delete this comment function
     */
//	public static function forDropdown($business_id, $prepend_none, $closed = false, $show_balance = false)
//	{
//		$query = Account::where('business_id', $business_id);
//
//		$permitted_locations = auth()->user()->permitted_locations();
//		$account_ids         = [];
//		if ($permitted_locations != 'all') {
//			$locations = BusinessLocation::where('business_id', $business_id)
//				->whereIn('id', $permitted_locations)
//				->get();
//
//			foreach ($locations as $location) {
//				if (!empty($location->default_payment_accounts)) {
//					$default_payment_accounts = json_decode($location->default_payment_accounts, true);
//					foreach ($default_payment_accounts as $key => $account) {
//						if (!empty($account['is_enabled']) && !empty($account['account'])) {
//							$account_ids[] = $account['account'];
//						}
//					}
//				}
//			}
//
//			$account_ids = array_unique($account_ids);
//		}
//
//		if ($permitted_locations != 'all') {
//			$query->whereIn('accounts.id', $account_ids);
//		}
//
//		$can_access_account = auth()->user()->can('account.access');
//		if ($can_access_account && $show_balance) {
//			// $query->leftjoin('account_transactions as AT', function ($join) {
//			//     $join->on('AT.account_id', '=', 'accounts.id');
//			//     $join->whereNull('AT.deleted_at');
//			// })
//
//			// try to be remove this query to reduce query perfomance to show at modal if user/client allowed not to show balance
//			$query->select(
//				'accounts.name',
//				'accounts.id',
//				DB::raw("(SELECT SUM( IF(account_transactions.type='credit', amount, -1*amount) ) as balance from account_transactions where account_transactions.account_id = accounts.id AND deleted_at is NULL) as balance")
//			);
//		}
//
//		if (!$closed) {
//			$query->where('is_closed', 0);
//		}
//
//		$accounts = $query->get();
//
//		$dropdown = [];
//		if ($prepend_none) {
//			$dropdown[''] = __('lang_v1.none');
//		}
//
//		$commonUtil = new Util;
//		foreach ($accounts as $account) {
//			$name = $account->name;
//
//			//try to comment this not to show balance for queery optimized in sshow modal
//			if ($can_access_account && $show_balance) {
//				$name .= ' (' . __('lang_v1.balance') . ': ' . $commonUtil->num_f($account->balance ?? 0) . ')';
//			}
//
//			$dropdown[$account->id] = $name;
//		}
//
//		return $dropdown;
//	}

    public static function forDropdown($prepend_none, $closed = false, $show_balance = false)
    {
        $query = Account::query();

        $can_access_account = auth()->user()->can('account.access');
        if ($can_access_account && $show_balance) {
            $query->select(
                'accounts.name',
                'accounts.id',
                DB::raw("(SELECT SUM( IF(account_transactions.type='credit', amount, -1*amount) ) as balance from account_transactions where account_transactions.account_id = accounts.id AND deleted_at is NULL) as balance")
            );
        }

        if (!$closed) {
            $query->where('is_closed', 0);
        }

        $accounts = $query->get();

        $dropdown = [];
        if ($prepend_none) {
            $dropdown[''] = __('lang_v1.none');
        }

        $commonUtil = new Util;
        foreach ($accounts as $account) {
            $name = $account->name;

            if ($can_access_account && $show_balance) {
                $name .= ' (' . __('lang_v1.balance') . ': ' . $commonUtil->num_f($account->balance ?? 0) . ')';
            }

            $dropdown[$account->id] = $name;
        }

        return $dropdown;
    }

	/**
	 * Get list of payment accounts for dropdown options.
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
		
		$canAccessAccount = $user->can('account.access');
		$permittedLocations = $user->permitted_locations();
		$accountIds = [];

		if ($checkPermission && $permittedLocations != 'all' && is_array($permittedLocations)) {
			$locations = BusinessLocation::where('business_id', $businessId)
				->whereIn('id', $permittedLocations)
				->get();

			foreach ($locations as $location) {
				if (!empty($location->default_payment_accounts)) {
					$defaultPaymentAccounts = json_decode($location->default_payment_accounts, true);
					foreach ($defaultPaymentAccounts as $account) {
						if (!empty($account['is_enabled']) && !empty($account['account'])) {
							$accountIds[] = $account['account'];
						}
					}
				}
			}

			$accountIds = array_unique($accountIds);
		}

		$query = Account::select(['accounts.*'])
			->addSelect(FacadesDB::raw("IF(accounts.account_bank_codes IS NULL OR accounts.account_bank_codes='', accounts.name, CONCAT(accounts.name, ' (', accounts.account_bank_codes, ')')) AS bank_label"))
			->addSelect(FacadesDB::raw("IF(accounts.account_number IS NULL OR accounts.account_number='', accounts.name, CONCAT(accounts.name, ' (', accounts.account_number, ')')) AS label"))
			->where('accounts.business_id', $businessId)
			->whereNull('accounts.deleted_at')
			->leftJoin('account_transactions', 'accounts.id', '=', 'account_transactions.account_id')
			->when($checkPermission && $permittedLocations != 'all', function ($query) use ($accountIds) {
				$query->whereIn('accounts.id', $accountIds);
			})->when($request->show_balance && $canAccessAccount, function ($query) {
				$query->addSelect(
						FacadesDB::raw("(SELECT SUM(IF(account_transactions.type='credit', amount, -1*amount) ) as balance from account_transactions where account_transactions.account_id = accounts.id AND deleted_at is NULL) as balance")
					);
			})->when($request->filled('is_closed'), function ($query) use ($request) {
				$query->where('accounts.is_closed', $request->is_closed);
			})->when($request->filled('search'), function ($query) use ($request) {
				$query->where(function($query) use ($request) {
					$query->where('accounts.name', 'like', '%' . $request->search . '%')
						->orWhere('accounts.account_bank_codes', 'like', '%' . $request->search . '%')
						->orWhere('accounts.account_number', 'like', '%' . $request->search . '%');
				});
			})->groupBy('accounts.id');

		if (!$paginate) {
			return $query->get();
		}

		return $query->paginate($request->size ?? 15);
	}

	/**
	 * Scope a query to only include not closed accounts.
	 *
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeNotClosed($query)
	{
		return $query->where('is_closed', 0);
	}

	/**
	 * Scope a query to only include non capital accounts.
	 *
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	// public function scopeNotCapital($query)
	// {
	//     return $query->where(function ($q) {
	//         $q->where('account_type', '!=', 'capital');
	//         $q->orWhereNull('account_type');
	//     });
	// }

	public static function accountTypes()
	{
		return [
			''               => __('account.not_applicable'),
			'saving_current' => __('account.saving_current'),
			'capital'        => __('account.capital'),
		];
	}

	public function account_type()
	{
		return $this->belongsTo(\App\AccountType::class, 'account_type_id');
	}

    // App/Models/Account.php
    public function chartOfAccounts()
    {
        return $this->hasMany(ChartOfAccount::class, 'accounting_code', 'account_bank_codes');
    }

}
