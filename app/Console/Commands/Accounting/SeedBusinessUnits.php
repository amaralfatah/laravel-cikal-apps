<?php

namespace App\Console\Commands\Accounting;

use App\BusinessLocationSite;
use App\BusinessSchoolType;
use App\BusinessUnits;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\BusinessLocation;
use Spatie\SimpleExcel\SimpleExcelReader;

class SeedBusinessUnits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'accounting:seed-business-units {--clear} {--business_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed list of business units based on the given file.';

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
        $filePath = base_path('resources/data/core/qlok_business_units_20241002.csv');
        $clearData = $this->option('clear');

        $this->businessId = $this->option('business_id') ?? 1;

        try {
            DB::beginTransaction();

            if ($clearData) {
                BusinessUnits::where('business_id', $this->businessId)->delete();
            }

            SimpleExcelReader::create($filePath)
                ->trimHeaderRow()
                ->headersToSnakeCase()
                ->getRows()
                ->each(function (array $row) {
                    $this->warn('Creating business unit: ' . $row['entity_id'] . ' - ' . $row['site_id'] . ' - ' . $row['unit_name']);

                    $entity = BusinessLocation::where('business_id', $this->businessId)
                        ->where('location_id', $row['entity_id'])
                        ->first();

                    if (empty($entity)) {
                        throw new \Exception('Entity not found: ' . $row['entity_id']);
                    }

                    $businessSite = BusinessLocationSite::where('business_id', $this->businessId)
                        ->where('business_sites_id', $entity->id)
                        ->where('alias', $row['site_id'])
                        ->first();

                    if (empty($businessSite)) {
                        throw new \Exception('Business site not found: ' . $row['site_id']);
                    }

                    $businessSchoolType = BusinessSchoolType::where('business_id', $this->businessId)
                        ->where('name', $row['unit_id'])
                        ->first();

                    if (empty($businessSchoolType)) {
                        throw new \Exception('Business school type not found for unit ID: ' . $row['unit_id']);
                    }

                    // Get share rate in percentage
                    $percentageShareRate = floatval(str_replace('%', '', $row['share_rate']));

                    // Convert share rate to decimal
                    $convertedShareRate = $percentageShareRate / 100;

                    // Create business units
                    BusinessUnits::updateOrCreate([
                        'business_id' => $this->businessId,
                        'business_sites_id' => $businessSite->id,
                        'unit_school_type' => $businessSchoolType->id,
                        'name' => $row['unit_name'],
                    ], [
                        'share_rate' => $convertedShareRate,
                        'is_active' => 1,
                    ]);

                    $this->info('Created new business unit: ' . $row['entity_id'] . ' - ' . $row['site_id'] . ' - ' . $row['unit_name']);
                });

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage() . " (on script line: " . $e->getLine() . ")");
        }
    }
}
