@extends('accounting::layouts.app')
@section('title')
    {{ trans_choice('accounting::general.chart_of_account', 2) }}
@endsection

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        {{-- <div class="toRelative"> --}}
        @component('accounting::components.section_header')
            @slot('title')
                <div>
                    {{ trans_choice('accounting::general.accounting', 1) }}
                </div>
            @endslot

            {{-- @slot('subtitle')
					@lang('accounting::lang.view_charts_of_accounts')
				@endslot --}}
        @endcomponent
        @include('accounting::layouts.nav')
        {{-- </div> --}}
    </section>

    <section class="content">
        <div class="row">
            <div class="container-fluid">
                @component('components.filters', ['title' => __('report.filters')])
                    @if (empty($only) || in_array('coa_list_filter_location_id', $only))
                        {{-- <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::mylabel('business_entities_id', __('Business Entities') . ':') !!}
                                {!! Form::select('business_entities_id', $business_locations, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width:100%',
                                    'placeholder' => __('Business Entities'),
                                ]) !!}
                            </div>
                        </div> --}}
                    @endif
                    @if (empty($only) || in_array('coa_list_filter_site_id', $only))
                        {{-- <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::mylabel('business_sites_id', __('Business Sites') . ':') !!}
                                {!! Form::select('business_sites_id', $businessSites, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width:100%',
                                    'placeholder' => __('Business Sites'),
                                ]) !!}
                            </div>
                        </div> --}}
                    @endif
                    @if (empty($only) || in_array('coa_list_filter_unit_id', $only))
                        {{-- <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::mylabel('business_units_id', __('Business Units') . ':') !!}
                                {!! Form::select('business_units_id', $businessUnits, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width:100%',
                                    'placeholder' => __('Business Units'),
                                ]) !!}
                            </div>
                        </div> --}}
                    @endif

                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('group', __('Group') . ':') !!}
                            {!! Form::select(
                                'group',
                                [
                                    \App\Enums\COAEnum::GROUP_PL => \App\Enums\COAEnum::GROUP_PL,
                                    \App\Enums\COAEnum::GROUP_NERACA => \App\Enums\COAEnum::GROUP_NERACA,
                                ],
                                null,
                                ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Group')],
                            ) !!}
                        </div>
                    </div>
                    @if (!empty($sources))
                        <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::mylabel('', __('lang_v1.sources') . ':') !!}

                                {!! Form::select('', $sources, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width:100%',
                                    'placeholder' => __('lang_v1.sources'),
                                ]) !!}
                            </div>
                        </div>
                    @endif
                    {{--					<div class="col-md-12"> --}}
                    {{--						<div class="form-group"> --}}
                    {{--							{!! Form::label('entity_type', __('Entity type') . ':') !!} --}}
                    {{--							<div> --}}
                    {{--								{!! Form::select('entity_type', [\App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT, \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN], $coa->entity_type ?? null, ['class' => 'form-control select2', 'style' => 'width: 100%;','required', 'placeholder' => __('Entity type')]); !!} --}}
                    {{--							</div> --}}
                    {{--						</div> --}}
                    {{--					</div> --}}
                @endcomponent
            </div>
        </div>
    </section>


    <!-- Main content -->
    <section class="content no-print" id="vue-app">

        @if (auth()->user()->can('product.view') || auth()->user()->can('accounting.chart_of_accounts.index'))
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
                                    <div class="table-responsive" id="account">
                                        <table id="data-table" class="table table-striped table-condensed table-hover">
                                            <thead>
                                                <tr>
                                                    <th>{{ trans_choice('accounting::lang.action', 1) }}</th>
                                                    <th>{{ trans_choice('group', 1) }}</th>
                                                    <th style='width: 30% !important;'>
                                                        {{ trans_choice('accounting::lang.name', 1) }}
                                                    </th>
                                                    {{-- <th>
                                                        {{ trans_choice('business.business_entities', 1) }}
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('business.business_locations', 1) }}
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('business.business_units', 1) }}
                                                    </th> --}}
                                                    <th>
                                                        {{ trans_choice('accounting::general.gl_code', 2) }}
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('depreciation period', 2) }}
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('accounting code', 2) }}
                                                    </th>
                                                    {{--												<th> --}}
                                                    {{--													{{ trans_choice('accounting::lang.parent', 2) }} --}}
                                                    {{--													{{ trans_choice('accounting::lang.account', 1) }} --}}
                                                    {{--												</th> --}}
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
                                                        {{ trans('accounting::lang.current') }}
                                                        {{ trans_choice('accounting::lang.balance', 1) }}
                                                    </th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            {{-- <tbody>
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
											</tbody> --}}
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </section>
                    @endslot
                @endcomponent
            </div>
        @endif

        <div class="modal fade coa_edit_modal" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true"
            data-backdrop="static" data-keyboard="false"></div>
        <div class="modal fade coa_delete_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
        </div>

    </section>

@stop
@section('css')
    <style>
        ul.dropdown-menu {
            margin: 0 !important;
        }
    </style>

