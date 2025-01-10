@extends('layouts.app')

@section('title', __('enrollmentmanagements::lang.create_import_enrollment'))

@section('content')
	@include('enrollmentmanagements::layouts.nav')
	<!-- Content Header (Page header) -->
	<!-- Main content -->
	<section class="content no-print">
		<div class='row'>
			{!! Form::open(['url' => action([\Modules\EnrollmentManagements\Http\Controllers\ImportController::class, 'store']), 'method' => 'post', 'files' => true]) !!}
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
							<a href="{{ asset('files/enrollments_template.xlsx') }}" class="btn btn-success" download><i class="fa fa-download"></i> @lang('lang_v1.download_template_file')</a>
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
								<th>Progress</th>
								<th>Status</th>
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
								<td>{{ $row['progress'] }}</td>
								<td>
									@php
										$statusClass = match($row['accepted']) {
											'Yes' => 'success',
											'No' => 'danger',
											'Not Yet' => 'warning',
											default => 'default'
										};
									@endphp
									<span class="label label-{{ $statusClass }}">
										{{ $row['accepted'] }}
									</span>
								</td>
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