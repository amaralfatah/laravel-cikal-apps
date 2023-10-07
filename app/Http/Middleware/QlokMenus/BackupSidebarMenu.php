<?php

namespace App\Http\Middleware\QlokMenus;

use App\Utils\ModuleUtil;
use Closure;
use Illuminate\Http\Request;
use Menu;

class BackupSidebarMenu
{
	/**
	 * Handle an incoming request.
	 *
	 * @param Request $request
	 * @param Closure $next
	 * @return mixed
	 */
	public function handle($request, Closure $next): mixed
	{
		if ($request->ajax()) {
			return $next( $request );
		}

		Menu::create( 'backup-sidebar-menu', function ($menu) {
			$is_admin = (bool)auth()->user()->hasRole( 'Admin#' . session( 'business.id' ) );
			//Backup
			$menu->url( action( [ \App\Http\Controllers\BackUpController::class, 'index' ] ), __( 'lang_v1.backup' ), [ 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'backup' ] )->order( 60 );
		} );
		return $next( $request );
	}
}
