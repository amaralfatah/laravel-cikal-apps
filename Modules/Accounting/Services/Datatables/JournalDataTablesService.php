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
        return datatables()->of($query)
                           ->addColumn('action', function ($row){
                               return view('accounting::partials.datatables.journal.action', compact('row'))
                                   ->render();
                           })
                           ->addColumn('entry', function ($row){
                               return view('accounting::partials.datatables.journal.entry', compact('row'))
                                   ->render();
                           })
                           ->addColumn('accounts', function ($row){
                               return view('accounting::partials.datatables.journal.accounts', compact('row'))
                                   ->render();
                           })
                           ->addColumn('created_by', function ($row){
                               return view('accounting::partials.datatables.journal.createdby', compact('row'))
                                   ->render();
                           })
                           ->addColumn('debit', function ($row){
                               return format_currency($row->debit);
                           })
                           ->addColumn('credit', function ($row){
                               return format_currency($row->credit);
                           })
                           ->addColumn('date', function ($row){
                               return format_datetime($row->date);
                           })
                           ->rawColumns(['action', 'entry', 'accounts', 'created_by', 'debit', 'credit', 'date'])
                           ->toJson();
    }
}
