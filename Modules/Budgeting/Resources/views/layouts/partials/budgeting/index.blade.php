@extends('layouts.app')
@section('title', __('e-Budgeting'))
@section('content')
    @include('budgeting::layouts.nav')
    <!-- Main content -->
    <section class="content no-print" id="budget-app">
        <div class="row" style="margin-top: 10px">
            <div class="col-sm-16" style="margin-top: -40px">
                <div class='box'>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                {!! Form::label('budget_range_dashboard', __('report.date_range') . ':') !!}
                                {!! Form::text('budget_range_dashboard', null, [
                                    'placeholder' => __('lang_v1.select_a_date_range'),
                                    'class' => 'form-control',
                                    'readonly',
                                ]) !!}
                            </div>
                        </div>
                        {{-- <div class="col-md-2">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('category_id', __('category.category_name') . ':') !!}
                                    {!! Form::select('expense_id', $categories, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('category.category_name'),
                                    ]) !!}
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-md-2">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('expense_id', __('lang_v1.expense') . ':') !!}
                                    {!! Form::select('expense_id', $expense, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('lang_v1.expense'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
                                    {{-- {!! Form::select('business_entities_id', $businessEntities, $businessIdentityDefault->id, [ --}}
                                    {!! Form::select('business_entities_id', $businessEntities, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('business.business_entities'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}
                                    {!! Form::select(
                                        'business_sites_id',
                                        $businessIdentityDefault ? $businessIdentityDefault->default_dropdown_sites ?? $businessSites : $businessSites,
                                        // collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null,
                                        null,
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
                        <div class="col-md-2">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('business_units_id', __('business.business_units') . ':') !!}
                                    {!! Form::select(
                                        'business_units_id',
                                        $businessIdentityDefault ? $businessIdentityDefault->default_dropdown_units ?? $businessUnits : $businessUnits,
                                        // collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ??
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
                        <div class="col-sm-6" style="padding-left: 14.5px">
                            <div class="box">
                                <div class="box-body" style="padding: 0px !important">
                                    <div class="col-sm-5">
                                        <h2 class="text-bold">OPEX</h2>
                                        <h3 class="fy-title">FY LEFT OVER</h3>
                                        <h1 class="fy-amoun" id='leftover'>0</h1>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class='row'>
                                            <div role="progressbar" id="percentage" aria-valuenow="100" aria-valuemin="0"
                                                aria-valuemax="100" style="--progress-value: 0">
                                                <div class="progress-inner-shadow">
                                                    <span class="progress-title">BUDGET REQUEST</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <h5 class="font-weight-bold">FY BUDGET</h5>
                                        <div class="fy-budget" id='sumMonths'>0</div>
                                        <h5 class="font-weight-bold">FY BUDGET REQUEST</h5>
                                        <div class="fy-budget" id='sumRequests'>0</div>
                                        <h5 class="font-weight-bold">FY ACTUAL</h5>
                                        <div class="fy-budget" id='sumActual'>0</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="box">
                                <div class="box-body" style="padding: 0px !important">
                                    <div class="col-sm-5">

                                        <h3 class="text-bold">ASSET ACQUISITION</h3>
                                        <h3 class="fy-title">FY LEFT OVER</h3>
                                        <h1 class="fy-amoun" id='leftoverAssets'>0</h1>
                                    </div>
                                    <div class="col-sm-4">
                                        <div>
                                            <div class="row">
                                                <div role="progressbar" id="percentageAssets" aria-valuenow="100"
                                                    aria-valuemin="0" aria-valuemax="100" style="--progress-value: 0">
                                                    <div class="progress-inner-shadow">
                                                        <span class="progress-title">BUDGET REQUEST</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <h5 class="font-weight-bold">FY BUDGET</h5>
                                        <div class="fy-budget" id='sumMonthsAssets'>0</div>
                                        <h5 class="font-weight-bold">FY BUDGET REQUEST</h5>
                                        <div class="fy-budget" id='sumRequestsAssets'></div>
                                        <h5 class="font-weight-bold">FY ACTUAL</h5>
                                        <div class="fy-budget" id='sumActualAssets'>0</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class='box-warning'>
                            <div class="row">
                                <div class="col-sm-12" id="budget-label">
                                    <div class="box-body">
                                        <div class="table-responsive">
                                            <table id="data-table" class="table table-striped table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>EXPENSES</th>
                                                        <th>FY BUDGET</th>
                                                        <th>FY BUDGET REQUEST</th>
                                                        <th>FY LEFT (OVER)</th>
                                                        <th>FY ACTUAL</th>
                                                    </tr>
                                                </thead>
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
    </section>
@stop

@section('javascript')
    <script>
        $(document).ready(function() {

            //Date range as a button
            $('#budget_range_dashboard').daterangepicker(
                dateRangeSettings,
                function(start, end) {
                    $('#budget_range_dashboard').val(start.format(moment_date_format) + ' ~ ' + end.format(
                        moment_date_format));
                    budget_table.ajax.reload();
                },
            );
            $('#budget_range_dashboard').on('cancel.daterangepicker', function(ev, picker) {
                $('#budget_range_dashboard').val('');
                budget_table.ajax.reload();
            });

            $('#budget_range_dashboard').change(function() {
                getDataDashboard();
            });

            $(document).on('change', '#business_entities_id', function() {
                getSites();
                getUnits();
                // getDataDashboard();
            });

            $(document).on('change', '#business_sites_id', function() {
                getUnits();
                // getDataDashboard();
            });

            $(document).on('change', '#business_units_id', function() {
                // const start = $('#budget_range_dashboard').data('daterangepicker').startDate.format(
                //     'YYYY-MM-DD');
                // const end = $('#budget_range_dashboard').data('daterangepicker').endDate.format(
                //     'YYYY-MM-DD');
                // const data = {
                //     sites_id: $('#business_sites_id').val(),
                //     units_id: $('#business_units_id').val(),
                //     entities_id: $('#business_entities_id').val(),
                //     expense_id: $('#expense_id').val(),
                //     is_filter: 1,
                //     start_date: start,
                //     end_date: end,
                // };
                // $.ajax({
                //     url: '/budget/get-dashboard-data',
                //     method: 'GET',
                //     data: data,
                //     success: function(response) {
                //         $('#sumMonths').text(response.dashboard.sumMonths);
                //         $('#leftover').text(response.dashboard.leftover);
                //         $('#sumRequests').text(response.dashboard.sumRequests);
                //         $('#sumActual').text(response.dashboard.sumActual);

                //         $('#sumMonthsAssets').text(response.dashboardAssets.sumMonthsAssets);
                //         $('#leftoverAssets').text(response.dashboardAssets.leftoverAssets);
                //         $('#sumRequestsAssets').text(response.dashboardAssets
                //             .sumRequestsAssets);
                //         $('#sumActualAssets').text(response.dashboardAssets.sumActualAssets);

                //         $('#percentageAssets').css('--progress-value', response.dashboardAssets
                //             .percentageAssets);
                //         $('#percentage').css('--progress-value', response.dashboard.percentage);
                //         updatePercentage('percentage', response.dashboard.percentage);
                //         budget_table.ajax.url('/budget/dashboard' +
                //             '?is_filter=1' +
                //             '&sites_id= ' + data.sites_id + ' ' +
                //             '&units_id= ' + data.units_id + ' ' +
                //             '&entities_id= ' + data.entities_id + ' ' +
                //             '&expense_id= ' + data.expense_id + ' ' +
                //             '&start_date= ' + data.start_date + ' ' +
                //             '&end_date= ' + data.end_date + ' ' +
                //             '').load();
                //     },
                //     error: function(error) {
                //         console.error('Error fetching data:', error);
                //     },
                // });
                // console.log(data);
                getDataDashboard();
            });

            $('#expense_id').change(function() {
                // $('#business_entities_id').val();
                // $('#business_entities_id').find('option:selected').text('Please Select');
                // $('#business_entities_id').trigger('change');
                // $('#business_sites_id').val();
                // $('#business_units_id').val();
                getDataDashboard();
            });

            function getDataDashboard() {
                const start = $('#budget_range_dashboard').data('daterangepicker').startDate.format(
                    'YYYY-MM-DD');
                const end = $('#budget_range_dashboard').data('daterangepicker').endDate.format(
                    'YYYY-MM-DD');
                const data = {
                    sites_id: $('#business_sites_id').val(),
                    units_id: $('#business_units_id').val(),
                    entities_id: $('#business_entities_id').val(),
                    expense_id: $('#expense_id').val(),
                    is_filter: 1,
                    start_date: start,
                    end_date: end,
                };
                $.ajax({
                    url: '/budget/get-dashboard-data',
                    method: 'GET',
                    data: data,
                    success: function(response) {
                        $('#sumMonths').text(response.dashboard.sumMonths);
                        $('#leftover').text(response.dashboard.leftover);
                        $('#sumRequests').text(response.dashboard.sumRequests);
                        $('#sumActual').text(response.dashboard.sumActual);

                        $('#sumMonthsAssets').text(response.dashboardAssets.sumMonthsAssets);
                        $('#leftoverAssets').text(response.dashboardAssets.leftoverAssets);
                        $('#sumRequestsAssets').text(response.dashboardAssets
                            .sumRequestsAssets);
                        $('#sumActualAssets').text(response.dashboardAssets.sumActualAssets);

                        $('#percentageAssets').css('--progress-value', response.dashboardAssets
                            .percentageAssets);
                        // $('#percentage').css('--progress-value', response.dashboard.percentage);
                        updatePercentage('percentage', response.dashboard.percentage);
                        budget_table.ajax.url('/budget/dashboard' +
                            '?is_filter=1' +
                            '&sites_id= ' + data.sites_id + ' ' +
                            '&units_id= ' + data.units_id + ' ' +
                            '&entities_id= ' + data.entities_id + ' ' +
                            '&expense_id= ' + data.expense_id + ' ' +
                            '&start_date= ' + data.start_date + ' ' +
                            '&end_date= ' + data.end_date + ' ' +
                            '').load();
                    },
                    error: function(error) {
                        console.error('Error fetching data:', error);
                    },
                });
            }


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

            function getUnits(formType = null) {
                const data = {
                    sites_id: $('#business_sites_id').val(),
                    units_id: $('#business_units_id').val(),
                    entities_id: $('#business_entities_id').val(),
                    expense_id: $('#expense').val(),
                    form_type: formType,
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        if (formType === '_checkbox') {
                            $('#split_business_units_checkbox').html(result);
                        } else {
                            $('select#business_units_id').html(result);
                        }
                    },
                });

                getDataDashboard();
            }

            $.ajax({
                url: '/budget/get-dashboard-data', // The route you created
                method: 'get',
                dataType: 'json',
                data: getAllInput(),
                success: function(response) {
                    // console.log('dashboard data ' + JSON.stringify(response));
                    $('#sumMonths').text(response.dashboard.sumMonths);
                    $('#leftover').text(response.dashboard.leftover);
                    $('#sumRequests').text(response.dashboard.sumRequests);
                    $('#sumActual').text(response.dashboard.sumActual);

                    $('#sumMonthsAssets').text(response.dashboardAssets.sumMonthsAssets);
                    $('#leftoverAssets').text(response.dashboardAssets.leftoverAssets);
                    $('#sumRequestsAssets').text(response.dashboardAssets.sumRequestsAssets);
                    $('#sumActualAssets').text(response.dashboardAssets.sumActualAssets);

                    $('#percentageAssets').css('--progress-value', response.dashboardAssets
                        .percentageAssets);
                    // $('#percentage').css('--progress-value', response.dashboard.percentage);
                    updatePercentage('percentage', response.dashboard.percentage);
                    // updatePercentage('percentage', '0');
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                },
            });

            //  $('#data-table').DataTable();
            const budget_table = $('#data-table').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: {
                    url: '/budget/dashboard',
                    method: 'get',
                    dataType: 'json',
                    data: function(d) {
                        return Object.assign({}, d, getAllInput());
                    },

                },
                columns: [{
                        data: 'expense',
                        // name: 'budget_requests.payment_type'
                        name: 'br.expense_code'
                    },
                    {
                        data: 'budget',
                        // name: 'budget_requests.payment_type'
                        name: 'br.sum_month'
                    },
                    {
                        data: 'budget_request',
                        // name: 'budget_requests.payment_type'
                        name: 'br.budget_request_summary'
                    },
                    {
                        data: 'budget_left_over',
                        // name: 'budget_requests.payment_type'
                        name: 'br.expense_name'
                    },
                    {
                        data: 'budget_actual',
                        // name: 'budget_requests.payment_type'
                        name: 'br.actual_sum'
                    },
                ],

            });

            function getAllInput() {
                var values = {};

                const start = $('#budget_range_dashboard').data('daterangepicker').startDate.format(
                    'YYYY-MM-DD');
                const end = $('#budget_range_dashboard').data('daterangepicker').endDate.format(
                    'YYYY-MM-DD');
                const data = {
                    sites_id: $('#business_sites_id').val(),
                    units_id: $('#business_units_id').val(),
                    entities_id: $('#business_entities_id').val(),
                    expense_id: $('#expense_id').val(),
                    // is_filter: 1,
                    start_date: start,
                    end_date: end,
                };

                // $('.form-control').each(function() {
                //     values[this.name] = this.value;
                // });
                // values['coa_id'] = param;
                // return values;
                return data;
            }
        });

        function updatePercentage(id, percentage) {
            // const progressBar = document.querySelector('.progress-bar');
            // const progressValue = document.getElementById('percentage');
            const progressBar = $(`#${id}`);
            // $('#percentage').css('--progress-value', percentage);
            progressBar.css('--progress-value', percentage);
            // progressBar.css('transform', `rotate(${percentage * 3.6}deg)`);
            // progressValue.textContent = `${percentage}%`;s


            percentage > 100 ? progressBar.css('border', '0.5rem solid red') : progressBar.css('border',
                '0.5rem solid #fdba04');
        }
    </script>
    <style>
        .progress {
            position: relative;
            /* border: 2px solid transparent; */
            /* Default border color */
            /* border-radius: 50%; */
            /* overflow: hidden; */
        }

        .progress-bar {
            content: '';
            width: 50%;
            height: 100%;
            background-color: #fdba04;
            border-radius: 50%;
            position: absolute;
            top: 0;
            left: 0;
            transform-origin: 100%;
            transform: rotate(0deg);
            transition: transform 0.8s ease-in-out;
            /* transition: transform 0.8s ease-in-out, border-color 0.3s ease; */
        }

        .progress-bar-red {
            border-color: red !important;
            /* Red color when percentage > 100 */
        }

        .progress-circle .progress-value {
            width: 100%;
            height: 100%;
            line-height: 150px;
            text-align: center;
            font-size: 24px;
            color: #fdba04;
            position: absolute;
            top: 0;
            left: 0;
        }

        .progress-inner-shadow {
            font-size: 7px;
            position: absolute;
            width: 100%;
            height: 100%;
            transform: scale(0.8);
            right: 0;
            top: 0 !important;
            border-radius: 50%;
            border: 2px solid #ebebeb;
        }

        .title-income {
            display: flex;
            align-items: center;
            padding-top: 53px;
            margin-left: 42px;
            font-size: 7px;
        }

        .fy-title {
            color: var(--font-color-black);
            font-weight: bold
        }

        .fy-amoun {
            font-size: 2.9rem;
            color: var(--font-color-black);
            font-weight: bold;
        }

        .fy-budget {
            margin-bottom: 23px;
            margin-top: -10px;
            font-size: 1.5rem;
            color: var(--font-color-black);
            font-weight: bold
        }

        .col-sm-2 {
            white-space: nowrap;
        }

        h5 {
            font-size: 10px;
            font-weight: bold;
        }

        .box.box-primary {
            background-color: transparent;
            border-radius: initial;
            /* border: yellowgreen; */
            margin-left: -47px;
            margin-top: -29px;
            width: 108%;
            overflow: unset;
        }

        div.container-fluid {
            padding-left: 24px;
            overflow: revert;
        }

        .row {
            padding-top: 18px;
            padding: 18px;
        }

        div.container-fluid {
            margin-top: 15px;
        }
    </style>
@endsection
@section('css')
    <link rel="stylesheet"
        href="{{ Module::asset('budgeting:css/app.css') . '?version=' . config('budgeting.module_version') }}">
@endsection
@section('javascript')
    <script src="{{ Module::asset('budgeting:js/app.js') . '?version=' . config('budgeting.module_version') }}"></script>
@endsection
