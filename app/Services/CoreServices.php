<?php

namespace App\Services;

use App\BudgetApprovalHistory;
use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\Enums\ApprovalStatusEnum;
use App\User;
use DB;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View as FacadesView;
use Modules\Accounting\Entities\Budget;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaSub;
use Modules\Budgeting\Entities\BudgetApprovals;
use Modules\Budgeting\Entities\BudgetDetail;
use Modules\Budgeting\Entities\BudgetUserPermissions;
use Modules\Budgeting\Services\BudgetService;
use View;

class CoreServices
{

    public function getBusinessSites($request)
    {
        $business_id = request()->session()->get('user.business_id');
        $entities_id = $request->get('entities_id');

        // $query = BusinessEntities::where('business_id', $business_id)->Active()
        //     ->where('business_sites_id', $entities_id)
        //     ->orderBy('name', 'asc');

        $query = BusinessEntities::query()
            ->select(
                DB::raw("CONCAT(business_locations_sites.name, ' (', CONCAT(business_locations_sites.alias,' - ',bl.location_id), ')') AS name"),
                'business_locations_sites.id'
            )
            ->leftjoin('business_locations as bl', 'business_locations_sites.business_sites_id', '=', 'bl.id')
            ->where('business_locations_sites.business_id', $business_id)
            ->where('business_locations_sites.business_sites_id', $entities_id)
            ->where('business_locations_sites.is_active', '1')
            ->orderBy('bl.name', 'asc')
            ->orderBy('business_locations_sites.name', 'asc');

        $permitted_locations = auth()->user()->permitted_locations_entities();

        if ($permitted_locations != 'all') {
            $query->whereIn('id', $permitted_locations);
        }

        $entities = $query->pluck('name', 'id');

        //dynamically generate dropdown
        return View::make('budgeting::core.business_entities')
            ->with(compact('entities'))
            ->render();
    }

    //    public function getChartOfAccount($request)
    //    {
    //        $businessId = request()->session()->get('user.business_id');
    //        $entitiesId = $request->get('entities_id');
    //        $siteId = $request->get('sites_id');
    //        $unitId = $request->get('units_id');
    //        $entityType = $request->get('entity_type');
    //
    //
    //        $data = ChartOfAccount::select(DB::raw(
    //            "IF(id IS NULL OR id='', name, CONCAT(name, ' (', gl_code, ')')) AS name, id, business_id, business_entities_id, business_sites_id, business_units_id"))
    //            ->where('business_id', $businessId)
    //            ->when(!blank($entityType), function ($query) use ($entityType) {
    //                return $query->where('entity_type', $entityType);
    //            })
    ////            ->where('business_entities_id', $entitiesId)
    ////            ->where('business_sites_id', $siteId)
    ////            ->where('business_units_id', $unitId)
    //            ->pluck('name', 'id');
    //
    //
    //        //dynamically generate dropdown
    //        return View::make('budgeting::core.chart_of_account')
    //            ->with(compact('data'))
    //            ->render();
    //
    //    }

