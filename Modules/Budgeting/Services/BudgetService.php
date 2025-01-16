<?php

namespace Modules\Budgeting\Services;

use App\BudgetApprovalHistory;
use App\Business;
use App\BusinessUnits;
use App\Contact;
use App\Enums\ApprovalStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\FtaStatus;
use App\Services\CoreServices;
use App\Services\Services\FTAService;
use App\Transaction;
use App\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Modules\Accounting\Entities\Budget;
use Modules\Accounting\Entities\Category;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Accounting\Entities\PaymentDetail;
use Modules\Accounting\Entities\TaxRate;
use Modules\Budgeting\Entities\BudgetApprovals;
use Modules\Budgeting\Entities\BudgetApprovalStatus;
use Modules\Budgeting\Entities\BudgetDetail;
use Modules\Budgeting\Entities\BudgetRequestDetail;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Entities\BudgetUserPermissions;
use Modules\Budgeting\Entities\ShareBillRate;
use Modules\Budgeting\Notifications\NotifyBudgetCreator;
use Modules\Budgeting\Notifications\NotifyUserRequests;
use Modules\Budgeting\Services\BudgetingServices\BudgetViewDataService;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetDataTableService;
use phpDocumentor\Reflection\Types\Collection;

class BudgetService
{
    private mixed $starting_month;
    private mixed $financial_year;

    public const DEFAULT_APPROVAL_REQUEST = 1;
    public const DEFAULT_APPROVAL_CREATOR = 3;
    public BudgetViewDataService $viewData;

    public function __construct($starting_month = '', $financial_year = '')
    {
        $this->starting_month = $starting_month;
        $this->financial_year = $financial_year;
        $this->viewData = (new BudgetViewDataService());
    }

    public function getChartOfAccountForBudgeting($payload)
    {
        if ($payload['type'] == 'budget_request') {
            // $budgets = Budget::query()
            //     ->where('financial_year', \Illuminate\Support\Carbon::now()->year)
            //     ->where('business_entities_id', $payload['business_entities_id'])
            //     ->where('business_sites_id', $payload['business_sites_id'])
            //     ->where('business_units_id', $payload['business_units_id'])
            //     ->doesntHave('budgetDetails.budgetApprovalHistory')
            //     ->with([
            //         'budgetDetails' => function ($query) {
            //             $query->where('status_id', ApprovalStatusEnum::APPROVED);
            //         },
            //     ])
            //     ->get();
            // $coaIds = collect($budgets)->pluck('chart_of_account_id')->toArray();

            $budgets = BudgetApprovalHistory::withTrashed()
                ->where('year', $payload['year'])
                // ->where('month', $payload['month'])
                ->where('business_entities_id', $payload['business_entities_id'])
                ->where('business_sites_id', $payload['business_sites_id'])
                // ->where('business_units_id', $payload['business_units_id'])
                ->when($payload['business_units_id'], function ($q) use ($payload) {
                    $q->where('business_units_id', $payload['business_units_id']);
                })
                //ditambahkan caategory id 20240808
                ->where('category_id', $payload['category_id'])
                ->where('approval_by_budget_controller', (int) ApprovalStatusEnum::APPROVED)
                ->get();

            $coaIds = collect($budgets)->pluck('coa_id')->toArray();
            $query = ChartOfAccount::query()
                ->select(\Illuminate\Support\Facades\DB::raw(
                    "IF(id IS NULL OR id='', name, IF(gl_code IS NULL OR gl_code='', name, CONCAT(name, ' (', gl_code, ')'))) AS name,
                    id, business_id, business_entities_id, business_sites_id, business_units_id"
                ))
                ->whereIn('id', $coaIds);
        } else if ($payload['type'] == 'budget') {
            $query = (new CoreServices())->getChartOfAccount($payload)
                ->whereNotNull('gl_code')
                ->whereHas('coaSubs')
                ->orWhere(function ($query) {
                    return $query->orDoesntHave('coaHasLocations')->whereHas('coaSubs');
                })
                ->select(DB::raw("IF(id IS NULL OR id='', name, IF(gl_code IS NULL OR gl_code='', name, CONCAT(name, ' (', gl_code, ')'))) AS name, id, business_id, business_entities_id, business_sites_id, business_units_id"))
                ->whereNotNull('gl_code');
        } else {
            $query = (new CoreServices())->getChartOfAccount($payload)
                ->whereNotNull('gl_code')
                ->select(DB::raw("IF(id IS NULL OR id='', name, IF(gl_code IS NULL OR gl_code='', name, CONCAT(name, ' (', gl_code, ')'))) AS name, id, business_id, business_entities_id, business_sites_id, business_units_id"))
                ->orDoesntHave('coaHasLocations')
                ->whereNotNull('gl_code');
        }

        return $query->pluck('name', 'id');
    }

    public static function getCurrentFinancialYear($start_month): string
    {
        $current_month = date('Y-m');
        $financial_year_starts = date('Y') . '-' . $start_month;
        $previous_financial_year_starts = date('Y-m', strtotime("-1 year", strtotime($financial_year_starts)));

        $financial_year =
            (strtotime($current_month) < strtotime($financial_year_starts)) ?
            date('Y', strtotime($previous_financial_year_starts)) :
            date('Y', strtotime($financial_year_starts));

        return $financial_year;
    }

    public function setStartingMonth($starting_month): static
    {
        $this->starting_month = $starting_month;
        return $this;
    }

    public function getRejectedStatus(): BudgetApprovalStatus
    {
        return BudgetApprovalStatus::where('name', 'Rejected')->first();
    }

    public function createBudgetApprovalHistory($budgetApproval, string|null $changeBy, string|null $note, null|array $data = null)
    {
        BudgetApprovalHistory::where('budget_approval_id', $budgetApproval->id)->delete();

        $budgetApprovalHistory = collect($budgetApproval)
            ->put('note', $note ?? null)
            ->put('change_by', $changeBy ?? null)
            ->put('data', $data ?? null)
            ->put('budget_approval_id', $budgetApproval->id ?? null)
            ->put('created_by', auth()->user()->id)
            ->except([
                'id',
                'budget_approval_history',
                "deleted_at",
                "created_at",
                "update_at"
            ])
            ->toArray();

        BudgetApprovalHistory::create($budgetApprovalHistory);
    }

    public function createBudgetDetailApprovalHistory($budgetDetailHistories, $approval, $changeBy = null, $note = null)
    {
        // query dari id $budgetDetailHistories ke approval histories yg approval_by_budget_controller === 1
        // reduce ddari $budgetDetailHistories beerdaassarkan hassil querey ddiatas dan tambaahkaan hasil query diatas dg sisa dari $budgetDetailHistories
        $budgetDetails = collect($budgetDetailHistories)->map(function ($budgetDetailHistory) use ($note, $changeBy, $approval) {
            $isExist = BudgetApprovalHistory::withTrashed()
                ->where('budget_id', $budgetDetailHistory['budget_id'])
                ->where('created_by', $budgetDetailHistory['created_by'])
                ->where('budget_detail_id', $budgetDetailHistory['id'])
                ->where('business_entities_id', $budgetDetailHistory['business_entities_id'])
                ->where('business_sites_id', $budgetDetailHistory['business_sites_id'])
                ->where('business_units_id', $budgetDetailHistory['business_units_id'])
                ->where('coa_id', $budgetDetailHistory['chart_of_account_id'])
                ->when(!empty($budgetDetailHistory['coa_sub_id']), function ($query) use ($budgetDetailHistory) {
                    $query->where('coa_sub_id', $budgetDetailHistory['coa_sub_id']);
                })
                ->where('category_id', $budgetDetailHistory['category_id'])
                ->when(!empty($budgetDetailHistory['expense_id']), function ($query) use ($budgetDetailHistory) {
                    $query->where('expense_id', $budgetDetailHistory['expense_id']);
                })
                ->where('year', $budgetDetailHistory['financial_year'])
                ->where('month', $budgetDetailHistory['financial_month'])
                ->where('approval_by_budget_controller', ApprovalStatusEnum::APPROVED)
                ->exists();

            if (!$isExist) {
                return collect($budgetDetailHistory)->only([
                    'budget_id',
                ])
                    ->put('id', \Str::uuid()->toString())
                    ->put('approval_by_budget_controller', $approval)
                    ->put('change_by', $changeBy)
                    ->put('created_by', $budgetDetailHistory['created_by'])
                    // ->put('note', $note)
                    ->put('budget_detail_id', $budgetDetailHistory['id'])
                    ->put('year', $budgetDetailHistory['financial_year'])
                    ->put('month', $budgetDetailHistory['financial_month'])
                    ->put('coa_sub_id', $budgetDetailHistory['coa_sub_id'] ?? null)
                    ->put('coa_id', $budgetDetailHistory['chart_of_account_id'])
                    ->put('category_id', $budgetDetailHistory['category_id'])
                    ->put('expense_id', $budgetDetailHistory['expense_id'] ?? null)
                    ->put('business_entities_id', $budgetDetailHistory['business_entities_id'])
                    ->put('business_units_id', $budgetDetailHistory['business_units_id'])
                    ->put('business_sites_id', $budgetDetailHistory['business_sites_id'])
                    ->put('qty', $budgetDetailHistory['quantity'])
                    ->put('amount', $budgetDetailHistory['amount'])
                    ->put('note', $budgetDetailHistory['note'])
                    ->put('data', json_encode($budgetDetailHistory))
                    ->toArray();
            }
        })->toArray();

        if (count($budgetDetails) > 0) {
            // BudgetApprovalHistory::query()
            //->upsert($budgetDetails, ['budget_id', 'budget_detail_id', 'month', 'year', 'coa_id', 'coa_sub_id', 'business_entities_id', 'business_sites_id', 'business_units_id'], ['approval_by_budget_controller', 'note', 'change_by', 'data', 'qty', 'amount']);
            $uniqueColumns = [
                // 'created_by',
                'budget_id',
                'budget_detail_id',
                'month',
                'year',
                'coa_id',
                'coa_sub_id',
                'business_entities_id',
                'business_sites_id',
                'business_units_id'
            ];

            $updateColumns = [
                'approval_by_budget_controller',
                'note',
                'change_by',
                // 'created_by',
                'data',
                'qty',
                'amount'
            ];

            foreach ($budgetDetails as $detail) {
                // Build the query to check for existing records including soft-deleted ones
                $query = BudgetApprovalHistory::withTrashed();
                // $query = BudgetApprovalHistory::query();
                foreach ($uniqueColumns as $column) {
                    $query->where($column, $detail[$column]);
                }

                $existingRecord = $query->first();

                if ($existingRecord) {
                    // Restore the soft-deleted record if it exists
                    // if ($existingRecord->trashed()) {
                    //     $existingRecord->restore();
                    // }

                    // Update the existing record with new data
                    foreach ($updateColumns as $column) {
                        $existingRecord->$column = $detail[$column];
                    }
                    $existingRecord->save();
                } else {
                    // Insert the new record if it doesn't exist
                    BudgetApprovalHistory::create($detail);
                }
            }
        }
    }


    public function getMonths(): \Illuminate\Support\Collection
    {
        $first_month = $this->financial_year . '-' . $this->starting_month;

        $months = collect([
            $this->readableMonth($first_month)
        ]);

        //Init the first month
        $current_month = $first_month;

        // Iterate over the nex
        for ($i = 0; $i < 11; $i++) {
            $current_month = date('Y-m', strtotime("+1 months", strtotime($current_month)));
            $readable_month = $this->readableMonth($current_month);
            $months->push($readable_month);
        }

        return $months;
    }

    public function readableMonth($date): string
    {
        return date('F Y', strtotime($date));
    }

    public function quartelyBudgetToMonthly(array $months, int $quarter_budget, bool $eliminate_decimals): array
    {
        $monthly_budget = [];

        switch ($eliminate_decimals) {
            case true:
                $single_month = intdiv($quarter_budget, 3);
                $first_two_months = $single_month * 2;
                $last_month = $quarter_budget - $first_two_months;

                foreach ($months as $index => $month) {
                    $month_number = $index + 1;
                    if ($month_number == 3) {
                        $monthly_budget[$month] = $last_month;
                        break;
                    }
                    $monthly_budget[$month] = $single_month;
                }
                break;

            case false:
                $single_month = $quarter_budget / 3;
                foreach ($months as $month) {
                    $monthly_budget[$month] = $single_month;
                }
                break;
        }

        return $monthly_budget;
    }

    public function yearlyBudgetToMonthly(int $yearly_budget, bool $eliminate_decimals): array
    {
        $monthly_budget = [];

        switch ($eliminate_decimals) {
            case true:
                $single_month = intdiv($yearly_budget, 12);
                $first_eleven_months = $single_month * 11;
                $last_month = $yearly_budget - $first_eleven_months;

                for ($i = 1; $i <= 12; $i++) {
                    $month_number = "month_$i";
                    if ($i == 12) {
                        $monthly_budget[$month_number] = $last_month;
                        break;
                    }
                    $monthly_budget[$month_number] = $single_month;
                }
                break;

            case false:
                $single_month = $yearly_budget / 12;
                for ($i = 1; $i <= 12; $i++) {
                    $month_number = "month_$i";
                    $monthly_budget[$month_number] = $single_month;
                }
                break;
        }

        return $monthly_budget;
    }

    public function getAmountAndQty($payload)
    {
        return BudgetDetail::query()
            // ->select('budget_request_id', DB::raw('SUM(amount) as amount'), 'quantity', 'note')
            ->select('amount', 'quantity', 'note')
            ->where('business_entities_id', $payload['entities'])
            ->where('business_sites_id', $payload['sites'])
            ->where('chart_of_account_id', $payload['coa_id'])
            ->where('financial_year', $payload['year'])
            ->where('financial_month', $payload['month'])
            ->where('status_id', ApprovalStatusEnum::APPROVED)
            ->when($payload['units'], function ($query) use ($payload) {
                $query->where('business_units_id', $payload['units']);
            })
            // ->groupBy('budget_request_id')
            ->first();
    }

    public function getExpenseBudget($payload)
    {
        return Budget::query()
            ->select('expense_id', 'ec.id', 'ec.name')
            ->leftjoin('expense_categories as ec', 'budgets.expense_id', '=', 'ec.id')
            ->where('business_entities_id', $payload['entities_id'])
            ->where('business_sites_id', $payload['sites_id'])
            ->when($payload['units_id'], function ($q) use ($payload) {
                $q->where('business_units_id', $payload['units_id']);
            })
            ->where('category_id', $payload['category_id'])
            ->where('chart_of_account_id', $payload['chart_of_account_id'])
            ->where('financial_year', $payload['financial_year'])
            ->first();
    }

