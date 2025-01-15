@extends('layouts.app')

@section('title', __('tax_rate.tax_rates'))

@section('content')

    @include('tax_rate.partials.nav')

    <section class="content">
        <div class="row" style="margin-bottom: 24px;">
            <!-- ./col -->
            <div class="col-lg-6 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-gray">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Tax Success</p>
                    </div>
                    <div class="icon">
                        <i>{{ $countTransactionWithTaxId }}</i>
                    </div>
                </div>
            </div>
            <!-- ./col -->

            <div class="col-lg-6 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-gray">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Tax Pending</p>
                    </div>
                    <div class="icon">
                        <i>{{ $countTransactionWithoutTaxId }}</i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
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
                                @if (empty($only) || in_array('tax_list_filter_location_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_location_id', __('Business Entities') . ':') !!}
                                            {!! Form::select('tax_list_filter_location_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('Business Entities'),
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('tax_list_filter_site_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_site_id', __('Business Sites') . ':') !!}
                                            {!! Form::select('tax_list_filter_site_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('Business Sites'),
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('tax_list_filter_unit_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_unit_id', __('Business Units') . ':') !!}
                                            {!! Form::select('tax_list_filter_unit_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('Business Units'),
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('fta_status', $only))
                                    <div class="col-md-6">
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
                                @if (empty($only) || in_array('tax_list_filter_date_range', $only))
                                    <div class="col-md-6">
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
                                <!-- Filter VAT -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('vat_filter', __('VAT') . ':') !!}
                                        {!! Form::select('vat_filter', 
                                            [
                                                '' => __('All VAT'),
                                                'yes' => 'Yes',
                                                'no' => 'No'
                                            ],
                                            null,
                                            [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'data-placeholder' => __('All VAT'),
                                                'data-allow-clear' => 'true'
                                            ]
                                        ) !!}
                                    </div>
                                </div>

                                <!-- Filter Withholding Tax Description -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('withholding_tax_id', __('Withholding Tax') . ':') !!}
                                        {!! Form::select(
                                            'withholding_tax_id',
                                            ['' => __('All Withholding Tax')] + $withholding_taxes,
                                            null,
                                            [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'data-placeholder' => __('Select Withholding Tax'),
                                                'data-allow-clear' => 'true'
                                            ]
                                        ) !!}
                                    </div>
                                </div>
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
                            <table id="tax-budget-table" class="table table-striped table-condensed table-hover">
                                <thead>
                                    <tr>
                                        <th>Budget No</th>
                                        <th>Amount</th>
                                        <th>status</th>
                                        <th>{{ __('Tax Selection') }}</th>
                                        <th>Chart of Account</th>
                                        <th>Date</th>
                                        <th>Requiring attention</th>
                                        <th>{{ __('Payment status') }}</th>
                                        <th>Business Entities</th>
                                        <th>Business Sites</th>
                                        <th>Business Units</th>
                                        <th>Budget Type</th>
                                        <th>{{ __('Approve by creator') }}</th>
                                        <th>{{ __('Approve by owner') }}</th>
                                        <th>{{ __('Approve by controller') }}</th>
                                        <th>{{ __('Reported Documents') }}</th>
                                        <th>Note Needs Correction</th>
                                        <th>Invoice Type</th>
                                        <th>Added By</th>
                                        <th>{{ __('Vendor Name') }}</th>
                                        <th>{{ __('Vendor Email') }}</th>
                                        <th>{{ __('Vendor Phone Number') }}</th>
                                        <th>{{ __('Vendor Tax Number') }}</th>
                                        <th>{{ __('Vendor Bank Name') }}</th>
                                        <th>{{ __('Vendor Bank No') }}</th>
                                        <th>{{ __('Vendor Bank Account Holder') }}</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                                    budget_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                                $('form#fta_set_status button[type="submit"]').prop(
                                    'disabled', false);
                            },
                        });
                    });
            });

            //Date range as a button
            $('#tax_list_filter_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function(start, end) {
                    $('#tax_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(
                        moment_date_format));
                    budget_table.ajax.reload();
                }
            );

            $('#tax_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#tax_list_filter_date_range').val('');
                budget_table.ajax.reload();
            });

            $('#withholding_tax_id').on('change', function() {
                budget_table.ajax.reload();
            });

            $('#vat_filter').on('change', function() {
                budget_table.ajax.reload();
            });


            budget_table = $('#tax-budget-table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                width: '100%',
                ajax: {
                    url: '/tax-rates/budget-request-table',
                    data: function(d) {
                        if ($('#tax_list_filter_date_range').val()) {
                            var start = $('#tax_list_filter_date_range').data('daterangepicker')
                                .startDate.format('YYYY-MM-DD');
                            var end = $('#tax_list_filter_date_range').data('daterangepicker').endDate
                                .format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }
                        d.is_direct_sale = 1;

                        d.business_sites_id = $('#tax_list_filter_site_id').val();
                        d.location_id = $('#tax_list_filter_location_id').val();
                        d.business_units_id = $('#tax_list_filter_unit_id').val();
                        d.fta_status = $('#fta_status').val();
                        d.withholding_tax_id = $('#withholding_tax_id').val();
                        d.vat_filter = $('#vat_filter').val();

                        if ($('#tax_list_filter_source').length) {
                            d.source = $('#tax_list_filter_source').val();
                        }

                        d = __datatable_ajax_callback(d);
                    },
                },
                columns: [{
                        data: 'budget_no',
                        name: 'budget_no'
                    },
                    // { data: 'amount', name: 'budget_requests.amount' },
                    {
                        data: 'final_total',
                        name: 'tc.final_total'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'tax_rate_name',
                        name: 'tr.tax_object_desc'
                    },
                    {
                        data: 'coa_name',
                        name: 'budget_requests.coa'
                    },
                    {
                        data: 'date',
                        name: 'budget_requests.created_at'
                    },
                    {
                        data: 'payment_type',
                        name: 'budget_requests.payment_type'
                    },
                    {
                        data: 'status_payment',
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
                        data: 'budget_type_name',
                        name: 'bt.name',
                        orderaable: false,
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
                        data: 'report_documents',
                        name: 'bc.color'
                    },
                    {
                        data: 'note_fta',
                        name: 'budget_requests.note_fta'
                    },
                    {
                        data: 'invoice_type_name',
                        name: 'it.name',
                        orderaable: false,
                    },
                    {
                        data: 'added_by',
                        name: 'users.first_name'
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
                    {
                        data: 'desc',
                        name: 'budget_requests.desc'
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
                budget_table.ajax.reload();
            });

            $('#filter-card').on('change', '#fta_status', function() {
                budget_table.ajax.reload();
            });

            $(document).on('change', '#tax_list_filter_source', function() {
                budget_table.ajax.reload();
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
                            reloadDataTable()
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
                console.log(url);
            });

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
                    })
                })
        })
    </script>
@endsection
