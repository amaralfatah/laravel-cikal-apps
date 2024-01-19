<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatusEnum;
use App\BusinessLocation;
use App\BusinessEntities;
use App\BusinessUnits;
use App\GroupSubTax;
use App\TaxRate;
use App\Contact;
use App\Transaction;
use App\Utils\TaxUtil;
use App\Utils\ContactUtil;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Entities\ShareBillRate;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Modules\Budgeting\Services\BudgetingServices\BudgetViewDataService;
use Modules\Budgeting\Services\BudgetService;
use Yajra\DataTables\Facades\DataTables;

class PaymentController extends Controller
{
    public function index()
    {
       /* if (!auth()->user()->can('payment.view') || !auth()->user()->can('sell.payments')) {
            abort(403, 'Unauthorized action.');
        }*/

        $business_id              = request ()->session ()->get ( 'user.business_id' );
        $countPaymentDue = BudgetRequests::query()
            ->whereHas('budgetApprovals', function (Builder $query) {
                $query->where('approval_by_budget_creator', 3)
                ->where('approval_by_budget_owner', 3)
                ->where('approval_by_budget_controller', 3);
            })
            ->whereDoesntHave('transactions', function (Builder $query) {
                $query->where('payment_status', 'partial')
                ->orWhere('payment_status', 'paid');
            })
            ->where('deleted_at', null)
            ->count();

        $totalBudgetRequest = BudgetRequests::query()
            ->whereHas('budgetApprovals', function (Builder $query) {
                $query->where('approval_by_budget_creator', 3)
                ->where('approval_by_budget_owner', 3)
                ->where('approval_by_budget_controller', 3);
            })
            ->where('deleted_at', null)
            ->count();
            
        $countPaymentPaid = BudgetRequests::query()
            ->whereHas('budgetApprovals', function (Builder $query) {
                $query->where('approval_by_budget_creator', 3)
                ->where('approval_by_budget_owner', 3)
                ->where('approval_by_budget_controller', 3);
            })
            ->whereDoesntHave('transactions', function (Builder $query) {
                $query->where('payment_status', 'partial')
                ->orWhere('payment_status', 'due');
            })
            ->where('deleted_at', null)
            ->count();

        $countPaymentPartial = ($totalBudgetRequest ?? 0) - ($countPaymentPaid ?? 0) - ($countPaymentDue ?? 0);

        $business_locations = BusinessLocation::forDropdown ( $business_id, false );
		$businessSites = BusinessEntities::forDropdown($business_id, false);
        $businessUnits = BusinessUnits::forDropdown($business_id, false);

        return view('payment.index', compact('business_locations', 'businessSites', 'businessUnits', 'countPaymentDue', 'countPaymentPartial', 'countPaymentPaid'));
    }

