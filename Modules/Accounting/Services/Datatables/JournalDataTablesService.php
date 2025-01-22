<?php

namespace Modules\Accounting\Services\Datatables;

use Exception;

class JournalDataTablesService
{
    public function __construct()
    {
        //
    }

    /**
     * @throws Exception
     */
    public function dataTableJournal($query)
    {
        return datatables()
            ->of($query)
            ->filter(function ($query) {
                // Handle global search
                if (request()->has('search') && request('search')['value'] != '') {
                    $searchValue = strtolower(request('search')['value']);
                    $query->where(function($q) use ($searchValue) {
                        $q->whereRaw('LOWER(business_locations.name) LIKE ?', ["%{$searchValue}%"])
                        ->orWhereRaw('LOWER(business_locations_sites.name) LIKE ?', ["%{$searchValue}%"])
                        ->orWhereRaw('LOWER(business_units.name) LIKE ?', ["%{$searchValue}%"])
                        ->orWhereRaw('LOWER(journal_entries.transaction_number) LIKE ?', ["%{$searchValue}%"])
                        ->orWhereRaw('LOWER(chart_of_accounts.name) LIKE ?', ["%{$searchValue}%"])
                        ->orWhereRaw('LOWER(account_subtypes.name) LIKE ?', ["%{$searchValue}%"])
                        ->orWhereRaw('LOWER(account_detail_types.name) LIKE ?', ["%{$searchValue}%"]);
                    });
                }
            })
            // ->eloquent($query)
            ->addColumn('action', function ($row) {
                return view(
                    'accounting::partials.datatables.journal.action',
                    compact('row')
                )
                    ->render();
            })
            ->addColumn('entry', function ($row) {
                return view(
                    'accounting::partials.datatables.journal.entry',
                    compact('row')
                )
                    ->render();
            })
            ->addColumn('accounts', function ($row) {
                return view(
                    'accounting::partials.datatables.journal.accounts',
                    compact('row')
                )
                    ->render();
            })
            ->addColumn('created_by', function ($row) {
                return view(
                    'accounting::partials.datatables.journal.createdby',
                    compact('row')
                )
                    ->render();
            })
            ->addColumn('debit', function ($row) {
                return format_currency($row->debit);
            })
            ->addColumn('credit', function ($row) {
                return format_currency($row->credit);
            })
            ->addColumn('date', function ($row) {
                return format_datetime($row->date);
            })
            ->rawColumns(['action', 'entry', 'accounts', 'created_by', 'debit', 'credit', 'date'])
            ->toJson();
        // ->make(true);
    }
}
