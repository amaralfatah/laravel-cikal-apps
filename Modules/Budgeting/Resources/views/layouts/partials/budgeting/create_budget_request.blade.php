@extends('layouts.app')

@section('title', __('e-Budgeting'))

@section('content')
    @include('budgeting::layouts.nav')
    {{ ucfirst(Request::get('view')) }}

    <div class="row">
        @component('budgeting::components.box')
            @slot('body')
                <!-- Add Budget Owner Modal -->
                <div>
                    <div class=" row col-md-12 margin-bottom-20 ">
                        <div class=" row col-md-12 sub-title">
                            Request Header
                        </div>
                    </div>
                    <div class="row col-md-12 margin-bottom-20">
                        <div class="row col-md-12 margin-bottom-20 budgeting_header_form">
                            <div class="row col-md-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('business_entities_id', __('Location entity') . ':') !!}<span class="text-danger label-large">*</span>
                                            {{-- {!! Form::select('business_entities_id', $entities, $entities_default->id ?? null, [ --}}
                                            {!! Form::select('business_entities_id', $entities, null, [
                                                'data-id' => 'location',
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('business.business_entities'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('business_sites_id', __('Location site') . ':') !!}<span class="text-danger label-large">*</span>
                                            {{-- {!! Form::select('business_sites_id', $sites, $sites_default->id ?? null, [ --}}
                                            {!! Form::select('business_sites_id', $sites, null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('business.business_locations'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    {{-- <div class="form-group" id="location_unit">
                                        <div>
                                            {!! Form::label('business_units_from_id', __('Location unit') . ':') !!}
                                            {!! Form::select('business_units_from_id', $units, null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('business.business_units'),
                                            ]) !!}
                                        </div>
                                    </div> --}}
                                    <div class="form-group">
                                        {!! Form::label('invoice_type', __('Invoice Types') . ':') !!}<span class="text-danger label-large">*</span>
                                        <div>
                                            {!! Form::select(
                                                'invoice_type',
                                                // [
                                                //     'all' => 'All',
                                                //     'split_by_amount' => 'Split By Amount',
                                                //     'split_by_percent' => 'Split By Percent',
                                                // ],
                                                // 'all',
                                                // [
                                                //     'all' => 'Full Payment',
                                                //     'split_by_amount' => 'Split Bill By Amount',
                                                //     'split_by_percent' => 'Split Bill By Percent',
                                                // ],
                                                $invoiceTypes,
                                                null,
                                                ['class' => 'form-control select2', 'style' => 'width: 100%;', 'required', 'placeholder' => 'Invoice Types'],
                                            ) !!}
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row col-md-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('budget_type', __('Budget Type') . ':') !!}<span class="text-danger label-large">*</span>
                                        <div>
                                            {!! Form::select(
                                                'budget_type',
                                                // [
                                                //     'vendor_payment' => 'Vendor Payment',
                                                //     'advance' => 'Advance',
                                                //     'reimbursement' => 'Reimbursement',
                                                //     'funds_receipt' => 'Funds Receipt',
                                                // ],
                                                $budgetTypes,
                                                null,
                                                ['class' => 'form-control select2', 'required', 'style' => 'width: 100%;', 'placeholder' => __('Budget type')],
                                            ) !!}
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('payment_type', __('Due of  Payment') . ':') !!}<span class="text-danger label-large">*</span>
                                        <div>
                                            {!! Form::select(
                                                'payment_type',
                                                [
                                                    'standard' => 'Standard Payment',
                                                    'urgent' => 'Urgent Payment',
                                                ],
                                                null,
                                                ['class' => 'form-control select2', 'required', 'style' => 'width: 100%;', 'placeholder' => __('Due of Payment')],
                                            ) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('payment_type2', __('Payment Type') . ':') !!}<span class="text-danger label-large">*</span>
                                        <div>
                                            {!! Form::select(
                                                'payment_type2',
                                                [
                                                    'bank_transfer' => 'Bank Transfer',
                                                    'cash' => 'Cash (Maximum IDR 1,000,000)',
                                                    'credit_card' => 'Corporate Credit Card',
                                                    'auto_debet' => 'Auto Debet',
                                                ],
                                                null,
                                                ['class' => 'form-control select2', 'required', 'style' => 'width: 100%;', 'placeholder' => __('Payment Type')],
                                            ) !!}
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-3 hidden">
                                    <div class="form-group">
                                        {!! Form::label('employee_name', __('Employee Name') . ':') !!}
                                        {!! Form::text('employee_name', auth()->user()->first_name . ' ' . auth()->user()->last_name, [
                                            'class' => 'form-control',
                                            'required',
                                            'disabled',
                                            'placeholder' => __('Employee Name'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('invoice_number', __('Invoice Number') . ':') !!}
                                        {!! Form::text('invoice_number', null, [
                                            'class' => 'form-control',
                                            'required',
                                            'placeholder' => __('Invoice Number'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="invoice_date">{{ trans_choice('Invoice Date', 1) }}</label>
                                        <input type="text" class="form-control month-datepicker" name="invoice_date"
                                            id="invoice_date" value="{{ \Illuminate\Support\Carbon::now()->format('Y-m-d') }}">
                                    </div>
                                </div>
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

                                <div id="vendor" class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('vendor_id', __('Vendor') . ':') !!}<span class="text-danger label-large">*</span>
                                        <div>
                                            {!! Form::select('vendor_id', $vendor, null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div id="employee" class="col-md-3 hidden">
                                    <div class="form-group">
                                        {!! Form::label('employee_id', __('Employee') . ':') !!}<span class="text-danger label-large">*</span>
                                        <div>
                                            {!! Form::select('employee_id', $employee, null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class=" row col-md-12 margin-bottom-20 ">
                        <div class=" row col-md-12 sub-title">
                            Request item
                        </div>
                    </div>

                    <div class="request-item margin-bottom-20">
                        {{-- <div class=" margin-bottom-20"> --}}
                        {{-- <div class="row col-md-12 "> --}}
                        <div class="row col-md-12 margin-bottom-20">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('business_units_id', __('Request for unit') . ':') !!}
                                        {!! Form::select('business_units_id', $businessSites, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'id' => 'business_units_id',
                                            'placeholder' => __('business.business_units'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('coa', __('COA Budget Plan') . ':') !!}<span class="text-danger label-large">*</span>
                                        {!! Form::select('coa', $chart_of_accounts, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'required',
                                            'id' => 'coa',
                                            'placeholder' => __('Charts Of Accounts'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    {!! Form::label('coa_sub', __('Budget Plan COA Detail') . ':') !!}
                                    <div>
                                        {!! Form::select('coa_sub', $coaSubs, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Sub chart of account'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="form-group">
                                        {!! Form::label('expense_id', __('expense.expense_category') . ':') !!}<span class="text-danger label-large">*</span>
                                        {{-- {!! Form::select('expense_id', $expanseCategories, null, [ --}}
                                        {!! Form::select('expense_id', $keyExpanseCategories, null, [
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
                        {{-- </div> --}}
                        <div class="row col-md-12 margin-bottom-20">
                            <div class="row col-md-12">
                                <div class="row col-md-12 no-padding">
                                    <div class="col-md-6">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="year">{{ trans_choice('budgeting::general.financial_year', 1) }}</label><span
                                                    class="text-danger label-large">*</span>
                                                <input type="text" class="form-control year-datepicker" name="financial_year"
                                                    id="financial_year" value="{{ \Illuminate\Support\Carbon::now()->year }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="month">{{ trans_choice('Financial Month', 1) }}</label>
                                                {{-- <span class="text-danger label-large">*</span> --}}
                                                <input type="text" class="form-control month-datepicker" name="financial_month"
                                                    id="financial_month"
                                                    value="{{ \Illuminate\Support\Carbon::now()->format('m') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div>
                                                    {!! Form::label('amount', __('Amount') . ':') !!}<span class="text-danger label-large">*</span>
                                                    {{-- {!! Form::number('amount', '', [ --}}
                                                    {!! Form::text('amount', '', [
                                                        'class' => 'form-control form-amount-header',
                                                        'style' => 'width: 100%;',
                                                        'required',
                                                        'placeholder' => __('Amount'),
                                                    ]) !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                {!! Form::label('quantity', __('Quantity') . ':') !!}<span class="text-danger label-large">*</span>
                                                {!! Form::text('quantity', null, ['class' => 'form-control', 'required', 'placeholder' => __('Quantity')]) !!}

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row col-md-12">
                                <div class="col-md-8">
                                    {{-- <div class="form-group">
                                        {!! Form::label('split_units', __('Split by units') . ':') !!}
                                        <div>
                                            {!! Form::select('split_units', [], null, [
                                                'disabled',
                                                'class' => 'form-control select2',
                                                'multiple',
                                                'required',
                                                'style' => 'width: 100%;',
                                                'id' => 'split_units',
                                            ]) !!}
                                        </div>
                                    </div> --}}
                                </div>
                                <div class="col-md-4">
                                    {{-- <div class="form-group">
                                                {!! Form::label('invoice_type', __('Invoice Type') . ':') !!}
                                                <div>
                                                    {!! Form::select(
                                                        'invoice_type',
                                                        [
                                                            'all' => 'All',
                                                            'split_by_amount' => 'Split By Amount',
                                                            'split_by_percent' => 'Split By Percent',
                                                        ],
                                                        'all',
                                                        ['class' => 'form-control select2', 'style' => 'width: 100%;', 'required'],
                                                    ) !!}
                                                </div>
                                            </div> --}}
                                </div>
                            </div>

                        </div>
                        <div class="row col-md-12">
                            <div class="col-md-8">
                                <div class="col-md-8">
                                    <div class="unplan-form" hidden>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                {!! Form::label('request_coa', __('Unplan COA') . ':') !!}
                                                <div>
                                                    {!! Form::select('request_coa', $coa, null, [
                                                        'class' => 'form-control select2',
                                                        'style' => 'width: 100%;',
                                                        'required',
                                                        'placeholder' => __('Charts Of Accounts'),
                                                    ]) !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                {!! Form::label('request_coa_sub', __('Unplan COA detail') . ':') !!}
                                                <div>
                                                    {!! Form::select('request_coa_sub', $coaSubs, null, [
                                                        'class' => 'form-control select2',
                                                        'style' => 'width: 100%;',
                                                        'placeholder' => __('Sub chart of account'),
                                                    ]) !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-2">
                                <div class="form-group" style="margin: 0px; margin-top: -12px; float: right ">
                                    <br>
                                    <label>
                                        {!! Form::checkbox('is_unplan', false, false, ['class' => 'form-control input-icheck ', 'id' => 'is_unplan']) !!} {{ __('is unplan?') }}
                                    </label>
                                    @show_tooltip('Unplan budget request')

                                </div>
                            </div>

                        </div>

                        {{-- </div> --}}
                        <div class="row col-md-12 margin-bottom-20">
                            <div class="col-md-8">
                                <div class="form-group">
                                    {!! Form::label('split_units', __('Split by units') . ':') !!}
                                    <div>
                                        {!! Form::select('split_units', [], null, [
                                            'disabled',
                                            'class' => 'form-control select2',
                                            'multiple',
                                            'required',
                                            'style' => 'width: 100%;',
                                            'id' => 'split_units',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                {{-- <div class="col-md-4">
                                            {!! Form::label('invoice_type', __('Invoice Type') . ':') !!}
                                            <div>
                                                {!! Form::select(
                                                    'invoice_type',
                                                    [
                                                        'all' => 'All',
                                                        'split_by_amount' => 'Split By Amount',
                                                        'split_by_percent' => 'Split By Percent',
                                                    ],
                                                    'all',
                                                    ['class' => 'form-control select2', 'style' => 'width: 100%;', 'required'],
                                                ) !!}
                                            </div>
                                        </div>
                            </div> --}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('desc', __('Notes / Remark') . ':') !!}
                                        <div style="height: 100px">
                                            {!! Form::textarea('desc', '', [
                                                'class' => 'form-control',
                                                'style' => 'width: 100%; height:100px;',
                                                'placeholder' => __('Notes / Remark'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row col-md-12 margin-bottom-20 margin-top-20" style="margin-top: 20px">
                            <div class="row col-md-12 margin-top-20">
                                <div class="qlok-form" id="split_business_units_checkbox" hidden>

                                    <div class="qlok-form" class="split_business_units_split_bill">
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row col-md-12">
                            <div class="row" id="create-selection" style="">
                                <div class="col-md-offset-2 col-md-2">
                                    <button id="clear-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold  create-budget-request"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: darkgrey; border: none;letter-spacing: 2px"
                                        data-style="expand-right">
                                        <span class="ladda-label">@lang('Clear')</span>
                                    </button>
                                </div>
                                <div class=" col-md-2">
                                    <button id="delete-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold  create-budget-request"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: var(--cikal-red); border: none;letter-spacing: 2px"
                                        data-style="expand-right">
                                        <span class="ladda-label">@lang('Delete')</span>
                                    </button>
                                </div>
                                <div class=" col-md-2    ">
                                    <button id="submit-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold  create-budget-request"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px;letter-spacing: 2px;"
                                        data-style="expand-right">
                                        <span class="ladda-label">@lang('Create')</span>
                                    </button>
                                </div>
                                <div class="col-md-2">
                                    <button id="add-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold create-budget-request"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: var(--cikal-blue); border: none; letter-spacing: 2px"
                                        data-style="expand-right">
                                        <span class="ladda-label">@lang('Add')</span>
                                    </button>
                                </div>

                            </div>
                        </div>

                        <div class="row col-md-12">
                            <div class="row col-md-12" style="margin-top: 30px">
                                <div class="col-md-12">
                                    <table class="table width-100 dataTables_wrapper form-inline dt-bootstrap no-footer"
                                        id="data-table-budget-request">
                                        <thead>
                                            <tr>
                                                <th>Acc Code</th>
                                                <th> Chart of account name</th>
                                                <th> Description</th>
                                                <th> Acc Code</th>
                                                <th> Budget COA name</th>
                                                <th> Budget COA Detail</th>
                                                <th> Request COA for</th>
                                                <th> Request COA Detail for</th>
                                                <th>Year</th>
                                                <th>Month</th>
                                                <th>Category</th>
                                                <th>Expense type</th>
                                                <th>Budget type</th>
                                                <th>Note</th>
                                                <th>Qty</th>
                                                <th>Amount</th>
                                                <th> Total</th>

                                            </tr>
                                        </thead>

                                        <tbody id="budget-request-list">
                                        </tbody>
                                    </table>


                                </div>
                            </div>
                        </div>
                    </div>










                    {{-- @include('budgeting::budget.modals.add_budget_owner_modal') --}}
                    {{--        @include('budgeting::budget.modals.add_budget_owner_modal_wizard') --}}
                @endslot
            @endcomponent

            {{--        <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div> --}}
            {{--        <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div> --}}
            {{--        <div class="modal fade view_payment_modal" tabindex="-1" role="dialog" --}}
            {{--             aria-labelledby="gridSystemModalLabel"></div> --}}
            {{--        <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" --}}
            {{--             aria-labelledby="gridSystemModalLabel"></div> --}}
            {{--        <div class="modal fade" id="edit_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div> --}}
            {{--        <div class="modal fade" id="create_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div> --}}
        @stop


        @section('css')
            <link rel="stylesheet" href="{{ Module::asset('budgeting:css/app.css') . '?version=' . rand(11, 99) }}">
            <link rel="stylesheet" href="{{ Module::asset('budgeting:css/main.css') }}">
            <style>
                .label-large {
                    font-size: 1.50rem;
                    /* Adjust as needed */
                    font-weight: bold;
                    /* Optional: Make the text bold */
                    padding-left: 5px;
                }

                .text-red {
                    color: red;
                }

                .text-normal {
                    color: black;
                }
            </style>
        @endsection

        {{-- @section('css')
        <link rel="stylesheet" href="{{ Module::asset('budgeting:css/app.css') . '?version=' . rand(11, 99) }}">
        <style>
            table.split-table thead {
                background-color: aliceblue;
                padding: 10px;
                text-align: center;
                font-weight: 700;
            }

            table.split-table {
                width: 100%;
                text-align: center;
            }

            .select2-container .select2-selection--multiple {
                min-height: 45px;
            }

            .sub-title {
                text-align: center;
                font-size: 16px;
                border-bottom: 1px solid;
                font-weight: 600;
                padding: 5px;
                margin-bottom: 30px;
            }

            .select2-selection--multiple {
                overflow: hidden !important;
                height: auto !important;
            }

            .budgeting_header_form {
                background-color: aliceblue;
                height: fit-content;
                display: inline-block;
                border-radius: 10px;
            }

            .form-item {
                background-color: aliceblue;
                height: fit-content;
                display: inline-block;
                border-radius: 10px;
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
        </style>
    @endsection --}}

        @section('javascript')
            {{-- <script src="{{ Module::asset('budgeting:js/main.js') . '?version=' . config('budgeting.module_version') }}"></script> --}}
            <script src="{{ Module::asset('budgeting:js/app.js') . '?version=' . config('budgeting.module_version') }}"></script>
            <script type='text/javascript'>
                document.addEventListener('DOMContentLoaded', () => {
                    let dataTable = [];
                    let monthsArray = [];
                    let period = [];
                    let listPeriods = [];
                    let groupedData = [];
                    let selections = [];

                    var groupColumn = [1, 2];

                    $('.input-icheck').iCheck({
                        checkboxClass: 'icheckbox_square-blue',
                        radioClass: 'iradio_square-blue'
                    });

                    let table = $('#data-table-budget-request').DataTable({
                        data: dataTable,
                        scrollCollapse: true,
                        scrollX: true,
                        // .sort((a, b) => {
                        // // Compare financial_year first
                        // if (a.financial_year !== b.financial_year) {
                        //     return a.financial_year - b.financial_year;
                        // }

                        // If financial_year is the same, compare financial_month
                        //     return a.financial_month - b.financial_month;
                        // }),
                        searching: false,
                        paging: false,
                        info: false,
                        columns: [{
                                data: 'group',
                            },
                            {
                                data: 'business_units_id',
                            },
                            {
                                data: 'unit_name',
                                render: function(data, type, rowData, meta) {
                                    if (type === 'display') {
                                        data = data ?? rowData.site_name;
                                    }
                                    return data;
                                },
                            },
                            {
                                data: 'gl_code',
                                orderable: false,
                            },
                            {
                                data: 'coa_name',
                                orderable: false,
                            },
                            {
                                data: 'coa_sub_name',
                                orderable: false,
                            },
                            {
                                data: 'request_coa_name',
                                orderable: false,
                            },
                            {
                                data: 'request_coa_sub_name',
                                orderable: false,
                            },
                            {
                                data: 'financial_year',
                                orderable: false,
                            },
                            {
                                data: 'financial_month',
                                orderable: false,
                            },
                            {
                                data: 'category_name',
                                orderable: false,
                            },
                            {
                                data: 'expense_name',
                                orderable: false,
                            },
                            {
                                data: 'budget_type_name',
                                orderable: false,
                            },

                            {
                                data: 'desc',
                                orderable: false,
                                defaultContent: '-',
                            },
                            {
                                data: 'quantity',
                                orderable: false,
                                defaultContent: 1,
                            },
                            {
                                data: 'amount',
                                orderable: false,
                                render: function(data, type, rowData, meta) {
                                    if (type === 'display') {
                                        data = formatNumber(data);
                                    }
                                    return data;
                                },
                            },
                            {
                                data: 'amount',
                                orderable: false,
                                render: function(data, type, rowData, meta) {
                                    if (type === 'display') {
                                        data = formatNumber(cleanValue(rowData.amount.toString()) * rowData
                                            .quantity);
                                    }
                                    return data;
                                },
                            },
                        ],

                        columnDefs: [{
                                targets: [0, 1, 2],
                                visible: false,
                            },
                            {
                                targets: 'no-sort',
                                orderable: false,
                                searchable: false,
                            },
                        ],
                        order: [],
                        stripeClasses: [],
                        drawCallback: function(settings) {
                            var api = this.api();
                            var rows = api
                                .rows({
                                    page: 'current',
                                })
                                .nodes();
                            var last = null;
                            var tbodyData = this.api().data();
                            api.columns(groupColumn, {
                                page: 'current',
                            }).every(function(groupIndex) {
                                this.data().each(function(group, i) {
                                    if (last !== group) {
                                        if (groupIndex == groupColumn[groupColumn
                                                .length - 1]) {
                                            let total = tbodyData.reduce(function(s,
                                                a) {
                                                if (a.unit_name == group) {
                                                    return s + a.quantity *
                                                        cleanValue(a.amount);
                                                } else {
                                                    return s;
                                                }
                                            }, 0);

                                            $(rows)
                                                .eq(i)
                                                .before(
                                                    '<tr class="group bg-cikal-blue">' +
                                                    '<td colspan="13">' +
                                                    (group ?? tbodyData[i][
                                                        'site_name'
                                                    ]) +
                                                    '</td>' +
                                                    '<td colspan="">' +
                                                    formatNumber(total) +
                                                    '</td>' +
                                                    '</tr>'
                                                );
                                            // console.log(group, i, groupIndex, total, tbodyData[i])
                                        }
                                        last = group;
                                    } else {}
                                });
                            });
                        },
                    });

                    // document.querySelectorAll('.form-amount').forEach((element) => {
                    //     // $('.form-amount').forEach((element) => {
                    //     const unitId = element.getAttribute('data-unit-id');
                    //     element.addEventListener('change', function () {
                    //         console.log(`new  Value ${element.value}`);
                    //     });
                    // });

                    $('#budget_type').on('change', function() {
                        var selectedValue = $(this).val();
                        // selectedValue === 'advance' ? $('label[for="vendor_id"]').text('Employee') : $('label[for="vendor_id"]').text('Vendor');

                        // if (selectedValue === 'advance') {
                        if (selectedValue === '2') {
                            $('#vendor').addClass('hidden');
                            $('#employee').removeClass('hidden');
                        } else {
                            $('#employee').addClass('hidden');
                            $('#vendor').removeClass('hidden');
                        }
                    });

                    $(document).on('change', '#business_entities_id', function(e) {
                        getSites();
                        // getCoa();
                    });

                    $(document).on('change', '#invoice_type', function() {
                        // if (this.value === 'all') {
                        if (this.value === '1') {
                            $('#location_unit').removeClass('hidden');
                        } else {
                            $('#location_unit').addClass('hidden');
                        }

                        // if (this.value == 'split_by_percent') {
                        if (this.value == '3') {
                            $('.form-amount').hide();
                        } else {
                            $('.form-amount').show();
                        }

                        // if (this.value === 'all') {
                        if (this.value === '1') {
                            $('#split_units').val('');
                            // $('#split_units').val('').trigger('change');
                            $('.select2-selection__choice').remove();
                            $('select#split_units').prop('disabled', true);
                            $('#business_units_id').prop('disabled', false);
                            getUnits();
                        } else {
                            $('#business_units_id').val('');
                            $('#business_units_id').val('').trigger('change');
                            getUnits('_checkbox');
                            getUnits('_multiple_selections');
                        }
                    });

                    $(document).on('change', '#business_sites_id', function() {
                        getUnits();
                        getUnits('_checkbox');
                        // getUnits('_multiple_selections');
                        getCoa();
                    });

                    $(document).on('change', '#business_units_id', function(e) {
                        getCoa();
                    });

                    $('#coa').on('change', function() {
                        const payload = {
                            entities_id: $('#business_entities_id').val(),
                            sites_id: $('#business_sites_id').val(),
                            units_id: $('#business_units_id').val() ?? null,
                            category_id: $('#category_id').val(),
                            coa_id: $('#coa').val(),
                            financial_year: $('#financial_year').val(),
                        };

                        getCoaSubs($(this).data('id'));
                        getUnits('_checkbox');
                        // getAmountAndQty();

                        getExpenseBudget(payload);
                    });

                    $('#request_coa').on('change', function() {
                        getRequestCoaSubs($(this).data('id'));
                    });

                    $('#split_units').on('change', function() {
                        let multipleSelect = [];
                        const amountHeader = cleanValue($('.form-amount-header').val());
                        if (!amountHeader) {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill amount first',
                                icon: 'warning',
                                // buttons: true,
                                dangerMode: true,
                            });
                            return;
                        }

                        $('select#split_units option:selected').each(function(i, sel) {
                            // getUnits('_checkbox', $(sel).val() * 1);
                            multipleSelect.push($(sel).val() * 1);
                        });

                        $('#title_split_bill .split-units').each(function(i, sel) {
                            $(sel).show();
                        });

                        $('#units-container .split-units').each(function(i, sel) {
                            let unitId = $(sel).data('id');

                            if (multipleSelect.indexOf(unitId) !== -1) {
                                if (multipleSelect.includes(unitId)) {
                                    $(sel).show();
                                    let unitShare = [],
                                        allAmount = 0;
                                    $('#units-container .split-units').each(function() {
                                        const unitDiv = $(this),
                                            unitId = unitDiv.data('id');

                                        if (!unitDiv.is(':visible')) return;

                                        const amountInputEl = unitDiv.find(
                                            '.form-amount[data-unit-id="' + unitId + '"]');
                                        const shareRateInputEl = unitDiv.find(
                                            '.form-share_rate[data-unit-id="' + unitId + '"]');
                                        const shareRateInputDynamic = unitDiv.find(
                                            '.form-share_rate_dynamic[data-unit-id="' + unitId +
                                            '"]');
                                        const qtyInputEl = unitDiv.find(
                                            '.form-quantity[data-unit-id="' + unitId + '"]');
                                        qtyInputEl.val($('#quantity').val());

                                        // if ($('#invoice_type').val() === 'split_by_amount') {
                                        if ($('#invoice_type').val() === '2') {
                                            const eachAmount = Math.round(amountHeader /
                                                    multipleSelect.length),
                                                formattedAmount = formatCurrency(eachAmount
                                                    .toString());
                                            allAmount += eachAmount;
                                            amountInputEl.val(formattedAmount);
                                        }

                                        // if ($('#invoice_type').val() === 'split_by_percent' &&
                                        if ($('#invoice_type').val() === '3' &&
                                            multipleSelect.includes(unitId)) {
                                            unitShare.push({
                                                unit: unitId,
                                                percent: parseFloat(shareRateInputEl.val())
                                            })
                                        }
                                    });

                                    // if ($('#invoice_type').val() === 'split_by_percent' && unitShare.length ===multipleSelect.length) {
                                    if ($('#invoice_type').val() === '3' && unitShare.length ===
                                        multipleSelect.length) {
                                        const unitShareCalculate = calculateShareRatePercentage(
                                            unitShare, parseFloat(amountHeader));

                                        unitShareCalculate.forEach((item) => {
                                            // $('.form-amount[data-unit-id="' + item.unit + '"]').val(
                                            //     formatCurrency(Math.ceil(item.percent)
                                            //         .toString()));
                                            $('.form-amount[data-unit-id="' + item.unit + '"]').val(
                                                formatCurrency(item.percent.toString()));

                                            allAmount += item.percent;
                                            $('.form-share_rate_dynamic[data-unit-id="' + item
                                                .unit + '"]').val(item.normalizedPercentage);
                                        });
                                    }

                                    $('#total_amount_split').text(formatCurrency(allAmount));
                                    if (allAmount !== parseInt(amountHeader)) {
                                        $('#total_amount_split').css('color', 'red');
                                    } else {
                                        $('#total_amount_split').css('color', 'black');
                                    }
                                }
                            } else {
                                if (multipleSelect.length > 0 && unitId == 'title') {
                                    $(sel).show();
                                } else {
                                    // console.log(multipleSelect.indexOf(unitId), multipleSelect,
                                    //     unitId, $(
                                    //         sel));
                                    $(sel).hide();
                                }
                            }
                        });
                    });

                    function calculateShareRatePercentage(percentages, amount) {
                        if (!Array.isArray(percentages) || typeof amount !== 'number') {
                            throw new TypeError('Invalid argument types');
                        }

                        // let percentAccumulate = percentages.reduce((acc, curr) => acc + curr, 0); if just element
                        let percentAccumulate = percentages.reduce((acc, item) => acc + item.percent,
                            0); // if element object

                        percentAccumulate =
                            percentAccumulate ?? 100;

                        const adjustment = percentAccumulate === 0 ? 0 : (100 / percentAccumulate);
                        let shareAll = 0,
                            shareEach = [];
                        percentages.forEach((item) => {
                            const normalizedPercentage = item.percent * adjustment;
                            const shareReal = normalizedPercentage === 0 ? 0 : (normalizedPercentage / 100) *
                                amount;
                            // shareRealRound = Math.round(shareReal * 100) / 100;
                            shareEach.push({
                                unit: item.unit,
                                percent: Math.round(shareReal),
                                // percent: shareRealRound.toFixed(2),
                                normalizedPercentage: normalizedPercentage.toFixed(2).concat(
                                    '%'),
                            });
                            shareAll += shareReal;
                        });

                        return shareEach;
                    }

                    $('#data-table-budget-request').on('click', 'tr.group', function() {
                        $(this).nextUntil('.group').toggle();
                        table.draw(false);
                    });

                    table.on('click', 'tbody tr', function(e) {
                        e.currentTarget.classList.toggle('selected');
                    });

                    $('.request-item').on('input', '.form-amount-header', function() {
                        // On input, display the plain numeric value
                        const cleanedValue = cleanValue($(this).val());
                        $(this).val(cleanedValue);
                    });

                    $('.request-item').on('focus', '.form-amount-header', function() {
                        // On focus, remove currency formatting to allow plain numeric input
                        const cleanedValue = cleanValue($(this).val());
                        $(this).val(cleanedValue);
                    });

                    $('.request-item').on('blur', '.form-amount-header', function() {
                        // On blur, format as currency
                        const cleanedValue = parseFloat(cleanValue($(this).val())) || 0;
                        const formattedValue = formatCurrency(cleanedValue);
                        $(this).val(formattedValue);
                    });

                    // $('input#is_unplan').on('ifChecked', function(event) {
                    //     alert('aaa')
                    // });

                    // $('.request-item').each(function (indexDiv, div) {
                    //     console.log($(div).find('.input#is_unplan'))
                    //     $(div).find('.input-icheck').each(function (index, el) {
                    //         $(el).on('ifChecked', function (event) {
                    //             getRequestCoa()
                    //             $(div).find('.unplan-form').show();
                    //         });
                    //         $(el).on('ifUnchecked', function (event) {
                    //             $(div).find('.unplan-form').hide();
                    //         });
                    //
                    //     });
                    // })
                    const currentYear = new Date().getFullYear();
                    const currentMonth = new Date().getMonth();

                    $('#financial_year').datepicker({
                        uiLibrary: 'bootstrap4',
                        format: 'yyyy', // Set the date format to show only the year
                        startView: 'years', // Set the starting view to years
                        minViewMode: 'years', // Set the minimum view to years
                        autoclose: true,
                        defaultViewDate: {
                            year: currentYear,
                        },
                    });

                    $('#financial_month').datepicker({
                        uiLibrary: 'bootstrap4',
                        format: 'mm', // Set the date format to show month and year
                        startView: 'months', // Set the starting view to months
                        minViewMode: 'months', // Set the minimum view to months
                        autoclose: true,
                        defaultViewDate: {
                            year: currentYear,
                            month: currentMonth,
                        }, // Adjust as needed
                    });

                    $('#financial_month').change(function() {
                        getUnits();
                        getUnits('_checkbox');
                        // getUnits('_multiple_selections');
                        // getCoa();
                    });

                    $('#financial_year').change(function() {
                        getUnits();
                        getUnits('_checkbox');
                        // getUnits('_multiple_selections');
                        // getCoa();
                        // getCoaSubs()
                    });

                    $('#invoice_date').datepicker({
                        uiLibrary: 'bootstrap4',
                        format: 'yyyy-mm-dd', // Set the date format to show month and year
                        // startView: 'months', // Set the starting view to months
                        // minViewMode: 'months', // Set the minimum view to months
                        autoclose: true,
                        todayBtn: 'linked',
                        // defaultViewDate: {
                        //     year: currentYear,
                        //     month: currentMonth,
                        // }, // Adjust as needed
                    });

                    $(document).on('change', '#invoice_type', function() {
                        $(
                                '#split_business_entities_id, #split_business_sites_id, #split_business_units_id, #split_business_units_checkbox'
                            )
                            .closest('.qlok-form')
                            .hide();

                        var selectedInvoiceType = $(this).val();
                        $('#coa_sub').val('');
                        $('#coa_sub').val('').trigger('change');
                        // if (selectedInvoiceType === 'split_by_amount' ||selectedInvoiceType === 'split_by_percent') {
                        if (selectedInvoiceType === '2' || selectedInvoiceType === '3') {
                            $('#split_business_units_checkbox').closest('.qlok-form').show();
                            // $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id').closest('.qlok-form').show();
                        }
                        // if (selectedInvoiceType === 'all') {
                        if (selectedInvoiceType === '1') {
                            $('#split_business_units_checkbox').closest('.qlok-form').hide();
                            // $("select#split_units").clear()
                            $('.select2-selection__choice').remove();
                            $('select#split_units').prop('disabled', true);
                            $('#business_units_id').prop('disabled', false);

                            // $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id').closest('.qlok-form').hide();
                        } else {
                            $('select#split_units').prop('disabled', false);
                            $('#business_units_id').prop('disabled', true);
                        }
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

                    function getExpenseBudget(payload) {
                        $.ajax({
                            method: 'get',
                            url: '/budget/get-expense-budget',
                            dataType: 'json',
                            data: payload,
                            success: function(result) {
                                if (result) {
                                    const option = document.createElement('option');
                                    option.value = result.id;
                                    option.textContent = result.name;
                                    const selectElement = document.querySelector(
                                        'select[name="expense_id"]');
                                    selectElement.appendChild(option);
                                    selectElement.value = result.id;
                                    $('#expense_id').trigger('change');
                                }
                            }
                        });
                    }

                    function getCoaSubs() {
                        var data = {
                            business_sites_id: $('#business_sites_id').val(),
                            business_units_id: $('#business_units_id').val() ?? null,
                            business_entities_id: $('#business_entities_id').val(),
                            financial_year: $('#financial_year').val(),
                            financial_month: $('#financial_month').val(),
                            coa_id: $('#coa').val(),
                            type: 'budget_request',
                            category: $('#category_id').val() ?? null,
                        };

                        $.ajax({
                            method: 'GET',
                            url: '/accounting/sub-coa/coa-sub',
                            dataType: 'html',
                            // dataType: 'json',
                            // contentType: 'application/json',
                            data: data,
                            success: function(result) {
                                // Get the updated options after AJAX response
                                // var options = $('#coa_sub option');
                                // if (options.length === 2) { // Length 2 includes "Please Select" and one valid option
                                //     // Automatically select the first valid option
                                //     $('#coa_sub').val(options.eq(1).val()).trigger('change');
                                // }

                                $('select#coa_sub:not([data-id])').html(result);
                                var options = $('select#coa_sub:not([data-id])').find('option');
                                if (options.length === 1 || options.length > 2) $(
                                    'select#coa_sub:not([data-id])').val(options.eq(0)
                                    .val()).trigger('change');
                                if (options.length === 2) $('select#coa_sub:not([data-id])').val(options.eq(
                                        1)
                                    .val()).trigger('change');
                            },
                        });
                    }

                    function getAmountAndQty() {
                        const payload = {
                            business_sites_id: $('#business_sites_id').val(),
                            business_units_id: $('#business_units_id').val() ?? null,
                            business_entities_id: $('#business_entities_id').val(),
                            financial_year: $('#financial_year').val(),
                            financial_month: $('#financial_month').val(),
                            coa_id: $('#coa').val(),
                            type: 'budget_request',
                        }

                        $.ajax({
                            method: 'GET',
                            url: '/budget/amount-and-qty',
                            // dataType: 'html',
                            dataType: 'json',
                            // contentType: 'application/json',
                            data: payload,
                            success: function(result) {
                                const amountFormated = formatCurrency(Math.ceil(result.amount));
                                $('#amount:not([data-id])').val(amountFormated);
                                $('#quantity:not([data-id])').val(result.quantity);
                                $('#desc:not([data-id])').val(result.note);
                                getUnits('_checkbox', null, result.amount);
                            },
                        });
                    }

                    function getRequestCoaSubs() {
                        var data = {
                            business_sites_id: $('#business_sites_id').val(),
                            business_units_id: $('#business_units_id').val(),
                            business_entities_id: $('#business_entities_id').val(),
                            coa_id: $('#request_coa').val(),
                            type: 'budget',
                        };

                        $.ajax({
                            method: 'GET',
                            url: '/accounting/sub-coa/coa-sub',
                            dataType: 'html',
                            data: data,
                            success: function(result) {
                                $('select#request_coa_sub').html(result);

                                var options = $('select#request_coa_sub:not([data-id])').find('option');
                                if (options.length === 1 || options.length > 2) $(
                                    'select#request_coa_sub:not([data-id])').val(options.eq(0)
                                    .val()).trigger('change');
                                if (options.length === 2) $('select#request_coa_sub:not([data-id])').val(
                                    options
                                    .eq(1)
                                    .val()).trigger('change');
                            },
                        });
                    }

                    function getSplitCoaSubs(dataId = false) {
                        var data = {
                            business_sites_id: $('#business_sites_id').val(),
                            business_units_id: dataId,
                            business_entities_id: $('#business_entities_id').val(),
                            coa_id: $("#coa[data-id='" + dataId + "']").val(),
                            type: 'budget_request',
                        };

                        $.ajax({
                            method: 'GET',
                            url: '/accounting/sub-coa/coa-sub',
                            dataType: 'html',
                            data: data,
                            success: function(result) {
                                $("select#coa_sub[data-id='" + dataId + "']").html(result);
                            },
                        });
                    }

                    function getSplitRequestCoa(dataId = false) {
                        var data = {
                            sites_id: $('#business_sites_id').val(),
                            units_id: dataId,
                            entities_id: $('#business_entities_id').val(),
                        };

                        $.ajax({
                            method: 'GET',
                            url: '/business-units/get-coa',
                            dataType: 'html',
                            data: data,
                            success: function(result) {
                                $("select#request_coa[data-id='" + dataId + "']").html(result);
                                $("select#request_coa_sub[data-id='" + dataId + "']").html('');
                            },
                        });
                    }

                    function getSplitRequestCoaSubs(dataId = false) {
                        var data = {
                            business_sites_id: $('#business_sites_id').val(),
                            business_units_id: dataId,
                            business_entities_id: $('#business_entities_id').val(),
                            coa_id: $("#request_coa[data-id='" + dataId + "']").val(),
                        };

                        $.ajax({
                            method: 'GET',
                            url: '/accounting/sub-coa/coa-sub',
                            dataType: 'html',
                            data: data,
                            success: function(result) {
                                $("select#request_coa_sub[data-id='" + dataId + "']").html(result);
                            },
                        });
                    }

                    function getSites() {
                        var data = {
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

                    function getUnits(formType = null, unitId = null, amount = null) {
                        var data = {
                            coaId: $('#coa').val() ?? null,
                            financial_month: $('#financial_month').val(),
                            financial_year: $('#financial_year').val(),
                            sites_id: $('#business_sites_id').val(),
                            units_id: unitId ?? $('#business_units_id').val(),
                            entities_id: $('#business_entities_id').val(),
                            form_type: formType,
                        };

                        let url = '/business-units/get-units';
                        if (formType == '_checkbox') {
                            url = '/business-units/get-split-units';
                        }

                        $.ajax({
                            method: 'GET',
                            url: url,
                            dataType: 'html',
                            data: data,
                            success: function(result) {
                                if (formType == '_checkbox') {
                                    $('#split_business_units_checkbox').html(result);

                                    // if (amount && $('#invoice_type').val() !== 'all') {
                                    // if ($('#invoice_type').val() !== 'all') {
                                    if ($('#invoice_type').val() !== '1') {
                                        // $('#invoice_type').val() == 'split_by_percent' ? $(
                                        //         '.split-units #share_rate_el').show() : $(
                                        //         '.split-units #share_rate_el')
                                        //     .hide();

                                        // if ($('#invoice_type').val() === 'split_by_percent') {
                                        if ($('#invoice_type').val() === '3') {
                                            $('.split-units #share_rate_el').show();
                                            $('.split-units #share_rate_dynamic').show();
                                        } else {
                                            $('.split-units #share_rate_el').hide();
                                            $('.split-units #share_rate_dynamic').hide();
                                        }

                                        $('#units-container .split-units').each(function() {
                                            const unitDiv = $(this),
                                                unitId = unitDiv.data('id');

                                            const countBusinessUnits = parseInt(
                                                unitDiv.find(
                                                    '.count_business_units[data-id="' + unitId +
                                                    '"]').val()) || 0;
                                            const shareRateInput = unitDiv.find(
                                                    '.share_rate_orig[data-id="' + unitId + '"]'),
                                                shareRate = parseFloat(shareRateInput.val()) || 0;

                                            const shareRateEl = unitDiv.find(
                                                    '.form-share_rate[data-unit-id="' + unitId +
                                                    '"]'),
                                                amountInputEl = unitDiv.find(
                                                    '.form-amount[data-unit-id="' + unitId + '"]'),
                                                qtyInputEl = unitDiv.find(
                                                    '.form-quantity[data-unit-id="' + unitId + '"]'
                                                );

                                            qtyInputEl.val('1');

                                            // if ($('#invoice_type').val() == 'split_by_percent') {
                                            if ($('#invoice_type').val() == '3') {
                                                if (shareRateEl.length && amountInputEl.length) {
                                                    // const amountCalculated = formatCurrency(Math
                                                    //     .ceil(
                                                    //         shareRate * amount).toString());
                                                    const amountCalculated = formatCurrency(
                                                        shareRate *
                                                        amount).toString();
                                                    amountInputEl.val(amountCalculated);
                                                }
                                            } else {
                                                if (amountInputEl.length) {
                                                    const eachAmount = formatCurrency(Math.round(
                                                        amount /
                                                        countBusinessUnits));
                                                    amountInputEl.val(eachAmount);
                                                }
                                            }
                                        });

                                    }


                                    setTimeout(function() {
                                        $('.split-units').each(function(indexDiv, div) {
                                            $(div)
                                                .find('.is_unplan')
                                                // .find('#is_unplan')
                                                .each(function(index, el) {
                                                    $(el).on('change', function(
                                                        event) {
                                                        console.log(
                                                            'is unplan');
                                                        getSplitRequestCoa
                                                            ($(this)
                                                                .data(
                                                                    'id'
                                                                ));
                                                        $(div).find(
                                                                '.unplan-form'
                                                            )
                                                            .toggle();
                                                    });
                                                });

                                            $(div)
                                                .find('#coa')
                                                .on('change', function() {
                                                    getSplitCoaSubs($(this)
                                                        .data('id'));
                                                });
                                            $(div)
                                                .find('#request_coa')
                                                .on('change', function() {
                                                    getSplitRequestCoaSubs($(
                                                        this).data(
                                                        'id'));
                                                });
                                        });

                                        $('.request-item').each(function(indexDiv, div) {
                                            $(div)
                                                .find('.input-icheck')
                                                .each(function(index, el) {
                                                    $(el).on('ifChecked',
                                                        function(event) {
                                                            console.log(
                                                                'input checked');
                                                            getRequestCoa();
                                                            $(div).find(
                                                                    '.unplan-form'
                                                                )
                                                                .show();
                                                        });
                                                    $(el).on('ifUnchecked',
                                                        function(
                                                            event) {
                                                            $(div).find(
                                                                    '.unplan-form'
                                                                )
                                                                .hide();
                                                            $(div).find(
                                                                '.unplan-form select#request_coa'
                                                            ).html('');
                                                            $(div).find(
                                                                '.unplan-form select#request_coa_sub'
                                                            ).html('');
                                                        });
                                                });
                                        });

                                        $(document).on('change', '#invoice_type',
                                            function() {
                                                var selectedInvoiceType = $(this).val();
                                                setTimeout(function() {
                                                    $('.form-amount').each(
                                                        function(i,
                                                            sel) {
                                                            // if (selectedInvoiceType =='split_by_percent') {
                                                            if (selectedInvoiceType ==
                                                                '3') {
                                                                $(sel).prop(
                                                                    'disabled',
                                                                    true
                                                                );
                                                            } else {
                                                                $(sel).prop(
                                                                    'disabled',
                                                                    false
                                                                );
                                                            }
                                                        });

                                                    $('#share_rate').each(function(i, sel) {
                                                        // selectedInvoiceType =='split_by_percent' ?$(sel).show() : $(sel).hide();
                                                        selectedInvoiceType == '3' ?
                                                            $(sel).show() : $(sel)
                                                            .hide();
                                                    });
                                                }, 500);
                                            });
                                    }, 500);
                                } else if (formType == '_multiple_selections') {
                                    $('select#split_units').html(result);
                                } else {
                                    $('select#business_units_id').html(result);
                                    $('select#business_units_from_id').html(result);
                                }
                            },
                        });
                    }

                    function getCoa(dataId = false) {
                        let unit = $('#business_units_id').val();
                        var data = {
                            sites_id: $('#business_sites_id').val(),
                            units_id: unit ?? null,
                            entities_id: $('#business_entities_id').val(),
                            financial_month: $('#financial_month').val(),
                            financial_year: $('#financial_year').val(),
                            type: 'budget_request',
                            category_id: $('#category_id').val(),
                        };

                        $.ajax({
                            method: 'GET',
                            url: '/business-units/get-coa',
                            dataType: 'html',
                            data: data,
                            success: function(result) {
                                $('select#coa').html(result);
                                // getCoaSubs();
                            },
                        });
                    }

                    function getRequestCoa(dataId = false) {
                        let unit = $('#business_units_id').val();
                        var data = {
                            sites_id: $('#business_sites_id').val(),
                            units_id: unit,
                            entities_id: $('#business_entities_id').val(),
                            type: 'budget',
                        };

                        $.ajax({
                            method: 'GET',
                            url: '/business-units/get-coa',
                            dataType: 'html',
                            data: data,
                            success: function(result) {
                                $('select#request_coa').html(result);
                                $('select#request_coa_sub').html('');
                            },
                        });
                    }

                    function getSitesSplit() {
                        var data = {
                            entities_id: $('#split_business_entities_id').val(),
                        };

                        $.ajax({
                            method: 'GET',
                            url: '/business-entities/get-entities',
                            dataType: 'html',
                            data: data,
                            success: function(result) {
                                $('select#split_business_sites_id').html(result);
                            },
                        });
                    }

                    // function getUnitsSplit(formType = '') {
                    //     var data = {
                    //         sites_id: $("#business_sites_id").val(),
                    //         form_type: formType
                    //     };
                    //
                    //     $.ajax({
                    //         method: 'GET',
                    //         url: '/business-units/get-units',
                    //         dataType: 'html',
                    //         data: data,
                    //         success: function (result) {
                    //             if (formType == 'checkbox') {
                    //                 $('#split_business_units_checkbox').html(result);
                    //
                    //             } else {
                    //                 $('select#split_business_units_id').html(result);
                    //             }
                    //         }
                    //     });
                    // }

                    $(document).on('click', '.create-budget-request', function(e) {
                        const id = this.id;
                        e.preventDefault();

                        if (id == 'add-selection') {
                            let data = getAllInput();

                            // let splitData = $('#invoice_type').val() === 'all' ? [] : getAllSplitInput(data);
                            let splitData = $('#invoice_type').val() === '1' ? [] : getAllSplitInput(data);

                            const amountValue = parseFloat(cleanValue($('.form-amount-header').val()));
                            // if (!data.amount || !data.budget_type || !data.business_entities_id || !data
                            if (!amountValue || !data.budget_type || !data.business_entities_id || !data
                                .business_sites_id || !data.category_id || !data.coa || !data.expense_id || !
                                data
                                .payment_type || !data.payment_type2 || !data.vendor_id || !data.employee_id || !
                                data.quantity) {
                                if (!data.business_entities_id) {
                                    swal({
                                        title: `Budget Request`,
                                        text: 'please fill business entities column',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    // toastr.error('Please fill business entities column');
                                    return false;
                                }
                                if (!data.business_sites_id) {
                                    swal({
                                        title: `Budget Request`,
                                        text: 'please fill business sites column',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    // toastr.error('Please fill business sites column');
                                    return false;
                                }
                                if (!data.budget_type) {
                                    swal({
                                        title: `Budget Request`,
                                        text: 'please fill budget type column',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    // toastr.error('Please fill budget type column');
                                    return false;
                                }
                                if (!data.payment_type) {
                                    swal({
                                        title: `Budget Request`,
                                        text: 'please fill due of payment column',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    // toastr.error('Please fill payment type column');
                                    return false;
                                }
                                if (!data.payment_type2) {
                                    swal({
                                        title: `Budget Request`,
                                        text: 'please fill payment type column',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    // toastr.error('Please fill payment type column');
                                    return false;
                                }
                                if (!data.vendor_id && $('#budget_type').val() !== '2') {
                                    swal({
                                        title: `Budget Request`,
                                        text: 'please fill vendor column',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    // toastr.error('Please fill vendor column');
                                    return false;
                                }
                                if (!data.employee_id && $('#budget_type').val() === '2') {
                                    swal({
                                        title: `Budget Request`,
                                        text: 'please fill employee column',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    // toastr.error('Please fill vendor column');
                                    return false;
                                }
                                if (!data.expense_id) {
                                    swal({
                                        title: `Budget Request`,
                                        text: 'please fill expense category column',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    // toastr.error('Please fill expense category column');
                                    return false;
                                }
                                if (!data.coa) {
                                    swal({
                                        title: `Budget Request`,
                                        text: 'please fill coa column',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    // toastr.error('Please fill coa column');
                                    return false;
                                }
                                // if (!data.amount) {
                                //     toastr.error('Please fill amount column');
                                //     return false;
                                // }
                                // if (!data.quantity) {
                                //     toastr.error('Please fill quantity column');
                                //     return false;
                                // }
                            }

                            // if (data['invoice_type'] !== 'all') {
                            if (data['invoice_type'] !== '1') {
                                if (splitData.length <= 0) {
                                    // var $validator = $('select#split_units')
                                    //     .validate()
                                    //     .showErrors('Split bill cannot be empty');
                                    // toastr.error('Split bill cannot be empty');
                                    swal({
                                        title: `Budget request`,
                                        text: 'Split bill cannot be empty',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    return;
                                }
                            }

                            let isSplitCompleted = true,
                                amountSplit = 0;
                            splitData.forEach((item) => {
                                if (!item.amount || !item.coa || !item.business_units_id || !item
                                    .quantity)
                                    isSplitCompleted = false;
                                amountSplit += parseInt(cleanValue(item.amount));
                            });

                            if (!isSplitCompleted) {
                                // toastr.error(
                                //     'Please fill several column split bill business units to be completed');
                                swal({
                                    title: `Budget request`,
                                    text: 'Please fill several column split bill business units to be completed',
                                    icon: 'warning',
                                    // buttons: true,
                                    dangerMode: true,
                                });
                                return false;
                            }

                            if (splitData.length) {
                                // if (data.amount !== amountSplit) {
                                if (amountValue !== amountSplit) {
                                    // toastr.error('Amount header and amount split are not Equal');
                                    swal({
                                        title: `Budget request`,
                                        text: 'Amount header and amount split are not Equal',
                                        icon: 'warning',
                                        // buttons: true,
                                        dangerMode: true,
                                    });
                                    return false;
                                }
                            }


                            data['split_units'] = splitData;
                            data['amount'] = amountValue;

                            if (data) {
                                dataTable.push(data);
                                groupedData = getGroupData(dataTable, ['coa', 'coa_sub',
                                    'business_units_id'
                                ]);
                                dataTable = [];

                                Object.keys(groupedData).forEach(function(data) {
                                    groupedData[data].forEach(function(d) {
                                        d.group = data;
                                        dataTable.push(d);
                                    });
                                });
                                reloadTable();
                            }
                        } else if (id == 'clear-selection') {
                            dataTable = [];
                            monthsArray = [];
                            period = [];
                            listPeriods = [];
                            groupedData = [];
                            selections = [];
                            reloadTable();
                            // clearTableHtml()
                        } else if (id == 'delete-selection') {
                            dataTable = removeDataTableBySelections();
                            reloadTable();
                            // dataTable = deleteBySelections(dataTable)
                            //
                            // monthsArray = [];
                            // period = [];
                            // listPeriods = [];
                            // groupedData = [];
                            // addSelection()
                        } else if (id == 'submit-selection') {
                            if (!dataTable.length) {
                                // toastr.error('please hit ADD button first');
                                swal({
                                    title: `Budget request`,
                                    text: 'please hit ADD button first',
                                    icon: 'warning',
                                    // buttons: true,
                                    dangerMode: true,
                                });
                                return;
                            }
                            const splitUnits = dataTable[0].split_units.map((unit) => {
                                unit.amount = cleanValue(unit.amount);
                                return unit;
                            });
                            dataTable[0]['split_units'] = splitUnits;

                            $.ajax({
                                method: 'POST',
                                url: 'budget-requests/save',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    budget_requests: dataTable,
                                }),
                                beforeSend: function(xhr) {
                                    console.log('waiting');
                                },
                                success: function(result) {
                                    if (result.success) {
                                        const tbody = document.getElementById(
                                            'budget-request-list');
                                        tbody.innerHTML = '';
                                        $('#split_business_units_checkbox').hide();
                                        $('div.budget_add_modal').modal('hide');
                                        // $('div.location_edit_modal').modal('hide');
                                        toastr.success(result.msg);
                                        setTimeout(() => {
                                            window.location.href =
                                                '/budget/create-budget-request';
                                        }, 500);
                                    } else {
                                        // toastr.error(result.msg);
                                        swal({
                                            title: `Budget request`,
                                            text: result.msg,
                                            icon: 'warning',
                                            // buttons: true,
                                            dangerMode: true,
                                        });
                                    }
                                },
                            });
                        }
                    });

                    function clearForm() {
                        $('#business_entities_id').val();
                        $('#business_sites_id').val();
                        $('#invoice_type').val();
                        $('#budget_type').val();
                        $('#payment_type').val();
                        $('#vendor_id').val();
                        $('#employee_id').val();
                        $('#employee_name').val();
                        $('#invoice_number').val();
                        $('#invoice_date').val();
                        $('#business_units_id').val();
                        $('#category_id').val();
                        $('#expense_id').val();
                        $('#split_units').val();
                        $('#coa').val();
                        $('#coa_sub').val();
                        $('#amount').val();
                        $('#quantity').val();
                    }

                    function reloadTable() {
                        table.clear();
                        table.rows.add(dataTable);
                        table.draw();

                        table.rows().every(function(rowIdx, tableLoop, rowLoop) {
                            var data = this.data();
                            let splitData = data['split_units'] ?? [];
                            if (splitData.length) {
                                let tableSplit = `
                                                    <table class="split-table">
                                                        <thead>
                                                            <tr>
                                                                <td> Unit </td>
                                                                <td> Budget COA name</td>
                
                                                                <td> Budget COA Detail</td>
                                                                <td> Quantity </td>
                                                                <td> amount </td>
                                                                <td> Description </td>
                                                                <td> total </td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>`;

                                let splitData = data['split_units'] ?? [];
                                splitData.forEach(function(d) {
                                    tableSplit = tableSplit + '<tr>';

                                    tableSplit = tableSplit + '<td>' + d.unit_name ?? '-' +
                                        '</td>';
                                    tableSplit = tableSplit + '<td>' + d.coa_name ?? '-' +
                                        '</td>';
                                    tableSplit = tableSplit + '<td>' + d.coa_sub_name ?? '-' +
                                        '</td>';
                                    tableSplit = tableSplit + '<td>' + d.quantity ?? '-' +
                                        '</td>';
                                    tableSplit = tableSplit + '<td>' + d.amount ?? '-' +
                                        '</td>';
                                    tableSplit = tableSplit + '<td>' + d.desc ?? '-' + '</td>';
                                    tableSplit = tableSplit + '<td>' + formatCurrency(d.quantity *
                                            cleanValue(d.amount).toString()) ??
                                        '-' +
                                        '</td>';

                                    tableSplit = tableSplit + '</tr>';
                                });

                                tableSplit =
                                    tableSplit +
                                    `
                                                        </tbody>
                                                     </table>`;
                                this.child('<dl>  ' + tableSplit + '</dl>').show();
                            }
                            // ... do something with data(), or this.node(), etc
                        });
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
                                    if (result ? result['isBudgetApprove'] : false) {
                                        $('#submit-selection').attr('disabled', true);
                                        $('#submit-selection').css('background-color', 'red');
                                        $('#approve-selection').css('display', 'block');
                                        $('#create-selection').css('display', 'none');
                                        $('#submit-selection span').html('waiting for approve');
                                    } else {
                                        $('#submit-selection span').html('CREATE');
                                        $('#approve-selection').css('display', 'none');
                                        $('#create-selection').css('display', 'block');
                                        $('#submit-selection').css('background-color', '#fea431');
                                        $('#submit-selection').attr('disabled', false);
                                    }

                                    dataTable = [];
                                    if (budgetPlans) {
                                        budgetPlans.forEach(function(d) {
                                            if (d.budget_details) {
                                                d.budget_details.forEach(function(d) {
                                                    d.coa_sub_name = d
                                                        .chart_of_account_sub ?
                                                        d.chart_of_account_sub
                                                        .name :
                                                        null;
                                                    d.coa_sub = d.coa_sub_id ??
                                                        null;
                                                    d.coa = d.chart_of_account_id ??
                                                        null;
                                                    d.coa_name = d
                                                        .chart_of_account ?
                                                        d.chart_of_account.name :
                                                        null;
                                                    d.gl_code = d.chart_of_account ?
                                                        d.chart_of_account.gl_code :
                                                        null;
                                                    d.unit_name = d.business_unit ?
                                                        d
                                                        .business_unit.name : null;
                                                    d.site_name = d.business_site ?
                                                        d
                                                        .business_site.name : null;
                                                    d.financial_month = d
                                                        .financial_month ?
                                                        d.financial_month < 10 ?
                                                        `0${d.financial_month}` :
                                                        d.financial_month :
                                                        null;
                                                    dataTable.push(d);
                                                });
                                            }
                                        });
                                        reloadTable();
                                    }
                                },
                            });
                        }
                    }

                    function getAllInput(check = false) {
                        const invoiceNumber = $('#invoice_number').val(),
                            invoiceDate = $('#invoice_date').val(),
                            employeeName = $('#employee_name').val();

                        let year = $('#financial_year').val(),
                            month = $('#financial_month').val(),
                            coa_name = $('.request-item #coa  option:selected').text(),
                            site_name = $('.budgeting_header_form #business_sites_id  option:selected').text();
                        // let unit_name = $('.budgeting_header_form #business_units_id  option:selected').text();

                        let unit_name = $('.request-item #business_units_id  option:selected').text();
                        let unit_from_name =
                            // $('#invoice_type').val() ==='all' ?
                            $('#invoice_type').val() === '1' ?
                            // ? $('.budgeting_header_form #business_units_from_id  option:selected').text()
                            $('.request-item #business_units_from_id  option:selected').text() :
                            null;
                        let coa_sub_name = $('.request-item #coa_sub option:selected').text(),
                            category_name = $('.budgeting_header_form #category_id  option:selected').text(),
                            expense_name = $('.request-item #expense_id  option:selected').text(),
                            budget_type_name = $('.budgeting_header_form #budget_type  option:selected').text();

                        let gl_code = '-';

                        const values = {
                            invoice_number: invoiceNumber,
                            invoice_date: invoiceDate,
                            employee_name: employeeName,
                            coa_name: coa_name,
                            gl_code: gl_code,
                            coa_sub_name: coa_sub_name,
                            financial_year: year,
                            financial_month: month,
                            site_name: checkEmptyString(site_name, null),
                            unit_name: checkEmptyString(unit_name, null),
                            unit_from_name: checkEmptyString(unit_from_name, null),
                            category_name: checkEmptyString(category_name, null),
                            expense_name: checkEmptyString(expense_name, null),
                            budget_type_name: checkEmptyString(budget_type_name, null),
                        };

                        $('.budgeting_header_form .form-control').each(function() {
                            let value = this.value;
                            let text = $(this).find('option:selected').text();
                            if (this.name == 'business_sites_id') {
                                value = checkEmptyString(value, null);
                                values['site_name'] = value ? text : null;
                            } else if (this.name == 'business_units_from_id') {
                                // value = $('#invoice_type').val() === 'all' ? checkEmptyString(value,null) : null;
                                value = $('#invoice_type').val() === '1' ? checkEmptyString(value, null) : null;
                                values['unit_from_name'] = value ? text : null;
                            }
                            values[this.name] = value;

                        });

                        $('.request-item .form-control').each(function() {
                            let value = this.value;
                            let text = $(this).find('option:selected').text();
                            if (this.name == 'quantity') {
                                value = checkEmptyString(value, 1) * 1;
                            } else if (this.name == 'amount') {
                                value = checkEmptyString(cleanValue(value), 0) * 1;
                            } else if (this.name == 'business_units_id') {
                                // value = checkEmptyString(value, null);
                                // values['unit_name'] = value ? text : null;
                                // values['unit_name'] = unit_name;
                                values['business_units_id'] = value;
                            } else if (this.name == 'business_sites_id') {
                                value = checkEmptyString(value, null);
                                values['site_name'] = value ? text : null;
                            } else if (this.name == 'coa_sub') {
                                value = checkEmptyString(value, null);
                                values['coa_sub_name'] = value ? text : null;
                                // values['request_coa_sub_name'] = value ? text : null;
                                // values['request_coa_sub'] = value;
                                values['request_coa_sub_name'] = null;
                                values['request_coa_sub'] = null;
                            } else if (this.name == 'coa') {
                                value = $('#coa').val();
                                value = checkEmptyString(value, null);
                                // const match = text.match(/\(([^)]+)\)/);
                                // text = text.replace(/\([^)]+\)/g, '').trim();
                                // const match = coa_name.match(/\(([^)]+)\)/);
                                // text = coa_name.replace(/\([^)]+\)/g, '').trim();
                                // if (match) {
                                //     gl_code = match[1].trim();
                                // }
                                // values['coa_name'] = value ? text : null;
                                // values['coa_name'] = match;

                                coa_name = coa_name.match(/[a-zA-Z\s]+\(\d{2}-\d{2}-\d{2}-\d{2}\)/)[0];
                                const gl_code = coa_name.match(/\(\d{2}-\d{2}-\d{2}-\d{2}\)/)[0].slice(1, -1);
                                values['coa_name'] = coa_name;
                                values['gl_code'] = gl_code;
                                // values['request_coa'] = value;
                                // values['request_coa_name'] = value ? text : null;
                                // values['request_coa_gl_code'] = gl_code;
                                values['request_coa'] = null;
                                values['request_coa_name'] = null;
                                values['request_coa_gl_code'] = null;
                            } else if (this.name == 'category_id') {
                                value = checkEmptyString(value, null);
                                values['category_name'] = value ? text : null;
                            } else if (this.name == 'expense_id') {
                                value = checkEmptyString(value, null);
                                values['expense_name'] = value ? text : null;
                            } else if (this.name == 'budget_type') {
                                value = checkEmptyString(value, null);
                                values['budget_type_name'] = value ? text : null;
                            } else if (this.name == 'request_coa') {
                                if ($('#is_unplan').is(':checked')) {
                                    value = checkEmptyString(value, null) ?? values['request_coa'];
                                } else {
                                    value = null;
                                }
                            } else if (this.name == 'request_coa_sub') {
                                if ($('#is_unplan').is(':checked')) {
                                    value = checkEmptyString(value, null) ?? values['request_coa_sub'];
                                } else {
                                    value = null;
                                }
                            } else if (this.name == 'is_unplan') {
                                value = $(this).is(':checked') ? true : false;
                            } else {
                                value = checkEmptyString(value, null);
                            }
                            values[this.name] = value;
                        });

                        $('.request-item  .unplan-form .form-control').each(function() {
                            let value = this.value;
                            let text = $(this).find('option:selected').text();
                            if (this.name == 'request_coa') {
                                value = checkEmptyString(value, null);
                                const match = text.match(/\(([^)]+)\)/);
                                text = text.replace(/\([^)]+\)/g, '').trim();

                                if (match) {
                                    gl_code = match[1].trim();
                                }
                                values['request_coa_name'] = value ? text : values['request_coa_name'];
                                values['request_coa'] = value ?? values['request_coa'];
                                values['request_coa_gl_code'] = gl_code ?? values[
                                    'request_coa_gl_code'];
                            } else if (this.name == 'request_coa_sub') {
                                value = checkEmptyString(value, null);
                                values['request_coa_sub_name'] = value ? text : values[
                                    'request_coa_sub_name'];
                                values['request_coa_sub'] = value ?? values['request_coa_sub'];
                            } else {
                                value = checkEmptyString(value, null);
                                values[this.name] = value;
                            }
                        });

                        if (check) {
                            if (
                                !values['business_sites_id'] ||
                                !values['coa'] ||
                                !values['coa_sub'] ||
                                !values['business_entities_id']
                            ) {
                                toastr.error('Wrong data format please check again');
                                return false;
                            }
                        }

                        // if (values['budget_type'] === 'advance') {
                        if (values['budget_type'] === '2') {
                            // values['vendor_id'] = values['employee_id'];
                            values['vendor_id'] = null;
                        }

                        const payload = {
                            business_entities_id: values['business_entities_id'],
                            business_sites_id: values['business_sites_id'],
                            business_units_id: values['business_units_id'] ?? null,
                            chart_of_account_id: values['coa'],
                            coa_sub_id: values['coa_sub'] ?? null,
                            financial_year: values['financial_year'],
                            financial_month: values['financial_month'],
                        };

                        $.ajax({
                            method: 'GET',
                            url: '/budget/plans/detail',
                            dataType: 'json',
                            contentType: 'application/json',
                            data: payload,
                            success: function(result) {
                                values['budget_detail_id'] = result['data'][0] ?? null;
                                // values['split_units'] = Array.isArray(values['split_units']) ? values[
                                //         'split_units']
                                //     .map((split) => {
                                //         split['budget_detail_id'] = result['data'][0];
                                //         return split;
                                //     }) : values['split_units'];
                            },
                        });
                        return values;
                    }

                    function getAllSplitInput(input, check = false) {
                        let multipleSelect = [];
                        let data = [];

                        $('select#split_units option:selected').each(function(i, sel) {
                            let values = {};
                            Object.keys(input).forEach(function(data) {
                                values[data] = input[data];
                            });

                            let val = $(sel).val() * 1;
                            let text = $(sel).text();
                            let coa_name = $('#coa[data-id="' + val + '"] option:selected').text();
                            // let coa_sub = $('#coa_sub[data-id="' + val + '"] option:selected').text();
                            let coa_sub = $('#coa_sub_check[data-id="' + val + '"] option:selected').text();
                            let gl_code = '-';
                            const match = coa_name.match(/\(([^)]+)\)/);
                            coa_name = coa_name.replace(/\([^)]+\)/g, '').trim();

                            if (match) {
                                gl_code = match[1].trim();
                            }
                            multipleSelect.push($(sel).val() * 1);
                            $('.split-units[data-id="' + val + '"] .form-control').each(function() {
                                let value = this.value;
                                if (this.name == 'business_sites_id') {
                                    value = checkEmptyString(value, null);
                                    values['site_name'] = value ? values['site_name'] : null;
                                } else if (this.name == 'business_units_from_id') {
                                    value =
                                        // $('#invoice_type').val() === 'all' ? checkEmptyString(value, null) :null;
                                        $('#invoice_type').val() === '1' ? checkEmptyString(value, null) :
                                        null;
                                    values['unit_from_name'] = value ? values[
                                        'unit_from_name'] : null;
                                }
                                // else if (this.name === 'amount') {
                                //     value = cleanValue(value);
                                // }

                                values[this.name] = value;
                            });

                            values['business_units_id'] = `${val}`;
                            values['unit_name'] = text;
                            values['coa_name'] = coa_name;
                            values['coa_sub_name'] = coa_sub;
                            values['gl_code'] = gl_code;
                            values['request_coa'] = input['request_coa'];
                            values['request_coa_sub'] = input['request_coa_sub'];

                            // delete values['share_rate'];
                            data.push(values);
                        });

                        return data;
                    }

                    function getGroupData(dataTable, groupBys) {
                        let updateKey = null;
                        groupedData = dataTable.reduce((result, item, i) => {
                            let key = '';
                            groupBys.forEach(function(d) {
                                key = key + (item[d] ?? '') + '-';
                            });
                            listPeriods[`${item.financial_year}-${item.financial_month}`] = null;
                            if (!result[key]) {
                                result[key] = [];
                            }

                            const existingItemIndex = result[key].findIndex(function(d) {
                                return (
                                    d.financial_year == item.financial_year &&
                                    d.financial_month == item.financial_month &&
                                    d.coa == item.coa &&
                                    d.coa_sub == item.coa_sub &&
                                    d.business_sites_id == item.business_sites_id &&
                                    d.business_units_id == item.business_units_id
                                );
                            });

                            if (existingItemIndex >= 0) {
                                result[key][existingItemIndex] = item;
                                updateKey = key;
                            } else {
                                result[key].push(item);
                            }

                            if (existingItemIndex >= 0) {
                                if (result[key][i] ?? false) {
                                    result[key][i]['amount'] = dataTable[dataTable.length - 1].amount ??
                                        0;
                                }
                            }
                            return result;
                        }, []);

                        if (updateKey) {
                            groupedData[updateKey].map(function(d) {
                                d['amount'] = dataTable[dataTable.length - 1].amount ?? 0;
                                return d;
                            });
                        }

                        return groupedData;
                    }

                    function removeDataTableBySelections() {
                        let selectionRows = table.rows('.selected').data().toArray();
                        // let data = getAllInput();
                        if (selectionRows.length > 0) {
                            let filtered = [];
                            dataTable.forEach(function(d) {
                                // console.log(d.coa, data.coa, d.coa_sub, data.coa_sub, d.financial_year, data.financial_year, d.financial_month, data.financial_month)
                                let selectedRow = selectionRows.find(
                                    (row) =>
                                    row.coa == d.coa &&
                                    row.coa_sub == d.coa_sub &&
                                    row.financial_year == d.financial_year &&
                                    row.financial_month == d.financial_month
                                );
                                if (!selectedRow) {
                                    filtered.push(d);
                                }
                                // if (!(d.business_sites_id == data.business_sites_id && d.business_units_id == data.business_units_id && d.coa == data.coa && d.coa_sub == data.coa_sub && d.financial_year == data.financial_year && d.financial_month == data.financial_month)) {
                                //     filtered.push(d)
                                // }
                            });
                            return filtered;
                        } else {
                            return dataTable;
                        }
                    }
                });

                function formatNumber(number) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                    }).format(number);
                }

                function cleanValue(formattedValue) {
                    if (typeof formattedValue !== 'string') return formattedValue;
                    let cleanedString = formattedValue.replace(/[Rp.\s]/g, ''); //.replace(/\./g, ''); //.replace(',', '.');
                    // cleanedString = roundUpValue(cleanedString);
                    return cleanedString;
                    // return parseFloat(formattedValue).replace(/[^\d]/g, '');
                    // let cleanedValue = formattedValue.replace(/[^\d,.-]/g, '');
                    // if (cleanedValue.includes(',')) {
                    //     cleanedValue = cleanedValue.replace(/,/g, '.').replace(/(?<=\.\d+)\./g, ',');
                    // }
                    // return cleanedValue.replace(/\.(?=\d{3,})/g, '');
                    // return formattedValue
                    //     .replace(/[^0-9,.-]/g, '') // Remove non-numeric characters
                    //     // .replace(',', '.'); // Replace comma with dot for decimal
                    //     .replace('.', ''); // Replace comma with dot for decimal
                }

                function formatCurrency(value) {
                    const number = parseFloat(value);
                    if (isNaN(number)) return '';
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0,
                    }).format(number);
                }

                function roundUpValue(localizedValue) {
                    if (!localizedValue) return '';
                    if (typeof localizedValue !== 'string') return '';
                    // Replace comma with dot and remove thousand separators
                    let normalizedValue = localizedValue.replace(/\./g, '').replace(',', '.');
                    // Convert to number
                    let number = parseFloat(normalizedValue);

                    if (isNaN(number)) return localizedValue; // Return original if it's not a valid number

                    // Round up
                    number = Math.ceil(number * 100) / 100;
                    // Convert back to localized string
                    return formatNumberAsLocalized(number);
                }

                function formatNumberAsLocalized(number) {
                    // Convert number to string with two decimal places
                    let stringValue = number.toFixed(2);

                    // Replace dot with comma
                    stringValue = stringValue.replace('.', ',');

                    // Add thousand separators
                    const parts = stringValue.split(',');
                    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    return parts.join(',');
                }

                function appendTd(tbody, row, value) {
                    var cell = document.createElement('td');
                    cell.textContent = value;
                    row.appendChild(cell);
                    tbody.appendChild(row);
                }

                function checkEmptyString(text, defaultValue) {
                    if (typeof text === 'string' && text.trim() !== '') {
                        return text;
                    } else if (typeof text === 'number') {
                        return text * 1;
                    } else {
                        return defaultValue;
                    }
                }

                function getGroupData(dataTable, groupBys) {
                    let updateKey = null;
                    groupedData = dataTable.reduce((result, item, i) => {
                        let key = '';
                        groupBys.forEach(function(d) {
                            key = key + (item[d] ?? '') + '-';
                        });

                        if (!result[key]) {
                            result[key] = [];
                        }

                        const existingItemIndex = result[key].findIndex(function(d) {
                            return (
                                d.coa == item.coa &&
                                d.coa_sub == item.coa_sub &&
                                d.business_sites_id == item.business_sites_id &&
                                d.business_units_id == item.business_units_id
                            );
                        });

                        if (existingItemIndex >= 0) {
                            result[key][existingItemIndex] = item;
                            updateKey = key;
                        } else {
                            result[key].push(item);
                        }
                        // if (existingItemIndex >= 0) {
                        //     if (result[key][i] ?? false) {
                        //         result[key][i]['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                        //     }
                        //     console.log('asllll', result, key, i)
                        // }
                        return result;
                    }, []);

                    // if (updateKey) {
                    //     groupedData[updateKey].map(function (d) {
                    //         d['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                    //         return d
                    //     })
                    // }

                    return groupedData;
                }

                // $('#budgeting_create_form')
                //     .submit(function (e) {
                //         e.preventDefault();
                //     })
                //     .validate({
                //         submitHandler: function (form) {
                //             e.preventDefault();
                //             // var data = formCreateData
                //             // const result = urlEncodedStringToJson(data);
                //             //
                //             // // console.log(JSON.stringify(result, null, 2));
                //             // // console.log(data, $(form))
                //             // $.ajax({
                //             //     method: 'POST',
                //             //     url: $(form).attr('action'),
                //             //     dataType: 'json',
                //             //     data: {'budget_requests': budgetRequestDetails},
                //             //     beforeSend: function (xhr) {
                //             //         __disable_submit_button($(form).find('button[type="submit"]'));
                //             //     },
                //             //     success: function (result) {
                //             //         if (result.success == true) {
                //             //             var tbody = document.getElementById('budget-request-list');
                //             //             tbody.innerHTML = '';
                //             //             $('div.budget_add_modal').modal('hide');
                //             //             // $('div.location_edit_modal').modal('hide');
                //             //             toastr.success(result.msg);
                //             //             budget_table.ajax.reload();
                //             //         } else {
                //             //             toastr.error(result.msg);
                //             //         }
                //             //     },
                //             // });
                //         },
                //     });

                $(document).on('change', '#show_all_entities', function() {
                    var entitiesDropdown = $('#business_entities_id');
                    entitiesDropdown.prop('disabled', $(this).is(':checked'));
                });

                $(document).on('change', '#show_all_sites', function() {
                    var sitesDropdown = $('#business_sites_id');
                    sitesDropdown.prop('disabled', $(this).is(':checked'));
                });

                $(document).on('change', '#show_all_units', function() {
                    var unitsDropdown = $('#business_units_id');
                    unitsDropdown.prop('disabled', $(this).is(':checked'));
                });

                function urlEncodedStringToJson(urlEncodedString) {
                    // Decoding URL-encoded string
                    const decodedString = decodeURIComponent(urlEncodedString);

                    // Extracting query parameters
                    const parameters = new URLSearchParams(decodedString);

                    // Converting to JSON
                    const jsonData = {};
                    parameters.forEach((value, key) => {
                        if (key.endsWith('[]')) {
                            const arrayKey = key.slice(0, -2); // Remove the [] suffix
                            if (!jsonData[arrayKey]) {
                                jsonData[arrayKey] = [];
                            }
                            jsonData[arrayKey].push(value);
                        } else {
                            jsonData[key] = value;
                        }
                    });

                    return jsonData;
                }
            </script>
        @endsection
