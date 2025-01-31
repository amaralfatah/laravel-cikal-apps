<?php

namespace App\Http\Controllers;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\User;
use App\Utils\ModuleUtil;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;
use Throwable;
use Yajra\DataTables\Facades\DataTables;
use App\Events\UserCreatedOrModified;
use App\Services\CoreServices;
use App\Transaction;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\Budget;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\TaxRate;
use Modules\AssetManagement\Entities\AssetTransaction;

class ManageUserController extends Controller
{
	protected coreServices $coreService;
	protected moduleUtil $moduleUtil;

	public function __construct(ModuleUtil $moduleUtil, coreServices $coreService)
	{
		$this->moduleUtil  = $moduleUtil;
		$this->coreService = $coreService;
	}

	/**
	 * Display a listing of the resource.
	 *
	 * @return Application|Factory|View
	 * @throws Exception
	 */
	public function index()
	{
		if (!auth()->user()->can('user.view') && !auth()->user()->can('user.create')) {
			abort(403, 'Unauthorized action.');
		}

		if (request()->ajax()) {
			$role_id = auth()->user()->roles->first()->id;
			$business_id = request()->session()->get('user.business_id');
			$user_id     = request()->session()->get('user.id');
			$query = User::where('business_id', $business_id)
				->user()
				->where('is_cmmsn_agnt', 0)
				->select([
					'id',
					'username',
					DB::raw("CONCAT(COALESCE(surname, ''), ' ', COALESCE(first_name, ''), ' ', COALESCE(last_name, '')) as full_name"),
					'email',
					'allow_login',
				]);

			$users = in_array($role_id, [1, 4, 6]) ? $query  : $query->where('id', $user_id);

			return Datatables::of($users)
				->editColumn('username', '{{$username}} @if(empty($allow_login)) <span class="label bg-gray">@lang("lang_v1.login_not_allowed")</span>@endif')
				->addColumn(
					'role',
					function ($row) {
						$role_name = $this->moduleUtil->getUserRoleName($row->id);

						return $role_name;
					}
				)
				->addColumn(
					'action',
					'@can("user.update")
                        <a href="{{action(\'App\Http\Controllers\ManageUserController@edit\', [$id])}}" class="btn btn-xs btn-primary"><i class="glyphicon glyphicon-edit"></i></a>
                        &nbsp;
                    @endcan
                    @can("user.view")
                    <a href="{{action(\'App\Http\Controllers\ManageUserController@show\', [$id])}}" class="btn btn-xs btn-info"><i class="fa fa-eye"></i></a>
                    &nbsp;
                    @endcan
                    @can("user.delete")
                        <button data-href="{{action(\'App\Http\Controllers\ManageUserController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_user_button"><i class="glyphicon glyphicon-trash"></i></button>
                    @endcan'
				)
				->filterColumn('full_name', function ($query, $keyword) {
					$query->whereRaw("CONCAT(COALESCE(surname, ''), ' ', COALESCE(first_name, ''), ' ', COALESCE(last_name, '')) like ?", ["%{$keyword}%"]);
				})
				->removeColumn('id')
				->rawColumns(['action', 'username'])
				->make(true);
		}

		return view('manage_user.index');
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Application|Factory|View
	 */
	public function create()
	{
		if (!auth()->user()->can('user.create')) {
			abort(403, 'Unauthorized action.');
		}

		$business_id = request()->session()->get('user.business_id');

		//Check if subscribed or not, then check for users quota
		if (!$this->moduleUtil->isSubscribed($business_id)) {
			return $this->moduleUtil->expiredResponse();
		} elseif (!$this->moduleUtil->isQuotaAvailable('users', $business_id)) {
			return $this->moduleUtil->quotaExpiredResponse('users', $business_id, action([\App\Http\Controllers\ManageUserController::class, 'index']));
		}

		$roles        = $this->getRolesArray($business_id);
		$username_ext = $this->moduleUtil->getUsernameExtension();
		$locations              = $this->coreService->entitiesForDropdown($business_id);
		$locationsEntities      = $this->coreService->sitesForDropdown($business_id);
		$locationsUnits         = $this->coreService->unitsForDropdown($business_id);
		$businessEntities = BusinessLocation::forDropdown($business_id);
		$coa = ChartOfAccount::forDropdown($business_id);
		$taxRates = TaxRate::forDropdown($business_id);
		//Get user form part from modules
		$form_partials = $this->moduleUtil->getModuleData('moduleViewPartials', ['view' => 'manage_user.create']);

		// return response()->json(['form' => $taxRates]);
		return view('manage_user.create')
			->with(compact('businessEntities', 'roles', 'username_ext', 'locations', 'form_partials', 'locationsEntities', 'locationsUnits', 'coa', 'taxRates'));
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  Request  $request
	 * @return Response
	 */
    public function store(Request $request)
    {
        if (!auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();

            // Set default values
            $request['status'] = $request->input('is_active', 'active');
            $request['business_id'] = auth()->user()->business_id;
            $request['user_type'] = 'user';
            $request['language'] = 'en';
            $request['is_cmmsn_agnt'] = 0;
            $request['allow_login'] = 1;

            // Process date and numbers
            if (!empty($request->input('dob'))) {
                $request['dob'] = $this->moduleUtil->uf_date($request->input('dob'));
            }

            $request['cmmsn_percent'] = !empty($request->input('cmmsn_percent')) ?
                $this->moduleUtil->num_uf($request->input('cmmsn_percent')) : 0;

            $request['max_sales_discount_percent'] = !is_null($request->input('max_sales_discount_percent')) ?
                $this->moduleUtil->num_uf($request->input('max_sales_discount_percent')) : null;

            // Log request data
            \Log::info('Request Data:', $request->all());

            $user = $this->moduleUtil->createUser($request);

            // Log created user
            \Log::info('Created user:', $user->toArray());

            event(new UserCreatedOrModified($user, 'added'));

            $output = [
                'success' => 1,
                'msg'     => __('user.user_added'),
                'redirect' => url('users'),
            ];

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => 0,
                'msg'     => config('app.debug') ? $e->getMessage() : __('messages.something_went_wrong'),
                'trace' => config('app.debug') ? $e->getTrace() : [],
            ];
        }

        return response()->json($output);
    }

	/**
	 * Display the specified resource.
	 *
	 * @param int $id
	 * @return Response
	 */
	public function show($id)
	{
		if (!auth()->user()->can('user.view')) {
			abort(403, 'Unauthorized action.');
		}

		$business_id = request()->session()->get('user.business_id');

		$user = User::where('business_id', $business_id)
			->with(['contactAccess'])
			->find($id);

		//Get user view part from modules
		$view_partials = $this->moduleUtil->getModuleData('moduleViewPartials', ['view' => 'manage_user.show', 'user' => $user]);

		$users = User::forDropdown($business_id, false);

		$activities = Activity::forSubject($user)
			->with(['causer', 'subject'])
			->latest()
			->get();

		return view('manage_user.show')->with(compact('user', 'view_partials', 'users', 'activities'));
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param int $id
	 * @return Response
	 */
	public function edit($id)
	{
		if (!auth()->user()->can('user.update')) {
			abort(403, 'Unauthorized action.');
		}

		$business_id = request()->session()->get('user.business_id');
		$user        = User::where('business_id', $business_id)
			->with(['contactAccess'])
			->findOrFail($id);

		$roles = $this->getRolesArray($business_id);

		$contact_access = $user->contactAccess->pluck('name', 'id')->toArray();


		if ($user->status == 'active') {
			$is_checked_checkbox = true;
		} else {
			$is_checked_checkbox = false;
		}

		$locations              = $this->coreService->entitiesForDropdown($business_id) ?? [];
		$locationsEntities      = $this->coreService->sitesForDropdown($business_id) ?? [];
		$locationsUnits         = $this->coreService->unitsForDropdown($business_id, true) ?? [];

		$permitted_locations = $user->permitted_locations();
		$permitted_locations_entities = $user->permitted_locations_entities();
		$permitted_locations_units = $user->permitted_locations_units();
		$username_ext        = $this->moduleUtil->getUsernameExtension();

		$businessLocations = BusinessUnits::query()
			->whereIn('id', is_array($permitted_locations_units) ? $permitted_locations_units  : [])
			->select(['id', 'alias', 'name', 'business_sites_id'])
			->with([
				'businessEntity' => function ($query) use ($permitted_locations_entities) {
					$query
						->whereIn('id', $permitted_locations_entities)
						->select('id', 'alias', 'name', 'business_sites_id');
				},
				'businessEntity.businessLocation' => function ($query) use ($permitted_locations) {
					$query->whereIn('id', $permitted_locations)
						->select('id', 'name', 'alias');
				}
			])->get();

		$userPermittedLocations = [];
		$unitPermissions = $user->permissions()->where('name', 'like', 'location_units.%')->get();
		foreach ($unitPermissions as $permission) {
			if (str_contains($permission->name, 'all_units_in_entity')) {
				$splitEntityId = explode(':', $permission->name);
				$entityId = !empty($splitEntityId[1]) ? $splitEntityId[1] : null;
				$entity = BusinessLocation::find($entityId);

				if($entity) {
					$userPermittedLocations[] = [
						'business_entities_id' => $entity->id,
						'business_sites_id' => 'all_sites_in_entity:' . $entity->id,
						'business_units_id' => 'all_units_in_entity:' . $entity->id,
						'entity_name' => $entity->name ?? null,
						'site_name' => 'All Sites',
						'unit_name' => 'All Units',
						'is_from_db' => true
					];
				}
			} else if (str_contains($permission->name, 'all_units_in_site')) {
				$splitSiteId = explode(':', $permission->name);
				$siteid = !empty($splitSiteId[1]) ? $splitSiteId[1] : null;
				$site = BusinessEntities::with('businessLocation')->find($siteid);

				if($site) {
					$userPermittedLocations[] = [
						'business_entities_id' => $site->business_sites_id,
						'business_sites_id' => $site->id,
						'business_units_id' => 'all_units_in_site:' . $site->id,
						'entity_name' => $site->businessLocation->name ?? null,
						'site_name' => $site->name ?? null,
						'unit_name' => 'All Units',
						'is_from_db' => true
					];
				}
			} else {
				$splitUnitId = explode('.', $permission->name);
				$unitId = !empty($splitUnitId[1]) ? $splitUnitId[1] : null;
				$unit = BusinessUnits::with(['businessSite', 'businessSite.businessLocation'])->find($unitId);

				if($unit) {
					$userPermittedLocations[] = [
						'business_entities_id' => $unit->businessSite->businessLocation->id ?? null,
						'business_sites_id' => $unit->businessSite->id ?? null,
						'business_units_id' => $unit->id,
						'entity_name' => $unit->businessSite->businessLocation->name ?? null,
						'site_name' => $unit->businessSite->name ?? null,
						'unit_name' => $unit->name ?? null,
						'is_from_db' => true
					];
				}
			}
		}

		$coa = ChartOfAccount::forDropdown($business_id);
		$taxRates = TaxRate::forDropdown($business_id);
		$businessEntities = BusinessLocation::forDropdown($business_id);

		//Get user form part from modules
		$form_partials = $this->moduleUtil->getModuleData('moduleViewPartials', ['view' => 'manage_user.edit', 'user' => $user]);

		return view('manage_user.edit')
			->with(compact(
				'businessEntities',
				'userPermittedLocations',
				'roles',
				'user',
				'permitted_locations_units',
				'locationsUnits',
				'locationsEntities',
				'permitted_locations_entities',
				'contact_access',
				'is_checked_checkbox',
				'locations',
				'permitted_locations',
				'form_partials',
				'username_ext',
				'coa',
				'taxRates'
			));
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  Request  $request
	 * @param  int  $id
	 * @return Response
	 * @throws Throwable
	 */
	public function update(Request $request, $id)
	{
		//Disable in demo

		$notAllowed = $this->moduleUtil->notAllowedInDemo();
		if (!empty($notAllowed)) {
			return $notAllowed;
		}

		if (!auth()->user()->can('user.update')) {
			abort(403, 'Unauthorized action.');
		}

		try {
			$user_data = $request->only([
				'surname',
				'first_name',
				'last_name',
				'email',
				'selected_contacts',
				'marital_status',
				'blood_group',
				'contact_number',
				'fb_link',
				'twitter_link',
				'social_media_1',
				'social_media_2',
				'permanent_address',
				'current_address',
				'guardian_name',
				'custom_field_1',
				'custom_field_2',
				'activeHidden',
				'allowLoginHidden',
				'custom_field_3',
				'custom_field_4',
				'id_proof_name',
				'id_proof_number',
				'cmmsn_percent',
				'gender',
				'max_sales_discount_percent',
				'family_number',
				'alt_number',
			]);
			$user_data['status'] = !empty($request->input('is_active')) ? 'active' : 'inactive';
			$business_id         = request()->session()->get('user.business_id');

			if (!isset($user_data['selected_contacts'])) {
				$user_data['selected_contacts'] = 0;
			}

			if (empty($request->input('allow_login'))) {
				$user_data['username']    = null;
				$user_data['password']    = null;
				$user_data['allow_login'] = 0;
			} else {
				$user_data['allow_login'] = 1;
			}

			if (!empty($request->input('password'))) {
				$user_data['password'] = $user_data['allow_login'] == 1 ? Hash::make($request->input('password')) : null;
			}

			//Sales commission percentage
			$user_data['cmmsn_percent'] = !empty($user_data['cmmsn_percent']) ? $this->moduleUtil->num_uf($user_data['cmmsn_percent']) : 0;

			$user_data['max_sales_discount_percent'] = !is_null($user_data['max_sales_discount_percent']) ? $this->moduleUtil->num_uf($user_data['max_sales_discount_percent']) : null;

			if (!empty($request->input('dob'))) {
				$user_data['dob'] = $this->moduleUtil->uf_date($request->input('dob'));
			}

			if (!empty($request->input('bank_details'))) {
				$user_data['bank_details'] = json_encode($request->input('bank_details'));
			}

			DB::beginTransaction();

			if ($user_data['allow_login'] && $request->has('username')) {
				$user_data['username'] = $request->input('username');
				$ref_count             = $this->moduleUtil->setAndGetReferenceCount('username');
				if (blank($user_data['username'])) {
					$user_data['username'] = $this->moduleUtil->generateReferenceNumber('username', $ref_count);
				}

				$username_ext = $this->moduleUtil->getUsernameExtension();
				if (!empty($username_ext)) {
					$user_data['username'] .= $username_ext;
				}
			}

			$user = User::where('business_id', $business_id)
				->findOrFail($id);
			// -- Business Entities
			$user_data['business_entities_id'] = $request->entities_id;
			// $user_data['business_entities_id'] = $request->business_entities_id;
			// -- Business Sites
			$user_data['business_sites_id'] = $request->sites_id;
			// $user_data['business_sites_id'] = $request->business_sites_id;
			// -- business Units
			$user_data['business_units_id'] = $request->units_id;
			// $user_data['business_units_id'] = $request->business_units_id;

			$user->update($user_data);
			$role_id       = $request->input('role');
			$user_role     = $user->roles->first();
			$previous_role = !empty($user_role->id) ? $user_role->id : 0;

			if ($previous_role != $role_id) {
				$is_admin   = $this->moduleUtil->is_admin($user);
				$all_admins = $this->getAdmins();
				//If only one admin then can not change role
				if ($is_admin && count($all_admins) <= 1) {
					throw new Exception(__('lang_v1.cannot_change_role'));
				}
				if (!empty($previous_role)) {
					$user->removeRole($user_role->name);
				}

				$role = Role::findOrFail($role_id);
				$user->assignRole($role->name);
			}

			//Grant Location permissions
			$this->moduleUtil->giveLocationPermissions($user, $request);
			// $test = $this->moduleUtil->giveLocationPermissions($user, $request);
			// return response()->json(['grant_loccation_peermission' => $test]);			//Assign selected contacts
			if ($user_data['selected_contacts'] == 1) {
				$contact_ids = $request->get('selected_contact_ids');
			} else {
				$contact_ids = [];
			}
			$user->contactAccess()->sync($contact_ids);

			//Update module fields for user
			$this->moduleUtil->getModuleData('afterModelSaved', ['event' => 'user_saved', 'model_instance' => $user]);

			$this->moduleUtil->activityLog($user, 'edited', null, ['name' => $user->user_full_name]);

			event(new UserCreatedOrModified($user, 'updated'));
			// return response()->json(['res' => $request->all()]);
			$output = [
				'success' => 1,
				'msg'     => __('user.user_added'),
				'redirect' => url('users'),
			];

			DB::commit();
		} catch (Exception $e) {
			DB::rollBack();

			\Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

			$output = [
				'success' => 0,
				'msg'     => $e->getMessage() . $e->getFile(),
			];
		}


		return response()->json($output);

		//		return redirect ( 'users' )->with ( 'status', $output );
	}

	private function getAdmins()
	{
		$business_id = request()->session()->get('user.business_id');
		$admins      = User::role('Admin#' . $business_id)->get();

		return $admins;
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param int $id
	 * @return Response
	 */
	public function destroy($id)
	{
		//Disable in demo
		$notAllowed = $this->moduleUtil->notAllowedInDemo();
		if (!empty($notAllowed)) {
			return $notAllowed;
		}

		if (!auth()->user()->can('user.delete')) {
			abort(403, 'Unauthorized action.');
		}

		if (request()->ajax()) {
			try {
				$business_id = request()->session()->get('user.business_id');

				$user = User::where('business_id', $business_id)
					->findOrFail($id);

				$budgetTr = Budget::query()->where('created_by', $id)->first();
				$assetTr = AssetTransaction::query()->where('receiver', $id)->first();
				$tr =  Transaction::query()->where('created_by', $id)->first();
				if (!empty($tr) || !empty($assetTr) || !empty($budgetTr)) {
					$output = [
						'success' => false,
						'msg'     => __('User cannot be deleted, user ID already in transaction'),
					];
				} else {
					$this->moduleUtil->activityLog($user, 'deleted', null, ['name' => $user->user_full_name, 'id' => $user->id]);

					$user->delete();
					event(new UserCreatedOrModified($user, 'deleted'));

					$output = [
						'success' => true,
						'msg'     => __('user.user_delete_success'),
					];
				}
			} catch (Exception $e) {
				\Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

				$output = [
					'success' => false,
					'msg'     => __('messages.something_went_wrong'),
				];
			}

			return $output;
		}
	}

	/**
	 * Retrives roles array (Hides admin role from non admin users)
	 *
	 * @param int $business_id
	 * @return array $roles
	 */
	private function getRolesArray($business_id)
	{
		$roles_array = Role::where('business_id', $business_id)->get()->pluck('name', 'id');
		$roles       = [];

		$is_admin = $this->moduleUtil->is_admin(auth()->user(), $business_id);

		foreach ($roles_array as $key => $value) {
			if (!$is_admin && $value == 'Admin#' . $business_id) {
				continue;
			}
			$roles[$key] = str_replace('#' . $business_id, '', $value);
		}

		return $roles;
	}

	/**
	 * Signes in from user id
	 *
	 * @param int $id
	 */
	public function signInAsUser($id)
	{
		if (!auth()->user()->can('superadmin') && empty(session('previous_user_id'))) {
			abort(403, 'Unauthorized action.');
		}

		$user_id  = auth()->user()->id;
		$username = auth()->user()->username;
		session()->flush();

		if (request()->has('save_current')) {
			session(['previous_user_id' => $user_id, 'previous_username' => $username]);
		}

		Auth::loginUsingId($id);

		return redirect()->route('home');
	}
}