    public function getChartOfAccount($payload)
    {
        if (!blank($payload['business_entities_id'] ?? null)) {
            $payload['business_entities_id'] = BusinessLocation::where('id', $payload['business_entities_id'])->first()->alias;
        }
        if (!blank($payload['business_sites_id'] ?? null)) {
            $payload['business_sites_id'] = BusinessEntities::where('id', $payload['business_sites_id'])->first()->alias;
        }
        if (!blank($payload['business_units_id'] ?? null)) {
            $payload['business_units_id'] = BusinessUnits::where('id', $payload['business_units_id'])->first()->alias;
        }

        $query = ChartOfAccount::query()
            ->forBusiness(session('business.id'))
            ->with([
                'coaHasLocations',
                'coaHasLocations.businessEntity',
                'coaHasLocations.businessLocation',
                'coaHasLocations.businessUnit',
                'accountSubType',
                'accountDetailType',
                'currency'
            ])
            // ->where('active', 1)
            ->when(!blank($payload['business_entities_id'] ?? null), function ($query) use ($payload) {
                $query
                    ->whereHas('coaHasLocations', function ($q) use ($payload) {
                        $q->where('entity_alias', $payload['business_entities_id']);
                    });
            })
            ->when(!blank($payload['business_sites_id'] ?? null), function ($query) use ($payload) {
                $query->whereHas(
                    'coaHasLocations',
                    function ($q) use ($payload) {
                        $q->where('site_alias', $payload['business_sites_id']);
                    }
                );
            })
            ->when(!blank($payload['business_units_id'] ?? null), function ($query) use ($payload) {
                $query->whereHas(
                    'coaHasLocations',
                    function ($q) use ($payload) {
                        $q->where('unit_alias', $payload['business_units_id']);
                    }
                );
            })
            ->when(!blank($payload['group'] ?? null), function ($query) use ($payload) {
                $query->where('group', $payload['group']);
            })
            ->when(!blank($payload['account_type'] ?? null), function ($query) use ($payload) {
                $query->where('account_type', $payload['account_type']);
            })
            ->when(!blank($payload['account_subtype'] ?? null), function ($query) use ($payload) {
                $query->where('account_subtype', $payload['account_subtype']);
            })
            ->when(!blank($payload['input_search'] ?? null), function ($query) use ($payload) {

                $query
                    ->where('name', 'like', '%' . $payload['input_search'] . '%')
                    ->orWhere('gl_code', 'like', '%' . $payload['input_search'] . '%')
                    ->orWhere('accounting_code', 'like', '%' . $payload['input_search'] . '%');
            })
            //            ->orDoesntHave('coaHasLocations') // coa for all site
            ->orderBy('gl_code');

        return $query;
    }

