<?php

namespace App\Console\Commands\Accounting;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\AccountDetailType;
use Modules\Accounting\Entities\AccountSubtype;
use Modules\Accounting\Entities\AccountType;
use Spatie\SimpleExcel\SimpleExcelReader;

class SeedAccountSubtypesAndDetailTypes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'accounting:seed-account-subtypes-and-detail-types {--clear} {--business_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed list of Account subtypes and Detail types based on the given csv file.';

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
        $filePath = base_path('resources/data/accounting/qlok_account_subtypes_and_detail_types_20241002.csv');
        $clearData = $this->option('clear');

        $this->accountTypes = AccountType::getTypes();
        $this->businessId = $this->option('business_id') ?? 1;

        try {
            DB::beginTransaction();

            if ($clearData) {
                AccountSubtype::where('business_id', $this->businessId)->delete();
                AccountDetailType::where('business_id', $this->businessId)->delete();
            }

            SimpleExcelReader::create($filePath)
                ->trimHeaderRow()
                ->headersToSnakeCase()
                ->getRows()
                ->each(function (array $row) {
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

                    // If the sub parent account is not filled, it should store the parent account (account subtype)
                    // Otherwise, it should store the sub parent account (account detail type)
                    if (empty($row['sub_parent_account'])) {
                        $this->warn('Creating new account subtypes');

                        AccountSubtype::create([
                            'business_id' => $this->businessId,
                            'account_type' => $accountType->id,
                            'name' => $row['parent_account'],
                            'accounting_code' => $row['accounting_code'],
                            'active' => $isActive,
                        ]);

                        $this->info('Created new account subtypes');
                    } else {
                        $this->warn('Creating new account detail types');

                        $accountSubtype = AccountSubtype::where('business_id', $this->businessId)
                            ->where('account_type', $accountType->id)
                            ->where('name', $row['parent_account'])
                            ->first();

                        if (empty($accountSubtype)) {
                            throw new Exception('Parent account found: ' . $row['parent_account'] . ' for sub parent ' . $row['sub_parent_account']);
                        }

                        AccountDetailType::create([
                            'business_id' => $this->businessId,
                            'account_subtype_id' => $accountSubtype->id,
                            'name' => $row['sub_parent_account'],
                            'accounting_code' => $row['accounting_code'],
                            'active' => $isActive,
                        ]);

                        $this->info('Created new account detail types');
                    }
                });
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage() . " (on script line: " . $e->getLine() . ")");
        }
    }
}
