@extends('accounting::layouts.transactions_layout')
@section('tab-title')
    {{ trans_choice('accounting::general.payment', 2) }}
@endsection

{{-- @section('sub-tab-title')
    {{ trans_choice('accounting::general.payment', 2) }}
@endsection --}}

{{-- @extends('accounting::transactions.sales.layout') --}}

@section('modal-content')
    @include('accounting::transactions.partials.map_transactions_modal', [
        'map_type' => 'credit',
        'mapping_for' => 'payment',
    ])
@endsection

{{-- @section('sub-tab-content') --}}
@section('tab-content')
    <div class="card-box" style="margin-bottom: 24px;">
        <div class="card-box-header" style="padding-bottom: 0;">
            <h3 class="card-box-title" style="margin: 0;">
                {{ __('report.filters') }}
            </h3>
        </div>
        <div class="card-box-body">
            <div class="row">
                @if (empty($only) || in_array('sell_list_filter_location_id', $only))
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('sell_list_filter_location_id', __('Business Entities') . ':') !!}
                            {!! Form::select('sell_list_filter_location_id', $business_locations, null, [
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'placeholder' => __('Business Entities'),
                            ]) !!}
                        </div>
                    </div>
                @endif
                @if (empty($only) || in_array('sell_list_filter_site_id', $only))
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('sell_list_filter_site_id', __('Business Sites') . ':') !!}
                            {!! Form::select('sell_list_filter_site_id', $businessSites, null, [
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'placeholder' => __('Business Sites'),
                            ]) !!}
                        </div>
                    </div>
                @endif
                    @if (empty($only) || in_array('sell_list_filter_unit_id', $only))
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('sell_list_filter_unit_id', __('Business Units') . ':') !!}
                                {!! Form::select(
                                    'sell_list_filter_unit_id',
                                    array_merge(['' => __('Business Units'), 'all' => __('All')], $businessUnits->toArray()),
                                    null,
                                    [
                                        'class' => 'form-control select2',
                                        'style' => 'width:100%',
                                    ]
                                ) !!}
                            </div>
                        </div>
                    @endif
                @if (!empty($sources))
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('', __('lang_v1.sources') . ':') !!}

                            {!! Form::select('', $sources, null, [
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'placeholder' => __('lang_v1.sources'),
                            ]) !!}
                        </div>
                    </div>
                @endif
                @if ((empty($only) || in_array('sell_list_filter_customer_id', $only)) && Request::get('type') == 'invoice')
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('sell_list_filter_customer_id', __('contact.customer') . ':') !!}
                            {!! Form::select('sell_list_filter_customer_id', $customers, null, [
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'placeholder' => __('contact.customer'),
                            ]) !!}
                        </div>
                    </div>
                @endif
                @if (empty($only) || in_array('sell_list_filter_payment_status', $only))
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('sell_list_filter_payment_status', __('purchase.payment_status') . ':') !!}
                            {!! Form::select(
                                'sell_list_filter_payment_status',
                                [
                                    'paid' => __('lang_v1.paid'),
                                    'due' => __('lang_v1.due'),
                                    'partial' => __('lang_v1.partial'),
                                    'overdue' => __('lang_v1.overdue'),
                                ],
                                null,
                                ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('purchase.payment_status')],
                            ) !!}
                        </div>
                    </div>
                @endif
                @if (empty($only) || in_array('sell_list_filter_date_range', $only))
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('sell_list_filter_date_range', __('report.date_range') . ':') !!}
                            {!! Form::text('sell_list_filter_date_range', null, [
                                'placeholder' => __('lang_v1.select_a_date_range'),
                                'class' => 'form-control',
                                'readonly',
                            ]) !!}
                        </div>
                    </div>
                @endif
                @if ((empty($only) || in_array('created_by', $only)) && !empty($sales_representative))
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('created_by', __('report.user') . ':') !!}
                            {!! Form::select('created_by', $sales_representative, null, [
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'placeholder' => __('report.user'),
                            ]) !!}
                        </div>
                    </div>
                @endif
                @if (empty($only) || in_array('sales_cmsn_agnt', $only))
                    @if (!empty($is_cmsn_agent_enabled))
                        <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::label('sales_cmsn_agnt', __('lang_v1.sales_commission_agent') . ':') !!}
                                {!! Form::select('sales_cmsn_agnt', $commission_agents, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width:100%',
                                    'placeholder' => __('report.user'),
                                ]) !!}
                            </div>
                        </div>
                    @endif
                @endif
                @if (empty($only) || in_array('service_staffs', $only))
                    @if (!empty($service_staffs))
                        <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::label('service_staffs', __('restaurant.service_staff') . ':') !!}
                                {!! Form::select('service_staffs', $service_staffs, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width:100%',
                                    'placeholder' => __('lang_v1.all'),
                                ]) !!}
                            </div>
                        </div>
                    @endif
                @endif
                @if (!empty($sources))
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('sell_list_filter_source', __('lang_v1.sources') . ':') !!}
                            {!! Form::select('sell_list_filter_source', $sources, null, [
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

    <div class="card-box">
        <div class="card-box-body">
            @if (auth()->user()->can('direct_sell.view') ||
                    auth()->user()->can('view_own_sell_only') ||
                    auth()->user()->can('view_commission_agent_sell'))
                @php
                    $custom_labels = json_decode(session('business.custom_labels'), true);
                @endphp
                <div class="table-responsive" id="sales">
                    <table class="table table-bordered table-striped" id="sell_table">
                        <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all-row" data-table-id="sell_table" ty></th>
                            <th>Status</th>
                            <th>@lang('accounting::general.mapping')</th>
                            <th>{{ trans_choice('accounting::general.chart_of_account', 1) }}</th>
                            <th>@lang('messages.date')</th>
                            <th>@lang('sale.invoice_no')</th>
                            <th class="d-none">@lang('sale.customer_name')</th>
                            <th>@lang('business.business_entities')</th>
                            <th>@lang('business.business_locations')</th>
                            <th>@lang('business.business_units')</th>
                            <th>@lang('sale.payment_status')</th>
                            <th>@lang('lang_v1.payment_method')</th>
                            <th>@lang('sale.total_amount')</th>
                            <th>@lang('sale.total_paid')</th>
                            <th>@lang('lang_v1.sell_due')</th>
                            <th>@lang('lang_v1.sell_return_due')</th>
                            <th>@lang('lang_v1.total_items')</th>
                            <th>@lang('lang_v1.types_of_service')</th>
                            <th>{{ $custom_labels['types_of_service']['custom_field_1'] ?? __('lang_v1.service_custom_field_1') }}
                            </th>
                            <th>@lang('lang_v1.added_by')</th>
                            <th>@lang('sale.sell_note')</th>
                            <th>@lang('sale.staff_note')</th>
                            <th>@lang('restaurant.table')</th>
                            <th>@lang('restaurant.service_staff')</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                        <tr>
                            <td>
                                <div style="display: flex; width: 100%;">
                                    @can('accounting.checked_coa')
                                        {!! Form::open([
                                            'url' => action([\Modules\Accounting\Http\Controllers\AccountingTransactionController::class, 'massCheckedCoa']),
                                            'method' => 'post',
                                            'id' => 'mass_update_form',
                                        ]) !!}
                                        {!! Form::hidden('selected_rows', null, ['id' => 'selected_rows']) !!}
                                        {!! Form::submit(__('Check'), ['class' => 'btn btn-xs btn-danger', 'id' => 'checked-selected']) !!}
                                        {!! Form::close() !!}
                                    @endcan

                                    @can('accounting.approved_coa')
                                        {!! Form::open([
                                            'url' => action([
                                                \Modules\Accounting\Http\Controllers\AccountingTransactionController::class,
                                                'massCheckedApproved',
                                            ]),
                                            'method' => 'post',
                                            'id' => 'mass_approved_form',
                                        ]) !!}
                                        {!! Form::hidden('selected_rows', null, ['id' => 'selected_rows']) !!}
                                        {!! Form::submit(__('Approve'), ['class' => 'btn btn-xs btn-primary', 'id' => 'approve-selected']) !!}
                                        {!! Form::close() !!}
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

    <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
@endsection

@include('accounting::layouts.partials.javascripts')
{{-- @section('sub-tab-javascript') --}}
@section('tab-javascript')
    {{-- For the mapping_modal --}}
    <script src="{{ Module::asset('accounting:js/accounting_transactions.js') }}"></script>
    {{-- For Datatable --}}
    {{-- @include('accounting::transactions.js.payment_js') --}}
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
@endsection

<script type="text/javascript">
    $(document).ready(function() {
        // Initial disable business unit select if no location selected
        if (!$("#sell_list_filter_location_id").val()) {
            $('#sell_list_filter_unit_id').prop('disabled', true);
        }

        // Mass Update Handlers
        $(document).on('click', '#checked-selected', function(e) {
            e.preventDefault();
            var selected_rows = getSelectedRows();

            if (selected_rows.length > 0) {
                $('input#selected_rows').val(selected_rows);
                swal({
                    title: 'Check COA',
                    text: 'Apakah anda sudah yakin ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        $('form#mass_update_form').submit();
                    }
                });
            } else {
                $('input#selected_rows').val('');
                swal('@lang('lang_v1.no_row_selected')');
            }
        });

        $(document).on('click', '#approve-selected', function(e) {
            e.preventDefault();
            var selected_rows = getSelectedRows();

            if (selected_rows.length > 0) {
                $('input#selected_rows').val(selected_rows);
                swal({
                    title: 'Approve COA',
                    text: 'Apakah anda sudah yakin ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        $('form#mass_approved_form').submit();
                    }
                });
            } else {
                $('input#selected_rows').val('');
                swal('@lang('lang_v1.no_row_selected')');
            }
        });

        // Date Range Picker Setup
        $('#sell_list_filter_date_range').daterangepicker(
            dateRangeSettings,
            function(start, end) {
                $('#sell_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(
                    moment_date_format));
                sell_table.ajax.reload();
            }
        );

        $('#sell_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
            $('#sell_list_filter_date_range').val('');
            sell_table.ajax.reload();
        });

        // DataTable initialization
        sell_table = $('#sell_table').DataTable({
            processing: true,
            serverSide: true,
            aaSorting: [
                [4, 'desc']
            ],
            'ajax': {
                'url': '/accounting/transactions/payments',
                'data': function(d) {
                    if ($('#sell_list_filter_date_range').val()) {
                        var start = $('#sell_list_filter_date_range').data('daterangepicker')
                            .startDate.format('YYYY-MM-DD');
                        var end = $('#sell_list_filter_date_range').data('daterangepicker').endDate
                            .format('YYYY-MM-DD');
                        d.start_date = start;
                        d.end_date = end;
                    }
                    d.is_direct_sale = 1;

                    // Basic filters
                    d.location_id = $('#sell_list_filter_location_id').val();
                    d.business_sites_id = $('#sell_list_filter_site_id').val();

                    // Handle business units filter
                    var unitId = $('#sell_list_filter_unit_id').val();
                    if (unitId && unitId !== 'all') {
                        d.business_units_id = unitId;
                    }

                    // Other filters
                    d.customer_id = $('#sell_list_filter_customer_id').val();
                    d.payment_status = $('#sell_list_filter_payment_status').val();
                    d.created_by = $('#created_by').val();
                    d.sales_cmsn_agnt = $('#sales_cmsn_agnt').val();
                    d.service_staffs = $('#service_staffs').val();
                    d.type = '{{ request()->type }}';

                    if ($('#shipping_status').length) {
                        d.shipping_status = $('#shipping_status').val();
                    }

                    if ($('#sell_list_filter_source').length) {
                        d.source = $('#sell_list_filter_source').val();
                    }

                    if ($('#only_subscriptions').is(':checked')) {
                        d.only_subscriptions = 1;
                    }

                    d = __datatable_ajax_callback(d);
                }
            },
            columns: [{
                data: 'checked_coa',
                name: 'checked_coa',
                orderable: false,
            },
                {
                    data: 'coa_status',
                    name: 'coa_status',
                    orderable: false,
                    'searchable': false,
                },
                {
                    data: 'chart_of_account',
                    name: 'chart_of_account',
                },
                {
                    data: 'transaction_date',
                    name: 'transaction_date',
                },
                {
                    data: 'invoice_no',
                    name: 'invoice_no',
                },
                {
                    data: 'contact_name',
                    name: 'contact_name',
                    @if (Request::get('type') != 'invoice')
                    visible: false
                    @endif
                },
                {
                    data: 'business_location',
                    name: 'bl.name',
                },
                {
                    data: 'sites_name',
                    name: 'ba.name',
                },
                {
                    data: 'units_name',
                    name: 'bi.name',
                },
                {
                    data: 'payment_status',
                    name: 'payment_status',
                },
                {
                    data: 'payment_methods',
                    orderable: false,
                    'searchable': false,
                },
                {
                    data: 'final_total',
                    name: 'final_total',
                },
                {
                    data: 'total_paid',
                    name: 'total_paid',
                    'searchable': false,
                },
                {
                    data: 'total_remaining',
                    name: 'total_remaining',
                },
                {
                    data: 'return_due',
                    orderable: false,
                    'searchable': false,
                },
                {
                    data: 'shipping_status',
                    name: 'shipping_status',
                },
                {
                    data: 'total_items',
                    name: 'total_items',
                    'searchable': false,
                },
                {
                    data: 'types_of_service_name',
                    name: 'tos.name',
                    @if (empty($is_types_service_enabled))
                    visible: false
                    @endif
                },
                {
                    data: 'service_custom_field_1',
                    name: 'service_custom_field_1',
                    @if (empty($is_types_service_enabled))
                    visible: false
                    @endif
                },
                {
                    data: 'added_by',
                    name: 'u.first_name',
                },
                {
                    data: 'additional_notes',
                    name: 'additional_notes',
                },
                {
                    data: 'staff_note',
                    name: 'staff_note',
                },
                {
                    data: 'shipping_details',
                    name: 'shipping_details',
                },
                {
                    data: 'table_name',
                    name: 'tables.name',
                    @if (empty($is_tables_enabled))
                    visible: false
                    @endif
                },
                {
                    data: 'waiter',
                    name: 'ss.first_name',
                    @if (empty($is_service_staff_enabled))
                    visible: false
                    @endif
                },
            ],
            'fnDrawCallback': function(oSettings) {
                __currency_convert_recursively($('#sell_table'));
            },
            'footerCallback': function(row, data, start, end, display) {
                var footer_sale_total = 0;
                var footer_total_paid = 0;
                var footer_total_remaining = 0;
                var footer_total_sell_return_due = 0;
                for (var r in data) {
                    footer_sale_total += $(data[r].final_total).data('orig-value') ? parseFloat($(data[r].final_total)
                        .data('orig-value')) : 0;
                    footer_total_paid += $(data[r].total_paid).data('orig-value') ? parseFloat($(data[r].total_paid)
                        .data('orig-value')) : 0;
                    footer_total_remaining += $(data[r].total_remaining).data('orig-value') ?
                        parseFloat($(data[r].total_remaining).data('orig-value')) : 0;
                    footer_total_sell_return_due += $(data[r].return_due).find('.sell_return_due')
                        .data('orig-value') ?
                        parseFloat($(data[r].return_due).find('.sell_return_due').data('orig-value')) : 0;
                }

                $('.footer_total_sell_return_due').html(__currency_trans_from_en(footer_total_sell_return_due));
                $('.footer_total_remaining').html(__currency_trans_from_en(footer_total_remaining));
                $('.footer_total_paid').html(__currency_trans_from_en(footer_total_paid));
                $('.footer_sale_total').html(__currency_trans_from_en(footer_sale_total));

                $('.footer_payment_status_count').html(__count_status(data, 'payment_status'));
                $('.service_type_count').html(__count_status(data, 'types_of_service_name'));
                $('.payment_method_count').html(__count_status(data, 'payment_methods'));
            },
            createdRow: function(row, data, dataIndex) {
                $(row).find('td:eq(6)').attr('class', 'clickable_td');
            }
        });

        // Location change handler
        $(document).on('change', '#sell_list_filter_location_id', function() {
            var locationId = $(this).val();

            // Reset site and unit selections
            $('#sell_list_filter_site_id').val('').trigger('change');
            $('#sell_list_filter_unit_id').val('').trigger('change');

            if (locationId) {
                getSites();
                // Reload table with location filter
                sell_table.ajax.reload();
            }
        });

        // Site change handler
        $(document).on('change', '#sell_list_filter_site_id', function() {
            getUnits();
            // Reset business unit selection
            $('#sell_list_filter_unit_id').val('').trigger('change.select2');
        });

        // Unit change handler
        $(document).on('change', '#sell_list_filter_unit_id', function() {
            var unitId = $(this).val();
            if (unitId === 'all') {
                var currentUrl = new URL(window.location.href);
                currentUrl.searchParams.delete('business_units_id');
                window.history.pushState({}, '', currentUrl);
            }
            sell_table.ajax.reload();
        });

        // Other filters change handler
        $(document).on('change',
            '#sell_list_filter_customer_id, #sell_list_filter_payment_status, #created_by, #sales_cmsn_agnt, #service_staffs, #shipping_status, #sell_list_filter_source',
            function() {
                sell_table.ajax.reload();
            });

        // Helper function to get sites
        function getSites() {
            var data = {
                entities_id: $('#sell_list_filter_location_id').val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#sell_list_filter_site_id').html(result);
                }
            });
        }

        // Helper function to get units
        function getUnits(formType = null) {
            var locationId = $("#sell_list_filter_location_id").val();
            var siteId = $("#sell_list_filter_site_id").val();

            if (!locationId) {
                var $unitSelect = $('select#sell_list_filter_unit_id');
                $unitSelect.html('<option value="">' + __('Business Units') + '</option><option value="all">' + __('All') + '</option>');
                $unitSelect.prop('disabled', true).trigger('change');
                return;
            }

            var data = {
                sites_id: siteId,
                entities_id: locationId
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    var $unitSelect = $('select#sell_list_filter_unit_id');
                    $unitSelect.prop('disabled', false);

                    // Add default and All options
                    var options = '<option value="">' + __('Business Units') + '</option>';
                    options += '<option value="all">' + __('All') + '</option>';
                    options += result;

                    $unitSelect.html(options);
                }
            });
        }

        // Subscription handler
        $('#only_subscriptions').on('ifChanged', function(event) {
            sell_table.ajax.reload();
        });
    });
</script>