<?php

namespace Modules\EnrollmentManagements\Http\Controllers;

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
                'name'    => 'enrollmentmanagements_module',
                'label'   => __('Enrollment Management Module'),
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
                'value'   => 'enrollment.create',
                'label'   => __('enrollmentmanagements::lang.create_enrollment'),
                'default' => false
            ],
            [
                'value'   => 'enrollment.save',
                'label'   => __('enrollmentmanagements::lang.save_enrollment'),
                'default' => false
            ],
            [
                'value'   => 'enrollment.update',
                'label'   => __('enrollmentmanagements::lang.update_enrollment'),
                'default' => false
            ],
            [
                'value'   => 'enrollment.delete',
                'label'   => __('enrollmentmanagements::lang.delete_enrollment'),
                'default' => false
            ],
            [
                'value'   => 'enrollment.view',
                'label'   => __('enrollmentmanagements::lang.view_enrollment'),
                'default' => false
            ],
            [
                'value'   => 'enrollment.view_dashboard',
                'label'   => __('enrollmentmanagements::lang.view_enrollment_dashboard'),
                'default' => false
            ],
            [
                'value'   => 'enrollment.master_data',
                'label'   => __('enrollmentmanagements::lang.master_data_enrollment'),
                'default' => false
            ],
            [
                'value'   => 'enrollment.create_import',
                'label'   => __('enrollmentmanagements::lang.create_import_enrollment'),
                'default' => false
            ],
            [
                'value'   => 'enrollment.monitoring',
                'label'   => __('enrollmentmanagements::lang.monitoring_enrollment'),
                'default' => false
            ],
            [
                'value'   => 'enrollment.settings',
                'label'   => __('enrollmentmanagements::lang.settings_enrollment'),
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
        $business_id = session()->get('user.business_id');
        $module_util = new ModuleUtil();

        $isEnrollmentEnabled = (bool) $module_util->hasThePermissionInSubscription($business_id,
            'enrollmentmanagements');

        $commonUtil = new Util();
        $is_admin   = $commonUtil->is_admin(auth()->user(), $business_id);

        if (auth()->user()->can('enrollment.view') && $isEnrollmentEnabled) {
            Menu::modify(
                'admin-sidebar-menu',
                function ($menu) use ($is_admin) {
                    $menu->url(action([EnrollmentManagementsController::class, 'index']),
                        '&nbsp;&nbsp;' . __('Enrollment'), [
                            'icon'   => 'fa fal fa-id-card',
                            'style'  => config('app.env') == 'demo' ? 'background-color: #D483D9;' : '',
                            'active' => request()->segment(1) == 'enrollment'
                        ])->order(15);
                }
            );
        }
    }
}
