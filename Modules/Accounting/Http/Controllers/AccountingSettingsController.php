<?php

namespace Modules\Accounting\Http\Controllers;

use Modules\Accounting\Services\FlashService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Modules\Accounting\Entities\AccountDetailType;
use Modules\Accounting\Entities\AccountSubtype;
use Modules\Accounting\Entities\AccountType;
use Modules\Accounting\Entities\ChartOfAccount;

class AccountingSettingsController extends Controller
{
	public function accountSubtypeSearchDropdown($accountType)
	{
		$account_subtypes = AccountSubtype::where('account_type', $accountType)->pluck('name', 'id');
		return View::make('accounting::settings.account_subtypes.subtype_dropdown')
			->with(compact('account_subtypes'))
			->render();
	}

	public function searchDropdownDeetailTypes($id)
	{
		$account_detail_types = AccountDetailType::forBusiness()->where('account_subtype_id', $id)->pluck('name', 'id');
		return View::make('accounting::settings.account_subtypes.detail_type_dropdown')
			->with(compact('account_detail_types'))
			->render();
	}

	public function accountSubtypes()
	{
		$accountTypes = AccountType::getTypes();

		return view('accounting::settings.account_subtypes.index', [
			'account_types' => $accountTypes
		]);
	}

	public function getAccountSubtypesDataTable(Request $request)
	{
		$request->validate([
			'account_type' => 'required',
		]);

		$query = AccountSubtype::forBusiness()
			->where('account_type', $request->account_type)
			->when($request->filled('input_search'), function ($query) use ($request) {
				$query->where('name', 'LIKE', '%' . $request->input_search . '%')
					->orWhere('accounting_code', 'LIKE', '%' . $request->input_search . '%');
			});

		return datatables()->of($query)
			->addColumn('action', function ($row) {
				return view('accounting::partials.datatables.account_subtypes.action', compact('row'))->render();
			})
			->editColumn('active', function ($row) {
				return $row->active
					? '<span class="label label-success btn-xs">' . trans_choice('accounting::lang.yes', 1) . '</span>'
					: '<span class="label label-danger btn-xs">' . trans_choice('accounting::lang.no', 1) . '</span>';
			})
			->rawColumns(['action', 'active'])
			->make(true);
	}

	public function getAccountSubtypeOptions(Request $request)
	{
		$request->validate([
			'account_type' => 'nullable',
		]);

		$results = AccountSubtype::select(['account_subtypes.*'])
			->addSelect(DB::raw('IF(accounting_code IS NULL, CONCAT(name, " (-)"), CONCAT(name, " (", accounting_code, ")")) as label'))
			->forBusiness()
			->when($request->filled('account_type'), function ($query) use ($request) {
				$query->where('account_type', $request->account_type);
			})
			->when($request->filled('search'), function ($query) use ($request) {
				$query->where(function ($query) use ($request) {
					$query->where('name', 'LIKE', '%' . $request->search . '%')
						->orWhere('accounting_code', 'LIKE', '%' . $request->search . '%')
						->orWhereRaw('CONCAT(name, " (", accounting_code, ")") LIKE ?', ['%' . $request->search . '%']);
				});
			})
			->orderBy('accounting_code')
			->orderBy('name')
			->paginate($request->size ?? 99999999);

		return response()->json(['data' => $results]);
	}

	public function storeAccountSubtypes(Request $request)
	{
		$validated = $request->validate([
			'account_type' => ['required'],
			'name' => ['required'],
			'accounting_code' => ['nullable'],
			'description' => ['nullable'],
		]);

		$validated['active'] = $request->has('active');
		$validated['business_id'] = session('business.id');

		try {
			AccountSubtype::create($validated);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e)->redirectBackWithInput();
		}

