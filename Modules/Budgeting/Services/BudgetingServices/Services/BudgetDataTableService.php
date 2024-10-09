<?php

namespace Modules\Budgeting\Services\BudgetingServices\Services;

use App\Enums\ApprovalStatusEnum;
use App\Enums\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Modules\Essentials\Entities\Document;
use function action;
use function auth;
use function datatables;

class BudgetDataTableService
{

    public function __construct()
    {
        //
    }

    public function dashboardDatatable($query): JsonResponse
    {
        return datatables()
            ->eloquent($query)
            ->editColumn('expense', function ($row) {
                return view('budgeting::partials.datatables.dashboard.index', compact('row'));
            })
            ->editColumn('budget', function ($row) {
                return view('budgeting::partials.datatables.dashboard.fyBudget', compact('row'));
            })
            ->editColumn('budget_request', function ($row) {
                // return view('budgeting::partials.datatables.dashboard.index', compact('row'));
                return number_format($row->budget_request_summary, 2);
            })
            ->editColumn('budget_left_over', function ($row) {
                //return view('budgeting::partials.datatables.dashboard.index', compact('row'));
                return number_format($row->sum_month - $row->budget_request_summary, 2);
            })
            ->editColumn('budget_actual', function ($row) {
                return view('budgeting::partials.datatables.dashboard.fyBudgetActual', compact('row'));
            })->rawColumns(['expense', 'budget', 'budget_request', 'budget_left_over', 'budget_actual'])
            ->toJson();
    }

