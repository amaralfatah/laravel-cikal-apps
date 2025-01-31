@extends('layouts.app')

@section('title', __('e-Budgeting'))

@section('content')
    @include('budgeting::layouts.nav')

    {{ ucfirst(Request::get('view')) }}

    <div class="row">
        @include('budgeting::budget.modals.budget_settings_modal')
        @include('budgeting::budget.modals.add_budget_owner_modal_wizard')
        {{-- @include('budgeting::budget.modals.add_budget_owner_modal') --}}

        <section class="content no-print">
            <div class="row">
                <div class="col-md-12" style="margin-bottom: 24px;">
                    <div id="filter-card" class="card-box">
                        <div class="card-box-header cursor-pointer" data-toggle="collapse" data-parent="#filter-card"
                            href="#collapseFilter">
                            <h3 class="card-box-title" style="margin: 0;">
                                {{ __('report.filters') }}
                            </h3>
                        </div>
                        <div id="collapseFilter" class="panel-collapse active collapse in" aria-expanded="true">
                            <div class="card-box-body" style="padding-top: 0;">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('business_entities_id', __('Business Entities') . ':') !!}
                                            {!! Form::select('business_entities_id', [], null, [
                                                'class' => 'form-control',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('business_sites_id', __('Business Sites') . ':') !!}
                                            {!! Form::select('business_sites_id', [], null, [
                                                'class' => 'form-control',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('business_units_id', __('Business Units') . ':') !!}
                                            {!! Form::select('business_units_id', [], null, [
                                                'class' => 'form-control',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('budget_range_dashboard', __('report.date_range') . ':') !!}
                                            {!! Form::text('budget_range_dashboard', null, [
                                                'placeholder' => __('lang_v1.select_a_date_range'),
                                                'class' => 'form-control app-daterange-picker',
                                                'readonly',
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('category_id', __('Departments') . ':') !!}
                                            {!! Form::select('category_id', [], null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('coa', __('Chart of Accounts') . ':') !!}
                                            {!! Form::select('coa', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('creator_approval_status', __('Creator Approval Status') . ':') !!}
                                            {!! Form::select('creator_approval_status', $budgetApprovalStatuses->prepend('All Statuses', '')->all(), null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                                'data-placeholder' => 'All Statuses',
                                                'data-allow-clear' => 'true',
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('owner_approval_status', __('Owner Approval Status') . ':') !!}
                                            {!! Form::select('owner_approval_status', $budgetApprovalStatuses->prepend('All Statuses', '')->all(), null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                                'data-placeholder' => 'All Statuses',
                                                'data-allow-clear' => 'true',
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('controller_approval_status', __('Controller Approval Status') . ':') !!}
                                            {!! Form::select(
                                                'controller_approval_status',
                                                $budgetApprovalStatuses->prepend('All Statuses', '')->all(),
                                                null,
                                                [
                                                    'class' => 'form-control select2',
                                                    'required',
                                                    'style' => 'width: 100%;',
                                                    'data-placeholder' => 'All Statuses',
                                                    'data-allow-clear' => 'true',
                                                ],
                                            ) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card-box">
                        <div class="card-box-header">
                            <div style="display: flex; align-items: center; justify-content: end;">
                                @if (auth()->user()->can('budgeting.create'))
                                    <a href="{{ url('budget/create-budget-request') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> {{ trans_choice('budgeting::lang.add', 1) }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="card-box-body">
                            <div class="tbl-own">
                                <table id="data-table-recent" class="table table-bordered table-striped">
                                    <thead>
                                        <th><input type="checkbox" id="select-all-checkbox" class="select-all-checkbox"
                                                data-table-id="data-table-recent"></th>
                                        <th style="font-size: 13px;">Budget No</th>
                                        <th style="font-size: 13px;">Date</th>
                                        <th style="font-size: 13px;">Chart of Account</th>
                                        {{-- <th style="font-size: 13px;">Expense</th> --}}
                                        <th style="font-size: 13px;">{{ __('Reported Documents') }}</th>
                                        <th style="font-size: 13px;">{{ __('creator approval') }}</th>
                                        <th style="font-size: 13px;">{{ __('owner approval') }}</th>
                                        <th style="font-size: 13px;">{{ __('controller approval') }}</th>
                                        <th style="font-size: 13px;">{{ __('Payment status') }}</th>
                                        <th style="font-size: 13px;">Business Entities</th>
                                        <th style="font-size: 13px;">Business Sites</th>
                                        <th style="font-size: 13px;">Business Units</th>
                                        <th style="font-size: 13px;">priority</th>
                                        <th style="font-size: 13px;">Budget Type</th>
                                        <th style="font-size: 13px;">Department</th>
                                        <th style="font-size: 13px;">Added By</th>
                                        <th style="font-size: 13px;">Description</th>
                                        <th style="font-size: 13px;">Invoice Type</th>
                                        <th style="font-size: 13px;">Amount</th>
                                    </thead>
                                    <tfoot class="footerListBudgetPlan" hidden>
                                        <tr>
                                            <th colspan="16"></th>
                                            <th colspan="2"></th>
                                            {{-- <th></th> --}}
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        @if (auth()->user()->can('budgeting.approval_as_creator') ||
                                auth()->user()->can('budgeting.approval_as_owner') ||
                                auth()->user()->can('budgeting.approval_as_controller'))
                            <div class="card-box-footer" style="padding-top: 0;">
                                <button class="btn btn-primary" id="approved_all">Approve Selected</button>
                                <button class="btn btn-danger" id="rejected_all">Reject Selected</button>
                                @if (auth()->user()->can('budgeting.delete'))
                                    <button class="btn btn-warning" id="delete_selected">Delete Selected</button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>

        <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>

        <div class="modal fade view_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
        </div>

        <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
        </div>

        <div class="modal fade" id="edit_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div>

        <div class="modal fade" id="create_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    <script>
        let budget_table;

        function initFilterEntitySelect2() {
            $('#filter-card #business_entities_id').select2({
                width: '100%',
                placeholder: "All Entities",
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

        function initFilterSiteSelect2() {
            const entityId = $('#business_entities_id').val();

            $('#filter-card #business_sites_id').select2({
                width: '100%',
                placeholder: "All Sites",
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
                            business_location_id: entityId,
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

        function initFilterUnitSelect2() {
            const entityId = $('#business_entities_id').val();
            const siteId = $('#business_sites_id').val();

            $('#business_units_id').select2({
                width: '100%',
                placeholder: "All Units",
                allowClear: true,
                ajax: {
                    url: "/accounting/business-unit-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            business_location_id: entityId,
                            business_site_id: siteId,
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

        function initFilterDepartmentSelect2() {
            $('#filter-card #category_id').select2({
                width: '100%',
                allowClear: true,
                placeholder: "All Departments",
                ajax: {
                    url: "/budget/get-department-options",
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
                                text: item.name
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

        function initFilterChartOfAccountSelect2() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();

            $('#filter-card #coa').select2({
                width: '100%',
                placeholder: "All Accounts",
                allowClear: true,
                ajax: {
                    url: "/accounting/chart_of_account/get-chart-of-account-options",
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
                            check_permission: 1,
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

        function fetchData() {
            budget_table.ajax.reload();
        }

        function initFilterDateRangePicker() {
            $('#budget_range_dashboard').daterangepicker(
                dateRangeSettings,
                function(start, end) {
                    $('#budget_range_dashboard')
                        .val(
                            start.format(moment_date_format) +
                            ' ~ ' +
                            end.format(moment_date_format)
                        );
                },
            );
        }

        function initDataTable() {
            budget_table = $('#data-table-recent').DataTable({
                processing: true,
                serverSide: true,
                scrollCollapse: true,
                scrollX: true,
                pageLength: 25,
                ajax: {
                    url: '/budget/requests',
                    data: function(d) {
                        const start = $('#budget_range_dashboard')
                            .data('daterangepicker')
                            .startDate.format('YYYY-MM-DD');

                        const end = $('#budget_range_dashboard')
                            .data('daterangepicker')
                            .endDate.format('YYYY-MM-DD');

                        d.entities = $('#business_entities_id').val();
                        d.sites = $('#business_sites_id').val();
                        d.units = $('#business_units_id').val();
                        d.coa = $('#coa').val();
                        d.category = $('#category_id').val();
                        d.start_date = start;
                        d.end_date = end;
                        d.creator_approval_status = $('#creator_approval_status').val();
                        d.owner_approval_status = $('#owner_approval_status').val();
                        d.controller_approval_status = $('#controller_approval_status').val();
                    },
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return '<input type="checkbox" class="row-checkbox" value="' + row.id +
                                '">';
                        }
                    },
                    {
                        data: 'budget_no',
                        name: 'budget_requests.budget_no'
                    },
                    {
                        data: 'date',
                        name: 'budget_requests.created_at'
                    },
                    {
                        data: 'coa_name',
                        name: 'coas.name'
                    },
                    {
                        data: 'reported_document',
                        name: 'tc.document',
                    },
                    {
                        data: 'approval_creator',
                        name: 'budget_approvals.approval_by_budget_creator'
                    },
                    {
                        data: 'approval_owner',
                        name: 'budget_approvals.approval_by_budget_owner'
                    },
                    {
                        data: 'approval_controller',
                        name: 'budget_approvals.approval_by_budget_controller'
                    },
                    {
                        data: 'status',
                        name: 'budget_requests.status'
                    },
                    {
                        data: 'entities_name',
                        name: 'bl.name'
                    },
                    {
                        data: 'sites_name',
                        name: 'bls.name'
                    },
                    {
                        data: 'units_name',
                        name: 'bu.name',
                        render: function(data, type, row, meta) {
                            return data ? data : 'Multiple Units';
                        }
                    },
                    {
                        data: 'payment_type',
                        name: 'budget_requests.payment_type'
                    },
                    {
                        data: 'budget_type_name',
                        name: 'bt.name',
                        orderable: false,
                    },
                    {
                        data: 'department',
                        name: 'cat.name'
                    },
                    {
                        data: 'added_by',
                        name: 'users.first_name'
                    },
                    {
                        data: 'desc',
                        name: 'budget_requests.desc'
                    },
                    {
                        data: 'invoice_type_name',
                        name: 'it.name',
                        orderable: false,
                    },
                    {
                        data: 'amount',
                        name: 'budget_requests.amount'
                    },
                ],
                order: [[2, 'desc']],
                footerCallback: function(row, data, start, end, display) {
                    let api = this.api();

                    let intVal = function(i) {
                        if (typeof i === 'string') {
                            let wrapper = document.createElement('div');
                            wrapper.innerHTML = i;
                            let span = wrapper.querySelector('.amount');

                            return span ? parseFloat(span.getAttribute('data-orig-value')) : 0;
                        }

                        return typeof i === 'number' ? i : 0;
                    };

                    // Total over all pages
                    total = api
                        .column(18)
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // Total over this page
                    pageTotal = api
                        .column(18, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    $(api.column(18).footer())
                        .html('Rp ' + total.toLocaleString())
                        .css('text-align', 'right');
                },
            });
        }

        $(function() {
            initFilterEntitySelect2();
            initFilterSiteSelect2();
            initFilterUnitSelect2();
            initFilterDepartmentSelect2();
            initFilterChartOfAccountSelect2();
            initFilterDateRangePicker();
            initDataTable();

            $('#filter-card').on('change', '#business_entities_id', function() {
                $('#filter-card #business_sites_id').val(null).trigger('change');
                $('#filter-card #business_sites_id').empty();
                initFilterSiteSelect2();
            });

            $('#filter-card').on('change', '#business_sites_id', function() {
                $('#filter-card #business_units_id').val(null).trigger('change');
                $('#filter-card #business_units_id').empty();
                initFilterUnitSelect2();

                $('#filter-card #coa').val(null).trigger('change');
                $('#filter-card #coa').empty();
                initFilterChartOfAccountSelect2();

                if ($('#business_entities_id').val() && $('#business_sites_id').val()) {
                    $('.footerListBudgetPlan').show();
                } else {
                    $('.footerListBudgetPlan').hide();
                }
            });

            $('#filter-card').on('change', '#business_units_id', function() {
                fetchData();
            });

            $('#filter-card').on('change', '#creator_approval_status', function() {
                fetchData();
            });

            $('#filter-card').on('change', '#owner_approval_status', function() {
                fetchData();
            });

            $('#filter-card').on('change', '#controller_approval_status', function() {
                fetchData();
            });

            $('#filter-card').on('change', '#category_id', function() {
                fetchData();

                $('#filter-card #coa').val(null).trigger('change');
                $('#filter-card #coa').empty();
                initFilterChartOfAccountSelect2();

                if (($(this).val())) {
                    $('.footerListBudgetPlan').show();
                } else {
                    $('.footerListBudgetPlan').hide();
                }
            });

            $('#filter-card').on('change', '#coa', function() {
                fetchData();
            });

            $('#budget_range_dashboard').change(function() {
                fetchData();
            });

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

            $('#approved_all').on('click', function() {
                if (!checkAll.length) {
                    toastr.info('please select the budget request');
                    return false;
                }

                swal({
                    title: 'Approve selected budget request',
                    text: 'are you sure?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        @if (auth()->user()->can('budgeting.approval_as_creator'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/creator',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'approve',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif

                        @if (auth()->user()->can('budgeting.approval_as_owner'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/owner',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'approve',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif

                        @if (auth()->user()->can('budgeting.approval_as_controller'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/controller',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'approve',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif
                    }
                });
            });

            $('#rejected_all').on('click', function() {
                if (!checkAll.length) {
                    toastr.info('please select the budget requests selected');
                    return false;
                }

                swal({
                    title: 'Reject selected budget request',
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        @if (auth()->user()->can('budgeting.approval_as_creator'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/creator',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'reject',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif

                        @if (auth()->user()->can('budgeting.approval_as_owner'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/owner',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'reject',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif

                        @if (auth()->user()->can('budgeting.approval_as_controller'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/controller',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'reject',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif
                    }
                });
            });

            @if (auth()->user()->can('budgeting.delete'))
            $('#delete_selected').on('click', function () {
                if (!checkAll.length) {
                    toastr.info('Please select the budget requests to delete.');
                    return false;
                }

                swal({
                    title: 'Delete selected budget requests',
                    text: 'Are you sure you want to delete the selected requests?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        console.log(JSON.stringify({
                            checkAll
                        }))
                        $.ajax({
                            method: 'post',
                            url: '/budget/request/delete/bulk',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            contentType: 'application/json',
                            data: JSON.stringify({
                                checkAll
                            }),
                            success: function (result) {
                                toastr.success('Selected requests deleted successfully.');
                                budget_table.ajax.reload();
                            },
                            error: function (e) {
                                console.error(e.responseText);
                                toastr.error('Failed to delete selected requests.');
                            }
                        });
                    }
                });
            });
            @endif


            @if (auth()->user()->can('budgeting.change_status'))
                $(document).on('click', '.edit_budget_status', function() {
                    var url = $(this).data('href');
                    $.ajax({
                        method: 'GET',
                        url: url,
                        dataType: 'html',
                        success: function(result) {
                            $('#status_modal').html(result).modal('show');
                        }
                    });
                });

                $(document).on('click', '.show_detail_budget', function() {
                    var url = $(this).data('href');

                    $.ajax({
                        method: 'GET',
                        url: url,
                        dataType: 'html',
                        success: function(result) {
                            $('#status_modal').html(result).modal('show');
                        }
                    });
                });

                $(document).on('click', '.view_payment_modal ', function() {
                    $('#status_modal').modal('hide');
                });
            @endif

            @if (auth()->user()->can('budgeting.approval_as_creator'))
                $(document).on('click', '.edit_budget_status_creator', function() {
                    var url = $(this).data('href');

                    $.ajax({
                        method: 'GET',
                        url: url,
                        dataType: 'html',
                        success: function(result) {
                            $('#status_modal').html(result).modal('show');
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error('Error:', textStatus, errorThrown);
                            console.error('Response Text:', jqXHR.responseText);
                            // Handle the error here
                        }
                    });
                });
            @endif

            @if (auth()->user()->can('budgeting.approval_as_owner'))
                $(document).on('click', '.edit_budget_status_owner', function() {
                    var url = $(this).data('href');

                    $.ajax({
                        method: 'GET',
                        url: url,
                        dataType: 'html',
                        success: function(result) {
                            $('#status_modal').html(result).modal('show');
                        }
                    });
                });
            @endif

            @if (auth()->user()->can('budgeting.approval_as_controller'))
                $(document).on('click', '.edit_budget_status_controller', function() {
                    var url = $(this).data('href');
                    $.ajax({
                        method: 'GET',
                        url: url,
                        dataType: 'html',
                        success: function(result) {
                            $('#status_modal').html(result).modal('show');
                        }
                    });
                });
            @endif

            @if (auth()->user()->can('budgeting.create_budget_requests') || auth()->user()->can('budgeting.approval_as_controller'))
                $(document).on('click', '.upload_document', function() {
                    var url = $(this).data('href');
                    $.ajax({
                        method: 'GET',
                        url: url,
                        dataType: 'html',
                        success: function(result) {
                            $('#status_modal').html(result).modal('show');
                        }
                    });
                });
            @endif

            $(document).on('submit', 'form#upload_attachments', function(e) {
                e.preventDefault();
                var form = $(this);
                var data = form.serialize();
                var url = $(this).attr('action');

                // Use form data
                var formData = new FormData(form[0]); // Create FormData object from the form

                // Additional data can be appended to formData if needed
                // formData.append('key', 'value');

                // Access the file input element
                var inputFile = form.find('input[type="file"]')[0];

                // Check if a file is selected
                if (inputFile.files.length > 0) {
                    formData.append('document', inputFile.files[
                        0]); // 'document' should match the name attribute of your file input
                }

                $.ajax({
                    method: 'POST',
                    url: $(this).attr('action'),
                    dataType: 'json',
                    data: formData,
                    contentType: false,
                    processData: false,
                    beforeSend: function(xhr) {
                        __disable_submit_button(form.find('button[type="submit"]'));
                    },
                    success: function(result) {
                        if (result.success == true) {
                            $('div.payment_modal').modal('hide');
                            $('div.edit_payment_modal').modal('hide');
                            $('div.brands_modal').modal('hide');
                            toastr.success(result.msg);
                            // reloadDataTable()
                            budget_table.ajax.reload();
                            var evt = new CustomEvent('brandAdded', {
                                detail: result.data
                            });
                            window.dispatchEvent(evt);
                            //event can be listened as
                            //window.addEventListener("brandAdded", function(evt) {}

                        } else {
                            toastr.error(result.msg);
                        }
                    }
                });
                $('#status_modal').modal('hide');
                budget_table.ajax.reload();
            })

            $(document).on('submit',
                'form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ',
                function(e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    var ladda = Ladda.create(document.querySelector('.ladda-button'));
                    ladda.start();
                    $.ajax({
                        method: $(this).attr("method"),
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function(result) {
                            ladda.stop();
                            if (result.success == true) {
                                $('#status_modal').modal('hide');
                                if (result.msg) {
                                    toastr.success(result.msg);
                                }
                                budget_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                });

            $('#waiting_upload').click(function(e) {
                e.preventDefault();
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            $('#data-table').DataTable();
        });
    </script>
@endpush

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
