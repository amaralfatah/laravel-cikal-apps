<?php

namespace App\Http\Middleware\QlokMenus;

use App\Utils\ModuleUtil;
use Closure;
use Illuminate\Http\Request;
use Menu;

class HomeSidebarMenu
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param  \Closure  $next
     * @return mixed
     */
	public function handle($request, Closure $next): mixed
    {
        if ($request->ajax()) {
            return $next($request);
        }

        Menu::create('home-sidebar-menu', function ($menu) {
	        $is_admin = (bool)auth()->user()->hasRole( 'Admin#' . session( 'business.id' ) );
            //Home
	        $menu->url( action( [ \App\Http\Controllers\HomeController::class, 'index' ] ), __( 'home.home' ), [ 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'home' ] )->order( 5 );
	        //$menu->url( action([\App\Http\Controllers\BackUpController::class, 'index']),  __('lang_v1.backup'), [ 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'backup' ] )->order(60);
        });

        //Add menus from modules
	    // $moduleUtil = new ModuleUtil;
	    //$moduleUtil->getModuleData('modifyAdminMenu');
        return $next($request);
    }
}
