<?php

namespace App\Services\Services;

use App\Enums\PaymentStatusEnum;
use App\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Modules\Budgeting\Services\BudgetService;

class TreasuryService
{
    public function __construct()
    {
        //
    }

    /**
     * @param $query
     * @return JsonResponse
     */

    public function datatableServices($query): JsonResponse
    {
        return datatables()->eloquent($query)
                           ->addColumn('action', function ($row) {
                               return view('treasury.partials.datatable.action', compact('row'))
                                   ->render()
                               ;
                           })
                           ->editColumn('budget_no', function ($row) {
                               return '<a data-href="' . action([BudgetingController::class, 'showDetails'],
                                       ['id' => $row->id]) . '" class="show_detail_budget cursor-pointer" data-orig-value="' . '">
                                    ' . $row->budget_no . '
                            </a>
                        ';
                           })
                           ->editColumn('status', function ($row) {
                               $status = collect($row->transactions)->pluck('payment_status')->unique();
                               if ($row->tax_rate_id ?? false) {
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
                               } else {
                                   $name = PaymentStatusEnum::WAITING;
                               }

                               return (string) view('sell.partials.payment_status', [
                                   'payment_status' => $name, 'id' => $row->id, 'type' => 'budget',
                                   'className'      => 'edit_budget_status cursor-pointer'
                               ]);
                           })
                           ->editColumn('due_date', function ($row) {
                               $date = collect($row->transactions)->pluck('due_date_at')->join('');
                               if ($date !== null) {
                                   return '<span class="text-center" title="' . $row->id . '">' . format_date($date) . '<span>';
                               }
                               return '-';
                           })
                           ->editColumn('aging', function ($row) {
                               $status = collect($row->transactions)->pluck('payment_status')->unique();
                               if ($status->contains(PaymentStatusEnum::DOE)) {
                                   $date = collect($row->transactions)->pluck('due_date_at')->join('');
                                   $from = $row->budget_date_at;
                                   $to = Carbon::parse($date);
                                   $diff_in_days = $to->diffInDays($from);
                                   if ($date !== null) {
                                       if ($from > $date) {
                                           return '<span class="badge" style="color:white;font-weight:bold;background-color:red"> 0 Day</span>';
                                       } else {
                                           $day = ($diff_in_days + 1) > 1 ? ($diff_in_days + 1) . ' Days' : ($diff_in_days + 1) . ' Day';
                                           return '<span class="badge" title="' . $row->id . '">' . $day . '</span>';
                                       }
                                   } else {
                                       return '-';
                                   }
                               }
                               return '-';
                           })
                           ->setRowClass(function ($row) {
                               $status = collect($row->transactions)->pluck('payment_status')->unique();
                               if (collect($status)->contains(PaymentStatusEnum::DOE) && !is_null($row->budget_date_at)) {
                                   return 'bg-danger';
                               }
                               return 'qlok-apps';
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
                               '{{@format_date($date)}}'
                           )
                           ->editColumn('transaction_dates', function ($row) {
                               $date = collect($row->transactionPayments)->pluck('paid_on')->join('');
                               return format_datetime($date) ?? '<span class="badge bg-red">Waiting For Payment</span>';
                           })
                           ->editColumn('processing_date', function ($row) {
                               $date = collect($row->transactions)->pluck('processing_date')->join('');
                               return format_date($date) ?? '<span class="badge bg-warning">Waiting For Process</span>';
                           })->editColumn('payment_type', function ($row) {
                $html = '';
                if ($row->payment_type == 'standard') {
                    $html .= '<span class="text-bold text-green text-center text-capitalize">' . $row->payment_type . '</span>';
                } else {
                    $html .= '<span class="text-bold text-red text-center text-capitalize">' . $row->payment_type . '</span>';
                }
                return $html;

            })->editColumn('invoice_type', function ($row) {
                return '<span class="text-capitalize">' . $row->invoice_type . '</span>';
            })
                           ->rawColumns([
                               'action', 'budget_no', 'amount', 'date', 'status',
                               'due_date', 'aging', 'approval_creator', 'approval_owner',
                               'approval_controller', 'report_documents', 'transaction_date',
                               'processing_date', 'payment_type', 'invoice_type', 'transaction_dates'
                           ])
                           ->toJson()
        ;
    }

    public function getDatatablesQuery(): Builder
    {
        $treasuryFilterPaymentStatus = request()->has('treasury_filter_payment_status') ?
            request()->treasury_filter_payment_status : null;
        return (new BudgetService())
            ->getDetailBudgetRequest()
            ->with('transactions:id,ref_no,payment_status,due_date_at,transaction_date,processing_date,payment_status,create_due_date_at')
            ->with('transactionPayments:paid_on')
            ->whereHas('taxRate')
            ->whereHas('transactions', function ($transactionQuery) use ($treasuryFilterPaymentStatus) {
                if ($treasuryFilterPaymentStatus !== 'all' && $treasuryFilterPaymentStatus !== null) {
                    $transactionQuery->where('payment_status', $treasuryFilterPaymentStatus);
                }
            })
            ->where(function ($query) {
                $query->where('budget_approvals.approval_by_budget_creator', 3)
                      ->where('budget_approvals.approval_by_budget_owner', 3)
                      ->where('budget_approvals.approval_by_budget_controller', 3)
                ;
            })
        ;
    }
}
