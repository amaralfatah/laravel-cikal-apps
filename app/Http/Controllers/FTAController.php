<?php

namespace App\Http\Controllers;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use Exception;
use Illuminate\Http\Request;
use App\Services\Services\FTAService;
use Illuminate\Support\Facades\Validator;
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

    public function status($id, $type)
    {
        $status = $this->ftaService->statusForDropdown($type);
        $query  = $this->ftaService->getDataFta()->findOrFail($id);

        return view('fta.partials.updateStatus', compact(
            'status',
            'id',
            'query'
        ));
    }

    public function changeStatus($id, Request $request)
    {
        $props = $request->all();

        if (request()->ajax()) {
            try {
                $validator = Validator::make(
                    $request->all(),
                    ['status' => 'required'],
                    ['status.required' => 'Please select status']
                );

                if ($validator->fails()) {
                    return [
                        'success' => false,
                        'msg'     => $validator->errors()->first('status')
                    ];
                }

                // -- update status FTA
                $this->ftaService->changeStatusFta($id, $props['note'] ?? $props['note_fta']);
                $setDate = $this->ftaService->getDataFta()->find($id);

                if (str_contains($setDate->ftaStatuses->name, 'Verify To Payment')) {
                    $transaction = $setDate->transactions();
                    $scheduleDate = $this->ftaService->calculateSchedulePayments($setDate);
                    $transaction->update(['schedule_on' =>  $scheduleDate]);

                    // start new flow also create jurnal , this neew flow update june 11,2024
                    $budgetDetail = $this->budgetService
                        ->getDetailBudgetRequest()
                        ->addSelect(
                            'budget_requests.business_units_id',
                            'budget_requests.business_entities_id',
                            'budget_requests.vendor_id',
                            'tc.journal_entry_id as journal_id'
                        )
                        ->with([
                            'transactions:id,ref_no,payment_status,type,total_before_tax,tax_amount,wht_tax_amount,final_total',
                            'contact' => function ($query) {
                                $query->select('id', 'supplier_business_name', 'coa_id', 'coa_name', 'tax_rates_id')
                                    ->with(['taxRate:id,name,coa_id,tax_object_desc,amount,amount_non_npwp']);
                            },
                            'userContact:id,first_name,last_name,email,bank_details',
                            'taxRate:id,name,coa_id,tax_object_desc,amount,amount_non_npwp',
                            'ftaStatuses' => function ($query) {
                                $query->withoutGlobalScope('isShow');
                            }
                        ])
                        ->findOrFail($id);
                    // -- save journal entry to accounting when change status to verify to payment
                    $this->budgetService->mappingToAccounting($budgetDetail);
                    // return response()->json(['data' => $test]);
                    // end new flow
                }

                // if (str_contains($setDate->ftaStatuses->name, 'Received by FTA')) {
                if (str_contains($setDate->ftaStatuses->name, 'Verified')) {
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
