<?php

namespace Modules\EnrollmentManagements\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\EnrollmentManagements\Services\SettingServices\SettingsService;
use Validator;

class SettingsController extends Controller
{

    public function __construct()
    {
        $this->settingService = new SettingsService();
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {

//        if (!auth()->user()->can('tax_rate.view') && !auth()->user()->can('tax_rate.create')) {
//            abort(403, 'Unauthorized action.');
//        }



        if (request()->ajax()) {
            $businessId = request()->session()->get('user.business_id');
            return $this->settingService->ajax()->getTable($businessId);
        }
            return view('enrollmentmanagements::settings.index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('enrollmentmanagements::settings.modal.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request  $request
     * @return Renderable
     */
    public function store(Request $request)
    {

        try {
            $payload = Validator::make($request->all(), [
                'name' => 'required|string',
            ])->validate();

            $this->settingService->store($payload);
            $output = [
                'success' => true,
                'msg' =>  __ ( 'messages.save' ),
            ];
        } catch (\Exception $e) {
            $output = [
                'success' => false,
                'msg' =>  $e->getMessage() //__ ( 'messages.something_went_wrong' ),
            ];
        }

        return $output;
    }

    /**
     * Show the specified resource.
     * @param  int  $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('enrollmentmanagements::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param  int  $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('enrollmentmanagements::settings.modal.edit',['record' => $this->settingService->find($id)]);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request  $request
     * @param  int  $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        try {
            $payload = Validator::make($request->all(), [
                'name' => 'required|string',
            ])->validate();

            $this->settingService->update($id, $payload);
            $output = [
                'success' => true,
                'msg' =>  __ ( 'messages.save' ),
            ];
        } catch (\Exception $e) {
            $output = [
                'success' => false,
                'msg' =>  $e->getMessage() //__ ( 'messages.something_went_wrong' ),
            ];
        }

        return $output;
    }

    /**
     * Remove the specified resource from storage.
     * @param  int  $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try {
            $this->settingService->delete($id);
            $output = [
                'success' => true,
                'msg' =>  __ ( 'messages.save' ),
            ];
        } catch (\Exception $e) {
            $output = [
                'success' => false,
                'msg' =>  $e->getMessage() //__ ( 'messages.something_went_wrong' ),
            ];
        }

        return $output;
    }
}
