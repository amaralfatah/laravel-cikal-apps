@extends('layouts.app')

@section('title', __('e-Budgeting'))

@section('content')
    @include('budgeting::layouts.nav')

    <section class="content no-print">
        <div class="row">
            <div class="col-md-12" style="margin-bottom: 24px">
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
                                @if (empty($only) || in_array('tax_list_filter_location_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_location_id', __('Business Entities') . ':') !!}
                                            {!! Form::select('tax_list_filter_location_id', [], null, [
                                                'class' => 'form-control',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('tax_list_filter_site_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_site_id', __('Business Sites') . ':') !!}
                                            {!! Form::select('tax_list_filter_site_id', [], null, [
                                                'class' => 'form-control',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('tax_list_filter_unit_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_unit_id', __('Business Units') . ':') !!}
                                            {!! Form::select('tax_list_filter_unit_id', [], null, [
                                                'class' => 'form-control',
                                                'style' => 'width:100%',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('fta_filter_payment_method', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('fta_filter_payment_method', __('Payment Type') . ':') !!}
                                            {!! Form::select(
                                                'fta_filter_payment_method',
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
                                                    'data-placeholder' => __('All Payment Types'),
                                                    'data-allow-clear' => 'true',
                                                ],
                                            ) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('fta_status', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('fta_status', __('Status') . ':') !!}
                                            {!! Form::select('fta_status', array_merge(['' => __('All Statuses')], $ftaStatus->toArray()), null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'data-placeholder' => __('All Statuses'),
                                                'data-allow-clear' => 'true',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('budget_type', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('budget_type', __('Budget Type') . ':') !!}
                                            {!! Form::select('budget_type', array_merge(['' => __('All Budget Types')], $budgetType), null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('messages.all'),
                                                'data-placeholder' => __('All Budget Types'),
                                                'data-allow-clear' => 'true',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('tax_list_filter_date_range', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_date_range', __('report.date_range') . ':') !!}
                                            {!! Form::text('tax_list_filter_date_range', null, [
                                                'placeholder' => __('lang_v1.select_a_date_range'),
                                                'class' => 'form-control app-daterange-picker',
                                                'readonly',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (!empty($sources))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_source', __('lang_v1.sources') . ':') !!}
                                            {!! Form::select('tax_list_filter_source', $sources, null, [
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
                        <div style="margin-top: 24px;">
                            <table id="advance" class="table table-striped table-condensed table-hover">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>@lang('budgeting::general.budget_no')</th>
                                        <th>@lang('budgeting::general.budget_type')</th>
                                        <th>@lang('budgeting::core.status')</th>
                                        <th>invoice type</th>
                                        <th>@lang('business.business_units')</th>
                                        <th>@lang('essentials::lang.employee')</th>
                                        <th>@lang('lang_v1.email_address')</th>
                                        <th>@lang('lang_v1.description')</th>
                                        <th>Note Incomplete</th>
                                        <th>Note Needs Correction</th>
                                        <th>@lang('lang_v1.documents')</th>
                                        <th>@lang('lang_v1.date')</th>
                                        <th>Payment Method</th>
                                        <th>Actual</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true"
        data-backdrop="static" data-keyboard="false"></div> --}}

    <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>

    <div class="modal fade fta_modal" id="fta_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>

    <div class="modal fade verify_status" id="verify_status" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
@stop

@section('javascript')
    <script>
        function initFilterEntitySelect2() {
            $('#filter-card #tax_list_filter_location_id').select2({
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
            const entityId = $('#tax_list_filter_location_id').val();

            $('#filter-card #tax_list_filter_site_id').select2({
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
            const entityId = $('#tax_list_filter_location_id').val();
            const siteId = $('#tax_list_filter_site_id').val();

            $('#tax_list_filter_unit_id').select2({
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

            $('#tax_list_filter_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function(start, end) {
                    $('#tax_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(
                        moment_date_format));
                    advance_table.ajax.reload();
                },
            );

            $('#tax_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#tax_list_filter_date_range').val('');
                advance_table.ajax.reload();
            });

            const advance_table = $('#advance').DataTable({
                width: '100%',
                processing: true,
                serverSide: true,
                pageLength: 10,
                scrollX: true,
                autoWidth: true,
                ajax: {
                    url: '/budget/dataVerification',
                    data: function(d) {
                        if ($('#tax_list_filter_date_range').val()) {
                            var start = $('#tax_list_filter_date_range').data('daterangepicker')
                                .startDate.format('YYYY-MM-DD');
                            var end = $('#tax_list_filter_date_range').data('daterangepicker').endDate
                                .format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                            d.is_advance = 1;
                        }
                        d.is_direct_sale = 1;
                        d.business_sites_id = $('#tax_list_filter_site_id').val();
                        d.location_id = $('#tax_list_filter_location_id').val();
                        d.business_units_id = $('#tax_list_filter_unit_id').val();
                        d.fta_filter_payment_method = $('#fta_filter_payment_method').val();
                        d.budget_type = $('#budget_type').val();
                        d.status = $('#fta_status').val();

                        if ($('#tax_list_filter_source').length) {
                            d.source = $('#tax_list_filter_source').val();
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
                        // data: 'budget_type',
                        // name: 'budget_requests.budget_type'
                        data: 'budget_type_name',
                        name: 'bt.name',
                        orderable: false,
                    },
                    {
                        data: 'status',
                        name: 'status',
                        search: false
                    },
                    {
                        data: 'invoice_type_name',
                        name: 'it.name',
                    },
                    {
                        data: 'units_name',
                        // name: 'bu.name',
                        name: 'units_name',
                        // searchable: false,
                        render: function(data, type, row, meta) {
                            return data ? data : 'Multiple Unit';
                        }
                    },
                    {
                        data: 'added_by',
                        name: 'budget_requests.created_by'
                    },
                    {
                        data: 'email',
                        name: 'users.email'
                    },
                    {
                        data: 'desc',
                        name: 'budget_requests.desc'
                    },
                    {
                        data: 'note_incomplete',
                        name: 'budget_requests.note_incomplete'
                    },
                    {
                        data: 'note_fta',
                        name: 'budget_requests.note_fta'
                    },
                    {
                        data: 'reported_document',
                        name: 'tc.document',
                        search: false
                    },
                    {
                        data: 'date',
                        name: 'budget_requests.created_at'
                    },
                    {
                        data: 'payment_method',
                        name: 'budget_requests.created_at'
                    },
                    {
                        data: 'actual',
                        name: 'tc.final_total_custom',
                        search: false
                    },
                    // {
                    //     data: 'actual',
                    //     name: 'tc.final_total',
                    //     search: false
                    // },
                    {
                        data: 'amount',
                        name: 'budget_requests.amount'
                    },
                ],
            });

            $('#filter-card').on('change', '#tax_list_filter_location_id', function() {
                $('#filter-card #tax_list_filter_site_id').val(null).trigger('change');
                $('#filter-card #tax_list_filter_site_id').empty();
                initFilterSiteSelect2();
            });

            $('#filter-card').on('change', '#tax_list_filter_site_id', function() {
                $('#filter-card #tax_list_filter_unit_id').val(null).trigger('change');
                $('#filter-card #tax_list_filter_unit_id').empty();
                initFilterUnitSelect2();
            });

            $('#filter-card').on('change', '#tax_list_filter_unit_id', function() {
                advance_table.ajax.reload();
            });

            $('.fta_modal').on('shown.bs.modal', function(e) {
                $('form#fta_set')
                    .submit(function(e) {
                        e.preventDefault();
                        $.ajax({
                            method: 'POST',
                            url: $('form#fta_set').attr('action'),
                            dataType: 'json',
                            data: $('form#fta_set').serialize(),
                            success: function(result) {
                                if (result.success == true) {
                                    $('div.fta_modal').modal('hide');
                                    toastr.success(result.msg);
                                    advance_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                                $('form#fta_set button[type="submit"]').prop('disabled',
                                    false);
                            },
                        });
                    });
            });

            $('.verify_status').on('shown.bs.modal', function(e) {
                $('form#fta_set_status')
                    .submit(function(e) {
                        e.preventDefault();
                        $.ajax({
                            method: 'PUT',
                            url: $('form#fta_set_status').attr('action'),
                            dataType: 'json',
                            data: $('form#fta_set_status').serialize(),
                            success: function(result) {
                                if (result.success == true) {
                                    $('div.verify_status').modal('hide');
                                    toastr.success(result.msg);
                                    advance_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                                $('form#fta_set_status button[type="submit"]').prop(
                                    'disabled', false);
                            },
                        });
                    });
            });

            $(document).on('change', '#payment_list_filter_site_id', function() {
                getUnits();
                getUnits('_checkbox');
            });

            $(document).on('change',
                '#fta_filter_payment_method,' +
                '#budget_type,' +
                '#fta_status,' +
                '#tax_list_filter_source',
                function() {
                    advance_table.ajax.reload();
                },
            );

            $(document).on('click', '.upload_documents', function() {
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function(result) {
                        $('#status_modal').html(result).modal('show');
                    },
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
                    },
                });
            });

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
                            advance_table.ajax().reload();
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
                advance_table.ajax.reload();
            });

            $(document).on('submit',
                'form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ',
                function(e) {
                    e.preventDefault();
                    const data = $(this).serialize();
                    const ladda = Ladda.create(document.querySelector('.ladda-button'));
                    ladda.start();
                    $.ajax({
                        method: $(this).attr('method'),
                        url: $(this).attr('action'),
                        dataType: 'json',
                        data: data,
                        success: function(result) {
                            ladda.stop();
                            if (result.success === true) {
                                $('#status_modal').modal('hide');
                                if (result.msg) {
                                    toastr.success(result.msg);
                                }
                                advance_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                });
        });
    </script>
@endsection
