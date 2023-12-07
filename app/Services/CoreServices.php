<?php

namespace App\Services;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\User;
use Illuminate\Support\Facades\Request;
use Modules\Budgeting\Entities\BudgetApprovals;
use Modules\Budgeting\Entities\BudgetUserPermissions;
use Modules\Budgeting\Services\BudgetService;
use View;

class CoreServices {

    /**
     * @param  Request  $request
     * @return string
     */
    public function getBusinessSites($request)
    {
        $business_id = request()->session()->get('user.business_id');
        $entities_id = $request->get('entities_id');

        $query = BusinessEntities::where('business_id', $business_id)
                    ->where('business_sites_id', $entities_id);

        $entities = $query->pluck('name', 'id');

        //dynamically generate dropdown
       return View::make('budgeting::core.business_entities')
                        ->with(compact('entities'))
                        ->render();

    }



    /**
     * @param  Request  $request
     * @return string
     */
    public function getApproveBy($request)
    {
        $businessId = request()->session()->get('user.business_id');
        $entitiesId = $request->get('entities_id');
        $siteId = $request->get('site_id');
        $unitId = $request->get('unit_id');
        $approveBy = $request->get('approve_by') ?? 'owner';

        $budgetOwner = User::forDropdown($businessId);
        $budgetService = BudgetUserPermissions::query()
            ->when(!blank($approveBy), function ($query) use ($approveBy) {
                $query->select([$approveBy]);
            })
            ->where('business_entities_id', $entitiesId)
            ->where('business_sites_id', $siteId)
            ->where('business_units_id', $unitId)
            ->first();


        $recipients = !blank($budgetService) ? User::whereIn('id', json_decode($budgetService ? $budgetService->$approveBy : "[]" ))->pluck( 'id') : null;



        //dynamically generate dropdown
        return View::make('budgeting::core.approve_by_recipients')
            ->with(compact('recipients', 'budgetOwner', 'approveBy'))
            ->render();

    }


    /**
     * @param  Request  $request
     * @return string
     */
    public function getBusinessUnits($request)
    {
        $business_id = request()->session()->get('user.business_id');
        $sites_id = $request->get('sites_id');
        $formType = $request->get('form_type') ?? '';

        $query = BusinessUnits::where('business_sites_id', $sites_id);

        $units = $query->pluck('name', 'id');

        //dynamically generate dropdown
        return View::make('budgeting::core.business_units'.$formType)
                        ->with(compact('units'))
                        ->render();
    }
}