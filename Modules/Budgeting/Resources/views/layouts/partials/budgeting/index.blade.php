@extends('layouts.app')

@section('title', __('e-Budgeting'))

@section('content')
    @include('budgeting::layouts.nav')
    <!-- Main content -->
    <section class="content no-print" id="budget-app">
        <div class="row">
            <div class="col-md-12" style="margin-bottom: 24px;">
                <div class="card-box">
                    <div class="card-box-body">
                        <div class="row" style="margin-bottom: 36px;">
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    {!! Form::label('budget_range_dashboard', __('report.date_range') . ':') !!}
                                    {!! Form::text('budget_range_dashboard', null, [
                                        'placeholder' => __('lang_v1.select_a_date_range'),
                                        'class' => 'form-control app-daterange-picker',
                                        'readonly',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    {!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
                                    {!! Form::select('business_entities_id', $businessEntities, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => 'All Entities',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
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
                                            'placeholder' => 'All Sites',
                                        ],
                                    ) !!}
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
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
                                            'placeholder' => 'All Units',
                                        ],
                                    ) !!}
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    {!! Form::label('category_id', __('Department') . ':') !!}
                                    {!! Form::select('category_id', $categories, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => 'All Departments',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    {!! Form::label('group', __('Account Group') . ':') !!}
                                    {!! Form::select(
                                        'group',
                                        [
                                            \App\Enums\COAEnum::GROUP_PL => \App\Enums\COAEnum::GROUP_PL,
                                            \App\Enums\COAEnum::GROUP_NERACA => \App\Enums\COAEnum::GROUP_NERACA,
                                        ],
                                        null,
                                        [
                                            'class' => 'form-control select2',
                                            'required',
                                            'style' => 'width: 100%;',
                                            'placeholder' => 'All Groups',
                                        ],
                                    ) !!}
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    {!! Form::label('coa_id', __('Chart of Account') . ':') !!}
                                    {!! Form::select('coa_id', [], null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => 'All Accounts',
                                    ]) !!}
                                </div>
                            </div>
                            {{-- <div class="col-md-2">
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
                            </div> --}}
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card-box" style="margin-bottom: 24px;">
                                    <div class="card-box-body analytic-item-wrapper">
                                        <div class="analytic-item-heading">
                                            <h2 class="analytic-item-title" style="margin-bottom: 6px; font-size: 24px;">
                                                OPEX</h2>
                                            <h3 class="analytic-fy-title">FY LEFT OVER</h3>
                                            <h1 class="analytic-fy-amount" id='leftover'>0</h1>
                                        </div>
                                        <div class="analytic-item-diagram">
                                            <div role="progressbar" id="percentage" aria-valuenow="100" aria-valuemin="0"
                                                aria-valuemax="100" style="--progress-value: 0">
                                                <div class="progress-inner-shadow">
                                                    <span class="progress-title">BUDGET REQUEST</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="analytic-detail-wrapper">
                                            <div class="analytic-detail-item">
                                                <h5 class="analytic-detail-title">FY BUDGET</h5>
                                                <div class="fy-budget analytic-detail-value" id='sumMonths'>0</div>
                                            </div>
                                            <div class="analytic-detail-item">
                                                <h5 class="analytic-detail-title">FY BUDGET REQUEST
                                                </h5>
                                                <div class="fy-budget analytic-detail-value" id='sumRequests'>0</div>
                                            </div>
                                            <div class="analytic-detail-item">
                                                <h5 class="analytic-detail-title">FY ACTUAL</h5>
                                                <div class="fy-budget analytic-detail-value" id='sumActual'>0</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card-box" style="margin-bottom: 24px;">
                                    <div class="card-box-body analytic-item-wrapper">
                                        <div class="analytic-item-heading">
                                            <h3 class="analytic-item-title">ASSET ACQUISITION</h3>
                                            <h3 class="analytic-fy-title">FY LEFT OVER</h3>
                                            <h1 class="analytic-fy-amount" id='leftoverAssets'>0</h1>
                                        </div>
                                        <div class="analytic-item-diagram">
                                            <div role="progressbar" id="percentageAssets" aria-valuenow="100"
                                                aria-valuemin="0" aria-valuemax="100" style="--progress-value: 0">
                                                <div class="progress-inner-shadow">
                                                    <span class="progress-title">BUDGET REQUEST</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="analytic-detail-wrapper">
                                            <div class="analytic-detail-item">
                                                <h5 class="analytic-detail-title">FY BUDGET</h5>
                                                <div class="fy-budget analytic-detail-value" id='sumMonthsAssets'>0</div>
                                            </div>
                                            <div class="analytic-detail-item">
                                                <h5 class="analytic-detail-title">FY BUDGET REQUEST</h5>
                                                <div class="fy-budget analytic-detail-value" id='sumRequestsAssets'></div>
                                            </div>
                                            <div class="analytic-detail-item">
                                                <h5 class="analytic-detail-title">FY ACTUAL</h5>
                                                <div class="fy-budget analytic-detail-value" id='sumActualAssets'>0</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class='card-box'>
                    <div class="card-box-body">
                        <div style="margin-top: 24px">
                            <table id="data-table" class="table table-striped table-condensed table-hover"
                                style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>ACCOUNT</th>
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
    </section>
@stop

@section('javascript')
    <script>
        function initChartOfAccountSelect2() {
            $('#coa_id').select2({
                width: '100%',
                placeholder: "Accounts",
                allowClear: true,
                ajax: {
                    url: "/accounting/chart_of_account/get-chart-of-account-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            group: $('#group').val(),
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

        $(document).ready(function() {
            initChartOfAccountSelect2();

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
                getDataDashboard();
            });

            $('#expense_id').change(function() {
                getDataDashboard();
            });

            $('#category_id').change(function() {
                getDataDashboard();
            });

            $('#group').change(function() {
                $('#coa_id').val(null).trigger('change');
                $('#coa_id').empty();
                initChartOfAccountSelect2();
            });

            $('#coa_id').change(function() {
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
                    // expense_id: $('#expense_id').val(),
                    category_id: $('#category_id').val(),
                    chart_of_account_id: $('#coa_id').val(),
                    group: $('#group').val(),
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

                        // $('#percentageAssets').css('--progress-value', response.dashboardAssets
                        //     .percentageAssets);
                        updatePercentage('percentageAssets', response.dashboardAssets.percentageAssets);

                        // $('#percentage').css('--progress-value', response.dashboard.percentage);
                        updatePercentage('percentage', response.dashboard.percentage);

                        // budget_table.ajax.url('/budget/dashboard' +
                        //     '?is_filter=1' +
                        //     '&sites_id=' + data.sites_id +
                        //     '&units_id=' + data.units_id +
                        //     '&entities_id=' + data.entities_id +
                        //     // '&expense_id=' + data.expense_id +
                        //     '&category_id=' + data.category_id +
                        //     '&start_date=' + data.start_date +
                        //     '&end_date=' + data.end_date +
                        //     '&chart_of_account_id=' + data.chart_of_account_id +
                        //     '&group=' + data.group +
                        //     '').load();

                        budget_table.ajax.reload();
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
                    // expense_id: $('#expense').val(),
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
                    updatePercentage('percentageAssets', response.dashboardAssets.percentageAssets);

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
                pageLength: 25,
                scrollX: true,
                width: "100%",
                ajax: {
                    url: '/budget/dashboard',
                    method: 'get',
                    dataType: 'json',
                    data: function(d) {
                        return Object.assign({}, d, getAllInput());
                    },
                },
                columns: [{
                        data: 'chart_of_account',
                        // name: 'budget_requests.payment_type'
                        name: 'chart_of_account'
                    },
                    {
                        data: 'budget',
                        // name: 'budget_requests.payment_type'
                        name: 'budget'
                    },
                    {
                        data: 'budget_request',
                        // name: 'budget_requests.payment_type'
                        name: 'budget_request'
                    },
                    {
                        data: 'budget_left_over',
                        // name: 'budget_requests.payment_type'
                        name: 'budget_left_over'
                    },
                    {
                        data: 'actual_sum',
                        // name: 'budget_requests.payment_type'
                        name: 'actual_sum'
                    },
                ],
            });

            function getAllInput() {
                var values = {};

                const start = $('#budget_range_dashboard').data('daterangepicker').startDate.format(
                        'YYYY-MM-DD'),
                    end = $('#budget_range_dashboard').data('daterangepicker').endDate.format(
                        'YYYY-MM-DD'),
                    data = {
                        sites_id: $('#business_sites_id').val(),
                        units_id: $('#business_units_id').val(),
                        entities_id: $('#business_entities_id').val(),
                        // expense_id: $('#expense_id').val(),
                        category_id: $('#category_id').val(),
                        // is_filter: 1,
                        group: $('#group').val(),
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

        div.container-fluid {
            margin-top: 15px;
        }

        .analytic-item-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-direction: column;
            gap: 24px;
        }

        .analytic-item-wrapper .analytic-item-heading {
            display: flex;
            width: 30%;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 12px;
        }

        .analytic-item-wrapper .analytic-item-diagram {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .analytic-item-title {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }

        .analytic-fy-title {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        .analytic-fy-amount {
            margin: 0;
            font-size: 28px;
            font-weight: bolder;
        }

        .analytic-detail-wrapper {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .analytic-detail-wrapper .analytic-detail-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .analytic-detail-wrapper .analytic-detail-item .analytic-detail-title {
            margin: 0;
            font-size: 12px;
            text-transform: uppercase;
            color: var(--cikal-orange);
            font-weight: 600;
        }

        .analytic-detail-wrapper .analytic-detail-item .analytic-detail-value {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
        }

        @media (min-width: 768px) {
            .analytic-item-wrapper {
                flex-direction: row;
                gap: 16px;
            }

            .analytic-item-wrapper .analytic-item-heading {
                align-items: start;
                text-align: left;
                margin: 0;
            }

            .analytic-detail-wrapper .analytic-detail-item {
                align-items: start;
            }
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
