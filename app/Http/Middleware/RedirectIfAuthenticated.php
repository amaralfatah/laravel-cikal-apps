<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  Request  $request
	 * @param  Closure(Request): (Response|\Illuminate\Http\RedirectResponse)  $next
	 * @param string|null ...$guards
	 * @return Response|\Illuminate\Http\RedirectResponse
	 */
	public function handle(Request $request, Closure $next, ...$guards)
	{
		$guards = empty( $guards ) ? [ null ] : $guards;

		foreach ($guards as $guard) {

			if (Auth::guard ( $guard )->check ()) {
                $user = Auth::user();
                $isAccounting = $user->hasRole('Accounting#' . auth()->user()->business_id);
				if ($isAccounting) {
						return redirect('/accounting/dashboard');
					} elseif (auth()->user()->hasRole('Budgeting')) {
						return redirect()->route('budgeting.dashboard.index');
					} else {
						return redirect(RouteServiceProvider::HOME);
					}
			}
		}

		return $next( $request );
	}
}
