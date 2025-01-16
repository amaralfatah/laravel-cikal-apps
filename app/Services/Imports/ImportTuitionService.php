<?php

namespace App\Services\Imports;

use App\Tuition;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ImportTuitionService
{
    public function getData($request)
    {
        $file = $request->file('tuition_files');
        $data = Excel::toCollection(null, $file)[0];
        $data = $data->skip(1);

        $importData = [];

        foreach ($data as $key => $row) {
            try {
                // Validasi data yang diperlukan
                if (empty($row[0]) || empty($row[1])) {
                    throw new \Exception("Student ID and Name are required");
                }

                $record = [
                    'business_location_id' => $request->payment_list_filter_location_id,
                    'business_locations_sites_id' => $request->payment_list_filter_site_id,
                    'business_units_id' => $request->payment_list_filter_unit_id,
                    'student_id' => trim($row[0]),
                    'student_name' => trim($row[1]),
                    'academic_year' => trim($row[2]),
                    'school_location' => trim($row[3]),
                    'alias_school' => trim($row[4]),
                    'bu' => trim($row[5]),
                    'grade' => trim($row[6]),
                    'payment_term' => trim($row[7]),
                    'discounts_ctm' => $this->parseDecimal($row[8]),
                    'discounts_siblings' => $this->parseDecimal($row[9]),
                    'discounts_marketing' => $this->parseDecimal($row[10]),
                    'discounts_annual' => $this->parseDecimal($row[11]),
                    'discounts_others' => $this->parseDecimal($row[12]),
                    'invoice_date' => $this->parseDate($row[13]),
                    'invoice_number' => trim($row[14]),
                    'due_date' => $this->parseDate($row[15]),
                    'invoice_amount' => $this->parseDecimal($row[16]),
                    'invoice_type' => trim($row[17]),
                    'period' => trim($row[18]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Validasi invoice_type
                $validInvoiceTypes = [
                    'Tuition Fee', 'Annual Fee', 'Fieldtrips', 'Late Charges',
                    'Sales of Merchandise & Uniform', 'Others', 'Psikotes',
                    'Events', 'Student Development', 'Daycare & Pop Up'
                ];

                if (!in_array($record['invoice_type'], $validInvoiceTypes)) {
                    throw new \Exception("Invalid invoice type: {$record['invoice_type']}");
                }

                $importData[] = $record;

            } catch (\Exception $e) {
                throw new \Exception("Error at row " . ($key + 2) . ": " . $e->getMessage());
            }
        }

        if (empty($importData)) {
            throw new \Exception("No valid data to import");
        }

        // Gunakan chunks untuk menangani data dalam jumlah besar
        $chunks = array_chunk($importData, 100);
        foreach ($chunks as $chunk) {
            DB::table('tuitions')->insert($chunk);
        }

        return true;
    }

    private function parseDecimal($value)
    {
        if (empty($value)) return 0;
        $cleaned = preg_replace('/[^0-9.]/', '', $value);
        return floatval($cleaned);
    }

    private function parseDate($value)
    {
        if (empty($value)) {
            throw new \Exception("Date field cannot be empty");
        }
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            throw new \Exception("Invalid date format: $value");
        }
    }
}