		(new FlashService())->onSave();
		return back();
	}

	public function editAccountSubtypes($id)
	{
		$accountSubtype = AccountSubtype::forBusiness()->findOrfail($id);
		$accountTypes = AccountType::getTypes();

		$selectedAccountType = null;
		if (old('account_type', $accountSubtype->account_type)) {
			$selectedAccountType = old('account_type', $accountSubtype->account_type);
		}

		return view('accounting::settings.account_subtypes.edit', [
			'account_subtype' => $accountSubtype,
			'account_types' => $accountTypes,
			'selected_account_type' => $selectedAccountType
		]);
	}

	public function updateAccountSubtypes(Request $request, $id)
	{
		$validated = $request->validate([
			'account_type' => ['required'],
			'name' => ['required'],
			'accounting_code' => ['nullable'],
			'description' => ['nullable'],
		]);

		$validated['active'] = $request->has('active');

		try {
			AccountSubtype::forBusiness()->findOrFail($id)->update($validated);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e)->redirectBackWithInput();
		}

		(new FlashService())->onSave();

		return redirect('accounting/settings/account_subtypes');
	}

	public function destroyAccountSubtypes($id)
	{
		try {
			AccountSubtype::destroy($id);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e);
		}

		(new FlashService())->onDelete();

		return redirect()->back();
	}

	public function detailTypes()
	{
		return view('accounting::settings.detail_types.index');
	}

	public function getAccountDetailTypesDataTable(Request $request)
	{
		$request->validate([
			'account_type' => 'nullable',
			'account_subtype_id' => 'nullable',
		]);

		$query = AccountDetailType::forBusiness()
			->select(['account_detail_types.*', 'account_subtypes.name as account_subtype_name'])
			->leftJoin('account_subtypes', 'account_subtypes.id', '=', 'account_detail_types.account_subtype_id')
			->when($request->filled('account_type'), function ($query) use ($request) {
				$query->whereHas('account_subtype', function ($query) use ($request) {
					$query->where('account_type', $request->account_type);
				});
			})
			->when($request->filled('account_subtype_id'), function ($query) use ($request) {
				$query->where('account_detail_types.account_subtype_id', $request->account_subtype_id);
			})
			->when($request->filled('input_search'), function ($query) use ($request) {
				$query->where(function ($query) use ($request) {
					$query->where('account_detail_types.name', 'LIKE', '%' . $request->input_search . '%')
						->orWhere('account_subtype_name', 'LIKE', '%' . $request->input_search . '%')
						->orWhere('account_detail_types.accounting_code', 'LIKE', '%' . $request->input_search . '%');
				});
			})->groupBy('account_detail_types.id');

		return datatables()->of($query)
			->orderColumn('account_subtype', function ($query, $order) {
				$query->orderBy('account_subtype_name', $order);
			})
			->addColumn('account_subtype', function ($row) {
				return $row->account_subtype ? $row->account_subtype->name : '-';
			})
			->addColumn('action', function ($row) {
				return view('accounting::partials.datatables.account_detail_types.action', compact('row'))->render();
			})
			->editColumn('active', function ($row) {
				return $row->active
					? '<span class="label label-success btn-xs">' . trans_choice('accounting::lang.yes', 1) . '</span>'
					: '<span class="label label-danger btn-xs">' . trans_choice('accounting::lang.no', 1) . '</span>';
			})
			->rawColumns(['action', 'active'])
			->make(true);
	}

	public function storeDetailTypes(Request $request)
	{
		$validated = $request->validate([
			'account_subtype_id' => ['required'],
			'name' => ['required'],
			'accounting_code' => ['nullable'],
			'description' => ['nullable'],
		]);

		$validated['active']      = $request->has('active');
		$validated['business_id'] = session('business.id');

		try {
			// ensure $validated attributes are in fillable array
			AccountDetailType::create($validated);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e)->redirectBackWithInput();
		}

		(new FlashService())->onSave();
		return back();
	}

	public function editDetailTypes($id)
	{
		$accountDetailType = AccountDetailType::forBusiness()->findOrfail($id);

		$selectedAccountSubtype = null;
		if (old('account_subtype_id', $accountDetailType->account_subtype_id)) {
			$selectedAccountSubtype = AccountSubtype::forBusiness()->find(old('account_subtype_id', $accountDetailType->account_subtype_id));
		}

		return view('accounting::settings.detail_types.edit', [
			'account_detail_type' => $accountDetailType,
			'selected_account_subtype' => $selectedAccountSubtype
		]);
	}

	public function updateDetailTypes(Request $request, $id)
	{
		$validated = $request->validate([
			'account_subtype_id' => ['required'],
			'name' => ['required'],
			'accounting_code' => ['nullable'],
			'description' => ['nullable'],
		]);

		$validated['active'] = $request->has('active');

		try {
			AccountDetailType::forBusiness()->findOrFail($id)->update($validated);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e)->redirectBackWithInput();
		}

		(new FlashService())->onSave();

		return redirect('accounting/settings/detail_types');
	}

	public function destroyDetailTypes($id)
	{
		try {
			AccountDetailType::destroy($id);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e);
		}

		(new FlashService())->onDelete();

		return redirect()->back();
	}
}
