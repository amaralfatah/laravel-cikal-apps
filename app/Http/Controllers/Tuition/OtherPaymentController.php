<?php

namespace App\Http\Controllers\Tuition;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\Http\Controllers\Controller;
use App\Tuition;
use App\Utils\TuitionUtil;
use Carbon\Carbon;

class OtherPaymentController extends Controller
{
    protected TuitionUtil $tuitionUtil;

    public function __construct(TuitionUtil $tuitionUtil)
    {
        $this->tuitionUtil = $tuitionUtil;
    }

    public function index()
    {
        try {
            if (!auth()->user()->can('payment.view') || !auth()->user()->can('sell.payments')) {
                abort(403, 'Unauthorized action.');
            }

            $businessId = request()->session()->get('user.business_id');
            $businessLocations = BusinessLocation::forDropdown($businessId);
            $businessLocationSites = BusinessEntities::forDropdown($businessId);
            $businessUnits = BusinessUnits::forDropdown($businessId);

            $countPaymentDue = Tuition::where('due_date', '>', Carbon::now()->format('Y-m-d'))->count();
            $countPaymentPaid = Tuition::where('invoice_amount', '!=', null)->count();

            if (request()->ajax()) {
                $query = $this->tuitionUtil->getData($businessId);
                $query = $query->whereNot('tuitions.invoice_type', 'tuition_fee');
                return datatables()->of($query)
                    ->addIndexColumn()
                    ->make(true);
            }

            return view('tuition.other_payment.index', compact(
                'businessLocations',
                'businessLocationSites',
                'businessUnits',
                'countPaymentDue',
                'countPaymentPaid',
            ));

        } catch (\Exception $e) {
            \Log::error('Error in index method: ' . $e->getMessage());
            throw $e;
        }
    }
}
