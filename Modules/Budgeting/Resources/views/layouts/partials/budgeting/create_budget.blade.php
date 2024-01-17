@extends('layouts.app')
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
                        'columns' => [['data' => 'name', 'name' => 'name', 'className' => ' width-static'], ['data' => 'amount', 'name' => 'amount', 'className' => 'text-right number-format display-on-view'], ['data' => 'used_amount', 'name' => 'used_amount', 'className' => 'text-right number-format  display-on-view'], ['data' => 'balance', 'name' => 'balance', 'className' => 'text-right number-format number-color display-on-view']],
                        // disable sort table
                        'aoColumnDefs' => [['bSortable' => false, 'aTargets' => [0]], ['bSearchable' => false, 'aTargets' => [0]]],
                    ];

                    function getDataTableSetting($isExist, $dataTableConfig, $url = null)
                    {
                        if ($url) {
                            $dataTableConfig['ajax'] = $url;
                        }
                        return $dataTableConfig;
                    }

                    function getTableHeader($isExist)
                    {
                        $header = [['name' => 'Period', 'class' => ''], ['name' => 'amount', 'class' => 'display-on-view'], ['name' => 'Used amount', 'class' => 'display-on-view'], ['name' => 'Balance', 'class' => 'display-on-view']];
                        return $header;
                    }

                    function getUrl($range, $coa, $businessIdentityDefault)
                    {
                        return '/budget/plans?report_range=' .
                            $range .
                            '&chart_of_account_id=' .
                            collect($coa)
                                ->keys()
                                ->first() .
                            '&business_units_id=' .
                            (collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null) .
                            '&business_entities_id=' .
                            ($businessIdentityDefault ? $businessIdentityDefault->id : null) .
                            '&business_sites_id=' .
                            (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null) .
                            '&financial_year=' .
                            \Illuminate\Support\Carbon::now()->year;
                    }
                @endphp

                <div class="row form-add-budget">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
                                {!! Form::select('business_entities_id', $businessEntities, $businessIdentityDefault->id, [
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
                                {!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}
                                {!! Form::select(
                                    'business_sites_id',
                                    $businessIdentityDefault ? $businessIdentityDefault->default_dropdown_sites ?? $businessSites : $businessSites,
                                    collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null,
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
                                    collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ??
                                        null,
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
                <hr>



                <div class="row form-add-budget">
                    <div class="col-md-6 no-padding">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('coa', __('Charts Of Accounts') . ':') !!}
                                <div>
                                    {!! Form::select(
                                        'coa',
                                        $coa,
                                        blank($coa ?? [])
                                            ? null
                                            : collect($coa)->keys()->first(),
                                        ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('Charts Of Accounts')],
                                    ) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('coa_sub', __('Sub coa') . ':') !!}
                                <div>
                                    {!! Form::select(
                                        'coa_sub',
                                        $coa,
                                        blank($coa ?? [])
                                            ? null
                                            : collect($coa)->keys()->first(),
                                        ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('Charts Of Accounts')],
                                    ) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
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
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('quantity', __('Quantity') . ':') !!}
                                <div>
                                    {!! Form::number('quantity', '', [
                                        'class' => 'form-control',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Quantity'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-md-6 no-padding">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="year">{{ trans_choice('budgeting::general.financial_year', 1) }}</label>
                                <input type="text" class="form-control year-datepicker" name="financial_year" id="financial_year"
                                    value="{{ \Illuminate\Support\Carbon::now()->year }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="month">{{ trans_choice('Financial Month', 1) }}</label>
                                <input type="text" class="form-control month-datepicker" name="financial_month"
                                    id="financial_month" value="{{ \Illuminate\Support\Carbon::now()->format('m') }}">
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="form-group">
                                {!! Form::label('note', __('Note') . ':') !!}
                                {!! Form::textarea('note', null, ['class' => 'form-control', 'rows' => 3]) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row form-add-budget">
                    <div class="col-md-12">
                        <div class="form-group">
                            @if ($isAdmin || $isCanApproveBudget)
                                <div class="row" id="approve-selection"
                                    style="{{ $isBudgetApprove ? 'display:block;' : 'display:none' }}">
                                    <button id="approve-budget" class="btn  btn-primary ladda-button width-100 "
                                        style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: green; border:none"
                                        data-style="expand-right">
                                        <span class="ladda-label">@lang('Update Status')</span>
                                    </button>
                                </div>
                                @if ($isAdmin || $isCanCreateBudget)
                                    <div class="row" id="create-selection"
                                        style="{{ $isBudgetApprove ? 'display:none;' : 'display:block' }}">
                                        <div class="col-md-offset-2 col-md-2">
                                            <button id="clear-selection"
                                                class="btn  btn-primary ladda-button width-100 text-bold  create-budget-plan"
                                                style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: darkgrey; border: none;letter-spacing: 2px"
                                                data-style="expand-right">
                                                <span class="ladda-label">@lang('Clear')</span>
                                            </button>
                                        </div>
                                        <div class=" col-md-2">
                                            <button id="delete-selection"
                                                class="btn  btn-primary ladda-button width-100 text-bold  create-budget-plan"
                                                style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: var(--cikal-red); border: none;letter-spacing: 2px"
                                                data-style="expand-right">
                                                <span class="ladda-label">@lang('Delete')</span>
                                            </button>
                                        </div>
                                        <div class=" col-md-2    ">
                                            <button id="submit-selection"
                                                class="btn  btn-primary ladda-button width-100 text-bold  create-budget-plan"
                                                style="padding: 15px 20px;margin: 0px;margin-top: 30px;letter-spacing: 2px;"
                                                data-style="expand-right">
                                                <span class="ladda-label">@lang('Create budget plan')</span>
                                            </button>
                                        </div>
                                        <div class="col-md-2">
                                            <button id="add-selection"
                                                class="btn  btn-primary ladda-button width-100 text-bold create-budget-plan"
                                                style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: var(--cikal-blue); border: none; letter-spacing: 2px"
                                                data-style="expand-right">
                                                <span class="ladda-label">@lang('Add')</span>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @elseif($isCanCreateBudget)
                                <div id="create-selection" style="{{ $isBudgetApprove ? 'display:block;' : 'display:none' }}">
                                    <button id="submit-selection" class="btn  btn-primary ladda-button width-100 create-budget-plan"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: red"
                                        data-style="expand-right" {{ $isBudgetApprove ? 'disabled' : '' }}>
                                        <span class="ladda-label">@lang('Waiting for approve')</span>
                                    </button>
                                </div>
                                <div id="create-selection" style="{{ $isBudgetApprove ? 'display:none;' : 'display:block' }}">
                                    <button id="submit-selection" class="btn  btn-primary ladda-button width-100 create-budget-plan"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 20px;" data-style="expand-right">
                                        <span class="ladda-label">@lang('Update budget plan')</span>
                                    </button>
                                </div>
                            @else
                                {{--                                    <div id="create-selection" style="{{ $isBudgetApprove ? 'display:block;' : 'display:none' }}"> --}}
                                {{--                                        <button --}}
                                {{--                                                id="submit-selection" --}}
                                {{--                                                class="btn  btn-primary ladda-button width-100 create-budget-plan" --}}
                                {{--                                                style="padding: 15px 20px;margin: 0px;margin-top: 20px; background-color: red" --}}
                                {{--                                                data-style="expand-right" disabled > --}}
                                {{--                                            <span class="ladda-label">@lang( 'Waiting for approve' )</span> --}}
                                {{--                                        </button> --}}
                                {{--                                    </div> --}}
                            @endif


                        </div>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="budget-table-div">
                            <table class=" budget-table">
                                <thead class="thead-budget-table">
                                    <tr id="table-budget-thead-tr-1">
                                        <td class="bg-cikal-blue" rowspan="2"> COA code</td>
                                        <td class="bg-cikal-blue" rowspan="2"> COA name</td>
                                        <td class="bg-cikal-blue" rowspan="2"> Entities</td>
                                        <td class="bg-cikal-blue" rowspan="2"> Detail</td>
                                        <td class="bg-cikal-blue" rowspan="2"> Amount</td>
                                        <td class="bg-cikal-blue"> 2023</td>
                                        {{--                                        <td class="each-year" colspan="2"> 2024 </td> --}}
                                    </tr>
                                    <tr id="table-budget-thead-tr-2">
                                        <td class="bg-cikal-blue"> Total</td>
                                        {{--                                        <td class="each-month"> QTY </td> --}}
                                        {{--                                        <td class="each-month"> JAN </td> --}}
                                    </tr>
                                </thead>

                                <tbody id="table-budget-tbody">
                                    <tr>
                                        {{--                                        <td>aa</td> --}}
                                        {{--                                        <td>bb</td> --}}
                                        {{--                                        <td>cc</td> --}}
                                        {{--                                        <td>dd</td> --}}
                                        {{--                                        <td>ee</td> --}}
                                        {{--                                        <td>ff</td> --}}
                                        {{--                                        <td>gg</td> --}}
                                        {{--                                        <td>hh</td> --}}

                                    </tr>
                                </tbody>
                                <tfoot>

                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>







                @include('budgeting::budget.modals.budget_settings_modal')
                {{-- @include('budgeting::budget.modals.add_budget_owner_modal') --}}
                @include('budgeting::budget.modals.add_budget_owner_modal_wizard')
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

        @section('javascript')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                console.log('dada')
                let isBudgetApprove = @json($isBudgetApprove);
                let budgetPlans = @json($budgetPlans);
                var currentYear = new Date().getFullYear();
                var currentMonth = new Date().getMonth();
                budgetPlans = budgetPlans ?? [];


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

                $('#financial_month').on('change', function() {
                    console.log($(this).val())
                })


                $('#financial_year').on('change', function() {
                    console.log($(this).val())
                });

                function getAllInput() {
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
                    };

                    $('.form-add-budget .form-control').each(function() {
                        let value = this.value;
                        if (this.name == 'quantity') {
                            value = checkEmptyString(value, 1) * 1
                        } else if (this.name == 'amount') {
                            value = checkEmptyString(value, 0) * 1
                        } else if (this.name == 'business_units_id') {
                            value = checkEmptyString(value, null)
                            values['unit_name'] = value ? values['unit_name'] : null;
                        } else {
                            value = checkEmptyString(value, null)
                        }
                        values[this.name] = value;
                    });
                    return values;
                }

                let dataTable = [];
                let monthsArray = [];
                let period = [];
                let listPeriods = [];
                let groupedData = [];

                console.log('budgetPlans', budgetPlans)
                if (budgetPlans) {
                    budgetPlans.forEach(function(d) {
                        d.budget_approval.budget_approval_history.data.budget_details.forEach(function(d) {
                            dataTable.push(d);
                        })

                    })
                    addSelection()
                }


                $(document).on('click', '.create-budget-plan', function(e) {
                    const id = this.id
                    console.log(id);
                    if (id == 'add-selection') {
                        let data = getAllInput();
                        dataTable.push(data);
                        addSelection()
                    } else if (id == 'clear-selection') {
                        dataTable = [];
                        monthsArray = [];
                        period = [];
                        listPeriods = [];
                        groupedData = [];
                        clearTableHtml()
                    } else if (id == 'delete-selection') {
                        let data = getAllInput();
                        let filtered = [];

                        dataTable.forEach(function(d) {
                            if (!(d.coa == data.coa && d.financial_year == data.financial_year && d
                                    .financial_month == data.financial_month)) {
                                filtered.push(d)
                            }

                        });
                        dataTable = filtered
                        monthsArray = [];
                        period = [];
                        listPeriods = [];
                        groupedData = [];
                        addSelection()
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
                                    $('#create_budget_plan').modal('hide');
                                    toastr.success(result.msg);
                                    // const filteredArray = tableConfig.filter((element, index) => index < 4)
                                    // reloadTable(filteredArray);
                                    // checkApprove();
                                    console.log(tableConfig, filteredArray)
                                } else {
                                    toastr.error(result.msg);
                                    // form.find('button[type="submit"]').attr('disabled', false);

                                }
                            },
                        });
                    }
                });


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

                function addSelection() {

                    let updateKey = null
                    groupedData = dataTable.reduce((result, item, i) => {
                        const key =
                            `${item.financial_year}-${item.coa}-${item.coa_sub}-${item.business_sites_id}-${item.business_units_id ?? ''}`;
                        listPeriods[`${item.financial_year}-${item.financial_month}`] = null;
                        if (!result[key]) {
                            result[key] = [];

                        }

                        const existingItemIndex = result[key].findIndex(function(d) {
                            return d.financial_year === item.financial_year && d.financial_month ===
                                item.financial_month && d.coa_id === item.coa_id && d.coa_sub === item
                                .coa_sub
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
                    monthsArray = Object.keys(listPeriods);
                    console.log('listPeriods', listPeriods)
                    const dateArray = monthsArray.map(month => new Date(month + '-01'));
                    const maxMonth = Math.max(...dateArray);
                    const minMonth = Math.min(...dateArray);
                    period = getAllMonths(minMonth, maxMonth)
                    var theadFirst = document.getElementById('table-budget-thead-tr-1');
                    var theadSecond = document.getElementById('table-budget-thead-tr-2');
                    var tbody = document.getElementById('table-budget-tbody');

                    clearTableHtml()

                    period.forEach(function(value) {
                        var cellFirst = document.createElement('td');
                        cellFirst.textContent = new Date(value + '-01').getFullYear();
                        cellFirst.className = 'each-year';
                        cellFirst.colSpan = 3;
                        theadFirst.appendChild(cellFirst);

                        var cellThree = document.createElement('td');
                        cellThree.className = 'each-month';
                        cellThree.textContent = 'QTY'
                        theadSecond.appendChild(cellThree);

                        var cellSecond = document.createElement('td');
                        const options = {
                            month: 'short'
                        };
                        const formattedDate = new Intl.DateTimeFormat('id-ID', options).format(new Date(value +
                            '-01'));
                        cellSecond.textContent = formattedDate
                        cellSecond.className = 'each-month';
                        theadSecond.appendChild(cellSecond);

                        var cellFour = document.createElement('td');
                        cellFour.className = 'each-month';
                        cellFour.textContent = 'Note'
                        theadSecond.appendChild(cellFour);


                    })

                    console.log('groupedData', groupedData)
                    dataTable = [];
                    Object.keys(groupedData).forEach(function(data) {
                        groupedData[data].forEach(function(d) {
                            dataTable.push(d)
                        })
                        console.log(data, 'groupedData')
                        var row = document.createElement('tr');
                        let total = groupedData[data].reduce(function(s, a) {
                            return s + (a.quantity * a.amount);
                        }, 0);
                        item = groupedData[data][0]
                        appendTd(tbody, row, item.gl_code ?? '')
                        appendTd(tbody, row, item.coa_name ?? '')
                        appendTd(tbody, row, item.unit_name ?? item.site_name ?? '-')
                        appendTd(tbody, row, item.coa_sub_name ?? '-')
                        appendTd(tbody, row, formatNumber(item.amount ?? 1))
                        appendTd(tbody, row, formatNumber(total))
                        period.forEach(function(value) {
                            let cellValue = 0;
                            let cellQty = 0;
                            let note = '-'
                            groupedData[data].forEach(function(item) {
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
                    })

                    console.log('ads', groupedData);


                    console.log(dataTable, monthsArray, period, maxMonth)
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


            });
        </script>
    @stop



    <script>
        document.addEventListener('DOMContentLoaded', () => {

            $(document).on('change', '#business_entities_id', function() {
                console.log('aaa')
                getSites();
                getUnits();
            });

            $('#business_entities_id').on('change', function() {
                getSites();
            });

            $('#business_sites_id').on('change', function() {
                getUnits();
            });
            $('#coa').on('change', function() {
                getCoaSubs();
            });

            $('#business_units_id, #business_entities_id, #business_sites_id').on('change', function() {
                getCoa();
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
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-coa',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#coa').html(result);
                    getCoaSubs()
                }
            })

        }

        function getCoaSubs() {
            var data = {
                business_sites_id: $("#business_sites_id").val(),
                business_units_id: $("#business_units_id").val(),
                business_entities_id: $("#business_entities_id").val(),
                coa_id: $("#coa").val(),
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
    </script>
    @endsection
    @section('css')
        <link rel="stylesheet" href="{{ Module::asset('budgeting:css/app.css') . '?version=' . rand(11, 99) }}">
    @endsection
    @section('javascript')
        <script src="{{ Module::asset('budgeting:js/app.js') . '?version=' . config('budgeting.module_version') }}"></script>
    @endsection
 
