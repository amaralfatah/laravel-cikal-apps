<?php

namespace Database\Seeders;

use App\BusinessLocation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\AccountDetailType;
use Modules\Accounting\Entities\AccountSubtype;
use Modules\Accounting\Entities\AccountType;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaHasLocation;
use function Aws\map;

class ChartOfAccountSeeder extends Seeder
{
    public $businessId = 1;

    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function getOrCreateAccountSubType($item)
    {
        if (blank($item['account_subtype_id'])) {
            return null;
        }
        return AccountSubtype::where('name', $item['account_subtype_id'])->firstOrCreate([
            'name' => $item['account_subtype_id'],
            'active' => 1,
            'account_type' => $item['account_type'],
            'business_id' => $this->businessId
        ]);
    }

    public function getOrCreateAccountDetailype($item, $accountSubTypeId)
    {
        if(blank($item['detail_type_id']) || blank($accountSubTypeId)) {
            return null;
        }
        return AccountDetailType::where('name', $item['detail_type_id'])->where('account_subtype_id', $accountSubTypeId)->firstOrCreate([
            'name' => $item['detail_type_id'],
            'active' => 1,
            'account_subtype_id' => $accountSubTypeId,
            'business_id' => $this->businessId
        ]);
    }

    public function run()
    {
        try {
            DB::beginTransaction();
            $data = $this->getData();
            ChartOfAccount::whereNotNull('id')->delete();
            AccountDetailType::whereNotNull('id')->delete();
            AccountSubtype::whereNotNull('id')->delete();
            CoaHasLocation::whereNotNull('id')->delete();
            $index = 1;
            foreach ($data as $item) {
                $accountSubTYpe = $this->getOrCreateAccountSubType($item);

                $detailType = $this->getOrCreateAccountDetailype($item, $accountSubTYpe->id ?? null);

                $coa = ChartOfAccount::query()->create(
                    [
                        'name' => $item['name'],
                        'account_type' => $item['account_type'],
                        'parent_id' => null,
                        'gl_code' => $item['gl_code'],
                        'account_subtype_id' => $accountSubTYpe ? $accountSubTYpe->id : null,
                        'detail_type_id' => $detailType ? $detailType->id : null,
                        'business_id' => $this->businessId,
                        'depreciation_period' => $item['depreciation_period'],
                        'accounting_code' => $item['accounting_code'],
                        'group'=> $item['group'],
                        'currency_id' => 54,
                        'active' => 1
                    ]
                );

                if (!blank($item['coa_business_locations'])) {
                    foreach ($item['coa_business_locations'] as $location) {
                        CoaHasLocation::create(collect($location)->put('coa_id', $coa->id)->toArray());
                    }
                }
                $index = $index + 1;
            }
            DB::commit();
        }catch (\Exception $e) {
            DB::rollBack();

            dd($data[$index], $index,$e->getMessage());
        }

//        dd(collect($data)
////            ->pluck('detail_type_id')
////            ->pluck('account_subtype_id')
//            ->pluck('account_type')
//            ->unique()
//            ->values()
//            ->toArray()
//        );
//        dd(collect($data)
////            ->where('coa_business_locations', '!=', null)
////            ->where('accounting_code', '31-12-13-00')
//            ->where('account_type', 'other_incomes')
//            ->values()->toArray());
    }

