<?php

namespace Modules\Accounting\Services;

use DB;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Modules\Accounting\Entities\JournalEntry;

class JournalEntryService
{
    public function __construct()
    {
        //
    }

    public function journalEntryData(Request $request): Collection
    {
        $query = JournalEntry::query()
                           ->leftJoin ( "business_locations", "business_locations.id", "journal_entries.location_id" )
                           ->leftJoin ( "business_locations_sites", "business_locations_sites.id", "journal_entries.business_sites_id" )
                           ->leftJoin ( "business_units", "business_units.id", "journal_entries.business_units_id" )
                           ->where ( 'business_locations.business_id', session ( 'business.id' ) )
                           ->leftJoin ( "chart_of_accounts", "chart_of_accounts.id", "journal_entries.chart_of_account_id" )
                           ->leftJoin ( "account_subtypes", "account_subtypes.id", "chart_of_accounts.account_subtype_id" )
                           ->leftJoin ( "account_detail_types", "account_detail_types.id", "chart_of_accounts.detail_type_id" )
                           ->leftJoin ( "users", "users.id", "journal_entries.created_by_id" )
                           ->selectRaw ( "journal_entries.id,
                                journal_entries.created_by_id,
                                journal_entries.location_id,
                                journal_entries.created_at as date,
                                journal_entries.debit,
                                journal_entries.credit,
                                journal_entries.transaction_number,
                                business_locations.name business_location,
                                business_locations_sites.name entities_name,
                                business_units.name units_name,
                                chart_of_accounts.account_type,
                                chart_of_accounts.name account_name,
                                account_subtypes.name account_subtype,
                                account_detail_types.name account_detail_type
                                " )
                           ->addSelect(DB::raw ( "CONCAT(COALESCE(users.surname, ''),' ',COALESCE(users.first_name, ''),' ',COALESCE(users.last_name,'')) as created_by" ))
                           ->orderByDesc('journal_entries.created_at');

            if (isset(request()->business_sites_id)) {
                $query->where('journal_entries.business_sites_id', request()->business_sites_id);
            }

            if (isset(request()->location_id)) {
                $query->where('journal_entries.location_id', request()->location_id);
            }

            if (isset(request()->business_units_id)) {
                $query->where('journal_entries.business_units_id', request()->business_units_id);
            }

            if (isset(request()->chart_of_account_id)) {
                $query->where('journal_entries.chart_of_account_id', request()->chart_of_account_id);
            }
            
            if (isset(request()->start_date)) {
                $query->whereBetween('journal_entries.created_at', [request()->start_date.' 00:00:01', request()->end_date.' 23:59:59']);
            }

        return $query->get();
    }

    function oldData()
    {
        $data                = JournalEntry::leftJoin ( "business_locations", "business_locations.id", "journal_entries.location_id" )
                                           ->leftJoin ( "business_locations_sites", "business_locations_sites.id", "journal_entries.business_sites_id" )
                                           ->leftJoin ( "business_units", "business_units.id", "journal_entries.business_units_id" )
                                           ->where ( 'business_locations.business_id', session ( 'business.id' ) )
                                           ->leftJoin ( "chart_of_accounts", "chart_of_accounts.id", "journal_entries.chart_of_account_id" )
                                           ->leftJoin ( "account_subtypes", "account_subtypes.id", "chart_of_accounts.account_subtype_id" )
                                           ->leftJoin ( "account_detail_types", "account_detail_types.id", "chart_of_accounts.detail_type_id" )
                                           ->leftJoin ( "users", "users.id", "journal_entries.created_by_id" )
//                                           ->when ( $orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
//                                               $query->orderBy ( $orderBy, $orderByDir );
//                                           } )
//                                           ->when ( $end_date, function ($query) use ($start_date, $end_date) {
//                                               $query->whereBetween ( "journal_entries.date", [ $start_date, $end_date ] );
//                                           } )
//                                           ->when ( $location_id, function ($query) use ($location_id) {
//                                               $query->where ( "journal_entries.location_id", $location_id );
//                                           } )
//                                           ->when ( $chart_of_account_id, function ($query) use ($chart_of_account_id) {
//                                               $query->where ( "journal_entries.chart_of_account_id", $chart_of_account_id );
//                                           } )
//                                           ->when ( $search, function (Builder $query) use ($search) {
//                                               $query->where ( 'journal_entries.name', 'like', "%$search%" );
//                                               $query->orWhere ( 'journal_entries.id', 'like', "%$search%" );
//                                               $query->orWhere ( 'journal_entries.transaction_number', 'like', "%$search%" );
//                                               $query->orWhere ( 'business_locations.name', 'like', "%$search%" );
//                                               $query->orWhere ( 'business_locations_sites.name', 'like', "%$search%" );
//                                               $query->orWhere ( 'business_units.name', 'like', "%$search%" );;
//                                               $query->orWhere ( 'users.first_name', 'like', "%$search%" );
//                                               $query->orWhere ( 'users.last_name', 'like', "%$search%" );
//                                           } )
                                           ->selectRaw ( "journal_entries.id,
                                                journal_entries.created_by_id,
                                                journal_entries.location_id,
                                                journal_entries.date,
                                                journal_entries.debit,
                                                journal_entries.credit,
                                                journal_entries.transaction_number,
                                                business_locations.name business_location,
                                                business_locations_sites.name entities_name,
                                                business_units.name units_name,
                                                chart_of_accounts.account_type,
                                                chart_of_accounts.name account_name,
                                                concat(users.first_name,' ',users.last_name) created_by,
                                                account_subtypes.name account_subtype,
                                                account_detail_types.name account_detail_type
                                                " )->get ();
    }
}
