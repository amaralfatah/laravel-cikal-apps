@extends('layouts.app')

@section('title', __('Enrollment'))

@section('content')
	@include('enrollmentmanagements::layouts.nav')
	<!-- Content Header (Page header) -->
	<!-- Main content -->
	<section class="content no-print">
		<div class="row">
			<div class="col-md-4">
				@component('components.widget', ['class' => 'box-solid', 'title'=> 'Student Grade'])
					<div class="row">
						<div class="col-md-12">
							@slot('tool')
								<div class="box-tools">
									<button type="button" class="btn btn-block btn-primary btn-modal"
											data-href="{{action([\Modules\EnrollmentManagements\Http\Controllers\SettingsController::class, 'create'])}}"
											data-container=".student-grade-create-modal">
										<i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
								</div>
							@endslot

						</div>
					</div>
					{{--			@can('tax_rate.view')--}}
					<div class="table-responsive">
						<table class="table table-bordered table-striped" id="student-grade-table">
							<thead>
							<tr>
								<th>@lang( 'name' )</th>
								<th>@lang( 'action' )</th>
							</tr>
							</thead>
						</table>
					</div>
					{{--			@endcan--}}
				@endcomponent
			</div>
		</div>

	</section>

	<div class="modal fade student-grade-create-modal" role="dialog"
		 aria-labelledby="gridSystemModalLabel">
	</div>
	<div class="modal fade student-grade-edit-modal" role="dialog"
		 aria-labelledby="gridSystemModalLabel">
	</div>
	<!-- /.content -->
@stop
@section('javascript')
<script>
	$(document).ready(function() {
		var studentGradeTable = $('#student-grade-table').DataTable({
			processing: true,
			serverSide: true,
			searching: false,
			"bProcessing": false,
			"buttons": [],
			ajax: '/enrollment/settings',
			columnDefs: [
				{
					orderable: false,
					searchable: false,
				},
			],
			columns: [
				{ data: 'name', name: 'name' ,orderable: false, "searchable": false},
				{ data: 'action', name: 'action', orderable: false, "searchable": false },
			]
		});

		$(document).on('submit', 'form#student-grade-store', function (e) {
			e.preventDefault();
			var form = $(this);
			var data = form.serialize();

			console.log(data)
			$.ajax({
				method: 'POST',
				url: $(this).attr('action'),
				dataType: 'json',
				data: data,
				beforeSend: function (xhr) {
					__disable_submit_button(form.find('button[type="submit"]'));
				},
				success: function (result) {
					if (result.success == true) {
						$('div.modal').modal('hide');
						toastr.success(result.msg);
						studentGradeTable.ajax.reload();
					} else {
						toastr.error(result.msg);
					}
				},
			});
		});
		$(document).on('submit', 'form#student-grade-update', function (e) {
			e.preventDefault();
			var form = $(this);
			var data = form.serialize();

			console.log(data)
			$.ajax({
				method: 'POST',
				url: $(this).attr('action'),
				dataType: 'json',
				data: data,
				beforeSend: function (xhr) {
					__disable_submit_button(form.find('button[type="submit"]'));
				},
				success: function (result) {
					if (result.success == true) {
						$('div.modal').modal('hide');
						toastr.success(result.msg);
						studentGradeTable.ajax.reload();
					} else {
						toastr.error(result.msg);
					}
				},
			});
		});
		$(document).on('click', '.student-grade-delete', function(){
			var is_confirmed = confirm("{{ __('barcode.delete_confirm') }}");
			if(!is_confirmed){
				return;
			}

			var href = $(this).data('href');
			var data = $(this).serialize();

			$.ajax({
				method: "DELETE",
				url: href,
				dataType: "json",
				data: data,
				success: function(result){
					if(result.success === true){
						toastr.success(result.msg);
						studentGradeTable.ajax.reload();
					} else {
						toastr.error(result.msg);
					}
				}
			});
		});
	});
</script>
@stop