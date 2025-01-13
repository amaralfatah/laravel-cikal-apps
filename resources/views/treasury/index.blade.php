@extends('layouts.app')
@section('title', __('lang_v1.treasury_dashboard'))

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header no-print">
        <section class="content-header">
            <h1 style="margin-left: -20px;margin-top:-20px">Treasury
                {{-- <small>Dashboard</small> --}}
            </h1>
        </section>
    </section>

    @include('layouts.nav_payment')

    <section class="content">
        <div class="row" style="margin-top: -32px">
            <!-- ./col -->
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-gray">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Payment Due</p>
                    </div>
                    <div class="icon" id="selectDue">
                        <i>{{ $countPaymentDue }}</i>
                    </div>
                </div>
            </div>
            <!-- ./col -->

            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-gray">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Payment Partial</p>
                    </div>
                    <div class="icon" id="selectPartial">
                        <i>{{ $countPaymentPartial }}</i>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-gray">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Payment Paid</p>
                    </div>
                    <div class="icon" id="selectPaid">
                        <i>{{ $countPaymentPaid }}</i>
                    </div>
                </div>
            </div>
        </div>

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
                                @if (empty($only) || in_array('payment_list_filter_location_id', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('payment_list_filter_location_id', __('Business Entities') . ':') !!}
                                            {!! Form::select('payment_list_filter_location_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('payment_list_filter_site_id', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('payment_list_filter_site_id', __('Business Sites') . ':') !!}
                                            {!! Form::select('payment_list_filter_site_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('payment_list_filter_unit_id', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('payment_list_filter_unit_id', __('Business Units') . ':') !!}
                                            {!! Form::select('payment_list_filter_unit_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('payment_method', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('payment_method', __('Payment Types') . ':') !!}
                                            {!! Form::select(
                                                'payment_method',
                                                [
                                                    '' => __('All Payment Types'),
                                                    'bank_transfer' => 'Bank Transfer',
                                                    'cash' => 'Cash',
                                                    'credit_card' => 'Credit Card',
                                                    'auto_debet' => 'Auto Debet',
                                                ],
                                                null,
                                                [
                                                    'class' => 'form-control select2',
                                                    'style' => 'width:100%',
                                                    'data-allow-clear' => 'true',
                                                    'data-placeholder' => __('All Payment Types'),
                                                ],
                                            ) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('fta_status', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('fta_status', __('Status') . ':') !!}
                                            {!! Form::select('fta_status', $ftaStatuses->prepend(__('All Statuses'), '')->all(), null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'data-placeholder' => __('All Statuses'),
                                                'data-allow-clear' => 'true',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('treasury_list_filter_payment_status', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('treasury_filter_payment_status', __('purchase.payment_status') . ':') !!}
                                            {!! Form::select(
                                                'treasury_filter_payment_status',
                                                [
                                                    '' => __('All Statuses'),
                                                    'paid' => __('lang_v1.paid'),
                                                    'due' => __('lang_v1.due'),
                                                    'partial' => __('lang_v1.partial'),
                                                    'overdue' => __('lang_v1.overdue'),
                                                ],
                                                null,
                                                [
                                                    'class' => 'form-control select2',
                                                    'style' => 'width:100%',
                                                    'data-allow-clear' => 'true',
                                                    'data-placeholder' => __('All Statuses'),
                                                ],
                                            ) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('payment_list_filter_date_range', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('payment_list_filter_date_range', __('report.date_range') . ':') !!}
                                            {!! Form::text('payment_list_filter_date_range', null, [
                                                'placeholder' => __('lang_v1.select_a_date_range'),
                                                'class' => 'form-control app-daterange-picker',
                                                'readonly',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('payment_schedule_date', 'Payment Schedule Date:') !!}
                                        {!! Form::date('payment_schedule_date', '', [
                                            'placeholder' => 'Select date',
                                            'class' => 'form-control',
                                        ]) !!}
                                    </div>
                                </div>
                                @if (!empty($sources))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('payment_list_filter_source', __('lang_v1.sources') . ':') !!}
                                            {!! Form::select('payment_list_filter_source', $sources, null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('lang_v1.all'),
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card-box">
                    <div class="card-box-body">
                        <div style="margin-top: 12px;">
                            <table id="table-budget-payment" class="table table-striped table-condensed table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('messages.action') }}</th>
                                        <th>Budget No</th>
                                        <th>Chart of Account</th>
                                        <th>{{ __('Aging') }}</th>
                                        <th>Amount</th>
                                        <th>{{ __('Payment status') }}</th>
                                        <th>{{ __('lang_v1.payment_method') }}</th>
                                        <th>{{ __(' FTA Status') }}</th>
                                        <th>{{ __('lang_v1.budget_created_at') }}</th>
                                        <th>{{ __('Budget Payment Schedule') }}</th>
                                        <th>{{ __('budget Due Date At') }}</th>
                                        <th>Budget Type</th>
                                        <th>{{ __('lang_v1.budget_processing_date') }}</th>
                                        <th>{{ __('lang_v1.budget_paid_date') }}</th>
                                        <th>Requiring attention</th>
                                        <th>Business Sites</th>
                                        <th>Business Units</th>
                                        <th>Department</th>
                                        <th>Description</th>
                                        <th>Invoice</th>
                                        <th>Added By</th>
                                        <th>Users Requestor</th>
                                        <th>{{ __('Vendor Name') }}</th>
                                        <th>{{ __('Vendor Email') }}</th>
                                        <th>{{ __('Vendor Phone Number') }}</th>
                                        <th>{{ __('Vendor Tax Number') }}</th>
                                        <th>{{ __('Vendor Bank Name') }}</th>
                                        <th>{{ __('Vendor Bank No') }}</th>
                                        <th>{{ __('Vendor Bank Account Holder') }}</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="modal fade treasury_add_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade new_payment_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade payment_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade view_payment_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade edit_payment_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    </section>
@stop

@section('javascript')
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    <script type='text/javascript'>
        function initFilterEntitySelect2() {
            $('#filter-card #payment_list_filter_location_id').select2({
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
            const entityId = $('#payment_list_filter_location_id').val();

            $('#filter-card #payment_list_filter_site_id').select2({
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
        }

        function initFilterUnitSelect2() {
            const entityId = $('#payment_list_filter_location_id').val();
            const siteId = $('#payment_list_filter_site_id').val();

            $('#payment_list_filter_unit_id').select2({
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
                            size: 15,
                            business_location_id: entityId,
                            business_site_id: siteId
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
            initFilterEntitySelect2();
            initFilterSiteSelect2();
            initFilterUnitSelect2();

            $(document).on('submit', 'form#upload_attachments', function(e) {
                e.preventDefault();
                const form = $(this);
                const data = form.serialize();
                const url = $(this).attr('action');
                const formData = new FormData(form[0]);
                const inputFile = form.find('input[type="file"]')[0];
                if (inputFile.files.length > 0) {
                    formData.append('document', inputFile.files[0]);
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
                        if (result.success === true) {
                            $('div.payment_modal').modal('hide');
                            $('div.edit_payment_modal').modal('hide');
                            $('div.brands_modal').modal('hide');
                            toastr.success(result.msg);
                            budget_table.ajax.reload();
                            const evt = new CustomEvent('brandAdded', {
                                detail: result.data
                            });
                            window.dispatchEvent(evt);
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                });
                $('#status_modal').modal('hide');
                budget_table.ajax.reload();
            });

            $('.treasury_add_modal').on('shown.bs.modal', function(e) {
                $('form#treasury_set')
                    .submit(function(e) {
                        e.preventDefault();
                        $.ajax({
                            method: 'PUT',
                            url: $('form#treasury_set').attr('action'),
                            dataType: 'json',
                            data: $('form#treasury_set').serialize(),
                            success: function(result) {
                                if (result.success == true) {
                                    $('div.treasury_add_modal').modal('hide');
                                    toastr.success(result.msg);
                                    budget_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                                $('form#treasury_set button[type="submit"]').prop(
                                    'disabled', false)
                            },
                        });
                    })
            });

            //Date range as a button
            $('#payment_list_filter_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function(start, end) {
                    $('#payment_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end
                        .format(moment_date_format));
                    budget_table.ajax.reload();
                }
            );

            $('#payment_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#payment_list_filter_date_range').val('');
                budget_table.ajax.reload();
            });

            $('#payment_schedule_date').on('change', function() {
                budget_table.ajax.reload();
            });

            $('#fta_status').on('change', function() {
                budget_table.ajax.reload();
            });

            budget_table = $('#table-budget-payment').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                width: '100%',
                scrollX: true,
                ajax: {
                    url: '/treasury-dashboard/list-budget-request',
                    data: function(d) {
                        if ($('#payment_list_filter_date_range').val()) {
                            var start = $('#payment_list_filter_date_range').data('daterangepicker')
                                .startDate.format('YYYY-MM-DD');
                            var end = $('#payment_list_filter_date_range').data('daterangepicker')
                                .endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }
                        d.business_sites_id = $('#payment_list_filter_site_id').val();
                        d.location_id = $('#payment_list_filter_location_id').val();
                        d.business_units_id = $('#payment_list_filter_unit_id').val();
                        d.treasury_filter_payment_status = $('#treasury_filter_payment_status').val();
                        d.payment_method = $('#payment_method').val();
                        d.payment_schedule_date = $('#payment_schedule_date').val();
                        d.fta_status = $('#fta_status').val();

                        if ($('#payment_list_filter_source').length) {
                            d.source = $('#payment_list_filter_source').val();
                        }

                        d = __datatable_ajax_callback(d);
                    },
                },
                columns: [{
                        data: 'action',
                        name: 'action'
                    },
                    {
                        data: 'budget_no',
                        name: 'budget_no'
                    },
                    {
                        data: 'coa_name',
                        name: 'budget_requests.coa'
                    },
                    {
                        data: 'aging',
                        name: 'budget_no',
                        search: false
                    },
                    // {
                    //     data: 'amount',
                    //     name: 'budget_requests.amount'
                    // },
                    {
                        data: 'final_total',
                        name: 'tc.final_total'
                    },
                    {
                        data: 'status',
                        name: 'budget_requests.status'
                    },
                    {
                        data: 'payment_method',
                        name: 'payment_method'
                    },
                    {
                        data: 'fta_status',
                        name: 'fta_status'
                    },
                    {
                        data: 'date',
                        name: 'budget_requests.created_at'
                    },
                    {
                        data: 'schedule',
                        name: 'schedule'
                    },
                    {
                        data: 'due_date',
                        name: 'transactions.due_date_at'
                    },
                    {
                        data: 'budget_type_name',
                        name: 'bt.name'
                    },
                    {
                        data: 'processing_date',
                        name: 'transactions.processing_date'
                    },
                    {
                        data: 'transaction_dates',
                        name: 'transactions.transaction_date'
                    },
                    {
                        data: 'payment_type',
                        name: 'budget_requests.payment_type'
                    },
                    {
                        data: 'entities_name',
                        name: 'entities_name',
                    },
                    {
                        data: 'units_name',
                        name: 'bu.name',
                        render: function(data, type, row, meta) {
                            return data ? data : 'Multiple Unit';
                        }
                    },
                    {
                        data: 'categories_name',
                        name: 'categories_name'
                    },
                    {
                        data: 'desc',
                        name: 'budget_requests.desc'
                    },
                    {
                        data: 'invoice_type_name',
                        name: 'it.name'
                    },
                    {
                        data: 'added_by',
                        name: 'users.first_name'
                    },
                    {
                        data: 'user_mail',
                        name: 'users.user_mail'
                    },
                    {
                        data: 'vendor_name',
                        name: 'vendor_name'
                    },
                    {
                        data: 'vendor_email',
                        name: 'vendor_email'
                    },
                    {
                        data: 'vendor_phone_number',
                        name: 'vendor_phone_number'
                    },
                    {
                        data: 'vendor_tax_number',
                        name: 'vendor_tax_number'
                    },
                    {
                        data: 'vendor_bank_name',
                        name: 'vendor_bank_name'
                    },
                    {
                        data: 'vendor_bank_accounts',
                        name: 'vendor_bank_accounts'
                    },
                    {
                        data: 'vendor_bank_account_holder',
                        name: 'vendor_bank_account_holder'
                    },
                ],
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

            $(document).on('change', '#payment_list_filter_location_id', function() {
                $('#filter-card #payment_list_filter_site_id').val(null).trigger('change');
                $('#filter-card #payment_list_filter_site_id').empty();
                initFilterSiteSelect2();
            });

            $(document).on('change', '#payment_list_filter_site_id', function() {
                $('#filter-card #payment_list_filter_unit_id').val(null).trigger('change');
                $('#filter-card #payment_list_filter_unit_id').empty();
                initFilterUnitSelect2();
            });

            $('#filter-card').on('change', '#payment_list_filter_unit_id', function() {
                budget_table.ajax.reload();
            });

            $(document).on('change',
                '#payment_list_filter_source,' +
                '#treasury_filter_payment_status,' +
                '#payment_method',
                function() {
                    budget_table.ajax.reload();
                });

            function getSites() {
                var data = {
                    entities_id: $("#payment_list_filter_location_id").val()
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
                    sites_id: $("#payment_list_filter_site_id").val(),
                    entities_id: $("#payment_list_filter_location_id").val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#payment_list_filter_unit_id').html(result);
                    }
                });
            }

            @if (auth()->user()->can('budgeting.change_status') || auth()->user()->can('payment.view'))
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

                $(document).on('click', '.view_payment_modal ', function() {
                    $('#status_modal').modal('hide');
                });
            @endif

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

            $('.budget_add_modal').on('shown.bs.modal', function(e) {
                $('form#budgeting_add_form')
                    .submit(function(e) {
                        e.preventDefault();
                    })
                    .validate({
                        submitHandler: function(form) {
                            e.preventDefault();
                            var data = $(form).serialize();
                            $.ajax({
                                method: 'POST',
                                url: $(form).attr('action'),
                                dataType: 'json',
                                data: data,
                                beforeSend: function(xhr) {
                                    __disable_submit_button($(form).find(
                                        'button[type="submit"]'));
                                },
                                success: function(result) {
                                    if (result.success == true) {
                                        $('div.budget_add_modal').modal('hide');
                                        // $('div.location_edit_modal').modal('hide');
                                        toastr.success(result.msg);
                                        budget_table.ajax.reload();
                                    } else {
                                        toastr.error(result.msg);
                                    }
                                },
                            });
                        },
                    });
            });

        });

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


        $(document).ready(function() {
            $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id, #split_business_units_checkbox')
                .closest('.qlok-form').hide();

            $(document).on('change', '#invoice_type', function() {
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
