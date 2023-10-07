<?php

namespace App\Http\Middleware\QlokMenus;

use App\Utils\ModuleUtil;
use Closure;
use Illuminate\Http\Request;
use Menu;

class PurchaseSidebarMenu
{
	/**
	 * Handle an incoming request.
	 *
	 * @param Request $request
	 * @param \Closure $next
	 * @return mixed
	 */
	public function handle($request, Closure $next): mixed
	{
		if ($request->ajax()) {
			return $next( $request );
		}

		Menu::create( 'purchase-sidebar-menu', function ($menu) {
			$enabled_modules = !empty( session( 'business.enabled_modules' ) ) ? session( 'business.enabled_modules' ) : [];
			$common_settings = !empty( session( 'business.common_settings' ) ) ? session( 'business.common_settings' ) : [];
			$pos_settings    = !empty( session( 'business.pos_settings' ) ) ? json_decode( session( 'business.pos_settings' ), true ) : [];
			$is_admin        = (bool)auth()->user()->hasRole( 'Admin#' . session( 'business.id' ) );

			if (!empty( $common_settings['enable_purchase_requisition'] ) && (auth()->user()->can( 'purchase_requisition.view_all' ) || auth()->user()->can( 'purchase_requisition.view_own' ))) {
				$menu->url(
					action( [ \App\Http\Controllers\PurchaseRequisitionController::class, 'index' ] ),
					__( 'lang_v1.purchase_requisition' ),
					[ 'icon' => 'fa fas fa-list', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'purchase-requisition' ]
				);
			}

			if (!empty( $common_settings['enable_purchase_order'] ) && (auth()->user()->can( 'purchase_order.view_all' ) || auth()->user()->can( 'purchase_order.view_own' ))) {
				$menu->url(
					action( [ \App\Http\Controllers\PurchaseOrderController::class, 'index' ] ),
					__( 'lang_v1.purchase_order' ),
					[ 'icon' => 'fa fas fa-list', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'purchase-order' ]
				);
			}
			if (auth()->user()->can( 'purchase.view' ) || auth()->user()->can( 'view_own_purchase' )) {
				$menu->url(
					action( [ \App\Http\Controllers\PurchaseController::class, 'index' ] ),
					__( 'purchase.list_purchase' ),
					[ 'icon' => 'fa fas fa-list', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'purchases' && request()->segment( 2 ) == null ]
				);
			}
			if (auth()->user()->can( 'purchase.create' )) {
				$menu->url(
					action( [ \App\Http\Controllers\PurchaseController::class, 'create' ] ),
					__( 'purchase.add_purchase' ),
					[ 'icon' => 'fa fas fa-plus-circle', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'purchases' && request()->segment( 2 ) == 'create' ]
				);
			}
			if (auth()->user()->can( 'purchase.update' )) {
				$menu->url(
					action( [ \App\Http\Controllers\PurchaseReturnController::class, 'index' ] ),
					__( 'lang_v1.list_purchase_return' ),
					[ 'icon' => 'fa fas fa-undo', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'purchase-return' ]
				);
			}
		} );
		return $next( $request );
	}
}
