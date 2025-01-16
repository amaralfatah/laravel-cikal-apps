@extends('layouts.app')

@section('title', __('lang_v1.create_import_tuition'))

@section('content')
	@include('tuition.partials.nav')

	<!-- Main content -->
	<section class="content no-print">
		<div class='row'>
			{!! Form::open(['url' => action([\App\Http\Controllers\Tuition\ImportController::class, 'store']), 'method' => 'post', 'files' => true]) !!}
			<div class='col-md-12'>
				@component('components.widget', ['class' => 'box-solid', 'title' => 'Location'])
					<div class="row">
						<div class="col-md-3">
							<div class="form-group">
								{!! Form::label('location_id', __('Business Entities') . ':*') !!}
								{!! Form::select('location_id', $businessLocations, null, [
									'class' => 'form-control select2',
									'required',
									'placeholder' => __('messages.please_select'),
								]) !!}
							</div>
						</div>

						<div class="col-md-3">
							<div class="form-group">
								{!! Form::label('sites_id', __('Business Sites') . ':') !!}
								{!! Form::select('sites_id', $businessSites, null, [
									'class' => 'form-control select2',
									'placeholder' => __('messages.please_select'),
								]) !!}
							</div>
						</div>

						<div class="col-md-3">
							<div class="form-group">
								{!! Form::label('units_id', __('Business Units') . ':') !!}
								{!! Form::select('units_id', $businessUnits, null, [
									'class' => 'form-control select2',
									'placeholder' => __('messages.please_select'),
								]) !!}
							</div>
						</div>
						<div class='row'>
							<div class=col-md-3>
								<div class="form-group">
									{!! Form::label('enrollment_files', __('lang_v1.upload_documents')) !!}
									{!! Form::file('enrollment_files', ['class' => 'form-control-file']) !!}
								</div>
							</div>
						{!! Form::submit('Upload', ['class' => 'btn btn-primary']) !!}
							<a href="{{ asset('files/import_tuition_template.xlsx') }}" class="btn btn-success"
							   download><i class="fa fa-download"></i> @lang('lang_v1.download_template_file')</a>
						</div>
					</div>
					{!! Form::close() !!}
				@endcomponent
			</div>
		</div>
		<div class='row'>
			<div class='col-md-6'>
				@component('components.widget', ['class' => 'box-solid', 'title' => 'Import'])
					<table id="table-payment-budget" class="table table-striped table-condensed table-hover">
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
							<th>Discounts Annual Tuition Fee</th>
							<th>Discounts Others</th>
							<th>Invoice Date</th>
							<th>Invoice Number</th>
							<th>Due Date</th>
							<th>Invoice Amount</th>
							<th>Invoice Type</th>
							<th>Period</th>
						</tr>
						</thead>
						<tbody>
						@foreach($transactions as $transaction)
							<tr>
								<td>{{ $transaction->student_id ?? '-' }}</td>
								<td>{{ $transaction->student_name ?? '-' }}</td>
								<td>{{ $transaction->academic_year ?? '-' }}</td>
								<td>{{ $transaction->school_location ?? '-' }}</td>
								<td>{{ $transaction->alias_school ?? '-' }}</td>
								<td>{{ $transaction->bu_name ?? '-' }}</td>
								<td>{{ $transaction->grade ?? '-' }}</td>
								<td>{{ $transaction->payment_term ?? '-' }}</td>
								<td>{{ number_format($transaction->discount_ctm, 2) }}</td>
								<td>{{ number_format($transaction->discounts_siblings, 2) }}</td>
								<td>{{ number_format($transaction->discounts_marketing, 2) }}</td>
								<td>{{ number_format($transaction->discounts_annual, 2) }}</td>
								<td>{{ number_format($transaction->discounts_others, 2) }}</td>
								<td>{{ $transaction->invoice_date ? \Carbon\Carbon::parse($transaction->invoice_date)->format('Y-m-d') : '-' }}</td>
								<td>{{ $transaction->invoice_no ?? '-' }}</td>
								<td>{{ $transaction->due_date ? \Carbon\Carbon::parse($transaction->due_date)->format('Y-m-d') : '-' }}</td>
								<td>{{ number_format($transaction->invoice_amount, 2) }}</td>
								<td>{{ $transaction->invoice_type ?? '-' }}</td>
								<td>{{ $transaction->period ?? '-' }}</td>
							</tr>
						@endforeach
						</tbody>
					</table>
				@endcomponent
			</div>
			<div class='col-md-6'>
				@component('components.widget', ['class' => 'box-solid', 'title' => __('lang_v1.instruction')])
					<table class="table table-condensed">
						<tr>
							<td>1.</td>
							<td>@lang('lang_v1.upload_data_in_excel_format')</td>
						</tr>
						<tr>
							<td>2.</td>
							<td>@lang('lang_v1.choose_location_and_group_by')</td>
						</tr>
						<tr>
							<td>3.</td>
							<td>@lang('lang_v1.map_columns_with_respective_sales_fields')</td>
						</tr>
						<tr>
							<td>4.</td>
							<td>
								<table class="table table-striped table-slim">
									<tr>
										<th>@lang('lang_v1.importable_fields')</th>
										<th>@lang('lang_v1.instructions')</th>
									</tr>
									@foreach($importFields as $key => $value)
										<tr>
											<td>
												{{$value['label']}}
											</td>
											<td>
												<small>{{$value['instruction'] ?? ''}}</small>
											</td>
										</tr>
									@endforeach
								</table>
							</td>
						</tr>
					</table>
				@endcomponent
			</div>
		</div>
		<div class="modal fade whatsapp_add_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
		<div class="modal fade whatsapp_edit_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
	</section>
	<!-- /.content -->
@stop

@section('javascript')
	<script type="text/javascript">
		$(document).ready(function() {
			// Date range picker initialization
			$('#payment_list_filter_date_range').daterangepicker(
					dateRangeSettingsMonthly,
					function(start, end) {
						$('#payment_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
						tuition_table.ajax.reload();
					}
			);

			// Clear date filter
			$('#payment_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
				$('#payment_list_filter_date_range').val('');
				tuition_table.ajax.reload();
			});


			// Handle location change
			$(document).on('change', '#payment_list_filter_location_id', function() {
				getSites();
			});

			// Handle site change
			$(document).on('change', '#payment_list_filter_site_id', function() {
				getUnits();
				tuition_table.ajax.reload();
			});

			// Handle unit and source changes
			$(document).on('change',
					'#payment_list_filter_unit_id, #payment_list_filter_source',
					function() {
						tuition_table.ajax.reload();
					});

			// Function to get sites based on location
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
						tuition_table.ajax.reload();
					}
				});
			}

			// Function to get units based on site
			function getUnits() {
				var data = {
					sites_id: $("#payment_list_filter_site_id").val(),
					entities_id: $("#payment_list_filter_location_id").val()
				};

				$.ajax({
					method: 'GET',
					url: '/business-units/get-units',
					dataType: 'html',
					data: data,
					success: function(result) {
						$('select#payment_list_filter_unit_id').html(result);
						tuition_table.ajax.reload();
					}
				});
			}

			// Show budget details when clicked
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

			// Status form submission handler
			$(document).on('submit',
					'form#update_status_form, form#update_status_form_creator, ' +
					'form#update_status_form_owner, form#update_status_form_controller',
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
									tuition_table.ajax.reload();
								} else {
									toastr.error(result.msg);
								}
							}
						});
					});
		});
	</script>
@endsection