    public function getDetailBudgetRequest(): Builder
    {
        return BudgetRequests::query()
            ->fromUserDepartments()
            ->select(
                DB::raw('DATEDIFF(tc.due_date_at, budget_requests.created_at) as aging'),
                'budget_requests.id',
                // 'brd.business_units_id as units_id',
                'bl.name as entities_name',
                'bls.name as sites_name',
                'bu.name as units_name',
                'budget_requests.desc',
                'budget_requests.budget_type',
                'budget_requests.amount',
                'budget_requests.vendor_id',
                'budget_requests.employee_vendor_id',
                // 'brd.final_amount as amount',
                'budget_requests.note_incomplete',
                'budget_requests.note_fta',
                'tc.id as trx_id',
                'tc.payment_status',
                'tc.wht_percentage',
                'tc.final_total',
                'bt.name as budget_type_name',
                'it.name as invoice_type_name',
                'budget_requests.coa',
                'budget_requests.created_at as date',
                'budget_requests.status',
                'budget_requests.invoice_type',
                'coas.name as coa_name',
                'budget_requests.tax_rate_id',
                'tr.tax_object_desc as tax_rate_name',
                'tr.tax_object_code as tax_rate_code',
                'budget_requests.budget_no',
                'budget_requests.created_at as budget_date_at',
                'budget_requests.payment_type',
                'budget_statuses.status_id as status_id',
                'budget_statuses.name as status_name',
                'budget_statuses.color as status_color',
                'budget_approvals.approval_type',
                'budget_approvals.approval_by_budget_creator as approval_creator',
                'budget_approvals.approval_by_budget_owner as approval_owner',
                'budget_approvals.approval_by_budget_controller as approval_controller',
                'budget_approval_statuses.status_id as approval_status_id_creator',
                'budget_approval_statuses.color as approval_color_creator',
                'budget_approval_statuses.name as approval_name_creator',
                'budget_requests.created_by as created_by',
                'budget_requests.business_sites_id',
                'budget_requests.status_fta_id',
                'users.email as user_mail',
                'bo.status_id as approval_status_id_owner',
                'bo.color as approval_color_owner',
                'bo.name as approval_name_owner',
                'bc.status_id as approval_status_id_controller',
                'bc.color as approval_color_controller',
                'bc.name as approval_name_controller',
                'cat.name as department',
                DB::raw("CONCAT(IFNULL(ec.code,''),' - ',IFNULL(ec.name,'')) as expense"),
                DB::raw("CONCAT(COALESCE(users.surname, ''),' ',COALESCE(users.first_name, ''),' ',COALESCE(users.last_name,'')) as added_by")
            )
            // ->leftJoin('budget_request_details  as brd', 'budget_requests.id', '=', 'brd.budget_request_id')
            ->join('business_locations as bl', 'budget_requests.business_entities_id', '=', 'bl.id')
            ->join('business_locations_sites as bls', 'budget_requests.business_sites_id', '=', 'bls.id')
            ->leftJoin('chart_of_accounts as coas', 'budget_requests.coa', '=', 'coas.id')
            ->leftJoin('business_units as bu', 'budget_requests.business_units_id', '=', 'bu.id')
            ->leftJoin('users', 'budget_requests.created_by', '=', 'users.id')
            ->leftJoin('budget_statuses', 'budget_requests.status', '=', 'budget_statuses.status_id')
            ->leftJoin('budget_approvals', 'budget_requests.id', '=', 'budget_approvals.budget_id')
            ->leftJoin('budget_approval_statuses', 'budget_approvals.approval_by_budget_creator', '=', 'budget_approval_statuses.status_id')
            ->leftJoin('budget_approval_statuses as bo', 'budget_approvals.approval_by_budget_owner', '=', 'bo.status_id')
            ->leftJoin('budget_approval_statuses as bc', 'budget_approvals.approval_by_budget_controller', '=', 'bc.status_id')
            ->leftJoin('categories as cat', 'budget_requests.category_id', '=', 'cat.id')
            ->leftJoin('tax_rates as tr', 'budget_requests.tax_rate_id', '=', 'tr.id')
            ->leftJoin('transactions as tc', 'tc.ref_no', '=', 'budget_requests.budget_no')
            ->leftjoin('budget_types as  bt', 'budget_requests.budget_type', '=', 'bt.id')
            ->leftjoin('invoice_types as it', 'budget_requests.invoice_type', '=', 'it.id')
            ->leftjoin('expense_categories as ec', 'budget_requests.expense_id', '=', 'ec.id')
            // ->where('budget_requests.created_by', $userId)
            ->whereNull('budget_requests.deleted_at')
            // ->with(['approval', 'budgetRequestDetails'])
            ->groupBy('budget_no')
            // ->groupBy('brd.id')
            ->orderBy('budget_requests.id', 'desc');
    }

