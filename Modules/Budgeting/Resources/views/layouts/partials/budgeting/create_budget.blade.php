@extends('layouts.app')

@section('title', __('e-Budgeting'))
@section('content')
    @include('budgeting::layouts.nav')
    {{ ucfirst(Request::get('view')) }}

    <div class="row">
        @component('budgeting::components.box')
            @slot('body')
                @php
                    $dataTableConfig = [
                        'processing' => true,
                        //                                        'serverSide'=> true,
                        'searching' => false,
                        'paging' => false,
                        'info' => false,
                        'ajax' => '/budget/plans',
                        'order' => [], // disable sort table
                        'columnDefs' => [
                            [
                                // disable sort table
                                'targets' => 'no-sort',
                                'orderable' => false,
                                'searchable' => false,
                            ],
                        ],
                        'columns' => [
                            ['data' => 'name', 'name' => 'name', 'className' => ' width-static'],
                            [
                                'data' => 'amount',
                                'name' => 'amount',
                                'className' => 'text-right number-format display-on-view',
                            ],
                            [
                                'data' => 'used_amount',
                                'name' => 'used_amount',
                                'className' => 'text-right number-format  display-on-view',
                            ],
                            [
                                'data' => 'balance',
                                'name' => 'balance',
                                'className' => 'text-right number-format number-color display-on-view',
                            ],
                        ],
                        // disable sort table
                        'aoColumnDefs' => [
                            ['bSortable' => false, 'aTargets' => [0]],
                            ['bSearchable' => false, 'aTargets' => [0]],
                        ],
                    ];

                    (function () {
                        function getDataTableSetting($isExist, $dataTableConfig, $url = null)
                        {
                            if ($url) {
                                $dataTableConfig['ajax'] = $url;
                            }
                            return $dataTableConfig;
                        }
                    })();

                    (function () {
                        function getTableHeader($isExist)
                        {
                            $header = [
                                ['name' => 'Period', 'class' => ''],
                                ['name' => 'amount', 'class' => 'display-on-view'],
                                ['name' => 'Used amount', 'class' => 'display-on-view'],
                                ['name' => 'Balance', 'class' => 'display-on-view'],
                            ];
                            return $header;
                        }
                    })();

                    (function () {
                        function getUrl($range, $coa, $businessIdentityDefault)
                        {
                            return '/budget/plans?report_range=' .
                                $range .
                                '&chart_of_account_id=' .
                                collect($coa)->keys()->first() .
                                '&business_units_id=' .
                                (collect(
                                    collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ??
                                        [],
                                )->first()->id ??
                                    null) .
                                '&business_entities_id=' .
                                ($businessIdentityDefault ? $businessIdentityDefault->id : null) .
                                '&business_sites_id=' .
                                (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null) .
                                '&financial_year=' .
                                \Illuminate\Support\Carbon::now()->year;
                        }
                    })();
                @endphp
                <div class="row col-md-12 form-add-budget">
                    {{-- <input type="hidden" name="categoryId" id="categoryId" value="{{ $categoryId }}"> --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_entities_id', __('business.business_entities')) !!}<span class="text-danger label-large">*</span>
                                {!! Form::select(
                                    'business_entities_id',
                                    $businessEntities,
                                    null, //$businessIdentityDefault->id,
                                    [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('business.business_entities'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}<span class="text-danger label-large">*</span>
                                {!! Form::select(
                                    'business_sites_id',
                                    $businessIdentityDefault ? $businessIdentityDefault->default_dropdown_sites ?? $businessSites : $businessSites,
                                    null, //, collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null,
                                    [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('business.business_locations'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_units_id', __('business.business_units') . ':') !!}
                                {!! Form::select(
                                    'business_units_id',
                                    $businessIdentityDefault ? $businessIdentityDefault->default_dropdown_units ?? $businessUnits : $businessUnits,
                                    null, //, collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null
                                    [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('business.business_units'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row col-md-12 form-add-budget">
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('category_id', __('Department') . ':') !!}<span class="text-danger label-large">*</span>
                                {!! Form::select('category_id', $categories, auth()->user()->essentials_department_id ?? null, [
                                    'class' => 'form-control select2',
                                    'required',
                                    'style' => 'width: 100%;',
                                    'id' => 'category_id',
                                    in_array(auth()->user()->roles[0]->id, [1, 4, 6]) ? 'enabled' : 'disabled',
                                    'placeholder' => __('Department'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="form-group">
                                {!! Form::label('expense_id', __('expense.expense_category') . ':') !!}<span class="text-danger label-large">*</span>
                                {!! Form::select('expense_id', $expanseCategories, null, [
                                    // {{-- {!! Form::select('expense_id', $keyExpanseCategories, null, [ --}}
                                    'class' => 'form-control select2',
                                    'required',
                                    'style' => 'width: 100%;',
                                    'id' => 'expense_id',
                                    'placeholder' => __('expense.expense_category'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <hr>

                <div class="row form-add-budget">
                    <div class="col-md-6 no-padding">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('coa', __('Charts Of Accounts') . ':') !!}<span class="text-danger label-large">*</span>
                                <div class="fa-w-14 fs-16">
                                    {{-- {!! Form::select('coa', $coa, blank($coa ?? []) ? null : collect($coa)->keys()->first(), [ --}}
                                    {!! Form::select('coa', $coa, null, [
                                        'class' => 'form-control select2 select2-bigger-font select2-results__option',
                                        'style' => 'width: 100%; font-size: 16px; font-weight: bold',
                                        'placeholder' => __('Charts Of Accounts'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('coa_sub', __('Sub coa') . ':') !!}
                                <div>
                                    {!! Form::select('coa_sub', $coaSubs, blank($coaSubs ?? []) ? null : collect($coaSubs)->keys()->first(), [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Charts Of Accounts'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('amount', __('Amount') . ':') !!}
                                <div>
                                    {!! Form::number('amount', '', [
                                        'class' => 'form-control',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Amount'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('quantity', __('Quantity') . ':') !!}
                                <div>
                                    {!! Form::number('quantity', '', [
                                        'class' => 'form-control',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Quantity'),
                                    ]) !!}
                                </div>
                            </div> --}}
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('note', __('Note') . ':') !!}
                            {!! Form::textarea('note', null, ['class' => 'form-control', 'rows' => 3]) !!}
                        </div>
                    </div>
                </div>
                <div class="row col-md-12 form-add-budget">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="year">{{ trans_choice('budgeting::general.financial_year', 1) }}</label><span
                                class="text-danger label-large">*</span>
                            <input type="text" class="form-control year-datepicker" name="financial_year" id="financial_year"
                                value="{{ \Illuminate\Support\Carbon::now()->year }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="month">{{ trans_choice('Financial Month', 1) }}</label><span
                                class="text-danger label-large">*</span>
                            <input type="text" class="form-control month-datepicker" name="financial_month" id="financial_month"
                                value="{{ \Illuminate\Support\Carbon::now()->format('m') }}">
                        </div>
                    </div>


                    <div class="col-md-2">
                        <div class="form-group">
                            {!! Form::label('amount', __('Amount') . ':') !!}
                            <span class="text-danger label-large">*</span>
                            <div>
                                {{-- {!! Form::number('amount', '', [ --}}
                                {!! Form::text('amount', '', [
                                    'class' => 'form-control form-amount',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Amount'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            {!! Form::label('quantity', __('Quantity') . ':') !!}
                            <span class="text-danger label-large">*</span>
                            <div>
                                {!! Form::number('quantity', '', [
                                    'class' => 'form-control',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Quantity'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('note', __('Note') . ':') !!}
                            {!! Form::textarea('note', null, ['class' => 'form-control', 'rows' => 3]) !!}
                        </div>
                    </div> --}}
                </div>
                <div class="col-md-6 no-padding">
                    {{-- <div class="col-md-6">
                        <div class="form-group">
                            <label for="year">{{ trans_choice('budgeting::general.financial_year', 1) }}</label>
                            <input type="text" class="form-control year-datepicker" name="financial_year" id="financial_year"
                                value="{{ \Illuminate\Support\Carbon::now()->year }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="month">{{ trans_choice('Financial Month', 1) }}</label>
                            <input type="text" class="form-control month-datepicker" name="financial_month" id="financial_month"
                                value="{{ \Illuminate\Support\Carbon::now()->format('m') }}">
                        </div>
                    </div> --}}


                    <div class="col-md-12">
                        {{-- <div class="form-group">
                            {!! Form::label('note', __('Note') . ':') !!}
                            {!! Form::textarea('note', null, ['class' => 'form-control', 'rows' => 3]) !!}
                        </div> --}}
                    </div>
                </div>
            </div>




            {{-- style="{{ $showButton ? 'display:block;' : 'display:none' }}"> --}}
            <div class="row form-add-budget" id="button-plan-config" {{-- style="{{ $showButton ? 'display:block;' : 'display:none' }}" --}}>
                <div class="col-md-12">
                    <div class="form-group">
                        {{-- button update status --}}
                        {{-- @if ($isAdmin || $isCanApproveBudget)
                                <div class="row" id="approve-selection"
                                    style="{{ $isBudgetApprove ? 'display:block;' : 'display:none' }}">
                                    <button id="approve-budget" class="btn  btn-primary ladda-button width-100 "
                                        style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: green; border:none"
                                        data-style="expand-right" data-toggle="tooltip" title="Update status  document">
                                        <span class="ladda-label">@lang('Update Status')</span>
                                    </button>
                                </div>
                            @else
                                <div class="row" id="approve-selection"
                                    style="{{ $isBudgetApprove ? 'display:block;' : 'display:none' }}">
                                    <button id="approve-budget" class="btn  btn-primary ladda-button width-100 "
                                        style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: palevioletred; border:none"
                                        disabled data-style="expand-right">
                                        <span class="ladda-label">@lang('Waiting for approval')</span>
                                    </button>
                                </div>
                            @endif --}}



                        {{-- style="{{ $isBudgetApprove ? 'display:none;' : 'display:block' }}"> --}}
                        {{-- @if ($isCanCreateBudget) --}}
                        <div class="row" id="create-selection" {{-- style="{{ $isBudgetApprove ? 'display:none;' : 'display:block' }}" --}}>
                            {{-- <div class="col-md-offset-2 col-md-2">
                                    <button id="clear-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold  create-budget-plan"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: darkgrey; border: none;letter-spacing: 2px"
                                        data-style="expand-right" data-toggle="tooltip" title="Clear datatable">
                                        <span class="ladda-label">@lang('Clear')</span>
                                    </button>
                                </div>
                                <div class=" col-md-2">
                                    <button id="delete-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold  create-budget-plan"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: var(--cikal-red); border: none;letter-spacing: 2px"
                                        data-style="expand-right" data-toggle="tooltip" title="Delete datatable">
                                        <span class="ladda-label">@lang('Delete')</span>
                                    </button>
                                </div>
                                <div class=" col-md-2    ">
                                    <button id="submit-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold  create-budget-plan"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px;letter-spacing: 2px;"
                                        data-style="expand-right" data-toggle="tooltip" title="Create entry datataable">
                                        <span class="ladda-label">@lang('Create')</span>
                                    </button>
                                </div>
                                <div class="col-md-2">
                                    <button id="add-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold create-budget-plan"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: var(--cikal-blue); border: none; letter-spacing: 2px"
                                        data-style="expand-right" data-toggle="tooltip" title="Add entry datatable">
                                        <span class="ladda-label">@lang('Add')</span>
                                    </button>
                                </div> --}}
                        </div>
                        <div class="col-md-10"></div>
                        <div class="col-md-2">
                            <button id="new-selection" class="btn  btn-primary ladda-button width-100 text-bold create-budget-plan"
                                style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: var(--cikal-blue); border: none; letter-spacing: 2px"
                                data-style="expand-right" data-toggle="tooltip" title="Add entry datatable">
                                <span class="ladda-label">@lang('Create')</span>
                            </button>
                        </div>

                        {{--                                <div id="create-selection" --}}
                        {{--                                     style="{{ $isBudgetApprove ? 'display:none;' : 'display:block' }}"> --}}
                        {{--                                    <button --}}
                        {{--                                            id="submit-selection" --}}
                        {{--                                            class="btn  btn-primary ladda-button width-100 create-budget-plan" --}}
                        {{--                                            style="padding: 15px 20px;margin: 0px;margin-top: 20px;" --}}
                        {{--                                            data-style="expand-right"> --}}
                        {{--                                        <span class="ladda-label">@lang( 'Update budget plan' )</span> --}}
                        {{--                                    </button> --}}
                        {{--                                </div> --}}
                        {{-- @else --}}
                        {{--                                    <div id="create-selection" style="{{ $isBudgetApprove ? 'display:block;' : 'display:none' }}"> --}}
                        {{--                                        <button --}}
                        {{--                                                id="submit-selection" --}}
                        {{--                                                class="btn  btn-primary ladda-button width-100 create-budget-plan" --}}
                        {{--                                                style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: red" --}}
                        {{--                                                data-style="expand-right" disabled > --}}
                        {{--                                            <span class="ladda-label">@lang( 'Waiting for approve' )</span> --}}
                        {{--                                        </button> --}}
                        {{--                                    </div> --}}
                        {{-- @endif --}}


                    </div>
                </div>
            </div>

            <hr>
            <div class="row">
                <div class="col-md-12">
                    {{--                        <div class="budget-table-div" id="budget-table-data"> --}}
                    {{--                            <table class="budget-table" id="budget-plan-table"> --}}
                    {{--                                <thead class="thead-budget-table"> --}}
                    {{--                                <tr id="table-budget-thead-tr-1"> --}}
                    {{--                                    <td class="bg-cikal-blue" rowspan="2" style="max-width:30px"> Select </td> --}}
                    {{--                                    <td class="bg-cikal-blue" rowspan="2"> COA code</td> --}}
                    {{--                                    <td class="bg-cikal-blue" rowspan="2"> COA name</td> --}}
                    {{--                                    <td class="bg-cikal-blue" rowspan="2"> Entities</td> --}}
                    {{--                                    <td class="bg-cikal-blue" rowspan="2"> Detail</td> --}}
                    {{--                                    <td class="bg-cikal-blue" rowspan="2"> Amount</td> --}}
                    {{--                                    <td class="bg-cikal-blue"> -</td> --}}
                    {{--                                                                            <td class="each-year" colspan="2"> 2024 </td> --}}
                    {{--                                </tr> --}}
                    {{--                                <tr id="table-budget-thead-tr-2"> --}}
                    {{--                                    <td class="bg-cikal-blue"> Total</td> --}}
                    {{--                                                                            <td class="each-month"> QTY </td> --}}
                    {{--                                                                            <td class="each-month"> JAN </td> --}}
                    {{--                                </tr> --}}
                    {{--                                </thead> --}}

                    {{--                                <tbody id="table-budget-tbody"> --}}
                    {{--                                <tr> --}}
                    {{--                                                                            <td>aa</td> --}}
                    {{--                                                                            <td>bb</td> --}}
                    {{--                                                                            <td>cc</td> --}}
                    {{--                                                                            <td>dd</td> --}}
                    {{--                                                                            <td>ee</td> --}}
                    {{--                                                                            <td>ff</td> --}}
                    {{--                                                                            <td>gg</td> --}}
                    {{--                                                                            <td>hh</td> --}}

                    {{--                                </tr> --}}
                    {{--                                </tbody> --}}
                    {{--                                <tfoot> --}}

                    {{--                                </tfoot> --}}
                    {{--                            </table> --}}
                    {{--                        </div> --}}

                </div>
                <div class="col-md-12">
                    <div class="budget-table-div  " id="budget-table-data">
                        <table class="table width-100 dataTables_wrapper form-inline dt-bootstrap no-footer" id="budget-plan-table">
                            <thead class="thead-budget-table">
                                {{-- <tr id="table-budget-thead-tr-1"> --}}
                                <th><input type="checkbox" id="select-all-checkbox" class="select-all-checkbox"
                                        data-table-id="data-table-budget-plan"></th>
                                <th class=""> COA code</th>
                                <th class=""> COA name</th>
                                <th class=""> Entities</th>
                                <th class=""> COA code</th>
                                <th class=""> COA name</th>
                                <th class=""> Detail</th>
                                <th class=""> Year</th>
                                <th class=""> Month</th>
                                <th class=""> Note</th>
                                <th class=""> Quantity</th>
                                <th class=""> Amount</th>
                                <th class=""> Total</th>
                                <th class=""> Action</th>
                                {{--                                                                            <td class="each-year" colspan="2"> 2024 </td> --}}
                                {{-- </tr> --}}
                            </thead>

                            <tbody id="table-budget-tbody">
                                {{--                                <tr> --}}
                                {{--                                                                            <td>aa</td> --}}
                                {{--                                                                            <td>bb</td> --}}
                                {{--                                                                            <td>cc</td> --}}
                                {{--                                                                            <td>dd</td> --}}
                                {{--                                                                            <td>ee</td> --}}
                                {{--                                                                            <td>ff</td> --}}
                                {{--                                                                            <td>gg</td> --}}
                                {{--                                                                            <td>hh</td> --}}

                                {{--                                </tr> --}}
                            </tbody>
                            <tfoot>

                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col">
                    {{-- <button class="btn btn-success" data-toggle="modal" data-target="#create_budget_modal">Create</button> --}}
                    <button class="btn btn-primary" id="saveAll">Save Selected</button>
                    <button class="btn btn-danger" style="background-color: var(--cikal-red); border: none;"
                        id="deleteAll">Delete
                        Selected</button>
                </div>
            </div>


            @include('budgeting::budget.modals.budget_settings_modal')
            {{-- @include('budgeting::budget.modals.add_budget_owner_modal') --}}
            {{--                @if (!(request()->segment(1) == 'budget' && request()->segment(2) == 'plans')) --}}
            {{--                    @include('budgeting::budget.modals.add_budget_owner_modal_wizard') --}}
            {{--                @endif --}}
        @endslot
    @endcomponent

    <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    <div class="modal fade view_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    {{--    <div class="modal fade" id="edit_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div> --}}
    {{--    <div class="modal fade" id="create_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div> --}}

@stop

@section('css')
    <style>
        .label-large {
            font-size: 1.50rem;
            /* Adjust as needed */
            font-weight: bold;
            /* Optional: Make the text bold */
            padding-left: 5px;
        }

        .text-danger {
            color: red;
        }

        .total-nominal {
            font-weight: normal;
        }

        .total-label {
            font-size: 12px;
            float: right;
            font-weight: 600;
            padding: 0px;
            margin-top: -23px;
        }

        .budget-table-div {
            width: 100%;
            margin-bottom: 20px;
            overflow-x: scroll;
            position: relative;
        }

        .budget-table {
            min-width: 100%;
            width: max-content;
            border-collapse: collapse;
        }


        /*.budget-table tr>td:nth-child(1)*/
        /*{*/
        /*    border-left: 0px;*/
        /*    left: 0px;*/
        /*    width: max-content;*/
        /*    position: sticky;*/
        /*    white-space: nowrap;*/
        /*    overflow: hidden;*/
        /*    text-overflow: ellipsis;*/
        /*}*/
        /*.budget-table tr>td:nth-child(2)*/
        /*{*/
        /*    border-left: 0px;*/
        /*    left: 150px;*/
        /*    width: max-content;*/
        /*    position: sticky;*/
        /*    white-space: nowrap;*/
        /*    overflow: hidden;*/
        /*    text-overflow: ellipsis;*/
        /*}*/
        /*.budget-table tr>td:nth-child(3)*/
        /*{*/
        /*    border-left: 0px;*/
        /*    left: 300px;*/
        /*    width: max-content;*/
        /*    position: sticky;*/
        /*    white-space: nowrap;*/
        /*    overflow: hidden;*/
        /*    text-overflow: ellipsis;*/
        /*}*/
        /*.budget-table tr>td:nth-child(4)*/
        /*{*/
        /*    border-left: 0px;*/
        /*    left: 450px;*/
        /*    width: max-content;*/
        /*    position: sticky;*/
        /*    white-space: nowrap;*/
        /*    overflow: hidden;*/
        /*    text-overflow: ellipsis;*/
        /*}*/
        .budget-table td {
            min-width: 150px;
        }

        .budget-table thead td {
            font-size: 12px;
            border: 1px solid black;
            text-align: center;
            vertical-align: middle !important;
        }

        .budget-table tbody td {
            font-size: 12px;
            padding: 0px 10px;
            border: 1px solid black;
            text-align: center;
            vertical-align: middle !important;
        }

        .bg-cikal-blue {
            border: 1px solid white !important;
            background-color: var(--cikal-blue);
            color: white;
        }

        /* .select2-bigger-font .select2-results__option {
                                                        font-size: 20px;
                                                        font-weight: bold;
                                                    } */
    </style>
@endsection




@section('css')
    <link rel="stylesheet" href="{{ Module::asset('budgeting:css/app.css') . '?version=' . rand(11, 99) }}">
@endsection
@section('javascript')
    <script src="{{ Module::asset('budgeting:js/app.js') . '?version=' . config('budgeting.module_version') }}"></script>
    <script type='text/javascript'>
        let dataTable = [];
        let monthsArray = [];
        let period = [];
        let listPeriods = [];
        let groupedData = [];
        let selections = [];

        // document.addEventListener('DOMContentLoaded', () => {
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();

            const slider = document.querySelector('#budget-table-data');
            let mouseDown = false;
            let startX, scrollLeft;
            let startDragging = function(e) {
                mouseDown = true;
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            };

            let stopDragging = function(event) {
                mouseDown = false;
            };

            $('.select2').select2();

            // setTimeout(function() {
            //     $('.select2').next('.select2-container').find('.select2-results__option').addClass(
            //         'select2-bigger-font');
            // }, 100);

            // $('.select2').on('select2:open', function(e) {
            //     setTimeout(function() {
            //         $('.select2-results__option').addClass('select2-bigger-font');
            //     }, 1); // Use a small delay to ensure styles are applied after dropdown opens
            // });


            // slider.addEventListener('mousemove', (e) => {
            //     e.preventDefault();
            //     if (!mouseDown) {
            //         return;
            //     }
            //     const x = e.pageX - slider.offsetLeft;
            //     const scroll = x - startX;
            //     slider.scrollLeft = scrollLeft - scroll;
            // });

            // slider.addEventListener('mousedown', startDragging, false);
            // slider.addEventListener('mouseup', stopDragging, false);
            // slider.addEventListener('mouseleave', stopDragging, false);

            let isBudgetApprove = @json($isBudgetApprove);
            let budgetPlans = []; //@json($budgetPlans);
            var currentYear = new Date().getFullYear();
            var currentMonth = new Date().getMonth();
            budgetPlans = budgetPlans ?? [];

            let checkAll = [];
            let itemBudgetPlan = [];
            let dataTableClone = [];

            $(document).on('click', '#select-all-checkbox', function(e) {
                const table_id = $(this).data('table-id');
                const isChecked = $(this).is(':checked');
                const dataTableRecent = $('#budget-plan-table').DataTable();

                dataTableRecent.rows().every(function() {
                    const data = this.data();
                    const $row = $(this.node());
                    const $checkbox = $row.find('.row-checkbox');
                    $checkbox.prop('checked', isChecked);

                    if (isChecked) {
                        if (!checkAll.length) {
                            checkAll.push({
                                coa: data.coa,
                                category_id: data.category_id,
                                expense_id: data.expense_id,
                                business_units_id: data.business_units_id,
                                year: data.financial_year,
                                month: data.financial_month
                            });
                            itemBudgetPlan.push(data);
                        }
                        if (!checkAll.find((item) => item.coa === data.coa && item.category_id ===
                                data.category_id && item.expense_id === data.expense_id && item
                                .business_units_id === data.business_units_id && item
                                .year === data
                                .financial_year && item.month === data.financial_month)) {
                            checkAll.push({
                                coa: data.coa,
                                category_id: data.category_id,
                                expense_id: data.expense_id,
                                business_units_id: data.business_units_id,
                                year: data.financial_year,
                                month: data.financial_month
                            });
                            itemBudgetPlan.push(data);
                        }
                    };
                    if (!isChecked) {
                        checkAll = checkAll.filter((item) => item.coa !== data.coa && item
                            .category_id !== data.category_id && item.expense_id !== data
                            .expense_id && item.business_units_id !== data.business_units_id &&
                            item.year !==
                            data.financial_year && item.month !== data.financial_month);

                        itemBudgetPlan = itemBudgetPlan.filter((item) => item.coa !== data.coa &&
                            item.category_id !== data.category_id && item.expense_id !== data
                            .expense_id && item.business_units_id !== data.business_units_id &&
                            item.financial_year !== data.financial_year && item
                            .financial_month !== data.financial_month);
                    }


                });
            });

            $(document).on('click', '.row-checkbox', function() {
                const dataTableRecent = $('#budget-plan-table').DataTable();
                const $row = $(this).closest('tr');
                const isChecked = $(this).is(':checked');
                // const $row = $(this.node());
                const $checkbox = $row.find('.row-checkbox');
                const data = dataTableRecent.row($row).data();
                $checkbox.prop('checked', isChecked);

                if (isChecked) {
                    if (!checkAll.length) {
                        checkAll.push({
                            coa: data.coa,
                            category_id: data.category_id,
                            expense_id: data.expense_id,
                            business_units_id: data.business_units_id,
                            year: data.financial_year,
                            month: data.financial_month
                        });
                        itemBudgetPlan.push(data);
                    }
                    if (!checkAll.find((item) => item.coa === data.coa && item.category_id === data
                            .category_id && item.expense_id === data.expense_id && item
                            .business_units_id === data.business_units_id && item.year === data
                            .financial_year && item.month === data.financial_month)) {
                        checkAll.push(data.coa);
                        itemBudgetPlan.push(data);
                    }
                };
                if (!isChecked) {
                    checkAll = checkAll.filter((item) => item.coa !== data.coa && item.category_id !== data
                        .category_id && item.expense_id !== data.expense_id && item
                        .business_units_id !== data.business_units_id && item.year !== data
                        .financial_year && iteem.month !== data.financial_month);
                    itemBudgetPlan = itemBudgetPlan.filter((item) => item.coa !== data.coa && item
                        .category_id !== data.category_id && item.expense_id !== data.expense_id && item
                        .business_units_id !== data.business_units_id && item
                        .financial_year !== data.financial_year && item.financial_month !== data
                        .financial_month);
                }

                // $('#select-all-checkbox').prop('checked',
                //     totalCheckboxes === $('.row-checkbox:checked').length);

            });

            $('#budget-plan-table tbody').on('click', '#insert-btn ', function(e) {
                e.preventDefault();
                swal({
                    title: `save new item`,
                    text: ' are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        $(this).closest('tr').addClass('selected');
                        let data = table.row($(this).closest('tr')).data();

                        const payload = {
                            quantity: data.quantity,
                            amount: data.amount,
                            business_entities_id: data.business_entities_id,
                            business_sites_id: data.business_sites_id,
                            business_units_id: data.business_units_id,
                            coa: data.coa,
                            coa_sub: data.coa_sub,
                            financial_month: data.financial_month,
                            financial_year: data.financial_year,
                            note: data.note,
                            is_approve: 0,
                            category_id: data.category_id,
                            expense_id: parseInt(data.expense_id),
                        };

                        $.ajax({
                            method: 'post',
                            url: '/budget/plans/insert-one',
                            dataType: 'json',
                            contentType: 'application/json',
                            data: JSON.stringify(payload),
                            success: function(result) {
                                const newDataTable = dataTable.filter((item) => {
                                    return !(item.coa === data.coa && item
                                        .category_id === data.category_id &&
                                        item.expense_id === data
                                        .expense_id && item
                                        .business_units_id === data
                                        .business_units_id &&
                                        item
                                        .financial_year === data
                                        .financial_year && item
                                        .financial_month === data
                                        .financial_month);
                                });
                                dataTable = newDataTable;
                                addSelection();
                                toastr.success('save succeeded');
                            },
                            error: function(e) {
                                console.error(e.responseText);
                            },
                        });
                    }
                });
            });


            $('#budget-plan-table tbody').on('click', '#edit-btn ', function(e) {
                // e.preventDefault();
                // let data = table.row(this).data();
                // let data = table.row($(this).parents('tr')).data();
                $('#budget-plan-table tbody tr').removeClass('selected');
                $(this).closest('tr').addClass('selected');
                let data = table.row($(this).closest('tr')).data();
                console.log({
                    data
                });

                $('#textHidden').val(JSON.stringify(data));
                // populateEditModal(data);
                $('#editCoaId').val(data.coa).trigger('change');
                // $('#editSubCoaId').val(data.coa_sub).trigger('change');
                const optionSubCoa = document.createElement('option');
                optionSubCoa.value = data.coa_sub;
                optionSubCoa.textContent = data.coa_sub_name;
                const selectElementSubCoa = document.querySelector(
                    'select[name="editSubCoaId"]');
                selectElementSubCoa.appendChild(optionSubCoa);
                selectElementSubCoa.value = data.coa_sub;
                $('#editSubCoaId').trigger('change');

                $('#editFinancialYear').val(data.financial_year);
                $('#editFinancialMonth').val(data.financial_month);
                $('#editQty').val(data.quantity);
                $('#editAmount').val(data.amount);
                $('#editNote').val(data.note);

                dataTableClone = dataTable;
                dataTableClone = dataTableClone.filter((item) => {
                    return !(item.coa === data.coa && item.expense_id === data.expense_id && item
                        .category_id === data.category_id && item.business_units_id === data
                        .business_units_id && item.financial_year === data.financial_year &&
                        item.financial_month === data.financial_month);
                });

                $('#editModal').modal('show');
                // $('#editModal').on('shown.bs.modal', function() {
                //     // Focus on the Select2 element
                //     $('#editCoaId').select2('open');
                // });
            });

            $('#editModal .close').on('click', function() {
                $('#editModal').modal('hide');
            });

            $('#closeModal').on('click', function() {
                $('#editModal').modal('hide');
            });

            $('.form-add-budget').on('input', '.form-amount', function() {
                // On input, display the plain numeric value
                const cleanedValue = cleanValue($(this).val());
                $(this).val(cleanedValue);
            });

            $('.form-add-budget').on('focus', '.form-amount', function() {
                // On focus, remove currency formatting to allow plain numeric input
                const cleanedValue = cleanValue($(this).val());
                $(this).val(cleanedValue);
            });

            $('.form-add-budget').on('blur', '.form-amount', function() {
                // On blur, format as currency
                const cleanedValue = parseFloat(cleanValue($(this).val())) || 0;
                const formattedValue = formatCurrency(cleanedValue);
                $(this).val(formattedValue);
            });

            const formatCurrency = (value) => {
                // Format number as currency
                return value.toLocaleString('id-ID', {
                    style: 'currency',
                    currency: 'IDR', // Adjust to your desired currency
                    minimumFractionDigits: 0,
                    // minimumFractionDigits: 2
                });
            };

            const cleanValue = (formattedValue) => {
                return formattedValue.replace(/[^\d]/g, '');
                // let cleanedValue = formattedValue.replace(/[^\d,.-]/g, '');
                // if (cleanedValue.includes(',')) {
                //     cleanedValue = cleanedValue.replace(/,/g, '.').replace(/(?<=\.\d+)\./g, ',');
                // }
                // return cleanedValue.replace(/\.(?=\d{3,})/g, '');            
                // Remove any formatting to get a plain numeric value
                // return value.replace(/[^0-9,.-]/g, '').replace(',', '').replace('.', '');
            };


            // $('#editModal').on('show.bs.modal', function(e) {
            //     $('#status_modal .close').removeAttr('data-dismiss');
            // });

            // $('#editModal').on('hidden.bs.modal', function(e) {
            //     $('#status_modal .close').attr('data-dismiss', 'modal');
            //     $('#status_modal').modal('show');
            // });

            $('#saveChanges').click(function() {
                let updatedData = $('#editForm').serializeArray().reduce(function(obj, item) {
                    obj[item.name] = item.value;
                    return obj;
                }, {});

                let dataOld = JSON.parse($('#textHidden').val());
                dataOld.amount = updatedData.amount;
                dataOld.coa = updatedData.editCoaId;
                dataOld.financial_year = updatedData.financial_year;
                dataOld.financial_month = updatedData.editFinancialMonth;
                dataOld.quantity = updatedData.qty;
                dataOld.coa_sub = updatedData.editSubCoaId;
                dataOld.note = updatedData.editNote;

                let rowIndex = table.row('.selected').index(); // this return undefned
                let rowData = table.row(rowIndex).data();
                let coaName = '',
                    glCode = '';
                const coaNameGlCode = $('#editCoaId').select2('data')[0].text;
                const matches = coaNameGlCode.match(/^(.+?)\s*\(([^)]+)\)$/);
                if (matches) {
                    coaName = matches[1].trim();
                    glCode = matches[2].trim();
                }

                const itemFound = dataTableClone.find((item) => {
                    return (
                        item.coa === updatedData['editCoaId'] && item.financial_year ===
                        updatedData[
                            'editFinancialYear'] && item.financial_month === updatedData[
                            'editFinancialMonth']
                    )
                });
                if (itemFound) {
                    swal({
                        title: `cannot change to this coa, ${coaName} coa already exist`,
                        text: '',
                        icon: 'warning',
                        // buttons: true,
                        dangerMode: true,
                    })
                    return false;
                }
                dataTableClone.push(dataOld);

                // rowData['businesss_entities_id'] = $('#business_entities_id').val();
                // rowData['businesss_sites_id'] = $('#business_sites_id').val();
                // rowData['businesss_units_id'] = $('#business_units_id').val();
                // rowData['quantity'] = parseInt($('#editQty').val());
                // rowData['amount'] = parseFloat($('#editAmount').val());
                // rowData['coa'] = updatedData['editCoaId'];
                // rowData['coa_name'] = coaName;
                // rowData['gl_code'] = glCode;
                // rowData['coa_sub'] = updatedData['editSubCoaId'];
                // rowData['coa_sub_name'] = $('#editSubCoaId').select2('data')[0].text;;
                // rowData['financial_month'] = updatedData['editFinancialMonth'];
                // rowData['financial_year'] = updatedData['financial_year'];
                // rowData['is_approve'] = 0;
                // rowData['note'] = $('#note').val();
                // rowData['site_name'] = $('#business_sites_id').select2('data')[0].text;
                // rowData['unit_name'] = $('#business_units_id').select2('data')[0].text;

                let formattedAmount = new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format($('#editAmount').val());
                // $('#amount').val(formattedAmount);
                // $('#financial_year').val(updatedData['financial_year']);
                // $('#financial_month').val(updatedData['editFinancialMonth']);

                // table.row(rowIndex).data(rowData).draw(false);
                // table.row(rowIndex).data(populatedRow).draw(false);
                // table.draw();
                dataTable = dataTableClone;
                // dataTable.sort((x, y) => x.month - y.month);
                dataTable.sort((x, y) => {
                    // Sort by month if years are the same
                    if (x.financial_year === y.financial_year) {
                        return x.financial_month - y
                            .financial_month;
                    }
                    // Otherwise sort by year
                    return x.financial_year - y.financial_year;
                });
                addSelection();
                $('#editModal').modal('hide');
            });

            $('#budget-plan-table tbody').on('click', '#delete-btn ', function(e) {
                e.preventDefault();
                $(this).closest('tr').addClass('selected');
                let data = table.row($(this).closest('tr')).data();
                const unitOrSite = data.unit_name ?? data.site_name;

                swal({
                    title: `delete coa ${data.coa_name} - ${data.financial_year} - ${data.financial_month} - ${unitOrSite}`,
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        const newDataTable = dataTable.filter((item) => {
                            return !(
                                item.coa === data.coa && item
                                .category_id === data.category_id &&
                                item.expense_id === data
                                .expense_id && item
                                .business_units_id === data
                                .business_units_id &&
                                item.financial_year === data
                                .financial_year && item.financial_month === data
                                .financial_month
                            );
                        });
                        dataTable = newDataTable;
                        addSelection();
                    }
                });
            });

            $('#saveAll').click(function(e) {
                e.preventDefault();

                if (!checkAll.length) {
                    toastr.info('please select item budget plan');
                    return false;
                }

                swal({
                    title: 'save selected budget plan',
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        itemBudgetPlans = itemBudgetPlan.map((item) => {
                            // item['category_id'] = $('#categoryId').val();
                            item['category_id'] = $('#category_id').val();
                            return item;
                        })

                        $.ajax({
                            method: 'post',
                            url: '/budget/plans/insert-bulk',
                            dataType: 'json',
                            contentType: 'application/json',
                            data: JSON.stringify({
                                budget_details: itemBudgetPlans
                            }),
                            success: function(result) {
                                const data = dataTable.filter((item) =>
                                    !itemBudgetPlan.some((other) => {
                                        return (
                                            other.coa === item.coa && other
                                            .category_id === item
                                            .category_id && other
                                            .expense_id === item
                                            .expense_id && other
                                            .financial_year === item
                                            .financial_year &&
                                            other.financial_month === item
                                            .financial_month
                                        );
                                    })
                                );
                                dataTable = (dataTable.length === itemBudgetPlan
                                    .length) ? [] : data;
                                reloadTable();
                                itemBudgetPlan = [];
                                toastr.success('save succeeded');
                            },
                            error: function(e) {
                                console.error(e.responseText);
                            },
                        });
                    }
                });
            });

            $('#deleteAll').click(function(e) {
                if (!checkAll.length) {
                    toastr.info('please select item budget plan');
                    return false;
                }

                e.preventDefault();
                swal({
                    title: 'delete selected budget plan',
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        const data = dataTable.filter((item) =>
                            !itemBudgetPlan.some((other) => {
                                return (
                                    other.coa == item.coa &&
                                    other.category_id == item.category_id &&
                                    other.expense_id == item.expense_id &&
                                    other.financial_year == item.financial_year &&
                                    other.financial_month == item.financial_month
                                );
                            })
                        );

                        dataTable = data;
                        addSelection();

                    }
                });
            });

            $('#financial_year').datepicker({
                uiLibrary: 'bootstrap4',
                format: "yyyy", // Set the date format to show only the year
                startView: "years", // Set the starting view to years
                minViewMode: "years", // Set the minimum view to years
                autoclose: true,
                defaultViewDate: {
                    year: currentYear
                }
            });

            $('#financial_month').datepicker({
                uiLibrary: 'bootstrap4',
                format: "mm", // Set the date format to show month and year
                startView: "months", // Set the starting view to months
                minViewMode: "months", // Set the minimum view to months
                autoclose: true,
                defaultViewDate: {
                    year: currentYear,
                    month: '04'
                } // Adjust as needed
            });

            $('#category_id').change(function() {
                const payload = {
                    category_id: $('#category_id').val()
                }

                $.ajax({
                    method: 'get',
                    url: '/budget/get-expense-by-category',
                    dataType: 'html',
                    data: payload,
                    success: function(result) {
                        $('#expense_id').html(result);
                    }
                });
            });

            $('#financial_month').on('change', function() {
                console.log($(this).val())
            })


            $('#financial_year').on('change', function() {
                console.log($(this).val())
            });

            function getAllInput(check = false) {
                let coa_name = ($('#coa  option:selected').text())
                let site_name = ($('#business_sites_id  option:selected').text())
                let unit_name = ($('#business_units_id  option:selected').text())
                let coa_sub = ($('#coa_sub  option:selected').text())
                let gl_code = '-'
                const match = coa_name.match(/\(([^)]+)\)/);
                coa_name = coa_name.replace(/\([^)]+\)/g, '').trim();

                if (match) {
                    gl_code = match[1].trim();
                }
                var values = {
                    'coa_name': coa_name,
                    'gl_code': gl_code,
                    'coa_sub_name': coa_sub,
                    'site_name': checkEmptyString(site_name, null),
                    'unit_name': checkEmptyString(unit_name, null),
                    'is_approve': 0
                };

                $('.form-add-budget .form-control').each(function() {
                    let value = this.value;
                    if (this.name == 'quantity') {
                        value = checkEmptyString(value, 1) * 1
                    } else if (this.name == 'amount') {
                        value = checkEmptyString(cleanValue(value), 0) * 1
                    } else if (this.name == 'business_units_id') {
                        value = checkEmptyString(value, null)
                        values['unit_name'] = value ? values['unit_name'] : null;
                    } else if (this.name == 'business_sites_id') {
                        value = checkEmptyString(value, null)
                        values['site_name'] = value ? values['site_name'] : null;
                    } else if (this.name == 'coa_sub') {
                        value = checkEmptyString(value, null)
                        values['coa_sub_name'] = value ? values['coa_sub_name'] : null;
                    } else if (this.name == 'coa') {
                        value = checkEmptyString(value, null)
                        values['coa_name'] = value ? values['coa_name'] : null;
                    } else {
                        value = checkEmptyString(value, null)
                    }
                    values[this.name] = value;
                });

                if (check) {
                    if ((!values['business_sites_id']) || (!values['coa']) || (!values['coa_sub']) || (!values[
                            'business_entities_id'])) {
                        toastr.error('Wrong data format please check again');
                        return false
                    }
                }


                return values;
            }


            if (budgetPlans) {
                budgetPlans.forEach(function(d) {
                    if (d.budget_details) {
                        d.budget_details.forEach(function(d) {
                            d.coa_sub_name = d.chart_of_account_sub ? d.chart_of_account_sub.name :
                                null
                            d.coa_sub = d.coa_sub_id ?? null
                            d.coa = d.chart_of_account_id ?? null
                            d.coa_name = d.chart_of_account ? d.chart_of_account.name : null
                            d.gl_code = d.chart_of_account ? d.chart_of_account.gl_code : null
                            d.unit_name = d.business_unit ? d.business_unit.name : null
                            d.site_name = d.business_site ? d.business_site.name : null
                            d.financial_month = d.financial_month ? (d.financial_month < 10 ?
                                `0${d.financial_month}` : d.financial_month) : null
                            dataTable.push(d);
                        })
                    }


                })

                // var groupColumn = [1, 2];
                var groupColumn = [2, 3];
                var table = $('#budget-plan-table').DataTable({
                    data: dataTable.sort((a, b) => {
                        // Compare financial_year first
                        if (a.financial_year !== b.financial_year) {
                            return a.financial_year - b.financial_year;
                        }

                        // If financial_year is the same, compare financial_month
                        return a.financial_month - b.financial_month;
                    }),
                    'searching': false,
                    'paging': false,
                    'info': false,
                    "columns": [{
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row, meta) {
                                return '<input type="checkbox" class="row-checkbox" value="' + row
                                    .id + '">';
                            }
                        },
                        {
                            "data": "coa"
                        },
                        {
                            "data": "business_units_id"
                        },
                        {
                            "data": "unit_name",
                            'render': function(data, type, rowData, meta) {
                                if (type === 'display') {
                                    data = data ?? rowData.site_name
                                }
                                return data;
                            }
                        },
                        {
                            "data": "gl_code",
                            'orderable': false
                        },
                        {
                            "data": "coa_name",
                            'orderable': false
                        },
                        {
                            "data": "coa_sub_name",
                            'orderable': false
                        },
                        {
                            "data": "financial_year",
                            'orderable': false
                        },
                        {
                            "data": "financial_month",
                            'orderable': false
                        },
                        {
                            "data": "note",
                            'orderable': false,
                            'defaultContent': '-'
                        },
                        {
                            "data": "quantity",
                            'orderable': false
                        },
                        {
                            "data": "amount",
                            'orderable': false,
                            'render': function(data, type, rowData, meta) {
                                if (type === 'display') {
                                    data = formatNumber(data)
                                }
                                return data;
                            }
                        },
                        {
                            "data": "amount",
                            'orderable': false,
                            'render': function(data, type, rowData, meta) {
                                if (type === 'display') {
                                    data = formatNumber(rowData.amount * rowData.quantity)
                                }
                                return data;
                            }
                        },
                        {
                            "data": null,
                            "orderable": false,
                            "render": function(data, type, rowData, meta) {
                                if (type === 'display') {
                                    return `<button class="btn btn-sm btn-success insert-btn" style="margin-right: 0.25rem" data-id="${rowData.id}" id="insert-btn" ><i class="fas fa-plus"></i> Save</button>
                                <button class="btn btn-sm btn-primary edit-btn" style="width:30%" data-id="${rowData.id}" id="edit-btn" >Edit</button>
                                <button class="btn btn-sm btn-danger delete-btn" style="background-color: var(--cikal-red); border: none;" data-id="${rowData.id}" id="delete-btn" >Delete</button>`;
                                    // return `<button class="btn btn-sm btn-success insert-btn" style="margin-right: 0.25rem" data-id="${rowData.id}" id="insert-btn" ><i class="fas fa-plus"></i> Save</button>
                                //     <button class="btn btn-sm btn-danger delete-btn" style="background-color: var(--cikal-red); border: none;" data-id="${rowData.id}" id="delete-btn" >Delete</button>`;
                                }
                                return data;
                            }
                        }
                    ],
                    headerCallback: function(thead, data, start, end, display) {
                        if (!$('#select-all-checkbox').length) {
                            $(thead).find('th').eq(0).html(
                                '<input type="checkbox" id="select-all-checkbox">');
                        }
                    },
                    columnDefs: [{
                            targets: [1, 2, 3],
                            visible: false,
                        },
                        {
                            'targets': 'no-sort',
                            'orderable': false,
                            'searchable': false,
                        }
                    ],
                    order: [],
                    stripeClasses: [],
                    drawCallback: function(settings) {
                        var api = this.api();
                        var rows = api.rows({
                            page: 'current'
                        }).nodes();
                        var last = null;
                        var tbodyData = this.api().data()
                        // console.log('tbodyData', tbodyData)
                        api.columns(groupColumn, {
                            page: "current"
                        }).every(function(groupIndex) {
                            this.data().each(function(group, i) {
                                if (last !== group) {
                                    if (groupIndex == groupColumn[groupColumn.length -
                                            1]) {
                                        let total = tbodyData.reduce(function(s, a) {
                                            if (a.unit_name == group) {
                                                return s + (a.quantity * a
                                                    .amount);
                                            } else {
                                                return s
                                            }
                                        }, 0);

                                        $(rows)
                                            .eq(i)
                                            .before(
                                                '<tr class="group bg-cikal-blue">' +
                                                '<td colspan="9">' +
                                                (group ?? tbodyData[i]['site_name']) +
                                                ' | ' + tbodyData[i]['financial_year'] +
                                                ' ' + tbodyData[i]['financial_month'] +
                                                '</td>' +
                                                '<td colspan="9">' +
                                                formatNumber(total) +
                                                '</td>' +
                                                '</tr>'
                                            );
                                        // console.log(group, i, groupIndex, total, tbodyData[i])
                                    }
                                    last = group;

                                } else {

                                }
                            });
                        });
                    },
                });

                $('#budget-plan-table').on('click', 'tr.group', function() {
                    $(this).nextUntil('.group').toggle();
                    table.draw(false);
                });

                table.on('click', 'tbody tr', function(e) {
                    e.currentTarget.classList.toggle('selected');
                });

                // addSelection()
            }


            $(document).on('click', '.create-budget-plan', function(e) {
                const id = this.id
                if (id == 'add-selection') {
                    let data = getAllInput();
                    if (data) {
                        dataTable.push(data);
                        addSelection();
                        toastr.info('Add budget plan successfully');
                    }
                } else if (id == 'new-selection') {
                    let year = $('#financial_year').val();
                    let month = $('#financial_month').val();

                    if (!$('#business_entities_id ').val().length || !$('#expense_id').val().length || !$(
                            '#business_sites_id ').val()
                        .length || !$('#coa ').val().length || !cleanValue($('#amount').val()).length || !$(
                            '#quantity ').val().length) {
                        swal({
                            title: 'please fill entities, sites, units, expense, coa, amount, qty completed',
                            text: '',
                            icon: 'info',
                            // buttons: true,
                            dangerMode: true,
                        });
                        return false;
                    }

                    $.ajax({
                        method: 'GET',
                        url: '/budget/plans/already-insert',
                        dataType: 'json',
                        contentType: 'application/json',
                        data: {
                            business_entities_id: $('#business_entities_id ').val(),
                            business_sites_id: $('#business_sites_id').val(),
                            business_units_id: $('#business_units_id').val(),
                            chart_of_account_id: $('#coa').val(),
                            coa_sub_id: $('#coa_sub').val(),
                            // category_id: $('#categoryId').val(),
                            category_id: $('#category_id').val(),
                            expense_id: $('#expense_id').val(),
                            financial_year: year,
                            financial_month: month,
                        },
                        success: function(result) {
                            if (result.data) {
                                swal({
                                    title: `${$('#coa option:selected').text() } already input`,
                                    text: '',
                                    icon: 'info',
                                    // buttons: true,
                                    dangerMode: true,
                                });
                            } else {
                                let data = getAllInput();
                                // data.category_id = $('#categoryId').val();
                                data.category_id = $('#category_id').val();
                                
                                if (data) {
                                    dataTable.push(data);
                                    addSelection();
                                    toastr.info('Add budget plan successfully');
                                    // toastr.success('Add budget plan successfully');
                                    // clearFormEntry();
                                }
                            }
                        },
                    });

                } else if (id == 'clear-selection') {
                    dataTable = [];
                    // monthsArray = [];
                    // period = [];
                    // listPeriods = [];
                    // groupedData = [];
                    // selections = [];
                    reloadTable()
                    toastr.info('Clear budget plan successfully');
                    // clearTableHtml()
                } else if (id == 'delete-selection') {
                    dataTable = removeDataTableBySelections()
                    reloadTable()
                    // dataTable = deleteBySelections(dataTable)
                    //
                    // monthsArray = [];
                    // period = [];
                    // listPeriods = [];
                    // groupedData = [];
                    // addSelection()
                    toastr.info('Delete budget plan successfully');

                } else if (id == 'submit-selection') {
                    $.ajax({
                        method: 'POST',
                        url: '/budget/plans/create',
                        dataType: 'json',
                        data: {
                            'budget_details': dataTable
                        },
                        beforeSend: function(xhr) {
                            // __disable_submit_button(form.find('button[type="submit"]'));
                        },
                        success: function(result) {
                            if (result.success == true) {
                                // $('#create_budget_plan').modal('hide');
                                toastr.success(result.msg);
                                location.reload();
                                // const filteredArray = tableConfig.filter((element, index) => index < 4)
                                // reloadTable(filteredArray);
                                // checkApprove();
                                // console.log(tableConfig, filteredArray)
                            } else {
                                toastr.error(result.msg);
                                // form.find('button[type="submit"]').attr('disabled', false);

                            }
                        },
                    });
                }
            });

            $(document).on('click', '#approve-budget', function(e) {
                // // console.log(e.offsetX , $(this).width());
                // const year = $('#financial_year').val();
                // const business_units_id = $('select#business_units_id').val();
                // const business_entities_id = $('select#business_entities_id').val();
                // const business_sites_id = $('select#business_sites_id').val();
                // const coa = $('select#coa').val();
                // const tableName = $(this).closest('tr').data('table-name');
                // const period = $(this).closest('tr').data('period');
                //

                var url = "/budget/plans/show/modal/update-status";
                $.ajax({
                    method: 'POST',
                    url: url,
                    data: {
                        'budget_details': getApprovalData()
                    },
                    dataType: 'html',
                    success: function(result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            })

            function clearFormEntry() {
                // $('#business_entities_id').val('');
                // $('#business_sites_id').val('');
                // $('#business_units_id').val('');
                $('#coa').val(null).trigger('change');
                $('#coa_sub').val(null).trigger('change');
                $('#amount').val('');
                $('#quantity').val('');
                $('#note').val('');
            }

            function getApprovalData() {
                let selectionRows = table.rows('.selected').data().toArray();
                return selectionRows.length ? selectionRows : dataTable;
            }

            function removeDataTableBySelections() {
                let selectionRows = table.rows('.selected').data().toArray();
                // let data = getAllInput();
                if (selectionRows.length > 0) {
                    let filtered = [];
                    dataTable.forEach(function(d) {
                        // console.log(d.coa, data.coa, d.coa_sub, data.coa_sub, d.financial_year, data.financial_year, d.financial_month, data.financial_month)
                        let selectedRow = selectionRows.find(row => row.coa == d.coa && row.coa_sub == d
                            .coa_sub && row.financial_year == d.financial_year && row.financial_month ==
                            d.financial_month)
                        if (!selectedRow) {
                            filtered.push(d)
                        }
                        // if (!(d.business_sites_id == data.business_sites_id && d.business_units_id == data.business_units_id && d.coa == data.coa && d.coa_sub == data.coa_sub && d.financial_year == data.financial_year && d.financial_month == data.financial_month)) {
                        //     filtered.push(d)
                        // }
                    });
                    return filtered;

                } else {
                    return dataTable
                }
            }

            function clearTableHtml() {
                $('.thead-budget-table .each-year').each(function() {
                    $(this).remove()
                });

                $('.thead-budget-table .each-month').each(function() {
                    $(this).remove()
                });

                $('tbody tr').each(function() {
                    $(this).remove()
                });

            }

            function deleteBySelections(dataTable) {
                let filtered = [];

                if (selections.length > 0) {
                    selections.forEach(function(data) {
                        dataTable.forEach(function(d) {
                            // console.log(d.coa, data.coa, d.financial_year, data.financial_year, d
                            //     .financial_month, data.financial_month)
                            if (!(d.business_sites_id == data.business_sites_id && d
                                    .business_units_id == data.business_units_id && d.coa == data
                                    .coa && d.coa_sub == data.coa_sub && d.financial_year == data
                                    .financial_year)) {
                                filtered.push(d)
                            }
                        });
                    });
                    dataTable = filtered
                    monthsArray = [];
                    period = [];
                    listPeriods = [];
                    groupedData = [];
                }

                return dataTable;
            }

            function reloadTable() {
                table.clear();
                table.rows.add(dataTable);
                table.draw();
            }

            function reloadTableAjax(data) {
                if (data) {
                    // console.log(new URLSearchParams(data).toString());
                    $.ajax({
                        method: 'GET',
                        url: '/budget/plans',
                        dataType: 'json',
                        data: data,
                        success: function(result) {
                            let budgetPlans = result['budgetPlans'];
                            // if (result ? result['isBudgetApprove'] : false) {
                            //     $('#submit-selection').attr('disabled', true);
                            //     $('#submit-selection').css('background-color', 'red')
                            //     $('#approve-selection').css('display', 'block')
                            //     $('#create-selection').css('display', 'none')
                            //     $('#submit-selection span').html('waiting for approve')
                            // } else {
                            //     $('#submit-selection span').html('CREATE')
                            //     $('#approve-selection').css('display', 'none')
                            //     $('#create-selection').css('display', 'block')
                            //     $('#submit-selection').css('background-color', '#fea431')
                            //     $('#submit-selection').attr('disabled', false);
                            // }

                            if (result ? result['isCanCreateBudget'] : false) {
                                // $('#button-plan-config').css('display', 'block')
                            }

                            // if (result ? result['showButton'] : false) {
                            //     $('#button-plan-config').css('display', 'block')
                            // } else {
                            //     $('#button-plan-config').css('display', 'none')
                            // }

                            dataTable = [];
                            if (budgetPlans) {
                                budgetPlans.forEach(function(d) {
                                    if (d.budget_details) {
                                        d.budget_details.forEach(function(d) {
                                            d.coa_sub_name = d.chart_of_account_sub ? d
                                                .chart_of_account_sub.name : null
                                            d.coa_sub = d.coa_sub_id ?? null
                                            d.coa = d.chart_of_account_id ?? null
                                            d.coa_name = d.chart_of_account ? d
                                                .chart_of_account.name : null
                                            d.gl_code = d.chart_of_account ? d
                                                .chart_of_account.gl_code : null
                                            d.unit_name = d.business_unit ? d
                                                .business_unit.name : null
                                            d.site_name = d.business_site ? d
                                                .business_site.name : null
                                            d.financial_month = d.financial_month ? (d
                                                .financial_month < 10 ?
                                                `0${d.financial_month}` : d
                                                .financial_month) : null
                                            dataTable.push(d);
                                        })
                                    }
                                })
                                reloadTable()
                            }
                        }
                    });
                }

            }

            function addSelection() {
                // groupedData = getGroupData(dataTable, ['financial_year', 'coa_sub', 'business_sites_id',
                //     'business_units_id'
                // ]);
                groupedData = getGroupData(dataTable, ['financial_year', 'financial_month', 'category_id',
                    'expense_id', 'coa_sub',
                    'business_sites_id',
                    'business_units_id'
                ]);

                // monthsArray = Object.keys(listPeriods);
                // console.log('listPeriods', listPeriods)
                // const dateArray = monthsArray.map(month => new Date(month + '-01'));
                // const maxMonth = Math.max(...dateArray);
                // const minMonth = Math.min(...dateArray);
                // period = getAllMonths(minMonth, maxMonth)
                // var theadFirst = document.getElementById('table-budget-thead-tr-1');
                // var theadSecond = document.getElementById('table-budget-thead-tr-2');
                // var tbody = document.getElementById('table-budget-tbody');
                //
                // clearTableHtml()
                //
                // period.forEach(function (value) {
                //     var cellFirst = document.createElement('td');
                //     cellFirst.textContent = new Date(value + '-01').getFullYear();
                //     cellFirst.className = 'each-year';
                //     cellFirst.colSpan = 3;
                //     theadFirst.appendChild(cellFirst);
                //
                //     var cellThree = document.createElement('td');
                //     cellThree.className = 'each-month';
                //     cellThree.textContent = 'QTY'
                //     theadSecond.appendChild(cellThree);
                //
                //     var cellSecond = document.createElement('td');
                //     const options = {month: 'short'};
                //     const formattedDate = new Intl.DateTimeFormat('id-ID', options).format(new Date(value + '-01'));
                //     cellSecond.textContent = formattedDate
                //     cellSecond.className = 'each-month';
                //     theadSecond.appendChild(cellSecond);
                //
                //     var cellFour = document.createElement('td');
                //     cellFour.className = 'each-month';
                //     cellFour.textContent = 'Note'
                //     theadSecond.appendChild(cellFour);
                //
                //
                // })
                //
                // console.log('groupedData', groupedData)
                dataTable = [];
                Object.keys(groupedData).forEach(function(data) {
                    groupedData[data].forEach(function(d) {
                        dataTable.push(d)
                    })
                    // addTbodyRow(tbody, groupedData, data)
                    // let dataLength = groupedData[data].length
                    // if(dataLength > 1){
                    //    addTbodyRowWithChild(tbody, groupedData, data)
                    // }else {
                    //     addTbodyRow(tbody, groupedData, data)
                    // }
                });
                reloadTable();
                //
                // console.log('ads', groupedData);
                //
                // console.log(dataTable, monthsArray, period)
            }


            function getGroupData(dataTable, groupBys) {
                let updateKey = null
                groupedData = dataTable.reduce((result, item, i) => {
                    let key = ''

                    groupBys.forEach(function(d) {
                        key = key + (item[d] ?? '') + '-';

                    })

                    listPeriods[`${item.financial_year}-${item.financial_month}`] = null;
                    if (!result[key]) {
                        result[key] = [];

                    }

                    const existingItemIndex = result[key].findIndex(function(d) {
                        return d.financial_year == item.financial_year && d.financial_month == item
                            .financial_month && d.coa == item.coa && d.coa_sub == item.coa_sub && d
                            .business_sites_id == item.business_sites_id && d.business_units_id ==
                            item.business_units_id
                    });

                    if (existingItemIndex >= 0) {
                        result[key][existingItemIndex] = item;
                        updateKey = key

                    } else {
                        result[key].push(item);
                    }

                    if (existingItemIndex >= 0) {
                        if (result[key][i] ?? false) {
                            result[key][i]['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                        }
                        // console.log('asllll', result, key, i)
                    }
                    return result;
                }, []);

                if (updateKey) {
                    groupedData[updateKey].map(function(d) {
                        d['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                        return d
                    })
                }

                return groupedData;
            }

            function addTbodyRowWithChild() {
                appendTdWithChild(tbody, row, (item.coa_name ?? '') + ' (' + (item.gl_code ?? '') + ')')
            }

            function addTbodyRow(tbody, groupedData, key) {
                let item = groupedData[key][0]
                // console.log(key, 'groupedData')
                var row = document.createElement('tr');
                let total = groupedData[key].reduce(function(s, a) {
                    return s + (a.quantity * a.amount);
                }, 0);

                appendCheckBox(tbody, row, item)
                appendTd(tbody, row, item.gl_code ?? '-')
                appendTd(tbody, row, item.coa_name ?? '-')
                appendTd(tbody, row, item.unit_name ?? item.site_name ?? '-')
                appendTd(tbody, row, item.coa_sub_name ?? '-')
                appendTd(tbody, row, formatNumber(item.amount ?? 1))
                appendTd(tbody, row, formatNumber(total))


                period.forEach(function(value) {
                    let cellValue = 0;
                    let cellQty = 0;
                    let note = '-'
                    groupedData[key].forEach(function(item) {
                        if (value == `${item.financial_year}-${item.financial_month}`) {
                            cellValue = item.quantity * item.amount;
                            cellQty = item.quantity
                            note = item.note ?? '-'
                        }
                    })
                    appendTd(tbody, row, cellQty)
                    appendTd(tbody, row, formatNumber(cellValue))
                    appendTd(tbody, row, note)
                })
            }

            function formatNumber(number) {
                return new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR"
                }).format(number);
            }

            function checkEmptyString(text, defaultValue) {
                if (typeof text === "string" && text.trim() !== "") {
                    return text;
                } else if (typeof text === 'number') {
                    return text * 1;
                } else {
                    return defaultValue;
                }
            }

            function appendTd(tbody, row, value) {

                var cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
                tbody.appendChild(row);
            }

            function appendCheckBox(tbody, row, item) {
                var cell = document.createElement('td');
                cell.innerHTML = `<td>
                        <input
                               data-coa="${item.coa}"
                               data-financial-year="${item.financial_year}"
                               data-financial-month="${item.financial_month}"
                               data-coa-sub="${item.coa_sub}"
                               data-coa="${item.coa}"
                               class="checkbox-table" type="checkbox" id="sindicate-345">
                    </td>`
                row.appendChild(cell);
                tbody.appendChild(row);
            }

            function appendTdWithChild(tbody, row, value) {
                var cell = document.createElement('td');
                cell.innerHTML = `<td class="r_head">
                                                <i class="icon-right-dir collapsed" data-collapse="hides"
                                                   onclick="collapseRow(this)"></i>
                                                <span class="acc-name">${value}</span>
                                                <i class="icon-chart-bar acc-chart hidden md:block"></i>
                                            </td>`;
                row.appendChild(cell);
                tbody.appendChild(row);
            }

            function getAllMonths(start, end) {
                const months = [];

                let currentDate = new Date(start);
                const endDate = new Date(end);

                while (currentDate <= endDate) {
                    const year = currentDate.getFullYear();
                    const month = (currentDate.getMonth() + 1).toString().padStart(2,
                        '0'); // Add leading zero if needed

                    months.push(`${year}-${month}`);

                    currentDate.setMonth(currentDate.getMonth() + 1);
                }

                return months;
            }


            $(document).on('change', '.checkbox-table', function() {
                // <script
                // !--d.coa, data.coa, d.financial_year, data.financial_year, d.financial_month, data
                //     .financial_month-- >
                if (this.checked) {
                    let coa = $(this).data('coa');
                    let financialYear = $(this).data('financial-year');
                    let financialMonth = $(this).data('financial-month');
                    let coaSub = $(this).data('coa-sub');

                } else {

                }
            });

            // $('#business_entities_id').on('change', function() {
            //     $("#business_sites_id").val('');
            //     getSites();
            //     getUnits();
            //     reloadTableAjax(false);
            // });

            // $('#business_sites_id').on('change', function() {
            //     getUnits();
            //     reloadTableAjax(getAllInput());
            // });

            // $('#business_units_id, #business_entities_id, #business_sites_id').on('change', function() {
            //     getCoa();
            //     // reloadTableAjax(getAllInput()) // not reload or not fetch data from backend june 19,2024
            //     dataTable = [];
            //     reloadTable();
            // });
            function checkGridRejected(payload) {
                $.ajax({
                    method: 'GET',
                    url: '/budget/plans/reload-rejected',
                    dataType: 'json',
                    data: payload,
                    success: function(result) {
                        dataTable = [];
                        if (result['data'].length) {
                            result['data'].forEach((item) => {
                                newItem = {
                                    business_entities_id: item
                                        .business_entities_id,
                                    business_sites_id: item.business_sites_id,
                                    business_units_id: item.business_units_id,
                                    coa_sub_name: item.coa_sub_name ?? null,
                                    coa_name: item.coa_name,
                                    gl_code: item.gl_code,
                                    coa: `${item.coa_id}`,
                                    coa_sub: item.coa_sub_id ?
                                        `${item.coa_sub_id}` : null,
                                    unit_name: item.units_name,
                                    site_name: item.sitess_name,
                                    financial_month: item.month < 10 ?
                                        `0${item.month}` : `${item.month}`,
                                    financial_year: `${item.year}`,
                                    quantity: item.qty,
                                    amount: item.amount,
                                    total: item.amount * item.qty,
                                    note: item.note,
                                    is_approve: 0,
                                    category_id: item.category_id,
                                    expense_id: item.expense_id,
                                }

                                dataTable.push(newItem);
                            });
                            addSelection();
                        }
                    },
                });
            }

            // $('#business_units_id').change(function() {
            //     const entities = $('#business_entities_id').val();
            //     const sites = $('#business_sites_id').val();
            //     const units = $('#business_units_id').val();
            //     if (entities && sites && !dataTable.length) {
            //         const payload = {
            //             created_by: {{ $userId }},
            //             business_entities_id: entities,
            //             business_sites_id: sites,
            //             business_units_id: units,
            //         }
            //         checkGridRejected(payload);
            //     }
            // });

            var $businessUnitsSelect = $('#business_units_id');
            var previousUnitValue = $('#business_units_id option:selected').text();

            $businessUnitsSelect.on('select2:select', function(e) {
                getCoaSubs();
            });

            // $businessUnitsSelect.on('select2:select', function(e) {
            //     var newValue = $businessUnitsSelect.val();
            //     if (dataTable.length) {
            //         swal({
            //             title: 'change business units, list of data table will disappear',
            //             text: 'are you sure ?',
            //             icon: 'warning',
            //             buttons: true,
            //             dangerMode: true,
            //         }).then((result) => {
            //             if (result) {
            //                 dataTable = [];
            //                 previousUnitValue = newValue;
            //                 reloadTable();
            //                 clearFormEntry();
            //             } else {
            //                 $businessUnitsSelect.val(previousUnitValue).trigger('change');
            //             }
            //         });
            //     } else {
            //         previousUnitValue = newValue;
            //         getCoa();
            //         dataTable = [];
            //         reloadTable();

            //     }
            // });

            var $businessSitesSelect = $('#business_sites_id');
            var previousSiteValue = $('#business_sites_id option:selected').text();
            $businessSitesSelect.on('select2:select', function(e) {
                var newValue = $businessSitesSelect.val();
                if (dataTable.length) {
                    swal({
                        title: 'change business sites, list of data table will disappear',
                        text: 'are you sure ?',
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((result) => {
                        if (result) {

                            dataTable = [];
                            previousSiteValue = newValue;
                            reloadTable();
                            clearFormEntry();
                            getUnits();
                            getCoaSubs();
                        } else {
                            $businessSitesSelect.val(previousSiteValue).trigger('change');
                        }
                    });
                } else {
                    previousSiteValue = newValue;
                    getUnits();
                    getCoaSubs();
                    const entities = $('#business_entities_id').val();
                    if (entities) {
                        const payload = {
                            created_by: {{ $userId }},
                            business_entities_id: entities,
                            business_sites_id: newValue,
                            business_units_id: null,
                            // category_id: $('#categoryId').val(),
                        }

                        checkGridRejected(payload);
                    }
                }
            });

            var $businessEntitiesSelect = $('#business_entities_id');
            var previousEntitiValue = $('#business_entities_id option:selected').text();
            $businessEntitiesSelect.on('select2:select', function(e) {
                var newValue = $businessEntitiesSelect.val();
                if (dataTable.length) {
                    swal({
                        title: 'change business entities, list of data table will disappear',
                        text: 'are you sure ?',
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((result) => {
                        if (result) {
                            dataTable = [];
                            previousEntitiValue = newValue;
                            reloadTable();
                            clearFormEntry();
                            getSites();
                            getCoaSubs();
                        } else {
                            $businessEntitiesSelect.val(previousEntitiValue).trigger('change');
                        }
                    });
                } else {
                    previousEntitiValue = newValue;
                    getSites();
                    getCoaSubs();
                }
            });

            $('#coa').on('change', function() {
                getCoaSubs();
            });

            $('#editCoaId').on('change', function() {
                getCoaSubs(true);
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
                        $('select#business_sites_id').html(result);
                    },
                });
            }

            function getUnits() {
                var data = {
                    sites_id: $("#business_sites_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#business_units_id').html(result);
                    }
                });
            }

            function getCoa() {
                var data = {
                    sites_id: $("#business_sites_id").val(),
                    units_id: $("#business_units_id").val(),
                    entities_id: $("#business_entities_id").val(),
                    type: 'budget',
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-coa',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#coa').html(result);
                        $('select#editCoaId').html(result);
                        getCoaSubs()
                    }
                })

            }

            function getCoaSubs(status = false) {
                var data = {
                    business_sites_id: $("#business_sites_id").val(),
                    business_units_id: $("#business_units_id").val(),
                    business_entities_id: $("#business_entities_id").val(),
                    coa_id: status ? $('#editCoaId').val() : $("#coa").val(),
                    type: 'budget',
                };

                $.ajax({
                    method: 'GET',
                    url: '/accounting/sub-coa/coa-sub',
                    dataType: 'html',
                    // dataType: 'json',
                    // contentType: 'application/json',
                    data: data,
                    success: function(result) {
                        $('select#coa_sub').html(result);
                        $('select#editSubCoaId').html(result);
                        var options = $('select#coa_sub').find('option');
                        if (options.length === 1 || options.length > 2) $('select#coa_sub').val(options
                            .eq(0).val()).trigger('change');
                        if (options.length === 2) $('select#coa_sub').val(options.eq(1)
                            .val()).trigger('change');

                        if (status) {
                            var optionsEdit = $('select#editSubCoaId').find('option');
                            if (optionsEdit.length === 1 || optionsEdit.length > 2) $(
                                'select#editSubCoaId').val(
                                optionsEdit
                                .eq(0).val()).trigger('change');
                            if (optionsEdit.length === 2) $('select#editSubCoaId').val(optionsEdit.eq(1)
                                .val()).trigger('change');
                        }
                    },
                    // error: function(jqXHR, textStatus, errorThrown) {
                    //     console.log({
                    //         jqXHR,
                    //         textStatus,
                    //         errorThrown
                    //     });
                    // },

                })
            }

            $('.yearpicker').datepicker({
                uiLibrary: 'bootstrap4',
                format: "yyyy", // Set the date format to show only the year
                startView: "years", // Set the starting view to years
                minViewMode: "years", // Set the minimum view to years
                autoclose: true,
                defaultViewDate: {
                    year: currentYear
                }
            });

            $('.month-datepicker').datepicker({
                uiLibrary: 'bootstrap4',
                format: "mm", // Set the date format to show month and year
                startView: "months", // Set the starting view to months
                minViewMode: "months", // Set the minimum view to months
                autoclose: true,
                defaultViewDate: {
                    year: currentYear,
                    month: '04'
                } // Adjust as needed
            });

            $('#editCoaId').select2();
        });
    </script>
@endsection


{{-- Modal for editing a row --}}
{{-- <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
    aria-hidden="true" data-backdrop="static" data-keyboard="false"> --}}
<div class="modal fade" id="editModal" role="dialog" aria-labelledby="editModalLabel" data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h5 class="modal-title" id="editModalLabel">{{ __('Edit Budget Plan') }}</h5>
            </div>
            <div class="modal-body">
                <input type="hidden" name="textHidden" id="textHidden">
                <form id="editForm">
                    <div class="form-group">
                        <div>
                            {!! Form::label('editCoaId', __('COA') . ':') !!}
                            {!! Form::select('editCoaId', $coa, null, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'placeholder' => __('-'),
                            ]) !!}
                        </div>
                    </div>

                    <div class="form-group">
                        <div>
                            {!! Form::label('editSubCoaId', __('Sub COA') . ':') !!}
                            {!! Form::select('editSubCoaId', $coaSubs, null, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'placeholder' => __('-'),
                            ]) !!}
                        </div>
                    </div>

                    <div class="form-group">
                        {!! Form::label('editFinancialYear', __('Financial Year') . ':') !!}
                        <input type="text" class="form-control yearpicker" id="editFinancialYear"
                            name="financial_year" autocomplete="off" {{-- value="{{ \Illuminate\Support\Carbon::now()->year }}" --}}>
                    </div>


                    <div class="form-group">
                        <label for="month">{{ trans_choice('Financial Month', 1) }}</label>
                        <input type="text" class="form-control month-datepicker" name="editFinancialMonth"
                            id="editFinancialMonth" {{-- value="{{ \Illuminate\Support\Carbon::now()->format('m') }}" --}}>
                    </div>

                    <div class="form-group">
                        <label for="editQty">{{ __('Qty') }}</label>
                        <input type="number" class="form-control" id="editQty" name="qty">
                    </div>

                    <div class="form-group">
                        <label for="editAmount">{{ __('Amount') }}</label>
                        <input type="text" class="form-control" id="editAmount" name="amount">
                    </div>

                    <div class="form-group">
                        {!! Form::label('editNote', __('Note') . ':') !!}
                        {!! Form::textarea('editNote', null, ['class' => 'form-control', 'rows' => 3]) !!}
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="saveChanges">{{ __('Save changes') }}</button>
                {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button> --}}
                <button type="button" class="btn btn-secondary" id="closeModal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>