    public function getData()
    {
        $data = [
            [
                "gl_code" => "50-10-00-00",
                "name" => "Enrollment Fee",
                "account_type" => "Revenue",
                "parent" => "Enrollment Fee",
                "acc_code" => "50-10-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-11-00-00",
                "name" => "Enrollment Pre Reception",
                "account_type" => "Revenue",
                "parent" => "Enrollment Fee",
                "acc_code" => "50-11-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-12-00-00",
                "name" => "Enrollment Reception",
                "account_type" => "Revenue",
                "parent" => "Enrollment Fee",
                "acc_code" => "50-12-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-13-00-00",
                "name" => "Enrollment Primary",
                "account_type" => "Revenue",
                "parent" => "Enrollment Fee",
                "acc_code" => "50-13-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-14-00-00",
                "name" => "Enrollment Middle School",
                "account_type" => "Revenue",
                "parent" => "Enrollment Fee",
                "acc_code" => "50-14-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-15-00-00",
                "name" => "Enrollment High School",
                "account_type" => "Revenue",
                "parent" => "Enrollment Fee",
                "acc_code" => "50-15-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-20-00-00",
                "name" => "Tuition Fee",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "acc_code" => "50-20-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-21-00-00",
                "name" => "Tuition Daycare",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "acc_code" => "50-21-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-22-00-00",
                "name" => "Tuition Pre - Reception",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "acc_code" => "50-22-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-22-01-00",
                "name" => "Tuition BB",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Pre - Reception",
                "acc_code" => "50-22-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-22-02-00",
                "name" => "Tuition AA",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Pre - Reception",
                "acc_code" => "50-22-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-22-03-00",
                "name" => "Tuition KK",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Pre - Reception",
                "acc_code" => "50-22-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-22-04-00",
                "name" => "Tuition PK",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Pre - Reception",
                "acc_code" => "50-22-04-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-23-00-00",
                "name" => "Tuition - Reception",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "acc_code" => "50-23-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-23-01-00",
                "name" => "Tuition - RJ",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition - Reception",
                "acc_code" => "50-23-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-23-02-00",
                "name" => "Tuition - RS",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition - Reception",
                "acc_code" => "50-23-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-24-00-00",
                "name" => "Tuition Primary",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "acc_code" => "50-24-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-24-01-00",
                "name" => "Tuition Y1",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Primary",
                "acc_code" => "50-24-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-24-02-00",
                "name" => "Tuition Y2",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Primary",
                "acc_code" => "50-24-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-24-03-00",
                "name" => "Tuition Y3",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Primary",
                "acc_code" => "50-24-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-24-04-00",
                "name" => "Tuition Y4",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Primary",
                "acc_code" => "50-24-04-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-24-05-00",
                "name" => "Tuition Y5",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Primary",
                "acc_code" => "50-24-05-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-24-06-00",
                "name" => "Tuition Y6",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Primary",
                "acc_code" => "50-24-06-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-25-00-00",
                "name" => "Tuition Middle School",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "acc_code" => "50-25-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-25-01-00",
                "name" => "Tuition Y7",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Middle School",
                "acc_code" => "50-25-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-25-02-00",
                "name" => "Tuition Y8",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Middle School",
                "acc_code" => "50-25-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-25-03-00",
                "name" => "Tuition Y9",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Middle School",
                "acc_code" => "50-25-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-26-00-00",
                "name" => "Tuition High School",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "acc_code" => "50-26-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-26-01-00",
                "name" => "Tuition Y10",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition High School",
                "acc_code" => "50-26-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-26-02-00",
                "name" => "Tuition Y11",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition High School",
                "acc_code" => "50-26-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-26-03-00",
                "name" => "Tuition Y12",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition High School",
                "acc_code" => "50-26-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-00-00",
                "name" => "Tuition PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "acc_code" => "50-27-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-10-00",
                "name" => "Tuition Daycare PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-10-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-20-00",
                "name" => "Tuition Pre - Reception PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-20-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-21-00",
                "name" => "Tuition BB PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-21-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-22-00",
                "name" => "Tuition AA PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-22-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-23-00",
                "name" => "Tuition KK PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-23-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-24-00",
                "name" => "Tuition PK PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-24-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-30-00",
                "name" => "Tuition - Reception PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-30-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-31-00",
                "name" => "Tuition - RJ PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-31-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-32-00",
                "name" => "Tuition - RS PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-32-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-40-00",
                "name" => "Tuition Primary PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-40-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-41-00",
                "name" => "Tuition Y1 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-41-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-42-00",
                "name" => "Tuition Y2 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-42-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-43-00",
                "name" => "Tuition Y3 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-43-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-44-00",
                "name" => "Tuition Y4 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-44-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-45-00",
                "name" => "Tuition Y5 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-45-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-46-00",
                "name" => "Tuition Y6 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-46-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-50-00",
                "name" => "Tuition Middle School PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-50-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-51-00",
                "name" => "Tuition Y7 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-51-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-52-00",
                "name" => "Tuition Y8 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-52-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-53-00",
                "name" => "Tuition Y9 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-53-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-60-00",
                "name" => "Tuition High School PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-60-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-61-00",
                "name" => "Tuition Y10 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-61-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-62-00",
                "name" => "Tuition Y11 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-62-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-27-63-00",
                "name" => "Tuition Y12 PIC",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition PIC",
                "acc_code" => "50-27-63-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-99-00-00",
                "name" => "Tuition Others",
                "account_type" => "Revenue",
                "parent" => "Tuition Fee",
                "sub_parent" => "Tuition Others",
                "acc_code" => "50-99-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-30-00-00",
                "name" => "Annual Fee",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "acc_code" => "50-30-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-31-00-00",
                "name" => "Annual Fee Pre - Reception",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "acc_code" => "50-31-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-31-01-00",
                "name" => "Annual Fee BB",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Pre - Reception",
                "acc_code" => "50-31-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-31-02-00",
                "name" => "Annual Fee AA",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Pre - Reception",
                "acc_code" => "50-31-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-31-03-00",
                "name" => "Annual Fee KK",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Pre - Reception",
                "acc_code" => "50-31-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-31-04-00",
                "name" => "Annual Fee PK",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Pre - Reception",
                "acc_code" => "50-31-04-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-32-00-00",
                "name" => "Annual Fee Reception",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "acc_code" => "50-32-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-32-01-00",
                "name" => "Annual Fee - RJ",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Reception",
                "acc_code" => "50-32-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-32-02-00",
                "name" => "Annual Fee - RS",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Reception",
                "acc_code" => "50-32-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-33-00-00",
                "name" => "Annual Fee Primary",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "acc_code" => "50-33-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-33-01-00",
                "name" => "Annual Fee Y1",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Primary",
                "acc_code" => "50-33-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-33-02-00",
                "name" => "Annual Fee Y2",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Primary",
                "acc_code" => "50-33-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-33-03-00",
                "name" => "Annual Fee Y3",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Primary",
                "acc_code" => "50-33-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-33-04-00",
                "name" => "Annual Fee Y4",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Primary",
                "acc_code" => "50-33-04-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-33-05-00",
                "name" => "Annual Fee Y5",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Primary",
                "acc_code" => "50-33-05-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-33-06-00",
                "name" => "Annual Fee Y6",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Primary",
                "acc_code" => "50-33-06-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-34-00-00",
                "name" => "Annual Fee Middle School",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "acc_code" => "50-34-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-34-01-00",
                "name" => "Annual Fee Y7",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Middle School",
                "acc_code" => "50-34-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-34-02-00",
                "name" => "Annual Fee Y8",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Middle School",
                "acc_code" => "50-34-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-34-03-00",
                "name" => "Annual Fee Y9",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee Middle School",
                "acc_code" => "50-34-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-35-00-00",
                "name" => "Annual Fee High School",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "acc_code" => "50-35-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-35-01-00",
                "name" => "Annual Fee Y10",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee High School",
                "acc_code" => "50-35-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-35-02-00",
                "name" => "Annual Fee Y11",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee High School",
                "acc_code" => "50-35-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-35-03-00",
                "name" => "Annual Fee Y12",
                "account_type" => "Revenue",
                "parent" => "Annual Fee",
                "sub_parent" => "Annual Fee High School",
                "acc_code" => "50-35-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-40-00-00",
                "name" => "Revenue - Discount",
                "account_type" => "Revenue",
                "parent" => "Revenue - Discount",
                "acc_code" => "50-40-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-41-00-00",
                "name" => "Revenue - Discounts CTM",
                "account_type" => "Revenue",
                "parent" => "Revenue - Discount",
                "acc_code" => "50-41-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-42-00-00",
                "name" => "Revenue - Discounts Siblings",
                "account_type" => "Revenue",
                "parent" => "Revenue - Discount",
                "acc_code" => "50-42-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-43-00-00",
                "name" => "Revenue - Discounts Marketing",
                "account_type" => "Revenue",
                "parent" => "Revenue - Discount",
                "acc_code" => "50-43-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-44-00-00",
                "name" => "Revenue - Discounts Annual Tuition Fee",
                "account_type" => "Revenue",
                "parent" => "Revenue - Discount",
                "acc_code" => "50-44-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-45-00-00",
                "name" => "Revenue - Discounts Others",
                "account_type" => "Revenue",
                "parent" => "Revenue - Discount",
                "acc_code" => "50-45-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-50-00-00",
                "name" => "Revenue - PT",
                "account_type" => "Revenue",
                "parent" => "Revenue - PT",
                "acc_code" => "50-50-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-51-00-00",
                "name" => "Revenue - PAUD",
                "account_type" => "Revenue",
                "parent" => "Revenue - PT",
                "acc_code" => "50-51-00-00",
                "entitas" => "PT-SC",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-52-00-00",
                "name" => "Revenue - Management Fee",
                "account_type" => "Revenue",
                "parent" => "Revenue - PT",
                "acc_code" => "50-52-00-00",
                "entitas" => "PT-SC, PT-CA, PT-CES",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-53-00-00",
                "name" => "Revenue - Rental Fee",
                "account_type" => "Revenue",
                "parent" => "Revenue - PT",
                "acc_code" => "50-53-00-00",
                "entitas" => "PT-SC, PT-CA, PT-CES",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-54-00-00",
                "name" => "Revenue - Profit sharing",
                "account_type" => "Revenue",
                "parent" => "Revenue - PT",
                "acc_code" => "50-54-00-00",
                "entitas" => "PT-SC, PT-CA, PT-CES",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-55-00-00",
                "name" => "Revenue - Program Prakerja",
                "account_type" => "Revenue",
                "parent" => "Revenue - PT",
                "acc_code" => "50-55-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-56-00-00",
                "name" => "Revenue - Daycare & Pop Up",
                "account_type" => "Revenue",
                "parent" => "Revenue - PT",
                "acc_code" => "50-56-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-57-00-00",
                "name" => "Revenue - Others",
                "account_type" => "Revenue",
                "parent" => "Revenue - PT",
                "acc_code" => "50-57-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-60-00-00",
                "name" => "Other Academic Revenue",
                "account_type" => "Revenue",
                "parent" => "Other Academic Revenue",
                "acc_code" => "50-60-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-61-00-00",
                "name" => "Other Academic Revenue - Sales of Merchandise & Uniform",
                "account_type" => "Revenue",
                "parent" => "Other Academic Revenue",
                "acc_code" => "50-61-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-62-00-00",
                "name" => "Other Academic Revenue - Late Charges",
                "account_type" => "Revenue",
                "parent" => "Other Academic Revenue",
                "acc_code" => "50-62-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-63-00-00",
                "name" => "Other Academic Revenue - Fieldtrips",
                "account_type" => "Revenue",
                "parent" => "Other Academic Revenue",
                "acc_code" => "50-63-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-64-00-00",
                "name" => "Other Academic Revenue - Psikotest",
                "account_type" => "Revenue",
                "parent" => "Other Academic Revenue",
                "acc_code" => "50-64-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-65-00-00",
                "name" => "Other Academic Revenue - Events",
                "account_type" => "Revenue",
                "parent" => "Other Academic Revenue",
                "acc_code" => "50-65-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-66-00-00",
                "name" => "Other Academic Revenue - Student Development",
                "account_type" => "Revenue",
                "parent" => "Other Academic Revenue",
                "acc_code" => "50-66-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-67-00-00",
                "name" => "Other Academic Revenue - Others",
                "account_type" => "Revenue",
                "parent" => "Other Academic Revenue",
                "acc_code" => "50-67-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-70-00-00",
                "name" => "Other Revenue",
                "account_type" => "Other Income",
                "parent" => "Other Revenue",
                "acc_code" => "50-70-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-71-00-00",
                "name" => "Other Revenue - Interest income",
                "account_type" => "Other Income",
                "parent" => "Other Revenue",
                "acc_code" => "50-71-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-72-00-00",
                "name" => "Other Revenue - Merchant Fee",
                "account_type" => "Other Income",
                "parent" => "Other Revenue",
                "acc_code" => "50-72-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-73-00-00",
                "name" => "Other Revenue - Donation",
                "account_type" => "Other Income",
                "parent" => "Other Revenue",
                "acc_code" => "50-73-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-74-00-00",
                "name" => "Other Revenue - Gain/Loss Forex nett",
                "account_type" => "Other Income",
                "parent" => "Other Revenue",
                "acc_code" => "50-74-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "50-75-00-00",
                "name" => "Other Revenue - Others",
                "account_type" => "Other Income",
                "parent" => "Other Revenue",
                "acc_code" => "50-75-00-00",
                "group" => "P & L"
            ],
            [
                "name" => "Cost of Revenue",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-01-00",
                "name" => "Program Supplies",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-02-00",
                "name" => "Program Events",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-03-00",
                "name" => "Class Performance",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-04-00",
                "name" => "Student Activities",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-04-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-05-00",
                "name" => "Field Trip Program Expenses (Local)",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-05-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-06-00",
                "name" => "Field Trip Program Expenses (Overnight Stay)",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-06-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-07-00",
                "name" => "Club Unit Supplies",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-07-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-08-00",
                "name" => "Club 3rd Party Expenses",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-08-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-09-00",
                "name" => "Media Resources Center",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-09-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-10-00",
                "name" => "Meals for Students",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-10-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-11-00",
                "name" => "Training for Academic",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-11-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-12-00",
                "name" => "Academic Travelling Expenses",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-12-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-13-00",
                "name" => "Content Creator",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-13-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-14-00",
                "name" => "Academic Research",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-14-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-15-00",
                "name" => "Academic Meeting",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-15-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-16-00",
                "name" => "Knowldedge Management System Expenses",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-16-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-17-00",
                "name" => "Classroom Decoration",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-17-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-18-00",
                "name" => "Classroom Supplies",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-18-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-19-00",
                "name" => "Allocated Teachers Cost",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-19-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-20-00",
                "name" => "Medical for Students",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-20-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-21-00",
                "name" => "School Ops License",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-21-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-22-00",
                "name" => "Other Academic Expenses",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-22-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-23-00",
                "name" => "Parents Mandatory Workshops",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-23-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-24-00",
                "name" => "School Ops Events",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-24-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-25-00",
                "name" => "Merchandise & Uniform",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-25-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-26-00",
                "name" => "Management Fee",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-26-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-27-00",
                "name" => "School Ops Rental Fee",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-27-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-28-00",
                "name" => "Membership Kit Expenses",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-28-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-29-00",
                "name" => "Salary",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-29-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-30-00",
                "name" => "THR",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-30-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-31-00",
                "name" => "Overtime Allowances",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-31-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-32-00",
                "name" => "Attendance Allowances",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-32-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-33-00",
                "name" => "Professional Allowances",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-33-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-34-00",
                "name" => "Other Allowances",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-34-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-35-00",
                "name" => "BPJS",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-35-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-36-00",
                "name" => "Health Insurance",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-36-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-37-00",
                "name" => "Meals for Staff",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-37-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-38-00",
                "name" => "Provisions for Severance Expenses",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-38-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-39-00",
                "name" => "Severance Fee",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-39-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-40-00",
                "name" => "Incentive",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-40-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-41-00",
                "name" => "Recruitment Expenses",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-41-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-42-00",
                "name" => "Medical for Staff",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-42-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-43-00",
                "name" => "Staff Uniform",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-43-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-44-00",
                "name" => "School Social Responsibilities",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-44-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-45-00",
                "name" => "Expatriate License",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-45-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-46-00",
                "name" => "Other Employee Benefit",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-46-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-47-00",
                "name" => "Depreciation - Building",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-47-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-48-00",
                "name" => "Depreciation - Group I",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-48-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-49-00",
                "name" => "Depreciation - Group II",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-49-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-50-00",
                "name" => "Depreciation - Vehicle",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-50-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-51-00",
                "name" => "Amortisation - Goodwill Group I",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-51-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "60-10-52-00",
                "name" => "Amortisation - Goodwill Group II",
                "account_type" => "Cost of Revenue",
                "parent" => "Cost of Revenue",
                "acc_code" => "60-10-52-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-10-00-00",
                "name" => "Marketing Expenses",
                "account_type" => "Expenses",
                "parent" => "    ",
                "acc_code" => "70-10-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-10-01-00",
                "name" => "Marketing Event",
                "account_type" => "Expenses",
                "parent" => "Marketing Expenses",
                "acc_code" => "70-10-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-10-02-00",
                "name" => "Marketing Promotion Material",
                "account_type" => "Expenses",
                "parent" => "Marketing Expenses",
                "acc_code" => "70-10-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-10-03-00",
                "name" => "Advertising",
                "account_type" => "Expenses",
                "parent" => "Marketing Expenses",
                "acc_code" => "70-10-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-10-04-00",
                "name" => "Documentation",
                "account_type" => "Expenses",
                "parent" => "Marketing Expenses",
                "acc_code" => "70-10-04-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-10-05-00",
                "name" => "Market Research",
                "account_type" => "Expenses",
                "parent" => "Marketing Expenses",
                "acc_code" => "70-10-05-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-10-06-00",
                "name" => "Networking & Media Relation",
                "account_type" => "Expenses",
                "parent" => "Marketing Expenses",
                "acc_code" => "70-10-06-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-00-00",
                "name" => "General & Administration Expenses",
                "account_type" => "Expenses",
                "acc_code" => "70-20-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-01-00",
                "name" => "Office Supplies",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-02-00",
                "name" => "Printing & Fotocopy",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-03-00",
                "name" => "Housekeeping Expenses",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-04-00",
                "name" => "Repairs & Maintenance",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-04-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-05-00",
                "name" => "Building/Land Rent",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-05-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-06-00",
                "name" => "Equipment Rent",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-06-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-07-00",
                "name" => "Vehicle Rent",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-07-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-08-00",
                "name" => "Intersite Class Rent",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-08-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-09-00",
                "name" => "Courier",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-09-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-10-00",
                "name" => "Security Services",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-10-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-11-00",
                "name" => "Cleaning Services",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-11-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-12-00",
                "name" => "Consultant Services Fee",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-12-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-13-00",
                "name" => "Construction Services Fee",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-13-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-14-00",
                "name" => "Broker Fee",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-14-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-15-00",
                "name" => "Professional Services Fee",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-15-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-16-00",
                "name" => "Document Storage",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-16-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-17-00",
                "name" => "Other 3rd Party Expenses",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-17-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-18-00",
                "name" => "Electricity",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-18-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-19-00",
                "name" => "Telephone",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-19-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-20-00",
                "name" => "Water",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-20-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-21-00",
                "name" => "Insurance (Building)",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-21-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-22-00",
                "name" => "Insurance (Vehicle)",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-22-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-23-00",
                "name" => "Transportation Expenses",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-23-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-24-00",
                "name" => "License & Retribution",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-24-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-25-00",
                "name" => "UKS",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-25-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-26-00",
                "name" => "Internet Connection",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-26-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-27-00",
                "name" => "IT Supplies",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-27-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-28-00",
                "name" => "IT License",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-28-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-29-00",
                "name" => "Legal Fee",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-29-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-30-00",
                "name" => "Meeting Expenses",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-30-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-31-00",
                "name" => "Training Expenses",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-31-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-32-00",
                "name" => "Travelling Expenses",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-32-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "70-20-33-00",
                "name" => "Outbound",
                "account_type" => "Expenses",
                "parent" => "General & Administration Expenses",
                "acc_code" => "70-20-33-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-10-00-00",
                "name" => "Profit (Loss) from Subsidiaries",
                "account_type" => "Other Income",
                "acc_code" => "80-10-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-20-00-00",
                "name" => "Tax Expenses",
                "account_type" => "Other Expenses",
                "acc_code" => "80-20-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-20-01-00",
                "name" => "PBB",
                "account_type" => "Other Expenses",
                "parent" => "Tax Expenses",
                "acc_code" => "80-20-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-20-02-00",
                "name" => "PPh Badan Expenses",
                "account_type" => "Other Expenses",
                "parent" => "Tax Expenses",
                "acc_code" => "80-20-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-20-03-00",
                "name" => "PPh Pasal 21 Expenses",
                "account_type" => "Other Expenses",
                "parent" => "Tax Expenses",
                "acc_code" => "80-20-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-20-04-00",
                "name" => "PPh Pasal 23 Expenses",
                "account_type" => "Other Expenses",
                "parent" => "Tax Expenses",
                "acc_code" => "80-20-04-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-20-05-00",
                "name" => "PPh Pasal 4 Ayat 2 Expenses",
                "account_type" => "Other Expenses",
                "parent" => "Tax Expenses",
                "acc_code" => "80-20-05-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-20-06-00",
                "name" => "PPN Expenses",
                "account_type" => "Other Expenses",
                "parent" => "Tax Expenses",
                "acc_code" => "80-20-06-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-20-99-00",
                "name" => "Other Tax Expenses",
                "account_type" => "Other Expenses",
                "parent" => "Tax Expenses",
                "acc_code" => "80-20-99-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-30-00-00",
                "name" => "Finance Charges",
                "account_type" => "Other Expenses",
                "acc_code" => "80-30-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-30-01-00",
                "name" => "Bank Charges",
                "account_type" => "Other Expenses",
                "parent" => "Finance Charges",
                "acc_code" => "80-30-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-30-02-00",
                "name" => "Administration Cost",
                "account_type" => "Other Expenses",
                "parent" => "Finance Charges",
                "acc_code" => "80-30-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-30-03-00",
                "name" => "Bank Loan Interest Cost",
                "account_type" => "Other Expenses",
                "parent" => "Finance Charges",
                "acc_code" => "80-30-03-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-30-04-00",
                "name" => "Shareholder Loan Interest Cost",
                "account_type" => "Other Expenses",
                "parent" => "Finance Charges",
                "acc_code" => "80-30-04-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-30-05-00",
                "name" => "Bank Merchant Cost",
                "account_type" => "Other Expenses",
                "parent" => "Finance Charges",
                "acc_code" => "80-30-05-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-30-99-00",
                "name" => "Other Finance Charges",
                "account_type" => "Other Expenses",
                "parent" => "Finance Charges",
                "acc_code" => "80-30-99-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-90-00-00",
                "name" => "Other Expenses",
                "account_type" => "Other Expenses",
                "acc_code" => "80-90-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-90-01-00",
                "name" => "Bad Debt Expenses",
                "account_type" => "Other Expenses",
                "parent" => "Other Expenses",
                "acc_code" => "80-90-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-90-99-00",
                "name" => "Other Expenses",
                "account_type" => "Other Expenses",
                "parent" => "Other Expenses",
                "acc_code" => "80-90-99-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-50-00-00",
                "name" => "Corporate Income Tax",
                "account_type" => "Other Expenses",
                "acc_code" => "80-50-00-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-40-01-00",
                "name" => "Current - Final Tax",
                "account_type" => "Other Expenses",
                "parent" => "Corporate Income Tax",
                "acc_code" => "80-40-01-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "80-40-02-00",
                "name" => "Current - Non Final Tax",
                "account_type" => "Other Expenses",
                "parent" => "Corporate Income Tax",
                "acc_code" => "80-40-02-00",
                "group" => "P & L"
            ],
            [
                "gl_code" => "11-10-10-00",
                "name" => "Cash on hand",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "acc_code" => "11-11-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-01",
                "name" => "Cash on hand - PT Sekolah Cikal - FTA",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-01-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-02",
                "name" => "Cash on hand - PT Sekolah Cikal - GA",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-02-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-03",
                "name" => "Cash on hand - YCK Lebak Bulus - Sekolah",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-03-00",
                "entitas" => "YCK",
                "site" => "SC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-04",
                "name" => "Cash on hand - YCK Lebak Bulus - RMC",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-04-00",
                "entitas" => "YCK",
                "site" => "RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-05",
                "name" => "Cash on hand - YCK Serpong - Sekolah",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-05-00",
                "entitas" => "YCK",
                "site" => "SC-SER",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-06",
                "name" => "Cash on hand - YCK Serpong - RMC",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-06-00",
                "entitas" => "YCK",
                "site" => "RMC-SER",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-07",
                "name" => "Cash on hand - PT Rumah Main Cikal",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-07-00",
                "entitas" => "PT-RMC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-08",
                "name" => "Cash on hand - KSO Bandung - RMC",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-08-00",
                "entitas" => "KSO",
                "site" => "RMC-BDG",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-09",
                "name" => "Cash on hand - KSO Bandung - Sekolah",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-09-00",
                "entitas" => "KSO",
                "site" => "SC-BDG",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-10",
                "name" => "Cash on hand - PT Cikal Edukasi Surabaya",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-10-00",
                "entitas" => "PT-CES",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-11",
                "name" => "Cash on hand - YCK Surabaya - Sekolah & RMC",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-11-00",
                "entitas" => "YCK",
                "site" => "SC-SBY, RMC-SBY",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-12",
                "name" => "Cash on hand - PT Cikal Amri",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-12-00",
                "entitas" => "PT-CA",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-10-13",
                "name" => "Cash on hand - YCK Setu - Sekolah",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Cash on hand",
                "acc_code" => "11-11-13-00",
                "entitas" => "YCK",
                "site" => "SC-SETU",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-20-00",
                "name" => "Bank",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "acc_code" => "11-12-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-21-00",
                "name" => "Bank - BCA",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-21-01",
                "name" => "Bank - BCA - PT Sekolah Cikal - 2863011230",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-01-01",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-21-02",
                "name" => "Bank - BCA - YCK Lebak Bulus - 2863038260",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-01-02",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-21-03",
                "name" => "Bank - BCA - YCK Lebak Bulus - 2863038693",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-01-03",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-21-04",
                "name" => "Bank - BCA - YCK Serpong- 2863038634",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-01-04",
                "entitas" => "YCK",
                "site" => "SC-SER, RMC-SER",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-21-05",
                "name" => "Bank - BCA - KSO Sekolah Cikal Bandung - 2863020948",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-01-05",
                "entitas" => "KSO",
                "site" => "SC-BDG",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-21-06",
                "name" => "Bank - BCA - YCK Surabaya - 8620907333",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-01-06",
                "entitas" => "YCK",
                "site" => "SC-SBY, RMC-SBY",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-21-07",
                "name" => "Bank - BCA - PT Cikal Edukasi Surabaya - 8290989222",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-01-07",
                "entitas" => "PT-CES",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-21-08",
                "name" => "Bank - BCA - PT Cikal Amri - 8040 4361698040",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-01-08",
                "entitas" => "PT-CA",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-00",
                "name" => "Bank - Mandiri",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-01",
                "name" => "Bank - Mandiri - PT Sekolah Cikal - 1260004698964",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-01",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-02",
                "name" => "Bank - Mandiri - PT Sekolah Cikal - 1270095599559",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-02",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-03",
                "name" => "Bank - Mandiri - YCK Lebak Bulus - 1260006941867",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-03",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-04",
                "name" => "Bank - Mandiri - YCK Lebak Bulus - 1260007226763",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-04",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-05",
                "name" => "Bank - Mandiri - YCK Serpong - 1260006941875",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-05",
                "entitas" => "YCK",
                "site" => "SC-SER, RMC-SER",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-06",
                "name" => "Bank - Mandiri - PT Rumah Main Cikal - 12600111009997",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-06",
                "entitas" => "PT-RMC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-07",
                "name" => "Bank - Mandiri - PT Rumah Main Cikal - 260076779999",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-07",
                "entitas" => "PT-RMC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-08",
                "name" => "Bank - Mandiri - KSO Sekolah Cikal  Bandung - 1260011179990",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-08",
                "entitas" => "KSO",
                "site" => "SC-BDG",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-09",
                "name" => "Bank - Mandiri - PT Cikal Amri  - 1260006140197",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-09",
                "entitas" => "PT-CA",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-10",
                "name" => "Bank - Mandiri - YCK Setu - 000 1069 029",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-10",
                "entitas" => "YCK",
                "site" => "SC-SETU",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-11",
                "name" => "Bank - Mandiri - YCK Surabaya - 1420017000778",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-11",
                "entitas" => "YCK",
                "site" => "SC-SBY, RMC-SBY",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-22-12",
                "name" => "Bank - Mandiri - PT Cikal Edukasi Surabaya  - 1260011013215",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-02-12",
                "entitas" => "PT-CES",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-23-00",
                "name" => "Bank - BSI",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-23-01",
                "name" => "Bank - BSI - PT Rumah Main Cikal - 7773335545",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-03-01",
                "entitas" => "PT-RMC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-23-02",
                "name" => "Bank - BSI - PT Rumah Main Cikal - 7095146494",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-03-02",
                "entitas" => "PT-RMC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-24-00",
                "name" => "Bank - KBBS",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-24-01",
                "name" => "Bank - KBBS - PT Sekolah Cikal - 8800218013",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-04-01",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-24-02",
                "name" => "Bank - KBBS - YCK Lebak Bulus - 8800291012",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-04-02",
                "entitas" => "YCK",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-00",
                "name" => "Bank - CIMBS",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-01",
                "name" => "Bank - CIMBS - PT Sekolah Cikal - 860009097100 (Payroll)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-01",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-02",
                "name" => "Bank - CIMBS - YCK Lebak Bulus - 860002331940 (USD 5007)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-02",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-03",
                "name" => "Bank - CIMBS - YCK Lebak Bulus - 860002036800 (8004)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-03",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-04",
                "name" => "Bank - CIMBS - YCK Lebak Bulus - 860004859600",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-04",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-05",
                "name" => "Bank - CIMBS - YCK Lebak Bulus - 860009096900 (Payroll)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-05",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-06",
                "name" => "Bank - CIMBS - YCK Lebak Bulus -  860002135300 (7003)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-06",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-07",
                "name" => "Bank - CIMBS - YCK Serpong -  860002054400 (9000)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-07",
                "entitas" => "YCK",
                "site" => "SC-SER, RMC-SER",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-08",
                "name" => "Bank - CIMBS - YCK Serpong - 860002308800 (8008)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-08",
                "entitas" => "YCK",
                "site" => "SC-SER, RMC-SER",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-09",
                "name" => "Bank - CIMBS - PT Rumah Main Cikal - 860004309600",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-09",
                "entitas" => "PT-RMC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-10",
                "name" => "Bank - CIMBS - KSO Sekolah Cikal Bandung - 860005565500",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-10",
                "entitas" => "KSO",
                "site" => "SC-BDG",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-11",
                "name" => "Bank - CIMBS - YCK Setu - 86 000 4392 700",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-11",
                "entitas" => "YCK",
                "site" => "SC-SETU",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-12",
                "name" => "Bank - CIMBS - PT Cikal Amri  - 860002041300",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-12",
                "entitas" => "PT-CA",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-13",
                "name" => "Bank - CIMBS - PT Cikal Edukasi Surabaya - 5250100172006",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-13",
                "entitas" => "PT-CES",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-14",
                "name" => "Bank - CIMBS - PT Cikal Edukasi Surabaya - 860011621300",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-14",
                "entitas" => "PT-CES",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-15",
                "name" => "Bank - CIMBS - YCK Surabaya - 5250100199008",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-15",
                "entitas" => "YCK",
                "site" => "SC-SBY, RMC-SBY",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-25-16",
                "name" => "Bank - CIMBS - YCK Surabaya - 860011850000 (Payroll)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-05-16",
                "entitas" => "YCK",
                "site" => "SC-SBY, RMC-SBY",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-26-00",
                "name" => "Bank - BJBS",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-06-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-26-01",
                "name" => "Bank - BJBS - PT Sekolah Cikal - 0070102100051 (OA)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-06-01",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-26-02",
                "name" => "Bank - BJBS - PT Sekolah Cikal - 0070106001011 (PA)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-06-02",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-26-03",
                "name" => "Bank - BJBS - PT Sekolah Cikal - 0070106001000 (DSRA)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-06-03",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-26-04",
                "name" => "Bank - BJBS - PT Sekolah Cikal - 0070106000985 (DSA)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-06-04",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-26-05",
                "name" => "Bank - BJBS - PT Sekolah Cikal - 0070106001022 (CA)",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-06-05",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-26-06",
                "name" => "Bank - BJBS - YCK Lebak Bulus - 0070102100062",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-06-06",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-26-07",
                "name" => "Bank - BJBS - KSO Sekolah Cikal  Bandung - 0080122712360",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-06-07",
                "entitas" => "KSO",
                "site" => "SC-BDG",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-27-00",
                "name" => "Bank - BJBS",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-07-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-27-01",
                "name" => "Bank - BMI - PT Sekolah Cikal - ",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-07-01",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-28-00",
                "name" => "Bank - DKI",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-08-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-28-01",
                "name" => "Bank - DKI - YCK Setu - 60 111 0000 20",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-08-01",
                "entitas" => "YCK",
                "site" => "SC-SETU",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-29-00",
                "name" => "Bank - BNI",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-09-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-29-01",
                "name" => "Bank - BNI - YCK Setu - 33 111 111 96",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-09-01",
                "entitas" => "YCK",
                "site" => "SC-SETU",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-29-02",
                "name" => "Bank - BNI - PT Cikal Amri - 8111736402",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-09-02",
                "entitas" => "PT-CA",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-30-00",
                "name" => "Bank - Panin Syariah",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-10-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-30-01",
                "name" => "Bank - Panin Syariah - PT Cikal Edukasi Surabaya - 4009000243",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-10-01",
                "entitas" => "PT-CES",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-31-00",
                "name" => "Bank - Jatim",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-11-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-31-01",
                "name" => "Bank - Jatim - YCK Surabaya - 3174086308690006",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Bank",
                "acc_code" => "11-12-11-01",
                "entitas" => "PT-CES",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-30-00",
                "name" => "Time deposits",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "acc_code" => "11-13-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-10-30-01",
                "name" => "Time deposits - BCA",
                "account_type" => "Assets",
                "parent" => "Cash and cash equivalents",
                "sub_parent" => "Time deposits",
                "acc_code" => "11-13-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "A2",
                "name" => "Trade Receivable",
                "account_type" => "Assets",
                "parent" => "Current Assets",
                "acc_code" => "11-20-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-20-10-00",
                "name" => "Trade Receivable - Third party",
                "account_type" => "Assets",
                "parent" => "Trade Receivable",
                "acc_code" => "11-21-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-20-20-00",
                "name" => "Trade Receivable - Related party",
                "account_type" => "Assets",
                "parent" => "Trade Receivable",
                "acc_code" => "11-22-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-20-20-01",
                "name" => "Trade Receivable - Related party - Yayasan Cinta Keluarga Lebak Bulus",
                "account_type" => "Assets",
                "parent" => "Trade Receivable",
                "sub_parent" => "Trade Receivable - Related party",
                "acc_code" => "11-22-01-00",
                "entitas" => "YCK",
                "site" => "SC-LB, RMC-LB",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-20-20-02",
                "name" => "Trade Receivable - Related party - Yayasan Cinta Keluarga Serpong",
                "account_type" => "Assets",
                "parent" => "Trade Receivable",
                "sub_parent" => "Trade Receivable - Related party",
                "acc_code" => "11-22-02-00",
                "entitas" => "YCK",
                "site" => "SC-SER, RMC-SER",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-20-20-03",
                "name" => "Trade Receivable - Related party - KSO Bandung",
                "account_type" => "Assets",
                "parent" => "Trade Receivable",
                "sub_parent" => "Trade Receivable - Related party",
                "acc_code" => "11-22-03-00",
                "entitas" => "KSO",
                "site" => "RMC-BDG, SC-BDG",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-20-20-04",
                "name" => "Trade Receivable - Related party - Yayasan Cinta Keluarga Setu",
                "account_type" => "Assets",
                "parent" => "Trade Receivable",
                "sub_parent" => "Trade Receivable - Related party",
                "acc_code" => "11-22-04-00",
                "entitas" => "YCK",
                "site" => "SC-SETU",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-20-20-05",
                "name" => "Trade Receivable - Related party - Yayasan Cinta Keluarga Surabaya",
                "account_type" => "Assets",
                "parent" => "Trade Receivable",
                "sub_parent" => "Trade Receivable - Related party",
                "acc_code" => "11-22-05-00",
                "entitas" => "YCK",
                "site" => "SC-SBY, RMC-SBY",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "A3",
                "name" => "Prepaid Tax and Expenses",
                "account_type" => "Assets",
                "parent" => "Current Assets",
                "acc_code" => "11-30-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-10-00",
                "name" => "Current Prepaid Expenses",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "acc_code" => "11-31-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-10-01",
                "name" => "Current Prepaid Expenses - Rent",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "sub_parent" => "Current Prepaid Expenses",
                "acc_code" => "11-31-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-10-02",
                "name" => "Current Prepaid Expenses - Employee Health Insurance",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "sub_parent" => "Current Prepaid Expenses",
                "acc_code" => "11-31-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-20-00",
                "name" => "Current Prepaid Taxes",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "acc_code" => "11-32-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-20-01",
                "name" => "Current Prepaid Taxes - PPh 21",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "sub_parent" => "Current Prepaid Taxes",
                "acc_code" => "11-32-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-20-02",
                "name" => "Current Prepaid Taxes - PPh 22",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "sub_parent" => "Current Prepaid Taxes",
                "acc_code" => "11-32-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-20-03",
                "name" => "Current Prepaid Taxes - PPh 23",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "sub_parent" => "Current Prepaid Taxes",
                "acc_code" => "11-32-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-20-04",
                "name" => "Current Prepaid Taxes - PPh Final 4(2)",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "sub_parent" => "Current Prepaid Taxes",
                "acc_code" => "11-32-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-20-05",
                "name" => "Current Prepaid Taxes - PPh 29 [Art 25]",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "sub_parent" => "Current Prepaid Taxes",
                "acc_code" => "11-32-05-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-20-06",
                "name" => "Current Prepaid Taxes - VAT In",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "sub_parent" => "Current Prepaid Taxes",
                "acc_code" => "11-32-06-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-30-20-07",
                "name" => "Current Prepaid Taxes - VAT Restitution",
                "account_type" => "Assets",
                "parent" => "Prepaid Expenses",
                "sub_parent" => "Current Prepaid Taxes",
                "acc_code" => "11-32-07-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "A4",
                "name" => "Advances",
                "acc_code" => "11-40-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-10-00",
                "name" => "Advances - Program",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-41-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-20-00",
                "name" => "Advances - School Business Operation",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-42-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-30-00",
                "name" => "Advances - Marketing",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-43-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-30-01",
                "name" => "Advances - Marketing - Event",
                "account_type" => "Assets",
                "parent" => "Advances",
                "sub_parent" => "Advances - Marketing",
                "acc_code" => "11-43-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-30-02",
                "name" => "Advances - Marketing - Advertising",
                "account_type" => "Assets",
                "parent" => "Advances",
                "sub_parent" => "Advances - Marketing",
                "acc_code" => "11-43-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-30-03",
                "name" => "Advances - Marketing - Promotion",
                "account_type" => "Assets",
                "parent" => "Advances",
                "sub_parent" => "Advances - Marketing",
                "acc_code" => "11-43-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-40-00",
                "name" => "Advances - Business Development",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-44-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-50-00",
                "name" => "Advances - GA",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-45-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-50-01",
                "name" => "Advances - GA - Procurement",
                "account_type" => "Assets",
                "parent" => "Advances",
                "sub_parent" => "Advances - GA",
                "acc_code" => "11-45-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-50-02",
                "name" => "Advances - GA - Facility",
                "account_type" => "Assets",
                "parent" => "Advances",
                "sub_parent" => "Advances - GA",
                "acc_code" => "11-45-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-50-03",
                "name" => "Advances - GA - Assets",
                "account_type" => "Assets",
                "parent" => "Advances",
                "sub_parent" => "Advances - GA",
                "acc_code" => "11-45-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-50-04",
                "name" => "Advances - GA - Rent",
                "account_type" => "Assets",
                "parent" => "Advances",
                "sub_parent" => "Advances - GA",
                "acc_code" => "11-45-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-60-00",
                "name" => "Advances - IT",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-46-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-60-01",
                "name" => "Advances - IT - Supplies",
                "account_type" => "Assets",
                "parent" => "Advances",
                "sub_parent" => "Advances - IT",
                "acc_code" => "11-46-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-60-02",
                "name" => "Advances - IT - Assets",
                "account_type" => "Assets",
                "parent" => "Advances",
                "sub_parent" => "Advances - IT",
                "acc_code" => "11-46-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-70-00",
                "name" => "Advances - Legal",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-47-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-80-00",
                "name" => "Advances - HRD",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-48-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-90-00",
                "name" => "Advances - FTA",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-49-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-40-99-00",
                "name" => "Advances - Others",
                "account_type" => "Assets",
                "parent" => "Advances",
                "acc_code" => "11-40-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "A5",
                "name" => "Other receivables",
                "acc_code" => "11-90-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-90-10-00",
                "name" => "Other receivables - Employee receivable",
                "account_type" => "Assets",
                "parent" => "Other receivables",
                "acc_code" => "11-91-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-90-20-00",
                "name" => "Other receivables - Midtrans",
                "account_type" => "Assets",
                "parent" => "Other receivables",
                "acc_code" => "11-92-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "11-90-90-00",
                "name" => "Other receivables - others",
                "account_type" => "Assets",
                "parent" => "Other receivables",
                "acc_code" => "11-99-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "B1",
                "name" => "Non-Current Prepaid Expenses",
                "acc_code" => "12-10-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-10-10-00",
                "name" => "Non-Current Prepaid Expenses - Rent",
                "account_type" => "Assets",
                "parent" => "Non-Current Prepaid Expenses",
                "acc_code" => "12-11-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-10-20-00",
                "name" => "Non-Current Prepaid Expenses - Others",
                "account_type" => "Assets",
                "parent" => "Non-Current Prepaid Expenses",
                "acc_code" => "12-12-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "B2",
                "name" => "Due from related party",
                "acc_code" => "12-20-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-00",
                "name" => "Due from related party",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "acc_code" => "12-21-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-01",
                "name" => "Due from related party - Yayasan Cinta Keluarga Lebak Bulus",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-02",
                "name" => "Due from related party - RMC Jakarta",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-03",
                "name" => "Due from related party - Yayasan Cinta Keluarga Serpong",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-04",
                "name" => "Due from related party - PT Sekolah Cikal",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-05",
                "name" => "Due from related party - KSO Bandung",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-05-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-06",
                "name" => "Due from related party - PT RMC",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-06-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-07",
                "name" => "Due from related party - Yayasan Cinta Keluarga Surabaya",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-07-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-08",
                "name" => "Due from related party - Yayasan Cinta Keluarga Setu",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-08-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-09",
                "name" => "Due from related party - interco Yayasan Cinta Keluarga",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-09-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-10",
                "name" => "Due from related party - PT Cikal Edukasi Surabaya",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-10-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-11",
                "name" => "Due from related party - PT Cikal Amri",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-11-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-12",
                "name" => "Due from related party - PT SID",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-12-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-13",
                "name" => "Due from related party - YGB",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-13-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-10-14",
                "name" => "Due from related party - PT Amri Margatama",
                "account_type" => "Assets",
                "parent" => "Due from related party",
                "sub_parent" => "Due from related party",
                "acc_code" => "12-20-14-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-20-20-00",
                "name" => "Due from related party - SHL",
                "account_type" => "Assets",
                "parent" => "Due from related party - SHL",
                "acc_code" => "12-22-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "B3",
                "name" => "Investments",
                "acc_code" => "12-30-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-10-00",
                "name" => "Investments - KSO RMC Bandung",
                "account_type" => "Assets",
                "parent" => "Investments",
                "acc_code" => "12-31-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-10-01",
                "name" => "Investments - KSO RMC Bandung (Initial)",
                "account_type" => "Assets",
                "parent" => "Investments",
                "sub_parent" => "Investments - KSO RMC Bandung",
                "acc_code" => "12-31-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-10-02",
                "name" => "Investments - KSO RMC Bandung (Earnings)",
                "account_type" => "Assets",
                "parent" => "Investments",
                "sub_parent" => "Investments - KSO RMC Bandung",
                "acc_code" => "12-31-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-20-00",
                "name" => "Investments - JO PT Cikal Amri",
                "account_type" => "Assets",
                "parent" => "Investments",
                "acc_code" => "12-32-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-20-01",
                "name" => "Investments - JO PT Cikal Amri (Initial)",
                "account_type" => "Assets",
                "parent" => "Investments",
                "sub_parent" => "Investments - JO PT Cikal Amri",
                "acc_code" => "12-32-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-20-02",
                "name" => "Investments - JO PT Cikal Amri (Earnings)",
                "account_type" => "Assets",
                "parent" => "Investments",
                "sub_parent" => "Investments - JO PT Cikal Amri",
                "acc_code" => "12-32-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-30-00",
                "name" => "Investments - JO PT Cikal Edukasi Surabaya",
                "account_type" => "Assets",
                "parent" => "Investments",
                "acc_code" => "12-33-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-30-01",
                "name" => "Investments - JO PT Cikal Edukasi Surabaya (Initial)",
                "account_type" => "Assets",
                "parent" => "Investments",
                "sub_parent" => "Investments - JO PT Cikal Edukasi Surabaya",
                "acc_code" => "12-33-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-30-02",
                "name" => "Investments - JO PT Cikal Edukasi Surabaya (Earnings)",
                "account_type" => "Assets",
                "parent" => "Investments",
                "sub_parent" => "Investments - JO PT Cikal Edukasi Surabaya",
                "acc_code" => "12-33-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-40-00",
                "name" => "Investments - JO PT Semesta Integrasi Digital",
                "account_type" => "Assets",
                "parent" => "Investments",
                "acc_code" => "12-34-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-40-01",
                "name" => "Investments - JO PT Semesta Integrasi Digital (Initial)",
                "account_type" => "Assets",
                "parent" => "Investments",
                "sub_parent" => "Investments - JO PT Semesta Integrasi Digital",
                "acc_code" => "12-34-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-30-40-02",
                "name" => "Investments - JO PT Semesta Integrasi Digital (Earnings)",
                "account_type" => "Assets",
                "parent" => "Investments",
                "sub_parent" => "Investments - JO PT Semesta Integrasi Digital",
                "acc_code" => "12-34-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "B4",
                "name" => "Fixed Assets net of Accumulated Depreciations",
                "acc_code" => "12-40-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-00-00",
                "name" => "Fixed Assets - Acquisition",
                "acc_code" => "12-41-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-10-00",
                "name" => "Fixed Assets - Acquisition - Land",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "acc_code" => "12-41-01-00",
                "depreciation_period" => "-",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-20-00",
                "name" => "Fixed Assets - Acquisition - Building",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "acc_code" => "12-41-02-00",
                "depreciation_period" => "20 years",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-30-00",
                "name" => "Fixed Assets - Acquisition - Program",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "acc_code" => "12-41-03-00",
                "depreciation_period" => "4 years",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-30-01",
                "name" => "Fixed Assets - Acquisition - Program - Equipment 1",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "sub_parent" => "Fixed Assets - Acquisition - Program",
                "acc_code" => "12-41-03-01",
                "depreciation_period" => "4 years",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-30-02",
                "name" => "Fixed Assets - Acquisition - Program - Equipment 2",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "sub_parent" => "Fixed Assets - Acquisition - Program",
                "acc_code" => "12-41-03-02",
                "depreciation_period" => "8 years",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-40-00",
                "name" => "Fixed Assets - Acquisition - GA",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "acc_code" => "12-41-04-00",
                "depreciation_period" => "-",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-40-01",
                "name" => "Fixed Assets - Acquisition - GA - Equipment 1",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "sub_parent" => "Fixed Assets - Acquisition - GA",
                "acc_code" => "12-41-04-01",
                "depreciation_period" => "4 years",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-40-02",
                "name" => "Fixed Assets - Acquisition - GA - Equipment 2",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "sub_parent" => "Fixed Assets - Acquisition - GA",
                "acc_code" => "12-41-04-02",
                "depreciation_period" => "8 years",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-50-00",
                "name" => "Fixed Assets - Acquisition - IT",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "acc_code" => "12-41-05-00",
                "depreciation_period" => "-",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-50-01",
                "name" => "Fixed Assets - Acquisition - IT - Equipment 1",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "sub_parent" => "Fixed Assets - Acquisition - IT",
                "acc_code" => "12-41-05-01",
                "depreciation_period" => "4 years",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-50-02",
                "name" => "Fixed Assets - Acquisition - IT - Equipment 2",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "sub_parent" => "Fixed Assets - Acquisition - IT",
                "acc_code" => "12-41-05-02",
                "depreciation_period" => "8 years",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-41-60-00",
                "name" => "Fixed Assets - Acquisition - Vehicle",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Acquisition",
                "acc_code" => "12-41-06-00",
                "depreciation_period" => "4 years",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-00-00",
                "name" => "Fixed Assets - Accumulated Depreciation",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "acc_code" => "12-42-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-20-00",
                "name" => "Fixed Assets - Accumulated Depreciation - Building",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "acc_code" => "12-42-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-30-00",
                "name" => "Fixed Assets - Accumulated Depreciation - Program",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "acc_code" => "12-42-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-30-01",
                "name" => "Fixed Assets - Accumulated Depreciation - Program - Equipment 1",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "sub_parent" => "Fixed Assets - Accumulated Depreciation - Program",
                "acc_code" => "12-42-02-01",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-30-02",
                "name" => "Fixed Assets - Accumulated Depreciation - Program - Equipment 2",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "sub_parent" => "Fixed Assets - Accumulated Depreciation - Program",
                "acc_code" => "12-42-02-02",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-40-00",
                "name" => "Fixed Assets - Accumulated Depreciation - GA",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "acc_code" => "12-42-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-40-01",
                "name" => "Fixed Assets - Accumulated Depreciation - GA - Equipment 1",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "sub_parent" => "Fixed Assets - Accumulated Depreciation - GA",
                "acc_code" => "12-42-03-01",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-40-02",
                "name" => "Fixed Assets - Accumulated Depreciation - GA - Equipment 2",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "sub_parent" => "Fixed Assets - Accumulated Depreciation - GA",
                "acc_code" => "12-42-03-02",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-50-00",
                "name" => "Fixed Assets - Accumulated Depreciation - IT",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "acc_code" => "12-42-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-50-01",
                "name" => "Fixed Assets - Accumulated Depreciation - IT - Equipment 1",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "sub_parent" => "Fixed Assets - Accumulated Depreciation - IT",
                "acc_code" => "12-42-04-01",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-50-02",
                "name" => "Fixed Assets - Accumulated Depreciation - IT - Equipment 2",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "sub_parent" => "Fixed Assets - Accumulated Depreciation - IT",
                "acc_code" => "12-42-04-02",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-42-60-00",
                "name" => "Fixed Assets - Accumulated Depreciation - Vehicle",
                "account_type" => "Assets",
                "parent" => "Fixed Assets - Accumulated Depreciation",
                "acc_code" => "12-42-05-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-00-00",
                "name" => "Construction in Progress",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "acc_code" => "12-43-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-10-00",
                "name" => "Construction in Progress - Sekolah Lebak Bulus",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "acc_code" => "12-43-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-10-01",
                "name" => "Construction in Progress - Sekolah Lebak Bulus Tahap I",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "sub_parent" => "Construction in Progress - Sekolah Lebak Bulus",
                "acc_code" => "12-43-01-01",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-10-02",
                "name" => "Construction in Progress - Sekolah Lebak Bulus Tahap II",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "sub_parent" => "Construction in Progress - Sekolah Lebak Bulus",
                "acc_code" => "12-43-01-02",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-10-03",
                "name" => "Construction in Progress - Sekolah Lebak Bulus Tahap III",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "sub_parent" => "Construction in Progress - Sekolah Lebak Bulus",
                "acc_code" => "12-43-01-03",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-20-00",
                "name" => "Construction in Progress - Sekolah Serpong",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "acc_code" => "12-43-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-20-01",
                "name" => "Construction in Progress - Sekolah Serpong Tahap II",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "sub_parent" => "Construction in Progress - Sekolah Serpong",
                "acc_code" => "12-43-02-01",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-20-02",
                "name" => "Construction in Progress - Sekolah Serpong Tahap III",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "sub_parent" => "Construction in Progress - Sekolah Serpong",
                "acc_code" => "12-43-02-02",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-20-03",
                "name" => "Construction in Progress - Sekolah Serpong Tahap IV",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "sub_parent" => "Construction in Progress - Sekolah Serpong",
                "acc_code" => "12-43-02-03",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-30-00",
                "name" => "Construction in Progress - Sekolah Bandung",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "acc_code" => "12-43-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-43-30-01",
                "name" => "Construction in Progress - Sekolah Bandung Ranggamalela Tahap I",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "sub_parent" => "Construction in Progress - Sekolah Bandung",
                "acc_code" => "12-43-03-01",
                "entitas" => "KSO",
                "site" => "SC-BDG",
                "group" => "Neraca"
            ],
            [
                "name" => "Construction in Progress - Sekolah Bandung Ranggamalela Tahap II",
                "account_type" => "Assets",
                "parent" => "Construction in Progress",
                "sub_parent" => "Construction in Progress - Sekolah Bandung",
                "acc_code" => "12-43-03-02",
                "entitas" => "KSO",
                "site" => "SC-BDG",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "B5",
                "name" => "Intangible Assets",
                "acc_code" => "12-50-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-51-00-00",
                "name" => "Intangible Assets - Acquisition",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Acquisition",
                "acc_code" => "12-51-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-51-10-00",
                "name" => "Intangible Assets - Acquisition - IT",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Acquisition",
                "acc_code" => "12-51-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-51-10-01",
                "name" => "Intangible Assets - Acquisition - IT - Type 1",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Acquisition",
                "sub_parent" => "Intangible Assets - Acquisition - IT",
                "acc_code" => "12-51-01-01",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-51-10-02",
                "name" => "Intangible Assets - Acquisition - IT - Type 2",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Acquisition",
                "sub_parent" => "Intangible Assets - Acquisition - IT",
                "acc_code" => "12-51-01-02",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-51-20-00",
                "name" => "Intangible Assets - Acquisition - Goodwill",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Acquisition",
                "acc_code" => "12-51-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-51-20-01",
                "name" => "Intangible Assets - Acquisition - Goodwill - Type 1",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Acquisition",
                "sub_parent" => "Intangible Assets - Acquisition - Goodwill",
                "acc_code" => "12-51-02-01",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-51-20-02",
                "name" => "Intangible Assets - Acquisition - Goodwill - Type 2",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Acquisition",
                "sub_parent" => "Intangible Assets - Acquisition - Goodwill",
                "acc_code" => "12-51-02-02",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-52-00-00",
                "name" => "Intangible Assets - Accumulated Amortizations",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Accumulated Amortizations",
                "acc_code" => "12-52-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-52-10-00",
                "name" => "Intangible Assets - Accumulated Amortizations - IT",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Accumulated Amortizations",
                "acc_code" => "12-52-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-52-10-01",
                "name" => "Intangible Assets - Accumulated Amortizations - IT Type 1",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Accumulated Amortizations",
                "sub_parent" => "Intangible Assets - Accumulated Amortizations - IT",
                "acc_code" => "12-52-01-01",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-52-10-02",
                "name" => "Intangible Assets - Accumulated Amortizations - IT Type 2",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Accumulated Amortizations",
                "sub_parent" => "Intangible Assets - Accumulated Amortizations - IT",
                "acc_code" => "12-52-01-02",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-52-20-00",
                "name" => "Intangible Assets - Accumulated Amortizations - Goodwill",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Accumulated Amortizations",
                "acc_code" => "12-52-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-52-20-01",
                "name" => "Intangible Assets - Accumulated Amortizations - Goodwill Type 1",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Accumulated Amortizations",
                "sub_parent" => "Intangible Assets - Accumulated Amortizations - Goodwill",
                "acc_code" => "12-52-02-01",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-52-20-02",
                "name" => "Intangible Assets - Accumulated Amortizations - Goodwill Type 2",
                "account_type" => "Assets",
                "parent" => "Intangible Assets - Accumulated Amortizations",
                "sub_parent" => "Intangible Assets - Accumulated Amortizations - Goodwill",
                "acc_code" => "12-52-02-02",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "B6",
                "name" => "Other non - current assets",
                "acc_code" => "12-90-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-90-10-00",
                "name" => "Other non - current assets - Deposits",
                "account_type" => "Assets",
                "parent" => "Other non - current assets",
                "acc_code" => "12-91-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-90-20-00",
                "name" => "Other non - current assets - Deffered Tax Assets",
                "account_type" => "Assets",
                "parent" => "Other non - current assets",
                "acc_code" => "12-92-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-90-30-00",
                "name" => "Suspense Account",
                "account_type" => "Assets",
                "parent" => "Other non - current assets",
                "acc_code" => "12-93-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-90-40-00",
                "name" => "Advance Receipt",
                "account_type" => "Assets",
                "parent" => "Other non - current assets",
                "acc_code" => "12-94-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-90-50-00",
                "name" => "Unrecognize payment",
                "account_type" => "Assets",
                "parent" => "Other non - current assets",
                "acc_code" => "12-95-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "12-90-60-00",
                "name" => "Advances for Construction",
                "account_type" => "Assets",
                "parent" => "Other non - current assets",
                "acc_code" => "12-96-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "C1",
                "name" => "Trade Payables",
                "acc_code" => "21-10-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-10-10-00",
                "name" => "Trade Payables - Third party",
                "account_type" => "Liabilities",
                "parent" => "Trade Payables",
                "acc_code" => "21-11-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-10-20-00",
                "name" => "Trade Payables - Related party",
                "account_type" => "Liabilities",
                "parent" => "Trade Payables",
                "acc_code" => "21-12-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-10-20-01",
                "name" => "Trade Payables - Related party - PT Sekolah Cikal",
                "account_type" => "Liabilities",
                "parent" => "Trade Payables",
                "sub_parent" => "Trade Payables - Related party",
                "acc_code" => "21-12-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-10-20-02",
                "name" => "Trade Payables - Related party - Yayasan Cinta Keluarga Lebak Bulus",
                "account_type" => "Liabilities",
                "parent" => "Trade Payables",
                "sub_parent" => "Trade Payables - Related party",
                "acc_code" => "21-12-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-10-20-03",
                "name" => "Trade Payables - Related party - PT RMC",
                "account_type" => "Liabilities",
                "parent" => "Trade Payables",
                "sub_parent" => "Trade Payables - Related party",
                "acc_code" => "21-12-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-10-20-04",
                "name" => "Trade Payables - Related party - PT Cikal Edukasi Surabaya",
                "account_type" => "Liabilities",
                "parent" => "Trade Payables",
                "sub_parent" => "Trade Payables - Related party",
                "acc_code" => "21-12-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-10-20-05",
                "name" => "Trade Payables - Related party - PT Cikal Amri",
                "account_type" => "Liabilities",
                "parent" => "Trade Payables",
                "sub_parent" => "Trade Payables - Related party",
                "acc_code" => "21-12-05-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-10-30-00",
                "name" => "Trade Payables - Retention",
                "account_type" => "Liabilities",
                "parent" => "Trade Payables",
                "acc_code" => "21-13-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "C2",
                "name" => "Leasing - short-term",
                "acc_code" => "21-20-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-20-10-00",
                "name" => "Leasing - short-term",
                "account_type" => "Liabilities",
                "parent" => "Leasing - short-term",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "C3",
                "name" => "Taxes Payable",
                "acc_code" => "21-30-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-30-10-00",
                "name" => "Taxes Payable - VAT Out",
                "account_type" => "Liabilities",
                "parent" => "Taxes Payable",
                "acc_code" => "21-31-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-30-20-00",
                "name" => "Taxes Payable - PPh 29",
                "account_type" => "Liabilities",
                "parent" => "Taxes Payable",
                "acc_code" => "21-32-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-30-30-00",
                "name" => "Taxes Payable - PPh 21",
                "account_type" => "Liabilities",
                "parent" => "Taxes Payable",
                "acc_code" => "21-33-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-30-40-00",
                "name" => "Taxes Payable - PPh 22",
                "account_type" => "Liabilities",
                "parent" => "Taxes Payable",
                "acc_code" => "21-34-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-30-50-00",
                "name" => "Taxes Payable - PPh 23",
                "account_type" => "Liabilities",
                "parent" => "Taxes Payable",
                "acc_code" => "21-35-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-30-60-00",
                "name" => "Taxes Payable - PPh 26",
                "account_type" => "Liabilities",
                "parent" => "Taxes Payable",
                "acc_code" => "21-36-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-30-70-00",
                "name" => "Taxes Payable - PPh 4(2)",
                "account_type" => "Liabilities",
                "parent" => "Taxes Payable",
                "acc_code" => "21-37-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-30-80-00",
                "name" => "Taxes Payable - PPh 25",
                "account_type" => "Liabilities",
                "parent" => "Taxes Payable",
                "acc_code" => "21-38-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-30-90-00",
                "name" => "Taxes Payable - Others",
                "account_type" => "Liabilities",
                "parent" => "Taxes Payable",
                "acc_code" => "21-39-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "C4",
                "name" => "Accrued Expenses",
                "acc_code" => "21-40-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-41-00-00",
                "name" => "Accrued Expenses",
                "account_type" => "Liabilities",
                "parent" => "Accrued Expenses",
                "acc_code" => "21-41-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-41-10-00",
                "name" => "Accrued Expenses - Operations",
                "account_type" => "Liabilities",
                "parent" => "Accrued Expenses",
                "sub_parent" => "Accrued Expenses",
                "acc_code" => "21-41-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-41-20-00",
                "name" => "Accrued Expenses - Academic",
                "account_type" => "Liabilities",
                "parent" => "Accrued Expenses",
                "sub_parent" => "Accrued Expenses",
                "acc_code" => "21-41-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-41-30-00",
                "name" => "Accrued Expenses - Others",
                "account_type" => "Liabilities",
                "parent" => "Accrued Expenses",
                "sub_parent" => "Accrued Expenses",
                "acc_code" => "21-41-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-42-00-00",
                "name" => "Salary Payable",
                "account_type" => "Liabilities",
                "parent" => "Accrued Expenses",
                "acc_code" => "21-42-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-43-00-00",
                "name" => "Health Insurance Payable",
                "account_type" => "Liabilities",
                "parent" => "Accrued Expenses",
                "acc_code" => "21-43-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-44-00-00",
                "name" => "BPJS Payable",
                "account_type" => "Liabilities",
                "parent" => "Accrued Expenses",
                "acc_code" => "21-44-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "C5",
                "name" => "Unearned Revenue ",
                "acc_code" => "21-50-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-10-00",
                "name" => "Unearned Revenue - Tuition",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "acc_code" => "21-51-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-10-01",
                "name" => "Unearned Revenue - Tuition - Preschool",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Tuition",
                "acc_code" => "21-51-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-10-02",
                "name" => "Unearned Revenue - Tuition - Reception",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Tuition",
                "acc_code" => "21-51-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-10-03",
                "name" => "Unearned Revenue - Tuition - Primary",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Tuition",
                "acc_code" => "21-51-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-10-04",
                "name" => "Unearned Revenue - Tuition - Middle School",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Tuition",
                "acc_code" => "21-51-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-10-05",
                "name" => "Unearned Revenue - Tuition - High School",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Tuition",
                "acc_code" => "21-51-05-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-10-06",
                "name" => "Unearned Revenue - Tuition - SSC",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Tuition",
                "acc_code" => "21-51-06-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-10-07",
                "name" => "Unearned Revenue - Tuition - Club",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Tuition",
                "acc_code" => "21-51-07-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-10-08",
                "name" => "Unearned Revenue - Tuition - Deposits",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Tuition",
                "acc_code" => "21-51-08-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-20-00",
                "name" => "Unearned Revenue - Enrollment",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "acc_code" => "21-52-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-20-01",
                "name" => "Unearned Revenue - Enrollment - Preschool",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Enrollment",
                "acc_code" => "21-52-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-20-02",
                "name" => "Unearned Revenue - Enrollment - Reception",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Enrollment",
                "acc_code" => "21-52-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-20-03",
                "name" => "Unearned Revenue - Enrollment - Primary",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Enrollment",
                "acc_code" => "21-52-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-20-04",
                "name" => "Unearned Revenue - Enrollment - Middle School",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Enrollment",
                "acc_code" => "21-52-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-20-05",
                "name" => "Unearned Revenue - Enrollment - High School",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Enrollment",
                "acc_code" => "21-52-05-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-20-06",
                "name" => "Unearned Revenue - Enrollment - SSC",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Enrollment",
                "acc_code" => "21-52-06-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-30-00",
                "name" => "Unearned Revenue - Rent",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "acc_code" => "21-53-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-30-01",
                "name" => "Unearned Revenue - Rent - Lebak Bulus",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Rent",
                "acc_code" => "21-53-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-30-02",
                "name" => "Unearned Revenue - Rent - Serpong",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Rent",
                "acc_code" => "21-53-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-30-03",
                "name" => "Unearned Revenue - Rent - Surabaya",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Rent",
                "acc_code" => "21-53-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-50-30-04",
                "name" => "Unearned Revenue - Rent - Setu",
                "account_type" => "Liabilities",
                "parent" => "Unearned Revenue ",
                "sub_parent" => "Unearned Revenue - Rent",
                "acc_code" => "21-53-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "C6",
                "name" => "Advanced Receipt",
                "account_type" => "Liabilities",
                "acc_code" => "21-60-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-60-10-00",
                "name" => "Advanced Receipt - Preschool",
                "account_type" => "Liabilities",
                "parent" => "Advanced Receipt",
                "acc_code" => "21-61-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-60-20-00",
                "name" => "Advanced Receipt - Reception",
                "account_type" => "Liabilities",
                "parent" => "Advanced Receipt",
                "acc_code" => "21-62-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-60-30-00",
                "name" => "Advanced Receipt - Primary",
                "account_type" => "Liabilities",
                "parent" => "Advanced Receipt",
                "acc_code" => "21-63-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-60-40-00",
                "name" => "Advanced Receipt - Middle School",
                "account_type" => "Liabilities",
                "parent" => "Advanced Receipt",
                "acc_code" => "21-64-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-60-50-00",
                "name" => "Advanced Receipt - High School",
                "account_type" => "Liabilities",
                "parent" => "Advanced Receipt",
                "acc_code" => "21-65-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-60-60-00",
                "name" => "Advanced Receipt - PIC",
                "account_type" => "Liabilities",
                "parent" => "Advanced Receipt",
                "acc_code" => "21-66-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "C7",
                "name" => "Current maturities of long-term bank loan",
                "acc_code" => "21-70-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-10-00",
                "name" => "Current maturities of long-term bank loan - Tranche A",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "acc_code" => "21-71-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-10-01",
                "name" => "Current maturities of long-term bank loan - Tranche A - BJBS",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche A",
                "acc_code" => "21-71-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-10-02",
                "name" => "Current maturities of long-term bank loan - Tranche A - SMI",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche A",
                "acc_code" => "21-71-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-10-03",
                "name" => "Current maturities of long-term bank loan - Tranche A - BMI",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche A",
                "acc_code" => "21-71-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-10-04",
                "name" => "Current maturities of long-term bank loan - Tranche A - KBBS",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche A",
                "acc_code" => "21-71-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-20-00",
                "name" => "Current maturities of long-term bank loan - Tranche B",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "acc_code" => "21-72-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-20-01",
                "name" => "Current maturities of long-term bank loan - Tranche B - BJBS",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche B",
                "acc_code" => "21-72-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-20-02",
                "name" => "Current maturities of long-term bank loan - Tranche B - SMI",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche B",
                "acc_code" => "21-72-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-20-03",
                "name" => "Current maturities of long-term bank loan - Tranche B - BMI",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche B",
                "acc_code" => "21-72-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-20-04",
                "name" => "Current maturities of long-term bank loan - Tranche B - KBBS",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche B",
                "acc_code" => "21-72-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-30-00",
                "name" => "Current maturities of long-term bank loan - Tranche C",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "acc_code" => "21-73-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-30-01",
                "name" => "Current maturities of long-term bank loan - Tranche C - BJBS",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche C",
                "acc_code" => "21-73-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-30-02",
                "name" => "Current maturities of long-term bank loan - Tranche C - SMI",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche C",
                "acc_code" => "21-73-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-30-03",
                "name" => "Current maturities of long-term bank loan - Tranche C - BMI",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche C",
                "acc_code" => "21-73-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-30-04",
                "name" => "Current maturities of long-term bank loan - Tranche C - KBBS",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche C",
                "acc_code" => "21-73-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-40-00",
                "name" => "Current maturities of long-term bank loan - Tranche D",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "acc_code" => "21-74-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-40-01",
                "name" => "Current maturities of long-term bank loan - Tranche D - BJBS",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "sub_parent" => "Current maturities of long-term bank loan - Tranche D",
                "acc_code" => "21-74-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-70-50-00",
                "name" => "Current maturities of long-term bank loan - Tranche E",
                "account_type" => "Liabilities",
                "parent" => "Current maturities of long-term bank loan",
                "acc_code" => "21-75-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "C8",
                "name" => "Other Payables",
                "acc_code" => "21-90-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-90-10-00",
                "name" => "Other Payables - Unrecognized receipt",
                "account_type" => "Liabilities",
                "parent" => "Other Payables",
                "acc_code" => "21-91-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-90-30-00",
                "name" => "Deffered Tax Liabilities",
                "account_type" => "Liabilities",
                "parent" => "Other Payables",
                "acc_code" => "21-92-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-90-40-00",
                "name" => "Suspense Account",
                "account_type" => "Liabilities",
                "parent" => "Other Payables",
                "acc_code" => "21-93-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-90-50-00",
                "name" => "Other Suspense Account",
                "account_type" => "Liabilities",
                "parent" => "Other Payables",
                "acc_code" => "21-94-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-90-60-00",
                "name" => "PPh Pasal 21 Suspense Account",
                "account_type" => "Liabilities",
                "parent" => "Other Payables",
                "acc_code" => "21-95-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-90-70-00",
                "name" => "PPh Pasal 23 / 26 Suspense Account",
                "account_type" => "Liabilities",
                "parent" => "Other Payables",
                "acc_code" => "21-96-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-90-80-00",
                "name" => "PPh Pasal 4 Ayat 2 Suspense Account",
                "account_type" => "Liabilities",
                "parent" => "Other Payables",
                "acc_code" => "21-97-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "21-90-90-00",
                "name" => "Other Payables - Others",
                "account_type" => "Liabilities",
                "parent" => "Other Payables",
                "acc_code" => "21-98-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "D1",
                "name" => "Long-term bank loan",
                "acc_code" => "22-10-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-10-10-00",
                "name" => "Long-term bank loan - Tranche A",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "acc_code" => "22-11-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-10-10-01",
                "name" => "Long-term bank loan - Tranche A - BJBS",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche A",
                "acc_code" => "22-11-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-10-10-02",
                "name" => "Long-term bank loan - Tranche A - SMI",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche A",
                "acc_code" => "22-11-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-10-20-00",
                "name" => "Long-term bank loan - Tranche A - BMI",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche A",
                "acc_code" => "22-11-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-10-20-01",
                "name" => "Long-term bank loan - Tranche A - KBBS",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche A",
                "acc_code" => "22-11-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-10-20-02",
                "name" => "Long-term bank loan - Tranche B",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "acc_code" => "22-12-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-10-30-00",
                "name" => "Long-term bank loan - Tranche B - BJBS",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche B",
                "acc_code" => "22-12-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-10-30-01",
                "name" => "Long-term bank loan - Tranche B - SMI",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche B",
                "acc_code" => "22-12-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-10-30-02",
                "name" => "Long-term bank loan - Tranche B - BMI",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche B",
                "acc_code" => "22-12-03-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Long-term bank loan - Tranche B - KBBS",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche B",
                "acc_code" => "22-12-04-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Long-term bank loan - Tranche C",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "acc_code" => "22-13-00-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Long-term bank loan - Tranche C - BJBS",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche C",
                "acc_code" => "22-13-01-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Long-term bank loan - Tranche C - SMI",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche C",
                "acc_code" => "22-13-02-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Long-term bank loan - Tranche C - BMI",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche C",
                "acc_code" => "22-13-03-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Long-term bank loan - Tranche C - KBBS",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche C",
                "acc_code" => "22-13-04-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Long-term bank loan - Tranche D",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "acc_code" => "22-14-00-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Long-term bank loan - Tranche D - BJBS",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "sub_parent" => "Long-term bank loan - Tranche D",
                "acc_code" => "22-14-01-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Long-term bank loan - Tranche E",
                "account_type" => "Liabilities",
                "parent" => "Long-term bank loan",
                "acc_code" => "22-15-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "D2",
                "name" => "Due to related party",
                "acc_code" => "22-20-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-00",
                "name" => "Due to related party - ",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "acc_code" => "22-21-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-01",
                "name" => "Due to related party - Yayasan Cinta Keluarga Lebak Bulus",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-01-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-02",
                "name" => "Due to related party - RMC Jakarta",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-02-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-03",
                "name" => "Due to related party - Yayasan Cinta Keluarga Serpong",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-03-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-04",
                "name" => "Due to related party - PT Sekolah Cikal",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-04-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-05",
                "name" => "Due to related party - KSO Bandung",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-05-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-06",
                "name" => "Due to related party - PT RMC",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-06-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-07",
                "name" => "Due to related party - Yayasan Cinta Keluarga Surabaya",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-07-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-08",
                "name" => "Due to related party - Yayasan Cinta Keluarga Setu",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-08-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-09",
                "name" => "Due to related party - interco Yayasan Cinta Keluarga",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-09-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-10",
                "name" => "Due to related party - PT Cikal Edukasi Surabaya",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-09-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-11",
                "name" => "Due to related party - PT Cikal Amri",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-10-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-12",
                "name" => "Due to related party - PT SID",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-11-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-13",
                "name" => "Due to related party - YGB",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-12-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-10-14",
                "name" => "Due to related party - PT Amri Margatama",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party",
                "acc_code" => "22-21-13-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-20-00",
                "name" => "Due to related party - SHL",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "-",
                "acc_code" => "22-22-00-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-20-01",
                "name" => "Due to related party - SHL - NQS",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party - SHL",
                "acc_code" => "22-22-01-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-20-02",
                "name" => "Due to related party - SHL - DKS",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party - SHL",
                "acc_code" => "22-22-02-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-20-03",
                "name" => "Due to related party - SHL - HKS",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party - SHL",
                "acc_code" => "22-22-03-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-20-20-04",
                "name" => "Due to related party - SHL - AT",
                "account_type" => "Liabilities",
                "parent" => "Due to related party",
                "sub_parent" => "Due to related party - SHL",
                "acc_code" => "22-22-04-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "D3",
                "name" => "Leasing - long-term",
                "acc_code" => "22-30-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-30-00-00",
                "name" => "Leasing - long-term",
                "account_type" => "Liabilities",
                "parent" => "Leasing - long-term",
                "acc_code" => "22-31-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "D4",
                "name" => "Post employement benefit obligation",
                "acc_code" => "22-40-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "22-40-00-00",
                "name" => "Post employement benefit obligation",
                "account_type" => "Liabilities",
                "parent" => "Post employement benefit obligation",
                "acc_code" => "22-41-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "E1",
                "name" => "Equity",
                "acc_code" => "31-10-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-10-00-00",
                "name" => "Initial shared capital",
                "account_type" => "Equity",
                "parent" => "Initial shared capital",
                "acc_code" => "31-11-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-00",
                "name" => "Share paid-in capital",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "acc_code" => "31-12-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-01",
                "name" => "Share paid-in capital - NQS",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-01-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-02",
                "name" => "Share paid-in capital - DKS",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-02-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-03",
                "name" => "Share paid-in capital - HA",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-03-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-04",
                "name" => "Share paid-in capital - RP",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-04-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-05",
                "name" => "Share paid-in capital - AT",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-05-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-06",
                "name" => "Share paid-in capital - IHH",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-06-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-07",
                "name" => "Share paid-in capital - HKS",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-07-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-08",
                "name" => "Share paid-in capital - IPK",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-08-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-09",
                "name" => "Share paid-in capital - RFR",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-09-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-20-00-10",
                "name" => "Share paid-in capital - FDR",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-10-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "name" => "Share paid-in capital - PT Sekolah Cikal",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-11-00",
                "entitas" => "PT-CES, PT-CA",
                "group" => "Neraca"
            ],
            [
                "name" => "Share paid-in capital - PT Amri Margatama",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-12-00",
                "entitas" => "PT-CA",
                "group" => "Neraca"
            ],
            [
                "name" => "Share paid-in capital - Yayasan Cinta Keluarga",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-13-00",
                "entitas" => "PT-CES, KSO",
                "site" => "RMC-BDG, SC-BDG",
                "group" => "Neraca"
            ],
            [
                "name" => "Investment Contribution AT",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-14-00",
                "entitas" => "KSO",
                "site" => "RMC-BDG, SC-BDG",
                "group" => "Neraca"
            ],
            [
                "name" => "Investment Contribution WM",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-15-00",
                "entitas" => "KSO",
                "site" => "RMC-BDG, SC-BDG",
                "group" => "Neraca"
            ],
            [
                "name" => "Investment Contribution PT RMC",
                "account_type" => "Equity",
                "parent" => "Share paid-in capital",
                "sub_parent" => "Share paid-in capital",
                "acc_code" => "31-12-16-00",
                "entitas" => "KSO",
                "site" => "RMC-BDG, SC-BDG",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-30-00-00",
                "name" => "Additional paid-in capital",
                "account_type" => "Equity",
                "acc_code" => "31-13-00-00",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-30-00-01",
                "name" => "Additional paid-in capital - NQS",
                "account_type" => "Equity",
                "parent" => "Additional paid-in capital",
                "acc_code" => "31-13-01-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-30-00-02",
                "name" => "Additional paid-in capital - RP",
                "account_type" => "Equity",
                "parent" => "Additional paid-in capital",
                "acc_code" => "31-13-02-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-30-00-03",
                "name" => "Additional paid-in capital - AT",
                "account_type" => "Equity",
                "parent" => "Additional paid-in capital",
                "acc_code" => "31-13-04-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-30-00-04",
                "name" => "Additional paid-in capital - IHH",
                "account_type" => "Equity",
                "parent" => "Additional paid-in capital",
                "acc_code" => "31-13-05-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-30-00-05",
                "name" => "Additional paid-in capital - HKS",
                "account_type" => "Equity",
                "parent" => "Additional paid-in capital",
                "acc_code" => "31-13-06-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "30-30-00-06",
                "name" => "Additional paid-in capital - PT Inovasi Pintar Kreatif",
                "account_type" => "Equity",
                "parent" => "Additional paid-in capital",
                "acc_code" => "31-13-07-00",
                "entitas" => "PT-SC",
                "group" => "Neraca"
            ],
            [
                "name" => "Additional paid-in capital - PT Cikal Amri",
                "account_type" => "Equity",
                "parent" => "Additional paid-in capital",
                "acc_code" => "31-13-08-00",
                "entitas" => "PT-CES",
                "group" => "Neraca"
            ],
            [
                "gl_code" => "saldo laba",
                "name" => "Retained Earnings",
                "account_type" => "Equity",
                "acc_code" => "31-14-00-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Retained Earnings - as of previous period",
                "account_type" => "Equity",
                "parent" => "Retained Earnings",
                "acc_code" => "31-14-01-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Retained Earnings - current period",
                "account_type" => "Equity",
                "parent" => "Retained Earnings",
                "acc_code" => "31-14-02-00",
                "group" => "Neraca"
            ],
            [
                "name" => "Dividend",
                "account_type" => "Equity",
                "acc_code" => "31-15-00-00",
                "group" => "Neraca"
            ]
        ];

        $data = collect($data)->map(function ($item) {
            $accountType = $this->getAccountType($item["account_type"] ?? null);
            return [
//                    "gl_code" => "11-10-10-03",
//                    "name" => "Cash on hand - YCK Lebak Bulus - Sekolah",
//                    "account_type" => "Assets",
//                    "parent" => "Cash and cash equivalents",
//                    "sub_parent" => "Cash on hand",
//                    "acc_code" => "11-11-03-00",
//                    "entitas" => "YCK",
//                    "site" => "SC-LB",
//                    "group" => "Neraca"
                "account_subtype_id" => $this->verifyString($item["parent"] ?? null),
                "detail_type_id" => $this->verifyString($item["sub_parent"] ?? null),
                "account_type" => $accountType,
                "name" => $item["name"],
                "accounting_code" => $item["acc_code"] ?? null,
                "coa_business_locations" => $this->getCoaLocation($item),
                'depreciation_period' => $item['depreciation_period'] ?? null,
                'group'=> $item['group'] ?? null,
                "gl_code" => $item["gl_code"] ?? null,

            ];
        })->toArray();
        return $data;

    }

