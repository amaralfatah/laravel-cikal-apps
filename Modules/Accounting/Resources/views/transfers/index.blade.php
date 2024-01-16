@extends('accounting::layouts.app')
@section('title', 'Transfers')

@section('content')
	<!-- Content Header (Page header) -->
	@component('accounting::components.section_header')
	@slot('title')
		{{ trans_choice('accounting::general.accounting', 1) }}
	@endslot
@endcomponent
@include('accounting::layouts.nav')


	</section>

	<!-- Main content -->
	<section class="content">

		@if (auth()->user()->can('account.access') ||
			auth()->user()->can('accounting.transfers.index'))
			<div class="row"style="margin-top: -55px;">
				<div class="container-fluid">
					@component('components.filters', ['title' => __('report.filters')])
					@if(empty($only) || in_array('transfer_list_filter_location_id', $only))
					<div class="col-md-3">
						<div class="form-group">
							{!! Form::mylabel('transfer_list_filter_location_id',  __('Business Entities') . ':') !!}
							{!! Form::select('transfer_list_filter_location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Business Entities') ]); !!}
						</div>
					</div>
					@endif
					@if(empty($only) || in_array('transfer_list_filter_site_id', $only))
					<div class="col-md-3">
						<div class="form-group">
							{!! Form::mylabel('transfer_list_filter_site_id',  __('Business Sites') . ':') !!}
							{!! Form::select('transfer_list_filter_site_id', $businessSites, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Business Sites') ]); !!}
						</div>
					</div>
					@endif
					@if(empty($only) || in_array('transfer_list_filter_unit_id', $only))
					<div class="col-md-3">
						<div class="form-group">
							{!! Form::mylabel('transfer_list_filter_unit_id',  __('Business Units') . ':') !!}
							{!! Form::select('transfer_list_filter_unit_id', $businessUnits, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Business Units') ]); !!}
						</div>
					</div>
					@endif
					@if(empty($only) || in_array('transfer_list_filter_date_range', $only))
					<div class="col-md-3">
						<div class="form-group">
							{!! Form::mylabel('transfer_list_filter_date_range', __('report.date_range') . ':') !!}
							{!! Form::text('transfer_list_filter_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
						</div>
					</div>
					@endif
					<div class="modal-footer">
						<button id="btn-transfer" type="button"
								class="btn btn-primary">{{ trans_choice('accounting::lang.filter', 1) }}</button>
					</div>
					@endcomponent
				</div>
				
				<div class="col-sm-12">
					<div class="nav-tabs-custom">
						<ul class="nav nav-tabs">
							<li class="active">
								<a href="#transfers" data-toggle="tab">
									<i class="fa fa-book"></i> <strong>Transfer</strong>
								</a>
							</li>
						</ul>
						<div class="tab-content">
							<div class="tab-pane active" id="transfers">
								<div class="row">
									<div class="col-md-12">
										{{-- @component('accounting::components.widget') --}}
											@can('accounting.transfers.create')
												<div class="col-md-8 col-md-offset-4">
													<button data-href="{{ url('accounting/transfers/create') }}"
															class="btn btn-primary btn-modal pull-right"
															data-container=".account_model">
														<i class="fa fa-plus"></i> @lang('messages.add')</button>
												</div>
											@endcan
										{{-- @endcomponent --}}
									</div>
									<div class="col-sm-12">
										<br>
										<div class="table-responsive">
											<table class="table table-bordered table-striped" id="transfers_table">
												<thead>
												<tr>
													<th>ID</th>
													<th>Journal Entry</th>
													<th>Transfer from</th>
													<th></th>
													<th>Transfer To</th>
													<th>Transfer By</th>
													<th>Amount</th>
													<th>Date</th>
												</tr>
												</thead>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		@endcan

		<div class="modal fade account_model" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
		</div>

		<div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"
		     id="account_type_modal">
		</div>
	</section>
	<!-- /.content -->

@endsection

@section('javascript')
	<script>
        $(document).ready(function() {
			$('#transfer_list_filter_date_range').daterangepicker(
                    dateRangeSettingsMonthly,
                // function (start, end) {
                //     $('#transfer_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                //     transfers_table.ajax.reload();
                // }
            );
            $('#transfer_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#transfer_list_filter_date_range').val('');
                // transfers_table.ajax.reload();
            });

            const transfers_table = $('#transfers_table').DataTable({
                processing: true,
                serverSide: true,
				ajax: {
                    url: '/accounting/transfers',
                    data: function (d) {
                        if($('#transfer_list_filter_date_range').val()) {
                            var start = $('#transfer_list_filter_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                            var end = $('#transfer_list_filter_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }
                        d.is_direct_sale = 1;

                        d.business_sites_id = $('#transfer_list_filter_site_id').val();
                        d.location_id = $('#transfer_list_filter_location_id').val();
                        d.business_units_id = $('#transfer_list_filter_unit_id').val();

                        d = __datatable_ajax_callback(d);
                    },
                },
                columns: [{
                    data: 'id',
                    name: 'id',
                },
                    {
                        data: 'journal_entry',
                        name: 'journal_entry',
                    },
                    {
                        data: 'transfer_from',
                        name: 'transfer_from',
                    },
                    {
                        data: 'arrow_right',
                        name: 'arrow_right',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'transfer_to',
                        name: 'transfer_to',
                    },
                    {
                        data: 'transfer_by',
                        name: 'transfer_by',
                    },
                    {
                        data: 'amount',
                        name: 'amount',
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                    },
                ],
            });

			$(document).on('change', '#transfer_list_filter_location_id', function () {
                getSites();
            });

            $(document).on('change', '#transfer_list_filter_site_id', function () {
                getUnits();
            });

			$(document).on('click', '#btn-transfer',  function() {
                transfers_table.ajax.reload();
            });

            function getSites() {
                var data = {
                    entities_id: $("#transfer_list_filter_location_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        $('select#transfer_list_filter_site_id').html(result);
                    }
                });
            }

            function getUnits(formType = null) {
                var data = {
                    sites_id: $("#transfer_list_filter_site_id").val(),
                    entities_id: $("#transfer_list_filter_location_id").val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                            $('select#transfer_list_filter_unit_id').html(result);
                        }
                });
            }

            $(document).on('submit', 'form#fund_transfer_form', function(e) {
                e.preventDefault();
                var data = $(this).serialize();
                $.ajax({
                    method: 'post',
                    url: $(this).attr('action'),
                    dataType: 'json',
                    data: data,
                    success: function(result) {
                        if (result.success == true) {
                            $('div.account_model').modal('hide');
                            toastr.success(result.msg);
                            transfers_table.ajax.reload();
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                });
            });

        });
	</script>
@endsection
