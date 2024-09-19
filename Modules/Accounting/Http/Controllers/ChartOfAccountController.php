<?php

namespace Modules\Accounting\Http\Controllers;

use AddBusinessIDBusinessEntitiesTables;
use App\Services\CoreServices;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use App\BusinessLocation;
use App\BusinessEntities;
use App\BusinessLocationSite;
use App\BusinessUnits;
use App\Enums\COAEnum;
use App\Transaction;
use Modules\Accounting\Entities\PaymentType;
use Modules\Accounting\Entities\Currency;
use Modules\Accounting\Services\FlashService;
use Modules\Accounting\Entities\PaymentDetail;
use App\Utils\Util;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Accounting\Entities\ChartOfAccount;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\AccountDetailType;
use Modules\Accounting\Entities\AccountSubtype;
use Modules\Accounting\Entities\AccountType;
use Modules\Accounting\Entities\CoaHasLocation;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Accounting\Exports\AccountingTableExport;
use PDF;
use Modules\Accounting\Services\AccountingService;
use Modules\Accounting\Services\Datatables\CoaDataTablesServices;

class ChartOfAccountController extends Controller
{
    public Util $commonUtil;
    public AccountingService $accountingService;
    public CoaDataTablesServices $coaDataTablesServices;

    public function __construct(Util $commonUtil, AccountingService $accountingService, CoaDataTablesServices $coaDataTablesServices)
    {
        $this->commonUtil = $commonUtil;
        $this->accountingService = $accountingService;
        $this->coaDataTablesServices = $coaDataTablesServices;
    }

    /**
     * Display a listing of the resource.
     * @return Application|Factory|View|JsonResponse
     * @throws Exception
     */
    public function index(Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        $entityType = $request->get('entity_type');

        if ($request->ajax()) {
            $query = $this->accountingService->coaData(request());
            return $this->coaDataTablesServices->dataTableCoa($query);
        }

        $business_locations = BusinessLocation::forDropdown($business_id, false);
        $businessSites = BusinessEntities::forDropdown($business_id, false);
        $businessUnits = BusinessUnits::forDropdown($business_id, false);
        $account_types = AccountType::getTypes();
        $account_subtypes = AccountSubtype::forBusiness()->active()->get();
        $account_detail_types = AccountDetailType::forBusiness()->active()->get();


        return view('accounting::chart_of_account.index', compact(
            'business_locations',
            'businessSites',
            'businessUnits',
            'account_types',
            'account_subtypes',
            'account_detail_types'
        ));
    }

    public function getCoaById($id)
    {
        return ChartOfAccount::select(['id', 'name', 'entity_type'])->where('id', $id)->first() ?? null;
    }

    private function get_account_chart_data(Request $request)
    {
        $perPage = $request->per_page;
        $orderBy = $request->order_by;
        $orderByDir = $request->order_by_dir;
        $search = $request->s;

        return ChartOfAccount::with('parent')
            ->with('account_detail_type')
            ->with('account_detail_type')
            ->with('currency')
            ->forBusiness(session('business.id'))
            ->when($orderBy, function (Builder $query) use ($orderBy, $orderByDir) {
                $query->orderBy($orderBy, $orderByDir);
            })->when($search, function (Builder $query) use ($search) {
                $query->where('name', 'like', "%$search%");
                $query->orWhere('gl_code', 'like', "%$search%");
            })->get();
    }

    /**Export the account data to file*/
    public function export(Request $request)
    {
        $fileName = trans_choice('accounting::general.chart_of_accounts_sheet', 1) . " (" . date('d-m-Y') . ")";

        switch ($request->type) {
            case 'csv':
                return Excel::download(new AccountingTableExport, $fileName . '.csv');
                break;

            case 'excel':
                return Excel::download(new AccountingTableExport, $fileName . '.xlsx');
                break;

            case 'excel_2007':
                return Excel::download(new AccountingTableExport, $fileName . '.xls');
                break;

            case 'pdf':
                $data = $this->get_account_chart_data($request);
                $pdf = PDF::loadView(theme_view_file('accounting::chart_of_account.accounts_chart_pdf'), compact('data'));
                return $pdf->download($fileName . '.pdf');
                break;

            default:
                return back()->with('error', 'An unsupported format was chosen');
                break;
        }
    }

