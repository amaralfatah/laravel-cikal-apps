<?php

namespace App\Http\Middleware;

use App\Business;
use App\BusinessEntities;
use App\BusinessUnits;
use App\Utils\BusinessUtil;
use Closure;
use Illuminate\Support\Facades\Auth;

class SetSessionData
{
	/**
	 * Checks if session data is set or not for a user. If data is not set then set it.
	 *
	 * @param \Illuminate\Http\Request $request
	 * @param \Closure $next
	 * @return mixed
	 */
	public function handle($request, Closure $next)
	{
		if (!$request->session ()->has ( 'user' )) {
			$business_util = new BusinessUtil;

			$user               = Auth::user ();
            //$businessEntities   = BusinessEntities::where('business_sites_id', $user->business_id)->first();
            //$businessUnits      = BusinessUnits::where('business_sites_id')->first();
			$session_data       = [
                                    'id'          => $user->id,
                                    'surname'     => $user->surname,
                                    'first_name'  => $user->first_name,
                                    'last_name'   => $user->last_name,
                                    'email'       => $user->email,
                                    'business_id' => $user->business_id,
                                    'business_entities_id' => $user->business_entities_id,
                                    'business_sites_id' => $user->business_sites_id,
                                    'business_unit_id' => $user->business_units_id,
                                    'language'    => $user->language,
                                ];
			$business            = Business::findOrFail ( $user->business_id );

			$currency            = $business->currency;
			$currency_data       = [
                                    'id'                 => $currency->id,
                                    'code'               => $currency->code,
                                    'symbol'             => $currency->symbol,
                                    'thousand_separator' => $currency->thousand_separator,
                                    'decimal_separator'  => $currency->decimal_separator,
                                ];

			$request->session ()->put ( 'user', $session_data );
			$request->session ()->put ( 'business', $business );
			$request->session ()->put ( 'currency', $currency_data );

			//set current financial year to session
			$financial_year = $business_util->getCurrentFinancialYear ( $business->id );
			$request->session ()->put ( 'financial_year', $financial_year );
		}

		return $next( $request );
	}
}
