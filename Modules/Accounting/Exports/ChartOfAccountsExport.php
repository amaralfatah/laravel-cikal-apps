<?php

namespace Modules\Accounting\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Modules\Accounting\Entities\ChartOfAccount;

class ChartOfAccountsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
     * Get query source for export.
     * 
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(): Builder
    {
        $businessId = request()->session()->get('user.business_id');

        return ChartOfAccount::query()
            ->with([
                'accountSubtype',
                'accountDetailType',
                'coaSubs',
                'coaHasLocations',
                'coaHasLocations.businessLocation',
                'coaHasLocations.businessLocationSite'
            ])
            ->where('business_id', $businessId);
    }

    /**
     * Get the headings for the export.
     * 
     * @return array
     */
    public function headings(): array
    {
        return [
            'GROUP',
            'ACCOUNT TYPE',
            'PARENT ACCOUNT',
            'SUB PARENT ACCOUNT',
            'ACCOUNT NAME (COA)',
            'SUB ACCOUNT NAME (SUB COA)',
            'ACCOUNTING CODE',
            'GL CODE',
            'DEPARTMENTS/FUNCTION',
            'CURRENCY',
            'DEPRECIATION PERIOD',
            'ALLOW MANUAL ENTRY',
            'ACTIVE',
            'NOTES',
            'ENTITIES',
            'SITES',
            'TOTAL ENTITIES',
            'TOTAL SITES',
        ];
    }

    /**
     * Map the query results for the export.
     * 
     * @return array
     */
    public function map($row): array
    {
        $coaSubNames = $row->coaSubs->pluck('name')->toArray();
        $coaSubNames = implode(', ', $coaSubNames);

        $coaDepartmentNames = $row->coaDepartments->pluck('name')->toArray();
        $coaDepartmentNames = implode(', ', $coaDepartmentNames);

        $entityNames = $row->coaHasLocations->map(function ($coaHasLocation) {
            return $coaHasLocation->businessLocation
                ? $coaHasLocation->businessLocation->location_id
                : null;
        })->unique()->toArray();

        $siteNames = $row->coaHasLocations->map(function ($coaHasLocation) {
            return $coaHasLocation->businessLocationSite && $coaHasLocation->businessLocation
                ? ("(" . $coaHasLocation->businessLocation->location_id . ") " . $coaHasLocation->businessLocationSite->alias . " - " . $coaHasLocation->businessLocationSite->name)
                : null;
        })->unique()->toArray();

        $totalEntities = count($entityNames);
        $totalSites = count($siteNames);
        $entityNames = implode(', ', $entityNames);
        $siteNames = implode(', ', $siteNames);

        return [
            strtoupper($row->group),
            $row->account_type_label,
            ($row->accountSubtype ? $row->accountSubtype->name : ''),
            ($row->accountDetailType ? $row->accountDetailType->name : ''),
            $row->name,
            $coaSubNames,
            $row->accounting_code,
            $row->gl_code,
            $coaDepartmentNames,
            ($row->currency ? $row->currency->code : ''),
            $row->depreciation_period,
            $row->allow_manual_entry ? 1 : 0,
            $row->active ? 1 : 0,
            $row->notes,
            $entityNames,
            $siteNames,
            $totalEntities,
            $totalSites,
        ];
    }
}
