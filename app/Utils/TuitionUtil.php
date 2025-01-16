<?php
namespace App\Utils;
use App\Tuition;
use Carbon\Carbon;

class TuitionUtil extends Util
{
    public function getData($businessId)
    {
        $query = Tuition::query()
            ->select([
                'tuitions.*',
                'bl.name as location_name',
                'bls.name as site_name',
                'bu.name as unit_name'
            ])
            ->join('business_locations as bl', 'tuitions.business_location_id', '=', 'bl.id')
            ->join('business_locations_sites as bls', 'tuitions.business_locations_sites_id', '=', 'bls.id')
            ->join('business_units as bu', 'tuitions.business_units_id', '=', 'bu.id')
            ->join('business as b', 'tuitions.business_id', '=', 'b.id')
            ->where('b.id', $businessId);

        // Filter berdasarkan date range dari daterangepicker
        if (!empty(request('start_date')) && !empty(request('end_date'))) {
            $start_date = Carbon::parse(request('start_date'))->format('Y-m-d');
            $end_date = Carbon::parse(request('end_date'))->format('Y-m-d');


            $query->whereBetween('tuitions.invoice_date', [$start_date, $end_date]);

        }

        // Filter lainnya tetap sama
        if (request('location_id')) {
            $query->where('tuitions.business_location_id', request('location_id'));
        }

        if (request('site_id')) {
            $query->where('tuitions.business_locations_sites_id', request('site_id'));
        }

        if (request('unit_id')) {
            $query->where('tuitions.business_units_id', request('unit_id'));
        }

        return $query;
    }

}


