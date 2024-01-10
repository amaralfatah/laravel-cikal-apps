<?php

namespace Database\Seeders;

use App\Enums\COAEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\ChartOfAccount;

class ChartOfAccountSeederBackup extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public $fillable = [
        'id',
        'reconcile_opening_balance',
        'name',
        'parent_id',
        'gl_code',
        'account_type',
        'allow_manual',
        'active',
        'notes',
        'business_id',
        'opening_balance',
        'currency_id',
        'payment_type_id',
        'account_subtype_id',
        'detail_type_id',
        'business_entities_id',
        'business_units_id',
        'business_sites_id',
        'entity_type'
    ];

    public function run()
    {
        DB::beginTransaction();
        try {
            $units = \App\BusinessUnits::query()
                ->select(['id', 'business_sites_id'])
                ->whereHas('businessEntity')
                ->with([
                        'businessEntity:id,business_sites_id',
                        'businessEntity.businessLocation:id']
                )
                ->get();

            $entityTypes = [COAEnum::PT, COAEnum::YAYASAN];

            $coaDefaults = $this->getCoaDefault();
//            foreach ($units as $unit) {
//                $this->create(
//                    coaDefaults: $coaDefaults,
//                    entity: $unit->businessEntity->businessLocation->id,
//                    site: $unit->businessEntity->id,
//                    unit: $unit->id,
//                    entityType: null
//                );
//            }

            foreach ($entityTypes as $entityType) {
                $this->create(
                    coaDefaults: $coaDefaults,
                    entity: null,
                    site: null,
                    unit: null,
                    entityType: $entityType
                );
            }

            ChartOfAccount::query()->whereNull('entity_type')->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }


    }


    public function create($coaDefaults, $entity, $site, $unit, $entityType)
    {

        foreach ($coaDefaults as $coaDefault) {

            $coa = $this->createCOA($coaDefault,$entityType, $entity, $site, $unit);
            if ($coaDefault->childrens ?? false) {
                foreach ($coaDefault->childrens as $coaDefaultChild) {
                    $this->createCOA($coaDefaultChild,$entityType, $entity, $site, $unit, $coa->id ?? null);
                }
            }
        }
    }

    public function createCOA($coaDefault,$entityType, $entity, $site, $unit, $parentId = false)
    {

        $isExist = ChartOfAccount::query()
            ->where('gl_code', $coaDefault->gl_code)
            ->where('business_id', 1)
            ->where('business_entities_id', $entity)
            ->where('business_sites_id', $site)
            ->where('business_units_id', $unit)
            ->where('entity_type', $entityType)
            ->exists();

        if (!$isExist) {
            $payload = collect($coaDefault)
                ->only($this->fillable)
                ->except(['id', 'created_at', 'deleted_at'])
                ->put('business_id', 1)
                ->put('business_entities_id', $entity)
                ->put('business_sites_id', $site)
                ->put('business_units_id', $unit)
                ->put('parent_id', $parentId ? $parentId : null)
                ->put('entity_type', $entityType ?? null)
                ->toArray();
            $coaReturn = ChartOfAccount::create($payload);
        }

        return $coaReturn ?? null;
    }

    public function getCoaDefault()
    {

        $default = ChartOfAccount::query()->first();
        $unit = $default?->business_units_id;

        return ChartOfAccount::query()
            ->select($this->fillable)
            ->where('business_units_id', $unit)
            ->whereHas('childrens')
            ->orWhereNull('parent_id')
            ->with(['childrens' => function ($q) {
                $q->select($this->fillable);
            }, 'childrens'])
            ->orderBy('created_at', 'ASC')
            ->get()
            ->makeHidden([
                'account_subtype',
                'last_reconcile_transaction_id',
                'current_balance',
                'name_with_subtype'
            ]);
    }
}
