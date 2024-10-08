<?php

namespace Modules\Accounting\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Modules\Accounting\Entities\ChartOfAccount;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ChartOfAccountsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
                'coaSubs.coaHasLocations',
                'coaSubs.coaSubDepartments',
                'coaHasLocations' => function ($query) {
                    $query->whereNull('coa_sub_id');
                },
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
            ['CHART OF ACCOUNTS'],
            [],
            [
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
                'TOTAL SITES'
            ]
        ];
    }

    /**
     * Map the query results for the export.
     * 
     * @return array
     */
    public function map($row): array
    {
        $results = [];

        // Map for chart of accounts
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

        $results[] = [
            strtoupper($row->group),
            $row->account_type_label,
            ($row->accountSubtype ? $row->accountSubtype->name : ''),
            ($row->accountDetailType ? $row->accountDetailType->name : ''),
            $row->name,
            '', // @note: empty for chart of accounts
            $row->accounting_code,
            $row->gl_code,
            $coaDepartmentNames,
            ($row->currency ? $row->currency->code : ''),
            $row->depreciation_period,
            $row->allow_manual ? 'Yes' : 'No',
            $row->active ? 'Yes' : 'No',
            $row->notes,
            $entityNames,
            $siteNames,
            $totalEntities,
            $totalSites,
        ];

        foreach ($row->coaSubs as $subChartOfAccount) {
            // Map for sub chart of accounts
            $coaSubDepartmentNames = $subChartOfAccount->coaSubDepartments->pluck('name')->toArray();
            $coaSubDepartmentNames = implode(', ', $coaSubDepartmentNames);

            $entityNames = $subChartOfAccount->coaHasLocations->map(function ($coaHasLocation) {
                return $coaHasLocation->businessLocation
                    ? $coaHasLocation->businessLocation->location_id
                    : null;
            })->unique()->toArray();

            $siteNames = $subChartOfAccount->coaHasLocations->map(function ($coaHasLocation) {
                return $coaHasLocation->businessLocationSite && $coaHasLocation->businessLocation
                    ? ("(" . $coaHasLocation->businessLocation->location_id . ") " . $coaHasLocation->businessLocationSite->alias . " - " . $coaHasLocation->businessLocationSite->name)
                    : null;
            })->unique()->toArray();

            $totalEntities = count($entityNames);
            $totalSites = count($siteNames);
            $entityNames = implode(', ', $entityNames);
            $siteNames = implode(', ', $siteNames);

            $results[] = [
                strtoupper($row->group),
                $row->account_type_label,
                ($row->accountSubtype ? $row->accountSubtype->name : ''),
                ($row->accountDetailType ? $row->accountDetailType->name : ''),
                $row->name,
                $subChartOfAccount->name,
                $subChartOfAccount->accounting_code,
                $subChartOfAccount->gl_code,
                $coaSubDepartmentNames,
                ($row->currency ? $row->currency->code : ''),
                $row->depreciation_period,
                $row->allow_manual ? 'Yes' : 'No',
                $subChartOfAccount->is_active ? 'Yes' : 'No',
                $row->notes,
                $entityNames,
                $siteNames,
                $totalEntities,
                $totalSites,
            ];
        }

        return $results;
    }

    /**
     * Apply styling to the export.
     * 
     * @param  \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet  $sheet
     * @return array
     */
    public function styles(Worksheet $sheet): array
    {
        // Merge the title columns
        $sheet->mergeCells('A1:R1');
        $sheet->mergeCells('A2:R2');

        // Get the total number of rows
        $rowCount = $sheet->getHighestRow(); // Get the last row number
        $columnCount = $sheet->getHighestColumn(); // Get the last column letter (e.g., C)

        // Apply border only on the outside of the data (A2:R$lastRow)
        $sheet->getStyle('A3:' . $columnCount . $rowCount)->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);

        // Apply table header style
        $sheet->getStyle('A3:R3')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F7B26A'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);

        // Apply title style
        $sheet->getStyle('A1:R1')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        return [];
    }
}
