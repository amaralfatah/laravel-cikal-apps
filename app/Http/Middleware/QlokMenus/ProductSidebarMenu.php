<?php

namespace App\Http\Middleware\QlokMenus;

use App\Utils\ModuleUtil;
use Closure;
use Illuminate\Http\Request;
use Menu;

class ProductSidebarMenu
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

		Menu::create( 'product-sidebar-menu', function ($menu) {
			$enabled_modules = !empty( session( 'business.enabled_modules' ) ) ? session( 'business.enabled_modules' ) : [];
			$common_settings = !empty( session( 'business.common_settings' ) ) ? session( 'business.common_settings' ) : [];
			$pos_settings    = !empty( session( 'business.pos_settings' ) ) ? json_decode( session( 'business.pos_settings' ), true ) : [];
			$is_admin        = (bool)auth()->user()->hasRole( 'Admin#' . session( 'business.id' ) );

			if (auth()->user()->can( 'product.view' )) {
				$menu->url(
					action( [ \App\Http\Controllers\ProductController::class, 'index' ] ),
					__( 'lang_v1.list_products' ),
					[ 'icon' => 'fa fas fa-list', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'products' && request()->segment( 2 ) == '' ]
				);
			}

			if (auth()->user()->can( 'product.create' )) {
				$menu->url(
					action( [ \App\Http\Controllers\ProductController::class, 'create' ] ),
					__( 'product.add_product' ),
					[ 'icon' => 'fa fas fa-plus-circle', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'products' && request()->segment( 2 ) == 'create' ]
				);
			}
			if (auth()->user()->can( 'product.create' )) {
				$menu->url(
					action( [ \App\Http\Controllers\SellingPriceGroupController::class, 'updateProductPrice' ] ),
					__( 'lang_v1.update_product_price' ),
					[ 'icon' => 'fa fas fa-circle', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'update-product-price' ]
				);
			}
			if (auth()->user()->can( 'product.view' )) {
				$menu->url(
					action( [ \App\Http\Controllers\LabelsController::class, 'show' ] ),
					__( 'barcode.print_labels' ),
					[ 'icon' => 'fa fas fa-barcode', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'labels' && request()->segment( 2 ) == 'show' ]
				);
			}
			if (auth()->user()->can( 'product.create' )) {
				$menu->url(
					action( [ \App\Http\Controllers\VariationTemplateController::class, 'index' ] ),
					__( 'product.variations' ),
					[ 'icon' => 'fa fas fa-circle', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'variation-templates' ]
				);
				$menu->url(
					action( [ \App\Http\Controllers\ImportProductsController::class, 'index' ] ),
					__( 'product.import_products' ),
					[ 'icon' => 'fa fas fa-download', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'import-products' ]
				);
			}
			if (auth()->user()->can( 'product.opening_stock' )) {
				$menu->url(
					action( [ \App\Http\Controllers\ImportOpeningStockController::class, 'index' ] ),
					__( 'lang_v1.import_opening_stock' ),
					[ 'icon' => 'fa fas fa-download', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'import-opening-stock' ]
				);
			}
			if (auth()->user()->can( 'product.create' )) {
				$menu->url(
					action( [ \App\Http\Controllers\SellingPriceGroupController::class, 'index' ] ),
					__( 'lang_v1.selling_price_group' ),
					[ 'icon' => 'fa fas fa-circle', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'selling-price-group' ]
				);
			}
			if (auth()->user()->can( 'unit.view' ) || auth()->user()->can( 'unit.create' )) {
				$menu->url(
					action( [ \App\Http\Controllers\UnitController::class, 'index' ] ),
					__( 'unit.units' ),
					[ 'icon' => 'fa fas fa-balance-scale', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'units' ]
				);
			}
			if (auth()->user()->can( 'category.view' ) || auth()->user()->can( 'category.create' )) {
				$menu->url(
					action( [ \App\Http\Controllers\TaxonomyController::class, 'index' ] ) . '?type=product',
					__( 'category.categories' ),
					[ 'icon' => 'fa fas fa-tags', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'taxonomies' && request()->get( 'type' ) == 'product' ]
				);
			}
			if (auth()->user()->can( 'brand.view' ) || auth()->user()->can( 'brand.create' )) {
				$menu->url(
					action( [ \App\Http\Controllers\BrandController::class, 'index' ] ),
					__( 'brand.brands' ),
					[ 'icon' => 'fa fas fa-gem', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'brands' ]
				);
			}

			$menu->url(
				action( [ \App\Http\Controllers\WarrantyController::class, 'index' ] ),
				__( 'lang_v1.warranties' ),
				[ 'icon' => 'fa fas fa-shield-alt', 'class' => 'nav-link', 'active' => request()->segment( 1 ) == 'warranties' ]
			);
		} );
		return $next( $request );
	}
}
