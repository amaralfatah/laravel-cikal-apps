<?php

namespace Modules\Accounting\Http\Controllers;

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
use App\Transaction;
use App\User;
use Modules\Accounting\Entities\PaymentType;
use Modules\Accounting\Entities\Currency;
use Modules\Accounting\Services\FlashService;
use Modules\Accounting\Entities\PaymentDetail;
use App\Utils\Util;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\ChartOfAccount;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\AccountDetailType;
use Modules\Accounting\Entities\AccountSubtype;
use Modules\Accounting\Entities\AccountType;
use Modules\Accounting\Entities\BusinessLocation as EntitiesBusinessLocation;
use Modules\Accounting\Entities\Category;
use Modules\Accounting\Entities\CoaHasLocation;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Accounting\Exports\AccountingTableExport;
use Modules\Accounting\Exports\ChartOfAccountsExport;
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
        $departments = Category::where('business_id', $business_id)
            ->where('category_type', 'hrm_department')
            ->get();

        return view('accounting::chart_of_account.index', compact(
            'business_locations',
            'businessSites',
            'businessUnits',
            'account_types',
            'departments'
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
                return Excel::download(new ChartOfAccountsExport, $fileName . '.csv');
                break;

            case 'excel':
                return Excel::download(new ChartOfAccountsExport, $fileName . '.xlsx');
                break;

            case 'excel_2007':
                return Excel::download(new ChartOfAccountsExport, $fileName . '.xls');
                break;

            case 'pdf':
                $data = $this->get_account_chart_data($request);
                $pdf = Pdf::loadView(theme_view_file('accounting::chart_of_account.accounts_chart_pdf'), compact('data'));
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
        $user = User::where('id', Auth::id())->first();

        return datatables()->of($query)->editColumn('user', function ($data) {
            return $data->first_name . ' ' . $data->last_name;
        })->editColumn('action', function ($data) use ($user) {
            $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';
            $action .= '<li><a href="' . url('accounting/chart_of_account/' . $data->id . '/show') . '" class="">' . trans_choice('accounting::lang.detail', 2) . '</a></li>';

            if ($user->hasPermissionTo('accounting.chart_of_accounts.edit')) {
                $action .= '<li><a href="' . url('accounting/chart_of_account/' . $data->id . '/edit') . '" class="">' . trans_choice('accounting::lang.edit', 2) . '</a></li>';
            }

            if ($user->hasPermissionTo('accounting.chart_of_accounts.destroy')) {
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
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $accountTypes = AccountType::getTypes();
        $currencies = Currency::orderBy('currency')->get();
        $paymentTypes = PaymentType::getTypesCollection();

        $selectedAccountType = null;
        if (!empty($request->get('account_type')) || old('account_type')) {
            $selectedAccountType = old('account_type', $request->account_type);
        }

        $selectedAccountSubtype = null;
        if (old('account_subtype_id')) {
            $selectedAccountSubtype = AccountSubtype::forBusiness()
                ->when($selectedAccountType, function ($query) use ($selectedAccountType) {
                    $query->where('account_type', $selectedAccountType);
                })
                ->where('id', old('account_subtype_id'))
                ->first();
        }

        $selectedAccountDetailType = null;
        if (old('account_subtype_id') && old('account_detail_type_id')) {
            $selectedAccountDetailType = AccountDetailType::forBusiness()
                ->when($selectedAccountSubtype, function ($query) use ($selectedAccountSubtype) {
                    $query->where('account_subtype_id', $selectedAccountSubtype);
                })
                ->where('id', old('account_detail_type_id'))
                ->first();
        }

        $selectedAllEntities = false;
        if (old('all_entities')) {
            $selectedAllEntities = true;
        }

        $business_id = request()->session()->get('user.business_id');
        $business_locations = BusinessLocation::forDropdown($business_id, false);
        $business_sites = BusinessLocationSite::where("business_id", $business_id)->with("businessEntity")->get();
        $categories = Category::forDropdown($business_id, null);

        return view(
            'accounting::chart_of_account.create',
            [
                'account_types' => $accountTypes,
                'currencies' => $currencies,
                'payment_types' => $paymentTypes,
                'selected_account_type' => $selectedAccountType,
                'selected_account_subtype' => $selectedAccountSubtype,
                'selected_account_detail_type' => $selectedAccountDetailType,
                'business_entities' => $business_locations,
                'business_sites' => $business_sites,
                'departments' => $categories,
                'selected_all_entities' => $selectedAllEntities
            ],
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Throwable
     */
    public function store(Request $request)
    {
        $request->validate([
            'group' => ['required'],
            'account_type' => ['required'],
            'account_subtype_id' => ['nullable', 'required_with:account_detail_type_id'],
            'account_detail_type_id' => ['nullable'],
            'name' => ['required'],
            'accounting_code' => ['required'],
            'gl_code' => ['nullable'],
            'currency_id' => ['required'],
            'allow_manual' => ['nullable'],
            'notes' => ['nullable'],
            // @note: TBC
            // 'has_opening_balance' => ['nullable'],
            // 'payment_type_id' => ['required_with:has_opening_balance'],
            // 'opening_balance' => ['required_with:has_opening_balance', 'nullable', 'numeric'],
        ], [
            'account_subtype_id.required_with' => 'The account subtype field is required.',
        ]);

        $accountSubtype = null;
        if ($request->filled('account_subtype_id')) {
            $accountSubtype = AccountSubtype::forBusiness()->find($request->account_subtype_id);
            if (empty($accountSubtype)) {
                return (new FlashService())
                    ->onWarning('Account subtype not found.')
                    ->redirectBackWithInput();
            }
        }

        $accountDetailType = null;
        if ($request->filled('account_subtype_id') && $request->filled('account_detail_type_id')) {
            $accountDetailType = AccountDetailType::forBusiness()
                ->where('account_subtype_id', $request->account_subtype_id)
                ->find($request->account_detail_type_id);

            if (empty($accountDetailType)) {
                return (new FlashService())
                    ->onWarning('Account detail type not found.')
                    ->redirectBackWithInput();
            }
        }

        try {
            DB::transaction(function () use ($request, $accountSubtype, $accountDetailType) {
                $chartOfAccount = new ChartOfAccount();
                $chartOfAccount->business_id = session('business.id');
                $chartOfAccount->group = $request->group;
                $chartOfAccount->account_type = $request->account_type;
                $chartOfAccount->account_subtype_id = $accountSubtype ? $accountSubtype->id : null;
                $chartOfAccount->account_detail_type_id = $accountDetailType ? $accountDetailType->id : null;
                $chartOfAccount->name = $request->name;
                $chartOfAccount->gl_code = $request->gl_code;
                $chartOfAccount->accounting_code = $request->accounting_code;
                $chartOfAccount->currency_id = $request->currency_id;
                $chartOfAccount->allow_manual = $request->allow_manual;
                $chartOfAccount->active = $request->active;
                $chartOfAccount->notes = $request->notes;
                $chartOfAccount->save();

                // Coa Has Location
                if ($request->all_entities) {
                    $allSites = BusinessLocationSite::where("business_id", session("business.id"))->get();
                    foreach ($allSites as $site) {
                        $dataCoaHasLocation = [
                            'business_entity' => $site->business_sites_id,
                            'business_entity_alias' => $site->businessEntity->alias,
                            'business_sites' => $site->id,
                            'business_sites_alias' => $site->alias,
                        ];
                        $this->storeCoaHasLocation($chartOfAccount, $dataCoaHasLocation);
                    }
                } else {
                    $entities = collect($request->business_entity);
                    $sites = collect($request->business_sites);
                    $entities->each(function ($entityId) use ($chartOfAccount, $sites) {
                        $businessEntity = BusinessLocation::findOrFail($entityId);
                        $entitySites = $businessEntity->businessSites()->whereIn('id', $sites)->get();
                        if ($entitySites->isNotEmpty()) {
                            $entitySites->each(function ($site) use ($chartOfAccount, $businessEntity) {
                                $this->storeCoaHasLocation($chartOfAccount, [
                                    'business_entity' => $businessEntity->id,
                                    'business_entity_alias' => $businessEntity->alias,
                                    'business_sites' => $site->id,
                                    'business_sites_alias' => $site->alias,
                                ]);
                            });
                        } else {
                            $this->storeCoaHasLocation($chartOfAccount, [
                                'business_entity' => $businessEntity->id,
                                'business_entity_alias' => $businessEntity->alias,
                                'business_sites' => null,
                                'business_sites_alias' => null,
                            ]);
                        }
                    });
                }

                if ($request->has('departments') && is_array($request->departments) && count($request->departments) > 0) {
                    foreach ($request->departments as $department) {
                        $chartOfAccount->coaDepartments()->attach($department);
                    }
                }

                activity()->on($chartOfAccount)
                    ->withProperties(['id' => $chartOfAccount->id])
                    ->log('Create Chart Of Account');
            });
        } catch (Exception $e) {
            return (new FlashService())->onException($e)->redirectBackWithInput();
        }

        (new FlashService())->onSave();

        return redirect('accounting/chart_of_account');
    }

    private function storeCoaHasLocation(ChartOfAccount $chartOfAccount, array $data)
    {
        $coa_has_location = new CoaHasLocation();
        $coa_has_location->coa_id = $chartOfAccount->id;
        $coa_has_location->business_entities_id = $data["business_entity"] ?? null;
        $coa_has_location->entity_alias = $data["business_entity_alias"] ?? null;
        $coa_has_location->business_sites_id = $data["business_sites"] ?? null;
        $coa_has_location->site_alias =  $data["business_sites_alias"] ?? null;
        $coa_has_location->business_units_id = $data["business_units"] ?? null;
        $coa_has_location->unit_alias = $data["business_units_alias"] ?? null;
        $coa_has_location->save();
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
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(int $id)
    {
        $chartOfAccount = ChartOfAccount::forBusiness()->findOrFail($id);
        $totalJournalEntriesDebit = JournalEntry::where('chart_of_account_id', $chartOfAccount->id)->sum('debit');
        $totalJournalEntriesCredit = JournalEntry::where('chart_of_account_id', $chartOfAccount->id)->sum('credit');

        return view('accounting::chart_of_account.show', [
            'chart_of_account' => $chartOfAccount,
            'total_journal_entries_debit' => $totalJournalEntriesDebit,
            'total_journal_entries_credit' => $totalJournalEntriesCredit
        ]);
    }

    public function getCoaJournalEntriesDataTable(int $id)
    {
        $chartOfAccount = ChartOfAccount::forBusiness()->findOrFail($id);

        $query = JournalEntry::select([
            'journal_entries.*',
            'chart_of_accounts.accounting_code as accounting_code',
            DB::raw('IFNULL(debit, 0) - IFNULL(credit, 0) as balance')
        ])
            ->leftJoin('chart_of_accounts', 'journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
            ->forBusiness()
            ->where('chart_of_account_id', $chartOfAccount->id);

        return datatables()->of($query)
            ->filterColumn('accounting_code', function ($query, $keyword) {
                $query->where('chart_of_accounts.accounting_code', 'like', '%' . $keyword . '%');
            })
            ->editColumn('debit', function ($row) {
                return format_currency($row->debit);
            })->editColumn('credit', function ($row) {
                return format_currency($row->credit);
            })->editColumn('balance', function ($row) {
                return format_currency($row->balance);
            })->make(true);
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
        $chart_of_accounts = ChartOfAccount::forBusiness()->where('active', 1)->where('id', '!=', $id)->orderBy('gl_code')->get();
        $business_locations = BusinessLocation::forDropdown(session('business.id'), false);
        $businessSites = BusinessEntities::forDropdown(session('business.id'), false);
        $businessUnits = BusinessUnits::forDropdown(session('business.id'), false);


        return view('accounting::chart_of_account.edit', compact('business_locations', 'businessSites', 'businessUnits', 'chart_of_account', 'payment_types', 'currencies', 'account_types', 'chart_of_accounts',));
    }

    /**
     * Show the edit chart of account modal.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function editCoa(int $id)
    {
        try {
            $coa = ChartOfAccount::forBusiness(session('business.id'))->findOrFail($id);

            $accountTypes = AccountType::getTypes();
            $paymentTypes = PaymentType::getTypesCollection();
            $currencies = Currency::orderBy('currency')->get();
            $business_id = request()->session()->get('user.business_id');
            $business_entities = BusinessLocation::forDropdown($business_id, false);

            $selectedAccountSubtype = null;
            if (old('account_subtype_id', $coa->account_subtype_id)) {
                $selectedAccountSubtype = AccountSubtype::forBusiness()
                    ->where('id', old('account_subtype_id', $coa->account_subtype_id))
                    ->first();
            }

            $selectedAccountDetailType = null;
            if (old('account_subtype_id', $coa->account_subtype_id) &&  old('account_detail_type_id', $coa->account_detail_type_id)) {
                $selectedAccountDetailType = AccountDetailType::forBusiness()
                    ->where('account_subtype_id', old('account_subtype_id', $coa->account_subtype_id))
                    ->where('id', old('account_detail_type_id', $coa->account_detail_type_id))
                    ->first();
            }

            $coa_location = CoaHasLocation::where("coa_id", $id)->first();

            $selectedBusinessSite = null;
            if (!empty($coa_location->business_sites_id)) {
                $selectedBusinessSite = BusinessLocationSite::where("id", $coa_location->business_sites_id)->first();
            }

            $selectedBusinessUnit = null;
            if (!empty($coa_location->business_units_id)) {
                $selectedBusinessUnit = BusinessUnits::where("id", $coa_location->business_units_id)->first();
            }

            $selectedDepartments = null;
            if (!empty($coa->coaDepartments) && $coa->coaDepartments->count() > 0) {
                $selectedDepartments = $coa->coaDepartments()->get();
            }

            $selectedBusinessEntities = null;
            if (count($coa->coaHasLocations()->get()) > 0) {
                $selectedBusinessEntities = $coa->coaHasLocations()->with('businessLocation')->get()->pluck('businessLocation')->unique();
            }

            $selectedBusinessSites = null;
            if (count($coa->coaHasLocations()->whereNotNull("business_sites_id")->get()) > 0) {
                $selectedBusinessSites = $coa->coaHasLocations()->with('businessLocationSite')->get()->pluck('businessLocationSite')->filter()->unique()->values();
            }

            $business_sites = BusinessLocationSite::where("business_id", $business_id)->with("businessEntity")->get();

            $result = [
                'success' => true,
                'view' => view('accounting::chart_of_account.edit_modal', [
                    'coa' => $coa,
                    'account_types' => $accountTypes,
                    'currencies' => $currencies,
                    'payment_types' => $paymentTypes,
                    'selected_account_subtype' => $selectedAccountSubtype,
                    'selected_account_detail_type' => $selectedAccountDetailType,
                    'business_entities' => $business_entities,
                    'business_sites' => $business_sites,
                    'coa_location' => $coa_location ?? null,
                    'selected_business_site' =>  $selectedBusinessSite ?? null,
                    'selected_business_unit' =>  $selectedBusinessUnit ?? null,
                    'selected_departments' => $selectedDepartments ?? null,
                    'selected_business_entities' => $selectedBusinessEntities ?? null,
                    'selected_business_sites' => $selectedBusinessSites ?? null
                ])->render()
            ];
        } catch (\Throwable $th) {
            $result = ['success' => false, 'msg' => $th->getMessage()];
        }

        return response()->json($result);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int $id
     * @return Application|Redirector|RedirectResponse
     */
    public function update(Request $request, int $id)
    {
        try {
            $chartOfAccount = ChartOfAccount::findOrFail($id);

            $request->validate([
                'name' => ['required'],
                'group' => ['required'],
                'accounting_code' => ['required'],
                'gl_code' => ['nullable'],
                'account_type' => ['required'],
                'account_subtype_id' => ['required_with:account_detail_type_id'],
                'account_detail_type_id' => ['nullable'],
                'currency_id' => ['required'],
                'allow_manual' => ['nullable'],
                'active' => ['nullable'],
                'notes' => ['nullable'],

                // @note: TBC
                // 'has_opening_balance' => ['nullable'],
                // 'opening_balance' => ['required_with:has_opening_balance', 'nullable', 'numeric'],
                // 'payment_type_id' => ['required_with:has_opening_balance'],
            ], [
                'account_subtype_id.required_with' => 'The account subtype field is required.',
            ]);

            $accountSubtype = null;
            if ($request->filled('account_subtype_id')) {
                $accountSubtype = AccountSubtype::forBusiness()->find($request->account_subtype_id);
                if (empty($accountSubtype)) {
                    return (new FlashService())
                        ->onWarning('Account subtype not found.')
                        ->redirectBackWithInput();
                }
            }

            $accountDetailType = null;
            if ($request->filled('account_subtype_id') && $request->filled('account_detail_type_id')) {
                $accountDetailType = AccountDetailType::forBusiness()
                    ->where('account_subtype_id', $request->account_subtype_id)
                    ->find($request->account_detail_type_id);

                if (empty($accountDetailType)) {
                    return (new FlashService())
                        ->onWarning('Account detail type not found.')
                        ->redirectBackWithInput();
                }
            }

            $chartOfAccount->name = $request->name;
            $chartOfAccount->group = $request->group;
            $chartOfAccount->account_type = $request->account_type;
            $chartOfAccount->account_subtype_id = $accountSubtype ? $accountSubtype->id : null;
            $chartOfAccount->account_detail_type_id = $accountDetailType ? $accountDetailType->id : null;
            $chartOfAccount->gl_code = $request->gl_code;
            $chartOfAccount->accounting_code = $request->accounting_code;
            $chartOfAccount->currency_id = $request->currency_id;
            $chartOfAccount->allow_manual = $request->allow_manual;
            $chartOfAccount->active = $request->active;
            $chartOfAccount->notes = $request->notes;
            $chartOfAccount->business_id = session('business.id');
            // $chartOfAccount->opening_balance = $request->opening_balance ?: 0;
            // $chartOfAccount->payment_type_id = $request->payment_type_id ?: 1;
            $chartOfAccount->save();

            if (!$request->business_entity) {
                $chartOfAccount->coaHasLocations()->forceDelete();
            }

            if (count($chartOfAccount->coaHasLocations()->get()) > 0) {
                $chartOfAccount->coaHasLocations()->forceDelete();
            }

            // Coa Has Location
            if ($request->all_entities) {
                $allSites = BusinessLocationSite::where("business_id", session("business.id"))->get();
                foreach ($allSites as $site) {
                    $dataCoaHasLocation = [
                        'business_entity' => $site->business_sites_id,
                        'business_entity_alias' => $site->businessEntity->alias,
                        'business_sites' => $site->id,
                        'business_sites_alias' => $site->alias,
                    ];
                    $this->storeCoaHasLocation($chartOfAccount, $dataCoaHasLocation);
                }
            } else {
                $entities = collect($request->business_entity);
                $sites = collect($request->business_sites);
                $entities->each(function ($entityId) use ($chartOfAccount, $sites) {
                    $businessEntity = BusinessLocation::findOrFail($entityId);
                    $entitySites = $businessEntity->businessSites()->whereIn('id', $sites)->get();
                    if ($entitySites->isNotEmpty()) {
                        $entitySites->each(function ($site) use ($chartOfAccount, $businessEntity) {
                            $this->storeCoaHasLocation($chartOfAccount, [
                                'business_entity' => $businessEntity->id,
                                'business_entity_alias' => $businessEntity->alias,
                                'business_sites' => $site->id,
                                'business_sites_alias' => $site->alias,
                            ]);
                        });
                    } else {
                        $this->storeCoaHasLocation($chartOfAccount, [
                            'business_entity' => $businessEntity->id,
                            'business_entity_alias' => $businessEntity->alias,
                            'business_sites' => null,
                            'business_sites_alias' => null,
                        ]);
                    }
                });
            }

            if (count($request->departments) > 0) {
                $chartOfAccount->coaDepartments()->detach();
                foreach ($request->departments as $department) {
                    $chartOfAccount->coaDepartments()->attach($department);
                }
            }


            activity()->on($chartOfAccount)
                ->withProperties(['id' => $chartOfAccount->id])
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
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy(int $id)
    {
        $checked = Transaction::query()
            ->where('coa_id', $id)
            ->get();

        if (count($checked) == 0) {
            $chartOfAccount = ChartOfAccount::forBusiness(session('business.id'))->findOrFail($id);
            $chartOfAccount->delete();
            $chartOfAccount->coaHasLocations()->delete();
            $chartOfAccount->coaDepartments()->detach();
            activity()->on($chartOfAccount)
                ->withProperties(['id' => $chartOfAccount->id])
                ->log('Delete Chart Of Account');

            (new FlashService())->onDelete();

            $result = ['success' => true];
        } else {
            $result = ['success' =>  false, 'msg' => 'coa already used in transactions'];
        }

        return $result;
    }

    /**
     * Search chart of accounts for data table.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function searchCoa(Request $request)
    {
        $query = ChartOfAccount::query()
            ->select(['chart_of_accounts.*', 'account_subtypes.name as account_subtype_name', 'account_detail_types.name as account_detail_type_name'])
            ->leftJoin('account_subtypes', 'account_subtypes.id', '=', 'chart_of_accounts.account_subtype_id')
            ->leftJoin('account_detail_types', 'account_detail_types.id', '=', 'chart_of_accounts.account_detail_type_id')
            ->with([
                'coaHasLocations' => function ($query) {
                    $query->whereNull('coa_has_locations.coa_sub_id');
                },
                'coaHasLocations.businessEntity',
                'coaHasLocations.businessLocation',
                'coaHasLocations.businessUnit',
                'accountSubtype',
                'accountDetailType',
                'currency',
                'coaDepartments'
            ])
            ->forBusiness()
            ->when($request->filled('group'), function ($query) use ($request) {
                $query->where('chart_of_accounts.group', $request->group);
            })
            ->when($request->filled('account_type'), function ($query) use ($request) {
                $query->where('chart_of_accounts.account_type', $request->account_type);
            })
            ->when($request->filled('business_entities_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('coa_has_locations.business_entities_id', $request->business_entities_id)
                        ->whereNull('coa_has_locations.coa_sub_id');
                });
            })
            ->when($request->filled('business_sites_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('coa_has_locations.business_sites_id', $request->business_sites_id);
                });
            })
            ->when($request->filled('department_id'), function ($query) use ($request) {
                $query->whereHas('coaDepartments', function ($query) use ($request) {
                    $query->where('chart_of_account_departments.category_id', $request->department_id);
                });
            })
            ->when($request->filled('input_search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('chart_of_accounts.name', 'LIKE', '%' . $request->input_search . '%')
                        ->orWhere('chart_of_accounts.gl_code', 'LIKE', '%' . $request->input_search . '%')
                        ->orWhere('chart_of_accounts.accounting_code', 'LIKE', '%' . $request->input_search . '%')
                        ->orWhere('account_subtypes.name', 'LIKE', '%' . $request->input_search . '%')
                        ->orWhere('account_detail_types.name', 'LIKE', '%' . $request->input_search . '%');
                });
            });

        return datatables()->of($query)
            ->orderColumn('account_subtype', function ($query, $order) {
                $query->orderBy('account_subtype_name', $order);
            })
            ->orderColumn('account_detail_type', function ($query, $order) {
                $query->orderBy('account_detail_type_name', $order);
            })
            ->addColumn('business_locations', function ($row) {
                return view('accounting::partials.datatables.coa.business_locations', compact('row'))->render();
            })
            ->addColumn('business_sites', function ($row) {
                return view('accounting::partials.datatables.coa.business_sites', compact('row'))->render();
            })
            ->addColumn('departments', function ($row) {
                return view('accounting::partials.datatables.coa.departments', compact('row'))->render();
            })
            ->addColumn('business_units', function ($row) {
                return $row->coaHasLocations->pluck('unit_alias')->unique()->implode(', ');
            })
            ->addColumn('action', function ($row) {
                return view('accounting::partials.datatables.coa.action', compact('row'))->render();
            })
            ->editColumn('name', function ($row) {
                return view('accounting::partials.datatables.coa.name', compact('row'))->render();
            })
            ->editColumn('account_type', function ($row) {
                return $row->account_type_label;
            })
            ->addColumn('account_subtype', function ($row) {
                return $row->accountSubtype ? $row->accountSubtype->name : null;
            })
            ->addColumn('account_detail_type', function ($row) {
                return $row->accountDetailType ? $row->accountDetailType->name : null;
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
            ->rawColumns(['action', 'name', 'active', 'allow_manual', 'business_locations', 'business_sites', 'departments'])
            ->make(true);
    }

    /**
     * Get paginated list of chart of account options.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getChartOfAccountOptions(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $request->validate([
            'group' => 'nullable',
            'account_type' => 'nullable',
            'account_detail_type_id' => 'nullable',
            'account_subtype_id' => 'nullable',
            'business_entities_id' => 'nullable',
            'business_sites_id' => 'nullable',
            'business_units_id' => 'nullable',
            'department_id' => 'nullable',
            'exclude_id' => 'nullable',
            'size' => 'nullable|integer',
        ]);

        $chartOfAccounts = ChartOfAccount::forBusiness()
            ->select(['chart_of_accounts.*', DB::raw('CONCAT(name, " (", accounting_code, ")") AS label')])
            ->where('active', 1)
            ->when($request->check_permission, function ($query) {
                $query->onlyPermittedAccounts();
            })
            ->when($request->filled('group'), function ($query) use ($request) {
                $query->where('group', $request->group);
            })->when($request->filled('account_type'), function ($query) use ($request) {
                $query->where('account_type', $request->account_type);
            })->when($request->filled('account_subtype_id'), function ($query) use ($request) {
                $query->where('account_subtype_id', $request->account_subtype_id);
            })->when($request->filled('account_detail_type_id'), function ($query) use ($request) {
                $query->where('account_detail_type_id', $request->account_detail_type_id);
            })->when($request->filled('exclude_id'), function ($query) use ($request) {
                $query->where('id', '!=', $request->exclude_id);
            })->when($request->filled('business_entities_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_entities_id', $request->business_entities_id);
                });
            })->when($request->filled('business_sites_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_sites_id', $request->business_sites_id);
                });
            })->when($request->filled('business_units_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_units_id', $request->business_units_id);
                });
            })->when($request->filled('department_id'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->whereHas('coaDepartments', function ($query) use ($request) {
                        $query->where('category_id', $request->department_id);
                    })->orWhereHas('coaSubs', function ($query) use ($request) {
                        $query->whereHas('coaSubDepartments', function ($query) use ($request) {
                            $query->where('category_id', $request->department_id);
                        });
                    });
                });
            })->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('accounting_code', 'LIKE', '%' . $request->search . '%')
                        ->orWhereRaw('CONCAT(name, " (", accounting_code, ")") LIKE ?', ['%' . $request->search . '%']);
                });
            })->when($request->filled('include_id'), function ($query) use ($request) {
                $query->orWhere('id', $request->include_id);
            })
            ->orderBy('accounting_code')
            ->paginate($request->size ?? 99999999);

        return response()->json(['data' => $chartOfAccounts]);
    }

    public function getAccountSubtypeOptions(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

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
                $query->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('accounting_code', 'LIKE', '%' . $request->search . '%')
                    ->orWhereRaw('CONCAT(name, " (", accounting_code, ")") LIKE ?', ['%' . $request->search . '%']);
            })
            ->orderBy('accounting_code')
            ->orderBy('name')
            ->paginate($request->size ?? 99999999);

        return response()->json(['data' => $results]);
    }

    public function getAccountDetailTypeOptions(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $request->validate([
            'account_subtype_id' => 'nullable',
        ]);

        $results = AccountDetailType::select(['account_detail_types.*'])
            ->addSelect(DB::raw('IF(accounting_code IS NULL, CONCAT(name, " (-)"), CONCAT(name, " (", accounting_code, ")")) as label'))
            ->forBusiness()
            ->when($request->filled('account_subtype_id'), function ($query) use ($request) {
                $query->where('account_subtype_id', $request->account_subtype_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('accounting_code', 'LIKE', '%' . $request->search . '%')
                    ->orWhereRaw('CONCAT(name, " (", accounting_code, ")") LIKE ?', ['%' . $request->search . '%']);
            })
            ->orderBy('accounting_code')
            ->orderBy('name')
            ->paginate($request->size ?? 99999999);

        return response()->json(['data' => $results]);
    }

    public function getCategories(Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        $categories = Category::where('business_id', $business_id)->get();

        return response()->json(['data' => $categories]);
    }

    public function getBusinessEntities(Request $request)
    {
        $business_id = request()->session()->get('user.business_id');

        $businessEntities = BusinessLocation::where('business_id', $business_id)->get();

        return response()->json(['data' => $businessEntities]);
    }

    public function getSiteByEntities(Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        $businessSites = BusinessLocationSite::where('business_id', $business_id)
            ->whereIn('business_sites_id', $request->business_entities)->with('businessEntity')->get();
        return response()->json(['data' => $businessSites]);
    }

    public function getAllSites(Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        $businessSites = BusinessLocationSite::where('business_id', $business_id)->get();
        return response()->json(['data' => $businessSites]);
    }
}
