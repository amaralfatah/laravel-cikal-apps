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
                                   'payment_status' => $name, 'id' => $row->id, 'type' => 'budget', 'status_id' => $row->ftaStatuses->name,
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
                           })
                           ->editColumn('payment_type', function ($row) {
                               $html = '';
                               if ($row->payment_type == 'standard') {
                                    $html .= '<span class="text-bold text-green text-center text-capitalize">' . $row->payment_type . '</span>';
                                } else {
                                    $html .= '<span class="text-bold text-red text-center text-capitalize">' . $row->payment_type . '</span>';
                                }
                                return $html;

                            })
                           ->editColumn('invoice_type', function ($row) {
                                return '<span class="text-capitalize">' . $row->invoice_type . '</span>';
                            })
                           ->addColumn('vendor_name',function ($row){
                                return $row->contact->supplier_business_name;
                            })
                           ->addColumn('vendor_email',function ($row){
                                return $row->contact->email;
                            })
                           ->addColumn('vendor_phone_number',function ($row){
                                return $row->contact->mobile;
                            })
                           ->addColumn('vendor_tax_number',function ($row){
                                return $row->contact->tax_number;
                            })
                           ->addColumn('vendor_bank_name',function ($row){
                                return $row->contact->custom_field1;
                            })
                           ->addColumn('vendor_bank_accounts',function ($row){
                                return $row->contact->custom_field2;
                            })
                           ->addColumn('vendor_bank_account_holder',function ($row){
                                return $row->contact->custom_field3;
                            })
                           ->addColumn('fta_status',function ($row){
                                return $row->ftaStatuses->name;
                            })
                           ->addColumn('schedule', function ($row){
                                return format_date(collect($row->transactions)->pluck('schedule_on')->join(''));
                            })
                           ->editColumn('payment_method', function ($row) {
                               $paymentMethod = collect($row->transactionPayments)->pluck('method')->join('');
                               if ($paymentMethod == 'bank_transfer') {
                                   return 'Bank Transfer';
                               }

                               if ($paymentMethod == 'cash') {
                                   return 'Cash';
                               }

                               if ($paymentMethod == 'credit_card') {
                                   return 'Credit Card';
                               }

                               return '-';
                           })
                           ->rawColumns([
                               'action', 'budget_no', 'amount', 'date', 'status',
                               'due_date', 'aging', 'approval_creator', 'approval_owner',
                               'approval_controller', 'report_documents', 'transaction_date',
                               'processing_date', 'payment_type', 'invoice_type', 'transaction_dates',
                               'vendor_name'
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
            ->with(['contact', 'ftaStatuses' => function($query){
                $query->withoutGlobalScope('isShow');
            }, 'transactionPayments',
                    'transactions'])

            ->addSelect('budget_requests.vendor_id')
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
            // -- use for filtering data
            ->when(request()->filled('business_sites_id'), function ($query) {
                $query->where('budget_requests.business_sites_id', request()->business_sites_id);
            })
            ->when(request()->filled('location_id'), function ($query) {
                $query->where('budget_requests.business_entities_id', request()->location_id);
            })
            ->when(request()->filled('business_units_id'), function ($query) {
                $query->where('budget_requests.business_units_id', request()->business_units_id);
            })->when(request()->filled('payment_method'), function ($query) {
                $query->whereHas('transactionPayments', function ($paymentQuery) {
                    $paymentQuery->where('method', request()->payment_method);
                });
            })
            ->when(request()->filled('start_date'), function ($query) {
                $query->whereBetween('budget_requests.created_at', [request()->start_date.' 00:00:01', request()->end_date.' 23:59:59']);
            })
        ;
    }

    public function validateWhenUpdate()
    {
        $processingDate = Carbon::parse(request()->processing_date);
        $dueDate = Carbon::parse(request()->due_date_at);

        if ($processingDate->isBefore(now()) || $dueDate->isBefore(now())) {
            $output = [
                'success' => false,
                'msg'     => 'Date Cannot Be Less Than Today',
            ];
            return response()->json($output);
        }
    }

    public function summaryDashboard(): array
    {
        $countPaymentDue = (new BudgetService())
            ->getDetailBudgetRequest()
            ->whereHas('budgetApprovals', function (Builder $query) {
                $query->where('approval_by_budget_creator', 3)
                ->where('approval_by_budget_owner', 3)
                ->where('approval_by_budget_controller', 3);
            })
            ->whereDoesntHave('transactions', function (Builder $query) {
                $query->where('payment_status', 'partial')
                ->orWhere('payment_status', 'paid');
            })
            ->where('budget_requests.deleted_at', null)
            ->count();

        $totalBudgetRequest = (new BudgetService())->getDetailBudgetRequest()
            ->whereHas('budgetApprovals', function (Builder $query) {
                $query->where('approval_by_budget_creator', 3)
                ->where('approval_by_budget_owner', 3)
                ->where('approval_by_budget_controller', 3);
            })
            ->where('budget_requests.deleted_at', null)
            ->count();

        $countPaymentPaid = (new BudgetService())->getDetailBudgetRequest()
            ->whereHas('budgetApprovals', function (Builder $query) {
                $query->where('approval_by_budget_creator', 3)
                ->where('approval_by_budget_owner', 3)
                ->where('approval_by_budget_controller', 3);
            })
            ->whereDoesntHave('transactions', function (Builder $query) {
                $query->where('payment_status', 'partial')
                ->orWhere('payment_status', 'due');
            })
            ->where('budget_requests.deleted_at', null)
            ->count();

        return ['payment_due' => $countPaymentDue, 'total_budget' => $totalBudgetRequest,
                'payment_paid' => $countPaymentPaid];
    }
}
