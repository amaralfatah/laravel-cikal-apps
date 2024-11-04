<?php

namespace App\Http\Controllers;

use App\BusinessLocation;
use App\BusinessEntities;
use App\BusinessUnits;
use App\FtaStatus;
use App\Utils\Util;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Budgeting\Services\BudgetService;
use App\Services\Services\TreasuryService;

class TreasuryController extends Controller
{
    public TreasuryService $treasuryServices;

    public function __construct(TreasuryService $treasuryServices)
    {
        $this->treasuryServices = $treasuryServices;
    }


    public function index()
    {
        //        dd($this->treasuryServices->getDatatablesQuery()->get()->toArray());
        $business_id = request()->session()->get('user.business_id');

        $countPaymentDue = $this->treasuryServices->summaryDashboard()['payment_due'];
        $totalBudgetRequest = $this->treasuryServices->summaryDashboard()['total_budget'];
        $countPaymentPaid = $this->treasuryServices->summaryDashboard()['payment_paid'];
        $countPaymentPartial = ($totalBudgetRequest ?? 0) - ($countPaymentPaid ?? 0) - ($countPaymentDue ?? 0);
        $getPaymentMethod = (new Util())->payment_types(null,null,$business_id);
        $business_locations = BusinessLocation::forDropdown($business_id, true);
        $businessSites = BusinessEntities::forDropdown($business_id, true);
        $businessUnits = BusinessUnits::forDropdown($business_id, true);
        $ftaStatuses = FtaStatus::whereIn('name', ['Verify To Payment', 'Completed'])->pluck('name', 'status_id');

        return view('treasury.index', compact('getPaymentMethod', 'business_locations', 'businessSites', 'businessUnits', 'countPaymentDue', 'countPaymentPartial', 'countPaymentPaid', 'ftaStatuses'));
    }

    public function update(int $id): JsonResponse
    {
        $processingDate = Carbon::parse(request()->processing_date);
        $dueDate = Carbon::parse(request()->due_date_at);
        $paymentSchedule = Carbon::parse(request()->payment_schedule);

        if (!$processingDate->isToday() && !$processingDate->isTomorrow() && $processingDate->isPast()) {
            $output = [
                'success' => false,
                'msg'     => 'Processing Date Cannot Be In The Past',
            ];
            return response()->json($output);
        }

        if (!$dueDate->isToday() && !$dueDate->isTomorrow() && $dueDate->isPast()) {
            $output = [
                'success' => false,
                'msg'     => 'Due Date Cannot Be In The Past',
            ];
            return response()->json($output);
        }

        $query = $this->treasuryServices->getDatatablesQuery();
        $entity = $query->find($id);
        $columnName = [];

        if (request()->type == 'treasury') {
            $columnName = ['processing_date' => request()->processing_date];
        }

        if (request()->type == 'due_date') {
            $columnName = ['due_date_at' => $dueDate];
        }

        if (request()->type == 'payment_schedule') {
            $columnName = ['schedule_on' => $paymentSchedule];
        }

        $entity->transactions()
            ->where('ref_no', $entity->budget_no)
            ->update($columnName);

        $output = [
            'success' => true,
            'msg'     => __('lang_v1.success'),
        ];

        return response()->json($output);
    }

    public function listBudgetRequest()
    {
        if (request()->ajax()) {
            $query = $this->treasuryServices->getDatatablesQuery();
            return $this->treasuryServices->datatableServices($query);
        }
        return false;
    }

    public function modalSetTreasury(Request $request, int $id)
    {
        $type = $request->type;
        return view('treasury.create', compact('id', 'type'));
    }
}
