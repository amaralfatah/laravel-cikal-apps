<?php

namespace App\Services\Services;

use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\FTAController;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Modules\Budgeting\Services\BudgetService;
use App\FtaStatus;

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
            ->addSelect('budget_requests.payment_type as priority')
            ->leftJoin('fta_status', 'budget_requests.status_fta_id', '=', 'fta_status.status_id')
            ->leftJoin('transaction_payments', 'transaction_payments.transaction_id', '=', 'tc.id')
            ->with([
                'transactions',
                'attachments', 'transactionPayments', 'ftaStatuses' => function ($query) {
                    $query->withoutGlobalScope('isShow');
                }, 'budgetRequestDetails', 'budgetTypes'
            ])
            ->where(function ($query) {
                $query->where('budget_approvals.approval_by_budget_creator', 3)
                    ->where('budget_approvals.approval_by_budget_owner', 3)
                    ->where('budget_approvals.approval_by_budget_controller', 3);
            })
            ->whereHas('attachments');
    }

    public function datatablesList($query): JsonResponse
    {
        return datatables()->eloquent($query)
            ->addColumn('action', function ($row) {
                return view('fta.partials.datatables.actions', compact('row'))
                    ->render();
            })
            ->editColumn('budget_no', function ($row) {
                return '<a data-href="' . action(
                    [BudgetingController::class, 'showDetailsDataVerification'],
                    ['id' => $row->id]
                ) . '" class="show_detail_budget cursor-pointer" data-orig-value="' . '">
                                    ' . $row->budget_no . '
                            </a>';
            })
            ->editColumn('status', function ($row) {
                $ftaStatus = optional($row->ftaStatuses)->name; // collect($row->ftaStatuses)->pluck('name')->join('');
                if ($ftaStatus == null) {
                    $statusName = 'None';
                } else {
                    $statusName = $ftaStatus;
                }
                return '<a data-href="' . action([FTAController::class, 'status'], ['id' => $row->id, 'type' => 'data_verification']) . '" 
                                    data-container=".verify_status" 
                                    class="btn-modal show_status cursor-pointer">' . $statusName . '</a>';
            })
            ->editColumn(
                'amount',
                function ($row) {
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
            // ->editColumn('actual', function ($row) {
            //     return format_currency($row->transactions->pluck('final_total')->sum());
            // })
            ->addColumn('reported_document', function ($row) {

                if (blank($row->attachments ?? [])) {
                    return 'Not uploaded by ' . $row->added_by;
                }

                return collect($row->attachments)->map(function ($attachment) {
                    return '<a class="badge badge-primary text-center" target="_blank" href="/storage/' . $attachment->path . '">' . $attachment->file_name . '</a>';
                })->implode('<br>');
            })
            ->editColumn('is_verify', function ($row) {
                $settleDate = collect($row->transactions)->pluck('settlement_date')->join('');
                if ($settleDate != null) {
                    return '<a class="text-green text-bold verify_status">Verified at (' . format_date($settleDate) . ')</a>';
                }
                return '<a class="text-red text-bold verify_status ">Unverified</a>';
            })
            ->editColumn('payment_method', function ($row) {
                $paymentMethod = collect($row->transactionPayments)->first()->method ?? '-'; //->pluck('method')->join(',');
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
            ->addColumn('email', function ($row) {
                return $row->user_mail;
            })
            ->filterColumn('entities_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(bl.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('site_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(bls.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('units_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(bu.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('coa_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(coa.name) LIKE ?', ["%{$keyword}%"]);
            })
            ->filterColumn('coa_sub_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(coa_subs.name) LIKE ?', ["%{$keyword}%"]);
            })
            // ->filterColumn('status', function ($query, $keyword) {
            //     $query->whereRaw('LOWER(bah.status_controller) LIKE ?', ["%{$keyword}%"]);
            // })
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
            ->rawColumns([
                'budget_no', 'amount', 'tax_rate_name', 'date', 'status',
                'report_documents', 'actual', 'reported_document', 'is_verify',
                'amount', 'action', 'email', 'status'
            ])
            ->toJson();
    }

    public function statusForDropdown($type = null): Collection
    {
        return FtaStatus::where('is_show', '1')
            ->where('type', $type)
            ->get()
            ->pluck('name', 'status_id')
            ->sortByDesc('name');
    }

    public function filteredData($query)
    {
        $UnitsPermitted = auth()->user()->permitted_locations_units();

        if ($UnitsPermitted != 'all' && auth()->user()->hasRole('Cashier#1')) {
            $query->where(function (Builder $query) use ($UnitsPermitted) {
                $query->whereIn('budget_requests.business_units_id', $UnitsPermitted);
                $query->where('budget_requests.budget_type', 'advance');
            });
            $query->whereHas('transactionPayments', function ($payments) {
                $payments->where('method', 'cash');
            });
        }

        return
            $query->when(request()->filled('business_sites_id'), function ($query) {
                $query->where('budget_requests.business_sites_id', request()->business_sites_id);
            })
            ->when(request()->filled('budget_type'), function ($query) {
                $query->where('budget_requests.budget_type', request()->budget_type);
            })
            ->when(request()->filled('location_id'), function ($query) {
                $query->where('budget_requests.business_entities_id', request()->location_id);
            })
            ->when(request()->filled('business_units_id'), function ($query) {
                $query->where('budget_requests.business_units_id', request()->business_units_id);
            })
            ->when(request()->filled('budget_type'), function ($query) {
                $query->where('budget_requests.budget_type', request()->budget_type);
            })
            ->when(request()->filled('fta_filter_payment_method'), function ($query) {
                $query->where(function($query) {
                    $query->whereHas('transactionPayments', function ($payments) {
                        $payments->where('method', request()->fta_filter_payment_method);
                    })->orWhere('budget_requests.payment_type2', request()->fta_filter_payment_method);
                });
            })
            ->when(request()->filled('fta_status'), function ($query) {
                $query->whereHas('ftaStatuses', function ($payments) {
                    $payments->where('id', request()->fta_status);
                });
            })
            ->when(request()->filled('status'), function ($query) {
                $query->whereHas('ftaStatuses', function ($payments) {
                    $payments->where('fta_status.status_id', request()->status);
                });
            })
            ->when(request()->filled('start_date'), function ($query) {
                $query->whereBetween(
                    'budget_requests.created_at',
                    [request()->start_date . ' 00:00:01', request()->end_date . ' 23:59:59']
                );
            });
    }

    public function updateSettle($query): array
    {
        $query->transactions()
            ->where('ref_no', $query->budget_no)
            ->update([
                'settlement_date' => request()->settlement_date
            ]);
        return [
            'success' => true,
            'msg'     => __('lang_v1.success')
        ];
    }

    public function changeStatusFta($id, $note = null): bool
    {
        $ftaStatus =  FtaStatus::query()->where('status_id', request()->status)->first();
        if (!blank($note)) {
            if ($ftaStatus->name == 'Incomplete') {
                $updateFta = BudgetRequests::where('id', $id)
                    ->update(['status_fta_id' => request()->status, 'note_incomplete' => $note]);
            } elseif ($ftaStatus->name == 'Needs Correction') {
                $updateFta = BudgetRequests::where('id', $id)
                    ->update(['status_fta_id' => request()->status, 'note_fta' => $note]);
            } else {
                $updateFta = BudgetRequests::where('id', $id)
                    ->update(['status_fta_id' => request()->status]);
            }
        } else {
            $updateFta = BudgetRequests::where('id', $id)
                ->update(['status_fta_id' => request()->status]);
        }
        return $updateFta;
    }

    public function calculateSchedulePayments($setDate): string
    {
        $currentDate = Carbon::createFromFormat('Y-m-d H:i:s', $setDate->budget_date_at);
        $nextTuesday = $currentDate->copy()->next('Tuesday');
        $nextThursday = $currentDate->copy()->next('Thursday');

        $nextTuesday->addWeek();
        $nextThursday->addWeek();
        $paymentDate = $nextTuesday;
        $paymentDate = $paymentDate->copy()->addDays(7);
        $nextWeekTuesday = $nextTuesday;
        if (!$nextWeekTuesday->isTuesday()) {
            $paymentDate = $nextThursday;
        }
        return $paymentDate->toDateString();
    }

    public function getFtaStatusByName($name): FtaStatus
    {
        return FtaStatus::withoutGlobalScope('isShow')
            ->where('name', $name)
            ->first();
    }
}
