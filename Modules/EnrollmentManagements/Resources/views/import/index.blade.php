@extends('layouts.app')

@section('title', __('enrollmentmanagements::lang.create_import_enrollment'))

@section('content')
	@include('enrollmentmanagements::layouts.nav')
	<!-- Content Header (Page header) -->
	<!-- Main content -->
	<section class="content no-print">
		@component('components.widget', ['class' => 'box-solid', 'title' => 'Import'])
			<div class="row">
				<div class="col-md-12">
					@slot('tool')
						<div class="box-tools">

						</div>
					@endslot
						{!! Form::open(['url' => action([\Modules\EnrollmentManagements\Http\Controllers\ImportController::class, 'store']), 'method' => 'post', 'files' => true]) !!}
						<div class="form-group">
							{!! Form::label('enrollment_files', 'Upload File') !!}
							{!! Form::file('enrollment_files', ['class' => 'form-control-file']) !!}
						</div>

						{!! Form::submit('Upload', ['class' => 'btn btn-primary']) !!}

						{!! Form::close() !!}
				</div>
			</div>
			<div class="modal fade whatsapp_add_modal" role="dialog"
			     aria-labelledby="gridSystemModalLabel">
			</div>
			<div class="modal fade whatsapp_edit_modal" role="dialog"
			     aria-labelledby="gridSystemModalLabel">
			</div>
		@endcomponent
	</section>
	<!-- /.content -->
@stop