@endsection
@section('javascript')
    <script>
        $(document).ready(function() {
            const coa_table = $('#data-table').DataTable({
                processing: true,
                serverSide: true,
                paging: true,
                ajax: {
                    url: '/accounting/chart_of_account/search-coa',
                    method: 'GET',
                    data: function(d) {
                        let input = getAllInput()
                        input.input_search = d.search.value
                        d.search.value = ''
                        return Object.assign({}, d, input);
                    },
                },
                columns: [{
                        data: 'action',
                        name: 'action'
                    },
                    {
                        data: 'group',
                        name: 'group'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    // {
                    //     data: 'entities',
                    //     name: 'entities',
                    //     defaultContent: 'All'
                    // },
                    // {
                    //     data: 'sites',
                    //     name: 'sites',
                    //     defaultContent: 'All'
                    // },
                    // {
                    //     data: 'units',
                    //     name: 'units',
                    //     defaultContent: 'All'
                    // },
                    {
                        data: 'gl_code',
                        name: 'gl_code',
                        defaultContent: '-'
                    },
                    {
                        data: 'depreciation_period',
                        name: 'depreciation_period',
                        defaultContent: '-'
                    },
                    {
                        data: 'accounting_code',
                        name: 'accounting_code',
                        defaultContent: '-'
                    },
                    // { data: 'parent_name', name: 'parent_name', defaultContent: '-' },
                    {
                        data: 'account_type',
                        name: 'account_type',
                        defaultContent: '-'
                    },
                    {
                        data: 'subtype_account_name',
                        name: 'subtype_account_name',
                        defaultContent: '-'
                    },
                    {
                        data: 'account_detail_name',
                        name: 'account_detail_name',
                        defaultContent: '-'
                    },
                    {
                        data: 'active',
                        name: 'active',
                        defaultContent: '-'
                    },
                    {
                        data: 'manual',
                        name: 'manual',
                        defaultContent: '-'
                    },
                    {
                        data: 'currency_code',
                        name: 'currency_code',
                        defaultContent: '-'
                    },
                    {
                        data: 'opening_balance',
                        name: 'opening_balance',
                        defaultContent: '-'
                    },
                    {
                        data: 'current_balance',
                        name: 'current_balance',
                        defaultContent: '-'
                    },
                    {
                        "data": null,
                        "orderable": false,
                        "render": function(data, type, rowData, meta) {
                            if (type === 'display') {
                                @can('accounting.chart_of_accounts.edit')
                                    return `<button class="btn btn-sm btn-primary edit-btn" style="width:90%" data-id="${rowData.coa_id}" >Edit</button>`;
                                @endcan
                                return '<span></span>'
                            }
                            return data;
                        }
                    }
                ],
            });

            $(document).on('change', '#entity_type', function() {
                coa_table.ajax.reload();
            });

            $(document).on('change', '#business_entities_id', function() {
                getSites();
            });

            $(document).on('change', '#business_sites_id', function() {
                getUnits();
            });

            $(document).on('change', '#coa_list_filter_unit_id,#business_units_id', function() {
                coa_table.ajax.reload();
            });

            $(document).on('change', '#group', function() {
                coa_table.ajax.reload();
            });

            $(document).on('click', '.destroy', function() {
                swal({
                    title: `delete this chart of account`,
                    text: ' are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        var url = $(this).data('href');
                        $.ajax({
                            url: url,
                            method: 'POST',
                            dataType: 'json',
                            success: function(result) {
                                // $('.coa_delete_modal').html(result).modal('show');
                                if (result.success) {
                                    window.location.href =
                                        "{{ route('accounting.chart_of_account.index') }}";
                                } else {
                                    swal({
                                        title: 'deleted failed',
                                        text: result.msg,
                                        icon: 'warning',
                                        dangerMode: true,
                                    });
                                }
                            }
                        });
                    }
                });

            });

            $('#data-table tbody').on('click', '.edit-btn ', function(e) {
                e.preventDefault();
                // const coaId = $('.edit-btn').data('id');
                const coaId = $(this).data('id');
                $.ajax({
                    url: `/accounting/chart_of_account/edit-coa/${coaId}`,
                    method: 'GET',
                    dataType: 'json',
                    success: function(result) {
                        if (result.success) {
                            $('.coa_edit_modal').html(result.view).modal('show');
                            // $('.coa_edit_modal').modal('show');
                        } else {
                            swal({
                                title: 'edited failed',
                                text: result.msg,
                                icon: 'warning',
                                dangerMode: true,
                            });
                        }
                    }
                });
            });

            $('#data-table tbody').on('click', '#delete-btn ', function(e) {
                alert('delete');
            });

            function getSites() {
                var data = {
                    entities_id: $("#coa_list_filter_location_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#coa_list_filter_site_id').html(result);
                    }
                });
                coa_table.ajax.reload();
            }

            function getUnits(formType = null) {
                var data = {
                    sites_id: $("#coa_list_filter_site_id").val(),
                    entities_id: $("#coa_list_filter_location_id").val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#coa_list_filter_unit_id').html(result);
                    }
                });
                coa_table.ajax.reload();
            }

            function getAllInput() {
                var values = {};
                $('.form-control').each(function() {
                    values[this.name] = this.value;
                });
                return values;
            }
        });
    </script>

    <script>
        /*var app = new Vue({
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    el: '#vue-app',
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    data: {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        records: {{-- {!! json_encode($data) !!} --}},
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
