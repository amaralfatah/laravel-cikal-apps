<?php

namespace Modules\Accounting\Http\Controllers;

use App\BusinessEntities;
use App\BusinessUnits;
use App\Enums\COAEnum;
use App\Services\CoreServices;
use App\Utils\ModuleUtil;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\Accounting\Entities\AccountingAccount;
use Modules\Accounting\Entities\AccountingAccountsTransaction;
use Modules\Accounting\Entities\AccountingAccountType;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaSub;
use Modules\Accounting\Utils\AccountingUtil;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class CoaSubController extends Controller
{
    protected $accountingUtil;

    /**
     * Constructor
     *
     * @return void
     */
    public function __construct(AccountingUtil $accountingUtil, ModuleUtil $moduleUtil)
    {
        $this->accountingUtil = $accountingUtil;
        $this->moduleUtil = $moduleUtil;
    }

    public function tableCoaSub(Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        $isAjax = request()->ajax();
        $payload = $request->only(
            'business_entities_id',
            'business_sites_id',
            'business_units_id',
            'coa_id',
            'entity_type',
            'is_master',
            'description',
            'is_active',
            'name'
        );


        if ($isAjax) {
            $coaSubs = CoaSub::query()
                ->where('coa_id', $payload['coa_id'])
                ->where('business_id', $business_id)
                ->when(!blank($payload['entity_type'] ?? null), function ($query) use ($payload) {
                    $query->whereHas('coa', function ($query) use ($payload) {
                        $query->where('entity_type', $payload['entity_type']);
                    });
                })
                ->when(!blank($payload['business_entities_id'] ?? null), function ($query) use ($payload) {
                    $query->where('business_entities_id', $payload['business_entities_id']);
                })
                ->when(!blank($payload['business_sites_id'] ?? null), function ($query) use ($payload) {
                    $query->where('business_sites_id', $payload['business_sites_id']);
                })
                ->when(!blank($payload['business_units_id'] ?? null), function ($query) use ($payload) {
                    $query->where('business_units_id', $payload['business_units_id']);
                })
                ->when(!blank($payload['is_master'] ?? null), function ($query) use ($payload) {
                    $query->where('is_master', $payload['is_master']);
                })
                ->when(!blank($payload['is_active'] ?? null), function ($query) use ($payload) {
                    $query->where('is_active', $payload['is_active']);
                })
                ->with(['coa', 'businessLocation', 'businessSite', 'businessUnit']);
            return datatables()->eloquent($coaSubs)->editColumn('action', function ($row) {
                return view('accounting::partials.datatables.coa_sub.action', compact('row'))
                    ->render();
            })->rawColumns(['action'])->make(true);
        }
        return null;
    }

    public function showAllSubCOA(Request $request, $id)
    {

        $businessId = request()->session()->get('user.business_id');


        $coa = ChartOfAccount::where('id', $id)->first();
        $coas = ChartOfAccount::forDropdown(business_id: $businessId, check_permission: true);
        $businessEntities = BusinessLocation::forDropdown($businessId) ?? [];
        $businessSites = BusinessEntities::forDropdown(business_id: $businessId, check_permission: true) ?? [];
        $businessUnits = BusinessUnits::forDropdown(business_id: $businessId, check_permission: true) ?? [];
        $businessIdentityDefault = (new CoreServices())->getIdentityDefault(session('business.id'), $businessEntities, $businessSites, $businessUnits);

        $defaultEntity = $businessIdentityDefault?->id;
        $defaultSite = collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null;
        $businessUnits = BusinessUnits::where('business_sites_id', $defaultSite)->pluck('name', 'id');
        $businessSites = BusinessEntities::where('business_sites_id', $defaultEntity)->pluck('name', 'id');

        return view('accounting::coa_subs.show-all')
            ->with(compact('coa', 'coas', 'businessIdentityDefault', 'businessEntities', 'businessSites', 'businessUnits'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $business_id = request()->session()->get('user.business_id');
        if (
            !(auth()->user()->can('superadmin') ||
                $this->moduleUtil->hasThePermissionInSubscription($business_id, 'accounting_module')) ||
            !(auth()->user()->can('accounting.manage_accounts'))
        ) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $account_types = AccountingAccountType::accounting_primary_type();

            return view('accounting::chart_of_accounts.create')->with(compact('account_types'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');
        if (
            !(auth()->user()->can('superadmin') ||
                $this->moduleUtil->hasThePermissionInSubscription($business_id, 'accounting_module')) ||
            !(auth()->user()->can('accounting.manage_accounts'))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $payload = $request->only(
            'business_entities_id',
            'business_sites_id',
            'business_units_id',
            'coa_id',
            'entity_type',
            'description',
            'is_master',
            'is_active',
            'name'
        );
        $rules = [
            'business_entities_id' => 'string|required',
            'business_sites_id' => 'string|nullable',
            'business_units_id' => 'string|nullable',
            'coa_id' => 'string|required',
            'is_master' => 'string|nullable',
            'is_active' => 'string|nullable',
            'description' => 'string|nullable',
            'name' => 'string|required'
        ];


        try {
            DB::beginTransaction();
            $payload = \Validator::make($payload, $rules)->validate();
            $payload['business_id'] = $business_id;
            $coa = ChartOfAccount::find($payload['coa_id']);
            if (blank($coa)) {
                throw new \Exception('COA not found');
            }
            CoaSub::create($payload);
            $output = [
                'success' => true,
                'msg' => 'Success'
            ];
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $output = [
                'success' => false,
                'errors' => $e->getPrevious(),
                'msg' => $e->getMessage() // __ ( 'messages.something_went_wrong' ),
            ];
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
        }

        return $output;
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $business_id = request()->session()->get('user.business_id');

        if (
            !(auth()->user()->can('superadmin') ||
                $this->moduleUtil->hasThePermissionInSubscription($business_id, 'accounting_module')) ||
            !(auth()->user()->can('accounting.manage_accounts'))
        ) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $coaSub = CoaSub::where('id', $id)->with(['coa', 'businessLocation', 'businessSite', 'businessUnit'])->first();
            return view('accounting::coa_subs.edit')->with(compact('coaSub'));
        }
    }


    public function update(Request $request, $id)
    {
        $business_id = $request->session()->get('user.business_id');
        $payload = $request->only(
            'business_entities_id',
            'business_sites_id',
            'business_units_id',
            'coa',
            'entity_type',
            'name',
            'description',
            'is_master',
            'is_active'
        );

        if (
            !(auth()->user()->can('superadmin') ||
                $this->moduleUtil->hasThePermissionInSubscription($business_id, 'accounting_module')) ||
            !(auth()->user()->can('accounting.manage_accounts'))
        ) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();
            $payload = Validator::make($payload, [
                'name' => 'string|required',
                'description' => 'string|nullable',
                'is_master' => 'bool|required',
                'is_active' => 'bool|required'
            ])->validate();
            if (!blank(CoaSub::where('id', $id)->first())) {
                CoaSub::where('id', $id)->update($payload);
                $output = [
                    'success' => true,
                    'msg' => 'Success'
                ];
            } else {
                $output = [
                    'success' => false,
                    'msg' => 'Sub coa not found'
                ];
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $output = [
                'success' => false,
                'msg' => $e->getMessage()
            ];
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
        }

        return $output;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy(Request $request, $id)
    {

        $business_id = $request->session()->get('user.business_id');
        if (
            !(auth()->user()->can('superadmin') ||
                $this->moduleUtil->hasThePermissionInSubscription($business_id, 'accounting_module')) ||
            !(auth()->user()->can('accounting.manage_accounts'))
        ) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();
            if (!blank(CoaSub::where('id', $id)->first())) {
                CoaSub::where('id', $id)->delete();
                $output = [
                    'success' => true,
                    'msg' => 'Success'
                ];
            } else {
                $output = [
                    'success' => false,
                    'msg' => 'Sub coa not found'
                ];
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $output = [
                'success' => false,
                'msg' => $e->getMessage()
            ];
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
        }

        return $output;
    }

    public static function getCoaSubFresh(Request $request)
    {
        return (new CoreServices)->getCoaSubFresh($request);
    }

    public function getCoaSubs(Request $request)
    {
        return (new CoreServices)->getCoaSubs($request);
    }
}
