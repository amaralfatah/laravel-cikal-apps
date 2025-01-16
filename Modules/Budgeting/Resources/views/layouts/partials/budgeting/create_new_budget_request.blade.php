@extends('layouts.app')

@section('title', __('e-Budgeting'))

@section('content')
    @include('budgeting::layouts.nav')

    {{ ucfirst(Request::get('view')) }}

    <section class="content no-print">
        <div class="row">
            <div class="col-md-12">
                <div class="card-box">
                    <!-- Request Header Title --->
                    <div class="card-box-header">
                        <div class="row">
                            <div class="col-md-12">
                                <h3 class="form-title">Budget Request Header</h3>
                            </div>
                        </div>
                    </div>
                    <!-- ! Request Header Title --->

                    <hr style="margin: 0;">

                    <!-- Request Header Form --->
                    <div class="card-box-body">
                        <div class="row budgeting_header_form">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    {!! Form::label('business_entities_id', __('Entity Name') . ':') !!}<span class="text-danger label-large">*</span>
                                    {!! Form::select('business_entities_id', [], null, [
                                        'data-id' => 'location',
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('business.business_entities'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    {!! Form::label('business_sites_id', __('Site Name') . ':') !!}<span class="text-danger label-large">*</span>
                                    {!! Form::select('business_sites_id', [], null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('business.business_locations'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    {!! Form::label('budget_type', __('Budget Request Type') . ':') !!}<span class="text-danger label-large">*</span>
                                    {!! Form::select('budget_type', $budgetTypes, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Budget type'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    {!! Form::label('invoice_type', __('Payment Scheme') . ':') !!}<span class="text-danger label-large">*</span>
                                    {!! Form::select('invoice_type', $invoiceTypes, null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'required',
                                        'placeholder' => 'Payment Scheme',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    {!! Form::label('payment_type', __('Due of  Payment') . ':') !!}<span class="text-danger label-large">*</span>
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
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    {!! Form::label('payment_type2', __('Payment Type') . ':') !!}<span class="text-danger label-large">*</span>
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
                            <div class="col-md-3">
                                <div class="form-group">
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
                                    <label for="invoice_date">{{ trans_choice('Invoice Date', 1) . ':' }}</label>
                                    <input type="text" class="form-control month-datepicker" name="invoice_date"
                                        id="invoice_date" value="{{ \Illuminate\Support\Carbon::now()->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div id="vendor" class="col-md-3">
                                <div class="form-group">
                                    {!! Form::label('vendor_id', __('Vendor Name') . ':') !!}<span class="text-danger label-large">*</span>
                                    {!! Form::select('vendor_id', $vendor, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                    ]) !!}
                                </div>
                            </div>
                            <div id="employee" class="col-md-3 hidden">
                                <div class="form-group">
                                    {!! Form::label('employee_id', __('Employee Name') . ':') !!}<span class="text-danger label-large">*</span>
                                    {!! Form::select('employee_id', $employee, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                    ]) !!}
                                </div>
                            </div>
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
                        </div>
                    </div>
                    <!-- ! Request Header Form --->

                    <hr style="margin: 0;">

                    <!-- Request Items Title --->
                    <div class="card-box-header">
                        <div class="row">
                            <div class="col-md-12">
                                <h3 class="form-title">Request Items</h3>
                            </div>
                        </div>
                    </div>
                    <!-- ! Request Items Title --->

                    <hr style="margin: 0;">

                    <!-- Request Item Form -->
                    <div class="card-box-body">
                        <div class="request-item">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label
                                            for="year">{{ trans_choice('budgeting::general.financial_year', 1) }}</label><span
                                            class="text-danger label-large">*</span>
                                        <input type="text" class="form-control year-datepicker" name="financial_year"
                                            id="financial_year" value="{{ Carbon::now()->year }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="month">{{ trans_choice('Month', 1) }}</label>
                                        <span class="text-danger label-large"></span>
                                        <input type="text" class="form-control month-datepicker" name="financial_month"
                                            id="financial_month" value="{{ Carbon::now()->format('m') }}">
                                    </div>
                                </div>
                                <div class="col-md-8 no-padding">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('amount', __('Total Amount') . ':') !!}<span class="text-danger label-large">*</span>
                                            {!! Form::text('amount', '', [
                                                'class' => 'form-control form-amount-header',
                                                'style' => 'width: 100%;',
                                                'required',
                                                'placeholder' => __('Amount'),
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="max-amount">Max Amount:</label>
                                            <input class="form-control" style="width: 100%;" placeholder="Max Amount" type="text" value="" id="max-amount" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('quantity', __('Quantity') . ':') !!}<span class="text-danger label-large">*</span>
                                            {!! Form::text('quantity', null, ['class' => 'form-control', 'required', 'placeholder' => __('Quantity')]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group" style="margin: 0px; margin-top: 24px; float: right;">
                                            <br>
                                            <label>{!! Form::checkbox('is_unplan', false, false, ['class' => 'form-control input-icheck ', 'id' => 'is_unplan']) !!} {{ __('is unplan?') }}</label>
                                            @show_tooltip('Unplan budget request')
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                {{-- <div class="col-md-4 ">
                                    <div class="form-group">
                                        {!! Form::label('expense_id', __('expense.expense_category') . ':') !!}<span class="text-danger label-large">*</span>
                                        {!! Form::select('expense_id', $keyExpanseCategories, null, [
                                            'class' => 'form-control select2',
                                            'required',
                                            'style' => 'width: 100%;',
                                            'id' => 'expense_id',
                                            'placeholder' => __('expense.expense_category'),
                                        ]) !!}
                                    </div>
                                </div> --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('coa', __('Chart Of Account (COA)') . ':') !!}<span class="text-danger label-large">*</span>
                                        {!! Form::select('coa', [], null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'required',
                                            'placeholder' => __('Charts Of Accounts'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('coa_sub', __('Sub Chart of Account (Sub COA)') . ':') !!}
                                        <span class="text-danger label-large"></span>
                                        {!! Form::select('coa_sub', [], null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Sub Chart of Account (Sub CoA)'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row unplan-form" hidden>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('request_coa', __('Unplan Chart of Account (COA)') . ':') !!}
                                        {!! Form::select('request_coa', [], null, [
                                            'class' => 'form-control select2',
                                            'id' => 'request_coa',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Charts Of Accounts'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('request_coa_sub', __('Unplan Sub Chart of Account (Sub COA)') . ':') !!}
                                        {!! Form::select('request_coa_sub', [], null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Sub chart of account'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('desc', __('Budget Description') . ':') !!}
                                        {!! Form::textarea('desc', '', [
                                            'class' => 'form-control',
                                            'style' => 'width: 100%; height:100px; margin-top: 0;',
                                            'placeholder' => __('Budget Description'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-6" id="business-units-col">
                                    <div class="form-group">
                                        {!! Form::label('business_units_id', __('Request for Unit') . ':') !!}
                                        <div>
                                            {!! Form::select('business_units_id', [], null, [
                                                'class' => 'form-control select2',
                                                'id' => 'business_units_id',
                                                'style' => 'width: 100%',
                                                'placeholder' => __('business.business_units'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" id="split-business-units-col" hidden>
                                    <div class="form-group">
                                        {!! Form::label('split_units', __('Split by Units') . ':') !!}
                                        {!! Form::select('split_units', [], null, [
                                            'class' => 'form-control select2',
                                            'multiple',
                                            'required',
                                            'style' => 'width: 100%',
                                            'id' => 'split_units',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        {!! Form::label('note', __('Notes / Remark') . ':') !!}
                                        {!! Form::textarea('note', '', [
                                            'class' => 'form-control',
                                            'style' => 'width: 100%; height:100px;',
                                            'placeholder' => __('Note / Remark'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ! Request Item Form -->

                    <hr style="margin: 0;">

                    <!-- Split Bill Container --->
                    <div class="qlok-form" id="split_business_units_checkbox" hidden>
                        <!-- Split bill content goes here --->
                    </div>
                    <!-- ! Split Bill Container --->

                    <!-- Action Buttons --->
                    <div class="card-box-body">
                        <div class="row" id="create-selection" style="margin-top: 30px;">
                            <div class="col-md-offset-2 col-md-2">
                                <button id="clear-selection"
                                    class="btn btn-primary ladda-button width-100 text-bold  create-budget-request"
                                    style="padding: 15px 20px;margin: 0px; background-color: darkgrey; border: none;letter-spacing: 2px"
                                    data-style="expand-right">
                                    <span class="ladda-label">@lang('Clear')</span>
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button id="delete-selection"
                                    class="btn  btn-primary ladda-button width-100 text-bold  create-budget-request"
                                    style="padding: 15px 20px;margin: 0px; background-color: var(--cikal-red); border: none;letter-spacing: 2px"
                                    data-style="expand-right">
                                    <span class="ladda-label">@lang('Delete')</span>
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button id="submit-selection"
                                    class="btn  btn-primary ladda-button width-100 text-bold create-budget-request"
                                    style="padding: 15px 20px;margin: 0px;letter-spacing: 2px;" data-style="expand-right">
                                    <span class="ladda-label">@lang('Create')</span>
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button id="add-selection"
                                    class="btn btn-primary ladda-button width-100 text-bold create-budget-request"
                                    style="padding: 15px 20px;margin: 0px; background-color: var(--cikal-blue); border: none; letter-spacing: 2px"
                                    data-style="expand-right">
                                    <span class="ladda-label">@lang('Add')</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- ! Action Buttons --->

                    <!-- Request List --->
                    <div class="card-box-body" style="padding-top: 0px;">
                        <div class="row">
                            <div class="row col-md-12" style="margin-top:60px">
                                <div class="col-md-12">
                                    <table class="table width-100 dataTables_wrapper form-inline dt-bootstrap no-footer"
                                        id="data-table-budget-request">
                                        <thead>
                                            <tr>
                                                <th>Acc Code</th>
                                                <th>Chart of account name</th>
                                                <th>Description</th>
                                                <th>Acc Code</th>
                                                <th>Budget COA name</th>
                                                <th>Budget COA Detail</th>
                                                <th>Request COA for</th>
                                                <th>Request COA Detail for</th>
                                                <th>Year</th>
                                                <th>Month</th>
                                                <th>Category</th>
                                                {{-- <th>Expense type</th> --}}
                                                <th>Budget type</th>
                                                <th>Desc</th>
                                                <th>Note</th>
                                                <th>Qty</th>
                                                <th>Amount</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody id="budget-request-list">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ! Request List --->
                </div>
            </div>
        </div>
    </section>
@endsection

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

        .budgeting_header_form {
            background: transparent;
            display: block;
            border-radius: 0;
        }

        .form-title {
            margin: 0 !important;
            margin-top: 12px !important;
            text-align: center;
            font-weight: 700;
            font-size: 18px;
        }

        .select2-selection--multiple .select2-search--inline .select2-search__field {
            min-height: 24px;
            padding-left: 0.7rem;
            padding-right: 0.7rem;
        }
    </style>
@endsection

@section('javascript')
    <script src="{{ asset('js/app.js?v=' . $asset_v) }}"></script>
    <script src="{{ Module::asset('budgeting:js/app.js') . '?version=' . config('budgeting.module_version') }}"></script>
    <script type='text/javascript'>
        const currentYear = new Date().getFullYear();
        const currentMonth = new Date().getMonth();

        let dataTable = [];
        let monthsArray = [];
        let period = [];
        let listPeriods = [];
        let groupedData = [];
        let selections = [];
        let groupColumn = [1, 2];

        let table = $('#data-table-budget-request').DataTable({
            data: dataTable,
            scrollCollapse: true,
            scrollX: true,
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
                // {
                //     data: 'expense_name',
                //     orderable: false,
                // },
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
                    data: 'note',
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
                let api = this.api();
                let rows = api
                    .rows({
                        page: 'current'
                    })
                    .nodes();

                let last = null;
                let tbodyData = this.api().data();

                api.columns(groupColumn, {
                    page: 'current',
                }).every(function(groupIndex) {
                    this.data().each(function(group, i) {
                        if (last !== group) {
                            if (groupIndex == groupColumn[groupColumn.length - 1]) {
                                let total = tbodyData.reduce(function(s, a) {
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
                                        '<td>' +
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

        function initBusinessEntitySelect2() {
            $('#business_entities_id').select2({
                width: '100%',
                placeholder: "{{ __('business.business_entities') }}",
                allowClear: true,
                ajax: {
                    url: "/accounting/business-entity-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            size: 15,
                        };
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
                            return {
                                id: item.id,
                                text: item.label
                            };
                        });

                        return {
                            results: results,
                            pagination: {
                                more: (res.data.current_page < res.data.last_page)
                            }
                        };
                    }
                }
            });
        }

        function initBusinessSiteSelect2() {
            const entityId = $('#business_entities_id').val();

            if (entityId) {
                $('#business_sites_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_locations') }}",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/business-site-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                business_location_id: entityId
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            return {
                                results: results,
                                pagination: {
                                    more: (res.data.current_page < res.data.last_page)
                                }
                            };
                        }
                    }
                });
            } else {
                $('#business_sites_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_locations') }}",
                });
                $('#business_sites_id').val(null).trigger('change');
            }
        }

        function initSingleBusinessUnitSelect2() {
            const entityId = $('#business_entities_id').val();
            const siteId = $('#business_sites_id').val();

            if (entityId && siteId) {
                $('#business_units_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
                    allowClear: true,
                    ajax: {
                        url: "/budget/get-business-units-by-budget-plans",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                business_entities_id: entityId,
                                business_sites_id: siteId
                            };
                        },
                        processResults: function(res) {
                            // Mengubah data dari budget_details menjadi format select2
                            const results = (res.data || []).map(function(item) {
                                return {
                                    id: item.business_units_id,
                                    text: item.unit_name // Nama unit dari relasi
                                };
                            });

                            return {
                                results: results,
                                pagination: {
                                    more: (res.current_page < res.last_page)
                                }
                            };
                        }
                    }
                });
            } else {
                $('#business_units_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
                });
                $('#business_units_id').val(null).trigger('change');
            }
        }

        function initSplitBusinessUnitSelect2() {
            const entityId = $('#business_entities_id').val();
            const siteId = $('#business_sites_id').val();

            if (entityId && siteId) {
                $('#split_units').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
                    multiple: true,
                    ajax: {
                        url: "/budget/get-business-units-by-budget-plans", // Endpoint yang sama dengan single unit
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                business_entities_id: entityId,
                                business_sites_id: siteId
                            };
                        },
                        processResults: function(res) {
                            // Format data untuk multiple select
                            const results = (res.data || []).map(function(item) {
                                return {
                                    id: item.business_units_id,
                                    text: item.unit_name
                                };
                            });

                            return {
                                results: results,
                                pagination: {
                                    more: (res.current_page < res.last_page)
                                }
                            };
                        }
                    }
                });
            } else {
                $('#split_units').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
                    multiple: true
                });
                $('#split_units').val(null).trigger('change');
            }
        }

        function initChartOfAccountSelect2() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();
            const financialYear = $('#financial_year').val();

            if (businessEntityId && businessSiteId && departmentId && financialYear) {
                $('select#coa').select2({
                    placeholder: "{{ __('Charts Of Accounts') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/budget/get-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
                                financial_year: financialYear,
                                type: 'budget_request'
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            return {
                                results: results,
                                pagination: {
                                    more: (res.data.current_page < res.data.last_page)
                                }
                            };
                        }
                    },
                });
            } else {
                $('select#coa').select2({
                    width: '100%',
                    placeholder: "{{ __('Charts Of Accounts') }}",
                });
                $('select#coa').val(null).trigger('change');
            }
        }

        function initSubChartOfAccountSelect2() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();
            const coaId = $('#coa').val();
            const financialYear = $('#financial_year').val();

            if (businessEntityId && businessSiteId && coaId && departmentId && financialYear) {
                $('select#coa_sub').select2({
                    placeholder: "{{ __('Sub COA') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/budget/get-sub-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                chart_of_account_id: coaId,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
                                type: 'budget_request',
                                financial_year: financialYear
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            return {
                                results: results,
                                pagination: {
                                    more: (res.data.current_page < res.data.last_page)
                                }
                            };
                        }
                    },
                });
            } else {
                $('select#coa_sub').select2({
                    width: '100%',
                    placeholder: "{{ __('Sub COA') }}",
                });
                $('select#coa_sub').val(null).trigger('change');
            }
        }

        function initUnplanChartOfAccountSelect2() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();
            const financialYear = $('#financial_year').val();

            if (businessEntityId && businessSiteId && departmentId) {
                $('select#request_coa').select2({
                    placeholder: "{{ __('Charts Of Accounts') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/budget/get-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
                                financial_year: financialYear,
                                type: 'budget_request'
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            return {
                                results: results,
                                pagination: {
                                    more: (res.data.current_page < res.data.last_page)
                                }
                            };
                        }
                    },
                });
            } else {
                $('select#request_coa').select2({
                    width: '100%',
                    placeholder: "{{ __('Charts Of Accounts') }}",
                });
                $('select#request_coa').val(null).trigger('change');
            }
        }

        function initUnplanSubChartOfAccountSelect2() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();
            const coaId = $('#request_coa').val();

            if (businessEntityId && businessSiteId && coaId && departmentId) {
                $('select#request_coa_sub').select2({
                    placeholder: "{{ __('Sub COA') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/budget/get-sub-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                chart_of_account_id: coaId,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            return {
                                results: results,
                                pagination: {
                                    more: (res.data.current_page < res.data.last_page)
                                }
                            };
                        }
                    },
                });
            } else {
                $('select#request_coa_sub').select2({
                    width: '100%',
                    placeholder: "{{ __('Sub COA') }}",
                });
                $('select#request_coa_sub').val(null).trigger('change');
            }
        }

        function getDefaultSubCoaOption() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();
            const coaId = $('#coa').val();
            const financialYear = $('#financial_year').val();

            if (coaId) {
                $.ajax({
                    method: 'GET',
                    url: '/budget/get-coa-default-sub-option',
                    dataType: 'json',
                    data: {
                        chart_of_account_id: coaId,
                        business_entities_id: businessEntityId,
                        business_sites_id: businessSiteId,
                        department_id: departmentId,
                        type: 'budget_request',
                        financial_year: financialYear,
                    },
                }).then(function(res) {
                    const coaSub = res.data;
                    if (coaSub) {
                        const option = new Option(coaSub.label, coaSub.id, true, true);
                        $('#coa_sub').append(option).trigger('change');
                    }
                });
            }
        }

        function getDefaultUnplanSubCoaOption() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();
            const coaId = $('#request_coa').val();

            if (coaId) {
                $.ajax({
                    method: 'GET',
                    url: '/budget/get-coa-default-sub-option',
                    dataType: 'json',
                    data: {
                        chart_of_account_id: coaId,
                        business_entities_id: businessEntityId,
                        business_sites_id: businessSiteId,
                        department_id: departmentId,
                    },
                }).then(function(res) {
                    const coaSub = res.data;
                    if (coaSub) {
                        const option = new Option(coaSub.label, coaSub.id, true, true);
                        $('#request_coa_sub').append(option).trigger('change');
                    }
                });
            }
        }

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
            // $('#expense_id').val();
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
                                    <td> Note </td>
                                    <td> Total </td>
                                </tr>
                            </thead>
                            <tbody>`;

                    let splitData = data['split_units'] ?? [];
                    splitData.forEach(function(d) {
                        console.log(d);
                        tableSplit = tableSplit + '<tr>';

                        tableSplit = tableSplit + '<td>' + (d.unit_name ?? '-') +
                            '</td>';

                        tableSplit = tableSplit + '<td>' + (d.coa_name ?? '-') +
                            '</td>';

                        tableSplit = tableSplit + '<td>' + (d.coa_sub_name ?? '-') +
                            '</td>';

                        tableSplit = tableSplit + '<td>' + (d.quantity ?? '-') +
                            '</td>';

                        tableSplit = tableSplit + '<td>' + (d.amount ?? '-') +
                            '</td>';

                        tableSplit = tableSplit + '<td>' + (d.desc ?? '-') + '</td>';
                        tableSplit = tableSplit + '<td>' + (d.note ?? '-') + '</td>';
                        tableSplit = tableSplit + '<td>' + (formatCurrency(
                            d.quantity * cleanValue(d.amount).toString()
                        ) ?? '-') + '</td>';

                        tableSplit = tableSplit + '</tr>';
                    });

                    tableSplit = tableSplit + `</tbody></table>`;

                    this.child('<dl>  ' + tableSplit + '</dl>').show();
                }
            });
        }

        function reloadTableAjax(data) {
            if (data) {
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
            let invoiceNumber = $('#invoice_number').val();
            let invoiceDate = $('#invoice_date').val();
            let employeeName = $('#employee_name').val();

            let year = $('#financial_year').val();
            let month = $('#financial_month').val();
            let coa_name = $('.request-item #coa option:selected').text();
            let site_name = $('.budgeting_header_form #business_sites_id  option:selected').text();

            let unit_name = $('.request-item #business_units_id  option:selected').text();
            let unit_from_name = $('#invoice_type').val() === '1' ?
                $('.request-item #business_units_from_id  option:selected').text() :
                null;

            let coa_sub_name = $('.request-item #coa_sub option:selected').text();
            let category_name = $('.budgeting_header_form #category_id  option:selected').text();
            let expense_name = $('.request-item #expense_id  option:selected').text();
            let budget_type_name = $('.budgeting_header_form #budget_type  option:selected').text();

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
                    values['business_units_id'] = value;
                } else if (this.name == 'business_sites_id') {
                    value = checkEmptyString(value, null);
                    values['site_name'] = value ? text : null;
                } else if (this.name == 'coa_sub') {
                    value = checkEmptyString(value, null);
                    values['coa_sub_name'] = value ? text : null;
                    values['request_coa_sub_name'] = null;
                    values['request_coa_sub'] = null;
                } else if (this.name == 'coa') {
                    value = $('#coa').val();
                    value = checkEmptyString(value, null);
                    coa_name = coa_name ? coa_name.match(/[a-zA-Z\s]+\(\d{2}-\d{2}-\d{2}-\d{2}\)/)[0] : null;
                    const gl_code = coa_name ? coa_name.match(/\(\d{2}-\d{2}-\d{2}-\d{2}\)/)[0].slice(1, -1) : null;
                    values['coa_name'] = coa_name;
                    values['gl_code'] = gl_code;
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

            $('.request-item .unplan-form .form-control').each(function() {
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
                    values['request_coa_gl_code'] = gl_code ?? values['request_coa_gl_code'];
                } else if (this.name == 'request_coa_sub') {
                    value = checkEmptyString(value, null);
                    values['request_coa_sub_name'] = value ? text : values['request_coa_sub_name'];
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

            if (values['budget_type'] === '2') {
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
                        value = $('#invoice_type').val() === '1' ?
                            checkEmptyString(value, null) :
                            null;

                        values['unit_from_name'] = value ?
                            values['unit_from_name'] :
                            null;
                    } else if (this.name === 'amount') {
                        value = Number(cleanValue(value));
                    }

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

        function calculateShareRatePercentage(percentages, amount) {
            if (!Array.isArray(percentages) || typeof amount !== 'number') {
                throw new TypeError('Invalid argument types');
            }

            let percentAccumulate = percentages.reduce((acc, item) => acc + item.percent, 0);
            percentAccumulate = percentAccumulate ?? 100;

            const adjustment = percentAccumulate === 0 ? 0 : (100 / percentAccumulate);
            let shareAll = 0;
            let shareEach = [];

            percentages.forEach((item) => {
                const normalizedPercentage = item.percent * adjustment;
                const shareReal = normalizedPercentage === 0 ? 0 : (normalizedPercentage / 100) * amount;

                shareEach.push({
                    unit: item.unit,
                    percent: Math.round(shareReal),
                    // percent: shareRealRound.toFixed(2),
                    normalizedPercentage: normalizedPercentage.toFixed(2).concat('%'),
                });

                shareAll += shareReal;
            });

            return shareEach;
        }

        /* function getExpenseBudget(payload) {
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

                        const selectElement = document.querySelector('select[name="expense_id"]');
                        selectElement.appendChild(option);
                        selectElement.value = result.id;

                        $('#expense_id').trigger('change');
                    }
                }
            });
        } */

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
                dataType: 'json',
                data: payload,
                success: function(result) {
                    const amountFormated = formatCurrency(Math.ceil(result.amount));
                    $('#amount:not([data-id])').val(amountFormated);
                    $('#quantity:not([data-id])').val(result.quantity);
                    $('#desc:not([data-id])').val(result.note);
                    getSplitUnitList(null, result.amount);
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
            let data = {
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
            let data = {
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

        /* function getSites() {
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
        } */

        function getSplitUnitList(unitId = null, amount = null) {
            let url = '/business-units/get-split-units';

            const coaId = $('#coa').val();
            const coaSubId = $('#coa_sub').val();
            const financialMonth = $('#financial_month').val();
            const financialYear = $('#financial_year').val();
            const entitiesId = $('#business_entities_id').val();
            const sitesId = $('#business_sites_id').val();
            const unitsId = unitId ?? $('#business_units_id').val();
            const splitUnits = $('#split_units').val();

            if (!!entitiesId && !!sitesId && !!financialYear && !!coaId && splitUnits.length) {
                $('#split_business_units_checkbox').show();
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    data: {
                        entities_id: entitiesId,
                        sites_id: sitesId,
                        units_id: unitsId,
                        financial_year: financialYear,
                        financial_month: financialMonth, // Optional
                        coa_id: coaId,
                        coa_sub_id: coaSubId, // Optional
                        form_type: '_checkbox',
                    },
                    success: function(result) {
                        $('#split_business_units_checkbox').html(result);

                        const selectedUnitIds = $('#split_units').val();
                        const amountHeader = cleanValue($('.form-amount-header').val());

                        let unitShare = [];
                        let allAmount = 0;

                        $('#units-container .split-units').each(function() {
                            const unitDiv = $(this);
                            const unitId = unitDiv.data('id');
                            const isUnitSelected = selectedUnitIds.some((selectedUnitId) => {
                                return Number(selectedUnitId) === Number(unitId);
                            });

                            if (isUnitSelected) {
                                $(this).show();

                                const qtyInputEl = unitDiv.find(
                                    `.form-quantity[data-unit-id="${unitId}"]`);
                                qtyInputEl.val($('#quantity').val());

                                const descInputEl = unitDiv.find('textarea[name="budget-desc"]');
                                descInputEl.val($('#desc').val());

                                // If the invoice type is split by amount, then divide the amount by the number of units
                                if ($('#invoice_type').val() == '2') {
                                    const eachAmount = Math.round(amountHeader / selectedUnitIds
                                        .length);
                                    const formattedAmount = formatCurrency(eachAmount.toString());
                                    const amountInputEl = unitDiv.find(
                                        `.form-amount[data-unit-id="${unitId}"]`);

                                    // Set the divided amount
                                    amountInputEl.val(formattedAmount);

                                    // Add the total amount
                                    allAmount += eachAmount;

                                    unitDiv.find('.share_rate_el').hide();
                                    unitDiv.find('.share_rate_dynamic').hide();
                                } else if ($('#invoice_type').val() == '3') {
                                    // If the invoice type is split by percent, store the unit share rate to calculate
                                    const shareRateInputEl = unitDiv.find(
                                        `.form-share_rate[data-unit-id="${unitId}"]`);

                                    const shareRateInputDynamic = unitDiv.find(
                                        `.form-share_rate_dynamic[data-unit-id="${unitId}"]`
                                    );

                                    unitShare.push({
                                        unit: unitId,
                                        percent: parseFloat(shareRateInputEl.val())
                                    });

                                    console.log(unitDiv.find('.share_rate_el'));
                                    unitDiv.find('.share_rate_el').show();
                                    unitDiv.find('.share_rate_dynamic').show();
                                }
                            } else {
                                $(this).hide();
                            }
                        });

                        if (
                            $('#invoice_type').val() == '3' &&
                            unitShare.length == selectedUnitIds.length
                        ) {
                            const unitShareCalculate = calculateShareRatePercentage(
                                unitShare,
                                parseFloat(amountHeader)
                            );

                            unitShareCalculate.forEach((item) => {
                                $(`.form-amount[data-unit-id="${item.unit}"]`)
                                    .val(formatCurrency(item.percent.toString()));

                                allAmount += item.percent;

                                $(`.form-share_rate_dynamic[data-unit-id="${item.unit}"]`)
                                    .val(item.normalizedPercentage);
                            });
                        }

                        $('#total_amount_split').text(formatCurrency(allAmount));
                        if (allAmount !== parseInt(amountHeader)) {
                            $('#total_amount_split').css('color', 'red');
                        } else {
                            $('#total_amount_split').css('color', 'black');
                        }

                        if (selectedUnitIds.length) {
                            $('#split-bill-header').show();
                        } else {
                            $('#split-bill-header').hide();
                        }

                        setTimeout(function() {
                            $('.split-units').each(function(indexDiv, div) {
                                $(div).find('.is_unplan')
                                    .each(function(index, el) {
                                        $(el).on('change', function(event) {
                                            getSplitRequestCoa($(this).data('id'));
                                            $(div).find('.unplan-form').toggle();
                                        });
                                    });

                                $(div).find('#coa')
                                    .on('change', function() {
                                        getSplitCoaSubs($(this).data('id'));
                                    });

                                $(div).find('#request_coa')
                                    .on('change', function() {
                                        getSplitRequestCoaSubs($(this).data('id'));
                                    });
                            });

                            $('#invoice_type').on('change', function() {
                                const selectedInvoiceType = $(this).val();
                                setTimeout(function() {
                                    $('.form-amount').each(function(i, sel) {
                                        if (selectedInvoiceType == '3') {
                                            $(sel).prop('disabled', true);
                                        } else {
                                            $(sel).prop('disabled', false);
                                        }
                                    });

                                    $('#share_rate').each(function(i, sel) {
                                        selectedInvoiceType == '3' ?
                                            $(sel).show() :
                                            $(sel).hide();
                                    });
                                }, 500);
                            });
                        }, 500);
                    },
                });
            } else {
                $('#split_business_units_checkbox').hide();
            }
        }

        /* function getExpenseByCategory() {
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
        } */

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

        function formatNumber(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
            }).format(number);
        }

        function cleanValue(formattedValue) {
            if (typeof formattedValue !== 'string') return formattedValue;
            let cleanedString = formattedValue.replace(/[Rp.\s]/g, '');
            return cleanedString;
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
            let normalizedValue = localizedValue.replace(/\./g, '').replace(',', '.');
            // Convert to number
            let number = parseFloat(normalizedValue);

            if (isNaN(number)) return localizedValue;
            number = Math.ceil(number * 100) / 100;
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
            const cell = document.createElement('td');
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

                return result;
            }, []);

            return groupedData;
        }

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

        function toggleSplitOrSingleUnitSelect2() {
            const invoiceType = $('#invoice_type').val();
            const entityId = $('#business_entities_id').val();
            const siteId = $('#business_sites_id').val();

            if (invoiceType == '1' || invoiceType == '') {
                // Mode Single Unit
                $('#business-units-col').show();
                $('#split-business-units-col').hide();

                $('#split_units').val('');
                $('#split_units').empty();
                $('#split_units').prop('disabled', true);

                $('#business_units_id').prop('disabled', false);
                if (entityId && siteId) {
                    initSingleBusinessUnitSelect2();
                }

                $('#split_business_units_checkbox').closest('.qlok-form').hide();
                $('#split_business_units_checkbox').html('');
            } else {
                // Mode Split Units
                $('#business-units-col').hide();
                $('#split-business-units-col').show();

                $('#business_units_id').val('').trigger('change');
                $('#business_units_id').empty();
                $('#business_units_id').prop('disabled', true);

                $('#split_units').prop('disabled', false);
                if (entityId && siteId) {
                    initSplitBusinessUnitSelect2(); // Akan mengambil data dari budget_details
                    $('#split_business_units_checkbox').closest('.qlok-form').show();
                    getSplitUnitList();
                }
            }
        }

        function validateAmount() {
            // Ambil nilai dan bersihkan dari format currency
            let totalAmount = $('.form-amount-header').val();
            let maxAmount = $('#max-amount').val();

            // Parse ke numeric dengan menghilangkan format currency
            totalAmount = parseFloat(cleanValueForMaxAmount(totalAmount)) || 0;
            maxAmount = parseFloat(cleanValueForMaxAmount(maxAmount)) || 0;

            console.log('Total Amount:', totalAmount); // Debug
            console.log('Max Amount:', maxAmount); // Debug

            if (totalAmount > maxAmount) {
                $('.form-amount-header').css('border-color', 'red');

                if (!$('.amount-error-message').length) {
                    $('.form-amount-header').after(
                        `<small class="amount-error-message text-danger">
                    Amount tidak boleh melebihi Max Amount (${formatCurrency(maxAmount)})
                </small>`
                    );
                }

                $('#add-selection').prop('disabled', true);
                toastr.error(`Amount melebihi batas maksimum (${formatCurrency(maxAmount)})`);
                return false;
            } else {
                $('.form-amount-header').css('border-color', '');
                $('.amount-error-message').remove();
                $('#add-selection').prop('disabled', false);
                return true;
            }
        }

        function getMaxAmount() {
            const businessEntityId = $('#business_entities_id').val();
            const businessSiteId = $('#business_sites_id').val();
            const businessUnitId = $('#business_units_id').val();

            if (businessEntityId && businessSiteId) {
                $.ajax({
                    method: 'GET',
                    url: '/budget/get-max-amount',
                    dataType: 'json',
                    data: {
                        business_entities_id: businessEntityId,
                        business_sites_id: businessSiteId,
                        business_units_id: businessUnitId || null
                    },
                    success: function(response) {
                        if (response.success) {
                            const formattedAmount = formatCurrency(response.total_amount);
                            $('#max-amount').val(formattedAmount);
                            // Revalidate amount setelah max amount update
                            validateAmount();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching max amount:', error);
                        $('#max-amount').val('');
                    }
                });
            } else {
                $('#max-amount').val('');
            }
        }

        function cleanValueForMaxAmount(value) {
            if (!value) return '0';

            return value.toString()
                .replace(/[^\d.-]/g, '')  // Hapus semua kecuali digit, titik, dan minus
                .replace(/\./g, '')       // Hapus titik sebagai pemisah ribuan
                .replace(/,/g, '.');      // Ganti koma dengan titik untuk desimal
        }

        $(function() {
            let currentSplitUnitsValue = $('#split_units').val();

            initBusinessEntitySelect2();
            initBusinessSiteSelect2();

            $('#invoice_date').datepicker({
                uiLibrary: 'bootstrap4',
                format: 'yyyy-mm-dd', // Set the date format to show month and year
                // startView: 'months', // Set the starting view to months
                // minViewMode: 'months', // Set the minimum view to months
                autoclose: true,
                todayBtn: 'linked',
            });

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

            $('#business_entities_id').on('change', function() {
                // Reset dan inisialisasi ulang business_sites_id
                $('#business_sites_id').val(null).trigger('change');
                $('#business_sites_id').empty();
                initBusinessSiteSelect2();

                // Reset business_units_id karena entity berubah
                $('#business_units_id').val(null).trigger('change');
                $('#business_units_id').empty();
            });

            $('#business_sites_id').on('change', function() {
                $('#coa').val(null).trigger('change');
                $('#coa').empty();
                initChartOfAccountSelect2();

                $('#request_coa').val(null).trigger('change');
                $('#request_coa').empty();
                initUnplanChartOfAccountSelect2();

                // Reset dan inisialisasi ulang berdasarkan tipe invoice
                if ($('#invoice_type').val() == '2' || $('#invoice_type').val() == '3') {
                    $('#split_units').val(null).trigger('change');
                    $('#split_units').empty();
                    initSplitBusinessUnitSelect2(); // Akan mengambil data dari budget_details
                } else {
                    $('#business_units_id').val(null).trigger('change');
                    $('#business_units_id').empty();
                    initSingleBusinessUnitSelect2();
                }
            });

            $('#category_id').on('change', function() {
                $('#coa').val(null).trigger('change');
                $('#coa').empty();
                initChartOfAccountSelect2();

                $('#request_coa').val(null).trigger('change');
                $('#request_coa').empty();
                initUnplanChartOfAccountSelect2();

                // getExpenseByCategory();
            });

            $('.input-icheck').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue'
            });

            $('#budget_type').on('change', function() {
                let selectedValue = $(this).val();
                if (selectedValue === '2') {
                    $('#vendor').addClass('hidden');
                    $('#employee').removeClass('hidden');
                } else {
                    $('#employee').addClass('hidden');
                    $('#vendor').removeClass('hidden');
                }
            });

            $('#invoice_type').on('change', function() {
                const selectedInvoiceType = $(this).val();

                // Toggle the units input type
                toggleSplitOrSingleUnitSelect2();

                // Toggle split or single unit list
                if (selectedInvoiceType == '2' || selectedInvoiceType == '3') {
                    $('#split_business_units_checkbox').closest('.qlok-form').show();
                    getSplitUnitList();
                } else {
                    $('#split_business_units_checkbox').closest('.qlok-form').hide();
                    $('#split_business_units_checkbox').html('');
                }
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

                // Reset & refresh sub chart of accounts options
                $('#coa_sub').val(null).trigger('change');
                $('#coa_sub').empty();
                initSubChartOfAccountSelect2();
                getDefaultSubCoaOption();

                // Set the expense category from the selected coa
                // getExpenseBudget(payload);

                // Reset & refresh split business units options
                toggleSplitOrSingleUnitSelect2();

                // If the invoice type is split by amount or split by percentage, then refresh the split unit list
                if ($('#invoice_type').val() == '2' || $('#invoice_type').val() == '3') {
                    getSplitUnitList();
                }
            });

            $('#request_coa').on('change', function() {
                // Reset & refresh sub chart of accounts options for unplan request
                $('#request_coa_sub').val(null).trigger('change');
                $('#request_coa_sub').empty();
                initUnplanSubChartOfAccountSelect2();
                getDefaultUnplanSubCoaOption();
            });

            $('#coa_sub').on('change', function() {
                // If the invoice type is split by amount or split by percentage
                // Refresh the split unit list to update the sub coa
                if ($('#invoice_type').val() == '2' || $('#invoice_type').val() == '3') {
                    getSplitUnitList();
                }
            });

            $('#split_units').on('change', function() {
                const amountHeader = cleanValue($('.form-amount-header').val());

                if (!amountHeader) {
                    swal({
                        title: `Budget Request`,
                        text: 'please fill amount first',
                        icon: 'warning',
                        dangerMode: true,
                    });

                    // Kembalikan ke nilai sebelumnya
                    $(this).val(currentSplitUnitsValue).trigger('change.select2');
                    return;
                }

                // Update split unit list dengan data yang baru dipilih
                getSplitUnitList();
                currentSplitUnitsValue = $(this).val();
            });

            $('#financial_month').on('change', function() {
                $('#coa').val(null).trigger('change');
                $('#coa').empty();
                initChartOfAccountSelect2();
            });

            $('#financial_year').on('change', function() {
                $('#coa').val(null).trigger('change');
                $('#coa').empty();
                initChartOfAccountSelect2();
            });

            $('#is_unplan').on('ifChecked', function(event) {
                $('.unplan-form').show();
            });

            $('#is_unplan').on('ifUnchecked', function(event) {
                $('.unplan-form').hide();

                $('#request_coa').val(null).trigger('change');
                $('#request_coa').empty();
            });

            $('#amount').on('change', function() {
                // If the invoice type is split by amount or split by percentage, then update the amount of each unit
                if ($('#invoice_type').val() == '2' || $('#invoice_type').val() == '3') {
                    // Refresh the entire list to update the calculation
                    getSplitUnitList();
                }
            });

            $('#quantity').on('change', function() {
                // If the invoice type is split by amount or split by percentage, then update the quantity of each unit
                if ($('#invoice_type').val() == '2' || $('#invoice_type').val() == '3') {
                    // Refresh the entire list to update the calculation
                    getSplitUnitList();
                }
            });

            $('#desc').on('change', function() {
                // If the invoice type is split by amount or split by percentage, then update the description of each unit
                if ($('#invoice_type').val() == '2' || $('#invoice_type').val() == '3') {
                    // Since it's a simple textarea, we don't need to update the entire list
                    $('#units-container .split-units').each(function() {
                        $(this).find('textarea[name="budget-desc"]').val($('#desc').val());
                    });
                }
            });

            $('#show_all_entities').on('change', function() {
                $('#business_entities_id').prop('disabled', $(this).is(':checked'));
            });

            $('#show_all_sites').on('change', function() {
                $('#business_sites_id').prop('disabled', $(this).is(':checked'));
            });

            $('#show_all_units').on('change', function() {
                $('#business_units_id').prop('disabled', $(this).is(':checked'));
            });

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

            $('.create-budget-request').on('click', function(e) {
                const id = this.id;
                e.preventDefault();

                if (id == 'add-selection') {

                    if (!validateAmount()) {
                        e.preventDefault();
                        return false;
                    }

                    let data = getAllInput();
                    let splitData = $('#invoice_type').val() === '1' ? [] : getAllSplitInput(data);

                    const amountValue = parseFloat(cleanValue($('.form-amount-header').val()));
                    const allInputFilled = amountValue && data.budget_type &&
                        data.business_entities_id && data.business_sites_id &&
                        data.category_id && data.coa &&
                        // data.expense_id &&
                        data.payment_type && data.payment_type2 && data.vendor_id &&
                        data.employee_id && data.quantity && data.invoice_type;

                    if (!allInputFilled) {
                        if (!data.business_entities_id) {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill business entities column',
                                icon: 'warning',
                                dangerMode: true,
                            });
                            return false;
                        }

                        if (!data.business_sites_id) {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill business sites column',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return false;
                        }

                        if (!data.budget_type) {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill budget type column',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return false;
                        }

                        if (!data.payment_type) {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill due of payment column',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return false;
                        }

                        if (!data.payment_type2) {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill payment type column',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return false;
                        }

                        if (!data.vendor_id && $('#budget_type').val() !== '2') {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill vendor column',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return false;
                        }

                        if (!data.employee_id && $('#budget_type').val() === '2') {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill employee column',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return false;
                        }

                        if (!amountValue) {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill the amount column',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return false;
                        }

                        /* if (!data.expense_id) {
                            swal({
                                title: `Budget Request`,
                                text: 'please fill expense category column',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return false;
                        } */

                        if (!data.coa) {
                            swal({
                                title: `Budget Request`,
                                text: 'please select the chart of account',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return false;
                        }

                        if (!data.invoice_type) {
                            swal({
                                title: `Budget request`,
                                text: 'please select the payment scheme',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return;
                        }
                    }

                    if (data['invoice_type'] !== '1') {
                        if (splitData.length <= 0) {
                            swal({
                                title: `Budget request`,
                                text: 'Split bill cannot be empty',
                                icon: 'warning',
                                dangerMode: true,
                            });

                            return;
                        }
                    }

                    let isSplitCompleted = true,
                        amountSplit = 0;

                    splitData.forEach((item) => {
                        if (!item.amount || !item.coa ||
                            !item.business_units_id || !item.quantity) {
                            isSplitCompleted = false;
                        }

                        amountSplit += parseInt(cleanValue(item.amount));
                    });

                    if (!isSplitCompleted) {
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
                        if (amountValue !== amountSplit) {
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
                } else if (id == 'delete-selection') {
                    dataTable = removeDataTableBySelections();
                    reloadTable();
                } else if (id == 'submit-selection') {
                    if (!dataTable.length) {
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
                                toastr.success(result.msg);
                                setTimeout(() => {
                                    window.location.href =
                                        '/budget/create-budget-request';
                                }, 500);
                            } else {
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

            toggleSplitOrSingleUnitSelect2();
        });

        $(document).ready(function() {

            $('.form-amount-header').on('input blur', function() {
                validateAmount();
            });

            getMaxAmount();

            // Panggil ulang saat business entity berubah
            $('#business_entities_id').on('change', function() {
                getMaxAmount();
            });

            // Panggil ulang saat business site berubah
            $('#business_sites_id').on('change', function() {
                getMaxAmount();
            });

            // Panggil ulang saat business unit berubah
            $('#business_units_id').on('change', function() {
                getMaxAmount();
            });
        });
    </script>
@endsection
