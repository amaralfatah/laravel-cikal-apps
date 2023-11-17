<?php

namespace Modules\Budgeting\Http\Controllers;

use App\Utils\ModuleUtil;
use App\Utils\Util;
use Illuminate\Routing\Controller;
use Menu;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class DataController extends Controller
{
	public function superadmin_package()
	{
		return [
			[
				'name'    => 'budgeting_module',
				'label'   => __ ( 'WhatsApp Notifications Module' ),
				'default' => false,
			],
		];
	}

	/**
	 * Defines user permissions for the module.
	 * @return array
	 */
	public function user_permissions()
	{
		return [
			[
				'value'   => 'budgeting.create',
				'label'   => __ ( 'budgeting::lang.create_accounts' ),
				'default' => false
			],
			[
				'value'   => 'budgeting.save',
				'label'   => __ ( 'budgeting::lang.save_accounts' ),
				'default' => false
			],
			[
				'value'   => 'budgeting.update',
				'label'   => __ ( 'budgeting::lang.update_accounts' ),
				'default' => false
			],
			[
				'value'   => 'budgeting.delete',
				'label'   => __ ( 'budgeting::lang.delete_budgeting' ),
				'default' => false
			],
			[
				'value'   => 'budgeting.view',
				'label' => __ ( 'budgeting::lang.view_accounts' ),
				'default' => false
			],
			[
				'value'   => 'budgeting.approval',
				'label'   => __ ( 'budgeting::lang.budget_approval' ),
				'default' => false
			],
			[
				'value'   => 'budgeting.request',
				'label'   => __ ( 'budgeting::lang.request_budgeting' ),
				'default' => false
			],
            [
				'value'   => 'budgeting.change_status',
				'label'   => __ ( 'Change Status Budgeting' ),
				'default' => false
			],

		];
	}


	/**
	 * Adds cms menus
	 *
	 * @return null
	 * @throws ContainerExceptionInterface
	 * @throws NotFoundExceptionInterface
	 */
	public function modifyAdminMenu()
	{
		$business_id = session ()->get ( 'user.business_id' );
		$module_util = new ModuleUtil();

		$isBudgetingEnable = (bool)$module_util->hasThePermissionInSubscription ( $business_id, 'budgeting_module' );

		$commonUtil = new Util();
		$is_admin   = $commonUtil->is_admin ( auth ()->user (), $business_id );

		if (auth ()->user ()->can ( 'budgeting.view' ) && $isBudgetingEnable) {
			Menu::modify (
				'admin-sidebar-menu',
				function ($menu) use ($is_admin) {
					if (auth ()->user ()->can ( 'budgeting.view' )) {
						$menu->url ( action ( [ BudgetingController::class, 'index' ] ), '' . __ ( 'e-Budgeting' ), [ 'icon' => 'fa fa-lg fal fa-money-check', 'style' => config ( 'app.env' ) == 'demo' ? 'background-color: #D483D9;' : '', 'active' => request ()->segment ( 1 ) == 'budget' ] )->order ( 50 );
					}
				}
			);
		}
	}
}
