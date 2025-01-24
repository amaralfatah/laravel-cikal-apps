<?php

namespace App\Http\Controllers\Tuition;

use App\CoaMappingTuition;
use App\Enums\BillingTypeEnum;
use App\Enums\DiscountTypeEnum;
use App\Enums\GradeEnum;
use App\Enums\InvoiceTypeEnum;
use App\Enums\PaymentTermEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\ChartOfAccount;

class SettingController extends Controller
{
    public function index()
    {
        $coaMappingTuitions = CoaMappingTuition::with('chartOfAccount')
            ->orderBy('created_at', 'desc')
            ->get();

        $invoice_types = InvoiceTypeEnum::toArray();
        $discount_types = DiscountTypeEnum::toArray();
        $billing_types = BillingTypeEnum::toArray();
        $payment_terms = PaymentTermEnum::toArray();
        $grades = GradeEnum::toArray();

        return view('tuition.settings.index', compact(
            'coaMappingTuitions',
            'invoice_types',
            'discount_types',
            'billing_types',
            'payment_terms',
            'grades'
        ));
    }

    public function edit($id)
    {
        $mapping = CoaMappingTuition::findOrFail($id);

        $coa_options = ChartOfAccount::where('active', 1)
            ->whereNull('deleted_at')
            ->get();

        return response()->json([
            'invoice_type' => $mapping->invoice_type,
            'grade' => $mapping->grade,
            'payment_term' => $mapping->payment_term,
            'discount_type' => $mapping->discount_type,
            'category' => $mapping->category,
            'billing_type' => $mapping->billing_type,
            'coa_id' => $mapping->coa_id,
            'coa_options' => $coa_options
        ]);
    }



    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'invoice_type' => 'required',
                'grade' => 'required',
                'payment_term' => 'required',
                'discount_type' => 'required',
                'category' => 'required',
                'billing_type' => 'required',
                'coa_id' => 'required|exists:chart_of_accounts,id'
            ]);

            DB::beginTransaction();

            CoaMappingTuition::create($validated);

            DB::commit();
            return redirect()->route('tuition.settings')->with('status', [
                'success' => true,
                'msg' => 'Mapping added successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('status', [
                'success' => false,
                'msg' => $e->getMessage()
            ])->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $validated = $request->validate([
                'invoice_type' => 'required',
                'grade' => 'required',
                'payment_term' => 'required',
                'discount_type' => 'required',
                'category' => 'required',
                'billing_type' => 'required',
                'coa_id' => 'required|exists:chart_of_accounts,id'
            ]);

            DB::beginTransaction();

            $mapping = CoaMappingTuition::findOrFail($id);
            $mapping->update($validated);

            DB::commit();
            return redirect()->route('tuition.settings')->with('status', [
                'success' => true,
                'msg' => 'Mapping updated successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('status', [
                'success' => false,
                'msg' => $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            CoaMappingTuition::findOrFail($id)->delete();

            DB::commit();

            return redirect()->route('tuition.settings')->with('status', [
                'success' => true,
                'msg' => 'Mapping deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('status', [
                'success' => false,
                'msg' => $e->getMessage()
            ]);
        }
    }

    public function getCoa(Request $request)
    {
        $query = ChartOfAccount::query();

        if ($request->category == 'uploading_billing') {
            if ($request->billing_type == 'credit') {
                $query->where('name', 'LIKE', '%Trade Receivable - Third party%');
            } elseif ($request->billing_type == 'debit') {
                $query->where(function($q) {
                    $q->where('name', 'LIKE', '%Unearned Revenue - Tuition%')
                        ->orWhere('name', 'LIKE', '%Other Academic Revenue%')
                        ->orWhere('name', 'LIKE', '%Revenue - Daycare & Pop Up%');
                });
            }
        } elseif ($request->category == 'revenue_is_formed') {
            if ($request->billing_type == 'credit') {
                $query->where('name', 'LIKE', '%Unearned Revenue - Tuition%');
            } elseif ($request->billing_type == 'debit') {
                $query->where(function($q) {
                    $q->where('name', 'LIKE', '%Revenue - Discounts%')
                        ->orWhere('name', 'LIKE', 'Tuition%')
                        ->orWhere('name', 'LIKE', '%Annual Fee%')
                        ->orWhere('name', 'LIKE', '%Other Academic Revenue - Late Charges%');
                });
            }
        }

        return response()->json($query->get());
    }
}