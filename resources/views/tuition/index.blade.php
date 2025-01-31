@extends('layouts.app')
@section('title', __( 'lang_v1.tuition_dashboard' ))

@section('content')

    @include('tuition.partials.nav')

    <section class="content">
        <div class="row" style="margin-bottom: 24px;">
            <div class="col-lg-6 col-xs-6">
                <div class="small-box" style='background-color: #eee !important; border-radius: 15px'>
                    <div class="inner">
                        <h4><strong class='text-white'>
                                <span class="no_charts_of_account">{{ $countPaymentDue }}</span>
                            </strong></h4>
                        <p>Total Payment Due</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-clock" style="margin-top: 8px"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-xs-6">
                <div class="small-box" style='background-color: #eee !important; border-radius: 15px'>
                    <div class="inner">
                        <h4><strong class='text-white'>
                                <span class="no_charts_of_account">{{ $countPaymentPaid }}</span>
                            </strong></h4>
                        <p>Total Payment Paid</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-checkmark-circled" style="margin-top: 8px"></i>
                    </div>
                </div>
            </div>
        </div>

        @component('components.filters', ['title' => __('report.filters')])
            <div class="row">
                @if (empty($only) || in_array('payment_list_filter_location_id', $only))
                    <div class="col-md-6">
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
                    <div class="col-md-6">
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
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('payment_list_filter_unit_id', __('Business Units') . ':') !!}
                            {!! Form::select('payment_list_filter_unit_id', [], null, [
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                            ]) !!}
                        </div>
                    </div>
                @endif

                @if (empty($only) || in_array('payment_list_filter_date_range', $only))
                    <div class="col-md-6">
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
            </div>
        @endcomponent
    </section>

    <!-- Main content -->
    <section class="content">
        @component('components.widget')
            <div class="table-responsive tbl-own" id="enrol">
                <table id="table-tuition"
                       class="table table-striped table-condensed table-hover">
                    <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Academic Year</th>
                        <th>School Location</th>
                        <th>Alias School</th>
                        <th>BU</th>
                        <th>Grade</th>
                        <th>Payment Term</th>
                        <th>Discounts CTM</th>
                        <th>Discounts Siblings</th>
                        <th>Discounts Marketing</th>
                        <th>Discounts Annual</th>
                        <th>Discounts Others</th>
                        <th>Invoice Date</th>
                        <th>Invoice Number</th>
                        <th>Due Date</th>
                        <th>Invoice Amount</th>
                        <th>Invoice Type</th>
                        <th>Period</th>
                    </tr>
                    </thead>
                </table>
            </div>
        @endcomponent
    </section>

    <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade view_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
@stop

