<?php

namespace Modules\Accounting\Services\Datatables;

use Exception;

class CoaDataTablesServices
{
    /**
     * @throws Exception
     */

    public function dataTableCoa($query)
    {
        return datatables()->of($query)
            ->editColumn('action', function ($row) {
                return view('accounting::partials.datatables.coa.action', compact('row'))
                    ->render();
            })
            ->editColumn('name', function ($row) {
                return view('accounting::partials.datatables.coa.name', compact('row'))
                    ->render();
            })
            ->editColumn('entities', function ($row) {
                return $row->entities->name ?? '-';
            })
            ->editColumn('sites', function ($row) {
                return $row->sites->name ?? '-';
            })
            ->editColumn('units', function ($row) {
                return $row->units->name ?? '-';
            })
            ->editColumn('accounts', function ($row) {
                return view('accounting::partials.datatables.coa.accounts', compact('row'))
                    ->render();
            })
            ->addColumn('parent_name', function ($row) {
                return $row->parent->name;
            })
            ->addColumn('subtype_account_name', function ($row) {
                return $row->account_subtype->name;
            })
            ->addColumn('account_detail_name', function ($row) {
                return $row->account_detail_type->name;
            })
            ->addColumn('opening_balance', function ($row) {
                return format_currency($row->opening_balance);
            })
            ->addColumn('current_balance', function ($row) {
                return format_currency($row->current_balance);
            })
            ->addColumn('currency_code', function ($row) {
                return $row->currency->code;
            })
            ->editColumn('active', function ($row) {
                return view('accounting::partials.datatables.coa.active', compact('row'))
                    ->render();
            })
            ->editColumn('manual', function ($row) {
                return view('accounting::partials.datatables.coa.manual', compact('row'))
                    ->render();
            })
            ->addColumn(
                'action_edit',
                function ($row) {
                    $url = url('/accounting/chart_of_account/' . $row->id . '/edit');
                    return '<button type="button" data-href="' . $url . '" class="btn btn-xs btn-primary btn-modal" data-container=".coa_edit_modal">
                    <i class="glyphicon glyphicon-edit"></i> ' . __("messages.edit") . '
                </button>';
                    // return  '<button type="button" data-href="{{action(\'App\Http\Controllers\ChartOfAccountController@edit\', [$row.id])}}" class="btn btn-xs btn-primary btn-modal" data-container=".units_edit_modal"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>';
                }
            )
            ->rawColumns([
                'action', 'name', 'accounts', 'active', 'manual', 'parent_name',
                'subtype_account_name', 'account_detail_name', 'currency_code',
                'entities', 'sites', 'units'
            ])
            ->toJson();
    }
}
