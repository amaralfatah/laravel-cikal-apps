<?php

namespace Modules\Accounting\Http\Controllers;

use App\Business;
use App\BusinessEntities;
use App\BusinessUnits;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Accounting\Entities\PaymentDetail;
use Modules\Accounting\Services\FlashService;

class ReconcileController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        // Modifikasi query untuk hanya mengambil akun neraca
        $chart_of_accounts = ChartOfAccount::forBusiness()
            ->whereIn('account_type', ['asset', 'liability', 'equity']) // Hanya akun neraca
            ->where('active', 1)
            ->orderBy('gl_code')
            ->get();

        $business_locations = BusinessLocation::forDropdown(session('business.id'), false);
        $businessSites = BusinessEntities::forDropdown(session('business.id'), false);
        $businessUnits = BusinessUnits::forDropdown(session('business.id'), false);

        return view('accounting::reconcile.index', compact(
            'chart_of_accounts',
            'business_locations',
            'businessSites',
            'businessUnits'
        ));
    }

//    public function start_reconcile(Request $request)
//    {
//        $request->validate([
//            'opening_balance'     => ['required'],
//            'ending_balance'      => ['required'],
//            'ending_date'         => ['required'],
//            'chart_of_account_id' => ['required'],
//        ]);
//
//        $computed_data    = $request->only(['opening_balance', 'ending_balance', 'ending_date']);
//        $chart_of_account = ChartOfAccount::whereHas('journal_entries', function ($query) use ($request) {
//            $query->where('date', '<=', $request->ending_date);
//        })
//            ->forBusiness()
//            ->find($request->chart_of_account_id);
//
//        if (!$chart_of_account) {
//            (new FlashService())->onWarning(trans('accounting::general.chart_of_account_has_no_journal_entries', [
//                'chart_of_account_name' => $request->chart_of_account_name
//            ]));
//            return redirect('accounting/reconcile');
//        }
//
//        $difference = $request->ending_balance - $chart_of_account->current_balance;
//
//        $data = [
//            'chart_of_accounts'   => ChartOfAccount::with('account_subtype')->orderBy('gl_code')->get(),
//            'chart_of_account_id' => $chart_of_account->id,
//            'business_locations'   => BusinessLocation::forDropdown(session('business.id'), false),
//            'businessSites'   => BusinessEntities::forDropdown(session('business.id'), false),
//            'businessUnits'   => BusinessUnits::forDropdown(session('business.id'), false),
//        ];
//
//        $computed_data['total_debit']  = $chart_of_account->journal_entries_not_reversed->sum('debit');
//        $computed_data['no_debit']     = $chart_of_account->journal_entries_not_reversed->where('debit', '!=', null)->count();
//        $computed_data['total_credit'] = $chart_of_account->journal_entries_not_reversed->sum('credit');
//        $computed_data['no_credit']    = $chart_of_account->journal_entries_not_reversed->where('credit', '!=', null)->count();
//
//        $computed_data['currency_code']    = currency_code();
//        $computed_data['chart_of_account'] = $chart_of_account;
//        $computed_data['difference']       = $difference;
//
//        return view('accounting::reconcile.start_reconcile', array_merge($computed_data, $data));
//    }

    public function start_reconcile(Request $request)
    {
        try {

            \Log::info('Starting reconciliation process', ['request_data' => $request->all()]);

            $request->validate([
                'opening_balance' => ['required'],
                'ending_balance' => ['required'],
                'ending_date' => ['required'],
                'chart_of_account_id' => ['required'],
                'chart_of_sub_account_id' => ['required_if:has_sub_accounts,1'],
            ]);

            \Log::info('Validation passed');

            $ending_balance = str_replace('.', '', $request->ending_balance);
            $request->merge(['ending_balance' => (int)$ending_balance]);
            \Log::info('Processed ending balance', ['original' => $request->ending_balance, 'processed' => $ending_balance]);

            $computed_data = $request->only(['opening_balance', 'ending_balance', 'ending_date']);
            \Log::info('Computed data initialized', $computed_data);

            $account_id = $request->chart_of_account_id;
            $sub_account_id = $request->chart_of_sub_account_id;
            \Log::info('Selected IDs', ['account_id' => $account_id, 'sub_account_id' => $sub_account_id]);

            $query = ChartOfAccount::whereHas('journal_entries', function ($query) use ($request) {
                $query->where('date', '<=', $request->ending_date);
            })->forBusiness();

            if ($sub_account_id) {
                $query->whereHas('coaSubs', function ($q) use ($sub_account_id) {
                    $q->where('id', $sub_account_id);
                });
            }

            $chart_of_account = $query->find($account_id);

            \Log::info('Retrieved chart of account', [
                'found' => (bool)$chart_of_account,
                'account_details' => $chart_of_account ? [
                    'id' => $chart_of_account->id,
                    'name' => $chart_of_account->name,
                    'current_balance' => $chart_of_account->current_balance
                ] : null
            ]);

            if (!$chart_of_account) {
                \Log::warning('No journal entries found for account', [
                    'account_name' => $request->chart_of_account_name,
                    'ending_date' => $request->ending_date
                ]);

                (new FlashService())->onWarning(trans('accounting::general.chart_of_account_has_no_journal_entries', [
                    'chart_of_account_name' => $request->chart_of_account_name
                ]));
                return redirect('accounting/reconcile');
            }

            $difference = $request->ending_balance - $chart_of_account->current_balance;
            \Log::info('Calculated difference', [
                'ending_balance' => $request->ending_balance,
                'current_balance' => $chart_of_account->current_balance,
                'difference' => $difference
            ]);

            $data = [
                'chart_of_accounts' => ChartOfAccount::with('account_subtype')->orderBy('gl_code')->get(),
                'chart_of_account_id' => $chart_of_account->id,
                'business_locations' => BusinessLocation::forDropdown(session('business.id'), false),
                'businessSites' => BusinessEntities::forDropdown(session('business.id'), false),
                'businessUnits' => BusinessUnits::forDropdown(session('business.id'), false),
            ];

            if ($request->has('chart_of_sub_account_id')) {
                $data['chart_of_sub_account_id'] = $request->chart_of_sub_account_id;
            }

            \Log::info('Prepared view data', [
                'account_id' => $data['chart_of_account_id'],
                'has_sub_account' => isset($data['chart_of_sub_account_id'])
            ]);

            $computed_data['total_debit'] = $chart_of_account->journal_entries_not_reversed->sum('debit');
            $computed_data['no_debit'] = $chart_of_account->journal_entries_not_reversed->where('debit', '!=', null)->count();
            $computed_data['total_credit'] = $chart_of_account->journal_entries_not_reversed->sum('credit');
            $computed_data['no_credit'] = $chart_of_account->journal_entries_not_reversed->where('credit', '!=', null)->count();

            \Log::info('Computed journal entry totals', [
                'total_debit' => $computed_data['total_debit'],
                'total_credit' => $computed_data['total_credit'],
                'debit_entries' => $computed_data['no_debit'],
                'credit_entries' => $computed_data['no_credit']
            ]);

            $computed_data['currency_code'] = currency_code();
            $computed_data['chart_of_account'] = $chart_of_account;
            $computed_data['difference'] = $difference;

            \Log::info('Rendering view with final data', [
                'computed_data' => \Arr::except($computed_data, ['chart_of_account']),
                'difference' => $difference
            ]);


            return view('accounting::reconcile.start_reconcile', array_merge($computed_data, $data))
                ->with('status', [
                    'success' => true,
                    'msg' => trans('accounting::lang.reconcile_started', [
                        'account' => $chart_of_account->name
                    ])
                ]);

        } catch (\Exception $e) {
            \Log::error('Reconciliation failed: ' . $e->getMessage());


            return redirect()->back()->with('status', [
                'success' => false,
                'msg' => 'Gagal mengimpor data: ' . $e->getMessage()
            ]);

        }
    }

    public function store_reconcile(Request $request)
    {
        $request->validate([
            'ending_balance' => ['required'],
            'difference' => ['required'],
            'chart_of_account_id' => ['required'],
        ]);

        try {
            DB::beginTransaction();

            $business = Business::findOrFail(session('business.id'));
            $chart_of_account = ChartOfAccount::findOrFail($request->chart_of_account_id);

            $payment_detail = new PaymentDetail();
            $payment_detail->created_by_id = Auth::id();
            $payment_detail->payment_type_id = 'cash';
            $payment_detail->transaction_type = 'reconcile_entry';
            $payment_detail->cheque_number = null;
            $payment_detail->receipt = null;
            $payment_detail->account_number = null;
            $payment_detail->bank_name = null;
            $payment_detail->routing_code = null;
            $payment_detail->save();

            $today = date('Y-m-d');
            $date = explode('-', $today);

            $journal_entry = new JournalEntry([
                'created_by_id' => Auth::id(),
                'transaction_number' => get_uniqid(),
                'payment_detail_id' => $payment_detail->id,
                'location_id' => null,
                'currency_id' => $business->currency_id,
                'chart_of_account_id' => $request->chart_of_account_id,
                'transaction_type' => 'reconcile_entry',
                'date' => $today,
                'month' => $date[1],
                'year' => $date[0],
                'manual_entry' => 0,
                'notes' => trans('accounting::general.reconcile_note', ['amount' => $request->difference])
            ]);

            if ($request->difference >= 0) {
                $journal_entry->credit = abs($request->difference);
                $journal_entry->debit = 0;
            } else {
                $journal_entry->debit = abs($request->difference);
                $journal_entry->credit = 0;
            }

            $journal_entry->save();

            $chart_of_account->update([
                'reconcile_opening_balance' => $request->ending_balance
            ]);

            DB::commit();

            \Log::info('[SUCCESS] Reconciliation completed successfully for account: ' . $chart_of_account->name);

            session()->flash('status', [
                'success' => true,
                'msg' => trans('accounting::general.reconcile_success', [
                    'account' => $chart_of_account->name
                ])
            ]);

            return redirect()->route('accounting.reconcile.index');

        } catch (\Exception $e) {
            \Log::error('[ERROR] Reconciliation failed: ' . $e->getMessage());

            DB::rollBack();

            (new FlashService())->onWarning($e->getMessage());
            return redirect()->route('accounting.reconcile.index');
        }
    }

    public function undo_reconcile(Request $request)
    {
        $request->validate([
            'chart_of_account_id' => ['required'],
            'last_reconcile_transaction_id' => ['required'],
        ]);

        $chart_of_account = ChartOfAccount::findOrFail($request->chart_of_account_id);

        try {
            $journal_entry_to_reverse = JournalEntry::findOrFail($request->last_reconcile_transaction_id);
            $journal_entry_to_reverse->update([
                'reversed' => 1
            ]);

            // Update the reconcile opening balance to be the current balance
            $chart_of_account->update([
                'reconcile_opening_balance' => $chart_of_account->current_balance
            ]);
        } catch (\Exception $e) {
            (new FlashService())->onException($e);
            return redirect('accounting/reconcile');
        }

        (new FlashService())->onSuccess(trans('accounting::general.undo_reconcile_success', ['account' => $chart_of_account->name]));
        return redirect('accounting/reconcile');
    }
}
