<?php

namespace App\Http\Middleware\QlokMenus;

use App\Utils\ModuleUtil;
use Closure;
use Illuminate\Http\Request;
use Menu;

class SellSidebarMenu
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

		Menu::create( 'sells-sidebar-menu', function ($menu) {
			$enabled_modules = !empty( session( 'business.enabled_modules' ) ) ? session( 'business.enabled_modules' ) : [];
			$common_settings = !empty( session( 'business.common_settings' ) ) ? session( 'business.common_settings' ) : [];
			$pos_settings    = !empty( session( 'business.pos_settings' ) ) ? json_decode( session( 'business.pos_settings' ), true ) : [];
			$is_admin        = (bool)auth()->user()->hasRole( 'Admin#' . session( 'business.id' ) );
			//Sell dropdown
			if ($is_admin || auth()->user()->hasAnyPermission( [ 'sell.view', 'sell.create', 'direct_sell.access', 'view_own_sell_only', 'view_commission_agent_sell', 'access_shipping', 'access_own_shipping', 'access_commission_agent_shipping', 'access_sell_return', 'direct_sell.view', 'direct_sell.update', 'access_own_sell_return' ] )) {
				if (!empty( $pos_settings['enable_sales_order'] ) && ($is_admin || auth()->user()->hasAnyPermission( [ 'so.view_own', 'so.view_all', 'so.create' ] ))) {
					$menu->url(
						action( [ \App\Http\Controllers\SalesOrderController::class, 'index' ] ),
						__( 'lang_v1.sales_order' ),
						[ 'icon' => 'fa fas fa-plus-circle', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'sales-order' ]
					);
				}
				if ($is_admin || auth()->user()->hasAnyPermission( [ 'sell.view', 'sell.create', 'direct_sell.access', 'direct_sell.view', 'view_own_sell_only', 'view_commission_agent_sell', 'access_shipping', 'access_own_shipping', 'access_commission_agent_shipping' ] )) {
					$menu->url(
						action( [ \App\Http\Controllers\SellController::class, 'index' ] ),
						__( 'lang_v1.all_sales' ),
						[ 'icon' => '', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'sells' && request()->segment( 2 ) == null ]
					);
				}
				if (in_array( 'add_sale', $enabled_modules ) && auth()->user()->can( 'direct_sell.access' )) {
					$menu->url(
						action( [ \App\Http\Controllers\SellController::class, 'create' ] ),
						__( 'sale.add_sale' ),
						[ 'icon' => '', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'sells' && request()->segment( 2 ) == 'create' && empty( request()->get( 'status' ) ) ]
					);
				}
				if (auth()->user()->can( 'sell.create' )) {
					if (in_array( 'pos_sale', $enabled_modules )) {
						if (auth()->user()->can( 'sell.view' )) {
							$menu->url(
								action( [ \App\Http\Controllers\SellPosController::class, 'index' ] ),
								__( 'sale.list_pos' ),
								[ 'icon' => 'fa fas fa-list', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'pos' && request()->segment( 2 ) == null ]
							);
						}

						$menu->url(
							action( [ \App\Http\Controllers\SellPosController::class, 'create' ] ),
							__( 'sale.pos_sale' ),
							[ 'icon' => 'fa fas fa-plus-circle', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'pos' && request()->segment( 2 ) == 'create' ]
						);
					}
				}
				if (in_array( 'add_sale', $enabled_modules ) && auth()->user()->can( 'direct_sell.access' )) {
					$menu->url(
						action( [ \App\Http\Controllers\SellController::class, 'create' ], [ 'status' => 'quotation' ] ),
						__( 'lang_v1.add_quotation' ),
						[ 'icon' => 'fa fas fa-plus-circle', 'class' => 'nav-link', 'active' => request()->get( 'status' ) == 'quotation' ]
					);
				}
				if (in_array( 'add_sale', $enabled_modules ) && ($is_admin || auth()->user()->hasAnyPermission( [ 'quotation.view_all', 'quotation.view_own' ] ))) {
					$menu->url(
						action( [ \App\Http\Controllers\SellController::class, 'getQuotations' ] ),
						__( 'lang_v1.list_quotations' ),
						[ 'icon' => 'fa fas fa-pen-square', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'sells' && request()->segment( 2 ) == 'quotations' ]
					);
				}
				if (auth()->user()->can( 'access_sell_return' ) || auth()->user()->can( 'access_own_sell_return' )) {
					$menu->url(
						action( [ \App\Http\Controllers\SellReturnController::class, 'index' ] ),
						__( 'lang_v1.list_sell_return' ),
						[ 'icon' => 'fa fas fa-undo', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'sell-return' && request()->segment( 2 ) == null ]
					);
				}

				if ($is_admin || auth()->user()->hasAnyPermission( [ 'access_shipping', 'access_own_shipping', 'access_commission_agent_shipping' ] )) {
					$menu->url(
						action( [ \App\Http\Controllers\SellController::class, 'shipments' ] ),
						__( 'lang_v1.shipments' ),
						[ 'icon' => 'fa fas fa-truck', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'shipments' ]
					);
				}

				if (auth()->user()->can( 'discount.access' )) {
					$menu->url(
						action( [ \App\Http\Controllers\DiscountController::class, 'index' ] ),
						__( 'lang_v1.discounts' ),
						[ 'icon' => 'fa fas fa-percent', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'discount' ]
					);
				}
				if (in_array( 'subscription', $enabled_modules ) && auth()->user()->can( 'direct_sell.access' )) {
					$menu->url(
						action( [ \App\Http\Controllers\SellPosController::class, 'listSubscriptions' ] ),
						__( 'lang_v1.subscriptions' ),
						[ 'icon' => 'fa fas fa-recycle', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'subscriptions' ]
					);
				}

				if (auth()->user()->can( 'sell.create' )) {
					$menu->url(
						action( [ \App\Http\Controllers\ImportSalesController::class, 'index' ] ),
						__( 'lang_v1.import_sales' ),
						[ 'icon' => 'fa fas fa-file-import', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'import-sales' ]
					);
				}
			}
			//$menu->url( action( [ \App\Http\Controllers\BackUpController::class, 'index' ] ), __( 'lang_v1.backup' ), [ 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'backup' ] )->order( 60 );
		} );
		return $next( $request );
	}
}
