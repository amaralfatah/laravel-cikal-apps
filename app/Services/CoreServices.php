<?php

namespace App\Services;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use Illuminate\Support\Facades\Request;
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
    public function getBusinessUnits($request)
    {
        $business_id = request()->session()->get('user.business_id');
        $sites_id = $request->get('sites_id');

        $query = BusinessUnits::where('business_sites_id', $sites_id);

        $units = $query->pluck('name', 'id');

        //dynamically generate dropdown
        return View::make('budgeting::core.business_units')
                        ->with(compact('units'))
                        ->render();
    }
}