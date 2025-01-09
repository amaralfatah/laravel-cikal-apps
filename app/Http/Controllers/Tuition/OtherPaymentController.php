<?php

namespace App\Http\Controllers\Tuition;

use App\BusinessLocation;
use App\BusinessEntities;
use App\BusinessUnits;
use App\Http\Controllers\Controller;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use Modules\Budgeting\Entities\BudgetRequests;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OtherPaymentController extends Controller
{
    protected TransactionUtil $transactionUtil;

    public function __construct(TransactionUtil $transactionUtil)
    {
        $this->transactionUtil = $transactionUtil;
    }

    public function index()
    {
        $business_id = request()->session()->get('user.business_id');

        $countPaymentDue = BudgetRequests::whereHas('budgetApprovals', function (Builder $query) {
            $query->where('approval_by_budget_creator', 3)
                ->where('approval_by_budget_owner', 3)
                ->where('approval_by_budget_controller', 3);
        })
            ->whereDoesntHave('transactions', function (Builder $query) {
                $query->whereIn('payment_status', ['partial', 'paid']);
            })
            ->whereNull('deleted_at')
            ->count();

        $totalBudgetRequest = BudgetRequests::whereHas('budgetApprovals', function (Builder $query) {
            $query->where('approval_by_budget_creator', 3)
                ->where('approval_by_budget_owner', 3)
                ->where('approval_by_budget_controller', 3);
        })
            ->whereNull('deleted_at')
            ->count();

        $countPaymentPaid = BudgetRequests::whereHas('budgetApprovals', function (Builder $query) {
            $query->where('approval_by_budget_creator', 3)
                ->where('approval_by_budget_owner', 3)
                ->where('approval_by_budget_controller', 3);
        })
            ->whereDoesntHave('transactions', function (Builder $query) {
                $query->whereIn('payment_status', ['partial', 'due']);
            })
            ->whereNull('deleted_at')
            ->count();

        $countPaymentPartial = ($totalBudgetRequest ?? 0) - ($countPaymentPaid ?? 0) - ($countPaymentDue ?? 0);

        $getPaymentMethod = (new Util())->payment_types(null, null, $business_id);
        $business_locations = BusinessLocation::forDropdown($business_id, false);
        $businessSites = BusinessEntities::forDropdown($business_id, false);
        $businessUnits = BusinessUnits::forDropdown($business_id, false);

        if (request()->ajax()) {
            $sell = $this->transactionUtil->getListSells($business_id, 'sell');
            $sell->where('transactions.invoice_type', 'tuition_fee')
                ->addSelect('transactions.invoice_type', 'transactions.grade', 'transactions.period', 'transactions.discount_ctm', 'transactions.discount_sibling', 'transactions.discount_annual', 'transactions.discount_other');

            return datatables()->eloquent($sell)
                ->addColumn('student_id', fn($row) => $row->contact_id)
                ->addColumn('student_name', fn($row) => $row->name)
                ->toJson();
        }

        return view('tuition.other_payment.index', compact('getPaymentMethod', 'business_locations', 'businessSites', 'businessUnits', 'countPaymentDue', 'countPaymentPartial', 'countPaymentPaid'));
    }
}
