<?php

namespace App\Http\Controllers;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\Transaction;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Log;
use Modules\Budgeting\Services\BudgetService;
use App\Services\Services\AccountabilityService;
use Mpdf\Mpdf;
use Mpdf\MpdfException;

class AccountabilityController extends Controller
{
    public AccountabilityService $accountabilityService;

    public function __construct(AccountabilityService $accountabilityService)
    {
        $this->accountabilityService = $accountabilityService;
    }

    public function index()
    {
        if (!auth()->user()->can('accountability.view')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id       = request()->session()->get('user.business_id');
        $businessLocations = BusinessLocation::forDropdown($business_id);
        $businessSites     = BusinessEntities::forDropdown($business_id);
        $businessUnits     = BusinessUnits::forDropdown($business_id);

        return view('advance.index', compact('businessLocations', 'businessSites', 'businessUnits'));
    }

    public function create(Request $request, $id)
    {
        $query  = (new BudgetService())
            ->getDetailBudgetRequest()
            ->with(['transactions:id,ref_no,payment_status,actual_br,document', 'attachments'])
            ->where('budget_requests.budget_type', 'advance')
            ->findOrFail($id)
        ;
        $actual = collect($query->transactions)->pluck('actual_br')->join('');
        return view('accountability.create', compact('id', 'actual'));
    }

    public function update(Request $request, $id)
    {
        $query = (new BudgetService())
            ->getDetailBudgetRequest()
            ->with(['transactions:id,ref_no,payment_status,actual_br,document', 'attachments'])
            ->where('budget_requests.budget_type', 'advance')
            ->findOrFail($id)
        ;
        try {
            $query->transactions()
                  ->update(
                      ['actual_br' => $request->actual_br])
            ;
            return [
                'success' => true,
                'msg'     => 'Successfully'
            ];
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return [
                'success' => false,
                'msg'     => $e->getMessage()
            ];
        }
        // abort(403);
    }

    public function listingData()
    {
        if (request()->ajax()) {
            $query             = (new BudgetService())
                ->getDetailBudgetRequest()
                ->with(['transactions:id,ref_no,payment_status,actual_br,document', 'attachments'])
                ->where('budget_requests.budget_type', 'advance')
            ;
            $entitiesPermitted = auth()->user()->permitted_locations_entities();

            if ($entitiesPermitted != 'all' && auth()->user()->can('accountability.view_entities_self')) {
                $query->where(function (Builder $query) use ($entitiesPermitted) {
                    $query->whereIn('budget_requests.business_sites_id', $entitiesPermitted);
                });
            }

            if (auth()->user()->hasAnyPermission(['accountability.view_only_self'])) {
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
                      $query->whereBetween('budget_requests.created_at',
                          [request()->start_date . ' 00:00:01', request()->end_date . ' 23:59:59']);
                  })
            ;


            return $this->accountabilityService->datatables($query);
        }
        return false;
    }

    /**
     * @throws MpdfException
     */
    public function downloads($id)
    {
         $query  = (new BudgetService())
                ->getDetailBudgetRequest()
                ->with(['transactions:id,ref_no,payment_status,actual_br,document', 'attachments'])
                ->where('budget_requests.budget_type', 'advance')
                ->findOrFail($id);

         $html = view('accountability.partials.pdf.print', compact('query'))->render();
         $mpdf = new Mpdf([
            'tempDir' => public_path('uploads/temp'),
                    'mode' => 'utf-8',
                    'autoScriptToLang' => true,
                    'autoLangToFont' => true,
                    'autoVietnamese' => true,
                    'autoArabic' => true,
                    'margin_top' => 8,
                    'margin_bottom' => 8,
                    'debug' => true
                ]);
         $mpdf->useSubstitutions = true;
         $mpdf->curlAllowUnsafeSslRequests = true;
         $mpdf->SetTitle(__('lang_v1.accountability_menu'). '-'. $query->added_by);
         $mpdf->WriteHTML($html);
         $mpdf->Output(__('lang_v1.accountability_menu'). '-'. $query->added_by.'.pdf');

         return view('accountability.partials.pdf.print', compact('query'));
    }
}
