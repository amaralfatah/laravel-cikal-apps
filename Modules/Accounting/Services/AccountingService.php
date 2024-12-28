<?php

namespace Modules\Accounting\Services;

use App\AccountTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Accounting\Entities\PaymentDetail;

class AccountingService
{
	public function updateChartAccounts($input, $type, $subtype = null)
	{
		//Get the amount depending on whether a debit or credit is being made
		$amount = $input['debit'] > 0 ? $input['debit'] : $input['credit'];

		$account_transaction_data = [
			'amount'         => $amount,
			'account_id'     => $input['account_id'],
			'type'           => $type,
			'sub_type'       => $subtype,
			'operation_date' => $input['journal_date'],
			'created_by'     => Auth::id (),
			'note'           => $input['description']
		];

		$account_transaction = AccountTransaction::createAccountTransaction ( $account_transaction_data );

		$account_transaction->save ();
	}

	public function createJournalEntry(Request $request)
	{
		try {
			DB::beginTransaction ();

			$transaction_date   = date ( 'Y-m-d', strtotime ( $request->transaction_date ) );
			$transaction_number = get_uniqid ();

			$payment_detail                   = new PaymentDetail();
			$payment_detail->created_by_id    = Auth::id ();
			$payment_detail->payment_type_id  = $request->payment_type_id;
			$payment_detail->transaction_type = 'journal_manual_entry';
			$payment_detail->save ();

			//debit account
			$journal_entry                      = new JournalEntry();
			$journal_entry->created_by_id       = Auth::id ();
			$journal_entry->payment_detail_id   = $payment_detail->id;
			$journal_entry->transaction_number  = $transaction_number;
			$journal_entry->location_id         = $request->location_id;
			$journal_entry->currency_id         = $request->currency_id;
			$journal_entry->chart_of_account_id = $request->debit;
			$journal_entry->transaction_type    = 'manual_entry';
			$journal_entry->date                = $transaction_date;
			$date                               = explode ( '-', $transaction_date );
			$journal_entry->month               = $date[1];
			$journal_entry->year                = $date[0];
			$journal_entry->debit               = $request->final_total;
			$journal_entry->manual_entry        = 1;
			$journal_entry->notes               = $request->additional_notes;
			$journal_entry->save ();

			//credit account
			$journal_entry                      = new JournalEntry();
			$journal_entry->created_by_id       = Auth::id ();
			$journal_entry->transaction_number  = $transaction_number;
			$journal_entry->payment_detail_id   = $payment_detail->id;
			$journal_entry->location_id         = $request->location_id;
			$journal_entry->currency_id         = $request->currency_id;
			$journal_entry->chart_of_account_id = $request->credit;
			$journal_entry->transaction_type    = 'manual_entry';
			$journal_entry->date                = $transaction_date;
			$date                               = explode ( '-', $transaction_date );
			$journal_entry->month               = $date[1];
			$journal_entry->year                = $date[0];
			$journal_entry->credit              = $request->final_total;
			$journal_entry->manual_entry        = 1;
			$journal_entry->notes               = $request->additional_notes;
			$journal_entry->save ();

			activity ()
				->on ( $journal_entry )
				->withProperties ( [ 'id' => $journal_entry->id ] )
				->log ( 'Create Journal Entry' )
			;

			DB::commit ();
		}
		catch ( \Exception $e ) {
			DB::rollBack ();
			return (new FlashService())->onException ( $e )->redirectBackWithInput ();
		}
	}

    public function coaData(Request $request): Collection
    {
        $query = ChartOfAccount::query()
                             ->with ( 'parent' )
                             ->with ( 'account_detail_type' )
                             ->with ( 'account_detail_type' )
                             ->with ( 'currency' )
                             ->with ( 'entities' )
                             ->with ( 'sites' )
                             ->with ( 'units' )
                             ->forBusiness ( session ( 'business.id' ) );
		
		if (isset(request()->business_sites_id)) {
			$query->where('business_sites_id', request()->business_sites_id);
		}

		if (isset(request()->location_id)) {
			$query->where('business_entities_id', request()->location_id);
		}

		if (isset(request()->business_units_id)) {
			$query->where('business_units_id', request()->business_units_id);
		}

		if (isset(request()->entity_type)) {
			$query->where('entity_type', request()->entity_type);
		}

		return $query->get();
    }

    public function subCoaData(Request $request)
    {
        $query = CoaSub::with([
            'chartOfAccount',
            'coaHasLocations.businessLocation',
            'coaHasLocations.businessLocationSite',
            'coaSubDepartments'
        ])->forBusiness();

        if ($request->filled('business_entities_id')) {
            $query->whereHas('coaHasLocations', function ($q) use ($request) {
                $q->where('business_entities_id', $request->business_entities_id);
            });
        }

        if ($request->filled('business_sites_id')) {
            $query->whereHas('coaHasLocations', function ($q) use ($request) {
                $q->where('business_sites_id', $request->business_sites_id);
            });
        }

        if ($request->filled('category_id')) {
            $query->whereHas('coaSubDepartments', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('coa_id')) {
            $query->where('coa_id', $request->coa_id);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('gl_code', 'like', '%' . $request->search . '%')
                    ->orWhere('accounting_code', 'like', '%' . $request->search . '%');
            });
        }

        return $query;
    }
}
