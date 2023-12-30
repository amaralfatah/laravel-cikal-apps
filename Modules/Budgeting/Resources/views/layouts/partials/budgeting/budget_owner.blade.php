@extends('layouts.app')

@section('title', __('e-Budgeting'))
@section('content')
    @include('budgeting::layouts.nav')
    {{ ucfirst(Request::get('view')) }}
    {{-- @include('budgeting::layouts.nav') --}}
    <!-- Content Header (Page header) -->
    {{--	@component('budgeting::components.section_header')
            @slot('title')
                {{ ucfirst(Request::get('view')) }}
                {{ trans_choice('budgeting::general.budget', 1) }} - {{ $financial_year }}
            @endslot
        @endcomponent--}}


    <!-- Main content -->

    {{-- <section class="content no-print" id="vue-app"> --}}
    {{--<div class="col-md-12">
        <form action="{{ Request::url() }}" id="financial_year_form">
            <input type="hidden" name="view" value="{{ Request::get('view') }}">
            <div class="form-group">
                <label for="year">{{ trans_choice('budgeting::general.financial_year', 1) }}</label>
                <input style="width: 20rem" type="text" class="form-control year-datepicker" name="year"
                       id="financial_year"
                       v-model="financial_year">
            </div>
        </form>
    </div>--}}

    <div class="row">
        @component('budgeting::components.box')
            @slot('header')

                {{-- <div class="box-tools">
                    <form action="{{ Request::url() }}" id="financial_year_form">
                        <input type="hidden" name="view" value="{{ Request::get('view') }}">
                        <div class="form-group">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#budgetOwner">
                                <i class="fas fa-plus"></i> Create Budget
                            </button>
                        </div>
                    </form>
                </div> --}}

            @endslot


            @slot('body')
                @if( request()->segment(1) == 'budget' &&  request()->segment(2) == 'plans')
                    @php
                        $dataTableConfig = [
                                        'processing' => true,
//                                        'serverSide'=> true,
                                        'searching' => false,
                                        'paging'=> false,
                                        'info'=> false,
                                        'ajax' => '/budget/plans',
                                        "order"=> [],// disable sort table
                                        'columnDefs'=> [

                                            [
                                                // disable sort table
                                                'targets'=> 'no-sort',
                                                'orderable'=> false,
                                                'searchable'=> false,
                                            ],

                                        ],
                                        'columns'=> [
                                            [ 'data'=> 'name', 'name'=> 'name', 'className'=> " width-static"],
                                            [ 'data'=> 'amount', 'name'=> 'amount', "className" => "text-right number-format display-on-view"],
                                            [ 'data'=> 'used_amount', 'name'=> 'used_amount', "className" => "text-right number-format  display-on-view"],
                                            [ 'data'=> 'balance', 'name'=> 'balance', "className" => "text-right number-format number-color display-on-view" ],
                                        ],
                                        // disable sort table
                                        "aoColumnDefs"=> [
                                            [ "bSortable"=> false, "aTargets"=> [  0 ] ],
                                            [ "bSearchable"=> false, "aTargets"=> [ 0 ] ]
                                        ]
                                    ];

                        function getDataTableSetting( $isExist, $dataTableConfig, $url=null){
                            if($url){
                                $dataTableConfig['ajax'] =$url;
                            }
                            return $dataTableConfig;
                        }

                        function getTableHeader($isExist){
                            $header = [
                                        ['name' => 'Period', 'class' => ''],
                                        ['name' => 'amount', 'class' => 'display-on-view'],
                                        ['name' => 'Used amount', 'class' => 'display-on-view'],
                                        ['name' => 'Balance', 'class' => 'display-on-view'],
                                    ];
                            return $header;
                        }


                        function getUrl($range, $coa,$businessIdentityDefault){
                            return '/budget/plans?report_range='.$range
                                        ."&chart_of_account_id=" . (collect($coa)->keys()->first())
                                        ."&business_units_id=" . (collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id??null)
                                        ."&business_entities_id=" . ($businessIdentityDefault? $businessIdentityDefault->id : null)
                                        ."&business_sites_id=" . (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null)
                                        ."&financial_year=" . (\Illuminate\Support\Carbon::now()->year);
                        }
                    @endphp

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
                                    {!! Form::select('business_entities_id', $businessEntities,  $businessIdentityDefault->id, ['class' => 'form-control select2','required', 'style' => 'width: 100%;', 'placeholder' => __('business.business_entities')]); !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}
                                    {!! Form::select('business_sites_id'
                                            , $businessIdentityDefault ? ($businessIdentityDefault->default_dropdown_sites ?? $businessSites) : $businessSites
                                            , collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null, ['class' => 'form-control select2','required', 'style' => 'width: 100%;', 'placeholder' => __('business.business_locations')]); !!}
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('business_units_id', __('business.business_units') . ':') !!}
                                    {!! Form::select('business_units_id'
                                            , $businessIdentityDefault ? ($businessIdentityDefault->default_dropdown_units ?? $businessUnits) : $businessUnits
                                            , collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null, ['class' => 'form-control select2','required', 'style' => 'width: 100%;', 'placeholder' => __('business.business_units')]); !!}
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('coa', __('Charts Of Accounts') . ':') !!}
                                <div>
                                    {!! Form::select('coa', $coa, blank($coa ?? []) ? null : collect($coa)->keys()->first()  ,  ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('Charts Of Accounts')]); !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="year">{{ trans_choice('budgeting::general.financial_year', 1) }}</label>
                                <input type="text" class="form-control year-datepicker" name="financial_year"
                                       id="financial_year"
                                       value="{{(\Illuminate\Support\Carbon::now()->year)}}">
                            </div>
                        </div>

                        <div class="col-md-4">
                            {{--                            {{json_encode($chart_of_accounts->budgetPlan->budgetApproval)}}--}}
                            <div class="form-group">
{{--                                {{'is_admin' .  $isAdmin .'iscanapprove' . $isCanApproveBudget .'is_need_approve' . $isBudgetApprove}}--}}
                                @if($isAdmin || $isCanApproveBudget)
                                        <div class="row" id="approve-selection" style="{{ $isBudgetApprove ? 'display:block;' : 'display:none' }}">
                                                <button
                                                        id="approve-budget"
                                                        class="btn  btn-primary ladda-button width-100 "
                                                        style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: green; border:none"
                                                        data-style="expand-right">
                                                    <span class="ladda-label">@lang( 'Update Status' )</span>
                                                </button>
                                        </div>
                                        @if($isCanCreateBudget)
                                            <div class="row" id="create-selection" style="{{ $isBudgetApprove ? 'display:none;' : 'display:block' }}">
                                                <button
                                                        id="submit-selection"
                                                        class="btn  btn-primary ladda-button width-100 create-budget-plan"
                                                        style="padding: 15px 20px;margin: 0px;margin-top: 20px;"
                                                        data-style="expand-right" >
                                                    <span class="ladda-label">@lang( 'Update budget plan' )</span>
                                                </button>
                                            </div>
                                       @endif
                                @elseif($isCanCreateBudget)
                                    <div id="create-selection" style="{{ $isBudgetApprove ? 'display:block;' : 'display:none' }}">
                                            <button
                                                    id="submit-selection"
                                                    class="btn  btn-primary ladda-button width-100 create-budget-plan"
                                                    style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: red"
                                                    data-style="expand-right" {{ $isBudgetApprove ? 'disabled' : '' }}>
                                                <span class="ladda-label">@lang( 'Waiting for approve' )</span>
                                            </button>
                                    </div>
                                    <div id="create-selection" style="{{ $isBudgetApprove ? 'display:none;' : 'display:block' }}">
                                            <button
                                                    id="submit-selection"
                                                    class="btn  btn-primary ladda-button width-100 create-budget-plan"
                                                    style="padding: 15px 20px;margin: 0px;margin-top: 20px;"
                                                    data-style="expand-right">
                                                <span class="ladda-label">@lang( 'Update budget plan' )</span>
                                            </button>
                                    </div>
                                @else
                                    <div id="create-selection" style="{{ $isBudgetApprove ? 'display:block;' : 'display:none' }}">
                                        <button
                                                id="submit-selection"
                                                class="btn  btn-primary ladda-button width-100 create-budget-plan"
                                                style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: red"
                                                data-style="expand-right" {{ $isBudgetApprove ? 'disabled' : '' }}>
                                            <span class="ladda-label">@lang( 'Waiting for approve' )</span>
                                        </button>
                                    </div>
                                @endif

