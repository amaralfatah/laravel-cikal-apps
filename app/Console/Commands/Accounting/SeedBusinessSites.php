<?php

namespace App\Console\Commands\Accounting;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessLocationSite;
use App\Category;
use App\Currency;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\AccountDetailType;
use Modules\Accounting\Entities\AccountSubtype;
use Modules\Accounting\Entities\AccountType;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\ChartOfAccountDepartment;
use Modules\Accounting\Entities\CoaHasLocation;
use Modules\Accounting\Entities\CoaSub;
use Spatie\SimpleExcel\SimpleExcelReader;

class SeedBusinessSites extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'accounting:seed-business-sites {--clear} {--business_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed list of  business sites based on the given csv file.';

    /**
     * Account types of chart of accounts.
     *
     * @var \Illuminate\Support\Collection
     */
    private $businessLocation = [];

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
        $filePath = base_path('resources/data/accounting/coa_business_sites.csv');
        $clearData = $this->option('clear');

        $this->businessId = $this->option('business_id') ?? 1;

        try {
            DB::beginTransaction();

            if ($clearData) {
                // Delete Business Sites
                BusinessLocationSite::where('business_id', $this->businessId)->delete();
            }

            SimpleExcelReader::create($filePath)
                ->trimHeaderRow()
                ->headersToSnakeCase()
                ->getRows()
                ->each(function (array $row) {
                    // Store chart of accounts
                    $businessSite = $this->_storeBusinessSite( $row);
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
     * @return \Modules\Accounting\Entities\ChartOfAccount
     */
    private function _storeBusinessSite($row)
    {

        $businessLocation = null;

        if (!empty($row['location_id'])) {
            $businessLocation = BusinessLocation::where('location_id', trim($row['location_id']))
                ->first();

            if (empty($businessLocation)) {
                throw new Exception('Business location not found: ' . $row['location_id']);
            }
        }

        $payload = [
            'business_id' => $this->businessId,
            'business_sites_id' => $businessLocation->id,
            'name' => $row['name'],
            'alias' => trim($row['alias']),
            'invoice_scheme_id' => 1,
            'sale_invoice_scheme_id' => 1,
            'invoice_layout_id' => 1,
            'sale_invoice_layout_id' => 1,
            'selling_price_group_id' => 0,
            'is_active' => $row['is_active'] ?? 1
        ];

        $businessSite = BusinessLocationSite::where('business_id', $this->businessId)
            ->where('alias', trim($row['alias']))
            ->where('business_sites_id', $businessLocation->id)
            ->first();

        if (!empty($businessSite)) {
            $this->info('Business Site already exists: ' . trim($row['name']));
        } else {
            $this->warn('Creating Business Site : ' . trim($row['name']));
            $businessSite = BusinessLocationSite::create($payload);
            $this->info('Created new business site: ' . trim($row['name']));
        }

        return $businessSite;
    }
}
