<?php

namespace App\Console\Commands\Accounting;

use App\BusinessEntities;
use App\BusinessLocation;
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
        $filePath = base_path('resources/data/accounting/qlok_chart_of_accounts_20241007.csv');
        $clearData = $this->option('clear');

        $this->accountTypes = AccountType::getTypes();
        $this->businessId = $this->option('business_id') ?? 1;

        try {
            DB::beginTransaction();

            if ($clearData) {
                // Delete COA location assignments
                CoaHasLocation::whereHas('chartOfAccount', function ($query) {
                    $query->where('business_id', $this->businessId);
                })->delete();

                // Delete COA department assignments
                ChartOfAccountDepartment::whereHas('chartOfAccount', function ($query) {
                    $query->where('business_id', $this->businessId);
                })->delete();

                // Delete COA list
                ChartOfAccount::where('business_id', $this->businessId)->delete();

                // Delete COA sub list
                CoaSub::where('business_id', $this->businessId)->delete();
            }

            SimpleExcelReader::create($filePath)
                ->trimHeaderRow()
                ->headersToSnakeCase()
                ->getRows()
                ->each(function (array $row) {
                    if (empty($row['sub_account_name'])) {
                        // Store chart of accounts
                        $chartOfAccount = $this->_storeChartOfAccount($row);

                        // Store chart of account locations
                        $this->_storeChartOfAccountLocations($chartOfAccount, $row);

                        // Store chart of account departments
                        $this->_storeChartOfAccountDepartments($chartOfAccount, $row);
                    } else {
                        //  Store sub chart of accounts
                        $subChartOfAccount = $this->_storeSubChartOfAccount($row);

                        // Store sub chart of account locations
                        $this->_storeSubChartOfAccountLocations($subChartOfAccount, $row);

                        // Store sub chart of account departments
                        $this->_storeSubChartOfAccountDepartments($subChartOfAccount, $row);
                    }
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

        $accountSubtype = null;
        $accountDetailType = null;

        $currency = Currency::where('code', trim($row['currency']))->first();
        if (empty($currency)) {
            throw new Exception('Currency not found: ' . $row['currency']);
        }

        if (!empty($row['parent_account'])) {
            $accountSubtype = AccountSubtype::where('name', trim($row['parent_account']))
                ->where('business_id', $this->businessId)
                ->first();

            if (empty($accountSubtype)) {
                throw new Exception('Parent account (account subtype) not found: ' . $row['parent_account']);
            }

            if (!empty($accountSubtype) && !empty($row['sub_parent_account'])) {
                $accountDetailType = AccountDetailType::where('name', trim($row['sub_parent_account']))
                    ->where('account_subtype_id', $accountSubtype->id)
                    ->where('business_id', $this->businessId)
                    ->first();

                if (empty($accountDetailType)) {
                    throw new Exception('Sub parent account (account detail type) not found: ' . $row['sub_parent_account']);
                }
            }
        }

        $payload = [
            'business_id' => $this->businessId,
            'account_subtype_id' => $accountSubtype ? $accountSubtype->id : null,
            'account_detail_type_id' => $accountDetailType ? $accountDetailType->id : null,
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
     * Store sub chart of account.
     *
     * @param  array  $row
     * @return \Modules\Accounting\Entities\CoaSub
     */
    private function _storeSubChartOfAccount($row)
    {
        $chartOfAccount = ChartOfAccount::where('business_id', $this->businessId)
            ->where('name', trim($row['account_name']))
            ->first();

        if (empty($chartOfAccount)) {
            throw new Exception('Chart of account not found: ' . $row['account_name']);
        }

        $isActive = (strtolower($row['active']) == 'yes') || $row['active'] == '1' || $row['active'] == 1 ? 1 : 0;
        $payload = [
            'business_id' => $this->businessId,
            'coa_id' => $chartOfAccount->id,
            'name' => trim($row['sub_account_name']),
            'gl_code' => trim($row['gl_code']),
            'accounting_code' => trim($row['accounting_code']),
            'is_master' => 1,
            'is_active' => $isActive,
        ];

        $subChartOfAccount = CoaSub::where('business_id', $this->businessId)
            ->where('name', trim($row['sub_account_name']))
            ->first();

        if (!empty($subChartOfAccount)) {
            $this->info('Sub chart of account already exists: ' . trim($row['sub_account_name']));
        } else {
            $this->warn('Creating new sub chart of account: ' . trim($row['sub_account_name']));
            $subChartOfAccount = CoaSub::create($payload);
            $this->info('Created new sub chart of account: ' . trim($row['sub_account_name']));
        }

        return $subChartOfAccount;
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
        // @format: 'ENTITY-ID_SITES-ID'
        $entitySiteIds = collect(explode(',', trim($row['sites'])))
            ->filter(function ($entitySiteId) {
                return !empty($entitySiteId);
            })->map(function ($entitySiteId) {
                return trim($entitySiteId);
            })->toArray();

        // Create coa has locations for entities that have sites
        foreach ($entitySiteIds as $enitySiteId) {
            $entityId = explode('_', $enitySiteId)[0] ?? null;
            $siteId = explode('_', $enitySiteId)[1] ?? null;

            if (empty($entityId) || empty($siteId)) {
                continue;
            }

            $entity = BusinessLocation::where('business_id', $chartOfAccount->business_id)
                ->where('alias', trim($entityId))
                ->first();

            if (empty($entity)) {
                throw new Exception('Entity not found: ' . trim($entityId));
            }

            // @note: BusinessEntities model is using business_locations_sites table
            $site = BusinessEntities::where('business_id', $chartOfAccount->business_id)
                ->where('business_sites_id', $entity->id)
                ->where('alias', trim($siteId))
                ->first();

            if (empty($site)) {
                throw new Exception('Site not found: ' .  trim($entityId) . '_' . trim($siteId));
            }

            $chartOfAccount->coaHasLocations()->updateOrCreate([
                'business_entities_id' => $entity->id,
                'entity_alias' => $entity->alias,
                'business_sites_id' => $site->id,
                'site_alias' => $site->alias,
            ]);
        }

        return $chartOfAccount;
    }

    /**
     * Store chart of account locations.
     *
     * @param  \Modules\Accounting\Entities\CoaSub  $subChartOfAccount
     * @param  array  $row
     * @return \Modules\Accounting\Entities\ChartOfAccount
     */
    private function _storeSubChartOfAccountLocations($subChartOfAccount, $row)
    {
        // @format: 'ENTITY-ID_SITES-ID'
        $entitySiteIds = collect(explode(',', trim($row['sites'])))
            ->filter(function ($entitySiteId) {
                return !empty($entitySiteId);
            })->map(function ($entitySiteId) {
                return trim($entitySiteId);
            })->toArray();

        // Create coa has locations for entities that have sites
        foreach ($entitySiteIds as $enitySiteId) {
            $entityId = explode('_', $enitySiteId)[0] ?? null;
            $siteId = explode('_', $enitySiteId)[1] ?? null;

            if (empty($entityId) || empty($siteId)) {
                continue;
            }

            $entity = BusinessLocation::where('business_id', $subChartOfAccount->business_id)
                ->where('alias', trim($entityId))
                ->first();

            if (empty($entity)) {
                throw new Exception('Entity not found: ' . trim($entityId));
            }

            // @note: BusinessEntities model is using business_locations_sites table
            $site = BusinessEntities::where('business_id', $subChartOfAccount->business_id)
                ->where('business_sites_id', $entity->id)
                ->where('alias', trim($siteId))
                ->first();

            if (empty($site)) {
                throw new Exception('Site not found: ' .  trim($entityId) . '_' . trim($siteId));
            }

            $subChartOfAccount->coaHasLocations()->updateOrCreate([
                'business_entities_id' => $entity->id,
                'entity_alias' => $entity->alias,
                'business_sites_id' => $site->id,
                'site_alias' => $site->alias,
                'coa_id' => $subChartOfAccount->coa_id,
                'coa_sub_id' => $subChartOfAccount->id,
            ]);
        }

        return $subChartOfAccount;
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
        $departmentNames = collect(explode(',', trim($row['departments'])))
            ->filter(function ($departmentName) {
                return !empty($departmentName);
            })->map(function ($departmentName) {
                return trim($departmentName);
            })->toArray();

        foreach ($departmentNames as $departmentName) {
            if (empty($departmentName)) {
                continue;
            }

            if (strtolower($departmentName) == 'all function') {
                $departmentIds = Category::where('business_id', $chartOfAccount->business_id)
                    ->where('category_type', 'hrm_department')
                    ->whereNotNull('short_code')
                    ->where('short_code', '!=', '')
                    ->pluck('id')
                    ->toArray();

                $chartOfAccount->coaDepartments()->attach($departmentIds);
            } else {
                $department = Category::where('business_id', $chartOfAccount->business_id)
                    ->where('category_type', 'hrm_department')
                    ->whereNotNull('short_code')
                    ->where('short_code', '!=', '')
                    ->where('name', trim($departmentName))
                    ->first();

                if (empty($department)) {
                    throw new Exception('Department not found: ' . trim($departmentName));
                }

                $chartOfAccount->coaDepartments()->attach($department->id);
            }
        }
    }

    /**
     * Store chart of account departments.
     *
     * @param  \Modules\Accounting\Entities\CoaSub  $subChartOfAccount
     * @param  array  $row
     * @return \Modules\Accounting\Entities\CoaSub
     */
    private function _storeSubChartOfAccountDepartments($subChartOfAccount, $row)
    {
        $departmentNames = collect(explode(',', trim($row['departments'])))
            ->filter(function ($departmentName) {
                return !empty($departmentName);
            })->map(function ($departmentName) {
                return trim($departmentName);
            })->toArray();

        foreach ($departmentNames as $departmentName) {
            if (empty($departmentName)) {
                continue;
            }

            if (strtolower($departmentName) == 'all function') {
                $departmentIds = Category::where('business_id', $subChartOfAccount->business_id)
                    ->where('category_type', 'hrm_department')
                    ->whereNotNull('short_code')
                    ->where('short_code', '!=', '')
                    ->pluck('id')
                    ->toArray();

                $subChartOfAccount->coaSubDepartments()->attach($departmentIds);
            } else {
                $department = Category::where('business_id', $subChartOfAccount->business_id)
                    ->where('name', trim($departmentName))
                    ->first();

                if (empty($department)) {
                    throw new Exception('Department not found: ' . trim($departmentName));
                }

                $subChartOfAccount->coaSubDepartments()->attach($department->id, [
                    'coa_id' => $subChartOfAccount->coa_id,
                ]);
            }
        }
    }
}
