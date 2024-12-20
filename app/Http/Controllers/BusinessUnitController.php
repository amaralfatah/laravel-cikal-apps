<?php

namespace App\Http\Controllers;

use App\Account;
use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessSchoolType;
use App\BusinessUnits;
use App\InvoiceLayout;
use App\InvoiceScheme;
use App\SellingPriceGroup;
use App\Services\CoreServices;
use App\Transaction;
use App\Utils\ModuleUtil;
use App\Utils\Util;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use JetBrains\PhpStorm\NoReturn;
use Modules\Accounting\Entities\Category;
use Modules\Accounting\Entities\CoaSub;
use Modules\Budgeting\Services\BudgetService;
use Spatie\Permission\Models\Permission;

class BusinessUnitController extends Controller
{
    protected ModuleUtil $moduleUtil;
    protected CoreServices $coreServices;
    protected Util $commonUtil;

    /**
     * Constructor
     *
     * @param  ModuleUtil  $moduleUtil
     * @param  Util  $commonUtil
     * @param  CoreServices  $coreServices
     */
    public function __construct(ModuleUtil $moduleUtil, Util $commonUtil, CoreServices $coreServices)
    {
        $this->moduleUtil = $moduleUtil;
        $this->coreServices = $coreServices;
        $this->commonUtil = $commonUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|View|JsonResponse
     * @throws Exception
     */
    // public function index()
    public function index(Request $request)
    {

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');
            // return  response()->json(['data' => $request->all()]);
            $locations = BusinessUnits::where('business_units.business_id', $business_id)
                ->leftjoin(
                    'invoice_schemes as ic',
                    'business_units.invoice_scheme_id',
                    '=',
                    'ic.id'
                )
                ->leftjoin(
                    'business_locations_sites as bl',
                    'business_units.business_sites_id',
                    '=',
                    'bl.id'
                )
                ->leftjoin(
                    'business_locations as be',
                    'bl.business_sites_id',
                    '=',
                    'be.id'
                )
                ->leftjoin(
                    'business_school_types',
                    'business_units.unit_school_type',
                    '=',
                    'business_school_types.id'
                )
                ->leftjoin(
                    'invoice_layouts as il',
                    'business_units.invoice_layout_id',
                    '=',
                    'il.id'
                )
                ->leftjoin(
                    'invoice_layouts as sil',
                    'business_units.sale_invoice_layout_id',
                    '=',
                    'sil.id'
                )
                ->leftjoin(
                    'selling_price_groups as spg',
                    'business_units.selling_price_group_id',
                    '=',
                    'spg.id'
                )
                ->select([
                    'be.name as entitas_name',
                    'be.alias as entitas_alias',
                    'bl.name as business_sites_name',
                    'bl.alias as aliases',
                    'business_units.name',
                    'business_school_types.name as school_name',
                    // DB::raw('CONCAT(FORMAT(business_units.share_rate * 100,2), "%") as share_rate'),
                    'business_units.share_rate',
                    'business_units.is_active',
                    // 'business_units.landmark', 'business_units.city', 'business_units.zip_code', 'business_units.state','business_units.country', 
                    'business_units.id',
                    // 'spg.name as price_group','ic.name as invoice_scheme', 'il.name as invoice_layout', 'sil.name as sale_invoice_layout',
                ])
                ->orderBy('be.name', 'asc')
                ->orderBy('bl.name', 'asc')
                ->orderBy('business_units.name', 'asc');

            $permitted_locations = auth()->user()->permitted_locations();
            if ($permitted_locations != 'all') {
                $locations->whereIn('business_units.id', $permitted_locations);
            }

            if ($request->has('search') && !empty($request->search['value'])) {
                $searchValue = $request->search['value'];
                $locations->where(function ($query) use ($searchValue) {
                    $query->where('be.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bl.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('business_units.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bl.alias', 'LIKE', "%{$searchValue}%")
                        ->orWhere('be.location_id', 'LIKE', "%{$searchValue}%");
                });
            }

            return datatables()->eloquent($locations)
                ->editColumn('is_active', function ($row) {
                    return $row->is_active == 1 ?  'Yes' : 'No';
                })
                ->addColumn(
                    'action',
                    '<button type="button" data-href="{{action(\'App\Http\Controllers\BusinessUnitController@edit\', [$id])}}" class="btn btn-xs btn-primary btn-modal" data-container=".units_edit_modal"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                   <!-- <a href="{{route(\'location.settings\', [$id])}}" class="btn btn-success btn-xs"><i class="fa fa-wrench"></i> @lang("messages.settings")</a>

                    <button type="button" data-href="{{action(\'App\Http\Controllers\BusinessEntitiesController@activateDeactivateLocation\', [$id])}}" class="btn btn-xs activate-deactivate-location @if($is_active) btn-danger @else btn-success @endif"><i class="fa fa-power-off"></i> @if($is_active) @lang("lang_v1.deactivate_location") @else @lang("lang_v1.activate_location") @endif </button>
                    -->'
                )
                ->removeColumn('id')
                // ->removeColumn('is_active')
                // ->rawColumns([15])
                ->rawColumns([8])
                ->make(false);
            // ->rawColumns(['action', 'is_active'])
            // ->make(true);
        }
        return view('business_unit.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return array
     */
    public function store(Request $request)
    {
        try {
            $business_id = $request->session()->get('user.business_id');

            //Check if subscribed or not, then check for location quota
            if (!$this->moduleUtil->isSubscribed($business_id)) {
                return $this->moduleUtil->expiredResponse();
            } elseif (!$this->moduleUtil->isQuotaAvailable('locations', $business_id)) {
                return $this->moduleUtil->quotaExpiredResponse('locations', $business_id);
            }


            $input = $request->only([
                'name', 'unit_school_type', 'business_sites_id', 'landmark', 'city', 'state', 'country', 'zip_code', 'invoice_scheme_id',
                'invoice_layout_id', 'mobile', 'alternate_number', 'email', 'website', 'custom_field1', 'custom_field2', 'custom_field3',
                'custom_field4', 'selling_price_group_id', 'default_payment_accounts', 'featured_products', 'sale_invoice_layout_id', 'sale_invoice_scheme_id', 'share_rate'
            ]);

            $input['is_active'] = 1;
            $input['business_id'] = $business_id;
            $input['share_rate'] = ($input['share_rate'] ?? 100) / 100;
            $input['default_payment_accounts'] = !empty($input['default_payment_accounts']) ? json_encode($input['default_payment_accounts']) : null;

            //Update reference count
            $ref_count = $this->moduleUtil->setAndGetReferenceCount('business_location');

            if (empty($input['location_id'])) {
                $input['location_id'] = $this->moduleUtil->generateReferenceNumber('business_location', $ref_count);
            }

            $location = BusinessUnits::create($input);

            //Create a new permission related to the created location
            Permission::create(['name' => 'location_units.' . $location->id]);

            $output = [
                'success' => true,
                'msg' => __('business.business_location_added_success'),
            ];
        } catch (Exception $e) {
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => false,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return $output;
        // return redirect()->action([BusinessUnitController::class, 'index'])->with('status', $output);
        // return redirect()->route('business-units.index')->with('status', $output);
        // return redirect()->url('/business-units')->with('status', $output);
        // return redirect()->route('business-units.index')->with('status', 'Business unit created successfully!');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return array|string
     */
    public function create()
    {

        $business_id = request()->session()->get('user.business_id');
        $categories = Category::forDropdown($business_id, 'hrm_department');
        $businessLocations = BusinessLocation::forDropdown($business_id);
        $businessEntities = BusinessEntities::forDropdown($business_id);
        $schoolType = BusinessSchoolType::forDropdown($business_id);

        //Check if subscribed or not, then check for location quota
        if (!$this->moduleUtil->isSubscribed($business_id)) {
            return $this->moduleUtil->expiredResponse();
        } elseif (!$this->moduleUtil->isQuotaAvailable('locations', $business_id)) {
            return $this->moduleUtil->quotaExpiredResponse('locations', $business_id);
        }

        $invoice_layouts = InvoiceLayout::where('business_id', $business_id)
            ->get()
            ->pluck('name', 'id');

        $invoice_schemes = InvoiceScheme::where('business_id', $business_id)
            ->get()
            ->pluck('name', 'id');

        $price_groups = SellingPriceGroup::forDropdown($business_id);

        $payment_types = $this->commonUtil->payment_types(null, false, $business_id);

        //Accounts
        $accounts = [];
        if ($this->commonUtil->isModuleEnabled('account')) {
            $accounts = Account::forDropdown($business_id, true, false);
        }

        return view('business_unit.create')
            ->with(compact(
                'invoice_layouts',
                'invoice_schemes',
                'price_groups',
                'payment_types',
                'accounts',
                'businessLocations',
                'businessEntities',
                'schoolType',
                'categories'
            ));
    }

    /**
     * Display the specified resource.
     *
     * @param $id
     * @return void
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $location = BusinessUnits::where('business_id', $business_id)
            ->find($id);
        $businessSites = BusinessEntities::forDropdown($business_id);
        $schoolType = BusinessSchoolType::forDropdown($business_id);
        $categories = Category::with(['shareBillRate' => function ($query) use ($id) {
            $query->where('business_unit_id', $id);
        }])->get();

        $invoice_layouts = InvoiceLayout::where('business_id', $business_id)
            ->get()
            ->pluck('name', 'id');
        $invoice_schemes = InvoiceScheme::where('business_id', $business_id)
            ->get()
            ->pluck('name', 'id');

        $price_groups = SellingPriceGroup::forDropdown($business_id);

        $payment_types = $this->commonUtil->payment_types(null, false, $business_id);

        //Accounts
        $accounts = [];
        if ($this->commonUtil->isModuleEnabled('account')) {
            $accounts = Account::forDropdown($business_id, true, false);
        }
        $featured_products = $location->getFeaturedProducts(true, false);

        return view('business_unit.edit')
            ->with(compact(
                'location',
                'invoice_layouts',
                'invoice_schemes',
                'price_groups',
                'payment_types',
                'accounts',
                'featured_products',
                'businessSites',
                'schoolType',
                'categories'
            ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param $id
     * @return array
     */
    public function update(Request $request, $id)
    {
        try {
            $props = $request->all();
            $input = $request->only([
                'name', 'unit_school_type', 'business_sites_id',
                'landmark', 'city', 'state', 'country', 'zip_code',
                'invoice_scheme_id', 'invoice_layout_id', 'mobile', 'alternate_number', 'email',
                'custom_field1', 'custom_field2', 'custom_field3', 'custom_field4', 'location_id',
                'selling_price_group_id', 'default_payment_accounts', 'featured_products', 'sale_invoice_layout_id', 'sale_invoice_scheme_id',
                'share_rate'
            ]);

            $business_id = $request->session()->get('user.business_id');

            $input['default_payment_accounts'] = !empty($input['default_payment_accounts']) ? json_encode($input['default_payment_accounts']) : null;
            $input['featured_products'] = !empty($input['featured_products']) ? json_encode($input['featured_products']) : null;

            $input['share_rate'] = ($input['share_rate'] ?? 100) / 100;
            $input['is_active'] = (int) $props['activeHidden'];
            BusinessUnits::where('business_id', $business_id)
                ->where('id', $id)
                ->update((collect($input)->toArray()));

            // return response()->json(['daata' => $props]);
            $output = [
                'success' => true,
                'msg' => __('business.business_location_updated_success'),
            ];
        } catch (Exception $e) {
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => false,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return $output;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return void
     */
    public function destroy($id)
    {
        $unitsAlready =  Transaction::query()
            ->where('business_units_id', $id)
            ->get();

        if (count($unitsAlready) > 0) {
            $result = ['success' => false, 'msg' => 'Business unit cant be deleted, unit ID already in transactions', 'data' => $unitsAlready];
        } else {
            $businessUnit = BusinessUnits::findOrFail($id);
            $businessUnit->delete();
            $result = ['success' => true, 'msg' => 'Business unit deleted successfully!'];
        }

        return $result;
    }

    public function delete(Request $request)
    {
        $props = $request->all();
        $unitsAlready =  Transaction::query()
            ->where('business_units_id', $props['id'])
            ->get();

        if (count($unitsAlready) > 0) {
            $result = ['success' => false, 'msg' => 'Business unit cant be deleted, unit ID already in transactions', 'data' => $unitsAlready];
        } else {
            $businessUnit = BusinessUnits::findOrFail($props['id']);
            $businessUnit->delete();
            $result = ['success' => true, 'msg' => 'Business unit deleted successfully!'];
        }

        return $result;
    }

    /**
     * Checks if the given location id already exist for the current business.
     *
     * @param Request $request
     * @return void
     */
    #[NoReturn]
    public function checkLocationId(Request $request)
    {
        $location_id = $request->input('location_id');

        $valid = 'true';
        if (!empty($location_id)) {
            $business_id = $request->session()->get('user.business_id');
            $hidden_id = $request->input('hidden_id');

            $query = BusinessLocation::where('business_id', $business_id)
                ->where('location_id', $location_id);
            if (!empty($hidden_id)) {
                $query->where('id', '!=', $hidden_id);
            }
            $count = $query->count();
            if ($count > 0) {
                $valid = 'false';
            }
        }
        echo $valid;
        exit;
    }

    /**
     * Function to activate or deactivate a location.
     *
     * @param int $location_id
     * @return array
     */
    public function activateDeactivateLocation($location_id)
    {
        try {
            $business_id = request()->session()->get('user.business_id');

            $business_location = BusinessLocation::where('business_id', $business_id)
                ->findOrFail($location_id);

            $business_location->is_active = !$business_location->is_active;
            $business_location->save();

            $msg = $business_location->is_active ? __('lang_v1.business_location_activated_successfully') : __('lang_v1.business_location_deactivated_successfully');

            $output = [
                'success' => true,
                'msg' => $msg,
            ];
        } catch (Exception $e) {
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => false,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return $output;
    }

    public function getUnits(Request $request)
    {
        return $this->coreServices->getBusinessUnits($request);
    }

    public function getSplitUnits(Request $request)
    {
        return $this->coreServices->getSplitBillUnits($request);
    }

    public function getUnitBySite($id)
    {
        return BusinessUnits::unitBysites($id);
    }

    public function getChartOfAccount(Request $request)
    {
        $payload = [
            'business_entities_id' => $request->get('entities_id'),
            'business_sites_id' => $request->get('sites_id'),
            'business_units_id' => $request->get('units_id') ?? null,
            'month' => $request->get('financial_month') ?? null,
            'year' => $request->get('financial_year') ?? null,
            'entity_type' => $request->get('entity_type'),
            'type' => $request->get('type') ?? null,
            'category_id' => $request->get('category_id') ?? null,
        ];


        $data = (new BudgetService())->getChartOfAccountForBudgeting($payload);
        return \Illuminate\Support\Facades\View::make('budgeting::core.chart_of_account')
            ->with(compact('data'))
            ->render();
    }

    public function getSubChartOfAccount(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $request->validate([
            'chart_of_account_id' => 'required'
        ]);

        try {
            $sub_accounts = CoaSub::select(['id', 'name', 'gl_code'])
                ->where('coa_id', $request->chart_of_account_id)
                ->where('is_active', 1)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $sub_accounts
            ]);

        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getBalanceCoa(Request $request)
    {
        return $this->coreServices->getBalanceCOA($request);
    }

    public function getEntityCoa(Request $request)
    {
        return $this->coreServices->getEntityCoa($request);
    }
}
