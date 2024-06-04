<?php

namespace App\Http\Controllers;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use Exception;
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
        $ftaStatus        = $this->ftaService->statusForDropdown();
        $budgetType       = $this->budgetService->getBudgetType();

        if (request()->ajax()) {
            $query          = $this->ftaService->getDataFta();
            $this->ftaService->filteredData($query);
            return $this->ftaService->datatablesList($query);
        }

        return view('fta.index', compact(
            'businessEntities',
            'businessSites',
            'businessUnits',
            'ftaStatus',
            'budgetType'
        ));
    }

    public function create(Request $request, $id)
    {
        return view('fta.create', compact('id', 'request'));
    }

    public function update($id)
    {
        if (\request()->ajax()) {
            $query = $this->ftaService->getDataFta()->findOrFail($id);

            if (blank($query->attachments ?? [])) {
                return [
                    'success' => false,
                    'msg'     => 'Failed to set settlement because ' . $query->added_by . ' not upload documents for budget no ' . $query->budget_no . ' '
                ];
            }
            try {
                return $this->ftaService->updateSettle($query);
            } catch (Exception $e) {
                \Log::error($e->getMessage());
            }
        }
    }

    public function status($id)
    {
        $status = $this->ftaService->statusForDropdown();
        $query  = $this->ftaService->getDataFta()
            ->findOrFail($id);
        return view('fta.partials.updateStatus', compact(
            'status',
            'id',
            'query'
        ));
    }

    public function changeStatus($id)
    {
        if (request()->ajax()) {
            try {
                // -- update status FTA
                $this->ftaService->changeStatusFta($id);
                $setDate = $this->ftaService->getDataFta()->find($id);

                if (str_contains($setDate->ftaStatuses->name, 'Verify To Payment')) {
                    $transaction = $setDate->transactions();
                    $scheduleDate = $this->ftaService->calculateSchedulePayments($setDate);
                    $transaction->update(['schedule_on' =>  $scheduleDate]);
                }

                if (str_contains($setDate->ftaStatuses->name, 'Received by FTA')) {
                    $transaction = $setDate->transactions();
                    $transaction->update(['received_date_by_fta' => date('Y-m-d')]);
                }
            } catch (Exception $e) {
                \Log::warning($e->getFile() . ' ' . $e->getMessage());
                return [
                    'success' => false,
                    'msg'     => $e->getFile() . ' ' . $e->getMessage()
                ];
            }

            return [
                'success' => true,
                'msg'     => __('lang_v1.success')
            ];
        }
    }
}
