<?php

namespace Modules\Accounting\Services\Datatables;

use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Facades\DataTables;

class SubCoaDataTablesServices
{
    public function dataTableSubCoa(Builder $query)
    {
        try {
            return DataTables::of($query)
                ->addColumn('action', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.action', compact('row'))->render();
                })
                ->addColumn('chart_of_account', function ($row) {
                    return $row->chartOfAccount ? $row->chartOfAccount->name . ' (' . $row->chartOfAccount->gl_code . ')' : '';
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('accounting_code', function ($row) {
                    return $row->accounting_code;
                })
                ->editColumn('gl_code', function ($row) {
                    return $row->gl_code;
                })
                ->editColumn('is_active', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.active', compact('row'))->render();
                })
                ->addColumn('business_locations', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.business_locations', compact('row'))->render();
                })
                ->addColumn('business_sites', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.business_sites', compact('row'))->render();
                })
                ->addColumn('departments', function ($row) {
                    return view('accounting::partials.datatables.coa_sub.departments', compact('row'))->render();
                })
                ->rawColumns(['action', 'is_active', 'business_locations', 'business_sites', 'departments'])
                ->make(true);
        } catch (\Exception $e) {
            \Log::error('SubCoaDataTables Processing Error: ' . $e->getMessage());
            throw $e;
        }
    }
}