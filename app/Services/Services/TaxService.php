<?php

namespace App\Services\Services;

use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\FTAController;
use App\Http\Controllers\TaxRateController;
use App\Transaction;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Budgeting\Http\Controllers\BudgetingController;

class TaxService
{
    public function __construct()
    {
        //
    }

    public function countableDashboard(): array
    {
        $baseQuery = Transaction::query()
            ->where('type', 'expense')
            ->whereHas('budgetRequest', function (Builder $query) {
                // Filter approval status
                $query->whereHas('budgetApproval', function($q) {
                    $q->where('approval_by_budget_creator', 3)
                    ->where('approval_by_budget_owner', 3)
                    ->where('approval_by_budget_controller', 3);
                })
                // Filter FTA status
                ->whereHas('ftaStatuses', function ($ftaStatusQuery) {
                    $ftaStatusQuery->whereIn('name', ['Verified', 'Verify To Payment', 'Needs Correction']);
                });


                // Permission checks
                $entitiesPermitted = auth()->user()->permitted_locations_entities();
                if ($entitiesPermitted != 'all' && auth()->user()->can('budgeting.approval_as_owner')) {
                    $query->whereIn('business_sites_id', $entitiesPermitted);
                }

                if (auth()->user()->hasAnyPermission(['budgeting.view_only_self'])) {
                    $query->where('created_by', auth()->id());
                }

                $query->groupBy('budget_no');
            });
        // dd($baseQuery->get());
        \Log::info('Raw Query: ' . vsprintf(str_replace('?', "'%s'", $baseQuery->toSql()), $baseQuery->getBindings()));
        // Count with tax
        $countWithTax = (clone $baseQuery)
            ->whereHas('budgetRequest', function($query) {
                $query->whereNotNull('tax_rate_id');
            })
            ->count();

        // Count without tax
        $countWithoutTax = (clone $baseQuery)
            ->whereHas('budgetRequest', function($query) {
                $query->whereNull('tax_rate_id');
            })
            ->count();

        return [
            'tax' => $countWithTax, 
            'non_tax' => $countWithoutTax
        ];
    }

