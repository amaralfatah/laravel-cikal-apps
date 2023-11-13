<?php

namespace App\Services;

use App\BusinessLocation;
use App\BusinessUnits;
use Illuminate\Support\Facades\Request;
use View;

class CoreServices {

    /**
     * @param $id
     * @param  Request  $request
     * @return string
     */
    public function getBusinessSites($id, Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        $device_id = $request->get('device_id');
        $brand_id = $request->get('brand_id');

        $query = BusinessLocation::where('business_id', $business_id)
                    ->where('device_id', $device_id);

        if (!empty($brand_id)) {
            $query->where('brand_id', $brand_id);
        }

        $models = $query->pluck('name', 'id');

        //dynamically generate dropdown
        $model_html = View::make('repair::device_model.partials.device_model_drodown')
                        ->with(compact('models'))
                        ->render();

        return $model_html;
    }

    /**
     * @param $id
     * @param  Request  $request
     */
    public function getBusinessUnits($id, Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        $device_id = $request->get('device_id');
        $brand_id = $request->get('brand_id');

        $query = BusinessUnits::where('business_id', $business_id)
                    ->where('device_id', $device_id);

        if (!empty($brand_id)) {
            $query->where('brand_id', $brand_id);
        }

        $models = $query->pluck('name', 'id');

        //dynamically generate dropdown
        $model_html = View::make('repair::device_model.partials.device_model_drodown')
                        ->with(compact('models'))
                        ->render();

        return $model_html;
    }
}