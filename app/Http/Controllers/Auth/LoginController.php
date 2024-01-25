<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\Request;

class LoginController extends Controller
{
	/*
	|--------------------------------------------------------------------------
	| Login Controller
	|--------------------------------------------------------------------------
	|
	| This controller handles authenticating users for the application and
	| redirecting them to your home screen. The controller uses a trait
	| to conveniently provide its functionality to your applications.
	|
	*/

    use ThrottlesLogins;
	use AuthenticatesUsers;

	/**
	 * Where to redirect users after login.
	 *
	 * @var string
	 */
	protected $redirectTo = RouteServiceProvider::HOME;

	/**
	 * All Utils instance.
	 */
	protected $businessUtil;
	protected $moduleUtil;
//    protected $maxAttempts = 5;
//    protected $decayMinutes = 1;

	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct(BusinessUtil $businessUtil, ModuleUtil $moduleUtil)
	{
		$this->middleware ( 'guest' )->except ( 'logout' );
		$this->businessUtil = $businessUtil;
		$this->moduleUtil   = $moduleUtil;
	}

	public function showLoginForm()
	{
		return view ( 'auth.login' );
	}

	/**
	 * Change authentication from email to username
	 *
	 * @return void
	 */
	public function username()
	{
		return 'username';
	}

	public function logout()
	{
		$this->businessUtil->activityLog ( auth ()->user (), 'logout' );

		request ()->session ()->flush ();
		Auth::logout ();

		return redirect ( '/login' );
	}

	/**
	 * The user has been authenticated.
	 * Check if the business is active or not.
	 *
	 * @param \Illuminate\Http\Request $request
	 * @param mixed $user
	 * @return mixed
	 */
	protected function authenticated(Request $request, $user)
	{
		$this->businessUtil->activityLog ( $user, 'login', null, [], false, $user->business_id );

		if (!$user->business->is_active) {
			Auth::logout ();

			return redirect ( '/login' )
				->with (
					'status',
					[ 'success' => 0, 'msg' => __ ( 'lang_v1.business_inactive' ) ]
				)
			;
		} elseif ($user->status != 'active') {
			Auth::logout ();

			return redirect ( '/login' )
				->with (
					'status',
					[ 'success' => 0, 'msg' => __ ( 'lang_v1.user_inactive' ) ]
				)
			;
		} elseif (!$user->allow_login) {
			Auth::logout ();

			return redirect ( '/login' )
				->with (
					'status',
					[ 'success' => 0, 'msg' => __ ( 'lang_v1.login_not_allowed' ) ]
				)
			;
		} elseif (($user->user_type == 'user_customer') && !$this->moduleUtil->hasThePermissionInSubscription ( $user->business_id, 'crm_module' )) {
			Auth::logout ();

			return redirect ( '/login' )
				->with (
					'status',
					[ 'success' => 0, 'msg' => __ ( 'lang_v1.business_dont_have_crm_subscription' ) ]
				)
			;
		}
	}

	protected function redirectTo()
	{
		$user = Auth::user ();
		if (!$user->can ( 'dashboard.data' ) && $user->can ( 'sell.create' )) {
			return '/pos/create';
		}

        // -- accounting
        if (!$user->can ( 'dashboard.data' ) && $user->can ( 'accounting.dashboard' )) {
			return '/accounting/dashboard';
		}

        //-- budgeting
        if (!$user->can ( 'dashboard.data' ) && $user->can('budgeting.view_dashboard')){
            return '/budget/dashboard';
        }
        if (!$user->can ( 'dashboard.data' ) && $user->can('budgeting.create')){
            return '/budget/requests';
        }
        // -- end budgeting

        //-- treasury
        if (!$user->can ( 'dashboard.data' ) && $user->can('treasury.view')){
            return '/treasury-dashboard';
        }

		if ($user->user_type == 'user_customer') {
			return 'contact/contact-dashboard';
		}

		return '/home';
	}
}