@section('javascript')
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    <script type='text/javascript'>

        // aaaaa
        function initFilterEntitySelect2() {
            $('#accordion #payment_list_filter_location_id').select2({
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

            $('#accordion #payment_list_filter_site_id').select2({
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

            table_tuition = $('#table-tuition').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                ajax: {
                    url: '/tuition',
                    data: function(d) {
                        d.location_id = $('#payment_list_filter_location_id').val();
                        d.site_id = $('#payment_list_filter_site_id').val();
                        d.unit_id = $('#payment_list_filter_unit_id').val();
                        d.date_range = $('#payment_list_filter_date_range').val();
                        if($('#payment_list_filter_date_range').val()) {
                            var start = $('#payment_list_filter_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                            var end = $('#payment_list_filter_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }
                    },
                    error: function(xhr, error, thrown) {
                        console.log('Ajax error:', error);
                        console.log('Response:', xhr.responseText);
                    }
                },
                drawCallback: function(settings) {
                    console.log('Data received:', settings.json);
                },
                columnDefs: [
                    { defaultContent: '-', targets: '_all' }, // Handling null values
                ],
                columns: [
                    { data: 'student_id', name: 'student_id' },
                    { data: 'student_name', name: 'student_name' },
                    { data: 'academic_year', name: 'academic_year' },
                    { data: 'location_name', name: 'bl.name' },
                    { data: 'site_name', name: 'bls.name' },
                    { data: 'unit_name', name: 'bu.name' },
                    { data: 'grade', name: 'grade' },
                    { data: 'payment_term', name: 'payment_term' },
                    {
                        data: 'discounts_ctm',
                        render: function(data) {
                            return data ? new Intl.NumberFormat('en-US', {
                                style: 'currency',
                                currency: 'IDR',
                            }).format(data) : '-';
                        },
                    },
                    {
                        data: 'discounts_siblings',
                        render: function(data) {
                            return data ? new Intl.NumberFormat('en-US', {
                                style: 'currency',
                                currency: 'IDR',
                            }).format(data) : '-';
                        },
                    },
                    {
                        data: 'discounts_marketing',
                        render: function(data) {
                            return data ? new Intl.NumberFormat('en-US', {
                                style: 'currency',
                                currency: 'IDR',
                            }).format(data) : '-';
                        },
                    },
                    {
                        data: 'discounts_annual',
                        render: function(data) {
                            return data ? new Intl.NumberFormat('en-US', {
                                style: 'currency',
                                currency: 'IDR',
                            }).format(data) : '-';
                        },
                    },
                    {
                        data: 'discounts_others',
                        render: function(data) {
                            return data ? new Intl.NumberFormat('en-US', {
                                style: 'currency',
                                currency: 'IDR',
                            }).format(data) : '-';
                        },
                    },
                    // format date belum benar: minus 1 hari
                    {
                        data: 'invoice_date',
                        render: function(data) {
                            return data ? moment(data).format('DD/MM/YYYY') : '-';
                        },
                    },
                    { data: 'invoice_number' },
                    // format date belum benar: minus 1 hari
                    {
                        data: 'due_date',
                        render: function(data) {
                            return data ? moment(data).format('DD/MM/YYYY') : '-';
                        },
                    },
                    {
                        data: 'invoice_amount',
                        render: function(data) {
                            return data ? new Intl.NumberFormat('en-US', {
                                style: 'currency',
                                currency: 'IDR',
                            }).format(data) : '-';
                        },
                    },
                    { data: 'invoice_type' },
                    { data: 'period' },
                ],
                language: {
                    processing: 'Loading...',
                    zeroRecords: 'No matching records found',
                },
            });

            // Entity filter change
            $(document).on('change', '#payment_list_filter_location_id', function() {
                $('#payment_list_filter_site_id').val(null).trigger('change');
                $('#payment_list_filter_site_id').empty();
                initFilterSiteSelect2();
                table_tuition.ajax.reload();
            });

// Site filter change
            $(document).on('change', '#payment_list_filter_site_id', function() {
                $('#payment_list_filter_unit_id').val(null).trigger('change');
                $('#payment_list_filter_unit_id').empty();
                initFilterUnitSelect2();
                table_tuition.ajax.reload();
            });

// Unit filter change
            $('#accordion').on('change', '#payment_list_filter_unit_id', function() {
                table_tuition.ajax.reload();
            });

// Date range filter
            $('#payment_list_filter_date_range').on('apply.daterangepicker', function(ev, picker) {
                table_tuition.ajax.reload();
            });


            //Date range as a button
            $('#payment_list_filter_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function(start, end) {
                    $('#payment_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end
                        .format(moment_date_format));
                    table_tuition.ajax.reload();
                }
            );

            $('#payment_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#payment_list_filter_date_range').val('');
                table_tuition.ajax.reload();
            });

            $(document).on('change', '#payment_list_filter_location_id', function() {
                $('#accordion #payment_list_filter_site_id').val(null).trigger('change');
                $('#accordion #payment_list_filter_site_id').empty();
                initFilterSiteSelect2();
            });

            $(document).on('change', '#payment_list_filter_site_id', function() {
                $('#accordion #payment_list_filter_unit_id').val(null).trigger('change');
                $('#accordion #payment_list_filter_unit_id').empty();
                initFilterUnitSelect2();
            });

            $('#accordion').on('change', '#payment_list_filter_unit_id', function() {
                table_tuition.ajax.reload();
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
        });
    </script>
@endsection


