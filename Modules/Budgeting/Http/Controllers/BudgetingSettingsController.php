<?php

namespace Modules\Budgeting\Http\Controllers;

use App\BusinessEntities;
use App\BusinessUnits;
use App\Http\Controllers\Controller;
use App\User;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Budgeting\Entities\BudgetUserPermissions;
use Illuminate\Http\Request;

class BudgetingSettingsController extends Controller
{
    public function index()
    {
        $business_id = auth()->user()->business_id;
        $businessEntities   = BusinessLocation::forDropdown($business_id);
        $businessSites      = BusinessEntities::forDropdown($business_id);
        $businessUnits      = BusinessUnits::forDropdown($business_id);
        $coa                = ChartOfAccount::forDropdown($business_id);
        $budgetOwner        = User::forDropdown($business_id);
        return view('budgeting::settings.index', compact('businessUnits', 'businessEntities', 'businessSites', 'budgetOwner'));
    }

    public function store(Request $request)
    {
         try {
            $input = $request->only([
                'business_entities_id', 'business_units_id', 'business_sites_id',
                'creator', 'owner', 'requester'
            ]);

            if ( isset($input['creator']) || isset($input['owner']) || isset($input['requester']) ){
                $input['creator'] = json_encode($input['creator']);
                $input['owner'] = json_encode($input['owner']);
                $input['requester'] = json_encode($input['requester']);
            }
            BudgetUserPermissions::create($input);
            $output = [
				'success' => 1,
				'msg'     => __ ( 'business.settings_updated_success' ),
			];
        } catch (\Exception $e) {
            \Log::emergency ( 'File:' . $e->getFile () . 'Line:' . $e->getLine () . 'Message:' . $e->getMessage () );

			$output = [
				'success' => 0,
				'msg'     => __ ( 'messages.something_went_wrong' ),
			];
        }
        return redirect ( 'budget/settings' )->with ( 'status', $output );
    }
}
