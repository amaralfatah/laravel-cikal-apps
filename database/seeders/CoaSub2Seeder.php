<?php

namespace Database\Seeders;

use App\BusinessEntities;
use App\BusinessUnits;
use App\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaSub;

class CoaSub2Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            try {
                $contents = File::get('database/seeders/data/SubCoaMasterData.json');
                $coaSubs = json_decode(json: $contents, associative: true);

                DB::beginTransaction();
                $this->createCoaSub($coaSubs);
                DB::commit();
            }catch (\Exception $e){
                DB::rollBack();
                dd($e->getMessage());
            }
        }
    
    public function createCoaSub($coaSubs){
        $businessId = 1;
        
        foreach ($coaSubs as $coaSub){
            $coaId = $this->getCoa($coaSub['gl_code']);
            $getCategoryId = $this->getCategory($coaSub['department']);
            $businessEntityId = $this->getEntity($coaSub['entity']);
            $businessSiteId = $this->getSite($businessEntityId,$coaSub['site']);
            $businessUnitId = $this->getUnit($businessSiteId, $coaSub['unit']);

            $this->command->info('----------------------------------------------');
            $this->command->info('Seeder Permission Sub coa');
            $this->command->info(
                $coaSub['entity'] . ', '.
                $coaSub['site'] . ', '.
                $coaSub['unit'] . ', '.
                $coaSub['gl_code'] . ', '.
                $coaSub['name']
            );
                if(!blank($coaId)){
                    $site = [
                        'business_entities_id' => $businessEntityId,
                        'business_sites_id'    => $businessSiteId,
                        'business_units_id'    => $businessUnitId,
                        'categories_id'        => $getCategoryId ?? null,
                        'name'                 => $coaSub['name'],
                        'coa_id'               => $coaId,
                        'business_id'          => $businessId,
                    ];
                    $isCoaSubExist = $this->checkCoaSubExist($site);
                        if(!$isCoaSubExist){
                            CoaSub::create($site);
                        }
                }
            $this->command->info('Done');
            $this->command->info('----------------------------------------------');
        }
    }

    public function getCategory($name){
        if(blank($name)){
            return null;
        }
        $businessId = 1;
        $category = Category::query()->where('name', $name)->first();
        if (blank($category)){
//             $data = [
//                 'name' => $name,
//                 'business_id' => $businessId,
//                 'short_code' => $name,
// //                'category_type' =>

//             ];

//             $category = Category::create($data);
        $category = Category::query()->where('short_code', $name)->first();
        }
        return $category->id ?? null;
    }
    public function getCoa($glCode){
        if(blank($glCode)){
            return null;
        }
        $coa = ChartOfAccount::query()
            ->where('gl_code', $glCode)
            ->first();

        return $coa->id ?? null;
    }
    public function checkCoaSubExist($data){
        return CoaSub::query()
            ->where('business_entities_id', $data['business_entities_id'])
            ->where('business_sites_id', $data['business_sites_id'])
            ->where('business_units_id', $data['business_units_id'])
            ->where('categories_id', $data['categories_id'])
            ->where('name', $data['name'])
            ->where('coa_id', $data['coa_id'])
            ->where('business_id', $data['business_id'])
            ->exists();
}

    public function getEntity($alias){
        if(blank($alias)){
            return null;
        }
        $business = BusinessLocation::where('alias', $alias)->first();
        return $business->id ?? null;
    }
    public function getSite($businessEntityId, $alias){
        if(blank($alias)){
            return null;
        }
        $business = BusinessEntities::query()
            ->where('business_sites_id', $businessEntityId)
            ->where('alias', $alias)->first();
        return $business->id ?? null;
    }
    public function getUnit($businessSiteId, $name){
        if(blank($name)){
            return null;
        }
        $business = BusinessUnits::query()
            ->where('business_sites_id', $businessSiteId)
            ->where('name', $name)->first();
        if (!blank($businessSiteId)) {
            if (blank($business)) {
                $data = [
                    'business_sites_id' => $businessSiteId,
                    'share_rate' => 0,
                    'unit_school_type' => 0,
                    'name' => $name,
                ];

                $business = BusinessUnits::create($data);
            }
        }
        return $business->id ?? null;
    }
}