<?php

namespace Modules\Budgeting\Services\BudgetingServices\Services;

use App\Enums\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Builder;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Modules\Essentials\Entities\Document;
use function action;
use function auth;
use function datatables;

class BudgetDataTableService
{

    public function __construct()
    {


    }

    public function owner($query){

            $entitiesPermitted = auth()->user()->permitted_locations_entities();
            $unitsPermitted = auth()->user()->permitted_locations_units();

            if ($entitiesPermitted != 'all' && auth()->user()->can('budgeting.approval_as_owner')) {
                $query->where(function (Builder $query) use ($entitiesPermitted) {
                    $query->whereIn('budget_requests.business_sites_id', $entitiesPermitted);
                });
            }

            if ($unitsPermitted != 'all' && auth()->user()->can('budgeting.approval_as_creator')) {
                $query->where(function (Builder $query) use ($unitsPermitted) {
                    $query->whereIn('budget_requests.business_units_id', $unitsPermitted);
                });
            }

            if (auth()->user()->hasAnyPermission(['budgeting.view_only_self'])) {
                $user_id = auth()->user()->id;
                $query->where(function (Builder $query) use ($user_id) {
                    $query->where('budget_requests.created_by', $user_id);
                });
            }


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
                    if($row->tax_rate_id ?? false ){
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
                    if (auth()->user()->can('budgeting.approval_as_controller'))  {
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
                ->editColumn(
                    'amount',
                    '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
                )
                ->editColumn(
                    'date',
                    '{{@format_datetime($date)}}'
                )->editColumn('reported_document', function ($row) {

                    if(blank($row->attachments??[])){
                        return '<a data-href="'
                            . action([BudgetingController::class, 'uploadAttachments'], ['id' => $row->id ?? 0])
                            . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="'
                            . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:'
                            . $row->approval_color_controller . ';"  title="' . "" . '" >
                                    ' . (blank($row->attachments) ?  "Waiting upload" : "Has document") . '
                                </span>
                            </a>
                        ';
                    } else{
                        return '<span title="' . "" . '">' . 'Has Document' . '<span>';
                    }

                })
                ->rawColumns(['action', 'budget_no', 'amount', 'reported_document', 'date', 'status', 'approval_creator', 'approval_owner', 'approval_controller'])
                ->make(true);
        }

}