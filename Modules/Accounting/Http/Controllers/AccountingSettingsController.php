<?php

namespace Modules\Accounting\Http\Controllers;

use Modules\Accounting\Services\FlashService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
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

	public function detail_types()
	{
		$account_detail_types = AccountDetailType::forBusiness()->with('account_subtype')->get();

		$account_subtypes = AccountSubtype::forBusiness()->active()->get();

		return view('accounting::settings.detail_types.index', compact('account_detail_types', 'account_subtypes'));
	}

	public function store_detail_types(Request $request)
	{
		$validated = $request->validate([
			'account_subtype_id' => ['required'],
			'name'               => ['required'],
			'description'        => ['nullable'],
		]);

		$validated['active']      = $request->has('active');
		$validated['business_id'] = session('business.id');
		try {
			//ensure $validated attributes are in fillable array
			AccountDetailType::create($validated);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e)->redirectBackWithInput();
		}

		(new FlashService())->onSave();
		return back();
	}

	public function edit_detail_types($id)
	{
		$account_detail_type = AccountDetailType::forBusiness()->findOrfail($id);

		$account_subtypes = AccountSubtype::forBusiness()->active()->get();

		return view('accounting::settings.detail_types.edit', compact('account_detail_type', 'account_subtypes'));
	}

	public function update_detail_types(Request $request, $id)
	{
		$validated = $request->validate([
			'account_subtype_id' => ['required'],
			'name'               => ['required'],
			'description'        => ['nullable'],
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

	public function destroy_detail_type($id)
	{
		try {
			AccountDetailType::destroy($id);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e);
		}

		(new FlashService())->onDelete();

		return redirect()->back();
	}

	public function account_subtypes()
	{
		$account_subtypes = AccountSubtype::forBusiness()->orderBy('account_type')->get();

		$account_types = AccountType::getTypes();

		return view('accounting::settings.account_subtypes.index', compact('account_subtypes', 'account_types'));
	}

	public function store_account_subtypes(Request $request)
	{
		$validated = $request->validate([
			'account_type' => ['required'],
			'name'         => ['required'],
			'description'  => ['nullable'],
		]);

		$validated['active']      = $request->has('active');
		$validated['business_id'] = session('business.id');

		try {
			//ensure $validated attributes are in fillable array
			AccountSubtype::create($validated);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e)->redirectBackWithInput();
		}

		(new FlashService())->onSave();
		return back();
	}

	public function edit_account_subtypes($id)
	{
		$account_subtype = AccountSubtype::forBusiness()->findOrfail($id);

		$account_types = AccountType::getTypes();

		return view('accounting::settings.account_subtypes.edit', compact('account_subtype', 'account_types'));
	}

	public function update_account_subtypes(Request $request, $id)
	{
		$validated = $request->validate([
			'account_type' => ['required'],
			'name'         => ['required'],
			'description'  => ['nullable'],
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

	public function destroy_account_subtype($id)
	{
		try {
			AccountSubtype::destroy($id);
		} catch (\Exception $e) {
			return (new FlashService())->onException($e);
		}

		(new FlashService())->onDelete();

		return redirect()->back();
	}

	public function parentAccounts()
	{
		$accountTypes = AccountType::getTypes();

		return view('accounting::settings.parent_accounts.index', [
			'account_types' => $accountTypes
		]);
	}

	public function getParentAccountsDataTable(Request $request)
	{
		$request->validate([
			'account_type' => 'required',
		]);

		$query = ChartOfAccount::query()
			->with(['currency'])
			->forBusiness()
			->where('account_type', $request->account_type)
			->whereNull('parent_id')
			->when($request->filled('group'), function ($query) use ($request) {
				$query->where('group', $request->group);
			})
			->when($request->filled('input_search'), function ($query) use ($request) {
				$query->where('name', 'LIKE', '%' . $request->input_search . '%')
					->orWhere('gl_code', 'LIKE', '%' . $request->input_search . '%')
					->orWhere('accounting_code', 'LIKE', '%' . $request->input_search . '%');
			});

		return datatables()->of($query)
			->addColumn('action', function ($row) {
				return view('accounting::partials.datatables.coa.action_parent', compact('row'))->render();
			})
			->editColumn('account_type', function ($row) {
				return $row->account_type_label;
			})
			->addColumn('opening_balance', function ($row) {
				return format_currency($row->opening_balance);
			})
			->addColumn('current_balance', function ($row) {
				return format_currency($row->current_balance);
			})
			->addColumn('currency_code', function ($row) {
				return $row->currency->code;
			})
			->editColumn('active', function ($row) {
				return view('accounting::partials.datatables.coa.active', compact('row'))->render();
			})
			->editColumn('allow_manual', function ($row) {
				return view('accounting::partials.datatables.coa.manual', compact('row'))->render();
			})
			->rawColumns(['action', 'name', 'account_type', 'active', 'allow_manual', 'currency_code'])
			->make(true);
	}

	public function subParentAccounts()
	{
		return view('accounting::settings.sub_parent_accounts.index');
	}

	public function getSubParentAccountsDataTable(Request $request)
	{
		$query = ChartOfAccount::query()
			->with(['currency'])
			->forBusiness()
			->whereNotNull('parent_id')
			->whereNull('sub_parent_id')
			->when($request->filled('account_type'), function ($query) use ($request) {
				$query->where('account_type', $request->account_type);
			})
			->when($request->filled('group'), function ($query) use ($request) {
				$query->where('group', $request->group);
			})
			->when($request->filled('input_search'), function ($query) use ($request) {
				$query->where('name', 'LIKE', '%' . $request->input_search . '%')
					->orWhere('gl_code', 'LIKE', '%' . $request->input_search . '%')
					->orWhere('accounting_code', 'LIKE', '%' . $request->input_search . '%');
			});

		return datatables()->of($query)
			->addColumn('action', function ($row) {
				return view('accounting::partials.datatables.coa.action_parent', compact('row'))->render();
			})
			->editColumn('account_type', function ($row) {
				return $row->account_type_label;
			})
			->addColumn('parent_account', function ($row) {
				return $row->parent ? $row->parent->name : null;
			})
			->addColumn('opening_balance', function ($row) {
				return format_currency($row->opening_balance);
			})
			->addColumn('current_balance', function ($row) {
				return format_currency($row->current_balance);
			})
			->addColumn('currency_code', function ($row) {
				return $row->currency->code;
			})
			->editColumn('active', function ($row) {
				return view('accounting::partials.datatables.coa.active', compact('row'))->render();
			})
			->editColumn('allow_manual', function ($row) {
				return view('accounting::partials.datatables.coa.manual', compact('row'))->render();
			})
			->rawColumns(['action', 'name', 'account_type', 'active', 'allow_manual', 'currency_code'])
			->make(true);
	}
}
