<?php

namespace App\Http\Controllers;

use App\Contact;
use App\Events\TransactionPaymentAdded;
use App\Events\TransactionPaymentUpdated;
use App\Exceptions\AdvanceBalanceNotAvailable;
use App\FtaStatus;
use App\Transaction;
use App\TransactionPayment;
use App\Utils\ModuleUtil;
use App\Utils\TransactionUtil;
use Datatables;
use DB;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Matrix\Builder;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Services\BudgetService;
use Throwable;

class TransactionPaymentController extends Controller
{
    protected $transactionUtil;

    protected $moduleUtil;

    public BudgetService $budgetService;

    /**
     * Constructor
     *
     * @param  TransactionUtil  $transactionUtil
     * @param  ModuleUtil  $moduleUtil
     * @param  BudgetService  $budgetService
     */
    public function __construct(TransactionUtil $transactionUtil, ModuleUtil $moduleUtil, budgetService $budgetService)
    {
        $this->transactionUtil = $transactionUtil;
        $this->moduleUtil = $moduleUtil;
        $this->budgetService = $budgetService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    public function payloadDetailJurnal($detailJurnal)
    {
        return [
            "created_by_id" => $detailJurnal[0]->created_by_id,
            // "transaction_number" => $noJurnal,
            "payment_detail_id" => $detailJurnal[0]->payment_detail_id,
            "location_id" => $detailJurnal[0]->location_id,
            "business_sites_id" => $detailJurnal[0]->business_sites_id,
            "business_units_id" => $detailJurnal[0]->business_units_id,
            "currency_id" => $detailJurnal[0]->currency_id,
            // "chart_of_account_id" => $coaVatIn, // coa pembanding PPN - VAT IN , nanti  haarrus ddibuaat dinamis,
            "transaction_type" => $detailJurnal[0]->transaction_type,
            "transaction_sub_type" => $detailJurnal[0]->transaction_sub_type,
            "name" => $detailJurnal[0]->name,
            "date" => $detailJurnal[0]->date,
            "month" => $detailJurnal[0]->month,
            "year" => $detailJurnal[0]->year,
            "reference" => $detailJurnal[0]->reference,
            "contact_id" => $detailJurnal[0]->contact_id,
            // "debit" => $debitPPN,
            // "credit" => 0,
            "balance" => $detailJurnal[0]->balance,
            "active" => $detailJurnal[0]->active,
            "reversed" => $detailJurnal[0]->reversed,
            "reversible" => $detailJurnal[0]->reversible,
            "manual_entry" => $detailJurnal[0]->manual_entry,
            // "notes" =>  $props['note'],
            "created_at" => now(),
            "updated_at" => now(),
        ];
    }

    public function payloadJurnal($transaction, $props)
    {
        $journalEntries = JournalEntry::whereHas('transactions', function ($query) use ($transaction) {
            $query->where('journal_no', $transaction->journal_no);
        })->get();

        $transaction_number = generateUniqueNumber();

        $creditBank = 0;
        $isToBePaid = collect($journalEntries)->filter(function ($item) {
            return $item->is_to_be_paid == 1;
        })->first();
        if (!empty($isToBePaid)) {
            $debitToBePaid = $isToBePaid->credit;
            $creditBank = $isToBePaid->credit;
            $coa = $isToBePaid->chart_of_account_id;
            $isToBePaid = $this->payloadDetailJurnal($journalEntries);
            $isToBePaid['chart_of_account_id'] = $coa;
            $isToBePaid['debit'] = $debitToBePaid;
            $isToBePaid['credit'] = 0;
            $isToBePaid['transaction_number'] = $transaction_number;
            $isToBePaid['notes'] = $journalEntries[0]->notes;
        }

        $coaVatIn = null;
        $debitPPN = 0;
        $isPPN = collect($journalEntries)->filter(function ($item) {
            return $item->is_ppn == 1;
        })->first();
        if (!empty($isPPN)) {
            $coaVatIn = 1467;
            $creditPPN = $isPPN['debit'];
            $coa = $isPPN->chart_of_account_id;
            $isPPN = $this->payloadDetailJurnal($journalEntries);
            $isPPN['chart_of_account_id'] = $coa;
            $isPPN['credit'] = $creditPPN;
            $isPPN['debit'] = 0;
            $isPPN['transaction_number'] = $transaction_number;
            $debitPPN = $isPPN['credit'];
            $isPPN['notes'] = $journalEntries[0]->notes;
        }

        // pph
        $coaTaxPayAble = null;
        $creditTaxPayAble = 0;
        $isPPH21 = collect($journalEntries)->filter(function ($item) {
            return $item->is_pph == 1 && $item->is_pph21 == 1;
        })->first();
        if (!empty($isPPH21)) {
            $coaTaxPayAble = 1600;
            $debitPPH21 = $isPPH21->credit;
            $coa = $isPPH21->chart_of_account_id;
            $creditTaxPayAble = $isPPH21['credit'];
            $isPPH21 = $this->payloadDetailJurnal($journalEntries);
            $isPPH21['chart_of_account_id'] = $coa;
            $isPPH21['debit'] = $debitPPH21;
            $isPPH21['credit'] = 0;
            $isPPH21['transaction_number'] = $transaction_number;
            $isPPH21['notes'] = $journalEntries[0]->notes;
        }

        $isPPH23 = collect($journalEntries)->filter(function ($item) {
            return $item->is_pph == 1 && $item->is_pph23 == 1;
        })->first();
        if (!empty($isPPH23)) {
            $debitPPH23 = $isPPH23->credit;
            $coa = $isPPH23->chart_of_account_id;
            $coaTaxPayAble = 1602;
            $creditTaxPayAble = $isPPH23['credit'];
            $isPPH23 = $this->payloadDetailJurnal($journalEntries);
            $isPPH23['chart_of_account_id'] = $coa;
            $isPPH23['debit'] = $debitPPH23;
            $isPPH23['credit'] = 0;
            $isPPH23['transaction_number'] = $transaction_number;
            $isPPH23['notes'] = $journalEntries[0]->notes;
        }

        $isPPH26 = collect($journalEntries)->filter(function ($item) {
            return $item->is_pph == 1 && $item->is_pph26 == 1;
        })->first();
        if (!empty($isPPH26)) {
            $coaTaxPayAble = 1603;
            $debitPPH26 = $isPPH26->credit;
            $coa = $isPPH26->chart_of_account_id;
            $creditTaxPayAble = $isPPH26['credit'];
            $isPPH26 = $this->payloadDetailJurnal($journalEntries);
            $isPPH26['chart_of_account_id'] = $coa;
            $isPPH26['debit'] = $debitPPH26;
            $isPPH26['credit'] = 0;
            $isPPH26['transaction_number'] = $transaction_number;
            $isPPH26['notes'] = $journalEntries[0]->notes;
        }

        $isPPH42 = collect($journalEntries)->filter(function ($item) {
            return $item->is_pph == 1 && $item->is_pph42 == 1;
        })->first();
        if (!empty($isPPH42)) {
            $coaTaxPayAble = 1604;
            $debitPPH42 = $isPPH42->credit;
            $coa = $isPPH42->chart_of_account_id;
            $creditTaxPayAble = $isPPH42['credit'];
            $isPPH42 = $this->payloadDetailJurnal($journalEntries);
            $isPPH42['chart_of_account_id'] = $coa;
            $isPPH42['debit'] = $debitPPH42;
            $isPPH42['credit'] = 0;
            $isPPH42['transaction_number'] = $transaction_number;
            $isPPH42['notes'] = $journalEntries[0]->notes;
        }

        $pph = null;
        $pph = collect([$isPPH21, $isPPH23, $isPPH26, $isPPH42])->filter(function ($item) {
            return $item != null;
        })->first();

        $ppnPembanding = null;
        if (!empty($isPPN)) {
            // coa ppn saat  pembayaran , jika bias dibuat dinaamis
            $ppnPembanding = $this->payloadDetailJurnal($journalEntries);
            $ppnPembanding['transaction_number'] = $transaction_number;
            $ppnPembanding['chart_of_account_id'] = $coaVatIn; // coa pembanding PPN - VAT IN , nanti  haarrus ddibuaat dinamis,
            $ppnPembanding['debit'] = $debitPPN;
            $ppnPembanding['credit'] = 0;
            $ppnPembanding['notes'] =  $journalEntries[0]->notes;
        }

        $pphPembanding = null;
        if (!empty($pph)) {
            $pphPembanding = $this->payloadDetailJurnal($journalEntries);
            $pphPembanding['transaction_number'] = $transaction_number;
            $pphPembanding['chart_of_account_id'] = $coaTaxPayAble;
            $pphPembanding['debit'] = 0;
            $pphPembanding['credit'] = $creditTaxPayAble;
            $pphPembanding['notes'] =   $journalEntries[0]->notes;
        }

        $toBePaidBank = null;
        if (!empty($isToBePaid)) {
            $toBePaidBank = $this->payloadDetailJurnal($journalEntries);
            $toBePaidBank['chart_of_account_id'] = $props['coa'];
            $toBePaidBank['debit'] = 0;
            $toBePaidBank['credit'] = $creditBank;
            $toBePaidBank['notes'] =  $props['note'];
            $toBePaidBank['transaction_number'] = $transaction_number;
        }

        return  collect([$isToBePaid, $toBePaidBank, $isPPN, $ppnPembanding, $pph, $pphPembanding])->filter(function ($item) {
            return $item  != null;
        })->toArray();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return array|RedirectResponse
     * @throws Throwable
     */
    public function store(Request $request)
    {
        try {
            $props = $request->all();

            if (empty($props['coa'])) {
                return response()->json(['msg' => 'coa cannot be empty']);
            }
            if (empty($props['account_id'])) {
                return response()->json(['msg' => 'bank account cannot be empty']);
            }
            if (empty($props['vendor_bank'])) {
                return response()->json(['msg' => 'vendor bank cannot be empty']);
            }

            $business_id = $request->session()->get('user.business_id');
            $transaction_id = $request->input('transaction_id');

            $transaction = Transaction::where('business_id', $business_id)
                ->with(['contact:id,coa_id,tax_rates_id,type,supplier_business_name', 'budgetRequest'])
                ->findOrFail($transaction_id);

            // Authorize
            if (!(auth()->user()->can('purchase.payments') || auth()->user()->can('sell.payments') ||
                auth()->user()->can('all_expense.access') || auth()->user()->can('view_own_expense')
            )) {
                abort(403, 'Unauthorized action.');
            }

            if ($transaction->payment_status !== 'paid') {
                // Store vendor bank details
                $vendor_bank = $request->vendor_bank;
                $bank_type = substr($vendor_bank, 0, 5); // Get bank1 or bank2

                $transaction->update([
                    'vendor_bank_type' => $bank_type,
                    'vendor_bank_account' => $request->input('selected_account'),
                    'vendor_bank_name' => $request->input('selected_name'),
                    'vendor_bank_holder' => $request->input('selected_holder'),
                    'vendor_bank_address' => $request->input('selected_address')
                ]);

                // Existing payment processing
                $inputs = $request->only([
                    'amount', 'method', 'note', 'card_number', 'card_holder_name',
                    'card_transaction_number', 'card_type', 'card_month', 'card_year',
                    'card_security', 'cheque_number', 'bank_account_number',
                    'bank_account_name', 'bank_account_holder', 'document'
                ]);

                $inputs['paid_on'] = $this->transactionUtil->uf_date($request->input('paid_on'), true);
                $inputs['transaction_id'] = $transaction->id;
                $inputs['amount'] = $this->transactionUtil->num_uf($inputs['amount']);
                $inputs['created_by'] = auth()->user()->id;
                $inputs['payment_for'] = $transaction->contact_id;

                if ($inputs['method'] == 'custom_pay_1') {
                    $inputs['transaction_no'] = $request->input('transaction_no_1');
                } elseif ($inputs['method'] == 'custom_pay_2') {
                    $inputs['transaction_no'] = $request->input('transaction_no_2');
                } elseif ($inputs['method'] == 'custom_pay_3') {
                    $inputs['transaction_no'] = $request->input('transaction_no_3');
                }

                if (!empty($request->input('account_id')) && $inputs['method'] != 'advance') {
                    $inputs['account_id'] = $request->input('account_id');
                }

                $inputs['business_id'] = $request->session()->get('business.id');
                $inputs['document'] = $this->transactionUtil->uploadFile($request, 'document', 'documents');

                $transaction = $this->transactionUtil->storePayment($transaction, $inputs, $request->input('denominations'));
                $newJournalEntry = $this->payloadJurnal($transaction, $props);

                foreach ($newJournalEntry as $item) {
                    unset($item['id']);
                    $journalEntry = new JournalEntry();
                    $journalEntry->fill($item);
                    $journalEntry->save();
                }

                if (($transaction->payment_status == 'paid') && str_contains($transaction->ref_no, 'BDT')) {
                    $this->budgetService->updateFtaWhenPaid($transaction);
                }

                $output = [
                    'success' => true,
                    'msg' => !blank($transaction->ref_no) ? $transaction->ref_no : __('purchase.payment_added_success')
                ];
            }

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => false,
                'msg' => $e->getMessage()
            ];
        }

        if ($request->ajax()) {
            return $output;
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        if (!(auth()->user()->can('sell.payments') || auth()->user()->can('purchase.payments'))) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            if (request()->type == 'budget') {
                $budgetRequest = BudgetRequests::where('id', $id)
                    ->with(['transactions', 'transactions.businessUnit:id,name', 'category', 'businessUnit', 'businessLocation'])
                    ->first();

                // $business_id = request()->session()->get('user.business_id');
                // $chartOfAccount = ChartOfAccount::forDropdown($business_id);
                // $coa = $chartOfAccount->filter(function ($name) {
                //     return stripos($name, 'BANK') !== false;
                // });

                return view('transaction_payment.show_budget_payments')
                    ->with(compact('budgetRequest'));

                // Info : Kalo langsung nembak ke show_budget_payments currency nya dak muncul aneh
                //                if (count($budgetRequest->transactions) > 1) {
                //                    return view('transaction_payment.show_budget_payments')
                //                        ->with(compact('budgetRequest'));
                //                } else{
                //                    $id = collect($budgetRequest->transactions ?? [])->first()->id ?? null;
                //                }
            }


            $transaction = Transaction::where('transactions.id', $id)
                ->join(
                    'transaction_payments',
                    'transaction_payments.transaction_id',
                    '=',
                    'transactions.id'
                )
                ->with(['contact', 'business', 'location', 'entities', 'units', 'transaction_for'])
                ->first();

            // Info : Aneh id transactinya suka beda
            $checkTransaction = Transaction::where('id', $id)
                ->whereHas('transactionPayments')
                ->with(['contact', 'business', 'location', 'entities', 'units', 'transaction_for'])
                ->first();

            if (!$transaction) {
                $transaction = Transaction::where('transactions.id', $id)
                    ->with(['contact', 'business', 'location', 'entities', 'units', 'transaction_for'])
                    ->first();
            } else {
                $differentTransactionId = $transaction->id != $checkTransaction->id;

                if ($differentTransactionId) {
                    $transaction = $checkTransaction;
                }
            }

            $payments_query = TransactionPayment::where('transaction_id', $id);
            $accounts_enabled = false;
            if ($this->moduleUtil->isModuleEnabled('account')) {
                $accounts_enabled = true;
                $payments_query->with(['payment_account']);
            }

            $payments = $payments_query->get();
            $location_id = !empty($transaction->location_id) ? $transaction->location_id : null;
            $payment_types = $this->transactionUtil->payment_types($location_id, true);

            return view('transaction_payment.show_payments')
                ->with(compact('transaction', 'payments', 'payment_types', 'accounts_enabled'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('edit_purchase_payment') && !auth()->user()->can('edit_sell_payment') && !auth()->user()->can('payment.update') && !auth()->user()->can('treasury.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $payment_line = TransactionPayment::with(['denominations'])->where('method', '!=', 'advance')->findOrFail($id);

            $transaction = Transaction::where('id', $payment_line->transaction_id)
                ->where('business_id', $business_id)
                ->with(['contact', 'location'])
                ->first();

            $payment_types = $this->transactionUtil->payment_types($transaction->location);

            //Accounts
            $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);

            return view('transaction_payment.edit_payment_row')
                ->with(compact('transaction', 'payment_types', 'payment_line', 'accounts'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return RedirectResponse
     * @throws Throwable
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('edit_purchase_payment') && !auth()->user()->can('edit_sell_payment') && !auth()->user()->can('all_expense.access') && !auth()->user()->can('view_own_expense') && !auth()->user()->can('payment.update') && !auth()->user()->can('treasury.update')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = request()->session()->get('user.business_id');

            $inputs = $request->only([
                'amount',
                'method',
                'note',
                'card_number',
                'card_holder_name',
                'card_transaction_number',
                'card_type',
                'card_month',
                'card_year',
                'card_security',
                'cheque_number',
                'bank_account_number',
                'bank_account_name',
                'bank_account_holder',
                'ref_number'
            ]);
            $inputs['paid_on'] = $this->transactionUtil->uf_date($request->input('paid_on'), true);
            $inputs['amount'] = $this->transactionUtil->num_uf($inputs['amount']);

            if ($inputs['method'] == 'custom_pay_1') {
                $inputs['transaction_no'] = $request->input('transaction_no_1');
            } elseif ($inputs['method'] == 'custom_pay_2') {
                $inputs['transaction_no'] = $request->input('transaction_no_2');
            } elseif ($inputs['method'] == 'custom_pay_3') {
                $inputs['transaction_no'] = $request->input('transaction_no_3');
            }

            if (!empty($request->input('account_id'))) {
                $inputs['account_id'] = $request->input('account_id');
            }

            $payment = TransactionPayment::where('method', '!=', 'advance')->findOrFail($id);

            if (!empty($request->input('denominations'))) {
                $this->transactionUtil->updateCashDenominations($payment, $request->input('denominations'));
            }

            //Update parent payment if exists
            if (!empty($payment->parent_id)) {
                $parent_payment = TransactionPayment::find($payment->parent_id);
                $parent_payment->amount = $parent_payment->amount - ($payment->amount - $inputs['amount']);

                $parent_payment->save();
            }

            $business_id = $request->session()->get('user.business_id');

            $transaction = Transaction::where('business_id', $business_id)
                ->find($payment->transaction_id);

            $transaction_before = $transaction->replicate();
            $document_name = $this->transactionUtil->uploadFile($request, 'document', 'documents');
            if (!empty($document_name)) {
                $inputs['document'] = $document_name;
            }

            if (str_contains($inputs['ref_number'], 'BDT')) {
                JournalEntry::where('id', $transaction->journal_entry_id)->update(['debit' => $transaction->final_total]);
            }

            DB::beginTransaction();

            $payment->update($inputs);

            //update payment status
            $payment_status = $this->transactionUtil->updatePaymentStatus($payment->transaction_id);
            $transaction->payment_status = $payment_status;
            if (($transaction->payment_status == 'paid') && str_contains($transaction->ref_no, 'BDT')) {
                $this->budgetService->updateFtaWhenPaid($transaction);
            }

            $this->transactionUtil->activityLog($transaction, 'payment_edited', $transaction_before);

            DB::commit();

            //event
            event(new TransactionPaymentUpdated($payment, $transaction->type));

            $output = [
                'success' => true,
                'msg' => __('purchase.payment_updated_success'),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => false,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        if ($request->ajax()) {
            return $output;
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return array|void
     * @throws Throwable
     */
    public function destroy(int $id)
    {
        if (!auth()->user()->can('delete_purchase_payment') && !auth()->user()->can('delete_sell_payment') && !auth()->user()->can('all_expense.access') && !auth()->user()->can('view_own_expense') && !auth()->user()->can('payment.delete') && !auth()->user()->can('treasury.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $payment = TransactionPayment::findOrFail($id);

                DB::beginTransaction();

                if (!empty($payment->transaction_id)) {
                    TransactionPayment::deletePayment($payment);
                } else { //advance payment
                    $adjusted_payments = TransactionPayment::where(
                        'parent_id',
                        $payment->id
                    )
                        ->get();

                    $total_adjusted_amount = $adjusted_payments->sum('amount');

                    //Get customer advance share from payment and deduct from advance balance
                    $total_customer_advance = $payment->amount - $total_adjusted_amount;
                    if ($total_customer_advance > 0) {
                        $this->transactionUtil->updateContactBalance($payment->payment_for, $total_customer_advance, 'deduct');
                    }

                    //Delete all child payments
                    foreach ($adjusted_payments as $adjusted_payment) {
                        //Make parent payment null as it will get deleted
                        $adjusted_payment->parent_id = null;
                        TransactionPayment::deletePayment($adjusted_payment);
                    }

                    //Delete advance payment
                    TransactionPayment::deletePayment($payment);
                }

                DB::commit();

                $output = [
                    'success' => true,
                    'msg' => __('purchase.payment_deleted_success'),
                ];
            } catch (\Exception $e) {
                DB::rollBack();

                \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

                $output = [
                    'success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    /**
     * Adds new payment to the given transaction.
     *
     * @param int $transaction_id
     * @return false|string|void
     */
    public function addPayment(int $transaction_id)
    {
        try {
            if (!auth()->user()->can('purchase.payments') && !auth()->user()->can('sell.payments') && !auth()->user()->can('all_expense.access') && !auth()->user()->can('view_own_expense')) {
                abort(403, 'Unauthorized action.');
            }

            if (request()->ajax()) {
                $business_id = request()->session()->get('user.business_id');

                $transaction = Transaction::where('business_id', $business_id)
                    ->with(['contact', 'location', 'entities', 'units'])
                    ->findOrFail($transaction_id);

                if ($transaction->payment_status !== 'paid') {
                    $show_advance = in_array($transaction->type, ['sell', 'purchase']) ? true : false;
                    $payment_types = $this->transactionUtil->payment_types($transaction->location, $show_advance);

                    $paid_amount = $this->transactionUtil->getTotalPaid($transaction_id);
                    $amount = $transaction->final_total - $paid_amount;
                    if ($amount < 0) {
                        $amount = 0;
                    }

                    $amount_formated = $this->transactionUtil->num_f($amount);

                    $payment_line = new TransactionPayment();
                    $payment_line->amount = $amount;
                    // $payment_line->method = 'cash';
                    // $payment_line->method = 'bank_transfer';
                    $payment_line->method = '4'; // 4 = bank  transfer from $payment_types
                    $payment_line->paid_on = \Carbon::now()->toDateTimeString();

                    //Accounts
//                    $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);
                    $accounts = $this->moduleUtil->accountsDropdown(true, false, true);
//                    $chartOfAccount = ChartOfAccount::forDropdown($business_id) ?? [];
                    $chartOfAccount = ChartOfAccount::forDropdown() ?? [];

                    $coa = $chartOfAccount->filter(function ($name) {
                        return stripos($name, 'BANK') !== false;
                    });

                    $view = view('transaction_payment.payment_row')
                        ->with(compact('transaction', 'payment_types', 'payment_line', 'amount_formated', 'accounts', 'coa'))
                        ->render();

                    $output = [
                        'status' => 'due',
                        'view' => $view,
                    ];
                } else {
                    $output = [
                        'status' => 'paid',
                        'view' => '',
                        'msg' => __('purchase.amount_already_paid'),
                    ];
                }

                return json_encode($output);
            }
        } catch (\Throwable $th) {
            return [
                'status' => false,
                'view' => '',
                'msg' => $th->getMessage()
            ];
        }
    }

    /**
     * Shows contact's payment due modal
     *
     * @param int $contact_id
     * @return Application|Factory|View|void
     */
    public function getPayContactDue(int $contact_id)
    {
        if (!(auth()->user()->can('sell.payments') || auth()->user()->can('purchase.payments'))) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $due_payment_type = request()->input('type');
            $query = Contact::where('contacts.id', $contact_id)
                ->leftjoin('transactions AS t', 'contacts.id', '=', 't.contact_id');
            if ($due_payment_type == 'purchase') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'purchase', final_total, 0)) as total_purchase"),
                    DB::raw("SUM(IF(t.type = 'purchase', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                );
            } elseif ($due_payment_type == 'purchase_return') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'purchase_return', final_total, 0)) as total_purchase_return"),
                    DB::raw("SUM(IF(t.type = 'purchase_return', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_return_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                );
            } elseif ($due_payment_type == 'sell') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'sell' AND t.status = 'final', final_total, 0)) as total_invoice"),
                    DB::raw("SUM(IF(t.type = 'sell' AND t.status = 'final', (SELECT SUM(IF(is_return = 1,-1*amount,amount)) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                );
            } elseif ($due_payment_type == 'sell_return') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'sell_return', final_total, 0)) as total_sell_return"),
                    DB::raw("SUM(IF(t.type = 'sell_return', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_return_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                );
            }

            //Query for opening balance details
            $query->addSelect(
                DB::raw("SUM(IF(t.type = 'opening_balance', final_total, 0)) as opening_balance"),
                DB::raw("SUM(IF(t.type = 'opening_balance', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as opening_balance_paid")
            );
            $contact_details = $query->first();

            $payment_line = new TransactionPayment();
            if ($due_payment_type == 'purchase') {
                $contact_details->total_purchase = empty($contact_details->total_purchase) ? 0 : $contact_details->total_purchase;
                $payment_line->amount = $contact_details->total_purchase -
                    $contact_details->total_paid;
            } elseif ($due_payment_type == 'purchase_return') {
                $payment_line->amount = $contact_details->total_purchase_return -
                    $contact_details->total_return_paid;
            } elseif ($due_payment_type == 'sell') {
                $contact_details->total_invoice = empty($contact_details->total_invoice) ? 0 : $contact_details->total_invoice;

                $payment_line->amount = $contact_details->total_invoice -
                    $contact_details->total_paid;
            } elseif ($due_payment_type == 'sell_return') {
                $payment_line->amount = $contact_details->total_sell_return -
                    $contact_details->total_return_paid;
            }

            //If opening balance due exists add to payment amount
            $contact_details->opening_balance = !empty($contact_details->opening_balance) ? $contact_details->opening_balance : 0;
            $contact_details->opening_balance_paid = !empty($contact_details->opening_balance_paid) ? $contact_details->opening_balance_paid : 0;
            $ob_due = $contact_details->opening_balance - $contact_details->opening_balance_paid;
            if ($ob_due > 0) {
                $payment_line->amount += $ob_due;
            }

            $amount_formated = $this->transactionUtil->num_f($payment_line->amount);

            $contact_details->total_paid = empty($contact_details->total_paid) ? 0 : $contact_details->total_paid;

            $payment_line->method = 'cash';
            $payment_line->paid_on = \Carbon::now()->toDateTimeString();

            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

            //Accounts
            $accounts = $this->moduleUtil->accountsDropdown($business_id, true);

            return view('transaction_payment.pay_supplier_due_modal')
                ->with(compact('contact_details', 'payment_types', 'payment_line', 'due_payment_type', 'ob_due', 'amount_formated', 'accounts'));
        }
    }

    /**
     * Adds Payments for Contact due
     *
     * @param Request $request
     * @return Response
     */
    public function postPayContactDue(Request $request)
    {
        if (!(auth()->user()->can('sell.payments') || auth()->user()->can('purchase.payments'))) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();

            $business_id = request()->session()->get('business.id');
            $tp = $this->transactionUtil->payContact($request);

            $pos_settings = !empty(session()->get('business.pos_settings')) ? json_decode(session()->get('business.pos_settings'), true) : [];
            $enable_cash_denomination_for_payment_methods = !empty($pos_settings['enable_cash_denomination_for_payment_methods']) ? $pos_settings['enable_cash_denomination_for_payment_methods'] : [];
            //add cash denomination
            if (in_array($tp->method, $enable_cash_denomination_for_payment_methods) && !empty($request->input('denominations')) && !empty($pos_settings['enable_cash_denomination_on']) && $pos_settings['enable_cash_denomination_on'] == 'all_screens') {
                $denominations = [];

                foreach ($request->input('denominations') as $key => $value) {
                    if (!empty($value)) {
                        $denominations[] = [
                            'business_id' => $business_id,
                            'amount' => $key,
                            'total_count' => $value,
                        ];
                    }
                }

                if (!empty($denominations)) {
                    $tp->denominations()->createMany($denominations);
                }
            }

            DB::commit();
            $output = [
                'success' => true,
                'msg' => __('purchase.payment_added_success'),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => false,
                'msg' => 'File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage(),
            ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * view details of single..,
     * payment.
     *
     * @param Request $request
     * @return Application|Factory|View
     */
    public function viewPayment($payment_id)
    {
        if (!(auth()->user()->can('sell.payments') ||
            auth()->user()->can('purchase.payments') ||
            auth()->user()->can('edit_sell_payment') ||
            auth()->user()->can('delete_sell_payment') ||
            auth()->user()->can('edit_purchase_payment') ||
            auth()->user()->can('delete_purchase_payment')
        )) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('business.id');
            $single_payment_line = TransactionPayment::findOrFail($payment_id);

            $transaction = null;
            if (!empty($single_payment_line->transaction_id)) {
                $transaction = Transaction::where('id', $single_payment_line->transaction_id)
                    ->with(['contact', 'location', 'entities', 'units', 'transaction_for'])
                    ->first();
            } else {
                $child_payment = TransactionPayment::where('business_id', $business_id)
                    ->where('parent_id', $payment_id)
                    ->with(['transaction', 'transaction.contact', 'transaction.location', 'transaction.transaction_for'])
                    ->first();
                $transaction = !empty($child_payment) ? $child_payment->transaction : null;
            }

            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

            return view('transaction_payment.single_payment_view')
                ->with(compact('single_payment_line', 'transaction', 'payment_types'));
        }
    }

    /**
     * Retrieves all the child payments of a parent payments
     * payment.
     *
     * @param Request $request
     * @return Response
     */
    public function showChildPayments($payment_id)
    {
        if (!(auth()->user()->can('sell.payments') ||
            auth()->user()->can('purchase.payments') ||
            auth()->user()->can('edit_sell_payment') ||
            auth()->user()->can('delete_sell_payment') ||
            auth()->user()->can('edit_purchase_payment') ||
            auth()->user()->can('delete_purchase_payment')
        )) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('business.id');

            $child_payments = TransactionPayment::where('business_id', $business_id)
                ->where('parent_id', $payment_id)
                ->with(['transaction', 'transaction.contact'])
                ->get();

            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

            return view('transaction_payment.show_child_payments')
                ->with(compact('child_payments', 'payment_types'));
        }
    }

    /**
     * Retrieves list of all opening balance payments.
     *
     * @param int $contact_id
     * @return Response
     */
    public function getOpeningBalancePayments($contact_id)
    {
        if (!(auth()->user()->can('sell.payments') ||
            auth()->user()->can('purchase.payments') ||
            auth()->user()->can('edit_sell_payment') ||
            auth()->user()->can('delete_sell_payment') ||
            auth()->user()->can('edit_purchase_payment') ||
            auth()->user()->can('delete_purchase_payment')
        )) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('business.id');
        if (request()->ajax()) {
            $query = TransactionPayment::leftjoin('transactions as t', 'transaction_payments.transaction_id', '=', 't.id')
                ->where('t.business_id', $business_id)
                ->where('t.type', 'opening_balance')
                ->where('t.contact_id', $contact_id)
                ->where('transaction_payments.business_id', $business_id)
                ->select(
                    'transaction_payments.amount',
                    'method',
                    'paid_on',
                    'transaction_payments.payment_ref_no',
                    'transaction_payments.document',
                    'transaction_payments.id',
                    'cheque_number',
                    'card_transaction_number',
                    'bank_account_number'
                )
                ->groupBy('transaction_payments.id');

            $permitted_locations = auth()->user()->permitted_locations();
            if ($permitted_locations != 'all') {
                $query->whereIn('t.location_id', $permitted_locations);
            }

            return Datatables::of($query)
                ->editColumn('paid_on', '{{@format_datetime($paid_on)}}')
                ->editColumn('method', function ($row) {
                    $method = __('lang_v1.' . $row->method);
                    if ($row->method == 'cheque') {
                        $method .= '<br>(' . __('lang_v1.cheque_no') . ': ' . $row->cheque_number . ')';
                    } elseif ($row->method == 'card') {
                        $method .= '<br>(' . __('lang_v1.card_transaction_no') . ': ' . $row->card_transaction_number . ')';
                    } elseif ($row->method == 'bank_transfer') {
                        $method .= '<br>(' . __('lang_v1.bank_account_no') . ': ' . $row->bank_account_number . ')';
                    } elseif ($row->method == 'custom_pay_1') {
                        $method = __('lang_v1.custom_payment_1') . '<br>(' . __('lang_v1.transaction_no') . ': ' . $row->transaction_no . ')';
                    } elseif ($row->method == 'custom_pay_2') {
                        $method = __('lang_v1.custom_payment_2') . '<br>(' . __('lang_v1.transaction_no') . ': ' . $row->transaction_no . ')';
                    } elseif ($row->method == 'custom_pay_3') {
                        $method = __('lang_v1.custom_payment_3') . '<br>(' . __('lang_v1.transaction_no') . ': ' . $row->transaction_no . ')';
                    }

                    return $method;
                })
                ->editColumn('amount', function ($row) {
                    return '<span class="display_currency paid-amount" data-orig-value="' . $row->amount . '" data-currency_symbol = true>' . $row->amount . '</span>';
                })
                ->addColumn('action', '<button type="button" class="btn btn-primary btn-xs view_payment" data-href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, \'viewPayment\'], [$id]) }}"><i class="fas fa-eye"></i> @lang("messages.view")
                    </button> <button type="button" class="btn btn-info btn-xs edit_payment"
                    data-href="{{action([\App\Http\Controllers\TransactionPaymentController::class, \'edit\'], [$id]) }}"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                    &nbsp; <button type="button" class="btn btn-danger btn-xs delete_payment"
                    data-href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, \'destroy\'], [$id]) }}"
                    ><i class="fa fa-trash" aria-hidden="true"></i> @lang("messages.delete")</button> @if(!empty($document))<a href="{{asset("/uploads/documents/" . $document)}}" class="btn btn-success btn-xs" download=""><i class="fa fa-download"></i> @lang("purchase.download_document")</a>@endif')
                ->rawColumns(['amount', 'method', 'action'])
                ->make(true);
        }
    }
}
