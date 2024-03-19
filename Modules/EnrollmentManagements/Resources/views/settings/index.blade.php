@extends('layouts.app')

@section('title', __('Enrollment'))

@section('content')
	@include('enrollmentmanagements::layouts.nav')
	<!-- Content Header (Page header) -->
	<!-- Main content -->
	<section class="content no-print">
		<div class="row" style="margin-top: 0px;">
			<div class="col-xs-12" >
				<!--  <pos-tab-container> -->
				<div class="col-xs-12 pos-tab-container" style="height:100vh;">
					<div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 pos-tab-menu">
						<div class="list-group">
							<a href="#" id="tab-grade"
							   class="list-group-item text-center active">@lang('Student Grade')</a>
						</div>
					</div>
					<div class="col-lg-10 col-md-10 col-sm-10 col-xs-10 pos-tab">
						<!-- tab 1 start -->
						@include('enrollmentmanagements::settings.partials.grade', ['tabId' => 'tab-grade'])
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12 text-center">
{{--						<button class="btn btn-danger btn-big" type="submit">@lang('business.update_settings')</button>--}}
					</div>
				</div>
				<!--  </pos-tab-container> -->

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
		$('.pos-tab-content').hide();
		$('#tab-business').addClass('active');
		$('#tab-business-content').show();
		$('.pos-tab-menu a').on('click', function() {
			$('.pos-tab-menu a').removeClass('active');
			$(this).addClass('active');
			var tabId = $(this).attr('id');
			$('.pos-tab-content').hide();
			$('#' + tabId + '-content').show();
		});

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