    public function owner($query)
    {

        $locationPermitted = auth()->user()->permitted_locations();
        $entitiesPermitted = auth()->user()->permitted_locations_entities();
        $unitsPermitted = auth()->user()->permitted_locations_units();

        // if ($locationPermitted != 'all' && auth()->user()->can('budgeting.approval_as_owner')) {
        if ($locationPermitted != 'all') {
            $query->where(function (Builder $query) use ($locationPermitted) {
                $query->whereIn('budget_requests.business_entities_id', $locationPermitted);
            });
        }

        // if ($entitiesPermitted != 'all' && auth()->user()->can('budgeting.approval_as_owner')) {
        if ($entitiesPermitted != 'all') {
            $query->where(function (Builder $query) use ($entitiesPermitted) {
                $query->whereIn('budget_requests.business_sites_id', $entitiesPermitted);
            });
        }

        // if ($unitsPermitted != 'all' && auth()->user()->can('budgeting.approval_as_creator')) {
        if ($unitsPermitted != 'all') {
            $query->where(function (Builder $query) use ($unitsPermitted) {
                $query->whereIn('budget_requests.business_units_id', $unitsPermitted);
                $query->orWhere('budget_requests.business_units_id', null);
            });
        }

        if (auth()->user()->hasAnyPermission(['budgeting.view_only_self'])) {
            $userId = auth()->user()->id;
            $categoryId = auth()->user()->essentials_department_id;
            $query->orWhere(function (Builder $query) use ($userId, $categoryId) {
                $query->orWhere('budget_requests.created_by', $userId);
                // $query->where('budget_requests.category_id', $categoryId);
            });
        }

        return datatables()->eloquent($query)
            ->addColumn('cb', function ($row) {
                return $row->id;
            })
            ->addColumn('action', function ($row) {
                return view('budgeting::partials.datatables.actions', compact('row'))
                    ->render();
            })
            ->editColumn('budget_no', function ($row) {
                $action = view('budgeting::partials.datatables.actions', compact('row'))
                    ->render();
                return $action . '<a data-href="' . action([BudgetingController::class, 'showDetails'], ['id' => $row->id]) . '" class="show_detail_budget cursor-pointer" data-orig-value="' . '">
                                    ' . $row->budget_no . '
                            </a>
                        ';
            })
            ->editColumn('status', function ($row) {
                $status = collect($row->transactions)->pluck('payment_status')->unique();
                if ($row->tax_rate_id ?? false) {
                    if (collect($status)->contains(PaymentStatusEnum::PARTIAL)) {
                        $name = PaymentStatusEnum::PARTIAL;
                    } else if (collect($status)->contains(PaymentStatusEnum::DOE) && collect($status)->contains(PaymentStatusEnum::PAID)) {
                        $name = PaymentStatusEnum::PARTIAL;
                    } else if (collect($status)->contains(PaymentStatusEnum::DOE)) {
                        $name = PaymentStatusEnum::DOE;
                    } else {
                        $name = PaymentStatusEnum::PAID;
                    }
                } else {
                    $name = PaymentStatusEnum::WAITING;
                }

                return (string) view('sell.partials.payment_status', ['payment_status' => $name, 'id' => $row->id, 'type' => 'budget', 'className' => 'edit_budget_status cursor-pointer']);
            })
            ->editColumn('approval_creator', function ($row) {
                if (auth()->user()->can('budgeting.approval_as_creator')) {
                    return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalCreator'], ['id' => $row->id]) . '" class="edit_budget_status_creator cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_creator . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
                                    ' . $row->approval_name_creator . '
                                </span>
                            </a>
                        ';
                }
                return '<span class="label" style="background-color:' . $row->approval_color_creator . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
                                    ' . $row->approval_name_creator . '
                                </span>';
            })
            ->editColumn('approval_owner', function ($row) {
                if (auth()->user()->can('budgeting.approval_as_owner')) {
                    return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalOwner'], ['id' => $row->id]) . '" class="edit_budget_status_owner cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_owner . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
                                    ' . $row->approval_name_owner . '
                                </span>
                            </a>
                        ';
                }
                return ' <span class="label" style="background-color:' . $row->approval_color_owner . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
                                    ' . $row->approval_name_owner . '
                                </span>';
            })
            ->editColumn('approval_controller', function ($row) {
                if (auth()->user()->can('budgeting.approval_as_controller')) {
                    return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalController'], ['id' => $row->id]) . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_controller . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
                                    ' . $row->approval_name_controller . '
                                </span>
                            </a>
                        ';
                }
                return '<span class="label" style="background-color:' . $row->approval_color_controller . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
                                    ' . $row->approval_name_controller . '
                                </span>';
            })
            ->editColumn(
                'amount',
                '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
            )
            ->editColumn(
                'date',
                '{{@format_datetime($date)}}'
            )->editColumn('reported_document', function ($row) {

                // return '<a data-href="'
                //     . action([BudgetingController::class, 'uploadAttachments'], ['id' => $row->id ?? 0])
                //     . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="'
                //     . $row->status . '" data-status-name="' . $row->status . '">
                //                 <span class="label" style="background-color:'
                //     . $row->approval_color_controller . ';"  title="' . "" . '" >
                //     ' . (blank($row->attachments) ?  "Waiting upload" : "Uploaded") . '
                //                 </span>
                //             </a>
                //         ';

                if (blank($row->attachments ?? [])) {
                    return '<a data-href="'
                        . action([BudgetingController::class, 'uploadAttachments'], ['id' => $row->id ?? 0])
                        . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="'
                        . $row->status . '" data-status-name="' . $row->status . '">
                                <span id="waiting_upload" class="label" style="background-color:'
                        . $row->approval_color_controller . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em"  title="' . "" . '" >
                                    ' . (blank($row->attachments) ?  "Waiting upload" : "Uploaded") . '
                                </span>
                            </a>
                        ';
                } else {
                    // if ($row->status_fta_id == 'c245a1b8-649b-4b31-9049-daa8378fda99') {
                    if (optional($row->ftaStatuses)->name == 'Incomplete') {
                        return '<a data-href="'
                            . action([BudgetingController::class, 'uploadAttachments'], ['id' => $row->id ?? 0])
                            . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="'
                            . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_controller . ';font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em"  title="' . "" . '" >Incomplete</span>
                            </a>
                        ';
                    } else {
                        return '<span style ="font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" title="' . "" . '">' . 'Uploaded' . '<span>';
                    }
                }
            })
            // ->filterColumn('budget_types.name', function ($query, $keyword) {
            //     $query->whereRaw('LOWER(budget_types.name) LIKE ?', ["%{$keyword}%"]);
            // })
            ->rawColumns(['action', 'budget_no',  'amount', 'reported_document', 'date', 'status', 'approval_creator', 'approval_owner', 'approval_controller'])
            ->make(true);
    }