    public function listBudgetRequest()
    {
        if (request()->ajax()) {

            // dd(request()->all());

            $query = (new BudgetService())->getDetailBudgetRequest()->with('transactions:id,ref_no,payment_status,due_date_at');
            
            $entitiesPermitted = auth()->user()->permitted_locations_entities();

            if ($entitiesPermitted != 'all' && auth()->user()->can('budgeting.approval_as_owner')) {
                $query->where(function (Builder $query) use ($entitiesPermitted) {
                    $query->whereIn('budget_requests.business_sites_id', $entitiesPermitted);
                });
            }

            if (auth()->user()->hasAnyPermission(['budgeting.view_only_self'])) {
                $user_id = auth()->user()->id;
                $query->where(function (Builder $query) use ($user_id) {
                    $query->where('budget_requests.created_by', $user_id);
                });
            }

            if (isset(request()->business_sites_id)) {
                $query->where('budget_requests.business_sites_id', request()->business_sites_id);
            }

            if (isset(request()->location_id)) {
                $query->where('budget_requests.business_entities_id', request()->location_id);
            }

            if (isset(request()->business_units_id)) {
                $query->where('budget_requests.business_units_id', request()->business_units_id);
            }

            if (isset(request()->start_date)) {
                $query->whereBetween('budget_requests.created_at', [request()->start_date.' 00:00:01', request()->end_date.' 23:59:59']);
            }

            $query->where('budget_approvals.approval_by_budget_creator', 3)->where('budget_approvals.approval_by_budget_owner', 3)->where('budget_approvals.approval_by_budget_controller', 3);

            return datatables()->eloquent($query)
                /*->addColumn('action', function ($row) {
                    $html = '<div class="btn-group">
                    <button class="btn btn-warning dropdown-toggle btn-xs" type="button" data-toggle="dropdown" aria-expanded="false">
                        ' . __("messages.action") . '
                        <span class="caret"></span>
                        <span class="sr-only">
                            ' . __("messages.action") . '
                        </span>
                    </button>';

        $html .= '<ul class="dropdown-menu dropdown-menu-left" role="menu">';
        $html .= '<li><a href="#" class="edit-option">Edit</a></li>';
        $html .= '<li><a href="#" class="delete-option">Delete</a></li>';
        $html .= '<li><a href="#" class="show-option">Show</a></li>';
        $html .= '</ul></div>';*/


                // ->editColumn('action', function ($data) {
                //     $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';

                //     $action .= '<li><a href="' . url('budget/' . $data->id . '/edit') . '" class="">' . trans_choice('accounting::lang.edit', 2) . '</a></li>';


                //     $action .= "</ul></li></div>";
                //     return $action;


                // /* if (auth()->user()->can("budgeting.view") || auth()->user()->can("budgeting.create")) {
                //         $html .= '<li>
                //             <a href="'.action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'show'], ['budget_request' => $row->id]) . '" class="cursor-pointer"><i class="fa fa-light fa-eye"></i> ' . __("messages.view") . '
                //             </a>
                //             </li>';
                // }*/


                /* $html .='<li>
                <a href="'.action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'edit'], [ 'budget_request' => $row->id]) . '" target="_blank"><i class="fa fa-light fa-edit"></i> ' . __('messages.print') . '
                </a>
            </li>';*/
                /* $html .='<li>
                <a href="'.action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'changeStatus'], [ 'id' => $row->id]) . '" ><i class="fa fa-light fa-edit edit_budget_status"></i> ' . __('Change Status') . '
                </a>
            </li>';*/
                //return $html;
                // })
                ->editColumn('budget_no', function ($row) {
                    return '<a data-href="' . action([BudgetingController::class, 'showDetails'], ['id' => $row->id]) . '" class="show_detail_budget cursor-pointer" data-orig-value="' . '">
                                    ' . $row->budget_no . '
                            </a>
                        ';
                })
                ->editColumn('status', function ($row) {
                    $status = collect($row->transactions)->pluck('payment_status')->unique();
                    if($row->tax_rate_id ?? false){
                        if(collect($status)->contains(PaymentStatusEnum::PARTIAL)) {
                            $name = PaymentStatusEnum::PARTIAL;
                        } else if(collect($status)->contains(PaymentStatusEnum::DOE) && collect($status)->contains(PaymentStatusEnum::PAID)) {
                            $name = PaymentStatusEnum::PARTIAL;
                        }else if(collect($status)->contains(PaymentStatusEnum::DOE)) {
                            $name = PaymentStatusEnum::DOE;
                        } else{
                            $name = PaymentStatusEnum::PAID;
                        }
                    } else{
                        $name = PaymentStatusEnum::WAITING;
                    }

                  return (string) view ( 'sell.partials.payment_status', [ 'payment_status' => $name, 'id' => $row->id, 'type' => 'budget' , 'className' => 'edit_budget_status cursor-pointer'] );
                })
                ->editColumn('due_date', function ($row) {
                    
                    if($row->due_date != null) {
                        $format = \Carbon::parse($row->due_date)->format('Y-m-d');

                        return '<span title="' . $row->id . '">' . $format . '<span>';
                    }else{
                        return '';
                    }
                    
                })
                ->editColumn('aging', function ($row) {
                    $status = collect($row->transactions)->pluck('payment_status')->unique();
                    if(collect($status)->contains(PaymentStatusEnum::DOE)) {
                        if($row->aging != null) {
                            $to = \Carbon::parse($row->due_date);
                            $from = \Illuminate\Support\Carbon::createFromFormat('Y-m-d H:i:s', \Illuminate\Support\Carbon::now());

                            $diff_in_days = $to->diffInDays($from);
			                if(\Illuminate\Support\Carbon::now() > collect($row->transactions)->pluck('due_date_at')[0]) {
                                return '<span class="badge" style="color:white;font-weight:bold;background-color:red"> 0 Day</span>';
                            }else{
                                if (($diff_in_days + 1) > 1) {
                                    $day = $diff_in_days + 1 . ' Days';
                                } else {
                                    $day = $diff_in_days + 1 . ' Day';
                                }
                                return '<span class="badge" title="' . $row->id . '">' . $day . '<span>';
                            }
                        }else{
                           return '';
                        }
                    }else{
                        return '-';
                    }
                    
                })
                ->editColumn('approval_creator', function ($row) {
                    if (auth()->user()->can('budgeting.approval_as_creator')) {
                        return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalCreator'], ['id' => $row->id]) . '" class="edit_budget_status_creator cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_creator . ';" >
                                    ' . $row->approval_name_creator . '
                                </span>
                            </a>
                        ';
                    }
                    return '<span class="label" style="background-color:' . $row->approval_color_creator . ';" >
                                    ' . $row->approval_name_creator . '
                                </span>';
                })
                ->editColumn('approval_owner', function ($row) {
                    if (auth()->user()->can('budgeting.approval_as_owner')) {
                        return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalOwner'], ['id' => $row->id]) . '" class="edit_budget_status_owner cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_owner . ';" >
                                    ' . $row->approval_name_owner . '
                                </span>
                            </a>
                        ';
                    }
                    return ' <span class="label" style="background-color:' . $row->approval_color_owner . ';" >
                                    ' . $row->approval_name_owner . '
                                </span>';
                })
                ->editColumn('approval_controller', function ($row) {
                    if (auth()->user()->can('budgeting.approval_as_controller')) {
                        return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalController'], ['id' => $row->id]) . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_controller . ';" >
                                    ' . $row->approval_name_controller . '
                                </span>
                            </a>
                        ';
                    }
                    return '<span class="label" style="background-color:' . $row->approval_color_controller . ';" >
                                    ' . $row->approval_name_controller . '
                                </span>';
                })
                ->editColumn('report_documents', function ($row) {

                    if(blank($row->attachments??[])){
                        return '<a data-href="'
                            . action([BudgetingController::class, 'uploadAttachments'], ['id' => $row->id ?? 0])
                            . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="'
                            . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:'
                            . $row->approval_color_controller . ';"  title="' . "" . '" >
                                    ' . (blank($row->attachments) ?  "Waiting upload" : "Uploaded") . '
                                </span>
                            </a>
                        ';
                    } else{
                        return '<span title="' . "" . '">' . 'Uploaded' . '<span>';
                    }

                })
                ->editColumn(
                    'amount',
                    '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
                )
                ->editColumn(
                    'date',
                    '{{@format_datetime($date)}}'
                )->editColumn('tax_rate_name', function ($row) {
//                    if (auth()->user()->can('budgeting.approval_as_controller')) {
//                        return '<a data-href="' . action([BudgetingController::class, 'changeTaxRate'], ['id' => $row->id ?? 0]) . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
//                                <span class="label" style="background-color:' . $row->approval_color_controller . ';"  title="' . $row->tax_rate_name . '" >
//                                    ' . ($row->tax_rate_code ?? "Seting Tax") . '
//                                </span>
//                            </a>
//                        ';
//                    }
                    return '<span title="' . $row->tax_rate_name . '">' . $row->tax_rate_code . '<span>';
                })
                ->rawColumns(['action', 'budget_no', 'amount', 'tax_rate_name', 'date', 'status', 'due_date', 'aging', 'approval_creator', 'approval_owner', 'approval_controller', 'report_documents'])
                ->make(true);
        }

    }
}