{{--                                @else--}}
{{--                                    @if($isBudgetApprove)--}}
{{--                                        <button--}}
{{--                                                id="submit-selection"--}}
{{--                                                class="btn  btn-primary ladda-button width-100 create-budget-plan"--}}
{{--                                                style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: red"--}}
{{--                                                data-style="expand-right" {{ $isBudgetApprove ? 'disabled' : '' }}>--}}
{{--                                            <span class="ladda-label">@lang( 'Waiting for approve' )</span>--}}
{{--                                        </button>--}}

{{--                                    @endif--}}
{{--                                @endif--}}
                            </div>
                        </div>

                    </div>


                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div>
                                {!!
                                form::tableBudgetPlan('monthly',
                                    getTableHeader($chart_of_accounts->budgetPlan ? $chart_of_accounts->budgetPlan->id : false),
                                    getDataTableSetting
                                    ($chart_of_accounts->budgetPlan?$chart_of_accounts->budgetPlan->id :  false,
                                     $dataTableConfig,
                                     getUrl('monthly', $coa,$businessIdentityDefault)
                                     ),
                                    ['title' => 'Report Monthly','report_range' => 'monthly']
                                );
                            !!}
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div>
                                {!!
                                form::tableBudgetPlan('yearly',
                                    getTableHeader($chart_of_accounts->budgetPlan?$chart_of_accounts->budgetPlan->id :  false),
                                    getDataTableSetting($chart_of_accounts->budgetPlan?$chart_of_accounts->budgetPlan->id :  false,$dataTableConfig,
                                     getUrl('yearly', $coa,$businessIdentityDefault)
                                     ),
                                    ['title' => 'Report Yearly','report_range' => 'yearly']
                                );
                            !!}
                            </div>

                            <div>
                                {!!
                                form::tableBudgetPlan('semester',
                                    getTableHeader($chart_of_accounts->budgetPlan?$chart_of_accounts->budgetPlan->id :  false),
                                    getDataTableSetting($chart_of_accounts->budgetPlan?$chart_of_accounts->budgetPlan->id :  false,$dataTableConfig,
                                    getUrl('semester', $coa,$businessIdentityDefault)
                                    ),
                                    ['title' => 'Report Semester','report_range' => 'semester']
                                );
                            !!}
                            </div>

                            <div>
                                {!!
                                form::tableBudgetPlan('quarterly',
                                    getTableHeader($chart_of_accounts->budgetPlan?$chart_of_accounts->budgetPlan->id :  false),
                                    getDataTableSetting($chart_of_accounts->budgetPlan?$chart_of_accounts->budgetPlan->id :  false,$dataTableConfig,
                                     getUrl('quarterly', $coa,$businessIdentityDefault)
                                     ),
                                    ['title' => 'Report Quarter','report_range' => 'quarterly']
                                );
                            !!}
                            </div>
                        </div>
                    </div>




                @else
                    <div class="row">
                        <div class="col-sm-12">
                            {{-- <div class="box box-warning"> --}}

                            <div class="box-body">

                                <div class="tab-container">
                                    <ul class="nav nav-tabs nav-tabs-left nav-centered" role="tablist">
                                        <li role="presentation" class="active">
                                            <a href="#dash-own" data-toggle="tab" role="tab">
                                                BUDGET DASHBOARD
                                            </a>
                                        </li>

                                    </ul>
                                    <div id="my_side_tabs" class="tab-content side-tabs side-tabs-left">
                                        <div class="tab-pane fade in active" id="dash-own" role="tabpanel">
                                            <div class="col-sm-12">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <h3>Recent Budget</h3>
                                                    </div>
                                                    <div class="col-md-8"><br>
                                                        <div style="float: right">
                                                            @if( auth()->user()->can('budgeting.request') )
                                                                <button type="button" class="btn btn-success"
                                                                        data-toggle="modal"
                                                                        data-target=".budget_add_modal"
                                                                        data-container=".budget_add_modal">
                                                                    <i class="fas fa-plus"></i> {{ __('Request Budget') }}
                                                                </button>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="row">

                                                    <div class="table-responsive tbl-own">
                                                        <table id="data-table-recent"
                                                               class="table table-striped table-condensed table-hover">
                                                            <thead>
                                                            <tr>
                                                                <th style="font-size: 9px;">Budget No</th>
                                                                <th style="font-size: 9px;">Date</th>
                                                                <th style="font-size: 9px;">Added By</th>
                                                                <th style="font-size: 9px;">priority</th>
                                                                <th style="font-size: 9px;">{{ __('creator approval') }}</th>
                                                                <th style="font-size: 9px;">{{ __('owner approval') }}</th>
                                                                <th style="font-size: 9px;">{{ __('controller approval') }}</th>
                                                                <th style="font-size: 9px;">{{ __('Reported Documents') }}</th>
                                                                <th style="font-size: 9px;">{{ __('Payment status')}}</th>
                                                                <th style="font-size: 9px;">Business Entities</th>
                                                                <th style="font-size: 9px;">Business Sites</th>
                                                                <th style="font-size: 9px;">Business Units</th>
                                                                <th style="font-size: 9px;">Description</th>
                                                                <th style="font-size: 9px;">Budget Type</th>
                                                                <th style="font-size: 9px;">CoA</th>
                                                                <th style="font-size: 9px;">Invoice</th>
                                                                <th style="font-size: 9px;">Amount</th>
                                                                {{--<th>Action</th>--}}
                                                            </tr>
                                                            </thead>
                                                            {{--<tbody>
                                                            <tr>
                                                                <td>INV-123123</td>
                                                                <td>18-Oct-23</td>
                                                                <td>Pembelian alat peraga</td>
                                                                <td>Advace</td>
                                                                <td>Expense</td>
                                                                <td>All</td>
                                                                <td>50.000.000</td>
                                                                <td>
                                                                    <span class="text-primary">On Process</span>
                                                                </td>
                                                                <td>
                                                                    <a href="">
                                                                        <i class="fa fa-eye"
                                                                           class="text-primary"></i>
                                                                    </a>
                                                                    <a href="">
                                                                        <i class="fa fa-edit"
                                                                           class="text-warning"></i>
                                                                    </a>
                                                                    <a href="">
                                                                        <i class="fa fa-trash"
                                                                           class="text-danger"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>

                                                            </tbody>--}}
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
    </div>
    @endif


    {{-- tab  --}}
    {{--	<div class="nav-tabs-custom">
            <ul class="nav nav-tabs nav-justified">
                <li class="@if (Request::get('view') == 'monthly') active @endif">
                    <a href="{{ request()->view != 'monthly' ? $url->monthly : '#' }}" aria-expanded="true">
                        <i class="fas fa-calendar" aria-hidden="true"></i>
                        {{ trans_choice('budgeting::lang.monthly', 1) }}
                    </a>
                </li>
                <li class="@if (Request::get('view') == 'quarterly') active @endif">
                    <a href="{{ request()->view != 'quarterly' ? $url->quarterly : '#' }}"
                       aria-expanded="true">
                        <i class="fas fa-calendar" aria-hidden="true"></i>
                        {{ trans_choice('budgeting::lang.quarterly', 1) }}
                    </a>
                </li>
                <li class="@if (Request::get('view') == 'semester') active @endif">
                    <a href="{{ request()->view != 'semester' ? $url->semester : '#' }}"
                       aria-expanded="true">
                        <i class="fas fa-calendar" aria-hidden="true"></i>
                        {{ trans_choice('budgeting::lang.semester', 1) }}
                    </a>
                </li>
                <li class="@if (Request::get('view') == 'yearly') active @endif">
                    <a href="{{ request()->view != 'yearly' ? $url->yearly : '#' }}" aria-expanded="true">
                        <i class="fas fa-calendar" aria-hidden="true"></i>
                        {{ trans_choice('budgeting::lang.yearly', 2) }}
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane active">

                    --}}{{-- Conditional views --}}{{--

                    @if (!empty($chart_of_accounts) && count($chart_of_accounts) > 0)
                        @switch(Request::get('view'))
                            @case('monthly')
                                @include('budgeting::budget.b_owner.monthly_view')
                                @break

                            @case('quarterly')
                                @include('budgeting::budget.b_owner.quarterly_view')
                                @break

                            @case('yearly')
                                @include('budgeting::budget.b_owner.yearly_view')
                                @break

                            @default
                                <div class="alert alert-info text-center">
                                    {{ trans('budgeting::lang.an_error_occurred') }}
                                </div>
                        @endswitch
                    @else
                        <div class="alert alert-info text-center">
                            {{ trans('budgeting::lang.chart_of_account_needed_to_budget') }}
                            {{ trans('budgeting::lang.add') }}
                            <a href="{{ url('accounting/chart_of_account/create') }}">
                                {{ trans('budgeting::lang.here') }}
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>--}}

    {{-- table budget --}}

    {{--	<div class="row">
            <div class="col-sm-12">
                <div class="box box-warning">
                    <div class="box-header">
                        <span class="title-income">My Budget Request</span>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="data-table" class="table table-striped table-condensed table-hover">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Budget Item</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>BR-1283192</td>
                                    <td>Pembelian Modul Buku pembelajaran</td>
                                    <td>3-Okt-23</td>
                                    <td>Asset</td>
                                    <td>140.000.000</td>
                                    <td>
                                        <span class="text-primary">On Process</span>
                                    </td>
                                    <td>
                                        <a href="">
                                            <i class="fa fa-eye" class="text-primary"></i>
                                        </a>
                                        <a href="">
                                            <i class="fa fa-edit" class="text-warning"></i>
                                        </a>
                                        <a href="">
                                            <i class="fa fa-trash" class="text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>BR-1231323</td>
                                    <td>Pembelian Alat Peraga Sekolah</td>
                                    <td>20-Okt-23</td>
                                    <td>Asset</td>
                                    <td>120.000.000</td>
                                    <td>
                                        <span class="text-success">Paid</span>
                                    </td>
                                    <td>
                                        <a href="">
                                            <i class="fa fa-eye" class="text-primary"></i>
                                        </a>
                                        <a href="">
                                            <i class="fa fa-edit" class="text-warning"></i>
                                        </a>
                                        <a href="">
                                            <i class="fa fa-trash" class="text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>--}}


    @include('budgeting::budget.modals.budget_settings_modal')
    {{-- @include('budgeting::budget.modals.add_budget_owner_modal') --}}
    @include('budgeting::budget.modals.add_budget_owner_modal_wizard')
    @endslot
    @endcomponent
    </div>

    <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade view_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade" id="edit_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade" id="create_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    </section>
@stop


@section('javascript')
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>

    <script>

        $(function() {
            $('.apply_for_all').on('click', function() {
                const id = $(this).attr('input_id');
                const value = $('#' + id).val();
                const view = "{{ Request::get('view') }}";

                switch (view) {
                    case 'monthly':
                        $('[id^=month_]').val(value);
                        break;

                    case 'quarterly':
                        $('[id^=quarter_]').val(value);
                        break;

                    default:
                        break;
                }

            });

            $('#financial_year').on('change', function() {
                document.getElementById('financial_year_form').submit();
            });

        });

        new Vue({
            el: '#vue-app',
            data() {
                return {
                    financial_year_start: "{{ $financial_year_start }}",
                    financial_year: "{{ $financial_year }}",
                    business_id: "{{ session('business.id') }}",
                    view: "{{ Request::get('view') }}",
                    chart_of_account_id: '',
                    chart_of_accounts: {!! json_encode($chart_of_accounts) !!},
                    months: [],
                    quarters: [],
                    yearly_budget: 0,
                    eliminate_decimals: true,
                };
            },

            computed: {
                chart_of_account() {
                    const chart_of_account = this.chart_of_accounts.find(account => account.id == this.chart_of_account_id);
                    const default_chart_of_account = {
                        name: '',
                    };

                    return chart_of_account ?
                        chart_of_account :
                        default_chart_of_account;
                },
            },

            methods: {
                onClickEditBudget(e) {
                    this.chart_of_account_id = e.target.getAttribute('chart_of_account_id');

                    switch (this.view) {
                        case 'monthly':
                            !this.chart_of_account || this.chart_of_account.budget == null ?
                                this.setMonthlyBudget({}) :
                                this.setMonthlyBudget(this.chart_of_account.budget);
                            break;

                        case 'quarterly':
                            !this.chart_of_account || this.chart_of_account.budget == null ?
                                this.setQuarterlyBudget({}) :
                                this.setQuarterlyBudget(this.chart_of_account.budget);
                            break;

                        case 'yearly':
                            this.yearly_budget = !this.chart_of_account || this.chart_of_account.budget == null ?
                                0 :
                                this.chart_of_account.budget.yearly;
                            break;

                        default:
                            throw 'No view type found';
                            break;
                    }
                },

                setMonthlyBudget(budget) {
                    if (!Object.keys(budget).length > 0) {
                        for (let i = 1; i <= 12; i++) {
                            this.months[i] = 0;
                        }

                    } else {
                        for (let i = 1; i <= 12; i++) {
                            const month = `month_${i}`;
                            this.months[i] = budget[month];
                        }
                    }
                },

                setQuarterlyBudget(budget) {
                    if (!Object.keys(budget).length > 0) {
                        for (let i = 1; i <= 4; i++) {
                            this.quarters[i] = 0;
                        }

                    } else {
                        for (let i = 1; i <= 4; i++) {
                            this.quarters[i] = budget.quarterly[i];
                        }
                    }
                },
            },
        });

        const ctx = document.getElementById('Chart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                datasets: [{
                    label: 'Weekly',
                    data: [12, 19, 3, 5, 2, 3],
                    borderWidth: 1,
                }],
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                    },
                },
            },
        });


        $(document).ready(function() {
            $('#data-table').DataTable();
        });

        // $(document).ready(function() {
        //     $('#propose-budget').DataTable(){
        // 		select: {
        // 			style: 'os',
        // 			blurable: true
        // 			}
        // 	};
        // });

    </script>
@endsection

@section('css')
    <style>


    </style>
@endsection

@section('javascript')
    <script>
        $(document).ready(function() {
            $(document).on('change', '#business_entities_id', function() {
                getSites();
            });


        });

        function getSites() {
            const data = {
                entities_id: $('#business_entities_id').val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#business_sites').html(result);
                },
            });
        }
    </script>
@endsection


@section('css')
    <link rel="stylesheet"
          href="{{  Module::asset('budgeting:css/app.css').'?version='.config('budgeting.module_version') }}">

    td{
    text-align: center;
    }
@endsection
@section('javascript')
    <script src="{{ Module::asset('budgeting:js/app.js').'?version='.config('budgeting.module_version') }}"></script>
@endsection
