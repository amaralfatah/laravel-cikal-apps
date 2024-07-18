@extends('layouts.app')
@section('title', __('tax_rate.tax_rates'))

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header no-print">
        <section class="content-header">
            <h1>{{ __('Tax System') }}
                {{-- <small>@lang( 'tax_rate.dashboard' )</small> --}}

            </h1>
            @include('layouts.nav')

        </section>
    </section>


    <section class="content" style="min-height:120px;margin-bottom: -37px;">
        <div class="row col-md-12" style="padding: 0px;">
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
    </section>
    <section class="content" style="min-height:110px">
        @component('components.filters', ['title' => __('report.filters')])
            @include('tax_rate.partials.tax_list_filters')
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
            <div class="col-sm-12" style='padding-top: 5% !important;'>
                <div class="row">
                    <div class="table-responsive tbl-own">
                        <table id="table-tax-budget" class="table table-striped table-condensed table-hover">
                            <thead>
                                <tr>
                                    <th>Budget No</th>
                                    <th>Amount</th>
                                    <th>status</th>
                                    <th>{{ __('Tax Selection') }}</th>
                                    <th>Budget Type</th>
                                    <th>Invoice Type</th>
                                    <th>CoA</th>
                                    <th>Date</th>
                                    <th>Added By</th>
                                    <th>Requiring attention</th>
                                    <th>Note Needs Correction</th>
                                    <th>{{ __('Approve by creator') }}</th>
                                    <th>{{ __('Approve by owner') }}</th>
                                    <th>{{ __('Approve by controller') }}</th>
                                    <th>{{ __('Reported Documents') }}</th>
                                    <th>{{ __('Payment status') }}</th>
                                    <th>Business Entities</th>
                                    <th>Business Sites</th>
                                    <th>Business Units</th>
                                    <th>Description</th>
                                    <th>Invoice</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        @endcomponent
    </section>

    <!-- Main content -->
    <section class="content" style="padding-top: 0px">
        <div class="row">

        </div>
    </section>

    <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade fta_modal" id="fta_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade verify_status" id="verify_status" role="dialog" aria-labelledby="gridSystemModalLabel"></div>


@stop

@section('javascript')
    <script>
        $(document).ready(function() {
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
            budget_table = $('#table-tax-budget').DataTable({
                processing: true,
                serverSide: true,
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
                        // data: 'budget_type',
                        // name: 'budget_requests.budget_type'
                        data: 'budget_type_name',
                        name: 'bt.name',
                        orderaable: false,
                        // searchable: false,
                    },
                    {
                        // data: 'budget_type',
                        // name: 'budget_requests.budget_type'
                        data: 'invoice_type_name',
                        name: 'it.name',
                        orderaable: false,
                        // searchable: false,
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
                        data: 'added_by',
                        name: 'users.first_name'
                    },
                    {
                        data: 'payment_type',
                        name: 'budget_requests.payment_type'
                    },
                    {
                        data: 'note_fta',
                        name: 'budget_requests.note_fta'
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
                            return data ? data : 'Multiple Unit';
                        }
                    },
                    {
                        data: 'desc',
                        name: 'budget_requests.desc'
                    },
                    {
                        data: 'invoice_type',
                        name: 'budget_requests.invoice_type'
                    },
                ],
            });

            $(document).on('change', '#tax_list_filter_location_id', function() {
                getSites();
            });

            $(document).on('change', '#tax_list_filter_site_id', function() {
                getUnits();
                getUnits('_checkbox');
            });

            $(document).on('change',
                '#tax_list_filter_unit_id,' +
                '#tax_list_filter_source,' +
                '#tax_list_filter_site_id,' +
                '#tax_list_filter_location_id',
                function() {
                    budget_table.ajax.reload();
                });

            function getSites() {
                var data = {
                    entities_id: $("#tax_list_filter_location_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#tax_list_filter_site_id').html(result);
                    }
                });
            }

            function getUnits(formType = null) {
                var data = {
                    sites_id: $("#tax_list_filter_site_id").val(),
                    entities_id: $("#tax_list_filter_location_id").val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#tax_list_filter_unit_id').html(result);
                    }
                });
            }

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

@section('css')

@endsection
