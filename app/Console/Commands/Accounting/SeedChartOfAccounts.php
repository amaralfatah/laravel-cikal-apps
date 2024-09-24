<?php

namespace App\Console\Commands\Accounting;

use App\BusinessEntities;
use App\BusinessLocation;
use App\Category;
use App\Currency;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\AccountType;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaHasLocation;
use Spatie\SimpleExcel\SimpleExcelReader;

class SeedChartOfAccounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'accounting:seed-chart-of-accounts {--clear} {--business_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed list of COA based on the given csv file.';

    /**
     * Account types of chart of accounts.
     * 
     * @var \Illuminate\Support\Collection
     */
    private $accountTypes = [];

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
        $filePath = base_path('resources/data/accounting/qlok_chart_of_accounts_20240924.csv');
        $clearData = $this->option('clear');

        $this->accountTypes = AccountType::getTypes();
        $this->businessId = $this->option('business_id') ?? 1;

        try {
            DB::beginTransaction();

            if ($clearData) {
                CoaHasLocation::whereHas('chartOfAccount', function ($query) {
                    $query->where('business_id', $this->businessId);
                })->delete();

                ChartOfAccount::where('business_id', $this->businessId)->delete();
            }

            SimpleExcelReader::create($filePath)
                ->trimHeaderRow()
                ->headersToSnakeCase()
                ->getRows()
                ->each(function (array $row) {
                    // Store chart of accounts
                    $chartOfAccount = $this->_storeChartOfAccount($row);

                    // Store chart of account locations
                    $this->_storeChartOfAccountLocations($chartOfAccount, $row);

                    // Store chart of account departments
                    $this->_storeChartOfAccountDepartments($chartOfAccount, $row);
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
    private function _storeChartOfAccount($row)
    {
        $accountType = $this->accountTypes
            ->filter(function ($type) use ($row) {
                return strtolower($row['account_type']) == strtolower($type->name)
                    || strtolower($row['account_type']) == strtolower($type->plural_name)
                    || strtolower($row['account_type']) == strtolower($type->id);
            })->first();

        if (empty($accountType)) {
            throw new Exception('Account type not found: ' . $row['account_type']);
        }

        $isActive = (strtolower($row['active']) == 'yes') || $row['active'] == '1' || $row['active'] == 1 ? 1 : 0;
        $isManualEntries = (strtolower($row['allow_manual_entry']) == 'yes') || $row['allow_manual_entry'] == '1' || $row['allow_manual_entry'] == 1 ? 1 : 0;

        $parentAccount = null;
        $subParentAccount = null;

        $currency = Currency::where('code', trim($row['currency']))->first();
        if (empty($currency)) {
            throw new Exception('Currency not found: ' . $row['currency']);
        }

        if (!empty($row['parent_account'])) {
            $parentAccount = ChartOfAccount::where('name', trim($row['parent_account']))
                ->where('business_id', $this->businessId)
                ->first();

            if (empty($parentAccount)) {
                throw new Exception('Parent account not found: ' . $row['parent_account']);
            }

            if (!empty($row['sub_parent_account'])) {
                $subParentAccount = ChartOfAccount::where('name', trim($row['sub_parent_account']))
                    ->where('parent_id', $parentAccount->id)
                    ->where('business_id', $this->businessId)
                    ->first();

                if (empty($subParentAccount)) {
                    throw new Exception('Sub parent account not found: ' . $row['sub_parent_account']);
                }
            }
        }

        $payload = [
            'business_id' => $this->businessId,
            'parent_id' => $parentAccount ? $parentAccount->id : null,
            'sub_parent_id' => $subParentAccount ? $subParentAccount->id : null,
            'group' => strtoupper($row['group']),
            'account_type' => $accountType->id,
            'name' => trim($row['account_name']),
            'gl_code' => trim($row['gl_code']),
            'accounting_code' => trim($row['accounting_code']),
            'active' => $isActive,
            'allow_manual' => $isManualEntries,
            'depreciation_period' => trim($row['depreciation_period']),
            'currency_id' => $currency->id,
            'notes' => trim($row['notes']),
        ];

        $chartOfAccount = ChartOfAccount::where('business_id', $this->businessId)
            ->where('name', trim($row['account_name']))
            ->where('accounting_code', $row['accounting_code'])
            ->first();

        if (!empty($chartOfAccount)) {
            $this->info('Chart of account already exists: ' . trim($row['account_name']));
        } else {
            $this->warn('Creating new chart of account: ' . trim($row['account_name']));
            $chartOfAccount = ChartOfAccount::create($payload);
            $this->info('Created new chart of account: ' . trim($row['account_name']));
        }

        return $chartOfAccount;
    }

    /**
     * Store chart of account locations.
     * 
     * @param  \Modules\Accounting\Entities\ChartOfAccount  $chartOfAccount
     * @param  array  $row
     * @return \Modules\Accounting\Entities\ChartOfAccount
     */
    private function _storeChartOfAccountLocations($chartOfAccount, $row)
    {
        $entityIds = collect(explode('|', trim($row['entities'])))
            ->filter(function ($entityId) {
                return !empty($entityId);
            })->map(function ($entityId) {
                return trim($entityId);
            })->toArray();

        // @format: 'ENTITY-ID_SITES-ID'
        $entitySiteIds = collect(explode('|', trim($row['sites'])))
            ->filter(function ($entitySiteId) {
                return !empty($entitySiteId);
            })->map(function ($entitySiteId) {
                return trim($entitySiteId);
            })->toArray();

        $usedEntityIds = [];

        // Create coa has locations for entities that have sites
        foreach ($entitySiteIds as $enitySiteId) {
            $entityId = explode('_', $enitySiteId)[0] ?? null;
            $siteId = explode('_', $enitySiteId)[1] ?? null;

            if (empty($entityId) || empty($siteId)) {
                continue;
            }

            $usedEntityIds[$entityId] = $entityId;

            if (!in_array(trim($entityId), $entityIds)) {
                continue;
            }

            $entity = BusinessLocation::where('business_id', $chartOfAccount->business_id)
                ->where('alias', trim($entityId))
                ->first();

            if (empty($entity)) {
                throw new Exception('Entity not found: ' . trim($entityId));
            }

            // @note: BusinessEntities model is using business_locations_sites table, a bit of inconsistency :)
            $site = BusinessEntities::where('business_id', $chartOfAccount->business_id)
                ->where('business_sites_id', $entity->id)
                ->where('alias', trim($siteId))
                ->first();

            if (empty($site)) {
                throw new Exception('Site not found: ' . trim($siteId));
            }

            $chartOfAccount->coaHasLocations()->updateOrCreate([
                'business_entities_id' => $entity->id,
                'entity_alias' => $entity->alias,
                'business_sites_id' => $site->id,
                'site_alias' => $site->alias,
            ]);
        }

        // Get the entities that have no sites
        $noSiteEntityLocations = array_diff($entityIds, $usedEntityIds);

        // Create coa has locations for the entities that have no sites
        foreach ($noSiteEntityLocations as $entityId) {
            if (empty($entityId)) {
                continue;
            }

            $entity = BusinessLocation::where('business_id', $chartOfAccount->business_id)
                ->where('alias', $entityId)
                ->first();

            if (empty($entity)) {
                throw new Exception('Entity not found: ' . $entityId);
            }

            $chartOfAccount->coaHasLocations()->updateOrCreate([
                'business_entities_id' => $entity->id,
                'entity_alias' => $entity->alias,
            ]);
        }

        return $chartOfAccount;
    }

    /**
     * Store chart of account departments.
     * 
     * @param  \Modules\Accounting\Entities\ChartOfAccount  $chartOfAccount
     * @param  array  $row
     * @return \Modules\Accounting\Entities\ChartOfAccount
     */
    private function _storeChartOfAccountDepartments($chartOfAccount, $row)
    {
        $departmentNames = collect(explode('|', trim($row['departments'])))
            ->filter(function ($departmentName) {
                return !empty($departmentName);
            })->map(function ($departmentName) {
                return trim($departmentName);
            })->toArray();

        foreach ($departmentNames as $departmentName) {
            if (empty($departmentName)) {
                continue;
            }

            $department = Category::where('business_id', $chartOfAccount->business_id)
                ->where('name', trim($departmentName))
                ->first();

            if (empty($department)) {
                throw new Exception('Department not found: ' . trim($departmentName));
            }

            $chartOfAccount->coaDepartments()->attach($department->id);
        }
    }
}
