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

    /**
     * @param $notification
     * @return array
     */
    public function parse_notification($notification)
    {
        $notification_data = [];
		if (
            $notification->type == 'Modules\Budgeting\Notifications\NotifyBudgetCreator' ||
            $notification->type == 'Modules\Budgeting\Notifications\NotifyBudgetController' ||
            $notification->type == 'Modules\Budgeting\Notifications\NotifyBudgetRequest' ||
            $notification->type == 'Modules\Budgeting\Notifications\NotifyUserRequests' ||
            $notification->type == 'Modules\Budgeting\Notifications\NotifyBudgetOwner'

        ) {
			$notification_data = [
				'msg'        => $notification->data['msg'],
				'icon_class' => 'fal fa-credit-card-blank bg-green',
				'link'       => action ( [ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'owner' ] ),
				'read_at'    => $notification->read_at,
				'created_at' => $notification->created_at->diffForHumans (),
			];
		}

		return $notification_data;
    }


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
				'value'   => 'budgeting.access_budgeting',
				'label'   => __ ( 'budgeting::lang.access_budgeting' ),
				'default' => false
			],
            [
				'value'   => 'budgeting.view_dashboard',
				'label'   => __ ( 'budgeting::lang.view_dashboard' ),
				'default' => false
			],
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
				'value'   => 'budgeting.view_only_self',
				'label' => __ ( 'View budget self' ),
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
            [
				'value'   => 'budgeting.create_budget_requests',
				'label'   => __ ( 'Create Budget Requests' ),
				'default' => false
			],
            [
				'value'   => 'budgeting.settings',
				'label'   => __ ( 'Access Settings' ),
				'default' => false
			],
            [
                'value'   => 'budgeting.create_budget_plan',
                'label'   => __ ( 'Create budget' ),
                'is_radio' => false,
                'radio_input_name' => 'create budget plan',
                'default' => false
            ],
            [
                'value'   => 'budgeting.view_budget_plan',
                'label'   => __ ( 'View budget plan' ),
                'is_radio' => false,
                'radio_input_name' => 'view budget plan',
                'default' => false
            ],
            [
                'value'   => 'budgeting.approval_budget_plan',
                'label'   => __ ( 'Approval budget plan' ),
                'is_radio' => false,
                'radio_input_name' => 'approval budget plan',
                'default' => false
            ],
            [
				'value'   => 'budgeting.approval_as_creator',
				'label'   => __ ( 'Approve Budget (Creator) from Budget Requests' ),
                'is_radio' => false,
                'radio_input_name' => 'approve_creator',
				'default' => false
			],
            [
				'value'   => 'budgeting.approval_as_owner',
				'label'   => __ ( 'Approve Budget (Owner) from Budget Requests' ),
                'is_radio' => false,
                'radio_input_name' => 'approve_owner',
				'default' => false
			],
            [
				'value'   => 'budgeting.approval_as_controller',
				'label'   => __ ( 'Approve Budget (Controller)' ),
                'is_radio' => false,
                'radio_input_name' => 'approve_controller',
				'default' => false
			],


		];
	}


	/**
	 * Adds cms menus
	 *
	 * @return void
	 * @throws ContainerExceptionInterface
	 * @throws NotFoundExceptionInterface
	 */
	public function modifyAdminMenu(): void
    {
		$business_id = session ()->get ( 'user.business_id' );
		$module_util = new ModuleUtil();

		$isBudgetingEnable = (bool)$module_util->hasThePermissionInSubscription ( $business_id, 'budgeting_module' );

		$commonUtil = new Util();
		$is_admin   = $commonUtil->is_admin ( auth ()->user (), $business_id );

        if (!auth()->user()->can('budgeting.view_dashboard')) {
            $url = [BudgetingController::class, 'owner'];
        }else {
            $url = [BudgetingController::class, 'index' ];
        }

		if (auth ()->user ()->can ( 'budgeting.access_budgeting' ) && $isBudgetingEnable) {
			Menu::modify (
				'admin-sidebar-menu',
				function ($menu) use ($is_admin, $url) {
					if (auth ()->user ()->can( 'budgeting.access_budgeting' )) {
						$menu->url ( action ( $url ), '' . __ ( 'e-Budgeting' ), [ 'icon' => 'fa fa-lg fal fa-money-check', 'style' => config ( 'app.env' ) == 'demo' ? 'background-color: #D483D9;' : '', 'active' => request ()->segment ( 1 ) == 'budget' ] )->order ( 11 );
					}
				}
			);
		}
	}
}
