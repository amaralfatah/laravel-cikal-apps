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
                                            {!! Form::label('business_entities_id', __('Location entity') . ':') !!}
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
                                            {!! Form::label('business_sites_id', __('Location site') . ':') !!}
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
                                </div>

                            </div>
                            <div class="row col-md-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('budget_type', __('Budget Type') . ':') !!}
                                        <div>
                                            {!! Form::select(
                                                'budget_type',
                                                [
                                                    'vendor_payment' => 'Vendor Payment',
                                                    'advance' => 'Advance',
                                                    'reimbursement' => 'Reimbursement',
                                                    'funds_receipt' => 'Funds Receipt',
                                                ],
                                                null,
                                                ['class' => 'form-control select2', 'required', 'style' => 'width: 100%;', 'placeholder' => __('Budget type')],
                                            ) !!}
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('payment_type', __('Payment Type') . ':') !!}
                                        <div>
                                            {!! Form::select(
                                                'payment_type',
                                                [
                                                    'standard' => 'Standard Payment',
                                                    'urgent' => 'Urgent Payment',
                                                ],
                                                null,
                                                ['class' => 'form-control select2', 'required', 'style' => 'width: 100%;', 'placeholder' => __('Payment type')],
                                            ) !!}
                                        </div>
                                    </div>
                                </div>
                                <div id="vendor" class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('vendor_id', __('Vendor') . ':') !!}
                                        <div>
                                            {!! Form::select('vendor_id', $vendor, null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div id="employee" class="col-md-4 hidden">
                                    <div class="form-group">
                                        {!! Form::label('employee_id', __('Employee') . ':') !!}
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
                            <div class="row">
                                <div class="col-md-4 hidden">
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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('invoice_number', __('Invoice Number') . ':') !!}
                                        {!! Form::text('invoice_number', null, [
                                            'class' => 'form-control',
                                            'required',
                                            'placeholder' => __('Invoice Number'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="invoice_date">{{ trans_choice('Invoice Date', 1) }}</label>
                                        <input type="text" class="form-control month-datepicker" name="invoice_date"
                                            id="invoice_date" value="{{ \Illuminate\Support\Carbon::now()->format('Y-m-d') }}">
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

                    <div class="request-item">
                        {{-- <div class=" margin-bottom-20"> --}}
                        {{-- <div class="row col-md-12 "> --}}
                        <div class="row col-md-12 margin-bottom-20">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('business_units_id', __('Request for unit') . ':') !!}
                                        {!! Form::select('business_units_id', $businessSites, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('business.business_units'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('category_id', __('Department') . ':') !!}
                                        {!! Form::select('category_id', $categories, auth()->user()->essentials_department_id ?? null, [
                                            'class' => 'form-control select2',
                                            'required',
                                            'style' => 'width: 100%;',
                                            in_array(auth()->user()->roles[0]->id, [1, 4, 6]) ? 'enabled' : 'disabled',
                                            'placeholder' => __('Department'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="form-group">
                                        {!! Form::label('expense_id', __('expense.expense_category') . ':') !!}
                                        {!! Form::select('expense_id', $expanseCategories, null, [
                                            'class' => 'form-control select2',
                                            'required',
                                            'style' => 'width: 100%;',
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
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div>
                                                    {!! Form::label('coa', __('COA Budget Plan') . ':') !!}
                                                    {!! Form::select('coa', $chart_of_accounts, null, [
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
                                    </div>
                                    <div class="col-md-6">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div>
                                                    {!! Form::label('amount', __('Amount') . ':') !!}
                                                    {!! Form::number('amount', '', [
                                                        'class' => 'form-control',
                                                        'style' => 'width: 100%;',
                                                        'required',
                                                        'placeholder' => __('Amount'),
                                                    ]) !!}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                {!! Form::label('quantity', __('Quantity') . ':') !!}
                                                {!! Form::text('quantity', null, ['class' => 'form-control', 'required', 'placeholder' => __('Quantity')]) !!}

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row col-md-12">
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
                        <div class="row col-md-12 margin-bottom-20">
                            <div class="col-md-6">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="year">{{ trans_choice('budgeting::general.financial_year', 1) }}</label>
                                        <input type="text" class="form-control year-datepicker" name="financial_year"
                                            id="financial_year" value="{{ \Illuminate\Support\Carbon::now()->year }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="month">{{ trans_choice('Financial Month', 1) }}</label>
                                        <input type="text" class="form-control month-datepicker" name="financial_month"
                                            id="financial_month" value="{{ \Illuminate\Support\Carbon::now()->format('m') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="col-md-4">
                                    <div class="form-group" style="margin: 0px; margin-top: -12px; float: right ">
                                        <br>
                                        <label>
                                            {!! Form::checkbox('is_unplan', false, false, ['class' => 'form-control input-icheck ', 'id' => 'is_unplan']) !!} {{ __('is unplan?') }}
                                        </label>
                                        @show_tooltip('Unplan budget request')
                                    </div>
                                </div>
                                <div class="unplan-form hidden">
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

                                <div class="col-md-8">
                                    <div class="form-group">
                                        {!! Form::label('desc', __('Description') . ':') !!}
                                        <div style="height: 100px">
                                            {!! Form::textarea('desc', '', [
                                                'class' => 'form-control',
                                                'style' => 'width: 100%; height:100px;',
                                                'placeholder' => __('Description'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- </div> --}}

                    </div>


                    <div class=" row col-md-12 margin-bottom-20 ">
                        <div class="row col-md-12">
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
        <script src="{{ Module::asset('budgeting:js/main.js') . '?version=' . config('budgeting.module_version') }}"></script>
        <script src="{{ Module::asset('budgeting:js/app.js') . '?version=' . config('budgeting.module_version') }}"></script>
    @endsection