    public function taxDatatable($query, Request $request): JsonResponse
    {
        return datatables()->eloquent($query)
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && !empty($request->search['value'])) {
                    $searchValue = $request->search['value'];
                    $query->where(function ($query) use ($searchValue) {
                        // Budget number search
                        $query->where('budget_requests.budget_no', 'LIKE', "%{$searchValue}%");

                        // Vendor name search
                        $query->orWhere(function($q) use ($searchValue) {
                            // For Employee (budget_type = 2)
                            $q->where(function($sq) use ($searchValue) {
                                $sq->where('budget_requests.budget_type', '2')
                                    ->whereRaw("LOWER(CONCAT(COALESCE(employee.first_name,''),' ',COALESCE(employee.last_name,''))) LIKE ?",
                                        ['%'.strtolower($searchValue).'%']);
                            })
                                // For Vendor (budget_type != 2)
                                ->orWhere(function($sq) use ($searchValue) {
                                    $sq->where('budget_requests.budget_type', '!=', '2')
                                        ->where('contacts.supplier_business_name', 'LIKE', "%{$searchValue}%");
                                });
                        });
                    });
                }
            })
            ->editColumn('budget_no', function ($row) {
                return '<a data-href="' . action(
                        [TaxRateController::class, 'showDetails'],
                        ['id' => $row->id]
                    ) . '" class="edit_budget_status cursor-pointer" data-orig-value="' . '">
                ' . $row->budget_no . '
            </a>';
            })
            ->editColumn('status', function ($row) {
                $ftaStatus = $row->ftaStatuses->name;
                $statusName = $ftaStatus ?? 'None';
                return '<a data-href="' . action([FTAController::class, 'status'], ['id' => $row->id, 'type' => 'tax_system']) . '" 
                data-container=".verify_status" 
                class="btn-modal show_status cursor-pointer">' . $statusName . '</a>';
            })
            ->editColumn('status_payment', function ($row) {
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
                    'type' => 'budget', 'className' => 'edit_budget_status cursor-pointer'
                ]);
            })
            ->editColumn('approval_creator', function ($row) {
                if (auth()->user()->can('budgeting.approval_as_creator')) {
                    return '<a data-href="' . action(
                            [BudgetingController::class, 'changeStatusApprovalCreator'],
                            ['id' => $row->id]
                        ) . '" class="edit_budget_status_creator cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                <span class="label" style="background-color:' . $row->approval_color_creator . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
                    ' . $row->approval_name_creator . '
                </span>
            </a>';
                }
                return '<span class="label" style="background-color:' . $row->approval_color_creator . ';" >
                ' . $row->approval_name_creator . '
            </span>';
            })
            ->editColumn('approval_owner', function ($row) {
                if (auth()->user()->can('budgeting.approval_as_owner')) {
                    return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalOwner'], ['id' => $row->id]) . '" 
                    class="edit_budget_status_owner cursor-pointer" 
                    data-orig-value="' . $row->status . '" 
                    data-status-name="' . $row->status . '">
                    <span class="label" style="background-color:' . $row->approval_color_owner . '; 
                        font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; 
                        display: inline-block; text-align: center; border-radius: 1.5em" >
                        ' . $row->approval_name_owner . '
                    </span>
                </a>';
                }
                return '<span class="label" style="background-color:' . $row->approval_color_owner . ';" >
                ' . $row->approval_name_owner . '
            </span>';
            })
            ->editColumn('approval_controller', function ($row) {
                if (auth()->user()->can('budgeting.approval_as_controller')) {
                    return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalController'], ['id' => $row->id]) . '" 
                    class="edit_budget_status_controller cursor-pointer" 
                    data-orig-value="' . $row->status . '" 
                    data-status-name="' . $row->status . '">
                    <span class="label" style="background-color:' . $row->approval_color_controller . '; 
                        font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; 
                        display: inline-block; text-align: center; border-radius: 1.5em" >
                        ' . $row->approval_name_controller . '
                    </span>
                </a>';
                }
                return '<span class="label" style="background-color:' . $row->approval_color_controller . ';" >
                ' . $row->approval_name_controller . '
            </span>';
            })
            ->editColumn('report_documents', function ($row) {
                if (blank($row->attachments ?? [])) {
                    return '<a data-href="' . action([BudgetingController::class, 'uploadAttachments'], ['id' => $row->id ?? 0]) . '" 
                    class="edit_budget_status_controller cursor-pointer" 
                    data-orig-value="' . $row->status . '" 
                    data-status-name="' . $row->status . '">
                    <span class="label" style="background-color:' . $row->approval_color_controller . ';" 
                        title="" >
                        ' . (blank($row->attachments) ? "Waiting upload" : "Uploaded") . '
                    </span>
                </a>';
                }
                return '<span title="">' . 'Uploaded' . '<span>';
            })
            ->editColumn('amount', '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>')
            ->editColumn('final_total', '<span class="amount" data-orig-value="{{$final_total}}">@format_currency($final_total)</span>')
            ->editColumn('date', '{{@format_datetime($date)}}')
            ->editColumn('tax_rate_name', function ($row) {
                if (is_null($row->tax_rate_id)) {
                    return '<span class="badge" style="background-color:#fb3636"> No Tax</span>';
                }
                return '<span title="' . $row->tax_rate_name . '">' . $row->tax_rate_code . '<span>';
            })
            ->setRowClass(function ($row) {
                return is_null($row->tax_rate_id) ? 'bg-danger' : '';
            })
            ->addColumn('vendor_name', function ($row) {
                return $row->budget_type == '2' ?
                    optional($row->userContact)->first_name . ' ' . optional($row->userContact)->last_name :
                    optional($row->contact)->supplier_business_name;
            })
            ->addColumn('vendor_email', function ($row) {
                return $row->budget_type == '2' ?
                    optional($row->userContact)->email :
                    optional($row->contact)->email;
            })
            ->addColumn('vendor_phone_number', function ($row) {
                return $row->budget_type == '2' ?
                    optional($row->userContact)->contact_number :
                    optional($row->contact)->mobile;
            })
            ->addColumn('vendor_tax_number', function ($row) {
                if ($row->budget_type == '2') {
                    $bank_details = json_decode(optional($row->userContact)->bank_details);
                    return optional($bank_details)->tax_payer_id;
                }
                return optional($row->contact)->tax_number;
            })
            ->addColumn('vendor_bank_name', function ($row) {
                if ($row->budget_type == '2') {
                    $bank_details = json_decode(optional($row->userContact)->bank_details);
                    return optional($bank_details)->bank_name;
                }
                return optional($row->contact)->custom_field2;
            })
            ->addColumn('vendor_bank_accounts', function ($row) {
                if ($row->budget_type == '2') {
                    $bank_details = json_decode(optional($row->userContact)->bank_details);
                    return optional($bank_details)->account_number;
                }
                return optional($row->contact)->custom_field1;
            })
            ->addColumn('vendor_bank_account_holder', function ($row) {
                if ($row->budget_type == '2') {
                    $bank_details = json_decode(optional($row->userContact)->bank_details);
                    return optional($bank_details)->account_holder_name;
                }
                return optional($row->contact)->custom_field3;
            })
            ->rawColumns([
                'action', 'budget_no', 'amount', 'final_total', 'tax_rate_name', 'date',
                'status', 'status_payment', 'vendor_name', 'approval_creator',
                'approval_owner', 'approval_controller', 'report_documents'
            ])
            ->toJson();
    }

    /**
     * @throws Exception
     */
    public function taxBudgetRequestDatatable($query): JsonResponse
    {
        return datatables()->eloquent($query)
            ->editColumn('budget_no', function ($row) {
                return '<a data-href="' . action(
                    [TaxRateController::class, 'showDetails'],
                    ['id' => $row->id]
                ) . '" class="edit_budget_status cursor-pointer" data-orig-value="' . '">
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
                    return '<a data-href="' . action(
                        [
                            BudgetingController::class, 'changeStatusApprovalCreator'
                        ],
                        ['id' => $row->id]
                    ) . '" class="edit_budget_status_creator cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_creator . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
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
                    return '<a data-href="' . action(
                        [
                            BudgetingController::class, 'changeStatusApprovalOwner'
                        ],
                        ['id' => $row->id]
                    ) . '" class="edit_budget_status_owner cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_owner . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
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
                    return '<a data-href="' . action(
                        [
                            BudgetingController::class, 'changeStatusApprovalController'
                        ],
                        ['id' => $row->id]
                    ) . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_controller . '; font-size: 0.8em; padding: 0.75em 0.75em; width: 75%; display: inline-block; text-align: center; border-radius: 1.5em" >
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
                'date',
                '{{@format_datetime($date)}}'
            )->editColumn('tax_rate_name', function ($row) {
                return '<span title="' . $row->tax_rate_name . '">' . $row->tax_rate_code . '<span>';
            })->setRowClass(function ($row) {
                return is_null($row->tax_rate_id) ? 'bg-danger' : '';
            })
            ->addColumn('vendor_name', function ($row) {
                $name = $row->budget_type == '2' ? optional($row->userContact)->first_name . ' ' . optional($row->userContact)->last_name : null;
                return $row->budget_type == '2' ? $name : optional($row->contact)->supplier_business_name;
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
            ->rawColumns([
                'budget_no', 'amount', 'tax_rate_name', 'date', 'status', 'vendor_name', 'approval_creator',
                'approval_owner', 'approval_controller', 'report_documents'
            ])
            ->make();
    }
}
