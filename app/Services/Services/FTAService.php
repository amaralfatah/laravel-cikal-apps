<?php

namespace App\Services\Services;

use App\Enums\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Modules\Budgeting\Services\BudgetService;

class FTAService
{
    public function __construct()
    {
        //
    }

    public function getDataFta(): Builder
    {
        return (new BudgetService())
            ->getDetailBudgetRequest()
            ->with(['transactions:id,ref_no,payment_status,actual_br,document,settlement_date', 'attachments'])
            ->with(['transactionPayments'])
            ->where('budget_requests.budget_type', 'advance')
        ;
    }

    public function datatablesList($query): JsonResponse
    {
        return datatables()->eloquent($query)
                           ->addColumn('action', function ($row) {
                               return view('fta.partials.datatables.actions', compact('row'))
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
                               $status     = collect($row->transactions)->pluck('payment_status')->unique();
                               $settleDate = collect($row->transactions)->pluck('settlement_date')->join('');
                               if (collect($status)->contains(PaymentStatusEnum::PAID) &&
                                   !blank($row->attachments ?? []) &&
                                   $settleDate != null) {
                                   return '<span class="text-red text-center text-bold">CLOSE</span>';
                               }
                               return '<span class="text-green text-center text-bold">OPEN</span>';
                           })
                           ->editColumn('amount', function ($row) {
                               $amount = collect($row->transactionPayments)->pluck('amount')->join('');
                               return '<span class="amount" data-orig-value="' . $amount . '">' . format_currency($amount) . '</span>';
                           }
                           )
                           ->editColumn(
                               'date',
                               '{{@format_datetime($date)}}'
                           )
                           ->editColumn('tax_rate_name', function ($row) {
                               return '<span title="' . $row->tax_rate_name . '">' . $row->tax_rate_code . '<span>';
                           })
                           ->editColumn('actual', function ($row) {
                               return format_currency($row->transactions->pluck('actual_br')->sum());
                           })
                           ->addColumn('reported_document', function ($row) {
                               $attachmentsLink = collect($row->attachments)
                                   ->pluck('path')
                                   ->join('')
                               ;
                               if (blank($row->attachments ?? [])) {
                                   return 'Not uploaded by ' . $row->added_by;
                               }
                               return '<a class="text-center text-green" target="_blank" href="/' . $attachmentsLink . ' ">Uploaded By ' . $row->added_by . '</a>';
                           })
                           ->editColumn('is_verify', function ($row) {
                               $settleDate = collect($row->transactions)->pluck('settlement_date')->join('');
                               if ($settleDate != null) {
                                   return '<span class="text-green text-bold">Verified at (' . format_date($settleDate) . ')</span>';
                               }
                               return '<span class="text-red text-bold">Unverified</span>';
                           })
                           ->editColumn('payment_method', function ($row) {
                               $paymentMethod = collect($row->transactionPayments)->pluck('method')->join('');
                               if ($paymentMethod == 'bank_transfer') {
                                   return 'Bank Transfer';
                               } elseif ($paymentMethod == 'cash') {
                                   return 'cash';
                               }
                               return '-';
                           })
                           ->rawColumns([
                               'budget_no', 'amount', 'tax_rate_name', 'date', 'status', 'report_documents', 'actual',
                               'reported_document', 'is_verify', 'amount', 'action'
                           ])
                           ->toJson()
        ;
    }
}