    public function verifyString($str)
    {
        if (blank($str) || $str == '-') {
            return null;
        }
        return $str;
    }

    public function strTolower($str)
    {
        $str = $this->verifyString($str);
        return strtolower($str);
    }

    public function getAccountType($str)
    {
        $str = $this->strTolower($str);
        if (blank($str)) {
            return null;
        }
        if ($str == 'other income') {
            $str = 'other incomes';
            $str = str_replace(' ', '_', $str);
        } elseif ($str == 'liabilities') {
            $str = 'liability';
        } elseif ($str == 'expenses') {
            $str = 'expense';
        } elseif ($str == 'assets') {
            $str = 'asset';
        } elseif ($str == 'other expenses') {
            $str = 'other expense';
        }

        $str = str_replace(' ', '_', $str);

        $account_types = AccountType::getTypes();
        return collect($account_types)->where('id', $str)->first()->id;
    }

    public function getCoaLocation($item)
    {
        if (blank($item["entitas"] ?? null)) {
            return null;
        }

        $entities = $this->stringLocationToArray(($item['entitas'] ?? null));
        $sites = $this->stringLocationToArray($item['site'] ?? null);


        $businessLocations = BusinessLocation::query()
            ->whereIn("alias", $entities)
            ->when(!blank($sites), function ($query) use ($sites) {
                return $query->with([
                    'businessEntities' => function ($query) use ($sites) {
                        return $query->whereIn("alias", $sites);
                    }
                ]);
            })
            ->get();

        $dataLocation = [];
        foreach ($businessLocations as $businessLocation) {
            if (blank($businessLocation->businessEntities)) {
                $dataLocation[] = [
                    "business_entities_id" => $businessLocation->id,
                    "entity_alias" => $businessLocation->alias,
                ];
            } else {
                foreach ($businessLocation->businessEntities as $businessEntity) {
                    $dataLocation[] = [
                        "business_entities_id" => $businessLocation->id,
                        "entity_alias" => $businessLocation->alias,
                        "business_sites_id" => $businessEntity->id,
                        "site_alias" => $businessEntity->alias,
                    ];
                }
            }
        }

        return $dataLocation;
    }

    public function stringLocationToArray($str)
    {
        if (blank($str)) {
            return null;
        }
        $parts = explode(",", $str);
        $cleanedArray = array_map('trim', $parts);

        return $cleanedArray;
    }
}