    /**
     * @throws Exception
     */
    public function get_chart_of_accounts()
    {
        $query = ChartOfAccount::forBusiness(session('business.id'))->where('active', 1)->orderBy('gl_code');
        return datatables()->of($query)->editColumn('user', function ($data) {
            return $data->first_name . ' ' . $data->last_name;
        })->editColumn('action', function ($data) {
            $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';
            $action .= '<li><a href="' . url('accounting/chart_of_account/' . $data->id . '/show') . '" class="">' . trans_choice('accounting::lang.detail', 2) . '</a></li>';
            if (Auth::user()->hasPermissionTo('accounting.chart_of_accounts.edit')) {
                $action .= '<li><a href="' . url('accounting/chart_of_account/' . $data->id . '/edit') . '" class="">' . trans_choice('accounting::lang.edit', 2) . '</a></li>';
            }
            if (Auth::user()->hasPermissionTo('accounting.chart_of_accounts.destroy')) {
                $action .= '<li><a href="' . url('accounting/chart_of_account/' . $data->id . '/destroy') . '" class="confirm">' . trans_choice('accounting::lang.delete', 2) . '</a></li>';
            }
            $action .= "</ul></li></div>";
            return $action;
        })->editColumn('id', function ($data) {
            return '<a href="' . url('accounting/chart_of_account/' . $data->id . '/show') . '">' . $data->id . '</a>';
        })->editColumn('name', function ($data) {
            return '<a href="' . url('accounting/chart_of_account/' . $data->id . '/show') . '">' . $data->name . ' ' . $data->last_name . '</a>';
        })->editColumn('account_type', function ($data) {
            if ($data->account_type == "asset") {
                return trans_choice('accounting::general.asset', 1);
            }
            if ($data->account_type == "expense") {
                return trans_choice('accounting::general.expense', 1);
            }
            if ($data->account_type == "equity") {
                return trans_choice('accounting::general.equity', 1);
            }
            if ($data->account_type == "liability") {
                return trans_choice('accounting::general.liability', 1);
            }
            if ($data->account_type == "income") {
                return trans_choice('accounting::general.income', 1);
            }
        })->editColumn('allow_manual', function ($data) {
            if ($data->allow_manual == "1") {
                return trans_choice('accounting::lang.yes', 1);
            }
            if ($data->account_type == "0") {
                return trans_choice('accounting::lang.no', 1);
            }
        })->editColumn('active', function ($data) {
            if ($data->active == "1") {
                return trans_choice('accounting::lang.yes', 1);
            }
            if ($data->active == "0") {
                return trans_choice('accounting::lang.no', 1);
            }
        })->rawColumns(['id', 'name', 'action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $accountTypes = AccountType::getTypes();
        $currencies = Currency::orderBy('currency')->get();
        $paymentTypes = PaymentType::getTypesCollection();

        $selectedAccountSubtype = null;


        if (old('account_subtype_id')) {
            $selectedAccountSubtype = AccountSubtype::forBusiness()
                ->active()
                ->where('id', old('account_subtype_id'))
                ->first();
        }

        $selectedAccountDetailType = null;
        if (old('detail_type_id')) {
            $selectedAccountDetailType = AccountDetailType::forBusiness()
                ->active()
                ->where('id', old('detail_type_id'))
                ->first();
        }

        $selectedParentAccount = null;
        if (old('parent_id')) {
            $selectedParentAccount = ChartOfAccount::forBusiness()
                ->where('active', 1)
                ->where('id', old('parent_id'))
                ->first();

        }

        $business_id = request()->session()->get('user.business_id');
        $business_locations = BusinessLocation::forDropdown($business_id, false);

        return view(
            'accounting::chart_of_account.create',
            [
                'account_types' => $accountTypes,
                'currencies' => $currencies,
                'payment_types' => $paymentTypes,
                'selected_account_subtype' => $selectedAccountSubtype,
                'selected_account_detail_type' => $selectedAccountDetailType,
                'selected_parent_account' => $selectedParentAccount,
                'business_entities' => $business_locations
            ],
        );
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     * @throws \Throwable
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'group' => ['required'],
            'gl_code' => ['required', 'unique:chart_of_accounts,gl_code'],
            'accounting_code' => ['required', 'unique:chart_of_accounts,accounting_code'],
            'entity_type' => ['nullable', 'in:' . implode(',', [COAEnum::PT, COAEnum::YAYASAN])],
            'currency_id' => ['required'],
            'has_opening_balance' => ['nullable'],
            'opening_balance' => ['required_with:has_opening_balance', 'nullable', 'numeric'],
            'payment_type_id' => ['required_with:has_opening_balance'],
            'account_type' => ['required'],
            'account_subtype_id' => ['required'],
            'detail_type_id' => ['required'],
            'parent_id' => ['nullable'],
            'allow_manual' => ['nullable'],
            'notes' => ['nullable'],
        ], [
            'opening_balance.required_with' => 'The :attribute field is required.',
            'payment_type_id.required_with' => 'The payment type field is required.',
        ]);



        try {
            DB::transaction(function () use ($request) {
                $chart_of_account = new ChartOfAccount();
                $chart_of_account->name = $request->name;
                $chart_of_account->group = $request->group;
                $chart_of_account->parent_id = $request->parent_id;
                $chart_of_account->gl_code = $request->gl_code;
                $chart_of_account->accounting_code = $request->accounting_code;
                $chart_of_account->account_type = $request->account_type;
                $chart_of_account->allow_manual = $request->allow_manual;
                $chart_of_account->active = $request->active;
                $chart_of_account->notes = $request->notes;
                $chart_of_account->business_id = session('business.id');
                // $chart_of_account->opening_balance = $request->opening_balance ?: 0;
                $chart_of_account->currency_id = $request->currency_id;
                // $chart_of_account->payment_type_id = $request->payment_type_id ?: 1;
                $chart_of_account->save();

                // Coa Has Location
                $businessEntity = BusinessLocation::where('id', $request->business_entity)->first();
                $businessSite = BusinessLocationSite::where('id', $request->business_sites)->first();
                $businessUnit = BusinessUnits::where('id', $request->business_units)->first();

                $coa_has_location = new CoaHasLocation();
                $coa_has_location->coa_id = $chart_of_account->id;
                $coa_has_location->business_entities_id = $request->business_entity;
                $coa_has_location->entity_alias = $businessEntity->alias ?? null;
                $coa_has_location->business_sites_id = $request->business_sites;
                $coa_has_location->site_alias = $businessSite->alias ?? null;
                $coa_has_location->business_units_id= $request->business_units;
                $coa_has_location->unit_alias = $businessUnit->alias ?? null;
                $coa_has_location->save();


                if ($request->has('opening_balance')) {
                    $this->store_opening_balance_transaction($request, $chart_of_account->id);
                }

                activity()->on($chart_of_account)
                    ->withProperties(['id' => $chart_of_account->id])
                    ->log('Create Chart Of Account');
            });
        } catch (Exception $e) {
            return (new FlashService())->onException($e)->redirectBackWithInput();
        }

        (new FlashService())->onSave();

        return redirect('accounting/chart_of_account');
    }

