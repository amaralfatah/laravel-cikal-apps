@extends('layouts.app')

@section('title', __('enrollmentmanagements::lang.create_import_enrollment_invoice'))

@section('content')
	@include('enrollmentmanagements::layouts.nav')
	<!-- Content Header (Page header) -->
	<!-- Main content -->
	<section class="content no-print">
		<div class='row'>
			{!! Form::open(['url' => action([\Modules\EnrollmentManagements\Http\Controllers\ImportController::class, 'storeinvoice']), 'method' => 'post', 'files' => true]) !!}
			<div class='col-md-12'>
				@component('components.widget', ['class' => 'box-solid', 'title' => 'Import Invoice'])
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
									{!! Form::label('invoice_file', __('lang_v1.upload_documents')) !!}
									{!! Form::file('invoice_file', ['class' => 'form-control-file']) !!}
								</div>
							</div>
						{!! Form::submit('Upload', ['class' => 'btn btn-primary']) !!}
							<a href="{{ asset('files/template_enrollment_invoice.xlsx') }}" class="btn btn-success" download><i class="fa fa-download"></i> @lang('lang_v1.download_template_file')</a>
						</div>
					</div>
					{!! Form::close() !!}
				@endcomponent
			</div>
		</div>
		<div class='row'>
			<div class='col-md-6'>
				@component('components.widget', ['class' => 'box-solid', 'title' => 'Import'])
				@if(session('imported_data'))
				<div class="table-responsive">
					<table class="table table-bordered table-striped">
						<thead>
							<tr>
								<th>Registration ID</th>
								<th>Academic Year</th>
								<th>School Location</th>  
								<th>Alias School</th>
								<th>Grade</th>
								<th>Student Name</th>
								<th>Student Status</th>
								<th>PIC Membership</th>
								<th>Package</th>
								<th>Total Enrollment</th>
								<th>Invoice Date</th>
								<th>Due Date</th>
								<th>Invoice Amount</th>
								<th>Installment</th>
							</tr>
						</thead>
						<tbody>
							@foreach(session('imported_data') as $row)
							<tr>
								<td>{{ $row['registration_id'] }}</td>
								<td>{{ $row['academic_year'] }}</td>
								<td>{{ $row['school_location'] }}</td>
								<td>{{ $row['alias_school'] }}</td>
								<td>{{ $row['grade'] }}</td>
								<td>{{ $row['student_name'] }}</td>
								<td>{{ $row['student_status'] }}</td>
								<td>{{ $row['pic_membership'] }}</td>
								<td>{{ $row['package'] }}</td>
								<td>{{ number_format($row['total_enrollment'], 2) }}</td>
								<td>{{ $row['invoice_date'] }}</td>
								<td>{{ $row['due_date'] }}</td>
								<td>{{ number_format($row['invoice_amount'], 2) }}</td>
								<td>{{ $row['installment'] }}</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
				@endif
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
										<th>Field Name</th>
										<th>Instructions</th>
									</tr>
									<tr>
										<td>Registration ID</td>
										<td><small>Required. Must match with existing registration number in enrollment management</small></td>
									</tr>
									<tr>
										<td>Academic Year</td>
										<td><small>Required. Format: YYYY-YYYY (e.g. 2023-2024)</small></td>
									</tr>
									<tr>
										<td>School Location</td>
										<td><small>Required. Must match with available school location list</small></td>
									</tr>
									<tr>
										<td>Alias School</td>
										<td><small>Required. School alias or branch name</small></td>
									</tr>
									<tr>
										<td>Business Unit</td>
										<td><small>Required. Must match with registered business unit</small></td>
									</tr>
									<tr>
										<td>Student Name</td>
										<td><small>Required. Full name as registered</small></td>
									</tr>
									<tr>
										<td>Student Status</td>
										<td><small>Required. Values: New/Existing</small></td>
									</tr>
									<tr>
										<td>PIC Membership</td>
										<td><small>Optional. PIC name for membership</small></td>
									</tr>
									<tr>
										<td>Apply For Grade</td>
										<td><small>Required. Grade level student is applying for</small></td>
									</tr>
									<tr>
										<td>Package</td>
										<td><small>Required. Must match with available package list</small></td>
									</tr>
									<tr>
										<td>Total Enrollment</td>
										<td><small>Required. Numeric value with 2 decimal places max</small></td>
									</tr>
									<tr>
										<td>Invoice Date</td>
										<td><small>Required. Format: DD/MM/YYYY or YYYY-MM-DD</small></td>
									</tr>
									<tr>
										<td>Due Date</td>
										<td><small>Required. Format: DD/MM/YYYY or YYYY-MM-DD</small></td>
									</tr>
									<tr>
										<td>Invoice Amount</td>
										<td><small>Required. Numeric value with 2 decimal places max</small></td>
									</tr>
									<tr>
										<td>Installment</td>
										<td><small>Optional. Payment installment information</small></td>
									</tr>
									<tr>
										<td>MKT Discount 1</td>
										<td><small>Optional. First marketing discount name/code</small></td>
									</tr>
									<tr>
										<td>MKT Discount 1 Amount</td>
										<td><small>Optional. Numeric value with 2 decimal places max</small></td>
									</tr>
									<tr>
										<td>MKT Discount 2</td>
										<td><small>Optional. Second marketing discount name/code</small></td>
									</tr>
									<tr>
										<td>MKT Discount 2 Amount</td>
										<td><small>Optional. Numeric value with 2 decimal places max</small></td>
									</tr>
									<tr>
										<td>CTM Discount</td>
										<td><small>Optional. CTM discount name/code</small></td>
									</tr>
									<tr>
										<td>CTM Discount Amount</td>
										<td><small>Optional. Numeric value with 2 decimal places max</small></td>
									</tr>
									<tr>
										<td>Other Discount</td>
										<td><small>Optional. Other discount name/description</small></td>
									</tr>
									<tr>
										<td>Other Discount Amount</td>
										<td><small>Optional. Numeric value with 2 decimal places max</small></td>
									</tr>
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
	@section('javascript')
		<script type="text/javascript">
            $(document).ready(function() {

                $(document).on('change', '#location_id', function() {

                    getSites();
                });

                $(document).on('change', '#sites_id', function() {
                    getUnits();
                });
            });

            function getSites() {
                var data = {
                    entities_id: $('#location_id').val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        console.log(result);
                        $('select#sites_id').html(result);
                    },
                    error: function(error) {
                        console.error('Error fetching sites_id:', error);
                    },
                });
            }

            function getUnits() {
                var data = {
                    sites_id: $('#sites_id').val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#units_id').html(result);
                    },
                });
            }
		</script>
	@endsection
@stop