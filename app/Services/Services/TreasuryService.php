<?php

namespace App\Services\Services;

use App\Enums\PaymentStatusEnum;
use App\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Modules\Budgeting\Services\BudgetService;

class TreasuryService
{
    public function __construct() {}

    /**
     * @param $query
     * @return JsonResponse
     */

    public function datatableServices($query): JsonResponse
    {
        return datatables()->eloquent($query)
            ->addColumn('action', function ($row) {
                return view('treasury.partials.datatable.action', compact('row'))
                    ->render();
            })
            ->editColumn('budget_no', function ($row) {
                return '<a data-href="' . action(
                    [BudgetingController::class, 'showDetailsTreasury'],
                    ['id' => $row->id]
                ) . '" class="show_detail_budget cursor-pointer" data-orig-value="' . '">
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
                    'payment_status' => $name,
                    'id' => $row->id,
                    'type' => 'budget',
                    'status_id' => $row->ftaStatuses->name,
                    'className'      => 'edit_budget_status cursor-pointer'
                ]);
            })
            ->editColumn('due_date', function ($row) {
                $date = collect($row->transactions)->first()->due_date_at;
                if ($date !== null) {
                    return '<span class="text-center" title="' . $row->id . '">' . format_date($date) . '<span>';
                }
                return '-';
            })
            ->editColumn('aging', function ($row) {
                $status = collect($row->transactions)->pluck('payment_status')->unique();
                if ($status->contains(PaymentStatusEnum::DOE)) {
                    $date = collect($row->transactions)->first()->due_date_at;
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
                        . action(
                            [BudgetingController::class, 'uploadAttachments'],
                            ['id' => $row->id ?? 0]
                        )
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
                'final_total',
                '<span class="amount" data-orig-value="{{$final_total}}">{{ number_format($final_total) }}</span>'
            )
            ->editColumn(
                'date',
                '{{@format_date($date)}}'
            )
            ->editColumn('transaction_dates', function ($row) {
                $date = collect($row->transactionPayments)->first()->paid_on ?? null;
                return format_datetime($date) ?? '<span class="badge bg-red">Waiting For Payment</span>';
            })
            ->editColumn('processing_date', function ($row) {
                $date = collect($row->transactions)->first()->processing_date;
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
            ->addColumn('vendor_name', function ($row) {
                return $row->vendor_name;
            })
            ->addColumn('vendor_email', function ($row) {
                $email = $row->budget_type == '2' ? optional($row->userContact)->email : null;
                return  $row->budget_type == '2' ? $email : optional($row->contact)->email;
            })
            ->addColumn('vendor_phone_number', function ($row) {
                $contact_number = $row->budget_type == '2' ? optional($row->userContact)->contact_number : null;
                return $row->budget_type == '2' ? $contact_number : optional($row->contact)->mobile;
            })
            ->addColumn('vendor_tax_number', function ($row) {
                $bank_details = $row->budget_type == '2' ? json_decode(optional($row->userContact)->bank_details) : null;
                $taxPayerId = $bank_details ? optional($bank_details)->tax_payer_id : null;
                return $row->budget_type == '2' ? $taxPayerId : optional($row->contact)->tax_number;
            })
            ->addColumn('vendor_bank_name', function ($row) {
                $bank_details = $row->budget_type == '2' ? json_decode(optional($row->userContact)->bank_details) : null;
                $bank_name = $bank_details ? optional($bank_details)->bank_name : null;
                return $row->budget_type == '2' ? $bank_name : optional($row->contact)->custom_field2;
            })
            ->addColumn('vendor_bank_accounts', function ($row) {
                $bank_details = $row->budget_type == '2' ? json_decode(optional($row->userContact)->bank_details) : null;
                $account_number = $bank_details ? optional($bank_details)->account_number : null;
                return $row->budget_type == '2' ? $account_number : optional($row->contact)->custom_field1;
            })
            ->addColumn('vendor_bank_account_holder', function ($row) {
                $bank_details = $row->budget_type == '2' ? json_decode(optional($row->userContact)->bank_details) : null;
                $account_holder_name = $bank_details ? optional($bank_details)->account_holder_name : null;
                return $row->budget_type == '2' ? $account_holder_name : optional($row->contact)->custom_field3;
            })
            ->addColumn('fta_status', function ($row) {
                return $row->ftaStatuses->name;
            })
            ->addColumn('schedule', function ($row) {
                return format_date(collect($row->transactions)->first()->schedule_on);
            })
            ->editColumn('payment_method', function ($row) {
                $paymentMethod = collect($row->transactionPayments)->first()->method ?? '-';

                // $payment_types = [
                //     '1' => __('lang_v1.cash'),
                //     '2' => __('lang_v1.card'),
                //     '3' => __('lang_v1.cheque'),
                //     '4' => __('lang_v1.bank_transfer'),
                //     '5' => __('lang_v1.other')
                // ];

                // if ($paymentMethod == 'bank_transfer') {
                //     return 'Bank Transfer';
                // }
                if ($paymentMethod == '4') {
                    return 'Bank Transfer';
                }

                // if ($paymentMethod == 'cash') {
                //     return 'Cash';
                // }
                if ($paymentMethod == '1') {
                    return 'Cash';
                }

                // if ($paymentMethod == 'credit_card') {
                //     return 'Credit Card';
                // }
                if ($paymentMethod == '2') {
                    return 'Credit Card';
                }

                return '-';
            })
            ->filterColumn('payment_method', function ($query, $keyword) {
                $query->whereHas('transactionPayments', function ($paymentQuery) use ($keyword) {
                    $paymentQuery->where('method', 'LIKE', '%' . $keyword . '%');
                });
            })
            ->filterColumn('vendor_name', function ($query, $keyword) {
                $query->where(DB::raw("
                    CASE
                        WHEN budget_requests.budget_type = '2'
                        THEN CONCAT(users.first_name, ' ', users.last_name)
                        ELSE contacts.supplier_business_name
                    END
                "), 'LIKE', "%{$keyword}%");
            })

            ->rawColumns([
                'action',
                'budget_no',
                'amount',
                'final_total',
                'date',
                'status',
                'due_date',
                'aging',
                'approval_creator',
                'approval_owner',
                'approval_controller',
                'report_documents',
                'transaction_date',
                'processing_date',
                'payment_type',
                'invoice_type',
                'transaction_dates',
                'vendor_name',
                'payment_method'
            ])
            ->toJson();
    }

    public function getDatatablesQuery(): Builder
    {
        $treasuryFilterPaymentStatus = request()->has('treasury_filter_payment_status') ?
            request()->treasury_filter_payment_status : null;

        return (new BudgetService())
            ->getDetailBudgetRequestTreasury()
            ->with([
                'contact',
                'userContact:id,first_name,last_name,email,contact_number,bank_details',
                'ftaStatuses' => function ($query) {
                    $query->withoutGlobalScope('isShow');
                },
                'transactionPayments',
                'transactions',
                'budgetTypes',
                'invoiceTypes'
            ])
            ->addSelect('budget_requests.vendor_id')
            // ->whereHas('taxRate') // this part to  be commented becaus tax rate not update any more from tax systeem but direectly from ddata verificaation
            ->whereHas('transactions', function ($transactionQuery) use ($treasuryFilterPaymentStatus) {
                if ($treasuryFilterPaymentStatus !== 'all' && $treasuryFilterPaymentStatus !== null) {
                    $transactionQuery->where('payment_status', $treasuryFilterPaymentStatus);
                }
            })
            // ->whereHas('ftaStatuses', function ($ftaStatusQuery) {
            //     $ftaStatusQuery->orWhere('name', 'Verify To Payment')
            //         ->orWhere('name', 'Completed');
            // })
            ->whereHas('ftaStatuses', function ($ftaStatusQuery) {
                $ftaStatusQuery->whereIn('name', ['Verify To Payment', 'Completed']);
            })
            ->where(function ($query) {
                $query->where('budget_approvals.approval_by_budget_creator', 3)
                    ->where('budget_approvals.approval_by_budget_owner', 3)
                    ->where('budget_approvals.approval_by_budget_controller', 3);
            })
            // ->where('status_fta_id', 'd8c67038-080c-4dfd-b1bd-0951d08e2e22')
            // -- use for filtering data
            ->when(request()->filled('business_sites_id'), function ($query) {
                $query->where('budget_requests.business_sites_id', request()->business_sites_id);
            })
            ->when(request()->filled('location_id'), function ($query) {
                $query->where('budget_requests.business_entities_id', request()->location_id);
            })
            ->when(request()->filled('payment_schedule_date'), function ($query) {
                $query->whereHas('transactions', function ($query) {
                    $query->where('schedule_on', request()->payment_schedule_date);
                });
            })
            ->when(request()->filled('business_units_id'), function ($query) {
                $query->where('budget_requests.business_units_id', request()->business_units_id);
            })->when(request()->filled('payment_method'), function ($query) {
                $query->where(function($query) {
                    $query->whereHas('transactionPayments', function ($payments) {
                        $payments->where('method', request()->payment_method);
                    })->orWhere('budget_requests.payment_type2', request()->payment_method);
                });
            })
            ->when(request()->filled('fta_status'), function ($query) {
                $query->whereHas('ftaStatuses', function ($payments) {
                    $payments->where('fta_status.status_id', request()->fta_status);
                });
            })
            ->when(request()->filled('start_date'), function ($query) {
                $query->whereBetween('budget_requests.created_at', [request()->start_date . ' 00:00:01', request()->end_date . ' 23:59:59']);
            });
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
        $countPaymentDue = BudgetRequests::query()
            ->fromUserDepartments()
            ->whereHas('budgetApprovals', function (Builder $query) {
                $query->where('approval_by_budget_creator', 3)
                    ->where('approval_by_budget_owner', 3)
                    ->where('approval_by_budget_controller', 3);
            })
            ->whereDoesntHave('transactions', function (Builder $query) {
                $query->where('payment_status', 'partial')
                    ->orWhere('payment_status', 'paid');
            })
            ->whereHas('ftaStatuses', function ($ftaStatusQuery) {
                $ftaStatusQuery->whereIn('name', ['Verify To Payment', 'Completed']);
            })
            ->where('budget_requests.deleted_at', null)
            ->count();

        $totalBudgetRequest = BudgetRequests::query()
            ->fromUserDepartments()
            ->whereHas('budgetApprovals', function (Builder $query) {
                $query->where('approval_by_budget_creator', 3)
                    ->where('approval_by_budget_owner', 3)
                    ->where('approval_by_budget_controller', 3);
            })
            ->whereHas('ftaStatuses', function ($ftaStatusQuery) {
                $ftaStatusQuery->whereIn('name', ['Verify To Payment', 'Completed']);
            })
            ->where('budget_requests.deleted_at', null)
            ->count();

        $countPaymentPaid = BudgetRequests::query()
            ->fromUserDepartments()
            ->whereHas('budgetApprovals', function (Builder $query) {
                $query->where('approval_by_budget_creator', 3)
                    ->where('approval_by_budget_owner', 3)
                    ->where('approval_by_budget_controller', 3);
            })
            ->whereDoesntHave('transactions', function (Builder $query) {
                $query->where('payment_status', 'partial')
                    ->orWhere('payment_status', 'due');
            })
            ->whereHas('ftaStatuses', function ($ftaStatusQuery) {
                $ftaStatusQuery->whereIn('name', ['Verify To Payment', 'Completed']);
            })
            ->where('budget_requests.deleted_at', null)
            ->count();

        return [
            'payment_due' => $countPaymentDue,
            'total_budget' => $totalBudgetRequest,
            'payment_paid' => $countPaymentPaid
        ];
    }
}
