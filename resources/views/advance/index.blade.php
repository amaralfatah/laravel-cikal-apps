@extends('layouts.app')
@section('title', __( 'lang_v1.accountability_menu' ))

@section('content')
	<!-- Content Header (Page header) -->
	<section class="content-header no-print">
		<section class="content-header" style="margin-top: -2%; margin-left: -2%; margin-bottom: -2%;">
			<h1>{{ __('lang_v1.accountability_menu') }}
				<small>@lang( 'lang_v1.accountability_menu' )</small>
			</h1>
		</section>
	</section>

	<div class='col-md-12'>
		<div class='box'>
			<div class='box-body'>
				<section class="content" style="min-height:110px">
			@include('advance.partials.accountabilityFilters')
			@if(!empty($sources))
				<div class="col-md-3">
					<div class="form-group">
						{!! Form::label('tax_list_filter_source',  __('lang_v1.sources') . ':') !!}
						{!! Form::select('tax_list_filter_source', $sources, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
					</div>
				</div>
			@endif
			<div class="col-sm-12" style='padding-top: 5% !important;'>
				<div class="row">
					<div class="table-responsive tbl-own">
						<table id="advance" class="table table-striped table-condensed table-hover">
							<thead>
							<tr>
								<th>@lang('messages.action')</th>
								<th>@lang('lang_v1.documents')</th>
								<th>@lang('lang_v1.date')</th>
								<th>@lang('budgeting::general.budget_no')</th>
								<th>@lang('budgeting::general.budget_type')</th>
								<th>@lang('business.business_units')</th>
								<th>@lang('lang_v1.description')</th>
								<th>@lang('essentials::lang.employee')</th>
								<th>Status</th>
								<th>Actual</th>
								<th>Amount</th>
							</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
	</section>
			</div>
		</div>
	</div>

	<div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
	<div class="modal fade accountability_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>

@stop

@section('javascript')
	<script>

        $(document).on('click', 'a.print-advance', function(e) {
            e.preventDefault();
            var href = $(this).data('href');

            $.ajax({
                method: 'GET',
                url: href,
                dataType: 'json',
                success: function(result) {
                    window.print();
                },
            });
        });

        $(document).ready(function() {
            // -- modal
            $('.accountability_modal').on('shown.bs.modal', function(e) {
                $('form#accountability_set')
                    .submit(function(e) {
                        e.preventDefault();
                        $.ajax({
                            method: 'POST',
                            url: $('form#accountability_set').attr('action'),
                            dataType: 'json',
                            data: $('form#accountability_set').serialize(),
                            success: function(result) {
                                if (result.success == true) {
                                    $('div.accountability_set').modal('hide');
                                    toastr.success(result.msg);
                                    advance_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                                $('form#fta_set button[type="submit"]').prop('disabled', false);
                            },
                        });
                    });
            });

            //Date range as a button
            $('#tax_list_filter_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function(start, end) {
                    $('#tax_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                    advance_table.ajax.reload();
                },
            );
            $('#tax_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#tax_list_filter_date_range').val('');
                advance_table.ajax.reload();
            });
            const advance_table = $('#advance').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/accountability/list-data',
                    data: function(d) {
                        if ($('#tax_list_filter_date_range').val()) {
                            var start = $('#tax_list_filter_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                            var end = $('#tax_list_filter_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                            d.is_advance = 1;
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
                columns: [
                    { data: 'action', name: 'action', search: false },
                    { data: 'reported_document', name: 'tc.document', search: false },
                    { data: 'date', name: 'budget_requests.created_at' },
                    { data: 'budget_no', name: 'budget_no' },
                    { data: 'budget_type', name: 'budget_requests.budget_type' },
                    { data: 'units_name', name: 'bu.name  ', search: false },
                    { data: 'desc', name: 'budget_requests.desc' },
                    { data: 'added_by', name: 'budget_requests.created_by' },
                    { data: 'status', name: 'status', search: false },
                    { data: 'actual', name: 'tc.final_total_custom', search: false },
                    { data: 'amount', name: 'budget_requests.amount' },
                ],
            });

            $(document).on('change', '#tax_list_filter_location_id', function() {
                getSites();
            });

            $(document).on('change', '#payment_list_filter_site_id', function() {
                getUnits();
                getUnits('_checkbox');
            });

            $(document).on('change',
                '#tax_list_filter_unit_id,' +
                '#tax_list_filter_location_id,' +
                '#tax_list_filter_site_id,' +
                '#tax_list_filter_source', function() {
                    advance_table.ajax.reload();
                },
            );

            function getSites() {
                const data = {
                    entities_id: $('#tax_list_filter_location_id').val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#tax_list_filter_site_id').html(result);
                    },
                });
            }

            function getUnits(formType = null) {
                const data = {
                    sites_id: $('#tax_list_filter_site_id').val(),
                    entities_id: $('#tax_list_filter_location_id').val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#tax_list_filter_unit_id').html(result);
                    },
                });
            }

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
                            const evt = new CustomEvent('brandAdded', { detail: result.data });
                            window.dispatchEvent(evt);
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                });
                $('#status_modal').modal('hide');
                advance_table.ajax.reload();
                console.log(url);
            });

            $(document).on('submit', 'form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ', function(e) {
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

@section('css')

@endsection