    public function getDetailBudgetRequestTreasury(): Builder
    {
        return BudgetRequests::query()
            ->whereNull('budget_requests.deleted_at')
            ->with(['approval'])
            ->select(
                DB::raw('DATEDIFF(tc.due_date_at, budget_requests.created_at) as aging'),
                'budget_requests.id as id',
                'bl.name as entities_name',
                'categories.name as categories_name',
                'bls.name as sites_name',
                'bu.name as units_name',
                'budget_requests.desc',
                'budget_requests.budget_type',
                'budget_requests.amount',
                'tc.final_total',
                'budget_requests.coa',
                'budget_requests.created_at as date',
                'budget_requests.status',
                'budget_requests.invoice_type',
                'coas.name as coa_name',
                'budget_requests.tax_rate_id',
                'bt.name as budget_type_name',
                'it.name as invoice_type_name',
                'tr.tax_object_desc as tax_rate_name',
                'tr.tax_object_code as tax_rate_code',
                'budget_requests.budget_no',
                'budget_requests.vendor_id',
                'budget_requests.employee_vendor_id',
                'budget_requests.created_at as budget_date_at',
                'budget_requests.payment_type',
                'budget_statuses.status_id as status_id',
                'budget_statuses.name as status_name',
                'budget_statuses.color as status_color',
                'budget_approvals.approval_type',
                'budget_approvals.approval_by_budget_creator as approval_creator',
                'budget_approvals.approval_by_budget_owner as approval_owner',
                'budget_approvals.approval_by_budget_controller as approval_controller',
                'budget_approval_statuses.color as approval_color_creator',
                'budget_approval_statuses.name as approval_name_creator',
                'budget_requests.created_by as created_by',
                'budget_requests.business_sites_id',
                'budget_requests.status_fta_id',
                'users.email as user_mail',
                'bo.color as approval_color_owner',
                'bo.name as approval_name_owner',
                'bc.color as approval_color_controller',
                'bc.name as approval_name_controller',
                DB::raw("CONCAT(COALESCE(users.surname, ''),' ',COALESCE(users.first_name, ''),' ',COALESCE(users.last_name,'')) as added_by"),
                DB::raw("
                    CASE
                        WHEN GROUP_CONCAT(tc.payment_status) LIKE '%" . PaymentStatusEnum::DOE . "%' THEN 1
                        ELSE 2
                    END as status_priority
                ")
            )
            ->leftjoin('business_locations as bl', 'budget_requests.business_entities_id', '=', 'bl.id')
            ->leftJoin('business_locations_sites as bls', 'budget_requests.business_sites_id', '=', 'bls.id')
            ->leftJoin('chart_of_accounts as coas', 'budget_requests.coa', '=', 'coas.id')
            ->leftJoin('business_units as bu', 'budget_requests.business_units_id', '=', 'bu.id')
            ->leftJoin('users', 'budget_requests.created_by', '=', 'users.id')
            ->leftJoin('categories', 'budget_requests.category_id', '=', 'categories.id')
            ->leftJoin('budget_statuses', 'budget_requests.status', '=', 'budget_statuses.status_id')
            ->leftJoin('budget_approvals', 'budget_requests.id', '=', 'budget_approvals.budget_id')
            ->leftJoin('budget_approval_statuses', 'budget_approvals.approval_by_budget_creator', '=', 'budget_approval_statuses.status_id')
            ->leftJoin('budget_approval_statuses as bo', 'budget_approvals.approval_by_budget_owner', '=', 'bo.status_id')
            ->leftJoin('budget_approval_statuses as bc', 'budget_approvals.approval_by_budget_controller', '=', 'bc.status_id')
            ->leftJoin('tax_rates as tr', 'budget_requests.tax_rate_id', '=', 'tr.id')
            ->leftJoin('transactions as tc', 'tc.ref_no', '=', 'budget_requests.budget_no')
            ->leftjoin('budget_types as  bt', 'budget_requests.budget_type', '=', 'bt.id')
            ->leftjoin('invoice_types as it', 'budget_requests.invoice_type', '=', 'it.id')
            ->groupBy('budget_no')
            ->orderBy('status_priority', 'asc')
            ->orderBy('tc.payment_status', 'desc')
            ->orderByRaw('DATEDIFF(tc.due_date_at, budget_requests.created_at) desc')
            ->orderBy('budget_requests.id', 'asc');
    }


    public function getListBudgetPlan()
    {
        return BudgetDetail::withTrashed()
            ->whereHas('budget', function (Builder $query) {
                $query->fromUserDepartments();
            })
            ->select(
                // 'budget_details.id',
                'bah.id',
                'cat.name as department',
                'budget_details.budget_id',
                'budget.category_id',
                'budget.expense_id',
                // 'bah.id as budget_detail_id',
                'budget_details.id as budget_detail_id',
                'bl.id as entities_id',
                'bl.id as business_entities_id',
                'bls.id as sites_id',
                'bls.id as business_sites_id',
                'bu.id as units_id',
                'bu.id as business_units_id',
                'coa.id as coa_id',
                'coa.id as chart_of_account_id',
                'coa_subs.id as coa_sub_id',
                'bl.name as entities_name',
                'bls.name as site_name',
                'bu.name as unit_name',
                'coa.name as coa_name',
                'coa_subs.name as coa_sub_name',
                'bah.amount',
                'budget_details.quantity',
                'budget_details.total',
                'budget_details.financial_year as financial_year',
                'budget_details.financial_month as financial_month',
                // 'bah.note_history as note',
                'budget_details.note',
                'bah.approval_by_budget_controller as status',
                'bah.approval_by_budget_controller as status_controller',
                'bas.name as status_name',
                'bas.color as status_color',
                DB::raw("CONCAT(IFNULL(ec.code,''),' - ',IFNULL(ec.name,'')) as expense"),
                'budget_details.created_at as created_at',
                'budget_details.updated_at as updated_at'
            )
            ->leftJoin('budgets as budget', 'budget_details.budget_id', '=', 'budget.id')
            ->leftJoin('business_locations as bl', 'budget_details.business_entities_id', '=', 'bl.id')
            ->leftJoin('business_locations_sites as bls', 'budget_details.business_sites_id', '=', 'bls.id')
            ->leftJoin('business_units as bu', 'budget_details.business_units_id', '=', 'bu.id')
            ->leftJoin('chart_of_accounts as coa', 'budget_details.chart_of_account_id', '=', 'coa.id')
            ->leftJoin('coa_subs as coa_subs', 'budget_details.coa_sub_id', '=', 'coa_subs.id')
            ->leftjoin('budget_approval_histories as bah', 'budget_details.id', '=', 'bah.budget_detail_id')
            // ->leftJoin('budget_approval_statuses as bas', 'bah.approval_by_budget_controller', '=', 'bas.status_id')
            ->leftJoin('budget_approval_statuses as bas', 'budget_details.status_id', '=', 'bas.status_id')
            ->leftJoin('categories as cat', 'budget.category_id', '=', 'cat.id')
            ->leftJoin('expense_categories as ec', 'budget.expense_id', '=', 'ec.id')
            ->whereNotNull('bah.business_entities_id')
            // ->where('bah.created_by', $userId)
            ->groupBy('budget_details.id', 'bah.business_entities_id', 'bah.business_sites_id', 'bah.business_units_id', 'bah.coa_id', 'bah.coa_sub_id', 'bah.year', 'bah.month', 'bah.amount')
            ->orderBy('bl.name', 'asc')
            ->orderBy('bls.name', 'asc')
            ->orderBy('bu.name', 'asc')
            ->orderBy('bah.year', 'desc')
            ->orderBy('bah.month', 'desc');
    }

    public function findTaxRate($id): Model|Builder|null
    {
        return TaxRate::query()->where('id', $id)->first();
    }

    /**
     * @param  array  $payloads
     * @param  string  $userId
     * @param  bool  $withValidation
     * @return array
     */
    public function createBudgetRequestData(array $payloads, string $userId, bool $withValidation = false): array
    {
        try {
            $firstData = collect($payloads['budget_requests'])->first();

            $budgetRequest = collect($firstData)
                ->except(['quantity', 'business_units_id', 'business_units_from_id'])
                ->put('business_units_id', $firstData['business_units_id'])
                ->toArray();
            // $statusFta = (new FTAService())->getFtaStatusByName('Unverified');
            $statusFta = (new FTAService())->getFtaStatusByName('Uploaded');

            $budgetRequest['status'] = 2;
            $budgetRequest['created_by'] = $userId;
            // $budgetRequest['expense_for'] = $budgetRequest['budget_type'] === 'advance' ? $budgetRequest['vendor_id'] : $userId;
            $budgetRequest['expense_for'] = $budgetRequest['budget_type'] != '2' ? $budgetRequest['vendor_id'] : $budgetRequest['employee_id'];
            $budgetRequest['status_fta_id'] = $statusFta->status_id;
            $budgetRequest['budget_no'] = $this->getBudgetNo();
            $budgetRequest['amount'] = collect($payloads['budget_requests'])->sum(function ($budgetRequest) {
                return $budgetRequest['quantity'] * $budgetRequest['amount'];
            });
            $businessUnitIds = collect($payloads['budget_requests'])->whereNotNull('business_units_id')->pluck('business_units_id')->toArray();
            $businessSiteIds = collect($payloads['budget_requests'])->pluck('business_sites_id')->toArray();
            if (count($payloads['budget_requests'][0]['split_units']) > 0) {
                $budgetRequest['is_split'] = 1;
            }

            $userPermissions = BudgetUserPermissions::query()
                ->select(['owner', 'creator', 'requester'])
                ->where('business_entities_id', $budgetRequest['business_entities_id'])
                ->whereIn('business_sites_id', $businessSiteIds)
                ->when($businessUnitIds, function ($query) use ($businessUnitIds) {
                    $query->whereIn('business_units_id', $businessUnitIds);
                })
                ->get();


            $approveList = $this->getApproveListData($userPermissions, true);
            $budgetRequest['is_has_permission'] = !blank($userPermissions);
            $budgetRequest['recipient'] = $approveList['creator'] ?? json_encode([]);
            $budgetRequest['recipient_owner'] = $approveList['owner'] ?? json_encode([]);
            $budgetRequest['recipient_controller'] = $approveList['requester'] ?? json_encode([]);

            return $budgetRequest;
        } catch (Exception $e) {
            throw new \RuntimeException($e->getMessage());
        }
    }

    /**
     * @param  array  $input
     * @param  string  $businessId
     * @param  string  $userId
     * @return BudgetRequests|null
     */
    public function create(array $input, string $businessId, string $userId): null|BudgetRequests
    {

        $saveBudgetRequest = BudgetRequests::create($input);
        // create budget split bill
        if ($input['tax_rate_id'] ?? false) {
            $tax = $this->findTaxRate($input['tax_rate_id']);
            $taxRate = ($input['is_npwp'] ?? false) ? $tax->amount : $tax->amount_non_npwp;
        } else {
            $taxRate = 0;
        }


        if ($saveBudgetRequest->is_split) {
            $shareBillRate = ShareBillRate::query()->whereIn('business_unit_id', $input['split_business_units'])
                ->where('category_id', $saveBudgetRequest->category_id)
                ->get();
            $budgetSplitBills = [];
            foreach ($input['split_business_units'] ?? [] as $id) {
                $tax = collect($shareBillRate)->where('business_unit_id', $id)->first();
                $budgetSplitBills[$id] = $tax->share_rate ?? 0;
            }
            $shareBillAmount = $this->viewData->calculateShares($budgetSplitBills, $saveBudgetRequest->amount);
        } else {
            $shareBillAmount = [$input['business_units_id'] => $saveBudgetRequest->amount];
        }

        $this->createTransaction(
            userId: $userId,
            budgetSplitBills: $input['split_business_units'] ?? [],
            businessId: $businessId,
            budgetRequest: $saveBudgetRequest,
            shareBillAmount: $shareBillAmount,
            taxRate: $taxRate
        );

        // -- saving for accounting mapping (currently move to when user budget controller approved)
        //$this->mappingToAccounting($saveBudgetRequest);

        // -- budgeting multi levels

        $this->createApproval(budgetId: $saveBudgetRequest->id, type: 'budget_requests');

        return $saveBudgetRequest;
    }

    public function createTransactionData(string $userId, array $budgetSplitBills, string $businessId, BudgetRequests $budgetRequest)
    {

        // $employeeId = $budgetRequest->budget_type === 'advance' ? $budgetRequest->vendor_id : null;
        $employeeId = $budgetRequest->budget_type === '2' ? $budgetRequest->employee_vendor_id : null;
        return [
            'business_entities_id' => $budgetRequest->business_entities_id,
            'business_units_id' => $budgetSplitBills['business_units_id'],
            'business_sites_id' => $budgetRequest->business_sites_id,
            'coa_id' => $budgetSplitBills['coa_id'],
            'ref_no' => $budgetRequest->budget_no,
            'business_id' => $businessId,
            'type' => 'expense',
            'status' => 'final',
            'due_date_at' => Carbon::now()->addDays($budgetRequest->payment_type == PaymentTypeEnum::STANDARD ? PaymentTypeEnum::STANDARD_DAY : PaymentTypeEnum::URGENT_DAY),
            'expense_category_id' => $budgetRequest->expense_id,
            'tax_id' => null,
            'contact_id' => $budgetSplitBills['contact_id'],
            'employee_vendor_id' => $budgetSplitBills['employee_vendor_id'],
            'is_npwp' => $budgetSplitBills['is_npwp'],
            'expense_for' => $budgetRequest->created_by ? $employeeId ?? $userId : null, //$budgetRequest->expense_id ?? null,
            'wht_tax_amount' =>  $budgetSplitBills['wht_tax_amount'],
            'wht_percentage' =>  $budgetSplitBills['wht_percentage'],
            'total_before_tax' => $budgetSplitBills['total_before_tax'],
            'final_total' => $budgetSplitBills['final_total'],
            'payment_status' => 'due',
            'created_by' => $userId,
            'created_at' => $budgetRequest->created_at,
            'updated_at' => $budgetRequest->updated_at,
            'transaction_date' => date('Y-m-d H:i:s')
        ];
    }

    private function createBudgetApproval() {}

    private function getApproveListData($userPermissions, $isJsonDecode = false): array
    {
        return collect($userPermissions)->reduce(function ($carry, $item) {
            collect($item)->each(function ($values, $key) use (&$carry) {
                $carry[$key] = isset($carry[$key])
                    ? collect(array_merge(json_decode($carry[$key], true), json_decode($values, true)))->unique()->toJson()
                    : $values;

                $carry[$key] = json_encode(collect(json_decode($carry[$key], true))->values()->toArray());
            })->values();

            return $carry;
        }, []);
    }


    public function verifySettingInput(array $inputs, string $userId, bool $withValidation = false): array
    {
        try {
            $input = collect($inputs)->only([
                'business_entities_id',
                'business_sites_id',
                'business_units_id',
                'creator',
                'owner',
                'requester',
            ])->toArray();


            if ($withValidation) {
                $validation = \Validator::make($input, [
                    'business_entities_id' => 'string|required',
                    'business_sites_id' => 'string|required',
                    // 'business_units_id' => 'string|required',
                    'business_units_id' => 'string|nullable',
                    'creator' => 'array|required',
                    'owner' => 'array|required',
                    'requester' => 'array|required',
                ]);

                $validation->validate();
            }


            $input['creator'] = $this->filterAApproveData($input['creator'] ?? []);
            $input['owner'] = $this->filterAApproveData($input['owner'] ?? []);
            $input['requester'] = $this->filterAApproveData($input['requester'] ?? []);

            $input['recipient'] = !blank($input['creator']) ? json_encode($input['creator']) : null;
            $input['recipient_owner'] = !blank($input['owner']) ? json_encode($input['owner']) : null;
            $input['recipient_controller'] = !blank($input['requester']) ? json_encode($input['requester']) : null;

            $input['status'] = 2;
            $input['created_by'] = $userId;
            return $input;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function createOrUpdateSetting(array $input) //: array
    {
        $userPermissions = BudgetUserPermissions::query()
            ->select(['id', 'owner', 'creator', 'requester'])
            ->where('business_entities_id', $input['business_entities_id'])
            ->where('business_sites_id', $input['business_sites_id'])
            // ->where('business_units_id', $input['business_units_id'])
            ->when($input['business_units_id'], function ($q) use ($input) {
                $q->where('business_units_id', $input['business_units_id']);
            })
            // ->first();
            ->get();

        // if ($userPermissions) {
        if (count($userPermissions) > 0) {
            // BudgetUserPermissions::query()
            //     ->where('business_entities_id', $input['business_entities_id'])
            //     ->where('business_sites_id', $input['business_sites_id'])
            //     // ->where('business_units_id', $input['business_units_id'])
            //     ->when($input['business_units_id'], function ($q) use ($input) {
            //         $q->where('business_units_id', $input['business_units_id']);
            //     })
            //     ->update([
            //         // 'owner' => $input['recipient'],
            //         // 'creator' => $input['recipient_owner'],
            //         'creator' => $input['recipient'],
            //         'owner' => $input['recipient_owner'],
            //         'requester' => $input['recipient_controller'],
            //     ]);
            foreach ($userPermissions as $userPermission) {
                BudgetUserPermissions::query()
                    ->where('id', $userPermission->id)
                    ->update([
                        // 'owner' => $input['recipient'],
                        // 'creator' => $input['recipient_owner'],
                        'creator' => $input['recipient'],
                        'owner' => $input['recipient_owner'],
                        'requester' => $input['recipient_controller'],
                    ]);
            }
        } else {
            BudgetUserPermissions::create([
                'business_sites_id' => $input['business_sites_id'],
                'business_units_id' => $input['business_units_id'],
                'business_entities_id' => $input['business_entities_id'],
                // 'owner' => $input['recipient'],
                // 'creator' => $input['recipient_owner'],
                'creator' => $input['recipient'],
                'owner' => $input['recipient_owner'],
                'requester' => $input['recipient_controller'],
            ]);
        }


        $output = [
            'success' => true,
            'msg' => __('Successfully added !'),
        ];

        return $output;
    }

    private function filterAApproveData(array $data): array
    {
        $filteredArray = array_filter($data, function ($value) {
            return $value !== null;
        });
        return collect($filteredArray)->filter(function ($data) {
            return !blank($data);
        })->unique()->values()->toArray();
    }

    public function getSplitBill(null|array $splitBusinessUnitIds, string $budgetRequestId): array
    {
        if (!blank($splitBusinessUnitIds)) {
            return collect($splitBusinessUnitIds)->map(function ($item) use ($budgetRequestId) {
                return [
                    'budget_request_id' => $budgetRequestId,
                    'business_unit_id' => $item,
                ];
            })->toArray();
        } else {
            return [];
        }
    }

    public function calculateShares(array $percentages, int $amount): array
    {

        // Normalize percentages to ensure the sum is 100%
        $totalPercentage = array_sum($percentages);
        $adjustment = 100 / $totalPercentage;

        // Calculate the shares
        $shares = [];
        foreach ($percentages as $friend => $percentage) {
            $normalizedPercentage = $percentage * $adjustment;
            $share = ($normalizedPercentage / 100) * $amount;
            $shares[$friend] = $share;
        }

        return $shares;
    }

    // public function createApproval($budgetId, $type, $data = null)
    public function createApproval($budgetRequest, $type, $data = null)
    {
        try {
            $budgetId = $budgetRequest->id;

            $approvalCreator = in_array($budgetRequest->created_by, json_decode($budgetRequest->recipient, true) ?? []) ? $this::DEFAULT_APPROVAL_CREATOR  : $this::DEFAULT_APPROVAL_REQUEST;
            $approvals = $this->getBudgetApproval(budgetId: $budgetId, type: $type, approvalCreator: $approvalCreator);
            $budgetApproval = BudgetApprovals::create($approvals);
        } catch (\Throwable $th) {
            throw $th->getMessage();
        }

        // the createApproval method to be comment because when approve budget  its also create approve history record to avoid redundant data and more clean and not to big record in approval history table
        // $this->createBudgetApprovalHistory(
        //     budgetApproval: $budgetApproval,
        //     changeBy: null,
        //     note: null,
        //     data: $data
        // );
    }

    public function getBudgetApproval(string $budgetId, string $type,  int $approvalCreator): array
    {
        // permision user
        return [
            'budget_id' => $budgetId,
            'approval_type' => $type,
            // 'approval_by_budget_creator' => $this::DEFAULT_APPROVAL_REQUEST,
            'approval_by_budget_creator' => $approvalCreator,
            'approval_by_budget_owner' => $this::DEFAULT_APPROVAL_REQUEST,
            'approval_by_budget_controller' => $this::DEFAULT_APPROVAL_REQUEST
        ];
    }

    private function getBudgetNo()
    {
        return 'BDT' . rand(1111, 9999) . date('Y');
    }

    public function updateBudgetTaxRate(string $budgetId, string $taxRateId, bool $isHasAccess)
    {
        $budgetRequest = BudgetRequests::where('id', $budgetId)->first();
        $budgetRequest->tax_rate_id = $taxRateId;
        if ($isHasAccess) {
            $budgetRequest->save();
        }

        return [
            'success' => true,
            'msg' => __("lang_v1.success")
        ];
    }

    public function updateBudgetShareAmount(string $budgetId, array $finalTotal, bool $isHasAccess)
    {

        $finalAmount = array_merge(...$finalTotal ?? []);
        $budgetRequest = BudgetRequests::where('id', $budgetId)->with('transactions:id,ref_no,business_units_id')->first();
        $transactionData = collect($budgetRequest->transactions)->map(function ($item) use ($finalAmount) {
            return [
                'final_total' => $finalAmount["\"$item->business_units_id\""],
                "business_units_id" => $item->business_units_id,
                "id" => $item->id
            ];
        })->toArray();

        if ($isHasAccess) {
            Transaction::upsert($transactionData, ['id']);
        }

        return [
            'success' => true,
            'msg' => __("lang_v1.success")
        ];
    }

    public function updateBudgetRequestTreasury($budgetId, $data, bool $isHasAccess)
    {
        $budgetRequest = BudgetRequests::where('id', $budgetId)
            // ->with('transactions')
            ->first();
        $transaction = Transaction::where('ref_no', $budgetRequest['budget_no'])->first();

        $budgetRequest['business_units_id'] = $data['unitsId'];
        $budgetRequest['category_id'] = $data['categoryId'];
        $transaction['business_units_id'] = $data['unitsId'];
        if ($isHasAccess) {
            $budgetRequest->save();
            $transaction->save();
        }
        return $budgetRequest;
    }

    public function updateBudgetRequestDataVerification($budgetId, $data, bool $isHasAccess)
    {
        \Log::debug('data', $data);

        /** masih ada PR jika vendorrnya digaanti di edit di menu data vereificaation makaa haarus query ke masteer vendor dan update dg data vendor teerbarau termaasuk merubah WHT  */
        $budgetRequest = BudgetRequests::where('id', $budgetId)
            ->with(['contact' => function ($query) {
                $query->with('taxRate');
            }, 'userContact:id,first_name,email,bank_details'])->first();
        $payloadBR = json_decode($budgetRequest);

        $BrDetail = null;
        if (!blank($data['BRDetailId'])) {
            $BrDetail = BudgetRequestDetail::where('id', $data['BRDetailId'])->firstOrFail();
            $BrDetail['coa_id'] = $data['coaId'];
            $BrDetail['coa_sub_id'] = $data['coaSubId'] ?? null;
            $BrDetail['amount'] = $data['amount'];
            $BrDetail['quantity'] = $data['quantity'];
            $BrDetail['final_amount'] = $data['finalAmount'];
        }

        $transaction = Transaction::where('ref_no', $budgetRequest['budget_no'])->first();
        $taxRate =  $data['isPPN'] == 'true' ? json_decode(TaxRate::where('id', 1)->first()) : null;
        $transaction['total_before_tax'] = $data['taxBasis'];
        // $transaction['total_before_tax'] = $data['taxBasis'] / 1.11; // perubahan sesuai meeting tgl 27 aug 2024 , ada di MoM

        if ($budgetRequest->budget_type == '2') {
            $isNpwpVendor = 1;
        } else {
            $isNpwpVendor = optional($budgetRequest->contact)->is_npwp ?? null;
        }

        $userContactTaxRate = null;
        if (!blank($payloadBR->user_contact)) {
            $bankDetails = json_decode($payloadBR->user_contact->bank_details);
            $userContactTaxRate = TaxRate::where('id', $bankDetails->tax_rate_id)->first();
        }

        $taxAmountByVendor = $isNpwpVendor == 1 ? $data['taxBasis'] * optional($taxRate)->amount : $data['taxBasis'] * optional($taxRate)->amount_non_npwp;
        $wht = 0;

        if(!empty($data['isAutoCalculateWht'])) {
            if ($budgetRequest->budget_type == '2') {
                // $wht = $data['finalAmount'] * optional($userContactTaxRate)->amount;
                // $wht = $data['taxBasis'] * optional($userContactTaxRate)->amount;
                $wht = $transaction['total_before_tax'] * optional($userContactTaxRate)->amount;
            } else {
                // $wht = $isNpwpVendor == 1 ? $data['finalAmount'] * optional(optional($payloadBR->contact)->tax_rate)->amount : $data['finalAmount'] * optional(optional($payloadBR->contact)->tax_rate)->amount_non_npwp;
                // $wht = $isNpwpVendor == 1 ? $data['taxBasis'] * optional(optional($payloadBR->contact)->tax_rate)->amount : $data['taxBasis'] * optional(optional($payloadBR->contact)->tax_rate)->amount_non_npwp;
                $wht = $isNpwpVendor == 1 ? $transaction['total_before_tax'] * optional(optional($payloadBR->contact)->tax_rate)->amount : $transaction['total_before_tax'] * optional(optional($payloadBR->contact)->tax_rate)->amount_non_npwp;
                $wht = optional($payloadBR->contact)->tax_rate ? $wht : 0;
            }
        } else {
            $wht = $data['customWhtTaxAmount'] ?? 0;
        }

        $budgetRequest['employee_name'] = $data['employeeName'];
        $budgetRequest['invoice_number'] = $data['invoiceNumber'];
        $budgetRequest['invoice_date'] = $data['invoiceDate'];
        $budgetRequest['vat_invoice_number'] = $data['vatInvoiceNumber'];
        $budgetRequest['business_entities_id'] = $data['entitiesId'];
        $budgetRequest['business_sites_id'] = $data['sitesId'];
        $budgetRequest['business_units_id'] = $data['unitsId'];
        if (!blank($data['coaId'])) {
            $budgetRequest['coa'] = $data['coaId'];
        }
        $budgetRequest['vendor_id'] = $budgetRequest->budget_type == '2' ? null : $data['vendor'];
        $budgetRequest['budget_type'] = $data['budgetType'];
        $budgetRequest['payment_type'] = $data['paymentType'];
        $budgetRequest['category_id'] = $data['categoryId'];
        // $budgetRequest['expense_id'] = $data['expenseId'];
        $budgetRequest['tax_rate_id'] =  $data['isPPN'] == 'true' ? optional($taxRate)->id : null;
        $budgetRequest['amount'] = $data['finalAmount'];
        $budgetRequest['desc'] = $data['desc'];

        $transaction['total_before_tax'] = $data['taxBasis'];
        // $transaction['total_before_tax'] = $data['taxBasis'] / 1.11; // perubahan sesuai meeting tgl 27 aug 2024 , ada di MoM
        $transaction['tax_amount'] = $data['isPPN'] == 'true' ? $taxAmountByVendor : 0;
        // $transaction['wht_tax_amount'] =  $data['taxWht'];
        $transaction['wht_tax_amount'] =  $wht;
        $transaction['is_custom_wht_tax_amount'] = empty($data['isAutoCalculateWht']) ? 1 : 0;
        $transaction['final_total'] = $transaction['total_before_tax'] + $transaction['tax_amount'] - $transaction['wht_tax_amount'];
        $transaction['tax_id'] = $data['isPPN'] == 'true' ? optional($taxRate)->id : null;
        $transaction['business_entities_id'] = $data['entitiesId'];
        $transaction['business_sites_id'] = $data['sitesId'];
        $transaction['business_units_id'] = $data['unitsId'];
        // $transaction['expense_category_id'] = $data['expenseId'];

        if ($isHasAccess) {
            $budgetRequest->save();
            if ($BrDetail) {
                $BrDetail->save();
            }
            $transaction->save();
        }
    }

    /**
     * @throws \Throwable
     */
    // public function mappingToAccounting($request): void
    public function mappingToAccounting($request)
    {
        DB::beginTransaction();

        try {
            $business = Business::where('id', session('business.id'))
                ->select('currency_id')->firstOrFail();
            $transaction_number = generateUniqueNumber();
            $transaction_type = "map_expense_budget_request_transaction_to_journal_entry";
            // $coaVendor = Contact::where('id', $request->vendor_id)->select('coa_id')->firstOrFail();
            $coaVendor = null;
            $taxRateUserContact = null;
            if ($request->budget_type == '2') {
                $bankDetails = json_decode(optional($request->userContact)->bank_details);
                $coaVendor = optional($bankDetails)->coa_id;
                $taxRateUserContact = optional($bankDetails)->tax_rate_id;
            } else {
                $coaVendor = optional($request->contact)->coa_id ?? null;
            }

            // -- new logic
            $journalEntry = JournalEntry::find($request->journal_id) ?? new JournalEntry();
            $payDetail = PaymentDetail::where('id', $journalEntry->payment_detail_id)
                ->firstOrCreate();

            if (!$journalEntry) {
                $journalEntry = new JournalEntry();
            }

            if (!$payDetail) {
                $payDetail = new PaymentDetail();
            }

            $invoiceAmount = [
                'created_by_id' => $request->created_by,
                'transaction_number' => $journalEntry->transaction_number ?? $transaction_number,
                'payment_detail_id' => $payDetail->id,
                'location_id' => $request->business_entities_id,
                'business_sites_id' => $request->business_sites_id,
                'business_units_id' => $request->business_units_id,
                'currency_id' => $business->currency_id,
                'chart_of_account_id' => $request->coa,
                'transaction_type' => $transaction_type,
                'date' => Carbon::now()->toDateString(),
                'month' => Carbon::now()->month,
                'year' => Carbon::now()->year,
                'debit' => $request->transactions[0]->total_before_tax,
                'manual_entry' => 0,
                'notes' => $request->desc,
            ];
            $ppn = null;

            if (!blank(optional($request->taxRate)->coa_id)) {
                $ppn = [
                    'created_by_id' => $request->created_by,
                    'transaction_number' => $journalEntry->transaction_number ?? $transaction_number,
                    'payment_detail_id' => $payDetail->id,
                    'location_id' => $request->business_entities_id,
                    'business_sites_id' => $request->business_sites_id,
                    'business_units_id' => $request->business_units_id,
                    'currency_id' => $business->currency_id,
                    'chart_of_account_id' => optional($request->taxRate)->coa_id ?? null,
                    'transaction_type' => $transaction_type,
                    'date' => Carbon::now()->toDateString(),
                    'month' => Carbon::now()->month,
                    'year' => Carbon::now()->year,
                    'debit' => $request->transactions[0]->tax_amount,
                    'is_ppn' => 1,
                    'manual_entry' => 0,
                    'notes' => $request->desc,
                ];
            }

            $pph = null;
            if ($request->budget_type == '2') {
                $taxRateAdvance = TaxRate::where('id', $taxRateUserContact)
                    ->select('id', 'coa_id', 'name', 'tax_object_desc', 'tax_object_code', 'amount', 'amount_non_npwp')
                    ->first();
                if (!blank($taxRateAdvance)) {
                    $pphName = $taxRateAdvance->name;
                    $pph = [
                        'created_by_id' => $request->created_by,
                        'transaction_number' => $journalEntry->transaction_number ?? $transaction_number,
                        'payment_detail_id' => $payDetail->id,
                        'location_id' => $request->business_entities_id,
                        'business_sites_id' => $request->business_sites_id,
                        'business_units_id' => $request->business_units_id,
                        'currency_id' => $business->currency_id,
                        'chart_of_account_id' => $taxRateAdvance->coa_id ?? null,
                        'transaction_type' => $transaction_type,
                        'date' => Carbon::now()->toDateString(),
                        'month' => Carbon::now()->month,
                        'year' => Carbon::now()->year,
                        'credit' => $request->transactions[0]->wht_tax_amount,
                        'is_pph' => 1,
                        'is_pph21' => $pphName == 'PPH21' ? 1 : 0,
                        'is_pph23' => $pphName == 'PPH23' ? 1 : 0,
                        'is_pph26' => $pphName == 'PPH26' ? 1 : 0,
                        'is_pph42' => $pphName == 'PPH4-2' ? 1 : 0,
                        'manual_entry' => 0,
                        'notes' => $request->desc,
                    ];
                }
            } else {
                if (!blank(optional(optional($request->contact)->taxRate)->coa_id)) {
                    $pphName = optional(optional($request->contact)->taxRate)->name;
                    $pph = [
                        'created_by_id' => $request->created_by,
                        'transaction_number' => $journalEntry->transaction_number ?? $transaction_number,
                        'payment_detail_id' => $payDetail->id,
                        'location_id' => $request->business_entities_id,
                        'business_sites_id' => $request->business_sites_id,
                        'business_units_id' => $request->business_units_id,
                        'currency_id' => $business->currency_id,
                        'chart_of_account_id' => optional(optional($request->contact)->taxRate)->coa_id ?? null,
                        'transaction_type' => $transaction_type,
                        'date' => Carbon::now()->toDateString(),
                        'month' => Carbon::now()->month,
                        'year' => Carbon::now()->year,
                        'credit' => $request->transactions[0]->wht_tax_amount,
                        'is_pph' => 1,
                        'is_pph21' => $pphName == 'PPH21' ? 1 : 0,
                        'is_pph23' => $pphName == 'PPH23' ? 1 : 0,
                        'is_pph26' => $pphName == 'PPH26' ? 1 : 0,
                        'is_pph42' => $pphName == 'PPH4-2' ? 1 : 0,
                        'manual_entry' => 0,
                        'notes' => $request->desc,
                    ];
                }
            }

            $totalPayment = [
                'created_by_id' => $request->created_by,
                'transaction_number' => $journalEntry->transaction_number ?? $transaction_number,
                'payment_detail_id' => $payDetail->id,
                'location_id' => $request->business_entities_id,
                'business_sites_id' => $request->business_sites_id,
                'business_units_id' => $request->business_units_id,
                'currency_id' => $business->currency_id,
                'chart_of_account_id' => $coaVendor,
                'transaction_type' => $transaction_type,
                'date' => Carbon::now()->toDateString(),
                'month' => Carbon::now()->month,
                'year' => Carbon::now()->year,
                'credit' => $request->transactions[0]->final_total,
                'is_to_be_paid' => 1,
                'manual_entry' => 0,
                'notes' => $request->desc,
            ];
            $data = collect([$invoiceAmount, $ppn, $pph, $totalPayment])->filter(function ($item) {
                return $item != null;
            })->values();

            // dirubah dg looping saat save jurnal karna ada 2 jurnal sebelumnya satu jurnal
            foreach ($data as $entryData) {
                $journalEntry = new JournalEntry();
                $journalEntry->fill($entryData);
                $journalEntry->save();
                Transaction::where('ref_no', $request->budget_no)
                    ->update(['journal_entry_id' => $journalEntry->id, 'journal_no' => $entryData['transaction_number']]);
                // $transaction = Transaction::where('ref_no', $request->budget_no)->firstOrFail();
                // $transaction_before = $transaction->replicate();
                // $transaction->journal_entry_id = $journalEntry->id;
                // $transaction->save();
                // Transaction::insert($transactions);
            }

            // $journalEntry->fill([
            //     'created_by_id' => $request->created_by,
            //     'transaction_number' => $journalEntry->transaction_number ?? $transaction_number,
            //     'payment_detail_id' => $payDetail->id,
            //     'location_id' => $request->business_entities_id,
            //     'business_sites_id' => $request->business_sites_id,
            //     'business_units_id' => $request->business_units_id,
            //     'currency_id' => $business->currency_id,
            //     'chart_of_account_id' => $request->coa,
            //     'transaction_type' => $transaction_type,
            //     'date' => Carbon::now()->toDateString(),
            //     'month' => Carbon::now()->month,
            //     'year' => Carbon::now()->year,
            //     'debit' => $request->amount,
            //     'manual_entry' => 0,
            //     'notes' => $request->desc,
            // ])->save();

            // -- Payment detail
            $payDetail->fill([
                'created_by_id' => $request->created_by,
                'payment_type_id' => 1,
                'transaction_type' => $transaction_type,
                'cheque_number' => null,
                'receipt' => null,
                'account_number' => null,
                'bank_name' => null,
                'routing_code' => null,
            ])->save();

            // Transaction::where('ref_no', $request->budget_no)->update(['journal_entry_id' => $journalEntry->id]);

            /* $today = date('Y-m-d');
             $journal_entry = new JournalEntry();
             $journal_entry->created_by_id = $request->created_by;
             $journal_entry->transaction_number = $transaction_number;
             $journal_entry->payment_detail_id = $payDetail->id;
             $journal_entry->location_id = $request->business_entities_id;
             $journal_entry->business_sites_id = $request->business_sites_id;
             $journal_entry->business_units_id = $request->business_units_id;
             $journal_entry->currency_id = $business->currency_id;
             $journal_entry->chart_of_account_id = $request->coa;
             $journal_entry->transaction_type = $transaction_type;
             $journal_entry->date = $today;
             $date = explode('-', $today);
             $journal_entry->month = $date[1];
             $journal_entry->year = $date[0];
             $map_type == 'credit' ?
                 $journal_entry->credit = $request->amount :
                 $journal_entry->debit = $request->amount;
             $journal_entry->manual_entry = 0;
             $journal_entry->notes = $request->desc;
             $journal_entry->save();

             Transaction::where('ref_no', $request->budget_no)->update(['journal_entry_id' => $journal_entry->id]);*/

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function validatePayloadBudget(array $payload): array
    {
        $identity = [
            //            "report_range" => 'required|string' ,
            "chart_of_account_id" => 'required|string',
            "financial_year" => 'required|string',
            "business_units_id" => 'required|string',
            "business_sites_id" => 'required|string',
            "business_entities_id" => 'required|string',
        ];

        $payloadGroup = [
            //            'yearly' => [
            'yearly' => 'nullable|numeric|int',
            //        ],
            //            'monthly' => [
            "month_1" => 'nullable|numeric|int',
            "month_2" => 'nullable|numeric|int',
            "month_3" => 'nullable|numeric|int',
            "month_4" => 'nullable|numeric|int',
            "month_5" => 'nullable|numeric|int',
            "month_6" => 'nullable|numeric|int',
            "month_7" => 'nullable|numeric|int',
            "month_8" => 'nullable|numeric|int',
            "month_9" => 'nullable|numeric|int',
            "month_10" => 'nullable|numeric|int',
            "month_11" => 'nullable|numeric|int',
            "month_12" => 'nullable|numeric|int',
            //            ],
            //            'quarterly' => [
            "quarter_1" => "nullable|numeric|int",
            "quarter_2" => "nullable|numeric|int",
            "quarter_3" => "nullable|numeric|int",
            "quarter_4" => "nullable|numeric|int",
            //            ],
            //            'semester' => [
            "semester_1" => "nullable|numeric|int",
            "semester_2" => "nullable|numeric|int",
            //            ]
        ];

        $identity = collect($identity);
        //        $payloadGroup = collect($payloadGroup[$payload['report_range']]);
        $rule = $identity->merge($payloadGroup)->toArray();
        return \Validator::make($payload, $rule)->validate();
    }

    public function calculateBudget(array $payload, string $businessId): array
    {

        $quarterlyAmounts = [
            1 => $payload["quarter_1"] ?? 0,
            2 => $payload["quarter_2"] ?? 0,
            3 => $payload["quarter_3"] ?? 0,
            4 => $payload["quarter_4"] ?? 0,
        ];

        $semesterAmounts = [
            1 => $payload["semester_1"] ?? 0,
            2 => $payload["semester_2"] ?? 0,
        ];

        for ($i = 1; $i <= 12; $i++) {
            $payload["month_$i"] = $payload["month_$i"] ?? 0;
        }
        // Determine the total amount for balance calculation

        // Calculate monthly values based on total
        if ($payload["report_range"] === "monthly") {
            $months = [];
            // Distribute yearly amount evenly across months
            for ($i = 1; $i <= 12; $i++) {
                $months[] = "month_$i";
            }
            $payload["yearly"] = collect($payload)->only($months)->sum();
        }

        // Calculate for "quarterly" report range
        if ($payload["report_range"] === "quarterly") {
            $total = array_sum($quarterlyAmounts);
            $payload["yearly"] = array_sum($quarterlyAmounts);

            // Distribute quarterly amounts across months
            for ($quarter = 1; $quarter <= 4; $quarter++) {
                $quarterlyAmount = $quarterlyAmounts[$quarter];
                $monthlyAmount = floor($quarterlyAmount / 3);

                // Distribute the monthly amount across the corresponding months
                for ($month = ($quarter - 1) * 3 + 1; $month <= $quarter * 3; $month++) {
                    $payload["month_$month"] += $monthlyAmount;
                }

                // Distribute the remaining amount evenly across the months
                $remainingAmount = $quarterlyAmount % 3;
                for ($i = 1; $i <= $remainingAmount; $i++) {
                    $payload["month_" . (($quarter - 1) * 3 + $i)] += 1;
                }
            }
        }

        // Calculate for "semester" report range
        if ($payload["report_range"] === "semester") {
            $payload["yearly"] = array_sum($semesterAmounts);
            $total = array_sum($semesterAmounts);
            // Distribute semester amounts across months
            for ($semester = 1; $semester <= 2; $semester++) {
                $semesterAmount = $semesterAmounts[$semester];
                $monthlyAmount = floor($semesterAmount / 6);

                // Distribute the monthly amount across the corresponding months
                for ($month = ($semester - 1) * 6 + 1; $month <= $semester * 6; $month++) {
                    $payload["month_$month"] += $monthlyAmount;
                }

                // Distribute the remaining amount evenly across the months
                $remainingAmount = $semesterAmount % 6;
                for ($i = 1; $i <= $remainingAmount; $i++) {
                    $payload["month_" . (($semester - 1) * 6 + $i)] += 1;
                }
            }
        }

        // Calculate for "yearly" report range
        if ($payload["report_range"] === "yearly") {
            $total = intval($payload["yearly"] ?? 0);
            $payload["yearly"] = $total;

            // Distribute yearly amount evenly across months
            $monthlyAmount = floor($total / 12);
            for ($i = 1; $i <= 12; $i++) {
                $payload["month_$i"] += $monthlyAmount;
            }

            // Distribute the remaining amount evenly across the months
            $remainingAmount = $total % 12;
            for ($i = 1; $i <= $remainingAmount; $i++) {
                $payload["month_$i"] += 1;
            }
        }

        //        dd(collect($payload)->put('business_id', $businessId)->except(['report_range'])->toArray());
        return collect($payload)->put('business_id', $businessId)->except(['report_range'])->toArray();
    }


    public function validateHasUploadedDocument($payload)
    {
        $isExistBudgetRequests = BudgetRequests::query()
            ->where('business_units_id', $payload['business_units_id'])
            ->where('business_sites_id', $payload['business_sites_id'])
            ->where('business_entities_id', $payload['business_entities_id'])
            ->where('created_by', $payload['created_by'])
            ->whereNull('deleted_at')->first();

        if ($isExistBudgetRequests) {
            $emptyAttachment = BudgetRequests::query()
                ->doesntHave('attachments')
                ->with('createdBy')
                ->whereNull('deleted_at')
                ->where('business_units_id', $payload['business_units_id'])
                ->first();

            if ($emptyAttachment) {
                throw new Exception(
                    'cannot create budget request, user '
                        . ($emptyAttachment->createdBy->first_name ?? 'user_first_name')
                        // . ' - '
                        // . ($emptyAttachment->createdBy->last_name ?? 'user_last_name')
                        . ' not yet uploaded document on budget request number  #'
                        . ($emptyAttachment->budget_no ?? '-')
                );
            }
        }
    }

    /**
     * @throws Exception
     */
    public function validateBudgetAmount($payload)
    {
        Carbon::setLocale('id');
        $year = Carbon::now()->year;
        $month = Carbon::now()->month;
        $rowMonth = 'month_' . $month;
        $rowQuarter = 'quarter_' . ceil($month / 3);
        $rowSemester = 'semester_' . ceil($month / 2);

        $budget = $this->viewData->getReportUsedBudgetMonthly(
            year: $year,
            site: $payload['business_sites_id'],
            entity: $payload['business_entities_id'],
            unit: $payload['business_units_id'],
            coaId: $payload['coa'],
            month: $month
        );

        $totalBudgetUsed = $payload['amount'] ?? 0;
        if (!blank($budget)) {
            $totalBudgetUsed = $totalBudgetUsed + $budget->total_amount;
        }

        $budgetPlan = $this->viewData->getBudgetPlan(
            coaId: $payload['coa'],
            year: $year,
            unit: $payload['business_units_id'],
            entity: $payload['business_entities_id'],
            site: $payload['business_sites_id']
        );


        // Validate if budget plan not found
        if (blank($budgetPlan ?? null)) {
            throw new Exception('Budget Plan for this COA not Found');
        }

        // Validate if budget plan not been seet
        $isDefault = !(($budgetPlan->budgetPlan->id ?? false));
        if ($isDefault) {
            $date = Carbon::now()->month($month)->getTranslatedMonthName() . ' ' . $year . ' ';
            throw new Exception(
                'Budget Plan for COA '
                    . $budgetPlan->name
                    . 'on '
                    . $date
                    . ' is not been set . Please set the budget for '
                    . $date
            );
        }

        //        dd( $budgetPlan->budgetPlan->month_12);
        // Validate if budget request higer than budget plan
        $totalBudgetPlan = ($budgetPlan->budgetPlan->$rowMonth ?? 0)
            + ($budgetPlan->budgetPlan->$rowQuarter ?? 0)
            + ($budgetPlan->budgetPlan->$rowSemester ?? 0)
            + ($budgetPlan->budgetPlan->yearly ?? 0);

        $isHigherThanBudgetPlan = $totalBudgetUsed > $totalBudgetPlan;
        if ($isHigherThanBudgetPlan) {
            $date = Carbon::now()->month($month)->getTranslatedMonthName() . ' ' . $year . ' ';
            throw new Exception(

                'Your request is rejected, '
                    . ' higher ('
                    . number_format($totalBudgetUsed - $budgetPlan->budgetPlan->$rowMonth)
                    . ') than budget limit on COA '
                    . $budgetPlan->name
                    . ', '
                    . $date
                    . ', Budget Request for this COA already use '
                    . number_format($budget->total_amount ?? 0)
                    . ', Your Request is '
                    . number_format($payload['amount'])
                    . ', Budget for this COA is '
                    . number_format($totalBudgetPlan)
                    . '. '
            );
        }
    }

    public function dashboardAnalytics($isFilter = null): Builder
    {
        // $query = $this->getDetailBudgetRequest()
        $query = BudgetRequests::query()
            ->distinct()
            ->leftJoin('expense_categories', 'expense_categories.id', '=', 'budget_requests.expense_id')
            ->leftJoin('budgets', 'budgets.chart_of_account_id', '=', 'budget_requests.coa')
            ->leftJoin('transactions', 'transactions.ref_no', '=', 'budget_requests.budget_no')
            ->leftJoin('chart_of_accounts', 'chart_of_accounts.id', '=', 'budget_requests.coa')
            ->whereHas('budget')
            ->whereHas('transactions', function ($query) {
                // $query->where('payment_status', 'paid');
                $query->where('ref_no', 'like', '%BDT%');
            })
            ->whereHas('chartOfAccount')
            ->where('transactions.ref_no', 'like', '%BDT%')
            // ->groupBy('budgets.category_id')
            ->groupBy('expense_categories.id')
            // ->orderBy('budgets.category_id')
            ->orderBy('expense_categories.code')
            ->orderBy('expense_categories.name')
            ->AddSelect(
                'expense_categories.code as expense_code',
                'expense_categories.name as expense_name',
                DB::raw('SUM(budgets.month_1 + budgets.month_2 + budgets.month_3 + budgets.month_4 + budgets.month_5 +
                                  budgets.month_6 + budgets.month_7 + budgets.month_8 + budgets.month_9 + budgets.month_10 +
                                  budgets.month_11 + budgets.month_12 + budgets.semester_1 + budgets.semester_2 +
                                  budgets.quarter_1 + budgets.quarter_2 + budgets.quarter_3 + budgets.quarter_4 +
                                  budgets.yearly) as sum_month'),
                DB::raw('SUM(budget_requests.amount) as budget_request_summary'),
                DB::raw('SUM(transactions.final_total) as actual_sum')
            );
        if ($isFilter == 'yes') {
            $query->where('expense_categories.id', request()->expense_id);
            // $query->where('budget_requests.business_entities_id', request()->entities_id);
            $query->when(request()->entities_id, function ($q) {
                $q->where('budget_requests.business_entities_id', request()->entities_id);
            });
            // $query->where('budget_requests.business_sites_id', request()->sites_id);
            $query->when(request()->sites_id, function ($q) {
                $q->where('budget_requests.business_sites_id', request()->sites_id);
            });
            // $query->where('budget_requests.business_units_id', request()->units_id);
            $query->when(request()->units_id, function ($q) {
                $q->where('budget_requests.business_units_id', request()->units_id);
            });

            // $query->whereBetween('budget_requests.created_at', [request()->start_date, request()->end_date]);
        }
        return $query->whereBetween('budget_requests.created_at', [request()->start_date, request()->end_date]);
    }

    public function dashboardAnalyticsWithExpenseDetail($isFilter = null): Builder
    {
        $props = request()->all();
        $budgetsSubquery = DB::table('budgets as bs')
            ->select('bs.id', 'bs.category_id', 'bs.expense_id', 'bs.yearly')
            ->join('budget_details as bd', 'bd.budget_id', '=', 'bs.id')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'bs.chart_of_account_id')
            ->groupBy('bs.id', 'bs.category_id', 'bs.expense_id', 'bs.yearly');

        if ($isFilter == 'yes') {
            $budgetsSubquery->when(request()->entities_id, function ($q) {
                return $q->where('bs.business_entities_id', request()->entities_id);
            });
            $budgetsSubquery->when(request()->sites_id, function ($q) {
                $q->where('bs.business_sites_id', request()->sites_id);
            });
            $budgetsSubquery->when(request()->units_id, function ($q) {
                $q->where('bs.business_units_id', request()->units_id);
            });
            $budgetsSubquery->when(request()->category_id, function ($q) {
                $q->where('bs.category_id', request()->category_id);
            });
            $budgetsSubquery->when(request()->expense_id, function ($q) {
                $q->where('bs.expense_id', request()->expense_id);
            });
        }

        $budgetsAggregated = DB::table(DB::raw("({$budgetsSubquery->toSql()}) as nb"))
            ->mergeBindings($budgetsSubquery)
            ->select('nb.category_id', 'nb.expense_id', DB::raw('SUM(nb.yearly) as yearly'))
            ->groupBy('nb.category_id', 'nb.expense_id');


        $budgetRequestsSubquery = DB::table('budget_requests as brs')
            ->select('brs.id', 'brs.coa', 'brs.budget_no', 'brs.expense_id', 'brs.category_id', 'brs.amount')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'brs.coa')
            ->groupBy('brs.id', 'brs.coa',  'brs.budget_no', 'brs.expense_id', 'brs.category_id',  'brs.amount');

        if ($isFilter == 'yes') {
            $budgetRequestsSubquery->when(request()->entities_id, function ($q) {
                return $q->where('brs.business_entities_id', request()->entities_id);
            });
            $budgetRequestsSubquery->when(request()->sites_id, function ($q) {
                $q->where('brs.business_sites_id', request()->sites_id);
            });
            $budgetRequestsSubquery->when(request()->units_id, function ($q) {
                $q->where('brs.business_units_id', request()->units_id);
            });
            $budgetRequestsSubquery->when(request()->category_id, function ($q) {
                $q->where('brs.category_id', request()->category_id);
            });
            $budgetRequestsSubquery->when(request()->expense_id, function ($q) {
                $q->where('brs.expense_id', request()->expense_id);
            });
        }
        $budgetRequestsSubquery->whereBetween('brs.created_at', [request()->start_date, request()->end_date]);

        $joinedSubquery = DB::table(DB::raw("({$budgetsAggregated->toSql()}) as b"))
            ->mergeBindings($budgetsAggregated)
            ->leftJoinSub($budgetRequestsSubquery, 'brx', function ($join) {
                $join->on('b.category_id', '=', 'brx.category_id')
                    ->orOn('b.expense_id', '=', 'brx.expense_id');
            })
            ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'brx.budget_no')
            ->select(
                'brx.expense_id as expense_br',
                'b.expense_id as expense_bl',
                'brx.category_id',
                'brx.amount',
                'tr.final_total',
                DB::raw('IFNULL(b.yearly, 0) as yearly')
            )
            ->groupBy('brx.category_id', 'brx.expense_id', 'b.expense_id', 'b.yearly', 'brx.amount', 'tr.final_total');

        // $joinedSubquery1 = DB::table(DB::raw("({$budgetsAggregated->toSql()}) as b"))
        //     ->mergeBindings($budgetsAggregated)
        //     ->leftJoinSub($budgetRequestsSubquery, 'brx', function ($join) {
        //         // ->joinSub($budgetRequestsSubquery, 'brx', function ($join) {
        //         $join->on('b.category_id', '=', 'brx.category_id');
        //     })
        //     ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'brx.budget_no')
        //     ->select(
        //         'brx.expense_id as expense_br',
        //         'b.expense_id as expense_bl',
        //         // 'b.expense_id',
        //         'brx.category_id',
        //         'brx.amount',
        //         'tr.final_total',
        //         DB::raw('IFNULL(b.yearly, 0) as yearly')
        //     )
        //     ->groupBy('brx.category_id', 'brx.expense_id', 'b.expense_id', 'b.yearly', 'brx.amount', 'tr.final_total');

        // $joinedSubquery2 = DB::table(DB::raw("({$budgetsAggregated->toSql()}) as b"))
        //     ->mergeBindings($budgetsAggregated)
        //     ->leftJoinSub($budgetRequestsSubquery, 'brx2', function ($join) {
        //         $join->on('b.expense_id', '=', 'brx2.expense_id');
        //     })
        //     ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'brx2.budget_no')
        //     ->select(
        //         'brx2.expense_id as expense_br',
        //         'b.expense_id as expense_bl',
        //         'brx2.category_id',
        //         'brx2.amount',
        //         'tr.final_total',
        //         DB::raw('IFNULL(b.yearly, 0) as yearly')
        //     )
        //     ->groupBy('brx2.category_id', 'brx2.expense_id', 'b.expense_id', 'b.yearly', 'brx2.amount', 'tr.final_total');

        // $joinedSubquery = $joinedSubquery1->unionAll($joinedSubquery2);

        $xSubquery = DB::table(DB::raw("({$joinedSubquery->toSql()}) as br"))
            ->mergeBindings($joinedSubquery)
            ->leftJoin('expense_categories as ec', 'ec.id', '=', 'br.expense_bl')
            ->leftJoin('expense_categories as ec2', 'ec2.id', '=', 'br.expense_br')
            ->select(
                'ec.id as id_bl',
                'ec2.id as id_br',
                DB::raw('SUM(br.amount) as budget_request_summary'),
                DB::raw('SUM(br.final_total) as actual_sum'),
                DB::raw('IFNULL(br.yearly, 0) as yearly')
            )
            ->groupBy('ec.id', 'ec2.id', DB::raw('IFNULL(br.yearly, 0)'));

        $finalQuery = DB::table(DB::raw("({$xSubquery->toSql()}) as x"))
            ->mergeBindings($xSubquery)
            ->select(
                'x.id_bl',
                'x.id_br',
                DB::raw('IF(x.id_bl = x.id_br, x.budget_request_summary, 0) as budget_request_summary'),
                DB::raw('IF(x.id_bl = x.id_br, x.actual_sum, 0) as actual_sum'),
                'x.yearly'
            )
            ->groupBy('x.id_bl', 'x.id_br', DB::raw('IF(x.id_bl = x.id_br, x.budget_request_summary, 0)'), DB::raw('IF(x.id_bl = x.id_br, x.actual_sum, 0)'), 'x.yearly');

        $finalResult = DB::table(DB::raw("({$finalQuery->toSql()}) as z"))
            ->mergeBindings($finalQuery)
            ->leftJoin('expense_categories as ec', 'ec.id', '=', 'z.id_bl')
            ->select(
                'ec.id as expense_id',
                'ec.code as expense_code',
                'ec.name as expense_name',
                DB::raw('SUM(z.budget_request_summary) as budget_request_summary'),
                DB::raw('SUM(z.actual_sum) as actual_sum'),
                DB::raw('IFNULL(z.yearly, 0) as sum_month')
            )
            ->groupBy('ec.id', DB::raw('IFNULL(z.yearly, 0)'));

        return BudgetRequests::query()
            ->from(DB::raw("({$finalResult->toSql()}) as z"))
            ->mergeBindings($finalResult);
    }

    public function dashboardAnalyticsWithExpense($isFilter = null): Builder
    {
        $innerQuery = DB::table('budgets as bs')
            ->select(
                'bs.id',
                'bs.category_id',
                'bs.expense_id',
                'bs.yearly'
            )
            ->join('budget_details as bd', 'bd.budget_id', '=', 'bs.id')
            ->groupBy('bs.id', 'bs.category_id', 'bs.expense_id', 'bs.yearly');

        if ($isFilter == 'yes') {
            $innerQuery->when(request()->entities_id, function ($q) {
                $q->where('bs.business_entities_id', request()->entities_id);
            });
            $innerQuery->when(request()->sites_id, function ($q) {
                $q->where('bs.business_sites_id', request()->sites_id);
            });
            $innerQuery->when(request()->units_id, function ($q) {
                $q->where('bs.business_units_id', request()->units_id);
            });
            $innerQuery->when(request()->category_id, function ($q) {
                $q->where('bs.category_id', request()->category_id);
            });
            $innerQuery->when(request()->expense_id, function ($q) {
                $q->where('bs.expense_id', request()->expense_id);
            });
            // $budgetsSubQuery->whereBetween('b.created_at', [request()->start_date, request()->end_date]);
        }

        $outerQuery = DB::table(DB::raw("({$innerQuery->toSql()}) as nb"))
            ->mergeBindings($innerQuery)
            ->select(
                'nb.category_id',
                'nb.expense_id',
                DB::raw('SUM(nb.yearly) as yearly')
            )
            ->groupBy('nb.category_id', 'nb.expense_id');

        // $budgetQuery = DB::table('budgets as b')
        $budgetQuery = DB::table(DB::raw("({$outerQuery->toSql()}) as b"))
            ->select(
                'b.category_id',
                'b.expense_id',
                // DB::raw('SUM(b.yearly) as yearly')
                'b.yearly'
            )
            // ->join('budget_details as bd', 'bd.budget_id', '=', 'b.id')
            // ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'b.chart_of_account_id')
            // ->where('b.category_id', 7)
            ->groupBy('b.category_id', 'b.expense_id');

        // if ($isFilter == 'yes') {
        //     $budgetQuery->when(request()->entities_id, function ($q) {
        //         $q->where('b.business_entities_id', request()->entities_id);
        //     });
        //     $budgetQuery->when(request()->sites_id, function ($q) {
        //         $q->where('b.business_sites_id', request()->sites_id);
        //     });
        //     $budgetQuery->when(request()->units_id, function ($q) {
        //         $q->where('b.business_units_id', request()->units_id);
        //     });
        //     $budgetQuery->when(request()->category_id, function ($q) {
        //         $q->where('b.category_id', request()->category_id);
        //     });
        //     $budgetQuery->when(request()->expense_id, function ($q) {
        //         $q->where('b.expense_id', request()->expense_id);
        //     });
        //     // $budgetsSubQuery->whereBetween('b.created_at', [request()->start_date, request()->end_date]);
        // }


        $firstSubQuery = DB::table('budget_requests as br')
            ->select(
                'br.expense_id as expense_br',
                'b.expense_id as expense_bl',
                'br.category_id',
                'br.amount',
                'tr.final_total',
                DB::raw('IFNULL(b.yearly, 0) as yearly')
            )
            ->distinct()
            // ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'br.budget_no')
            ->join('transactions as tr', 'tr.ref_no', '=', 'br.budget_no')
            // ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'br.coa')
            //     ->leftJoin(DB::raw('
            //     (
            //         SELECT b.category_id, b.expense_id, SUM(b.yearly) as yearly
            //         FROM budgets as b
            //         WHERE b.category_id = 7
            //         GROUP BY b.category_id, b.expense_id
            //     ) as b
            // '), function ($join) {
            //         $join->on('b.category_id', '=', 'br.category_id')
            //             ->orOn('br.expense_id', '=', 'b.expense_id');
            //     })
            // ->leftJoinSub($budgetQuery, 'b', function ($join) {
            //     $join->on('b.category_id', '=', 'br.category_id')
            //         ->orOn('br.expense_id', '=', 'b.expense_id');
            // })
            ->leftJoinSub($outerQuery, 'b', function ($join) {
                $join->on('b.category_id', '=', 'br.category_id')
                    ->orOn('br.expense_id', '=', 'b.expense_id');
            })
            // ->where('br.category_id', 7)
            // ->whereBetween('br.created_at', ['2024-06-01', '2025-05-31'])
            ->groupBy('br.category_id', 'br.expense_id', 'b.expense_id', 'b.yearly', 'br.amount', 'tr.final_total');

        if ($isFilter == 'yes') {
            $firstSubQuery->when(request()->entities_id, function ($q) {
                $q->where('br.business_entities_id', request()->entities_id);
            });
            $firstSubQuery->when(request()->sites_id, function ($q) {
                $q->where('br.business_sites_id', request()->sites_id);
            });
            $firstSubQuery->when(request()->units_id, function ($q) {
                $q->where('br.business_units_id', request()->units_id);
            });
            $firstSubQuery->when(request()->category_id, function ($q) {
                $q->where('br.category_id', request()->category_id);
            });
            $firstSubQuery->when(request()->expense_id, function ($q) {
                // $q->where('br.expense_id', request()->expense_id);
                $q->where(function ($query) {
                    $query->where('b.expense_id', request()->expense_id)
                        ->orWhere('br.expense_id', request()->expense_id);
                });
            });
        }
        $firstSubQuery->whereBetween('br.created_at', [request()->start_date, request()->end_date]);

        // Second Subquery
        $secondSubQuery = DB::table(DB::raw("({$firstSubQuery->toSql()}) as br"))
            ->mergeBindings($firstSubQuery)
            ->select(
                'ec.id as id_bl',
                'ec2.id as id_br',
                DB::raw('SUM(br.amount) as budget_request_summary'),
                DB::raw('SUM(br.final_total) as actual_sum'),
                'br.yearly'
            )
            // ->leftJoin('expense_categories as ec', 'ec.id', '=', 'br.expense_bl')
            // ->leftJoin('expense_categories as ec2', 'ec2.id', '=', 'br.expense_br')
            ->join('expense_categories as ec', 'ec.id', '=', 'br.expense_bl')
            ->join('expense_categories as ec2', 'ec2.id', '=', 'br.expense_br')
            ->groupBy('ec.id', 'ec2.id', 'br.yearly');

        // Third Subquery
        $thirdSubQuery = DB::table(DB::raw("({$secondSubQuery->toSql()}) as x"))
            ->mergeBindings($secondSubQuery)
            ->select(
                'x.id_bl',
                'x.id_br',
                #'x.budget_request_summary',
                #'x.actual_sum',
                DB::raw('IF(x.id_bl = x.id_br, x.budget_request_summary, 0) as budget_request_summary'),
                DB::raw('IF(x.id_bl = x.id_br, x.actual_sum, 0) as actual_sum'),
                'x.yearly'
            )
            ->groupBy('x.id_bl', 'x.id_br', 'x.yearly', 'x.budget_request_summary', 'x.actual_sum');

        // Main Query
        $mainQuery = DB::table(DB::raw("({$thirdSubQuery->toSql()}) as z"))
            ->mergeBindings($thirdSubQuery)
            ->select(
                'ec.id as expense_id',
                'ec.code as expense_code',
                'ec.name as expense_name',
                DB::raw('SUM(z.budget_request_summary) as budget_request_summary'),
                DB::raw('SUM(z.actual_sum) as actual_sum'),
                DB::raw('IFNULL(z.yearly, 0) as sum_month')
            )
            // ->leftJoin('expense_categories as ec', 'ec.id', '=', 'z.id_bl')
            ->join('expense_categories as ec', 'ec.id', '=', 'z.id_bl')
            ->groupBy('ec.id', DB::raw('IFNULL(z.yearly, 0)'));

        return BudgetRequests::query()
            ->from(DB::raw("({$mainQuery->toSql()}) as z"))
            ->mergeBindings($mainQuery);
    }

    public function dashboardAnalyticsWithChartOfAccounts(Request $request)
    {
        // Query the total budgets planned for the chart of accounts
        $coaBudgetsQuery = BudgetDetail::query()
            ->select(
                'coa.id as chart_of_account_id',
                'c.id as category_id',
                DB::raw('CONCAT(c.name, " - ", coa.name) as chart_of_account'),
                DB::raw('COALESCE(SUM(b.yearly), 0) as budget')
            )
            ->leftJoin('budgets as b', 'b.id', '=', 'budget_details.budget_id')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'budget_details.chart_of_account_id')
            ->leftJoin('categories as c', 'c.id', '=', 'b.category_id')
            ->when($request->filled('start_date'), function ($query) use ($request) {
                $query->where('b.created_at', '>=', $request->start_date);
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                $query->where('b.created_at', '<=', $request->end_date);
            })
            ->when($request->filled('group'), function ($query) use ($request) {
                $query->where('coa.group', trim($request->group));
            })
            ->groupBy('coa.id', 'c.id');

        // Query the total budgets requested for the chart of accounts
        $coaBudgetRequestsQuery = BudgetRequestDetail::query()
            ->join('budget_requests as br', 'br.id', '=', 'budget_request_details.budget_request_id')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'budget_request_details.coa_id')
            ->whereNull('budget_request_details.parent_id')
            ->when($request->filled('start_date'), function ($query) use ($request) {
                $query->where('br.created_at', '>=', $request->start_date);
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                $query->where('br.created_at', '<=', $request->end_date);
            })
            ->select(
                'br.id as budget_request_id',
                'br.budget_no',
                'br.category_id',
                'budget_request_details.business_entities_id',
                'budget_request_details.business_sites_id',
                'budget_request_details.business_units_id',
                'coa.id as chart_of_account_id',
                DB::raw('COALESCE(SUM(br.amount), 0) as budget_request')
            )
            ->groupBy('br.id');

        // Main query for the chart of accounts and total budget
        $query = ChartOfAccount::query()
            ->select(
                DB::raw('CONCAT(chart_of_accounts.accounting_code, " - ", chart_of_accounts.name) as chart_of_account'),
                DB::raw('coa_budgets.budget'),
                DB::raw('budget_requests.budget_request'), // Use COALESCE to return 0 if no requests
                DB::raw('coa_budgets.budget - budget_requests.budget_request as budget_left_over'),
                DB::raw('COALESCE(SUM(transaction_payments.amount), 0) as actual_sum') // Aggregate payment amount for actual sum
            )
            ->leftJoinSub($coaBudgetsQuery, 'coa_budgets', function ($join) {
                $join->on('coa_budgets.chart_of_account_id', '=', 'chart_of_accounts.id');
            })
            ->leftJoinSub($coaBudgetRequestsQuery, 'budget_requests', function ($join) {
                $join->on('budget_requests.chart_of_account_id', '=', 'chart_of_accounts.id');
            })
            ->leftJoin('transactions', 'transactions.ref_no', '=', 'budget_requests.budget_no')
            ->leftJoin('transaction_payments', 'transaction_payments.transaction_id', '=', 'transactions.id')
            ->whereNotNull('coa_budgets.budget');

        // Optional filters based on request
        $filters = [
            'budget_requests.business_entities_id' => $request->entities_id,
            'budget_requests.business_sites_id' => $request->sites_id,
            'budget_requests.business_units_id' => $request->units_id,
            'budget_requests.category_id' => $request->category_id,
            'budget_requests.chart_of_account_id' => $request->chart_of_account_id // Correct COA filter
        ];

        foreach ($filters as $key => $value) {
            if (!empty($value)) {
                $query->where($key, $value);
            }
        }

        // Aggregate by COA and category for correct grouping
        return $query->groupBy('chart_of_accounts.id');
    }

