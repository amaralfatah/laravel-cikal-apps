<?php

namespace App\Http\Controllers;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Services\Services\FTAService;
use Modules\Budgeting\Services\BudgetService;

class FTAController extends Controller
{
    public FTAService    $ftaService;
    public BudgetService $budgetService;

    public function __construct(FTAService $ftaService, BudgetService $budgetService)
    {
        $this->ftaService    = $ftaService;
        $this->budgetService = $budgetService;
    }

    public function index()
    {
        $id               = auth()->user()->business_id;
        $businessEntities = BusinessLocation::forDropdown($id);
        $businessSites    = BusinessEntities::forDropdown($id);
        $businessUnits    = BusinessUnits::forDropdown($id);

        if (request()->ajax()) {
            $query          = $this->ftaService->getDataFta();
            $UnitsPermitted = auth()->user()->permitted_locations_units();

            if ($UnitsPermitted != 'all' && auth()->user()->hasRole('Cashier#1')) {
                $query->where(function (Builder $query) use ($UnitsPermitted) {
                    $query->whereIn('budget_requests.business_units_id', $UnitsPermitted);
                });
                $query->whereHas('transactionPayments', function ($payments) {
                    $payments->where('method', 'cash');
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
                  ->when(request()->filled('fta_filter_payment_method'), function ($query) {
                      $query->whereHas('transactionPayments', function ($payments) {
                          $payments->where('method', request()->fta_filter_payment_method);
                      });
                  })
                  ->when(request()->filled('start_date'), function ($query) {
                      $query->whereBetween('budget_requests.created_at',
                          [request()->start_date . ' 00:00:01', request()->end_date . ' 23:59:59']);
                  })
            ;
            return $this->ftaService->datatablesList($query);
        }

        return view('fta.index', compact('businessEntities', 'businessSites', 'businessUnits'));
    }

    public function create(Request $request, $id)
    {
        return view('fta.create', compact('id', 'request'));
    }

    public function update(Request $request, $id): array
    {
        $query = $this->ftaService->getDataFta()->findOrFail($id);

        if (blank($query->attachments ?? [])) {
            return [
                'success' => false,
                'msg'     => 'Failed to set settlement because ' . $query->added_by . ' not upload documents for budget no ' . $query->budget_no . ' '
            ];
        }

        try {
            $query->transactions()
                  ->where('ref_no', $query->budget_no)
                  ->update([
                      'settlement_date' => $request->settlement_date
                  ])
            ;
            $output = [
                'success' => true,
                'msg'     => 'Set Successfully'
            ];
        } catch (Exception $e) {
            \Log::error($e->getMessage());
        }

        return $output;
    }

}
