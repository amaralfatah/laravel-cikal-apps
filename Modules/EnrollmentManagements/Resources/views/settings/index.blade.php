@extends('layouts.app')

@section('title', __('Enrollment'))

@section('content')
	@include('enrollmentmanagements::layouts.nav')

	<!-- Main content -->
	<section class="content no-print">
		<div class="row">
			<div class="col-xs-12">
				<div class="pos-tab-container d-flex flex-wrap" style="min-height: 100vh; height: auto;">
					<!-- Sidebar Menu -->
					<div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 pos-tab-menu">
						<div class="list-group position-sticky" style="top: 20px;">
							<a href="#" id="tab-grade" class="list-group-item text-center active">
								@lang('Student Grade')
							</a>
						</div>
					</div>

					<!-- Main Content Area -->
					<div class="col-lg-10 col-md-10 col-sm-10 col-xs-10 pos-tab">
						@include('enrollmentmanagements::settings.partials.grade', ['tabId' => 'tab-grade'])
					</div>
				</div>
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

@section('css')
	<style>
		.pos-tab-container {
			display: flex;
			min-height: 100vh;
			height: auto;
			overflow: hidden;
		}

		.pos-tab-menu {
			padding: 0;
		}

		.pos-tab {
			padding: 15px;
		}

		@media (max-width: 768px) {
			.pos-tab-container {
				flex-direction: column;
			}

			.pos-tab-menu {
				width: 100%;
				margin-bottom: 15px;
			}

			.pos-tab {
				width: 100%;
			}

			.col-xs-2.pos-tab-menu,
			.col-xs-10.pos-tab {
				width: 100%;
				flex: 0 0 100%;
				max-width: 100%;
			}
		}
	</style>
@endsection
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