    public function dashboardAnalyticsRevise($isFilter = null): Builder
    {
        $budgetsSubQuery = DB::table('budgets as b')
            // ->select('b.category_id')
            // ->when(request()->expense_id, function ($q) {
            //     $q->select('b.chart_of_account_id');
            // })
            ->select(
                'b.category_id',
                'b.chart_of_account_id',
                // DB::raw('SUM(b.month_1) as month_1'),
                // DB::raw('SUM(b.month_2) as month_2'),
                // DB::raw('SUM(b.month_3) as month_3'),
                // DB::raw('SUM(b.month_4) as month_4'),
                // DB::raw('SUM(b.month_5) as month_5'),
                // DB::raw('SUM(b.month_6) as month_6'),
                // DB::raw('SUM(b.month_7) as month_7'),
                // DB::raw('SUM(b.month_8) as month_8'),
                // DB::raw('SUM(b.month_9) as month_9'),
                // DB::raw('SUM(b.month_10) as month_10'),
                // DB::raw('SUM(b.month_11) as month_11'),
                // DB::raw('SUM(b.month_12) as month_12'),
                // DB::raw('SUM(b.semester_1) as semester_1'),
                // DB::raw('SUM(b.semester_2) as semester_2'),
                // DB::raw('SUM(b.quarter_1) as quarter_1'),
                // DB::raw('SUM(b.quarter_2) as quarter_2'),
                // DB::raw('SUM(b.quarter_3) as quarter_3'),
                // DB::raw('SUM(b.quarter_4) as quarter_4'),
                DB::raw('SUM(b.yearly) as yearly')
            )
            // ->addSelect(DB::raw('SUM(b.yearly) as yearly'))
            ->groupBy('b.category_id')
            ->groupBy('b.chart_of_account_id');
        // ->when(request()->category_id, function ($q) {
        //     $q->groupBy('b.category_id');
        // })
        // ->when(request()->expense_id, function ($q) {
        //     $q->groupBy('b.chart_of_account_id');
        // });

        if ($isFilter == 'yes') {
            $budgetsSubQuery->when(request()->entities_id, function ($q) {
                $q->where('b.business_entities_id', request()->entities_id);
            });
            $budgetsSubQuery->when(request()->sites_id, function ($q) {
                $q->where('b.business_sites_id', request()->sites_id);
            });
            $budgetsSubQuery->when(request()->units_id, function ($q) {
                $q->where('b.business_units_id', request()->units_id);
            });
            $budgetsSubQuery->when(request()->category_id, function ($q) {
                $q->where('b.category_id', request()->category_id);
            });
            // $budgetsSubQuery->whereBetween('b.created_at', [request()->start_date, request()->end_date]);
        }

        $budgetRequestsSubQuery = DB::table('budget_requests as br')
            ->select(
                'ec.id as expense_id',
                'ec.code as expense_code',
                'ec.name as expense_name',
                'br.category_id',
                'br.coa',
                'br.budget_no',
                'br.created_at',
                'b.chart_of_account_id',
                // DB::raw('if(br.coa = b.chart_of_account_id,`br`.`amount`,0) as amount'),
                // DB::raw('if(br.coa = b.chart_of_account_id, `tr`.`final_total`,0) as final_total'),
                'br.amount',
                'tr.final_total',
                // DB::raw('SUM(br.amount) as amount'),
                // DB::raw('SUM(tr.final_total) as final_total'),
                // 'b.month_1',
                // 'b.month_2',
                // 'b.month_3',
                // 'b.month_4',
                // 'b.month_5',
                // 'b.month_6',
                // 'b.month_7',
                // 'b.month_8',
                // 'b.month_9',
                // 'b.month_10',
                // 'b.month_11',
                // 'b.month_12',
                // 'b.semester_1',
                // 'b.semester_2',
                // 'b.quarter_1',
                // 'b.quarter_2',
                // 'b.quarter_3',
                // 'b.quarter_4',
                // 'b.yearly'
                DB::raw('if(b.chart_of_account_id = br.coa, b.yearly, 0) as yearly')
            )
            ->distinct()
            ->leftJoin('expense_categories as ec', 'ec.id', '=', 'br.expense_id')
            // ->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.chart_of_account_id', '=', 'br.coa')
            ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'br.budget_no')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'br.coa')
            // ->mergeBindings($budgetsSubQuery)
            ->groupBy(
                'br.category_id',
                'br.coa',
                'b.chart_of_account_id',
                'br.budget_no',
                'br.created_at',
                'ec.id',
                // 'ec.code',
                // 'ec.name',
                // 'b.month_1',
                // 'b.month_2',
                // 'b.month_3',
                // 'b.month_4',
                // 'b.month_5',
                // 'b.month_6',
                // 'b.month_7',
                // 'b.month_8',
                // 'b.month_9',
                // 'b.month_10',
                // 'b.month_11',
                // 'b.month_12',
                // 'b.semester_1',
                // 'b.semester_2',
                // 'b.quarter_1',
                // 'b.quarter_2',
                // 'b.quarter_3',
                // 'b.quarter_4',
                // 'b.yearly',
                DB::raw('if(b.chart_of_account_id = br.coa, b.yearly, 0)'),
                // DB::raw('if(br.coa = b.chart_of_account_id,`br`.`amount`,0)'),
                // DB::raw('if(br.coa = b.chart_of_account_id, `tr`.`final_total`,0)')
                'br.amount',
                'tr.final_total'
            );

        if (empty(request()->category_id) && empty(request()->expense_id) && empty(request()->entities_id) && empty(request()->site_id)  && empty(request()->units_id)) {
            // $budgetRequestsSubQuery->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.chart_of_account_id', '=', 'br.coa')
            //     // $budgetRequestsSubQuery->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.category_id', '=', 'br.category_id')
            $budgetRequestsSubQuery->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), function ($join) {
                $join->on('b.chart_of_account_id', '=', 'br.coa')
                    ->on('b.category_id', '=', 'br.category_id');
            })
                ->mergeBindings($budgetsSubQuery);
        } else {
            $budgetRequestsSubQuery->when(request()->category_id && request()->expense_id, function ($q) use ($budgetsSubQuery) {
                $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), function ($join) {
                    $join->on('b.chart_of_account_id', '=', 'br.coa')
                        ->on('b.category_id', '=', 'br.category_id');
                })->mergeBindings($budgetsSubQuery);
            }, function ($q) use ($budgetsSubQuery) {
                $q->when(request()->category_id || request()->expense_id, function ($q) use ($budgetsSubQuery) {
                    $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), function ($join) {
                        $join->on('b.chart_of_account_id', '=', 'br.coa')
                            ->on('b.category_id', '=', 'br.category_id');
                    })
                        ->mergeBindings($budgetsSubQuery);
                });

                // $q->when(request()->category_id, function ($q) use ($budgetsSubQuery) {
                //     $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), function ($join) {
                //         $join->on('b.category_id', '=', 'br.category_id');
                //     })
                //         ->mergeBindings($budgetsSubQuery);
                // });

                // $q->when(request()->category_id, function ($q) use ($budgetsSubQuery) {
                //     $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.category_id', '=', 'br.category_id')
                //         ->mergeBindings($budgetsSubQuery);
                // });

                // $q->when(request()->expense_id, function ($q) use ($budgetsSubQuery) {
                //     $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.chart_of_account_id', '=', 'br.coa')
                //         ->mergeBindings($budgetsSubQuery);
                // });
            });
        }

        if ($isFilter == 'yes') {
            $budgetRequestsSubQuery->when(request()->expense_id, function ($q) {
                $q->where('ec.id', request()->expense_id);
            });
            $budgetRequestsSubQuery->when(request()->entities_id, function ($q) {
                $q->where('br.business_entities_id', request()->entities_id);
            });
            $budgetRequestsSubQuery->when(request()->sites_id, function ($q) {
                $q->where('br.business_sites_id', request()->sites_id);
            });
            $budgetRequestsSubQuery->when(request()->units_id, function ($q) {
                $q->where('br.business_units_id', request()->units_id);
            });
            $budgetRequestsSubQuery->when(request()->category_id, function ($q) {
                $q->where('br.category_id', request()->category_id);
            });
            $budgetRequestsSubQuery->when(request()->expense_id, function ($q) {
                $q->where('br.expense_id', request()->expense_id);
            });
        }
        $budgetRequestsSubQuery->whereBetween('br.created_at', [request()->start_date, request()->end_date]);

        $finalQuery = DB::table(DB::raw("({$budgetRequestsSubQuery->toSql()}) as br"))
            ->mergeBindings($budgetRequestsSubQuery)
            ->select(
                'br.expense_id',
                'br.expense_code',
                'br.expense_name',
                DB::raw('SUM(br.amount) as budget_request_summary'),
                DB::raw('SUM(br.final_total) as actual_sum'),
                // DB::raw('br.amount as budget_request_summary'),
                // DB::raw('br.final_total as actual_sum'),
                // DB::raw('SUM(IFNULL(
                //     br.month_1+br.month_2+br.month_3+br.month_4+br.month_5+br.month_6+br.month_7+br.month_8+br.month_9+br.month_10+
                //     br.month_11+br.month_12+br.semester_1+br.semester_2+br.quarter_1+br.quarter_2+br.quarter_3+br.quarter_4+br.yearly
                // ,0)) as sum_month')
                // DB::raw('SUM(IFNULL(br.yearly,0)) as sum_month')
                DB::raw('IFNULL(br.yearly,0) as sum_month')
            )
            ->groupBy('br.expense_id')
            ->groupBy(DB::raw('IFNULL(br.yearly,0)'));

        $lastQuery = DB::table(DB::raw("({$finalQuery->toSql()}) as z"))
            ->mergeBindings($finalQuery)
            ->select(
                'z.expense_id',
                'z.expense_code',
                'z.expense_name',
                DB::raw('SUM(z.budget_request_summary) as budget_request_summary'),
                DB::raw('SUM(z.actual_sum) as actual_sum'),
                DB::raw('SUM(IFNULL(z.sum_month, 0)) as sum_month')
            )
            ->groupBy('z.expense_id')
            ->orderBy('z.expense_code')
            ->orderBy('z.expense_name');

        return BudgetRequests::query()
            ->from(DB::raw("({$lastQuery->toSql()}) as z"))
            ->mergeBindings($lastQuery);
    }

    public function dashboardCount($isAssets = null, $isFilter = null): Builder
    {
        // $query = $this->getDetailBudgetRequest()
        $query = BudgetRequests::query()
            ->distinct()
            ->leftJoin('expense_categories', 'expense_categories.id', '=', 'budget_requests.expense_id')
            ->leftJoin('budgets', 'budgets.chart_of_account_id', '=', 'budget_requests.coa')
            ->leftJoin('transactions', 'transactions.ref_no', '=', 'budget_requests.budget_no')
            ->leftJoin('chart_of_accounts', 'chart_of_accounts.id', '=', 'budget_requests.coa')
            ->whereHas('budget')
            // ->groupBy('budget_requests.coa')
            ->whereHas('transactions', function ($query) {
                // $query->where('payment_status', 'paid');
                $query->where('ref_no', 'like', '%BDT%');
            })
            ->whereHas('chartOfAccount')
            ->where('transactions.ref_no', 'like', '%BDT%')
            ->groupBy('expense_categories.id')
            // ->groupBy('budget_requests.coa')
            ->orderBy('expense_categories.code')
            ->orderBy('expense_categories.name')
            ->addSelect(
                'expense_categories.id as expense_category_id',
                'expense_categories.code as expense_code',
                'expense_categories.name as expense_name',
                DB::raw('SUM(budgets.month_1 + budgets.month_2 + budgets.month_3 + budgets.month_4 + budgets.month_5 +
                                  budgets.month_6 + budgets.month_7 + budgets.month_8 + budgets.month_9 + budgets.month_10 +
                                  budgets.month_11 + budgets.month_12 + budgets.semester_1 + budgets.semester_2 +
                                  budgets.quarter_1 + budgets.quarter_2  + budgets.quarter_3 + budgets.quarter_4 +
                                  budgets.yearly) as sum_month'),
                DB::raw('SUM(budget_requests.amount) as budget_request_summary'),
                DB::raw('SUM(transactions.final_total) as actual_sum')
            );

        if ($isAssets) {
            $query->where('chart_of_accounts.account_type', $isAssets == 'yes' ? 'asset' : '!=', 'asset');
        }

        if ($isFilter) {
            $query->where('expense_categories.id', request()->expense_id)
                // ->where('budget_requests.business_entities_id', request()->entities_id)
                ->when(request()->entities_id, function ($q) {
                    $q->where('budget_requests.business_entities_id', request()->entities_id);
                })
                // ->where('budget_requests.business_sites_id', request()->sites_id)
                ->when(request()->sites_id, function ($q) {
                    $q->where('budget_requests.business_sites_id', request()->sites_id);
                })
                // ->where('budget_requests.business_units_id', request()->units_id)
                ->when(request()->units_id, function ($q) {
                    $q->where('budget_requests.business_units_id', request()->units_id);
                });
            // ->whereBetween('budget_requests.created_at', [request()->start_date, request()->end_date]);
        }

        return $query->whereBetween('budget_requests.created_at', [request()->start_date, request()->end_date]);
    }

    public function dashboardCountWithExpenseDetail($isAssets = null, $isFilter = null): Builder
    {
        $budgetsSubquery = DB::table('budgets as bs')
            ->select('bs.id', 'bs.category_id', 'bs.expense_id', 'bs.yearly')
            ->join('budget_details as bd', 'bd.budget_id', '=', 'bs.id')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'bs.chart_of_account_id')
            ->groupBy('bs.id', 'bs.category_id', 'bs.expense_id', 'bs.yearly');

        if ($isFilter == 'yes') {
            $budgetsSubquery->when(request()->entities_id, function ($q) {
                $q->where('bs.business_entities_id', request()->entities_id);
            });
            $budgetsSubquery->when(request()->sites_id, function ($q) {
                $q->where('bs.business_sites_id', request()->sites_id);
            });
            $budgetsSubquery->when(request()->units_id, function ($q) {
                $q->where('bs.business_units_id', request()->units_id);
            });
            $budgetsSubquery->when(request()->category_id, function ($q) {
                $q->where('bs.category_id', request()->category_id);
            });
            $budgetsSubquery->when(request()->expense_id, function ($q) {
                $q->where('bs.expense_id', request()->expense_id);
            });
        }

        $budgetsAggregated = DB::table(DB::raw("({$budgetsSubquery->toSql()}) as nb"))
            ->mergeBindings($budgetsSubquery)
            ->select('nb.category_id', 'nb.expense_id', DB::raw('SUM(nb.yearly) as yearly'))
            ->groupBy('nb.category_id', 'nb.expense_id');

        $budgetRequestsSubquery = DB::table('budget_requests as brs')
            ->select('brs.id', 'brs.coa', 'brs.budget_no', 'brs.expense_id', 'brs.category_id', 'brs.amount')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'brs.coa')
            ->groupBy('brs.id', 'brs.coa',  'brs.budget_no', 'brs.expense_id', 'brs.category_id',  'brs.amount');

        if ($isFilter == 'yes') {
            $budgetRequestsSubquery->when(request()->entities_id, function ($q) {
                $q->where('brs.business_entities_id', request()->entities_id);
            });
            $budgetRequestsSubquery->when(request()->sites_id, function ($q) {
                $q->where('brs.business_sites_id', request()->sites_id);
            });
            $budgetRequestsSubquery->when(request()->units_id, function ($q) {
                $q->where('brs.business_units_id', request()->units_id);
            });
            $budgetRequestsSubquery->when(request()->category_id, function ($q) {
                $q->where('brs.category_id', request()->category_id);
            });
            $budgetRequestsSubquery->when(request()->expense_id, function ($q) {
                $q->where('brs.expense_id', request()->expense_id);
            });
        }
        $budgetRequestsSubquery->whereBetween('brs.created_at', [request()->start_date, request()->end_date]);

        if ($isAssets) {
            if ($isAssets == 'yes') {
                $budgetsSubquery->where('coa.account_type', 'asset');
                $budgetRequestsSubquery->where('coa.account_type', 'asset');
            } else {
                $budgetsSubquery->where('coa.account_type', '!=', 'asset');
                $budgetRequestsSubquery->where('coa.account_type', '!=', 'asset');
            }
        }

        $joinedSubquery = DB::table(DB::raw("({$budgetsAggregated->toSql()}) as b"))
            ->mergeBindings($budgetsAggregated)
            ->leftJoinSub($budgetRequestsSubquery, 'brx', function ($join) {
                $join->on('b.category_id', '=', 'brx.category_id')
                    ->orOn('brx.expense_id', '=', 'b.expense_id');
            })
            ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'brx.budget_no')
            ->select(
                'brx.expense_id as expense_br',
                'b.expense_id as expense_bl',
                'brx.category_id',
                'brx.amount',
                'tr.final_total',
                DB::raw('IFNULL(b.yearly, 0) as yearly')
            )
            ->groupBy('brx.category_id', 'brx.expense_id', 'b.expense_id', 'b.yearly', 'brx.amount', 'tr.final_total');

        // $joinedSubquery1 = DB::table(DB::raw("({$budgetsAggregated->toSql()}) as b"))
        //     ->mergeBindings($budgetsAggregated)
        //     ->leftJoinSub($budgetRequestsSubquery, 'brx', function ($join) {
        //         // ->joinSub($budgetRequestsSubquery, 'brx', function ($join) {
        //         $join->on('b.category_id', '=', 'brx.category_id');
        //     })
        //     ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'brx.budget_no')
        //     ->select(
        //         'brx.expense_id as expense_br',
        //         'b.expense_id as expense_bl',
        //         // 'b.expense_id',
        //         'brx.category_id',
        //         'brx.amount',
        //         'tr.final_total',
        //         DB::raw('IFNULL(b.yearly, 0) as yearly')
        //     )
        //     ->groupBy('brx.category_id', 'brx.expense_id', 'b.expense_id', 'b.yearly', 'brx.amount', 'tr.final_total');

        // $joinedSubquery2 = DB::table(DB::raw("({$budgetsAggregated->toSql()}) as b"))
        //     ->mergeBindings($budgetsAggregated)
        //     ->leftJoinSub($budgetRequestsSubquery, 'brx2', function ($join) {
        //         $join->on('b.expense_id', '=', 'brx2.expense_id');
        //     })
        //     ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'brx2.budget_no')
        //     ->select(
        //         'brx2.expense_id as expense_br',
        //         'b.expense_id as expense_bl',
        //         'brx2.category_id',
        //         'brx2.amount',
        //         'tr.final_total',
        //         DB::raw('IFNULL(b.yearly, 0) as yearly')
        //     )
        //     ->groupBy('brx2.category_id', 'brx2.expense_id', 'b.expense_id', 'b.yearly', 'brx2.amount', 'tr.final_total');

        // $joinedSubquery = $joinedSubquery1->unionAll($joinedSubquery2);

        $xSubquery = DB::table(DB::raw("({$joinedSubquery->toSql()}) as br"))
            ->mergeBindings($joinedSubquery)
            ->leftJoin('expense_categories as ec', 'ec.id', '=', 'br.expense_bl')
            ->leftJoin('expense_categories as ec2', 'ec2.id', '=', 'br.expense_br')
            ->select(
                'ec.id as id_bl',
                'ec2.id as id_br',
                DB::raw('SUM(br.amount) as budget_request_summary'),
                DB::raw('SUM(br.final_total) as actual_sum'),
                DB::raw('IFNULL(br.yearly, 0) as yearly')
            )
            ->groupBy('ec.id', 'ec2.id', DB::raw('IFNULL(br.yearly, 0)'));

        $finalQuery = DB::table(DB::raw("({$xSubquery->toSql()}) as x"))
            ->mergeBindings($xSubquery)
            ->select(
                'x.id_bl',
                'x.id_br',
                DB::raw('IF(x.id_bl = x.id_br, x.budget_request_summary, 0) as budget_request_summary'),
                DB::raw('IF(x.id_bl = x.id_br, x.actual_sum, 0) as actual_sum'),
                'x.yearly'
            )
            ->groupBy('x.id_bl', 'x.id_br', DB::raw('IF(x.id_bl = x.id_br, x.budget_request_summary, 0)'), DB::raw('IF(x.id_bl = x.id_br, x.actual_sum, 0)'), 'x.yearly');

        $finalResult = DB::table(DB::raw("({$finalQuery->toSql()}) as z"))
            ->mergeBindings($finalQuery)
            ->leftJoin('expense_categories as ec', 'ec.id', '=', 'z.id_bl')
            ->select(
                'ec.id as expense_id',
                'ec.code as expense_code',
                'ec.name as expense_name',
                DB::raw('SUM(z.budget_request_summary) as budget_request_summary'),
                DB::raw('SUM(z.actual_sum) as actual_sum'),
                DB::raw('IFNULL(z.yearly, 0) as sum_month')
            )
            ->groupBy('ec.id', DB::raw('IFNULL(z.yearly, 0)'));

        return BudgetRequests::query()
            ->from(DB::raw("({$finalResult->toSql()}) as z"))
            ->mergeBindings($finalResult);
    }

    public function dashboardCountWithExpense($isAssets = null, $isFilter = null): Builder
    {
        $innerQuery = DB::table('budgets as bs')
            ->select(
                'bs.id',
                'bs.category_id',
                'bs.expense_id',
                'bs.yearly'
            )
            ->join('budget_details as bd', 'bd.budget_id', '=', 'bs.id')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'bs.chart_of_account_id')
            ->groupBy('bs.id', 'bs.category_id', 'bs.expense_id', 'bs.yearly');

        if ($isFilter == 'yes') {
            $innerQuery->when(request()->entities_id, function ($q) {
                $q->where('bs.business_entities_id', request()->entities_id);
            });
            $innerQuery->when(request()->sites_id, function ($q) {
                $q->where('bs.business_sites_id', request()->sites_id);
            });
            $innerQuery->when(request()->units_id, function ($q) {
                $q->where('bs.business_units_id', request()->units_id);
            });
            $innerQuery->when(request()->category_id, function ($q) {
                $q->where('bs.category_id', request()->category_id);
            });
            $innerQuery->when(request()->expense_id, function ($q) {
                $q->where('bs.expense_id', request()->expense_id);
            });
            // $budgetsSubQuery->whereBetween('b.created_at', [request()->start_date, request()->end_date]);
        }

        if ($isAssets) {
            $innerQuery->where('coa.account_type', $isAssets == 'yes' ? 'asset' : '!=', 'asset');
        }

        $outerQuery = DB::table(DB::raw("({$innerQuery->toSql()}) as nb"))
            ->mergeBindings($innerQuery)
            ->select(
                'nb.category_id',
                'nb.expense_id',
                DB::raw('SUM(nb.yearly) as yearly')
            )
            ->groupBy('nb.category_id', 'nb.expense_id');

        $budgetQuery = DB::table('budgets as b')
            ->select(
                'b.category_id',
                'b.expense_id',
                DB::raw('SUM(b.yearly) as yearly')
            )
            ->join('budget_details as bd', 'bd.budget_id', '=', 'b.id')
            ->join('chart_of_accounts as coa', 'coa.id', '=', 'b.chart_of_account_id')
            ->groupBy('b.category_id', 'b.expense_id');

        // if ($isFilter == 'yes') {
        //     $budgetQuery->when(request()->entities_id, function ($q) {
        //         $q->where('b.business_entities_id', request()->entities_id);
        //     });
        //     $budgetQuery->when(request()->sites_id, function ($q) {
        //         $q->where('b.business_sites_id', request()->sites_id);
        //     });
        //     $budgetQuery->when(request()->units_id, function ($q) {
        //         $q->where('b.business_units_id', request()->units_id);
        //     });
        //     $budgetQuery->when(request()->category_id, function ($q) {
        //         $q->where('b.category_id', request()->category_id);
        //     });
        //     $budgetQuery->when(request()->expense_id, function ($q) {
        //         $q->where('b.expense_id', request()->expense_id);
        //     });
        //     // $budgetsSubQuery->whereBetween('b.created_at', [request()->start_date, request()->end_date]);
        // }

        // if ($isAssets) {
        //     $budgetQuery->where('coa.account_type', $isAssets == 'yes' ? 'asset' : '!=', 'asset');
        // }

        $firstSubQuery = DB::table('budget_requests as br')
            ->select(
                'br.expense_id as expense_br',
                'b.expense_id as expense_bl',
                'br.category_id',
                'br.amount',
                'tr.final_total',
                DB::raw('IFNULL(b.yearly, 0) as yearly')
            )
            ->distinct()
            // ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'br.budget_no')
            // ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'br.coa')
            ->join('transactions as tr', 'tr.ref_no', '=', 'br.budget_no')
            ->join('chart_of_accounts as coa', 'coa.id', '=', 'br.coa')
            //     ->leftJoin(DB::raw('
            //     (
            //         SELECT b.category_id, b.expense_id, SUM(b.yearly) as yearly
            //         FROM budgets as b
            //         WHERE b.category_id = 7
            //         GROUP BY b.category_id, b.expense_id
            //     ) as b
            // '), function ($join) {
            //         $join->on('b.category_id', '=', 'br.category_id')
            //             ->orOn('br.expense_id', '=', 'b.expense_id');
            //     })
            // ->leftJoinSub($budgetQuery, 'b', function ($join) {
            //     $join->on('b.category_id', '=', 'br.category_id')
            //         ->orOn('br.expense_id', '=', 'b.expense_id');
            // })
            ->leftJoinSub($outerQuery, 'b', function ($join) {
                $join->on('b.category_id', '=', 'br.category_id')
                    ->orOn('br.expense_id', '=', 'b.expense_id');
            })
            ->groupBy('br.category_id', 'br.expense_id', 'b.expense_id', 'b.yearly', 'br.amount', 'tr.final_total');

        if ($isFilter == 'yes') {
            $firstSubQuery->when(request()->entities_id, function ($q) {
                $q->where('br.business_entities_id', request()->entities_id);
            });
            $firstSubQuery->when(request()->sites_id, function ($q) {
                $q->where('br.business_sites_id', request()->sites_id);
            });
            $firstSubQuery->when(request()->units_id, function ($q) {
                $q->where('br.business_units_id', request()->units_id);
            });
            $firstSubQuery->when(request()->category_id, function ($q) {
                $q->where('br.category_id', request()->category_id);
            });
            $firstSubQuery->when(request()->expense_id, function ($q) {
                // $q->where('br.expense_id', request()->expense_id);
                $q->where(function ($query) {
                    $query->where('b.expense_id', request()->expense_id)
                        ->orWhere('br.expense_id', request()->expense_id);
                });
            });
        }
        $firstSubQuery->whereBetween('br.created_at', [request()->start_date, request()->end_date]);

        if ($isAssets) {
            $firstSubQuery->where('coa.account_type', $isAssets == 'yes' ? 'asset' : '!=', 'asset');
        }

        // Second Subquery
        $secondSubQuery = DB::table(DB::raw("({$firstSubQuery->toSql()}) as br"))
            ->mergeBindings($firstSubQuery)
            ->select(
                'ec.id as id_bl',
                'ec2.id as id_br',
                DB::raw('SUM(br.amount) as budget_request_summary'),
                DB::raw('SUM(br.final_total) as actual_sum'),
                'br.yearly'
            )
            // ->leftJoin('expense_categories as ec', 'ec.id', '=', 'br.expense_bl')
            // ->leftJoin('expense_categories as ec2', 'ec2.id', '=', 'br.expense_br')
            ->join('expense_categories as ec', 'ec.id', '=', 'br.expense_bl')
            ->join('expense_categories as ec2', 'ec2.id', '=', 'br.expense_br')
            ->groupBy('ec.id', 'ec2.id', 'br.yearly');

        // Third Subquery
        $thirdSubQuery = DB::table(DB::raw("({$secondSubQuery->toSql()}) as x"))
            ->mergeBindings($secondSubQuery)
            ->select(
                'x.id_bl',
                'x.id_br',
                DB::raw('IF(x.id_bl = x.id_br, x.budget_request_summary, 0) as budget_request_summary'),
                DB::raw('IF(x.id_bl = x.id_br, x.actual_sum, 0) as actual_sum'),
                'x.yearly'
            )
            ->groupBy('x.id_bl', 'x.id_br', 'x.yearly', 'x.budget_request_summary', 'x.actual_sum');

        // Main Query
        $mainQuery = DB::table(DB::raw("({$thirdSubQuery->toSql()}) as z"))
            ->mergeBindings($thirdSubQuery)
            ->select(
                'ec.id as expense_id',
                'ec.code as expense_code',
                'ec.name as expense_name',
                DB::raw('SUM(z.budget_request_summary) as budget_request_summary'),
                DB::raw('SUM(z.actual_sum) as actual_sum'),
                DB::raw('IFNULL(z.yearly, 0) as sum_month')
            )
            // ->leftJoin('expense_categories as ec', 'ec.id', '=', 'z.id_bl')
            ->join('expense_categories as ec', 'ec.id', '=', 'z.id_bl')
            ->groupBy('ec.id', DB::raw('IFNULL(z.yearly, 0)'));

        return BudgetRequests::query()
            ->from(DB::raw("({$mainQuery->toSql()}) as z"))
            ->mergeBindings($mainQuery);
    }

    public function dashboardCountWithChartOfAccounts(Request $request, $isAssets = false): Builder
    {
        // Query the total budgets planned for the chart of accounts
        $coaBudgetsQuery = BudgetDetail::query()
            ->where('status_id',3)
            ->select(
                'coa.id as chart_of_account_id',
                'c.id as category_id',
                DB::raw('CONCAT(c.name, " - ", coa.name) as chart_of_account'),
                DB::raw('COALESCE(SUM(b.yearly), 0) as budget')
            )
            ->leftJoin('budgets as b', 'b.id', '=', 'budget_details.budget_id')
            ->leftJoin('budget_approvals as ba', 'ba.id','=', 'b.id')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'budget_details.chart_of_account_id')
            ->leftJoin('categories as c', 'c.id', '=', 'b.category_id')
            ->where('approval_by_budget_creator',3)
            ->where('approval_by_budget_owner',3)
            ->where('approval_by_budget_controller',3)
            ->when($request->filled('start_date'), function ($query) use ($request) {
                $query->where('b.created_at', '>=', $request->start_date);
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                $query->where('b.created_at', '<=', $request->end_date);
            })
            ->when($request->filled('group'), function ($query) use ($request) {
                $query->where('coa.group', trim($request->group));
            })
            ->when($isAssets, function ($query) {
                $query->where('coa.account_type', 'asset');
            }, function ($query) {
                $query->where('coa.account_type', '!=', 'asset');
            })
            ->groupBy('coa.id', 'c.id');

        // Query the total budgets requested for the chart of accounts
        $coaBudgetRequestsQuery = BudgetRequestDetail::query()
            ->join('budget_requests as br', 'br.id', '=', 'budget_request_details.budget_request_id')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'budget_request_details.coa_id')
            ->whereNull('budget_request_details.parent_id')
            ->when($isAssets, function ($query) {
                $query->where('coa.account_type', 'asset');
            }, function ($query) {
                $query->where('coa.account_type', '!=', 'asset');
            })
            ->when($request->filled('start_date'), function ($query) use ($request) {
                $query->where('br.created_at', '>=', $request->start_date);
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                $query->where('br.created_at', '<=', $request->end_date);
            })
            ->select(
                'br.id as budget_request_id',
                'br.budget_no',
                'br.category_id',
                'budget_request_details.business_entities_id',
                'budget_request_details.business_sites_id',
                'budget_request_details.business_units_id',
                'coa.id as chart_of_account_id',
                DB::raw('COALESCE(SUM(br.amount), 0) as budget_request')
            )
            ->groupBy('br.id');

        // Main query for the chart of accounts and total budget
        $query = ChartOfAccount::query()
            ->select(
                DB::raw('CONCAT(chart_of_accounts.accounting_code, " - ", chart_of_accounts.name) as chart_of_account'),
                DB::raw('coa_budgets.budget'),
                DB::raw('budget_requests.budget_request'), // Use COALESCE to return 0 if no requests
                DB::raw('coa_budgets.budget - budget_requests.budget_request as budget_left_over'),
                DB::raw('COALESCE(SUM(transaction_payments.amount), 0) as actual_sum') // Aggregate payment amount for actual sum
            )
            ->leftJoinSub($coaBudgetsQuery, 'coa_budgets', function ($join) {
                $join->on('coa_budgets.chart_of_account_id', '=', 'chart_of_accounts.id');
            })
            ->leftJoinSub($coaBudgetRequestsQuery, 'budget_requests', function ($join) {
                $join->on('budget_requests.chart_of_account_id', '=', 'chart_of_accounts.id');
            })
            ->leftJoin('transactions', 'transactions.ref_no', '=', 'budget_requests.budget_no')
            ->leftJoin('transaction_payments', 'transaction_payments.transaction_id', '=', 'transactions.id')
            ->whereNotNull('coa_budgets.budget');

        // Optional filters based on request
        $filters = [
            'budget_requests.business_entities_id' => $request->entities_id,
            'budget_requests.business_sites_id' => $request->sites_id,
            'budget_requests.business_units_id' => $request->units_id,
            'budget_requests.category_id' => $request->category_id,
            'budget_requests.chart_of_account_id' => $request->chart_of_account_id // Correct COA filter
        ];

        foreach ($filters as $key => $value) {
            if (!empty($value)) {
                $query->where($key, $value);
            }
        }

        // Aggregate by COA and category for correct grouping
        return $query->groupBy('chart_of_accounts.id');
    }

    public function dashboardCountRevise($isAssets = null, $isFilter = null): Builder
    {
        $budgetsSubQuery = DB::table('budgets as b')
            // ->select('b.category_id')
            // ->when(request()->expense_id, function ($q) {
            //     $q->select('b.chart_of_account_id');
            // })
            ->select(
                'b.category_id',
                'b.chart_of_account_id',
                // DB::raw('SUM(b.month_1) as month_1'),
                // DB::raw('SUM(b.month_2) as month_2'),
                // DB::raw('SUM(b.month_3) as month_3'),
                // DB::raw('SUM(b.month_4) as month_4'),
                // DB::raw('SUM(b.month_5) as month_5'),
                // DB::raw('SUM(b.month_6) as month_6'),
                // DB::raw('SUM(b.month_7) as month_7'),
                // DB::raw('SUM(b.month_8) as month_8'),
                // DB::raw('SUM(b.month_9) as month_9'),
                // DB::raw('SUM(b.month_10) as month_10'),
                // DB::raw('SUM(b.month_11) as month_11'),
                // DB::raw('SUM(b.month_12) as month_12'),
                // DB::raw('SUM(b.semester_1) as semester_1'),
                // DB::raw('SUM(b.semester_2) as semester_2'),
                // DB::raw('SUM(b.quarter_1) as quarter_1'),
                // DB::raw('SUM(b.quarter_2) as quarter_2'),
                // DB::raw('SUM(b.quarter_3) as quarter_3'),
                // DB::raw('SUM(b.quarter_4) as quarter_4'),
                DB::raw('SUM(b.yearly) as yearly')
            )
            // ->addSelect(DB::raw('SUM(b.yearly) as yearly'))
            ->groupBy('b.category_id')
            ->groupBy('b.chart_of_account_id');
        // ->when(request()->category_id, function ($q) {
        //     $q->groupBy('b.category_id');
        // })
        // ->when(request()->expense_id, function ($q) {
        //     $q->groupBy('b.chart_of_account_id');
        // });

        if ($isFilter) {
            $budgetsSubQuery->when(request()->entities_id, function ($q) {
                $q->where('b.business_entities_id', request()->entities_id);
            });
            $budgetsSubQuery->when(request()->sites_id, function ($q) {
                $q->where('b.business_sites_id', request()->sites_id);
            });
            $budgetsSubQuery->when(request()->units_id, function ($q) {
                $q->where('b.business_units_id', request()->units_id);
            });
            $budgetsSubQuery->when(request()->category_id, function ($q) {
                $q->where('b.category_id', request()->category_id);
            });
            // $budgetsSubQuery->whereBetween('b.created_at', [request()->start_date, request()->end_date]);
        }

        $budgetRequestsSubQuery = DB::table('budget_requests as br')
            ->select(
                'ec.id as expense_id',
                'ec.code as expense_code',
                'ec.name as expense_name',
                'br.category_id',
                'br.coa',
                'br.budget_no',
                'br.created_at',
                'b.chart_of_account_id',
                // DB::raw('if(br.coa = b.chart_of_account_id,`br`.`amount`,0) as amount'),
                // DB::raw('if(br.coa = b.chart_of_account_id, `tr`.`final_total`,0) as final_total'),
                'br.amount',
                'tr.final_total',
                // DB::raw('SUM(br.amount) as amount'),
                // DB::raw('SUM(tr.final_total) as final_total'),
                // 'b.month_1',
                // 'b.month_2',
                // 'b.month_3',
                // 'b.month_4',
                // 'b.month_5',
                // 'b.month_6',
                // 'b.month_7',
                // 'b.month_8',
                // 'b.month_9',
                // 'b.month_10',
                // 'b.month_11',
                // 'b.month_12',
                // 'b.semester_1',
                // 'b.semester_2',
                // 'b.quarter_1',
                // 'b.quarter_2',
                // 'b.quarter_3',
                // 'b.quarter_4',
                // 'b.yearly'
                DB::raw('if(b.chart_of_account_id = br.coa, b.yearly, 0) as yearly')
            )
            ->distinct()
            ->leftJoin('expense_categories as ec', 'ec.id', '=', 'br.expense_id')
            // ->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.chart_of_account_id', '=', 'br.coa')
            // ->mergeBindings($budgetsSubQuery)
            ->leftJoin('transactions as tr', 'tr.ref_no', '=', 'br.budget_no')
            ->leftJoin('chart_of_accounts as coa', 'coa.id', '=', 'br.coa')
            ->groupBy(
                'br.category_id',
                'br.coa',
                'br.budget_no',
                'br.created_at',
                'b.chart_of_account_id',
                'ec.id',
                // 'ec.code',
                // 'ec.name',
                // 'b.month_1',
                // 'b.month_2',
                // 'b.month_3',
                // 'b.month_4',
                // 'b.month_5',
                // 'b.month_6',
                // 'b.month_7',
                // 'b.month_8',
                // 'b.month_9',
                // 'b.month_10',
                // 'b.month_11',
                // 'b.month_12',
                // 'b.semester_1',
                // 'b.semester_2',
                // 'b.quarter_1',
                // 'b.quarter_2',
                // 'b.quarter_3',
                // 'b.quarter_4',
                // 'b.yearly',
                DB::raw('if(b.chart_of_account_id = br.coa, b.yearly, 0)'),
                // DB::raw('if(br.coa = b.chart_of_account_id,`br`.`amount`,0)'),
                // DB::raw('if(br.coa = b.chart_of_account_id, `tr`.`final_total`,0)')
                'br.amount',
                'tr.final_total'
            );

        if (empty(request()->category_id) && empty(request()->expense_id) && empty(request()->entities_id) && empty(request()->site_id)  && empty(request()->units_id)) {
            // $budgetRequestsSubQuery->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.chart_of_account_id', '=', 'br.coa')
            // $budgetRequestsSubQuery->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.category_id', '=', 'br.category_id')
            $budgetRequestsSubQuery->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), function ($join) {
                $join->on('b.chart_of_account_id', '=', 'br.coa')
                    ->on('b.category_id', '=', 'br.category_id');
            })
                ->mergeBindings($budgetsSubQuery);
        } else {
            $budgetRequestsSubQuery->when(request()->category_id && request()->expense_id, function ($q) use ($budgetsSubQuery) {
                $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), function ($join) {
                    $join->on('b.chart_of_account_id', '=', 'br.coa')
                        ->on('b.category_id', '=', 'br.category_id');
                })->mergeBindings($budgetsSubQuery);
            }, function ($q) use ($budgetsSubQuery) {
                $q->when(request()->category_id || request()->expense_id, function ($q) use ($budgetsSubQuery) {
                    $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), function ($join) {
                        $join->on('b.chart_of_account_id', '=', 'br.coa')
                            ->on('b.category_id', '=', 'br.category_id');
                    })
                        ->mergeBindings($budgetsSubQuery);
                });

                // $q->when(request()->category_id, function ($q) use ($budgetsSubQuery) {
                //     $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), function ($join) {
                //         $join->on('b.category_id', '=', 'br.category_id');
                //     })
                //         ->mergeBindings($budgetsSubQuery);
                // });

                // $q->when(request()->category_id, function ($q) use ($budgetsSubQuery) {
                //     $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.category_id', '=', 'br.category_id')
                //         ->mergeBindings($budgetsSubQuery);
                // });


                // $q->when(request()->expense_id, function ($q) use ($budgetsSubQuery) {
                //     $q->leftJoin(DB::raw("({$budgetsSubQuery->toSql()}) as b"), 'b.chart_of_account_id', '=', 'br.coa')
                //         ->mergeBindings($budgetsSubQuery);
                // });
            });
        }


        if ($isAssets) {
            $budgetRequestsSubQuery->where('coa.account_type', $isAssets == 'yes' ? 'asset' : '!=', 'asset');
        }

        if ($isFilter) {
            $budgetRequestsSubQuery->when(request()->expense_id, function ($q) {
                $q->where('ec.id', request()->expense_id);
            });

            $budgetRequestsSubQuery->when(request()->entities_id, function ($q) {
                $q->where('br.business_entities_id', request()->entities_id);
            });
            $budgetRequestsSubQuery->when(request()->sites_id, function ($q) {
                $q->where('br.business_sites_id', request()->sites_id);
            });
            $budgetRequestsSubQuery->when(request()->units_id, function ($q) {
                $q->where('br.business_units_id', request()->units_id);
            });
            $budgetRequestsSubQuery->when(request()->category_id, function ($q) {
                $q->where('br.category_id', request()->category_id);
            });
            $budgetRequestsSubQuery->when(request()->expense_id, function ($q) {
                $q->where('br.expense_id', request()->expense_id);
            });
        }
        $budgetRequestsSubQuery->whereBetween('br.created_at', [request()->start_date, request()->end_date]);

        $finalQuery = DB::table(DB::raw("({$budgetRequestsSubQuery->toSql()}) as br"))
            ->mergeBindings($budgetRequestsSubQuery)
            ->select(
                'br.expense_id',
                'br.expense_code',
                'br.expense_name',
                // 'br.amount as budget_request_summary',
                // 'br.final_total as actual_sum',
                DB::raw('SUM(br.amount) as budget_request_summary'),
                DB::raw('SUM(br.final_total) as actual_sum'),
                // DB::raw('br.amount as budget_request_summary'),
                // DB::raw('br.final_total as actual_sum'),
                // DB::raw('IFNULL(
                //     br.month_1+br.month_2+br.month_3+br.month_4+br.month_5+br.month_6+br.month_7+br.month_8+br.month_9+br.month_10+
                //     br.month_11+br.month_12+br.semester_1+br.semester_2+br.quarter_1+br.quarter_2+br.quarter_3+br.quarter_4+br.yearly
                // ,0) as sum_month')
                // DB::raw('SUM(IFNULL(br.yearly,0)) as sum_month')
                DB::raw('IFNULL(br.yearly,0) as sum_month')
            )
            ->groupBy('br.expense_id')
            ->groupBy(DB::raw('IFNULL(br.yearly,0)'));

        $lastQuery = DB::table(DB::raw("({$finalQuery->toSql()}) as z"))
            ->mergeBindings($finalQuery)
            ->select(
                'z.expense_id',
                'z.expense_code',
                'z.expense_name',
                DB::raw('SUM(z.budget_request_summary) as budget_request_summary'),
                DB::raw('SUM(z.actual_sum) as actual_sum'),
                DB::raw('SUM(IFNULL(z.sum_month, 0)) as sum_month')
            )
            ->groupBy('z.expense_id')
            ->orderBy('z.expense_code')
            ->orderBy('z.expense_name');

        return BudgetRequests::query()
            ->from(DB::raw("({$lastQuery->toSql()}) as z"))
            ->mergeBindings($lastQuery);
    }

    public function getBudgetType(): array
    {
        return [
            'vendor_payment'    => 'Vendor Payment',
            'advance'           => 'Advance',
            'reimbursement'     => 'Reimbursement',
            'funds_receipt'     => 'Funds Receipt'
        ];
    }

    public function updateFtaWhenPaid($transactions): bool
    {
        $status = (new FTAService())->getFtaStatusByName('Completed');
        return BudgetRequests::where('budget_no', $transactions->ref_no)
            ->update(['status_fta_id' => $status->status_id]);
    }

    public function getChartOfAccounts(array $filter)
    {
        $coa = ChartOfAccount::query();

        if (!empty($filter['business_entities_id'])) {
            $coa->whereHas('coaHasLocations', function ($query) use ($filter) {
                if (is_array($filter['business_entities_id'])) {
                    return $query->whereIn('business_entities_id', $filter['business_entities_id']);
                } else {
                    return $query->where('business_entities_id', $filter['business_entities_id']);
                }
            });
        }

        if (!empty($filter['business_sites_id'])) {
            $coa->whereHas('coaHasLocations', function ($query) use ($filter) {
                if (is_array($filter['business_entities_id'])) {
                    return $query->whereIn('business_sites_id', $filter['business_sites_id']);
                } else {
                    return $query->where('business_sites_id', $filter['business_sites_id']);
                }
            });
        }

        if (!empty($filter['category_id'])) {
            $coa->whereHas('coaDepartments', function ($query) use ($filter) {
                $query->where('chart_of_account_departments.category_id', $filter['category_id']);
            });
        }

        return $coa->get();
    }
}
