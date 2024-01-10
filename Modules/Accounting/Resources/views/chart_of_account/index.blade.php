@extends('accounting::layouts.app')
@section('title')
	{{ trans_choice('accounting::general.chart_of_account', 2) }}
@endsection

@section('content')

	<!-- Content Header (Page header) -->
	@component('accounting::components.section_header')
		@slot('title')
			{{ trans_choice('accounting::general.accounting', 1) }}
		@endslot

		{{-- @slot('subtitle')
			@lang('accounting::lang.view_charts_of_accounts')
		@endslot --}}
	@endcomponent
	@include('accounting::layouts.nav')

	<section class="content">
        <div class="row">
			<div class="container-fluid">
				@component('components.filters', ['title' => __('report.filters')])
				{{-- @if(empty($only) || in_array('coa_list_filter_location_id', $only))
				<div class="col-md-4">
					<div class="form-group">
						{!! Form::label('coa_list_filter_location_id',  __('Business Entities') . ':') !!}
						{!! Form::select('coa_list_filter_location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
					</div>
				</div>
				@endif
				@if(empty($only) || in_array('coa_list_filter_site_id', $only))
				<div class="col-md-4">
					<div class="form-group">
						{!! Form::label('coa_list_filter_site_id',  __('Business Sites') . ':') !!}
						{!! Form::select('coa_list_filter_site_id', $businessSites, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
					</div>
				</div>
				@endif
				@if(empty($only) || in_array('coa_list_filter_unit_id', $only))
				<div class="col-md-4">
					<div class="form-group">
						{!! Form::label('coa_list_filter_unit_id',  __('Business Units') . ':') !!}
						{!! Form::select('coa_list_filter_unit_id', $businessUnits, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
					</div>
				</div>
				@endif
					@if(!empty($sources))
						<div class="col-md-3">
							<div class="form-group">
								{!! Form::label('',  __('lang_v1.sources') . ':') !!}

								{!! Form::select('', $sources, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
							</div>
						</div>
					@endif --}}
					<div class="col-md-12">
						<div class="form-group">
							{!! Form::label('entity_type', __('Entity type') . ':') !!}
							<div>
								{!! Form::select('entity_type', [\App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT, \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN], $coa->entity_type ?? null, ['class' => 'form-control select2', 'style' => 'width: 100%;','required', 'placeholder' => __('Entity type')]); !!}
							</div>
						</div>
					</div>
				@endcomponent
			</div>
		</div>
    </section>


	<!-- Main content -->
	<section class="content no-print" id="vue-app">

		@if (auth()->user()->can('product.view') ||
			auth()->user()->can('accounting.chart_of_accounts.index'))
			<div class="row">
				
				@component('accounting::components.box')
					@slot('header')
						<div class="box-tools">
							@can('accounting.chart_of_accounts.create')
								<a href="{{ url('accounting/chart_of_account/create') }}" class="btn btn-primary">
									<i class="fas fa-plus"></i> {{ trans_choice('accounting::lang.add', 1) }}
								</a>
							@endcan
						</div>
					@endslot

					@slot('body')
						<!-- Main content -->
						<section class="content">
							<div class="card">
								<div class="card-body p-0">
									<div class="table-responsive">
										<table id="data-table" class="table table-striped table-condensed table-hover">
											<thead>
											<tr>
												<th>{{ trans_choice('accounting::lang.action', 1) }}</th>
												<th style='width: 30% !important;'>
													{{ trans_choice('accounting::lang.name', 1) }}
												</th>
												<th>
													{{ trans_choice('business.business_entities', 1) }}
												</th>
												<th>
													{{ trans_choice('business.business_locations', 1) }}
												</th>
												<th>
													{{ trans_choice('business.business_units', 1) }}
												</th>
												<th>
													{{ trans_choice('accounting::general.gl_code', 2) }}
												</th>
												<th>
													{{ trans_choice('accounting::lang.parent', 2) }}
													{{ trans_choice('accounting::lang.account', 1) }}
												</th>
												<th>
													{{ trans_choice('accounting::lang.account', 1) }}
													{{ trans_choice('accounting::lang.type', 1) }}
												</th>
												<th>
													{{ trans_choice('accounting::general.account_subtype', 1) }}
												</th>
												<th>
													{{ trans_choice('accounting::lang.account', 1) }}
													{{ trans_choice('accounting::general.detail_type', 1) }}
												</th>
												<th>
													{{ trans_choice('accounting::lang.active', 1) }}
												</th>
												<th>
													{{ trans_choice('accounting::general.manual_entries_allowed', 1) }}
												</th>
												<th>
													{{ trans_choice('accounting::lang.currency', 1) }}
												</th>
												<th>
													{{ trans_choice('account.opening_balance', 1) }}
												</th>
												<th>
													{{ trans('accounting::lang.current') }} {{ trans_choice('accounting::lang.balance', 1) }}
												</th>
											</tr>
											</thead>
											{{--<tbody>
											@foreach ($data as $key)
												<tr>
													<td>
														<div class="btn-group">
															<button href="#" class="btn btn-info dropdown-toggle btn-xs"
															        data-toggle="dropdown"
															        aria-expanded="false">{{ trans_choice('accounting::lang.action', 1) }}
																<span class="caret"></span><span class="sr-only"></span>
															</button>
															<div class="dropdown-menu dropdown-menu-left">
																<a href="{{ url('accounting/chart_of_account/' . $key->id . '/show') }}"
																   class="dropdown-item">
																	<i class="fas fa-eye"></i>
																	<span>{{ trans_choice('accounting::lang.detail', 2) }}</span>
																</a>
																@can('accounting.chart_of_accounts.edit')
																	<a href="{{ url('accounting/chart_of_account/' . $key->id . '/edit') }}"
																	   class="dropdown-item">
																		<i class="fas fa-edit"></i>
																		<span>{{ trans_choice('accounting::lang.edit', 1) }}</span>
																	</a>
																@endcan
																<div class="dropdown-divider"></div>
																@can('accounting.chart_of_accounts.destroy')
																	<a href="{{ url('accounting/chart_of_account/' . $key->id . '/destroy') }}"
																	   class="dropdown-item confirm">
																		<i class="fas fa-trash"></i>
																		<span>{{ trans_choice('accounting::lang.delete', 1) }}</span>
																	</a>
																@endcan
															</div>
														</div>
													</td>

													<td>
														<a href="{{ url('accounting/chart_of_account/' . $key->id . '/show') }}">
															<span>{{ $key->name }}</span> <i
																	class="fas fa-external-link-alt"></i>
														</a>
													</td>

													<td>
														<span>{{ $key->gl_code }}</span>
													</td>

													<td>
														<span>{{ $key->parent->name }}</span>
													</td>

													<td>
														@if ($key->account_type == 'asset')
															<span>{{ trans_choice('accounting::general.asset', 1) }}</span>
														@elseif ($key->account_type == 'expense')
															<span>{{ trans_choice('accounting::general.expense', 1) }}</span>
														@elseif ($key->account_type == 'equity')
															<span>{{ trans_choice('accounting::general.equity', 1) }}</span>
														@elseif ($key->account_type == 'liability')
															<span>{{ trans_choice('accounting::general.liability', 1) }}</span>
														@elseif ($key->account_type == 'income')
															<span>{{ trans_choice('accounting::general.income', 1) }}</span>
														@elseif ($key->account_type == 'revenue')
															<span>{{ trans_choice('accounting::general.revenue', 1) }}</span>
														@elseif ($key->account_type == 'other_income')
															<span>{{ trans_choice('accounting::general.other_income', 1) }}</span>
														@elseif ($key->account_type == 'other_expense')
															<span>{{ trans_choice('accounting::general.other_expense', 1) }}</span>
														@elseif ($key->account_type == 'cost_of_revenue')
															<span>{{ trans_choice('accounting::general.cost_of_revenue', 1) }}</span>
														@endif
													</td>

													<td>
														<span>{{ $key->account_subtype->name }}</span>
													</td>

													<td>
														<span>{{ $key->account_detail_type->name }}</span>
													</td>

													<td>
														@if ($key->active == 1)
															<span
																	class="label label-success btn-xs">{{ trans_choice('accounting::lang.yes', 1) }}</span>
														@else
															<span class="label label-danger btn-xs">{{ trans_choice('accounting::lang.no', 1) }}</span>
														@endif
													</td>

													<td>
														@if ($key->allow_manual == 1)
															<span
																	class="label label-success btn-xs">{{ trans_choice('accounting::lang.yes', 1) }}</span>
														@else
															<span class="label label-danger btn-xs">{{ trans_choice('accounting::lang.no', 1) }}</span>
														@endif
													</td>

													<td>
														<span>{{ $key->currency->code }}</span>
													</td>

													<td>
														<span>{{ $key->opening_balance }}</span>
													</td>

													<td>
														<span>{{ $key->current_balance }}</span>
													</td>

												</tr>
											@endforeach
											</tbody>--}}
										</table>
									</div>
								</div>
							</div>
						</section>
					@endslot
				@endcomponent
			</div>
		@endif
	</section>

@stop
@section('javascript')
	<script>
        $(document).ready(function() {
            const coa_table = $('#data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/accounting/chart_of_account',
                    data: function(d) {
						d.entity_type = $('#entity_type').val();
						d.business_sites_id = $('#coa_list_filter_site_id').val();
                        d.location_id = $('#coa_list_filter_location_id').val();
                        d.business_units_id = $('#coa_list_filter_unit_id').val();

						if($('#coa_list_filter_source').length) {
                            d.source = $('#coa_list_filter_source').val();
                        }

                        d = __datatable_ajax_callback(d);
                    },
                },
                columns: [
                    { data: 'action', name: 'action' },
                    { data: 'name', name: 'name' },
                    { data: 'entities', name: 'entities' },
                    { data: 'sites', name: 'sites' },
                    { data: 'units', name: 'units' },
                    { data: 'gl_code', name: 'gl_code' },
                    { data: 'parent_name', name: 'parent_name' },
                    { data: 'accounts', name: 'accounts' },
                    { data: 'subtype_account_name', name: 'subtype_account_name' },
                    { data: 'account_detail_name', name: 'account_detail_name' },
                    { data: 'active', name: 'active' },
                    { data: 'manual', name: 'manual' },
                    { data: 'currency_code', name: 'currency_code' },
                    { data: 'opening_balance', name: 'opening_balance' },
                    { data: 'current_balance', name: 'current_balance' }
                ],
            });

			$(document).on('change', '#entity_type', function () {
				coa_table.ajax.reload();
			});

			// $(document).on('change', '#coa_list_filter_location_id', function () {
            //     getSites();
            // });

            // $(document).on('change', '#coa_list_filter_site_id', function () {
            //     getUnits();
            //     getUnits('_checkbox');
            // });

			// $(document).on('change', '#coa_list_filter_unit_id,#coa_list_filter_source',  function() {
            //     coa_table.ajax.reload();
            // });

			// function getSites() {
            //     var data = {
            //         entities_id: $("#coa_list_filter_location_id").val()
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-entities/get-entities',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //             $('select#coa_list_filter_site_id').html(result);
            //         }
            //     });
            // }

            // function getUnits(formType = null) {
            //     var data = {
            //         sites_id: $("#coa_list_filter_site_id").val(),
            //         entities_id: $("#coa_list_filter_location_id").val(),
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-units/get-units',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //                 $('select#coa_list_filter_unit_id').html(result);
            //             }
            //     });
            // }
        });
	</script>

	<script>
        /*var app = new Vue({
            el: '#vue-app',
            data: {
                records: {{--{!! json_encode($data) !!}--}},
                selectAll: false,
                selectedRecords: [],
            },
            methods: {
                // selectAllRecords() {
                //     this.selectedRecords = [];
                //     if (this.selectAll) {
                //         this.records.data.forEach(item => {
                //             this.selectedRecords.push(item.id);
                //         });
                //     }
                // },
            },
        });*/
	</script>
@endsection