    public static function getPermittedChartOfAccountsQuery(HttpRequest $request)
    {
        $user = User::findOrFail(auth()->user()->id);
        $permittedEntities = $user->permitted_locations();
        $permittedSites = $user->permitted_locations_entities();

        $query = ChartOfAccount::query()
            ->forBusiness()
            ->with([
                'coaHasLocations',
                'coaHasLocations.businessEntity',
                'coaHasLocations.businessLocation',
                'coaHasLocations.businessUnit',
                'accountSubtype',
                'accountDetailType',
                'currency'
            ])->when($request->filled('group'), function ($query) use ($request) {
                $query->where('group', $request->group);
            })->when($request->filled('account_type'), function ($query) use ($request) {
                $query->where('account_type', $request->account_type);
            })->when($request->filled('account_subtype'), function ($query) use ($request) {
                $query->where('account_subtype', $request->account_subtype);
            })->when($request->filled('input_search'), function ($query) use ($request) {
                $query
                    ->where('name', 'like', '%' . $request->input_search . '%')
                    ->orWhere('gl_code', 'like', '%' . $request->input_search . '%')
                    ->orWhere('accounting_code', 'like', '%' . $request->input_search . '%');
            })->when($request->filled('business_entities_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_entities_id', $request->business_entities_id);
                });
            })->when($request->filled('business_sites_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_sites_id', $request->business_sites_id);
                });
            });

        if ($permittedEntities != 'all' && is_array($permittedEntities) && count($permittedEntities)) {
            $query = $query->whereHas('coaHasLocations', function ($query) use ($permittedEntities) {
                $query->whereIn('business_entities_id', $permittedEntities);
            });
        }

        if ($permittedSites != 'all' && is_array($permittedSites) && count($permittedSites)) {
            $query = $query->whereHas('coaHasLocations', function ($query) use ($permittedSites) {
                $query->whereIn('business_sites_id', $permittedSites);
            });
        }

        return $query;
    }

    public function getBalanceCOA($request)
    {
        $coaId = $request->get('coa_id');

        $data = ChartOfAccount::where('id', $coaId)->first();

        //dynamically generate dropdown
        return $data->opening_balance ?? '0';
    }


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
            // ->where('business_sites_id', $siteId)
            ->when($siteId, function ($query) use ($siteId) {
                $query->where('business_sites_id', $siteId);
            })
            // ->where('business_units_id', $unitId)
            ->when($unitId, function ($query) use ($unitId) {
                $query->where('business_units_id', $unitId);
            })
            // ->first();
            ->get();

        $userIds = [];

        foreach ($budgetService as $service) {
            // Decode the JSON value to get an array of IDs
            $ids = json_decode($service->$approveBy, true);

            // Check if $ids is an array and merge it with $userIds
            if (is_array($ids)) {
                $userIds = array_merge($userIds, $ids);
            }
        }

        // $recipients = !blank($budgetService) ? User::whereIn('id', json_decode($budgetService ? $budgetService->$approveBy : "[]"))->pluck('id') : null;
        $recipients = !blank($userIds) ? User::whereIn('id', $userIds)->pluck('id') : null;


        //dynamically generate dropdown
        return View::make('budgeting::core.approve_by_recipients')
            ->with(compact('recipients', 'budgetOwner', 'approveBy'))
            ->render();
    }

    public function getBusinessUnits($request)
    {
        $business_id = request()->session()->get('user.business_id');
        $sites_id = $request->get('sites_id');
        $formType = $request->get('form_type') ?? '';

        $query = BusinessUnits::where('business_sites_id', $sites_id)->orderBy('unit_school_type', 'asc')->Active();
        $permitted_locations = auth()->user()->permitted_locations_units();
        if ($permitted_locations != 'all') {
            $query->whereIn('id', $permitted_locations);
        }

        $units = $query->get()->pluck('name', 'id');

        //dynamically generate dropdown
        return View::make('budgeting::core.business_units' . $formType)
            ->with(compact('units'))
            ->render();
    }

    public function getSplitBusinessUnits($request)
    {
        $business_id = request()->session()->get('user.business_id');
        $month = $request->get('financial_month') ?? null;
        $year = $request->get('financial_year') ?? null;
        $coa_id = $request->get('coaId');
        $sites_id = $request->get('sites_id');
        $entities_id = $request->get('entities_id');
        $units_id = $request->get('units_id') ?? null;
        $formType = $request->get('form_type') ?? '';

        $unitWithBudget = BudgetDetail::query()
            ->select(
                'budget_details.business_entities_id',
                'budget_details.business_sites_id',
                'budget_details.business_units_id',
                'budget_details.financial_year',
                'budget_details.financial_month',
                'budget_details.chart_of_account_id',
                'budget_details.coa_sub_id'
            )
            ->leftjoin('business_units as bu', 'budget_details.business_units_id', 'bu.id')
            ->distinct()
            ->where('budget_details.business_entities_id', $entities_id)
            ->where('budget_details.business_sites_id', $sites_id)
            // ->where('financial_month', $month)
            ->where('budget_details.financial_year', $year)
            ->where('budget_details.status_id', ApprovalStatusEnum::APPROVED)
            ->when($units_id, function ($query) use ($units_id) {
                $query->where('budget_details.business_units_id', $units_id);
            })
            ->when($coa_id, function ($query) use ($coa_id) {
                $query->where('budget_details.chart_of_account_id', $coa_id);
            })
            ->orderBy('bu.unit_school_type', 'asc')
            ->with(['businessUnit:id,name,share_rate', 'chartOfAccount:id,name'])
            ->get();

        $coaAll = [];
        $coaSubAll = [];
        $unitWithBudget = collect($unitWithBudget)->map(function ($item) use (&$coaAll, &$coaSubAll) {
            $coa = json_decode($item->chartOfAccount, true);
            $coaArray = [
                'id' => $coa['id'],
                'name' => $coa['name'],
            ];
            $coaAll[] = $coaArray;
            $coaBudget =  collect([$coaArray])->pluck('name', 'id')->toArray();
            $coaSub = CoaSub::select(['id', 'name'])
                ->where('coa_id', $coaArray['id'])
                ->where('is_active', 1)
                ->first();
            $coaSubAll[] = $coaSub;

            return [
                'id' => $item->businessUnit['id'] ?? null,
                'name' => $item->businessUnit['name'] ?? null,
                'share_rate' => optional($item->businessUnit)->share_rate,
                'coa_id' => $coaArray['id'] ?? null,
                'coa_sub_id' => $coaSub['id'] ?? null,
                'budgets' =>  $coaBudget,
            ];
        })->toArray();

        $unitsPerSite = BusinessUnits::where('business_sites_id', $sites_id)
            ->select(['id', 'name', 'share_rate'])
            ->Active()
            ->orderBy('unit_school_type', 'asc')
            ->get();

        $unitsPerSite = count($unitWithBudget) > 0 ? collect($unitsPerSite)->map(function ($unit)  use ($unitWithBudget) {
            $newItem = null;
            collect($unitWithBudget)->each(function ($item) use ($unit, &$newItem) {
                if ($item['id'] == $unit['id']) {
                    $newItem = ['id' => $unit['id'], 'name' => $unit['name'], 'share_rate' => (number_format(optional($unit)->share_rate * 100, 2)) . '%', 'share_rate_orig' => optional($unit)->share_rate, 'coa_id' => $item['coa_id'], 'coa_sub_id' => $item['coa_sub_id']];
                }
                if (blank($newItem)) {
                    $newItem = ['id' => $unit['id'], 'name' => $unit['name'], 'share_rate' => (number_format(optional($unit)->share_rate * 100, 2)) . '%', 'share_rate_orig' => optional($unit)->share_rate, 'coa_id' => null, 'coa_sub_id' => null];
                }
            });
            return $newItem;
        })->toArray() : [];

        $queryUnit = BusinessUnits::query()->select('name', 'id', 'unit_school_type')->where('business_sites_id', $sites_id)->orderBy('unit_school_type', 'asc')->Active()->get();
        $units = $queryUnit->pluck('name', 'id');

        $coaAllSite = collect($coaAll)->pluck('name', 'id')->toArray();
        $coaSubAllSite = collect($coaSubAll)->pluck('name', 'id')->toArray();

        return View::make('budgeting::core.business_units' . $formType)
            ->with(compact('units', 'unitWithBudget',  'coaAllSite', 'coaSubAllSite', 'unitsPerSite', 'coaAll', 'coaSubAll'))
            ->render();
    }

    public function getSplitBillUnits(HttpRequest $request)
    {
        $request->validate([
            'entities_id' => 'required',
            'sites_id' => 'required',
            'units_id' => 'nullable',
            'financial_year' => 'required',
            'financial_month' => 'nullable',
            'form_type' => 'nullable',
            'coa_id' => 'nullable',
            'coa_sub_id' => 'nullable',
        ]);

        $business_id = request()->session()->get('user.business_id');

        $budgetDetails = BudgetDetail::query()
            ->with(['businessUnit', 'chartOfAccount'])
            ->select(
                'budget_details.business_entities_id',
                'budget_details.business_sites_id',
                'budget_details.business_units_id',
                'budget_details.financial_year',
                'budget_details.financial_month',
                'budget_details.chart_of_account_id',
                'budget_details.coa_sub_id'
            )
            ->leftjoin('business_units as bu', 'budget_details.business_units_id', 'bu.id')
            ->where('budget_details.business_entities_id', $request->entities_id)
            ->where('budget_details.business_sites_id', $request->sites_id)
            ->when($request->filled('units_id'), function ($query) use ($request) {
                $query->where('budget_details.business_units_id', $request->units_id);
            })
            ->where('budget_details.financial_year', $request->financial_year)
            ->when($request->filled('financial_month'), function ($query) use ($request) {
                $query->where('budget_details.financial_month', $request->financial_month);
            })
            ->where('budget_details.status_id', ApprovalStatusEnum::APPROVED)
            ->when($request->filled('coa_id'), function ($query) use ($request) {
                $query->where('budget_details.chart_of_account_id', $request->coa_id);
            })
            ->when($request->filled('coa_sub_id'), function ($query) use ($request) {
                $query->where('budget_details.coa_sub_id', $request->coa_sub_id);
            })
            ->orderBy('bu.unit_school_type', 'asc')
            ->distinct()
            ->get();

        $coaAll = [];
        $coaSubAll = [];

        $unitFromBudgets = collect($budgetDetails)->map(function ($item) use (&$coaAll, &$coaSubAll, $request) {
            $coa = json_decode($item->chartOfAccount, true);

            $coaArray = [
                'id' => $coa['id'],
                'name' => $coa['name']
            ];

            $coaAll[] = $coaArray;
            $coaBudget =  collect([$coaArray])->pluck('name', 'id')->toArray();
            $coaSub = null;

            if ($request->filled('coa_sub_id')) {
                $coaSub = CoaSub::select(['id', 'name'])
                    ->where('coa_id', $coaArray['id'])
                    ->where('is_active', 1)
                    ->where('id', $request->coa_sub_id)
                    ->first();
            }

            if ($coaSub) {
                $coaSubAll[] = $coaSub;
            }

            return [
                'id' => $item->businessUnit['id'] ?? null,
                'name' => $item->businessUnit['name'] ?? null,
                'share_rate' => optional($item->businessUnit)->share_rate,
                'coa_id' => $coaArray['id'] ?? null,
                'coa_sub_id' => $coaSub['id'] ?? null,
                'budgets' =>  $coaBudget,
            ];
        })->toArray();

        $unitsPerSite = BusinessUnits::where('business_sites_id', $request->sites_id)
            ->select(['id', 'name', 'share_rate'])
            ->orderBy('unit_school_type', 'asc')
            ->active()
            ->get();

        $unitsPerSite = count($unitFromBudgets) > 0 ? collect($unitsPerSite)->map(function ($unit)  use ($unitFromBudgets) {
            $newItem = null;

            collect($unitFromBudgets)->each(function ($unitFromBudget) use ($unit, &$newItem) {
                if ($unitFromBudget['id'] == $unit['id']) {
                    $newItem = [
                        'id' => $unit['id'],
                        'name' => $unit['name'],
                        'share_rate' => (number_format(optional($unit)->share_rate * 100, 2)) . '%',
                        'share_rate_orig' => optional($unit)->share_rate,
                        'coa_id' => $unitFromBudget['coa_id'],
                        'coa_sub_id' => $unitFromBudget['coa_sub_id']
                    ];
                }
            });

            if (blank($newItem)) {
                $newItem = [
                    'id' => $unit['id'],
                    'name' => $unit['name'],
                    'share_rate' => (number_format(optional($unit)->share_rate * 100, 2)) . '%',
                    'share_rate_orig' => optional($unit)->share_rate,
                    'coa_id' => null,
                    'coa_sub_id' => null
                ];
            }

            return $newItem;
        })->toArray() : [];

        $coaAllSite = collect($coaAll)
            ->filter(function ($item) {
                return !empty($item);
            })
            ->pluck('name', 'id')
            ->toArray();

        $coaSubAllSite = collect($coaSubAll)
            ->filter(function ($item) {
                return !empty($item);
            })
            ->pluck('name', 'id')
            ->toArray();

        return FacadesView::make('budgeting::core.business_units_split_bill')
            ->with(compact('budgetDetails',  'coaAllSite', 'coaSubAllSite', 'unitsPerSite', 'coaAll', 'coaSubAll'))
            ->render();
    }

    public  function getCoaSubFresh($request)
    {
        $payload = $request->all();
        $query = CoaSub::query()
            ->where('business_entities_id', $payload['business_entities_id'] ?? null)
            ->where('business_units_id', $payload['business_units_id'] ?? null)
            ->where('business_sites_id', $payload['business_sites_id'] ?? null)
            ->where('coa_id', $payload['coa_id'])
            ->get();

        $coaSubs = $query->pluck('name', 'id');
        // return View::make('budgeting::core.coa_subs' . $formType)
        return View::make('budgeting::core.coa_subs')
            ->with(compact('coaSubs'))
            ->render();
    }


    public function getCoaSubs($request)
    {
        $business_id = request()->session()->get('user.business_id');
        $coaId = $request->get('coa_id');
        $unitId = $request->get('business_units_id') ?? null;
        $entityId = $request->get('business_entities_id');
        $siteId = $request->get('business_sites_id');
        $year = $request->get('financial_year');
        $month = $request->get('financial_month');
        $type = $request->get('type');
        $category = $request->get('category');
        $formType = $request->get('form_type') ?? '';

        if ($type == 'budget_request') {
            if (blank($coaId)) {
                return [];
            }
            // $budget = Budget::query()
            //     ->where('financial_year', Carbon::now()->year)
            //     ->where('business_entities_id', $entityId)
            //     ->where('business_sites_id', $siteId)
            //     ->where('business_units_id', $unitId)
            //     ->where('chart_of_account_id', $coaId)
            //     ->doesntHave('budgetDetails.budgetApprovalHistory')
            //     ->with([
            //         'budgetDetails' => function ($query) {
            //             $query->where('status_id', ApprovalStatusEnum::APPROVED);
            //         }
            //     ])
            //     ->first();
            // $coaSubIds = collect($budget->budgetDetails ?? [])->pluck('coa_sub_id')->toArray();

            $budget = BudgetApprovalHistory::withTrashed()
                // ->where('year', Carbon::now()->year)
                // ->where('month', Carbon::now()->month)
                ->where('year', $year)
                //to be comment 20240809
                // ->where('month', $month)
                ->where('business_entities_id', $entityId)
                ->where('business_sites_id', $siteId)
                // ->where('business_units_id', $unitId)
                ->when($unitId, function ($query) use ($unitId) {
                    $query->where('business_units_id', $unitId);
                })
                ->where('coa_id', $coaId)
                ->where('category_id', $category)
                ->where('approval_by_budget_controller', (int) ApprovalStatusEnum::APPROVED)
                ->orderBy('created_at', 'desc')
                ->get();
            $coaSubIds = collect($budget ?? [])->pluck('coa_sub_id')->toArray();

            // $query = CoaSub::query()->where('id', $coaSubIds);
            // $params = [
            //     ['id', '=', $coaSubIds],
            //     ['categories_id', '=', $category]
            // ];
            // $query = CoaSub::query()->where($params);

            $query = count($coaSubIds) == 0 ? [] : CoaSub::query()
                ->when($coaSubIds, fn($query) => $query->whereIn('id', $coaSubIds))
                // ->when($category, fn ($query) => $query->where('categories_id', $category)) // this condition to be discuss because redundant
                ->get();
            // return response()->json(['data' => $coaSubIds]);
            // return response()->json(['data' => $query]);
            // return response()->json(['res' => $request->all()]);
        } elseif ($type == 'budget') {
            if (blank($coaId)) {
                return [];
            }

            $props = $request->all();
            $params = [
                ['coa_id', '=', $props['coa_id']],
                ['business_entities_id', '=', $props['business_entities_id']],
                ['business_sites_id', '=', $props['business_sites_id']],
                // ['business_units_id', '=', $props['business_units_id']],
            ];

            // $query = CoaSub::query('coa_id', 'business_entities_id', 'business_sites_id', 'business_units_id')
            $query = CoaSub::select('id', 'name', 'business_entities_id', 'business_sites_id')
                // ->where('coa_id', $coaId)
                ->where($params)
                ->when($props['business_units_id'], function ($query) use ($props) {
                    $query->addSelect('business_units_id')
                        ->where('business_units_id', $props['business_units_id'])
                        ->groupBy('business_units_id');
                })
                ->where('is_active', 1)
                ->distinct()
                ->groupBy('coa_id', 'business_entities_id', 'business_sites_id')
                ->get();
            // return response()->json(['query' => $query]);
        } else {
            $query = CoaSub::query()
                ->where('business_entities_id', $entityId ?? null)
                ->where('business_units_id', $unitId ?? null)
                ->where('business_sites_id', $siteId ?? null)
                ->where('coa_id', $coaId);
        }


        $coaSubs = $query->pluck('name', 'id');

        //dynamically generate dropdown
        return View::make('budgeting::core.coa_subs' . $formType)
            ->with(compact('coaSubs'))
            ->render();
    }

    /**
     * Return list of locations for a business
     *
     * @param int $business_id
     * @param bool $show_all = false
     * @param bool $append_id
     * @return Collection
     */
    public function entitiesForDropdown($business_id, $show_all = false, $append_id = true): Collection
    {
        $query = BusinessLocation::where('business_id', $business_id)->Active();
        if ($append_id) {
            $query->select(
                DB::raw("IF(location_id IS NULL OR location_id='', name, CONCAT(name, ' (', location_id, ')')) AS name"),
                'id'
            );
        }
        $result = $query->get();
        $locations = $result->pluck('name', 'id');
        if ($show_all) {
            $locations->prepend(__('report.all_locations'), 'access_all_locations');
        }
        return $locations;
    }

    /**
     * Return list of locations for a business
     *
     * @param int $business_id
     * @param bool $show_all = false
     * @param bool $append_id
     * @return Collection
     */
    public function sitesForDropdown($business_id, $show_all = false, $append_id = true): Collection
    {
        $query = BusinessEntities::where('business_id', $business_id)->Active();
        if ($append_id) {
            $query->select(
                DB::raw("IF(business_sites_id IS NULL OR business_sites_id='', name, CONCAT(name, ' (', alias, ')')) AS name"),
                'id'
            );
        }
        $result = $query->get();
        $locations = $result->pluck('name', 'id');
        if ($show_all) {
            $locations->prepend(__('report.all_locations'), 'access_all_locations_entities');
        }
        return $locations;
    }

    public function getIdentityDefault($businessId, $dropDownBusinessEntities, $dropDownBusinessSites, $dropDownBusinessUnits)
    {
        return BusinessLocation::where('business_id', $businessId)
            ->whereIn('id', collect($dropDownBusinessEntities)->keys()->toArray())
            ->select(['id', 'name'])
            ->with(['businessEntities:id,business_sites_id,name', 'businessEntities.businessUnits:id,business_sites_id,name'])
            ->whereHas('businessEntities', function ($query) use ($dropDownBusinessUnits, $dropDownBusinessSites) {
                return $query->whereIn('id', collect($dropDownBusinessSites)->keys()->toArray())->whereHas('businessUnits', function ($query) use ($dropDownBusinessUnits) {
                    $query->whereIn('id', collect($dropDownBusinessUnits)->keys()->toArray());
                });
            })->first();
    }

    /**
     * Return list of locations for a business
     *
     * @param int $business_id
     * @param bool $show_all = false
     * @param bool $append_id
     * @return Collection
     */
    public function unitsForDropdown(int $business_id, bool $show_all = false, bool $append_id = true): Collection
    {
        $query = BusinessUnits::where('business_id', $business_id);
        if ($append_id) {
            $query->select(
                DB::raw("IF(business_units_id IS NULL OR business_units_id='', name, CONCAT(name, ' (', alias, ')')) AS name"),
                'id',
            );
        }
        $result = $query->get();
        $locations = $result->pluck('name', 'id');
        if ($show_all) {
            $locations->prepend(__('report.all_locations'), '');
        }
        return $locations;
    }


    public function getEntitiesSitesUnitsDefault($business_id): array
    {
        try {
            // -- default entities
            $business_locations = BusinessLocation::forDropdown($business_id, false, true);
            $business_locations = $business_locations['locations'];
            // -- end default entities

            // -- default sites
            $businessSites = BusinessEntities::forDropdown($business_id, false, true);
            $business_sites = $businessSites['locations'];
            // -- end default sites

            // -- default units
            $businessUnits = BusinessUnits::forDropdown($business_id, false, true);
            $business_units = $businessUnits['locations'];
            // -- end default units

            $default_location = null;
            foreach ($business_locations as $id => $name) {
                $default_location = BusinessLocation::findOrFail($id);
                break;
            }

            $default_site = null;
            foreach ($business_sites as $id => $name) {
                $default_site = BusinessEntities::findOrFail($id);
                break;
            }

            $default_unit = null;
            foreach ($business_units as $id => $name) {
                $default_unit = BusinessUnits::findOrFail($id);
                break;
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }

        return [
            'business_entities' => $business_locations,
            'default_business_entities' => $default_location,
            'business_sites' => $business_sites,
            'default_business_sites' => $default_site,
            'business_units' => $business_units,
            'default_business_units' => $default_unit,
        ];
    }
}
