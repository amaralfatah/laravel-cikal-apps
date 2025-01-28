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
use Modules\Accounting\Entities\ChartOfAccount;

class SettingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_type' => 'required',
            'grade' => 'required',
            'payment_term' => 'required',
            'discount_type' => 'required',
            'billing_debet_coa_id' => 'required',
            'billing_credit_coa_id' => 'required',
            'revenue_debet_coa_id' => 'required',
            'revenue_credit_coa_id' => 'required',
        ]);

        CoaMappingTuition::create($validated);

        return redirect()->back()->with('status', [
            'success' => true,
            'msg' => 'COA Mapping created successfully'
        ]);
    }

    public function edit($id)
    {
        $mapping = CoaMappingTuition::with([
            'billingDebitAccount',
            'billingCreditAccount',
            'revenueDebitAccount',
            'revenueCreditAccount'
        ])->findOrFail($id);

        $data = [
            'id' => $mapping->id,
            'invoice_type' => $mapping->invoice_type,
            'grade' => $mapping->grade,
            'payment_term' => $mapping->payment_term,
            'discount_type' => $mapping->discount_type,
            'billing_debet_coa_id' => $mapping->billing_debet_coa_id,
            'billing_credit_coa_id' => $mapping->billing_credit_coa_id,
            'revenue_debet_coa_id' => $mapping->revenue_debet_coa_id,
            'revenue_credit_coa_id' => $mapping->revenue_credit_coa_id
        ];

        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'invoice_type' => 'required',
            'grade' => 'required',
            'payment_term' => 'required',
            'discount_type' => 'required',
            'billing_debet_coa_id' => 'required',
            'billing_credit_coa_id' => 'required',
            'revenue_debet_coa_id' => 'required',
            'revenue_credit_coa_id' => 'required',
        ]);

        $mapping = CoaMappingTuition::findOrFail($id);
        $mapping->update($validated);

        return redirect()->back()->with('status', [
            'success' => true,
            'msg' => 'COA Mapping updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $mapping = CoaMappingTuition::findOrFail($id);
        $mapping->delete();

        return redirect()->back()->with('status', [
            'success' => true,
            'msg' => 'COA Mapping deleted successfully'
        ]);
    }

    public function getCoa(Request $request)
    {
        $query = ChartOfAccount::query();

        if ($request->category == 'uploading_billing') {
            if ($request->billing_type == 'credit') {
                // Untuk billing_credit_coa_id
                $allowedNames = [
                    'Unearned Revenue - Tuition - Preschool',
                    'Unearned Revenue - Tuition - Reception',
                    'Unearned Revenue - Tuition - Primary',
                    'Unearned Revenue - Tuition - Middle School',
                    'Unearned Revenue - Tuition - High School',
                    'Unearned Revenue - Tuition - SSC',
                    'Other Academic Revenue - Fieldtrips',
                    'Other Academic Revenue - Sales of Merchandise & Uniform',
                    'Other Academic Revenue - Others',
                    'Other Academic Revenue - Psikotest',
                    'Other Academic Revenue - Events',
                    'Other Academic Revenue - Student Development',
                    'Revenue - Daycare & Pop Up'
                ];
                $query->whereIn('name', $allowedNames);
            } elseif ($request->billing_type == 'debit') {
                // Untuk billing_debet_coa_id
                $query->where('name', 'Trade Receivable - Third party');
            }
        } elseif ($request->category == 'revenue_is_formed') {
            if ($request->billing_type == 'credit') {
                // Untuk revenue_credit_coa_id
                $allowedNames = [
                    // Revenue Discounts
                    'Revenue - Discounts CTM',
                    'Revenue - Discounts Siblings',
                    'Revenue - Discounts Marketing',
                    'Revenue - Discounts Annual Tuition Fee',
                    'Revenue - Discounts Others',

                    // Tuition Regular
                    'Tuition BB', 'Tuition AA', 'Tuition KK', 'Tuition PK',
                    'Tuition - RJ', 'Tuition - RS',
                    'Tuition Y1', 'Tuition Y2', 'Tuition Y3', 'Tuition Y4', 'Tuition Y5', 'Tuition Y6',
                    'Tuition Y7', 'Tuition Y8', 'Tuition Y9', 'Tuition Y10', 'Tuition Y11', 'Tuition Y12',

                    // Tuition PIC
                    'Tuition BB PIC', 'Tuition AA PIC', 'Tuition KK PIC', 'Tuition PK PIC',
                    'Tuition - RJ PIC', 'Tuition - RS PIC',
                    'Tuition Y1 PIC', 'Tuition Y2 PIC', 'Tuition Y3 PIC', 'Tuition Y4 PIC', 'Tuition Y5 PIC', 'Tuition Y6 PIC',
                    'Tuition Y7 PIC', 'Tuition Y8 PIC', 'Tuition Y9 PIC', 'Tuition Y10 PIC', 'Tuition Y11 PIC', 'Tuition Y12 PIC',

                    // Annual Fee
                    'Annual Fee BB', 'Annual Fee AA', 'Annual Fee KK', 'Annual Fee PK',
                    'Annual Fee - RJ', 'Annual Fee - RS',
                    'Annual Fee Y1', 'Annual Fee Y2', 'Annual Fee Y3', 'Annual Fee Y4', 'Annual Fee Y5', 'Annual Fee Y6',
                    'Annual Fee Y7', 'Annual Fee Y8', 'Annual Fee Y9', 'Annual Fee Y10', 'Annual Fee Y11', 'Annual Fee Y12',

                    // Other Academic Revenue
                    'Other Academic Revenue - Late Charges'
                ];
                $query->whereIn('name', $allowedNames);
            } elseif ($request->billing_type == 'debit') {
                // Untuk revenue_debet_coa_id
                $allowedNames = [
                    'Unearned Revenue - Tuition - Preschool',
                    'Unearned Revenue - Tuition - Reception',
                    'Unearned Revenue - Tuition - Primary',
                    'Unearned Revenue - Tuition - Middle School',
                    'Unearned Revenue - Tuition - High School',
                    'Unearned Revenue - Tuition - SSC'
                ];
                $query->whereIn('name', $allowedNames);
            }
        }

        return response()->json($query->get());
    }

    public function index()
    {
        $data = [
            'coaMappingTuitions' => CoaMappingTuition::with([
                'billingDebitAccount',
                'billingCreditAccount',
                'revenueDebitAccount',
                'revenueCreditAccount'
            ])->get(),
            'invoice_types' => config('constants.invoice_types'),
            'grades' => config('constants.grades'),
            'payment_terms' => config('constants.payment_terms'),
            'discount_types' => config('constants.discount_types'),
        ];

        $invoice_types = InvoiceTypeEnum::toArray();
        $discount_types = DiscountTypeEnum::toArray();
        $billing_types = BillingTypeEnum::toArray();
        $payment_terms = PaymentTermEnum::toArray();
        $grades = GradeEnum::toArray();

        return view('tuition.settings.index', array_merge($data, compact(
            'invoice_types',
            'discount_types',
            'billing_types',
            'payment_terms',
            'grades'
        )));
    }
}