    public function ownerBudgetPlan($query)
    {
        $entitiesPermitted = auth()->user()->permitted_locations_entities();
        $unitsPermitted = auth()->user()->permitted_locations_units();

        if ($entitiesPermitted != 'all' && auth()->user()->can('budgeting.approval_as_owner')) {
            $query->where(function (Builder $query) use ($entitiesPermitted) {
                $query->whereIn('budget_details.business_sites_id', $entitiesPermitted);
            });
        }

        if ($unitsPermitted != 'all' && auth()->user()->can('budgeting.approval_as_creator')) {
            $query->where(function (Builder $query) use ($unitsPermitted) {
                $query->whereIn('budget_details.business_units_id', $unitsPermitted);
            });
        }

        if (auth()->user()->hasAnyPermission(['budgeting.view_only_self'])) {
            $userId = auth()->user()->id;
            $categoryId = auth()->user()->essentials_department_id;
            $query->where(function (Builder $query) use ($userId, $categoryId) {
                // $query->where('budgets.created_by', $user_id);
                // $query->where('bah.created_by', $userId);
                $query->where('cat.id', $categoryId);
            });
        }

        return datatables()->eloquent($query)
            ->orderColumn('expense', function ($query, $order) {
                $query->orderBy('ec.name', $order);
            })
            ->filterColumn('expense', function ($query, $keyword) {
                $query->where(function ($query) use ($keyword) {
                    $query->where('ec.name', 'like', "%{$keyword}%")
                        ->orWhere('ec.code', 'like', "%{$keyword}%")
                        ->orWhereRaw('CONCAT(IFNULL(ec.code,""), " - ", IFNULL(ec.name,"")) like ?', ["%{$keyword}%"]);
                });
            })
            ->editColumn('status_controller', function ($row) {
                if (auth()->user()->can('budgeting.approval_as_owner') || auth()->user()->can('budgeting.approval_as_controller')) {
                    if ($row->status_controller == ApprovalStatusEnum::REJECTED) {
                        return '<span class="label" style="background-color:' . $row->status_color . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 100%; display: inline-block; text-align: center; border-radius: 1.5em" >
                        ' . $row->status_name . '
                    </span>';
                    } else {
                        return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalBudgetControllerPlanList'], ['id' => $row->id]) . '" class="edit_budget_status cursor-pointer" data-orig-value="' . $row->status_name . '" data-status-name="' . $row->status_name . '">
                                <span class="label" style="background-color:' . $row->status_color . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 100%; display: inline-block; text-align: center; border-radius: 1.5em" >
                                    ' . $row->status_name . '
                                </span>
                            </a>
                        ';
                    }
                }
                return '<span class="label" style="background-color:' . $row->status_color . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 100%; display: inline-block; text-align: center" >
                                    ' . $row->status_name . '
                                </span>';
            })
            ->editColumn('edit_right', function ($row) {
                if (auth()->user()->can('budgeting.approval_as_creator') && $row->status == 1) {
                    return '<button class="btn btn-sm btn-primary edit-btn" style="width:100%" data-id="$row.id" id="edit-btn" >Edit</button>';
                }
            })
            ->editColumn(
                'amount',
                '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
            )
            ->editColumn(
                'total',
                '<span class="amount" data-orig-value="{{$total}}">@format_currency($total)</span>'
            )
            ->filterColumn('entities_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(bl.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('site_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(bls.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('unit_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(bu.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('coa_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(coa.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('coa_sub_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(coa_subs.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('status', function ($query, $keyword) {
                $query->whereRaw('LOWER(bah.status_controller) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('status_controller', function ($query, $keyword) {
                $query->whereRaw('LOWER(bah.approval_by_budget_controller) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('financial_year', function ($query, $keyword) {
                $query->whereRaw('LOWER(budget_details.financial_year) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('financial_month', function ($query, $keyword) {
                $query->whereRaw('LOWER(budget_details.financial_month) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('amount', function ($query, $keyword) {
                $query->whereRaw('LOWER(budget_details.amount) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('note', function ($query, $keyword) {
                $query->whereRaw('LOWER(budget_details.note) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('approval_status_color', function ($query, $keyword) {
                $query->whereRaw('LOWER(bas.color) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('approval_status_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(bas.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('department', function ($query, $keyword) {
                $query->whereRaw('LOWER(cat.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->rawColumns(['status', 'amount', 'total', 'status_name', 'status_color', 'status_controller', 'edit_right', 'action'])
            ->make(true);
    }
}
