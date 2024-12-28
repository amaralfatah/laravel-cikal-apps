<?php

namespace Modules\Accounting\Http\Controllers;

use App\BusinessEntities;
use App\BusinessLocationSite;
use App\BusinessUnits;
use App\Category;
use App\Services\CoreServices;
use App\Utils\ModuleUtil;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\AccountingAccountType;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaHasLocation;
use Modules\Accounting\Entities\CoaSub;
use Modules\Accounting\Exports\SubChartOfAccountsExport;
use Modules\Accounting\Utils\AccountingUtil;
use Modules\Budgeting\Entities\BudgetDetail;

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

    public static function getCoaSubFresh(Request $request)
    {
        return (new CoreServices)->getCoaSubFresh($request);
    }

    public function tableCoaSub(Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        $isAjax = request()->ajax();
        $payload = $request->only(
            'business_entities_id',
            'business_sites_id',
            'category_id',
            'coa_id',
            'entity_type',
            'is_master',
            'description',
            'is_active',
            'name',
            'search'
        );

        if ($isAjax) {
            $coaSubs = CoaSub::query();

            if (!empty($payload['business_entities_id'])) {
                $coaSubs->whereHas('coaHasLocations', function ($query) use ($payload) {
                    $query->where('business_entities_id', $payload['business_entities_id']);
                });
            }

            if (!empty($payload['business_sites_id'])) {
                $coaSubs->whereHas('coaHasLocations', function ($query) use ($payload) {
                    $query->where('business_sites_id', $payload['business_sites_id']);
                });
            }

            if (!empty($payload['category_id'])) {
                $coaSubs->whereHas('coaSubDepartments', function ($query) use ($payload) {
                    $query->where('category_id', $payload['category_id']);
                });
            }

            if (!empty($payload['coa_id'])) {
                $coaSubs->where('coa_id', $payload['coa_id']);
            }

            if (!empty($payload['search'])) {
                $coaSubs->where('name', 'like', '%' . $payload['search'] . '%');
            }

            return datatables()->eloquent($coaSubs)
                ->orderColumn('chart_of_account', function ($query, $order) {
                    $query->orderBy('chart_of_accounts.name', $order);
                })
                ->addColumn('chart_of_account', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.coa_name', compact('row'))->render();
                })
                ->addColumn('business_locations', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.business_locations', compact('row'))->render();
                })
                ->addColumn('business_sites', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.business_sites', compact('row'))->render();
                })
                ->addColumn('business_units', function ($row) {
                    return $row->coaHasLocations->pluck('unit_alias')->unique()->implode(', ');
                })
                ->addColumn('departments', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.departments', compact('row'))->render();
                })
                ->editColumn('is_active', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.active', compact('row'))->render();
                })
                ->editColumn('action', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.action', compact('row'))->render();
                })->rawColumns(['action', 'is_active', 'chart_of_account', 'business_locations', 'business_sites', 'business_units', 'departments'])->make(true);
        }

        return null;
    }

    public function showAllSubCOA(Request $request, $id)
    {

        $businessId = request()->session()->get('user.business_id');


        $coa = ChartOfAccount::where('id', $id)->first();
        $chartOfAccounts = ChartOfAccount::where('business_id', $businessId)->get();
        $businessEntities = BusinessLocation::forDropdown($businessId) ?? [];
        $businessSites = BusinessEntities::forDropdown(business_id: $businessId, check_permission: true) ?? [];
        // $businessIdentityDefault = (new CoreServices())->getIdentityDefault(session('business.id'), $businessEntities, $businessSites, $businessUnits);

        // $defaultEntity = $businessIdentityDefault?->id;
        // $defaultSite = collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null;
        $addBusinessEntities = collect(BusinessLocation::forDropdown($businessId, false))->toArray();
        $addBusinessSites = collect(BusinessEntities::forDropdown($businessId, false))->toArray();

        // $addBusinessUnits = BusinessUnits::unitBysites($defaultSite);
        $categories = Category::forDropdown($businessId, 'hrm_department');

        return view('accounting::coa_subs.show-all')
            ->with(compact('coa', 'chartOfAccounts', 'categories', 'businessEntities', 'businessSites', 'addBusinessEntities', 'addBusinessSites'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */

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
            // 'add_business_units_id',
            'coa_id',
            'entity_type',
            'description',
            'is_master',
            // 'is_active',
            'name',
            'gl_code',
            'accounting_code',
            'categories_id',
            'all_entities'
        );

        $rules = [
            'business_entities_id' => 'nullable',
            'business_sites_id' => 'nullable',
            'business_units_id' => 'string|nullable',
            'coa_id' => 'string|required',
            'is_master' => 'string|nullable',
            // 'is_active' => 'string|nullable',
            'description' => 'string|nullable',
            'name' => 'string|required',
            'gl_code' => 'string|required',
            'accounting_code' => 'string|nullable',
            'categories_id' => 'nullable',
            'all_entities' => 'boolean'
        ];
        try {
            DB::beginTransaction();
            $payload = \Validator::make($payload, $rules)->validate();
            $payload['business_id'] = $business_id;
            $coa = ChartOfAccount::find($payload['coa_id']);
            if (blank($coa)) {
                throw new \Exception('COA not found');
            }

            $SubChartOfAccount = new CoaSub();
            $SubChartOfAccount->business_id = session('business.id');
            $SubChartOfAccount->coa_id = $payload['coa_id'];
            $SubChartOfAccount->name = $payload['name'];
            $SubChartOfAccount->description = $payload['description'];
            $SubChartOfAccount->is_master = $payload['is_master'];
            $SubChartOfAccount->gl_code = $payload['gl_code'];
            $SubChartOfAccount->accounting_code = $payload['accounting_code'];
            $SubChartOfAccount->save();

            // Coa Has Location
            if ($payload['all_entities']) {
                $allSites = BusinessLocationSite::where("business_id", session("business.id"))->get();
                foreach ($allSites as $site) {
                    $dataCoaHasLocation = [
                        'business_entity' => $site->business_sites_id,
                        'business_entity_alias' => $site->businessEntity->alias,
                        'business_sites' => $site->id,
                        'business_sites_alias' => $site->alias,
                    ];
                    $this->storeCoaHasLocation($coa, $SubChartOfAccount, $dataCoaHasLocation);
                }
            } else {
                $entities = collect($payload['business_entities_id']);
                $sites = collect($payload['business_sites_id']);
                $entities->each(function ($entityId) use ($coa, $SubChartOfAccount, $sites) {
                    $businessEntity = BusinessLocation::findOrFail($entityId);
                    $entitySites = $businessEntity->businessSites()->whereIn('id', $sites)->get();
                    if ($entitySites->isNotEmpty()) {
                        $entitySites->each(function ($site) use ($coa, $SubChartOfAccount, $businessEntity) {
                            $this->storeCoaHasLocation($coa, $SubChartOfAccount, [
                                'business_entity' => $businessEntity->id,
                                'business_entity_alias' => $businessEntity->alias,
                                'business_sites' => $site->id,
                                'business_sites_alias' => $site->alias,
                            ]);
                        });
                    } else {
                        $this->storeCoaHasLocation($coa, $SubChartOfAccount, [
                            'business_entity' => $businessEntity->id,
                            'business_entity_alias' => $businessEntity->alias,
                            'business_sites' => null,
                            'business_sites_alias' => null,
                        ]);
                    }
                });
            }

            if (count($payload['categories_id']) > 0) {
                foreach ($payload['categories_id'] as $department) {
                    $SubChartOfAccount->coaSubDepartments()->attach($department);
                }
            }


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

    private function storeCoaHasLocation(ChartOfAccount $chartOfAccount, CoaSub $coaSub, array $data)
    {
        $coa_has_location = new CoaHasLocation();
        $coa_has_location->coa_id = $chartOfAccount->id;
        $coa_has_location->coa_sub_id = $coaSub->id;
        $coa_has_location->business_entities_id = $data["business_entity"] ?? null;
        $coa_has_location->entity_alias = $data["business_entity_alias"] ?? null;
        $coa_has_location->business_sites_id = $data["business_sites"] ?? null;
        $coa_has_location->site_alias =  $data["business_sites_alias"] ?? null;
        $coa_has_location->business_units_id = $data["business_units"] ?? null;
        $coa_has_location->unit_alias = $data["business_units_alias"] ?? null;
        $coa_has_location->save();
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id) {}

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
            $businessEntities = BusinessLocation::forDropdown($business_id, false);
            $businessSites = BusinessLocationSite::where("business_id", $business_id)->with("businessEntity")->get();

            // $businessUnits = BusinessUnits::forDropdown($business_id, false);

            $coaSub = CoaSub::where('id', $id)->first();
            $businessUnits = BusinessUnits::unitBysites($coaSub->business_sites_id);

            $categories = Category::forDropdown($business_id, 'hrm_department');
            $chartOfAccounts = ChartOfAccount::where('business_id', $business_id)->get();

            $selectedBusinessEntities = null;
            if (count($coaSub->coaHasLocations()->get()) > 0) {
                $selectedBusinessEntities = $coaSub->coaHasLocations()->with('businessLocation')->get()->pluck('businessLocation')->unique();
            }

            $selectedDepartments = null;
            if (!empty($coaSub->coaSubDepartments) && $coaSub->coaSubDepartments->count() > 0) {
                $selectedDepartments = $coaSub->coaSubDepartments()->get();
            }

            $selectedBusinessSites = null;
            if (count($coaSub->coaHasLocations()->whereNotNull("business_sites_id")->get()) > 0) {
                $selectedBusinessSites = $coaSub->coaHasLocations()->with('businessLocationSite')->get()->pluck('businessLocationSite')->filter()->unique();
            }

            return view('accounting::coa_subs.edit')->with(compact('coaSub', 'chartOfAccounts', 'categories', 'businessEntities', 'businessSites', 'businessUnits', 'selectedDepartments', 'selectedBusinessEntities', 'selectedBusinessSites'));
        }
    }

    public function update(Request $request, $id)
    {
        $business_id = $request->session()->get('user.business_id');
        $payload = $request->only(
            'business_entities_id',
            'business_sites_id',
            'coa_id',
            'entity_type',
            'description',
            'is_master',
            'is_active',
            'name',
            'gl_code',
            'accounting_code',
            'categories_id',
            'all_entities',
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
                'business_entities_id' => 'nullable',
                'business_sites_id' => 'nullable',
                'coa_id' => 'string|required',
                'is_master' => 'string|nullable',
                'is_active' => 'string|nullable',
                'description' => 'string|nullable',
                'name' => 'string|required',
                'gl_code' => 'string|required',
                'accounting_code' => 'string|nullable',
                'categories_id' => 'nullable',
                'all_entities' => 'boolean'
            ])->validate();

            $coaSub = CoaSub::findOrFail($id);

            if ($coaSub) {
                $coaSub->business_id = session('business.id');
                $coaSub->coa_id = $payload['coa_id'];
                $coaSub->name = $payload['name'];
                $coaSub->description = $payload['description'];
                $coaSub->is_master = $payload['is_master'];
                $coaSub->gl_code = $payload['gl_code'];
                $coaSub->accounting_code = $payload['accounting_code'];
                $coaSub->save();

                if (empty($payload['business_entities_id'])) {
                    $coaSub->coaHasLocations()->forceDelete();
                }

                if (count($coaSub->coaHasLocations()->get()) > 0) {
                    $coaSub->coaHasLocations()->forceDelete();
                }

                $coa = ChartOfAccount::findOrFail($coaSub->coa_id);
                // Coa Has Location
                if ($payload['all_entities']) {
                    $allSites = BusinessLocationSite::where("business_id", session("business.id"))->get();
                    foreach ($allSites as $site) {
                        $dataCoaHasLocation = [
                            'business_entity' => $site->business_sites_id,
                            'business_entity_alias' => $site->businessEntity->alias,
                            'business_sites' => $site->id,
                            'business_sites_alias' => $site->alias,
                        ];
                        $this->storeCoaHasLocation($coa, $coaSub, $dataCoaHasLocation);
                    }
                } else {
                    if (!empty($payload['business_entities_id']) || !empty($payload['business_sites_id'])) {
                        $entities = collect($payload['business_entities_id']);
                        $sites = collect($payload['business_sites_id'] ?? []);
                        $entities->each(function ($entityId) use ($coa, $coaSub, $sites) {
                            $businessEntity = BusinessLocation::findOrFail($entityId);
                            $entitySites = $businessEntity->businessSites()->whereIn('id', $sites)->get();
                            if ($entitySites->isNotEmpty()) {
                                $entitySites->each(function ($site) use ($coa, $coaSub, $businessEntity) {
                                    $this->storeCoaHasLocation($coa, $coaSub, [
                                        'business_entity' => $businessEntity->id,
                                        'business_entity_alias' => $businessEntity->alias,
                                        'business_sites' => $site->id,
                                        'business_sites_alias' => $site->alias,
                                    ]);
                                });
                            } else {
                                $this->storeCoaHasLocation($coa, $coaSub, [
                                    'business_entity' => $businessEntity->id,
                                    'business_entity_alias' => $businessEntity->alias,
                                    'business_sites' => null,
                                    'business_sites_alias' => null,
                                ]);
                            }
                        });
                    }
                }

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
            $coaSub = CoaSub::findOrFail($id);
            if ($coaSub) {
                $coaTrx = BudgetDetail::query()->where('coa_sub_id', $id)->first();
                $coaSub->coaHasLocations()->delete();
                $coaSub->coaSubDepartments()->detach();
                if (empty($coaTrx)) {
                    CoaSub::where('id', $id)->delete();
                    $output = [
                        'success' => true,
                        'msg' => 'Success'
                    ];
                } else {
                    $output = [
                        'success' => false,
                        'msg' => 'Sub coa already in transaction'
                    ];
                }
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

    public function getCoaSubs(Request $request)
    {
        return (new CoreServices)->getCoaSubs($request);
    }

    public function getChartOfAccountOptions(Request $request)
    {
        $businessId = $request->session()->get('user.business_id');

        $chartOfAccounts = ChartOfAccount::select(['*', FacadesDB::raw('CONCAT(name, " (", gl_code, ")") AS label')])
            ->where('business_id', $businessId)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('gl_code', 'LIKE', '%' . $request->search . '%')
                        ->orWhere(FacadesDB::raw('CONCAT(name, " (", gl_code, ")")'), 'LIKE', '%' . $request->search . '%');
                });
            })->when($request->filled('entity_type'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->whereHas('businessLocation', function ($query) use ($request) {
                        $query->where('entity_type', $request->entity_type);
                    });
                });
            })->when($request->filled('account_type'), function ($query) use ($request) {
                $query->where('account_type', $request->account_type);
            })
            ->orderBy('account_type')
            ->orderBy('name')
            ->paginate($request->size ?? 15);

        return response()->json(['data' => $chartOfAccounts]);
    }

    /**
     * Get paginated list of sub chart of account options.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSubChartOfAccountOptions(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $request->validate([
            'chart_of_account_id' => 'nullable',
            'business_entities_id' => 'nullable',
            'business_entities_id' => 'nullable',
            'business_sites_id' => 'nullable',
            'business_units_id' => 'nullable',
            'department_id' => 'nullable',
            'exclude_id' => 'nullable',
            'size' => 'nullable|integer',
        ]);

        $chartOfAccounts = CoaSub::forBusiness()
            ->select(['coa_subs.*', FacadesDB::raw('CONCAT(name, " (", accounting_code, ")") AS label')])
            ->where('is_active', 1)
            ->when($request->filled('chart_of_account_id'), function ($query) use ($request) {
                $query->where('coa_id', $request->chart_of_account_id);
            })->when($request->filled('exclude_id'), function ($query) use ($request) {
                $query->where('id', '!=', $request->exclude_id);
            })->when($request->filled('business_entities_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_entities_id', $request->business_entities_id);
                });
            })->when($request->filled('business_sites_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_sites_id', $request->business_sites_id);
                });
            })->when($request->filled('business_units_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_units_id', $request->business_units_id);
                });
            })->when($request->filled('department_id'), function ($query) use ($request) {
                $query->whereHas('coaSubDepartments', function ($query) use ($request) {
                    $query->where('category_id', $request->department_id);
                });
            })->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('accounting_code', 'LIKE', '%' . $request->search . '%')
                        ->orWhereRaw('CONCAT(name, " (", accounting_code, ")") LIKE ?', ['%' . $request->search . '%']);
                });
            })->when($request->filled('include_id'), function ($query) use ($request) {
                $query->orWhere('id', $request->include_id);
            })
            ->orderBy('accounting_code')
            ->paginate($request->size ?? 15);

        return response()->json(['data' => $chartOfAccounts]);
    }

    /**
     * Get default sub account of a chart of account.
     * 
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCoaDefaultSubOption(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $request->validate([
            'chart_of_account_id' => 'required',
        ]);

        $chartOfAccount = ChartOfAccount::forBusiness()
            ->where('id', $request->chart_of_account_id)
            ->first();

        if (empty($chartOfAccount)) {
            return response()->json([
                'data' => null,
                'msg' => 'Chart of account not found'
            ], 404);
        }

        $defaultCoaSub = CoaSub::forBusiness()
            ->select(['coa_subs.*', FacadesDB::raw('CONCAT(name, " (", accounting_code, ")") AS label')])
            ->where('coa_id', $request->chart_of_account_id)
            ->where('is_active', 1)
            ->first();

        return response()->json(['data' => $defaultCoaSub], 200);
    }

    /**
     * Export the sub chart of accounts data to file.
     *
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     */
    public function export(Request $request)
    {
        $fileName = trans_choice('accounting::general.sub_chart_of_accounts_sheet', 1) . " (" . date('d-m-Y') . ")";

        switch ($request->type) {
            case 'csv':
                return Excel::download(new SubChartOfAccountsExport, $fileName . '.csv');
                break;

            case 'excel':
                return Excel::download(new SubChartOfAccountsExport, $fileName . '.xlsx');
                break;

            case 'excel_2007':
                return Excel::download(new SubChartOfAccountsExport, $fileName . '.xls');
                break;

            case 'pdf':
                $data = $this->get_sub_account_chart_data($request);
                $pdf = Pdf::loadView(theme_view_file('accounting::coa_subs.sub_coa_pdf'), compact('data'));
                return $pdf->download($fileName . '.pdf');
                break;

            default:
                return back()->with('error', 'An unsupported format was chosen');
                break;
        }
    }

    /**
     * Get sub chart of accounts data for export
     *
     * @param Request $request
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function get_sub_account_chart_data(Request $request)
    {
        $perPage = $request->per_page;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;

        return CoaSub::with([
            'coa',
            'coaHasLocations.businessLocation',
            'coaHasLocations.businessLocationSite',
            'coaHasLocations.businessUnit',
            'coaSubDepartments'
        ])
            ->forBusiness(session('business.id'))
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })
            ->when($search, function (Builder $query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('gl_code', 'like', "%$search%")
                        ->orWhere('accounting_code', 'like', "%$search%");
                });
            })
            ->get();
    }
}
