<?php

namespace Services\Services;

use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\TaxRateController;
use Modules\Budgeting\Http\Controllers\BudgetingController;

class AccountabilityService
{
    public function __construct()
    {
        //
    }

    public function datatables($query)
    {
        return datatables()->eloquent($query)
                           ->editColumn('budget_no', function ($row) {
                               return '<a data-href="' . action([TaxRateController::class, 'showDetails'],
                                       ['id' => $row->id]) . '" class="edit_budget_status cursor-pointer" data-orig-value="' . '">
                                    ' . $row->budget_no . '
                            </a>
                        ';
                           })
                           ->editColumn('status', function ($row) {
                               $status = collect($row->transactions)->pluck('payment_status')->unique();
                               if (collect($status)->contains(PaymentStatusEnum::PARTIAL)) {
                                   $name = PaymentStatusEnum::PARTIAL;
                               } else {
                                   if (collect($status)->contains(PaymentStatusEnum::DOE) && collect($status)->contains(PaymentStatusEnum::PAID)) {
                                       $name = PaymentStatusEnum::PARTIAL;
                                   } else {
                                       if (collect($status)->contains(PaymentStatusEnum::DOE)) {
                                           $name = PaymentStatusEnum::DOE;
                                       } else {
                                           $name = PaymentStatusEnum::PAID;
                                       }
                                   }
                               }
                               return (string) view('sell.partials.payment_status', [
                                   'payment_status' => $name, 'id' => $row->id, 'withoutAction' => true,
                                   'type'           => 'budget', 'className' => 'edit_budget_status cursor-pointer'
                               ]);
                           })
                           ->editColumn('approval_creator', function ($row) {
                               if (auth()->user()->can('budgeting.approval_as_creator')) {
                                   return '<a data-href="' . action([
                                           BudgetingController::class, 'changeStatusApprovalCreator'
                                       ],
                                           ['id' => $row->id]) . '" class="edit_budget_status_creator cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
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
                                   return '<a data-href="' . action([
                                           BudgetingController::class, 'changeStatusApprovalOwner'
                                       ],
                                           ['id' => $row->id]) . '" class="edit_budget_status_owner cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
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
                                   return '<a data-href="' . action([
                                           BudgetingController::class, 'changeStatusApprovalController'
                                       ],
                                           ['id' => $row->id]) . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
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

                               if (blank($row->attachments ?? [])) {
                                   return '<a data-href="'
                                       . action([BudgetingController::class, 'uploadAttachments'],
                                           ['id' => $row->id ?? 0])
                                       . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="'
                                       . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:'
                                       . $row->approval_color_controller . ';"  title="' . "" . '" >
                                    ' . (blank($row->attachments) ? "Waiting upload" : "Uploaded") . '
                                </span>
                            </a>
                        ';
                               } else {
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
                return '<span title="' . $row->tax_rate_name . '">' . $row->tax_rate_code . '<span>';
            })
                           ->rawColumns([
                               'budget_no', 'amount', 'tax_rate_name', 'date', 'status', 'approval_creator',
                               'approval_owner', 'approval_controller', 'report_documents'
                           ])
                           ->make(true)
        ;
    }
}
