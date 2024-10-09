<?php

namespace Modules\Accounting\Http\Controllers;

use App\BusinessEntities;
use App\BusinessUnits;
use App\Services\CoreServices;
use App\Utils\ModuleUtil;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Validator;
use Modules\Accounting\Entities\AccountingAccountType;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaSub;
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
                ->select(['coa_subs.*'])
                ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'coa_subs.coa_id')
                ->where('coa_subs.business_id', $business_id)
                ->with(['coa', 'coaHasLocations', 'coaHasLocations.businessLocation', 'coaHasLocations.businessLocationSite', 'coaSubDepartments'])
                ->when(!empty($payload['coa_id']), function ($query) use ($payload) {
                    $query->where('coa_subs.coa_id', $payload['coa_id']);
                })->when(!empty($payload['business_entities_id']), function ($query) use ($payload) {
                    $query->whereHas('coaHasLocations', function ($query) use ($payload) {
                        $query->where('business_entities_id', $payload['business_entities_id']);
                    });
                })->when(!empty($payload['business_sites_id']), function ($query) use ($payload) {
                    $query->whereHas('coaHasLocations', function ($query) use ($payload) {
                        $query->where('business_sites_id', $payload['business_sites_id']);
                    });
                })->when(!empty($payload['business_units_id']), function ($query) use ($payload) {
                    $query->whereHas('coaHasLocations', function ($query) use ($payload) {
                        $query->where('business_units_id', $payload['business_units_id']);
                    });
                })->when(!empty($payload['entity_type']), function ($query) use ($payload) {
                    $query->whereHas('coaHasLocations', function ($query) use ($payload) {
                        $query->whereHas('businessLocation', function ($query) use ($payload) {
                            $query->where('entity_type', $payload['entity_type']);
                        });
                    });
                });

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
        $businessEntities = BusinessLocation::forDropdown($businessId) ?? [];
        $businessSites = BusinessEntities::forDropdown(business_id: $businessId, check_permission: true) ?? [];
        $businessUnits = BusinessUnits::forDropdown(business_id: $businessId, check_permission: true) ?? [];
        $businessIdentityDefault = (new CoreServices())->getIdentityDefault(session('business.id'), $businessEntities, $businessSites, $businessUnits);

        $defaultEntity = $businessIdentityDefault?->id;
        $defaultSite = collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null;
        $businessUnits = BusinessUnits::where('business_sites_id', $defaultSite)->Active()->pluck('name', 'id');
        $businessSites = BusinessEntities::where('business_sites_id', $defaultEntity)->Active()->pluck('name', 'id');
        $addBusinessEntities = collect(BusinessLocation::forDropdown($businessId, false))->toArray();
        $addBusinessSites = BusinessEntities::siteByEntities($defaultEntity);
        $addBusinessUnits = BusinessUnits::unitBysites($defaultSite);

        return view('accounting::coa_subs.show-all')
            ->with(compact('coa', 'businessIdentityDefault', 'businessEntities', 'businessSites', 'businessUnits', 'addBusinessEntities', 'addBusinessSites', 'addBusinessUnits'));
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
            'add_business_entities_id',
            'add_business_sites_id',
            'add_business_units_id',
            'coa_id',
            'entity_type',
            'description',
            'is_master',
            // 'is_active',
            'name'
        );
        $rules = [
            'add_business_entities_id' => 'string|required',
            'add_business_sites_id' => 'string|nullable',
            'add_business_units_id' => 'string|nullable',
            'coa_id' => 'string|required',
            'is_master' => 'string|nullable',
            // 'is_active' => 'string|nullable',
            'description' => 'string|nullable',
            'name' => 'string|required'
        ];


        try {
            DB::beginTransaction();
            $payload = \Validator::make($payload, $rules)->validate();
            $payload['business_id'] = $business_id;
            $data = [
                'business_id' => $payload['business_id'],
                'business_entities_id' => $payload['add_business_entities_id'],
                'business_sites_id' => $payload['add_business_sites_id'],
                'business_units_id' => $payload['add_business_units_id'],
                'coa_id' => $payload['coa_id'],
                'is_master' => $payload['is_master'],
                'description' => $payload['description'],
                'name' => $payload['name'],
            ];
            $coa = ChartOfAccount::find($payload['coa_id']);
            if (blank($coa)) {
                throw new \Exception('COA not found');
            }
            $check = CoaSub::query()
                ->where('business_entities_id', $data['business_entities_id'])
                ->where('business_sites_id', $data['business_sites_id'])
                ->where('business_units_id', $data['business_units_id'])
                ->where('coa_id', $data['coa_id'])
                ->first();
            if (!empty($check)) {
                throw new \Exception('Sub chart of account already exist');
            }

            CoaSub::create($data);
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
            $businessEntities = collect(BusinessLocation::forDropdown($business_id, false))->toArray();
            // $$businessSites = BusinessEntities::forDropdown($business_id, false);
            // $businessUnits = BusinessUnits::forDropdown($business_id, false);

            $coaSub = CoaSub::where('id', $id)->with(['coa', 'businessLocation', 'businessSite', 'businessUnit'])->first();
            $businessSites = BusinessEntities::siteByEntities($coaSub->business_entities_id);
            $businessUnits = BusinessUnits::unitBysites($coaSub->business_sites_id);
            return view('accounting::coa_subs.edit')->with(compact('coaSub', 'businessEntities', 'businessSites', 'businessUnits'));
        }
    }


    public function update(Request $request, $id)
    {
        $business_id = $request->session()->get('user.business_id');
        $payload = $request->only(
            'edit_business_entities_id',
            'edit_business_sites_id',
            'edit_business_units_id',
            // 'coa',
            // 'entity_type',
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
                'edit_business_entities_id' => 'string|required',
                'edit_business_sites_id' => 'string|required',
                'edit_business_units_id' => 'string|nullable',
                'name' => 'string|required',
                'description' => 'string|nullable',
                'is_master' => 'bool|required',
                'is_active' => 'bool|required'
            ])->validate();
            $data = [
                'business_entities_id' => $payload['edit_business_entities_id'],
                'business_sites_id' => $payload['edit_business_sites_id'],
                'business_units_id' => $payload['edit_business_units_id'],
                'name' => $payload['name'],
                'description' => $payload['description'],
                'is_master' => $payload['is_master'],
                'is_active' => $payload['is_active'],
            ];

            if (!blank(CoaSub::where('id', $id)->first())) {
                CoaSub::where('id', $id)->update($data);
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
                $coaTrx = BudgetDetail::query()->where('coa_sub_id', $id)->first();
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

    public static function getCoaSubFresh(Request $request)
    {
        return (new CoreServices)->getCoaSubFresh($request);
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
                $query->where('entity_type', $request->entity_type);
            })->when($request->filled('account_type'), function ($query) use ($request) {
                $query->where('account_type', $request->account_type);
            })
            ->orderBy('account_type')
            ->orderBy('name')
            ->paginate($request->size ?? 10);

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
            ->paginate($request->size ?? 10);

        return response()->json(['data' => $chartOfAccounts]);
    }
}