    private function store_opening_balance_transaction(Request $request, $id)
    {
        $transaction_number = get_uniqid();

        $payment_detail = new PaymentDetail();
        $payment_detail->created_by_id = Auth::id();
        $payment_detail->payment_type_id = $request->payment_type_id;
        $payment_detail->transaction_type = 'journal_opening_balance_entry';
        $payment_detail->cheque_number = $request->cheque_number;
        $payment_detail->receipt = $request->receipt;
        $payment_detail->account_number = $request->account_number;
        $payment_detail->bank_name = $request->bank_name;
        $payment_detail->routing_code = $request->routing_code;
        $payment_detail->save();

        //credit account≤
        $journal_entry = new JournalEntry();
        $journal_entry->created_by_id = Auth::id();
        $journal_entry->transaction_number = $transaction_number;
        $journal_entry->payment_detail_id = $payment_detail->id;
        $journal_entry->location_id = null;
        $journal_entry->currency_id = $request->currency_id;
        $journal_entry->chart_of_account_id = $id;
        $journal_entry->transaction_type = 'opening_balance_entry';
        $journal_entry->date = $request->date;
        $date = explode('-', $request->date);
        $journal_entry->year = $date[0];
        $journal_entry->month = $date[1];
        $journal_entry->credit = $request->opening_balance;
        $journal_entry->reference = $request->reference;
        $journal_entry->manual_entry = 0;
        $journal_entry->notes = $request->notes;
        $journal_entry->save();
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Application|Factory|View
     */
    public function show(int $id)
    {
        $chart_of_account = ChartOfAccount::with('journal_entries')->forBusiness(session('business.id'))->findOrFail($id);
        return view('accounting::chart_of_account.show', compact('chart_of_account'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Application|Factory|View
     */
    public function edit(int $id)
    {
        $chart_of_account = ChartOfAccount::forBusiness(session('business.id'))->where('active', 1)->findOrFail($id);
        $payment_types = PaymentType::getTypesCollection();
        $currencies = Currency::orderBy('currency')->get();
        $account_types = AccountType::getTypes();
        $account_subtypes = AccountSubtype::forBusiness()->active()->get();
        $account_detail_types = AccountDetailType::forBusiness()->active()->get();
        $chart_of_accounts = ChartOfAccount::forBusiness()->where('active', 1)->where('id', '!=', $id)->orderBy('gl_code')->get();
        $business_locations = BusinessLocation::forDropdown(session('business.id'), false);
        $businessSites = BusinessEntities::forDropdown(session('business.id'), false);
        $businessUnits = BusinessUnits::forDropdown(session('business.id'), false);

        return view('accounting::chart_of_account.edit', compact('business_locations', 'businessSites', 'businessUnits', 'chart_of_account', 'payment_types', 'currencies', 'account_types', 'account_subtypes', 'account_detail_types', 'chart_of_accounts'));
    }

    public function editCoa(int $id)
    {
        try {
            $coa = ChartOfAccount::forBusiness(session('business.id'))->findOrFail($id);

            $accountTypes = AccountType::getTypes();
            $paymentTypes = PaymentType::getTypesCollection();
            $currencies = Currency::orderBy('currency')->get();

            $selectedAccountSubtype = null;
            if (old('account_subtype_id', $coa->account_subtype_id)) {
                $selectedAccountSubtype = AccountSubtype::forBusiness()
                    ->active()
                    ->where('id', old('account_subtype_id', $coa->account_subtype_id))
                    ->first();
            }

            $selectedAccountDetailType = null;
            if (old('detail_type_id', $coa->detail_type_id)) {
                $selectedAccountDetailType = AccountDetailType::forBusiness()
                    ->active()
                    ->where('id', old('detail_type_id', $coa->detail_type_id))
                    ->first();
            }

            $selectedParentAccount = null;
            if (old('parent_id', $coa->parent_id)) {
                $selectedParentAccount = ChartOfAccount::forBusiness()
                    ->where('active', 1)
                    ->where('id', old('parent_id', $coa->parent_id))
                    ->first();
            }

            $result = [
                'success' => true,
                'view' => view('accounting::chart_of_account.edit_modal', [
                    'coa' => $coa,
                    'account_types' => $accountTypes,
                    'currencies' => $currencies,
                    'payment_types' => $paymentTypes,
                    'selected_account_subtype' => $selectedAccountSubtype,
                    'selected_account_detail_type' => $selectedAccountDetailType,
                    'selected_parent_account' => $selectedParentAccount
                ])->render()
            ];
        } catch (\Throwable $th) {
            $result = ['success' => false, 'msg' => $th->getMessage()];
        }

        return response()->json($result);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Application|Redirector|RedirectResponse
     */
    public function update(Request $request, int $id)
    {
        try {
            $chart_of_account = ChartOfAccount::findOrFail($id);

            $request->validate([
                'name' => ['required'],
                'group' => ['required'],
                'gl_code' => ['required', Rule::unique('chart_of_accounts', 'gl_code')->ignore($id)],
                'accounting_code' => ['required', Rule::unique('chart_of_accounts', 'accounting_code')->ignore($id)],
                // 'gl_code' => ['required'], // @todo: to be confirmed, should it be unique or not
                // 'accounting_code' => ['required'], // @todo: to be confirmed, should it be unique or not
                'currency_id' => ['required'],
                'has_opening_balance' => ['nullable'],
                'opening_balance' => ['required_with:has_opening_balance', 'nullable', 'numeric'],
                'payment_type_id' => ['required_with:has_opening_balance'],
                'account_type' => ['required'],
                'account_subtype_id' => ['required'],
                'detail_type_id' => ['required'],
                // 'detail_type_id' => ['nullable'], // @todo: to be confirmed, is it required or not
                'parent_id' => ['nullable'],
                'entity_type' => ['nullable', 'in:' . implode(',', [COAEnum::PT, COAEnum::YAYASAN])],
                'allow_manual' => ['nullable'],
                'notes' => ['nullable'],
            ]);

            $chart_of_account->name = $request->name;
            $chart_of_account->group = $request->group;
            $chart_of_account->parent_id = $request->parent_id;
            $chart_of_account->gl_code = $request->gl_code;
            $chart_of_account->accounting_code = $request->accounting_code;
            $chart_of_account->account_type = $request->account_type;
            $chart_of_account->allow_manual = $request->allow_manual;
            $chart_of_account->active = $request->active;
            $chart_of_account->notes = $request->notes;
            $chart_of_account->account_subtype_id = $request->account_subtype_id;
            $chart_of_account->detail_type_id = $request->detail_type_id;
            $chart_of_account->entity_type = $request->entity_type;
            $chart_of_account->currency_id = $request->currency_id;
            $chart_of_account->business_id = session('business.id');
            // $chart_of_account->opening_balance = $request->opening_balance ?: 0;
            // $chart_of_account->payment_type_id = $request->payment_type_id ?: 1;
            // $chart_of_account->business_entities_id = $request->business_entities_id;
            // $chart_of_account->business_sites_id = $request->business_sites_id;
            // $chart_of_account->business_units_id = $request->business_units_id;
            $chart_of_account->save();

            activity()->on($chart_of_account)
                ->withProperties(['id' => $chart_of_account->id])
                ->log('Update Chart Of Account');

            (new FlashService())->onSave();

            $result = ['success' => true, 'msg' => 'update successfully'];
        } catch (\Throwable $th) {
            $result = ['success' => false, 'msg' => $th->getMessage()];
        }

        return $result;
    }

    public function preDestroy(int $id)
    {
        return view('accounting::chart_of_account.edit_modal');
        // return response()->json(['res' => $request->all()]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy(int $id)
    {
        $checked = Transaction::query()
            ->where('coa_id', $id)
            ->get();
        if (count($checked) == 0) {
            $chart_of_account = ChartOfAccount::forBusiness(session('business.id'))->findOrFail($id);
            $chart_of_account->delete();
            activity()->on($chart_of_account)
                ->withProperties(['id' => $chart_of_account->id])
                ->log('Delete Chart Of Account');
            (new FlashService())->onDelete();
            // return redirect()->back();
            $result = ['success' => true];
        } else {
            $result = ['success' =>  false, 'msg' => 'coa already used in transactions'];
        }
        return $result;
    }

    public function searchCoa(Request $request)
    {
        $payload = $request->only([
            'business_entities_id',
            'business_sites_id',
            'business_units_id',
            'group',
            'account_type',
            'account_subtype',
            'input_search'
        ]);

        $query = (new CoreServices())->getChartOfAccount($payload);

        if (blank($payload['group'] ?? null) && blank($payload['search'] ?? null)) {
            //            $query = $query->orDoesntHave('coaHasLocations');
        }

        return datatables()->of($query)
            ->editColumn('user', function ($data) {
                return $data->first_name . ' ' . $data->last_name;
            })->addColumn('action', function ($data) {
                $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-left" role="menu">';
                $action .= '<li><a href="' . url('accounting/chart_of_account/' . $data->id . '/show') . '" class="">' . trans_choice('accounting::lang.detail', 2) . '</a></li>';

                // if (Auth::user()->hasPermissionTo('accounting.chart_of_accounts.edit')) {
                // if (Auth::user()->can('accounting.chart_of_accounts.edit')) {
                //     $action .= '<li><a href="' . url('accounting/chart_of_account/' . $data->id . '/edit') . '" class="">' . trans_choice('accounting::lang.edit', 2) . '</a></li>';
                // }
                if (Auth::user()->can('accounting.chart_of_accounts.edit') || Auth::user()->hasRole('Admin#1')) {
                    $action .= '<li><a href="' . url('accounting/sub-coa/show-all/' . $data->id) . '" class="">' . trans_choice('Edit sub coa', 2) . '</a></li>';
                }
                if (Auth::user()->can('accounting.chart_of_accounts.destroy')) {
                    // $action .= '<li><a href="' . url('accounting/chart_of_account/' . $data->id . '/destroy') . '" class="confirm">' . trans_choice('accounting::lang.delete', 2) . '</a></li>';
                    $action .= '<li><a data-href="' . action([ChartOfAccountController::class, 'destroy'], ['id' => $data->id]) . '" class="confirm destroy">' . trans_choice('accounting::lang.delete', 2) . '</a></li>';
                }

                $action .= "</ul></li></div>";
                return $action;
            })->editColumn('id', function ($data) {
                return '<a href="' . url('accounting/chart_of_account/' . $data->id . '/show') . '">' . $data->id . '</a>';
            })->editColumn('coa_id', function ($data) {
                return $data->id;
            })->editColumn('name', function ($data) {
                return '<a href="' . url('accounting/chart_of_account/' . $data->id . '/show') . '">' . $data->name . ' ' . $data->last_name . '</a>';
            })->editColumn('account_type', function ($data) {
                if ($data->account_type == "asset") {
                    return trans_choice('accounting::general.asset', 1);
                }
                if ($data->account_type == "expense") {
                    return trans_choice('accounting::general.expense', 1);
                }
                if ($data->account_type == "equity") {
                    return trans_choice('accounting::general.equity', 1);
                }
                if ($data->account_type == "liability") {
                    return trans_choice('accounting::general.liability', 1);
                }
                if ($data->account_type == "income") {
                    return trans_choice('accounting::general.income', 1);
                }
            })->editColumn('allow_manual', function ($data) {
                if ($data->allow_manual == "1") {
                    return trans_choice('accounting::lang.yes', 1);
                }
                if ($data->account_type == "0") {
                    return trans_choice('accounting::lang.no', 1);
                }
            })->editColumn('active', function ($data) {
                if ($data->active == "1") {
                    return trans_choice('accounting::lang.yes', 1);
                }
                if ($data->active == "0") {
                    return trans_choice('accounting::lang.no', 1);
                }
            })->editColumn('entities', function ($data) {
                return collect($data->coaHasLocations)->pluck('entity_alias')->unique()->implode(', ');
            })->editColumn('sites', function ($data) {
                return collect($data->coaHasLocations)->whereNotNull('site_alias')->pluck('site_alias')->implode(', ');
            })->editColumn('subtype_account_name', function ($data) {
                return $data->accountSubType->name ?? '-';
            })->editColumn('account_detail_name', function ($data) {
                return $data->accountDetailType->name ?? '-';
            })->editColumn('currency_code', function ($data) {
                return $data->currency->code ?? '-';
            })
            ->rawColumns(['id', 'coa_id', 'name', 'action', 'sites', 'subtype_account_name', 'account_detail_name', 'currency_code'])
            ->make(true);
    }

    /**
     * Get paginated list of account sub type options.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAccountSubTypeOptions(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $accountSubTypes = AccountSubtype::forBusiness()
            ->active()
            ->when($request->filled('account_type'), function ($query) use ($request) {
                $query->where('account_type', $request->account_type);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            })->paginate($request->size ?? 10);

        return response()->json(['data' => $accountSubTypes]);
    }

    /**
     * Get paginated list of account detail type options.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAccountDetailTypeOptions(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $accountDetailTypes = AccountDetailType::forBusiness()
            ->active()
            ->when($request->filled('account_subtype_id'), function ($query) use ($request) {
                $query->where('account_subtype_id', $request->account_subtype_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            })->paginate($request->size ?? 10);

        return response()->json(['data' => $accountDetailTypes]);
    }

    /**
     * Get paginated list of parent account options.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getParentAccountOptions(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $request->validate([
            'account_subtype_id' => 'required',
        ]);

        $parentAccounts = ChartOfAccount::forBusiness()
            ->where('active', 1)
            ->where('account_subtype_id', $request->account_subtype_id)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            })
            ->orderBy('gl_code')
            ->paginate($request->size ?? 10);

        return response()->json(['data' => $parentAccounts]);
    }
}
