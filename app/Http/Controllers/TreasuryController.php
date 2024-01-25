<?php

namespace App\Http\Controllers;

use App\BusinessLocation;
use App\BusinessEntities;
use App\BusinessUnits;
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
       /* if (!auth()->user()->can('payment.view') || !auth()->user()->can('sell.payments')) {
            abort(403, 'Unauthorized action.');
        }*/

        $business_id = request ()->session ()->get ( 'user.business_id' );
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

        $countPaymentPartial = ($totalBudgetRequest ?? 0) - ($countPaymentPaid ?? 0) - ($countPaymentDue ?? 0);

        $business_locations = BusinessLocation::forDropdown ( $business_id, true);
		$businessSites = BusinessEntities::forDropdown($business_id, true);
        $businessUnits = BusinessUnits::forDropdown($business_id, true);

        return view('treasury.index', compact('business_locations', 'businessSites', 'businessUnits', 'countPaymentDue', 'countPaymentPartial', 'countPaymentPaid'));
    }

    public function update(Request $request, int $id): JsonResponse
    {
       $processingDate = Carbon::parse($request->processing_date);
       $dueDate = Carbon::parse($request->due_date_at);

        if ($processingDate->isBefore(Carbon::today()) || $dueDate->isBefore(Carbon::today())) {
            $output = [
                'success' => false,
                'msg'     => 'Date Cannot Be Less Than Today',
            ];
            return response()->json($output);
        }

        $query = (new BudgetService())
            ->getDetailBudgetRequest()
            ->whereHas('taxRate')
            ->findOrFail($id);

        $columnName = [];
        if ($request->type === 'treasury') {
            $columnName = ['processing_date' => $request->processing_date];
        }

        if ($request->type === 'due_date'){
            $columnName = ['due_date_at' => $request->due_date_at];
        }

        $query->transactions()
              ->where('ref_no', $query->budget_no)
              ->update($columnName);

        $output = [
            'success' => true,
            'msg'     => 'Set Successfully',
        ];

        return response()->json($output);
	}

    public function listBudgetRequest()
    {
        if (request()->ajax()) {
            $query = $this->treasuryServices->getDatatablesQuery();
            $entitiesPermitted = auth()->user()->permitted_locations_entities();

            if ($entitiesPermitted != 'all' && auth()->user()->can('budgeting.approval_as_owner')) {
                $query->where(function (Builder $query) use ($entitiesPermitted) {
                    $query->whereIn('budget_requests.business_sites_id', $entitiesPermitted);
                });
            }

            if (auth()->user()->hasAnyPermission(['budgeting.view_only_self'])) {
                $user_id = auth()->user()->id;
                $query->where(function (Builder $query) use ($user_id) {
                    $query->where('budget_requests.created_by', $user_id);
                });
            }

            $query->when(request()->filled('business_sites_id'), function ($query) {
                $query->where('budget_requests.business_sites_id', request()->business_sites_id);
            })
            ->when(request()->filled('location_id'), function ($query) {
                $query->where('budget_requests.business_entities_id', request()->location_id);
            })
            ->when(request()->filled('business_units_id'), function ($query) {
                $query->where('budget_requests.business_units_id', request()->business_units_id);
            })
            ->when(request()->filled('start_date'), function ($query) {
                $query->whereBetween('budget_requests.created_at', [request()->start_date.' 00:00:01', request()->end_date.' 23:59:59']);
            });

            return $this->treasuryServices->datatableServices($query);
        }
        return false;
    }

     public function modalSetTreasury(Request $request, int $id)
     {
         $type = $request->type;
        return view ( 'treasury.create', compact('id', 'type'));
     }

}
