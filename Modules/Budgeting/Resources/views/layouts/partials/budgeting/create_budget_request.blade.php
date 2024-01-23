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
                    <div class="row col-md-12">
                        <div class="budgeting_header_form">

                            <div class="row col-md-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('business_entities_id', __('business.business_entities') . ':') !!}
                                            {!! Form::select('business_entities_id', $businessEntities, null, [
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
                                            {!! Form::mylabel('business_sites_id', __('business.business_locations') . ':') !!}
                                            {!! Form::select('business_sites_id', $businessSites, null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('business.business_locations'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('business_units_from_id', __('business.business_units') . ':') !!}
                                            {!! Form::select('business_units_from_id', $businessSites, null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('business.business_units'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row col-md-12">
                                <div class="col-md-4">

                                    <!--
                                                [
                                                        'vendor_payment' => 'Vendor Payment',
                                                        'advance' => 'Advance',
                                                        'reimbursement' => 'Reimbursement',
                                                        'runds_receipt' => 'Funds Receipt',
                                                        'lpj' => 'LPJ',
                                                        ]
                                                -->
                                    <div class="form-group">
                                        {!! Form::mylabel('budget_type', __('Budget Type') . ':') !!}
                                        <div>
                                            {!! Form::select(
                                                'budget_type',
                                                [
                                                    'vendor_payment' => 'Vendor Payment',
                                                    'reimbursement' => 'Reimbursement',
                                                    'runds_receipt' => 'Funds Receipt',
                                                    'lpj' => 'LPJ',
                                                ],
                                                null,
                                                ['class' => 'form-control select2', 'required', 'style' => 'width: 100%;', 'placeholder' => __('Budget type')],
                                            ) !!}
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::mylabel('payment_type', __('Payment Type') . ':') !!}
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
                            </div>

                        </div>

                        <hr>

                        <div class="budgeting_table_form">
                            <div class="row col-md-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('business_units_id', __('business.business_units') . ':') !!}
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
                                            {!! Form::mylabel('category_id', __('Department') . ':') !!}
                                            {!! Form::select('category_id', $categories, null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('Department'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="form-group">
                                            {!! Form::mylabel('expense_id', __('expense.expense_category') . ':') !!}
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


                            <div class="row col-md-12">


                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::mylabel('coa', __('Charts Of Accounts') . ':') !!}
                                        <div>
                                            {!! Form::select('coa', $coa, null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width: 100%;',
                                                'required',
                                                'placeholder' => __('Charts Of Accounts'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::mylabel('coa_sub', __('Sub coa') . ':') !!}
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
                            {{-- <hr> --}}
                            <div class="row col-md-12">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('amount', __('Amount') . ':') !!}
                                            {!! Form::number('amount', '', [
                                                'class' => 'form-control',
                                                'style' => 'width: 100%;',
                                                'required',
                                                'placeholder' => __('Amount'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::mylabel('quantity', __('Quantity') . ':') !!}
                                        {!! Form::text('quantity', null, ['class' => 'form-control', 'required', 'placeholder' => __('Quantity')]) !!}

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <!-- Invoice Type -->

                                    <div class="form-group">
                                        {!! Form::mylabel('invoice_type', __('Invoice Type') . ':') !!}
                                        <div>
                                            {!! Form::select(
                                                'invoice_type',
                                                [
                                                    'all' => 'All',
                                                    'split' => 'Split Bill',
                                                ],
                                                null,
                                                ['class' => 'form-control select2', 'style' => 'width: 100%;', 'required', 'placeholder' => __('Invoice Type')],
                                            ) !!}
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="row col-md-12">

                                <div class="form-group">
                                    <div class="qlok-form" id="split_business_units_checkbox" hidden>
                                        @foreach ($businessUnits as $key => $businessUnit)
                                            <div class="checkbox">
                                                <label>
                                                    {!! Form::checkbox(name: 'split_business_units[]', value: $key, options: ['class' => 'input-icheck']) !!} {{ $businessUnit }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            </div>

                            <div class="row col-md-12">
                                <div class="form-group">
                                    {!! Form::mylabel('desc', __('Description') . ':') !!}
                                    <div style="height: 100px">
                                        {!! Form::textarea('desc', '', [
                                            'class' => 'form-control',
                                            'style' => 'width: 100%; height:100px;',
                                            'placeholder' => __('Description'),
                                        ]) !!}
                                    </div>
                                </div>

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

                        </div>

                        <div>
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
                                                <th> COA name</th>
                                                <th>Description</th>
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
                </div>



                @section('css')
                    <style>
                        .select2-selection--multiple {
                            overflow: hidden !important;
                            height: auto !important;
                        }
                    </style>
                @endsection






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

    @section('javascript')
        <script type='text/javascript'>
            document.addEventListener('DOMContentLoaded', () => {
                let dataTable = [];
                let monthsArray = [];
                let period = [];
                let listPeriods = [];
                let groupedData = [];
                let selections = [];

                var groupColumn = [1, 2];
                let table = $('#data-table-budget-request').DataTable({
                    data: dataTable,
                    // .sort((a, b) => {
                    // // Compare financial_year first
                    // if (a.financial_year !== b.financial_year) {
                    //     return a.financial_year - b.financial_year;
                    // }

                    // If financial_year is the same, compare financial_month
                    //     return a.financial_month - b.financial_month;
                    // }),
                    'searching': false,
                    'paging': false,
                    'info': false,
                    "columns": [{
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
                            "data": "category_name",
                            'orderable': false
                        },
                        {
                            "data": "expense_name",
                            'orderable': false
                        },
                        {
                            "data": "budget_type_name",
                            'orderable': false
                        },

                        {
                            "data": "desc",
                            'orderable': false,
                            'defaultContent': '-'
                        },
                        {
                            "data": "quantity",
                            'orderable': false,
                            'defaultContent': 1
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
                    ],

                    columnDefs: [{
                            targets: [0, 1, 2],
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
                        console.log('tbodyData', tbodyData)
                        api.columns(groupColumn, {
                            page: "current"
                        }).every(function(groupIndex) {
                            this.data().each(function(group, i) {
                                if (last !== group) {
                                    if (groupIndex == groupColumn[groupColumn.length - 1]) {
                                        let total = tbodyData.reduce(function(s, a) {
                                            if (a.unit_name == group) {
                                                return s + (a.quantity * a.amount);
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
                                                '</td>' +
                                                '<td colspan="">' +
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

                // console.log("Document is ready!");
                $(document).on('change', '#business_entities_id', function() {
                    getSites();
                    getCoa();
                });

                $(document).on('change', '#invoice_type', function() {
                    getUnits('_checkbox');
                });

                $(document).on('change', '#business_sites_id', function() {
                    getUnits();
                    getUnits('_checkbox');
                    getCoa();
                });

                $(document).on('change', '#business_units_id', function(e) {

                    console.log('asda')
                    getCoa();

                });

                $('#coa').on('change', function() {
                    getCoaSubs();
                });

                $('#data-table-budget-request').on('click', 'tr.group', function() {
                    console.log('aaa')
                    $(this).nextUntil('.group').toggle();
                    table.draw(false);
                });

                table.on('click', 'tbody tr', function(e) {
                    e.currentTarget.classList.toggle('selected');
                });


                $(document).on('change', '#invoice_type', function() {
                    $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id, #split_business_units_checkbox')
                        .closest('.qlok-form').hide();

                    var selectedInvoiceType = $(this).val();
                    if (selectedInvoiceType === 'split') {
                        $('#split_business_units_checkbox').closest('.qlok-form').show();
                        // $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id').closest('.qlok-form').show();
                    }
                    if (selectedInvoiceType === 'all') {

                        $('#split_business_units_checkbox').closest('.qlok-form').hide();
                        // $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id').closest('.qlok-form').hide();
                    }
                });

                function getCoaSubs() {
                    console.log('getcoasub')
                    var data = {
                        business_sites_id: $("#business_sites_id").val(),
                        business_units_id: $("#business_units_id").val(),
                        business_entities_id: $("#business_entities_id").val(),
                        coa_id: $("#coa").val(),
                        'type': 'budget_request'
                    };

                    $.ajax({
                        method: 'GET',
                        url: '/accounting/sub-coa/coa-sub',
                        dataType: 'html',
                        data: data,
                        success: function(result) {
                            console.log(result)
                            $('select#coa_sub').html(result);

                        }
                    })
                }

                function getSites() {
                    var data = {
                        entities_id: $("#business_entities_id").val()
                    };

                    $.ajax({
                        method: 'GET',
                        url: '/business-entities/get-entities',
                        dataType: 'html',
                        data: data,
                        success: function(result) {
                            $('select#business_sites_id').html(result);
                        }
                    });
                }

                function getUnits(formType = null) {
                    var data = {
                        sites_id: $("#business_sites_id").val(),
                        units_id: $("#business_units_id").val(),
                        entities_id: $("#business_entities_id").val(),
                        form_type: formType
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
                            } else {
                                $('select#business_units_id').html(result);
                                $('select#business_units_from_id').html(result);
                            }
                        }
                    });
                }

                function getCoa() {
                    var data = {
                        'sites_id': $("#business_sites_id").val(),
                        'units_id': $("#business_units_id").val(),
                        'entities_id': $("#business_entities_id").val(),
                        'type': 'budget_request'
                    };

                    $.ajax({
                        method: 'GET',
                        url: '/business-units/get-coa',
                        dataType: 'html',
                        data: data,
                        success: function(result) {
                            $('select#coa').html(result);
                            getCoaSubs();
                        }
                    })
                }

                function getSitesSplit() {
                    var data = {
                        entities_id: $("#split_business_entities_id").val()
                    };

                    $.ajax({
                        method: 'GET',
                        url: '/business-entities/get-entities',
                        dataType: 'html',
                        data: data,
                        success: function(result) {
                            $('select#split_business_sites_id').html(result);
                        }
                    });
                }

                function getUnitsSplit(formType = '') {
                    var data = {
                        sites_id: $("#split_business_sites_id").val(),
                        form_type: formType
                    };

                    $.ajax({
                        method: 'GET',
                        url: '/business-units/get-units',
                        dataType: 'html',
                        data: data,
                        success: function(result) {
                            if (formType == 'checkbox') {
                                $('#split_business_units_checkbox').html(result);
                            } else {
                                $('select#split_business_units_id').html(result);
                            }
                        }
                    });
                }




                console.log('aaa')
                $(document).on('click', '.create-budget-request', function(e) {
                    const id = this.id
                    e.preventDefault();
                    console.log(id);
                    if (id == 'add-selection') {
                        let data = getAllInput();
                        console.log(data);
                        if (data) {
                            dataTable.push(data);
                            groupedData = getGroupData(dataTable, ['coa', 'coa_sub', 'business_units_id'])
                            dataTable = [];
                            Object.keys(groupedData).forEach(function(data) {
                                groupedData[data].forEach(function(d) {
                                    dataTable.push(d)
                                })
                            })
                            reloadTable();
                        }

                    } else if (id == 'clear-selection') {
                        dataTable = [];
                        monthsArray = [];
                        period = [];
                        listPeriods = [];
                        groupedData = [];
                        selections = [];
                        reloadTable()
                        // clearTableHtml()
                    } else if (id == 'delete-selection') {

                        dataTable = removeDataTableBySelections()
                        console.log(dataTable)
                        reloadTable()
                        // dataTable = deleteBySelections(dataTable)
                        //
                        // monthsArray = [];
                        // period = [];
                        // listPeriods = [];
                        // groupedData = [];
                        // addSelection()
                    } else if (id == 'submit-selection') {
                        console.log('aaa')
                        $.ajax({
                            method: 'POST',
                            url: 'budget-requests/save',
                            dataType: 'json',
                            data: {
                                'budget_requests': dataTable
                            },
                            beforeSend: function(xhr) {
                                console.log('waiting')
                            },
                            success: function(result) {
                                if (result.success == true) {
                                    var tbody = document.getElementById('budget-request-list');
                                    tbody.innerHTML = '';
                                    $('div.budget_add_modal').modal('hide');
                                    // $('div.location_edit_modal').modal('hide');
                                    toastr.success(result.msg);
                                    budget_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                            },
                        });
                    }
                });

                function reloadTable() {
                    table.clear();
                    console.log('dataTable', dataTable);
                    table.rows.add(dataTable);
                    table.draw();
                }

                function reloadTableAjax(data) {
                    if (data) {
                        console.log(new URLSearchParams(data).toString());
                        $.ajax({
                            method: 'GET',
                            url: '/budget/plans',
                            dataType: 'json',
                            data: data,
                            success: function(result) {
                                let budgetPlans = result['budgetPlans'];
                                if (result ? result['isBudgetApprove'] : false) {

                                    $('#submit-selection').attr('disabled', true);
                                    $('#submit-selection').css('background-color', 'red')
                                    $('#approve-selection').css('display', 'block')
                                    $('#create-selection').css('display', 'none')
                                    $('#submit-selection span').html('waiting for approve')
                                } else {
                                    console.log('manan 2')
                                    $('#submit-selection span').html('CREATE')
                                    $('#approve-selection').css('display', 'none')
                                    $('#create-selection').css('display', 'block')
                                    $('#submit-selection').css('background-color', '#fea431')
                                    $('#submit-selection').attr('disabled', false);
                                }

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

                function getAllInput(check = false) {
                    let coa_name = ($('#coa  option:selected').text())
                    let site_name = ($('#business_sites_id  option:selected').text())
                    let unit_name = ($('#business_units_id  option:selected').text())
                    let unit_from_name = ($('#business_units_from_id  option:selected').text())
                    let coa_sub = ($('#coa_sub  option:selected').text())
                    let category_name = ($('#category_id  option:selected').text())
                    let expense_name = ($('#expense_id  option:selected').text())
                    let budget_type_name = ($('#budget_type  option:selected').text())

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
                        'unit_from_name': checkEmptyString(unit_from_name, null),
                        'category_name': checkEmptyString(category_name, null),
                        'expense_name': checkEmptyString(expense_name, null),
                        'budget_type_name': checkEmptyString(budget_type_name, null),
                        'is_approve': 0
                    };
                    $('.budgeting_header_form .form-control').each(function() {
                        let value = this.value;
                        if (this.name == 'business_sites_id') {
                            value = checkEmptyString(value, null)
                            values['site_name'] = value ? values['site_name'] : null;
                        } else if (this.name == 'business_units_from_id') {
                            value = checkEmptyString(value, null)
                            values['unit_from_name'] = value ? values['unit_from_name'] : null;
                        }

                        values[this.name] = value;

                    });
                    $('.budgeting_table_form .form-control').each(function() {
                        let value = this.value;
                        if (this.name == 'quantity') {
                            value = checkEmptyString(value, 1) * 1
                        } else if (this.name == 'amount') {
                            value = checkEmptyString(value, 0) * 1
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
                        } else if (this.name == 'category_id') {
                            value = checkEmptyString(value, null)
                            values['category_name'] = value ? values['category_name'] : null;
                        } else if (this.name == 'expense_id') {
                            value = checkEmptyString(value, null)
                            values['expense_name'] = value ? values['expense_name'] : null;
                        } else if (this.name == 'budget_type') {
                            value = checkEmptyString(value, null)
                            values['budget_type_name'] = value ? values['budget_type_name'] : null;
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
                            console.log('asllll', result, key, i)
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

                function removeDataTableBySelections() {
                    let selectionRows = table.rows('.selected').data().toArray();
                    console.log(selectionRows)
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

                // --saving data

                // $('form#budgeting_add_form')
                //     .submit(function (e) {
                //         e.preventDefault();
                //     })
                //     .validate({
                //         submitHandler: function (form) {
                //             e.preventDefault();
                //             var data = $(form).serialize();
                //             formCreateData = data;
                //             const result = urlEncodedStringToJson(data);
                //             let coa_name = ($('#coa  option:selected').text())
                //             let site_name = ($('#business_sites_id  option:selected').text())
                //             let unit_name = ($('#business_units_id  option:selected').text())
                //             let coa_sub = ($('#coa_sub  option:selected').text())
                //             let gl_code = '-'
                //             const match = coa_name.match(/\(([^)]+)\)/);
                //             coa_name = coa_name.replace(/\([^)]+\)/g, '').trim();
                //
                //             if (match) {
                //                 gl_code = match[1].trim();
                //             }
                //             result['coa_name'] = coa_name;
                //             result['gl_code'] = gl_code;
                //             result['coa_sub_name'] = coa_sub;
                //             result['site_name'] = (checkEmptyString(result['business_sites_id'], null)) ? site_name : null;
                //             result['unit_name'] = (checkEmptyString(result['business_units_id'], null)) ? unit_name : null;
                //
                //             budgetRequestDetails.push(result)
                //             groupData = getGroupData(budgetRequestDetails, ['coa_sub', 'business_sites_id', 'business_units_id'])
                //             tableData = [];
                //             budgetRequestDetails = [];
                //             console.log(groupData, tableData, budgetRequestDetails);
                //             Object.keys(groupData).forEach(function (data) {
                //                 groupData[data].forEach(function (d) {
                //                     budgetRequestDetails.push(d)
                //                     tableData.push(d)
                //                 })
                //             })
                //             console.log('-----------------');
                //             console.log(groupData, tableData, budgetRequestDetails);
                //
                //             var tbody = document.getElementById('budget-request-list');
                //             tbody.innerHTML = '';
                //             tableData.forEach(function (item) {
                //                 var row = document.createElement('tr');
                //                 appendTd(tbody, row, item.gl_code ?? '-')
                //                 appendTd(tbody, row, item.coa_name ?? '-')
                //                 appendTd(tbody, row, item.coa_sub_name ?? '-')
                //                 appendTd(tbody, row, item.unit_name ?? item.site_name ?? '-')
                //                 appendTd(tbody, row, formatNumber(item.amount ?? 0))
                //                 appendTd(tbody, row, item.quantity)
                //                 appendTd(tbody, row, formatNumber(item.quantity * item.amount))
                //
                //             });
                //             // console.log(budgetRequestDetails, businessUnit)
                //             // // console.log(JSON.stringify(result, null, 2));
                //             // // console.log(data, $(form))
                //             // $.ajax({
                //             //     method: 'POST',
                //             //     url: $(form).attr('action'),
                //             //     dataType: 'json',
                //             //     data: data,
                //             //     beforeSend: function (xhr) {
                //             //         __disable_submit_button($(form).find('button[type="submit"]'));
                //             //     },
                //             //     success: function (result) {
                //             //         if (result.success == true) {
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
            });

            function formatNumber(number) {
                return new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR"
                }).format(number);
            }

            function appendTd(tbody, row, value) {
                var cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
                tbody.appendChild(row);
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

            function getGroupData(dataTable, groupBys) {
                let updateKey = null
                groupedData = dataTable.reduce((result, item, i) => {
                    let key = ''
                    groupBys.forEach(function(d) {
                        key = key + (item[d] ?? '') + '-';

                    })

                    if (!result[key]) {
                        result[key] = [];

                    }

                    const existingItemIndex = result[key].findIndex(function(d) {
                        return d.coa == item.coa && d.coa_sub == item.coa_sub && d.business_sites_id == item
                            .business_sites_id && d.business_units_id == item.business_units_id
                    });

                    if (existingItemIndex >= 0) {
                        result[key][existingItemIndex] = item;
                        updateKey = key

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

    @section('css')
        <style>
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
        </style>

    @endsection



    @section('css')
        <link rel="stylesheet" href="{{ Module::asset('budgeting:css/app.css') . '?version=' . rand(11, 99) }}">

    @endsection
    @section('javascript')
        <script src="{{ Module::asset('budgeting:js/app.js') . '?version=' . config('budgeting.module_version') }}"></script>
    @endsection
