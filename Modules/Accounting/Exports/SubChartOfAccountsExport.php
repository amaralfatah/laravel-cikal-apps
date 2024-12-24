<?php

namespace Modules\Accounting\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Modules\Accounting\Entities\CoaSub;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SubChartOfAccountsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    /**
     * Query data untuk ekspor.
     *
     * @return Builder
     */
    public function query(): Builder
    {
        $businessId = request()->session()->get('user.business_id');

        return CoaSub::query()
            ->with([
                'coa',
                'coaHasLocations.businessLocation',
                'coaHasLocations.businessLocationSite',
                'coaSubDepartments'
            ])
            ->whereHas('coa', function ($query) use ($businessId) {
                $query->where('business_id', $businessId);
            });
    }

    /**
     * Header tabel untuk file yang diekspor.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            ['SUB CHART OF ACCOUNTS'],
            [],
            [
                'Action',
                'COA Name',
                'Sub COA Name',
                'Accounting Code',
                'GL Code',
                'Active',
                'Entities',
                'Sites',
                'Departments'
            ]
        ];
    }

    /**
     * Mapping data untuk setiap baris.
     *
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        $entityNames = $row->coaHasLocations->map(function ($location) {
            return $location->businessLocation ? $location->businessLocation->location_id : null;
        })->unique()->toArray();

        $siteNames = $row->coaHasLocations->map(function ($location) {
            return $location->businessLocationSite && $location->businessLocation
                ? "(" . $location->businessLocation->location_id . ") " . $location->businessLocationSite->alias . " - " . $location->businessLocationSite->name
                : null;
        })->unique()->toArray();

        $departments = $row->coaSubDepartments->pluck('name')->toArray();

        return [
            'View/Edit', // Placeholder untuk "Action"
            optional($row->coa)->name,
            $row->name,
            $row->accounting_code,
            $row->gl_code,
            $row->is_active ? 'Yes' : 'No',
            implode(', ', $entityNames),
            implode(', ', $siteNames),
            implode(', ', $departments)
        ];
    }

    /**
     * Styling untuk sheet.
     *
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet): array
    {
        // Merge header
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');

        // Styling untuk border tabel
        $rowCount = $sheet->getHighestRow();

        $sheet->getStyle('A3:I' . $rowCount)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);

        // Styling untuk header
        $sheet->getStyle('A3:I3')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F7B26A'],
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Styling untuk judul
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        return [];
    }
}
