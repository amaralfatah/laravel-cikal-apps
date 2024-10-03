<?php

namespace App\Console\Commands\Accounting;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\BusinessLocation;
use Spatie\SimpleExcel\SimpleExcelReader;

class SeedBusinessLocation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'accounting:seed-business-location {--clear} {--business_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed list of Business Location based on the given csv file.';

    /**
     * Business id of the chart of accounts.
     *
     * @var int|null
     */
    private $businessId = null;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $filePath = base_path('resources/data/accounting/coa_business_locations.csv');
        $clearData = $this->option('clear');

        $this->businessId = $this->option('business_id') ?? 1;

        try {
            DB::beginTransaction();

            if ($clearData) {
                BusinessLocation::where('business_id', $this->businessId)->delete();
            }

            SimpleExcelReader::create($filePath)
                ->useDelimiter(';')
                ->trimHeaderRow()
                ->headersToSnakeCase()
                ->getRows()
                ->each(function (array $row) {
                    // Store chart of accounts
                    $this->_storeBusinessLocation($row);
                });


            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage() . " (on script line: " . $e->getLine() . ")");
        }
    }

    /**
     * Store chart of account.
     *
     * @param  array  $row
     * @return \Modules\Accounting\Entities\BusinessLocation
     */
    private function _storeBusinessLocation($row)
    {
        // $isActive = (strtolower($row['is_active']) == 'yes') || $row['is_active'] == '1' || $row['is_active'] == 1 ? 1 : 0;
        $payload = [
            'business_id' => $this->businessId,
            'alias' => trim($row['alias']),
            'location_id' => trim($row['location_id']),
            'name' => $row['name'],
            'landmark' => $row['landmark'],
            'entity_type' => trim($row['entity_type']),
            'district' => trim($row['district']),
            'sub_district' => trim($row['sub_district']),
            'state' => trim($row['state']),
            'city' => trim($row['city']),
            'zip_code' => trim($row['zip_code']),
            'invoice_scheme_id' => 1,
            'sale_invoice_schema_id' => 1,
            'invoice_layout_id' => 1,
            'sale_invoice_layout_id' => 1,
            'selling_price_group_id' => 0,
            'print_receipt_on_invoice' => 1,
            'receipt_printer_type' => 'browser',
            'mobile' => trim($row['mobile']),
            'alternate_number' => $row['alternate_number'],
            'is_active' => $row['is_active'] == 1 ? 1 : 0,
            'default_payment_accounts' => $row['default_payment_accounts'],
        ];

        $businessLocation = BusinessLocation::where('business_id', $this->businessId)
            ->where('location_id', trim($row['location_id']))
            ->first();

        if (!empty($businessLocation)) {
            $this->info('Business Location already exists: ' . trim($row['location_id']));
        } else {
            $this->warn('Creating new business location: ' . trim($row['location_id']));
            $businessLocation = BusinessLocation::create($payload);
            $this->info('Created new business location: ' . trim($row['location_id']));
        }

        return $businessLocation;
    }
}
