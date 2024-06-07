@extends('accounting::layouts.app')
@section('title')
    {{ trans_choice('accounting::general.journal', 1) }} {{ trans_choice('accounting::lang.entry', 2) }}
@endsection
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
@stop

@section('content')

    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ trans_choice('accounting::general.accounting', 1) }}
        @endslot
        {{-- @slot('subtitle')
			{{ trans_choice('accounting::general.journal', 1) }} {{ trans_choice('accounting::lang.entry', 2) }}
		@endslot --}}
    @endcomponent
    @include('accounting::layouts.nav')


    <!-- Main content -->
    <section class="content no-print" id="vue-app">
        @if (auth()->user()->can('product.view') || auth()->user()->can('accounting.journal_entries.index'))
            <div class="row">
                <div class="col-md-12">
                    @component('accounting::components.filters', ['title' => __('report.filters')])
                        {{-- <form method="get" action="{{ Request::url() }}"> --}}
                        <div class="modal-body">

                            <div class="form-group @if (!count($_GET) > 0) d-none @endif">
                                <a class="btn btn-sm btn-success" href="{{ Request::url() }}">
                                    <i></i>
                                    {{ trans_choice('accounting::lang.clear', 1) }}
                                    {{ trans_choice('accounting::lang.filter', 2) }}
                                </a>
                            </div>

                            <div class="row">
                                {{-- @if (empty($only) || in_array('journal_entry_list_filter_location_id', $only))
									<div class="col-md-3">
										<div class="form-group">
											{!! Form::label('journal_entry_list_filter_location_id',  __('Business Entities') . ':') !!}
											{!! Form::select('journal_entry_list_filter_location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
										</div>
									</div>
									@endif
									@if (empty($only) || in_array('journal_entry_list_filter_site_id', $only))
									<div class="col-md-3">
										<div class="form-group">
											{!! Form::label('journal_entry_list_filter_site_id',  __('Business Sites') . ':') !!}
											{!! Form::select('journal_entry_list_filter_site_id', $businessSites, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
										</div>
									</div>
									@endif
									@if (empty($only) || in_array('journal_entry_list_filter_unit_id', $only))
									<div class="col-md-3">
										<div class="form-group">
											{!! Form::label('journal_entry_list_filter_unit_id',  __('Business Units') . ':') !!}
											{!! Form::select('journal_entry_list_filter_unit_id', $businessUnits, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
										</div>
									</div>
									@endif --}}

                                @if (empty($only) || in_array('entity_type', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::mylabel('entity_type', __('Entity type') . ':') !!}
                                            <div>
                                                {!! Form::select(
                                                    'entity_type',
                                                    [\App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT, \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN],
                                                    $coa->entity_type ?? null,
                                                    ['class' => 'form-control', 'style' => 'width: 100%;', 'required', 'placeholder' => __('Entity type')],
                                                ) !!}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('chart_of_account_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::mylabel('chart_of_account_id', __('Accounts') . ':') !!}
                                            {!! Form::select('chart_of_account_id', $chart_of_accounts, null, [
                                                'class' => 'form-control',
                                                'style' => 'width:100%',
                                                'placeholder' => __('Accounts'),
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if (empty($only) || in_array('journal_entry_list_filter_date_range', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::mylabel('journal_entry_list_filter_date_range', __('report.date_range') . ':') !!}
                                            {!! Form::text('journal_entry_list_filter_date_range', null, [
                                                'placeholder' => __('lang_v1.select_a_date_range'),
                                                'class' => 'form-control',
                                                'readonly',
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- <div class="form-group">
									<label for="chart_of_account_id"
										class="control-label">{{ trans_choice('accounting::general.account', 1) }}</label>
									<!--<v-select v-model="chart_of_account_id" :options="chart_of_accounts" :reduce="chart_of_accounts => chart_of_accounts.id" label="name"/>-->
									<select class="form-control select2" name="chart_of_account_id"
											v-model="chart_of_account_id"
											style="width: 100%; height: calc(2.25rem + 2px)">
										<option value="">All accounts</option>
										<option v-for="account in chart_of_accounts" :value="account.id">@{{ account.name }}
										</option>
									</select>
								</div> --}}
                            <!--<input type="hidden" name="chart_of_account_id" :value="chart_of_account_id">-->

                            {{-- <div class="row">
									<div class="form-group col-md-6">
										<label for="start_date"
											class="control-label">{{ trans_choice('accounting::lang.start_date', 1) }}</label>
										<input class="form-control datepicker" v-model="start_date" type="text"
											name="start_date" id="start_date"
											readonly>
										@error('start_date')
										<span class="invalid-feedback" role="alert">
												<strong>{{ $message }}</strong>
											</span>
										@enderror
									</div>

									<div class="form-group col-md-6">
										<label for="end_date"
											class="control-label">{{ trans_choice('accounting::lang.end_date', 1) }}</label>
										<input class="form-control datepicker" v-model="end_date" type="text"
											name="end_date" id="end_date"
											readonly>
										@error('end_date')
										<span class="invalid-feedback" role="alert">
												<strong>{{ $message }}</strong>
											</span>
										@enderror
									</div>
								</div> --}}


                        </div>
                        <div class="modal-footer">
                            <button id="btn-journal-entry" type="button"
                                class="btn btn-primary">{{ trans_choice('accounting::lang.filter', 1) }}</button>
                        </div>
                        {{-- </form> --}}
                    @endcomponent
                </div>
            </div>

            <div class="row">

                @component('accounting::components.box')
                    @slot('header')
                        <div class="box-tools">
                            @can('accounting.journal_entries.create')
                                <a href="{{ url('accounting/journal-entry/create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> {{ trans_choice('accounting::lang.add', 1) }}
                                </a>
                            @endcan
                        </div>
                    @endslot

                    @slot('body')
                        <section class="content">
                            <div class="card">
                                <div class="card-body p-0">
                                    <div class="table-responsive" id="account">
                                        <table id="data-table" class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        {{ trans_choice('accounting::lang.entry', 1) }}
                                                        {{ trans_choice('accounting::lang.id', 1) }}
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
                                                        {{ trans_choice('accounting::lang.transaction', 1) }}
                                                        {{ trans_choice('accounting::lang.date', 1) }}
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('accounting::lang.transaction', 1) }}#
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('accounting::lang.type', 1) }}
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('accounting::lang.account', 1) }}
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('accounting::general.account_subtype', 1) }}
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('accounting::lang.account', 1) }}
                                                        {{ trans_choice('accounting::general.detail_type', 1) }}
                                                    </th>
                                                    <th style="text-align: right">
                                                        {{ trans_choice('accounting::general.debit', 1) }}
                                                    </th>
                                                    <th style="text-align: right">
                                                        {{ trans_choice('accounting::general.credit', 1) }}
                                                    </th>
                                                    <th>
                                                        {{ trans_choice('accounting::lang.created_by', 1) }}
                                                    </th>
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
																<a href="{{ url('accounting/journal-entry/' . $key->transaction_number . '/show') }}"
																   class="dropdown-item">
																	<i class="fas fa-eye"></i>
																	<span>{{ trans_choice('accounting::lang.detail', 2) }}</span>
																</a>
															</div>
														</div>
													</td>

													<td>
														<a href="{{ url('accounting/journal-entry/' . $key->transaction_number . '/show') }}">
															<span>{{ $key->id }}</span> <i
																	class="fas fa-external-link-alt"></i>
														</a>
													</td>
													<td>
														<span>
															{{ $key->business_location }}
														</span>
													</td>
													<td>
														<span>
															{{ $key->entities_name }}
														</span>
													</td>
													<td>
														<span>
															{{ $key->units_name }}
														</span>
													</td>
													<td>
														<span>{{ $key->date }}</span>
													</td>
													<td>
														<span>{{ $key->transaction_number }}</span>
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
															<span>{{ trans_choice('Revenue', 1) }}</span>
														@elseif ($key->account_type == 'cost_of_revenue')
															<span>{{ trans_choice('Cost of Revenue', 1) }}</span>
														@elseif ($key->account_type == 'other_incomes')
															<span>{{ trans_choice('Other Income', 1) }}</span>
														@elseif ($key->account_type == 'other_expense')
															<span>{{ trans_choice('Other Expenses', 1) }}</span>
														@endif
													</td>
													<td>
														<span>{{ $key->account_name }}</span>
													</td>
													<td>
														<span>{{ $key->account_subtype }}</span>
													</td>
													<td>
														<span>{{ $key->account_detail_type }}</span>
													</td>
													<td style="text-align: right">
														<span>{{ number_format($key->debit) }}</span>
													</td>
													<td style="text-align: right">
														<span>{{ number_format($key->credit) }}</span>
													</td>
													<td>
														<a href="{{ url('user/' . $key->created_by_id . '/show') }}">
															<span>{{ $key->created_by }}</span> <i
																	class="fas fa-external-link-alt"></i>
														</a>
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
    </section>

@stop
@section('javascript')
    <script>
        $(document).ready(function() {
            const journal_table = $('#data-table').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: {
                    url: '/accounting/journal-entry',
                    data: function(d) {
                        if ($('#journal_entry_list_filter_date_range').val()) {
                            var start = $('#journal_entry_list_filter_date_range').data(
                                'daterangepicker').startDate.format('YYYY-MM-DD');
                            var end = $('#journal_entry_list_filter_date_range').data('daterangepicker')
                                .endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }

                        d.entity_type = $('#entity_type').val();
                        d.business_sites_id = $('#journal_entry_list_filter_site_id').val();
                        d.location_id = $('#journal_entry_list_filter_location_id').val();
                        d.business_units_id = $('#journal_entry_list_filter_unit_id').val();
                        d.chart_of_account_id = $('#chart_of_account_id').val();

                        if ($('#journal_entry_list_filter_source').length) {
                            d.source = $('#journal_entry_list_filter_source').val();
                        }

                        d = __datatable_ajax_callback(d);
                    },
                },
                columns: [{
                        data: 'entry',
                        name: 'entry'
                    },
                    {
                        data: 'business_location',
                        name: 'business_location'
                    },
                    {
                        data: 'entities_name',
                        name: 'entities_name'
                    },
                    {
                        data: 'units_name',
                        name: 'units_name'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'transaction_number',
                        name: 'transaction_number'
                    },
                    {
                        data: 'accounts',
                        name: 'accounts'
                    },
                    {
                        data: 'account_name',
                        name: 'account_name'
                    },
                    {
                        data: 'account_subtype',
                        name: 'account_subtype'
                    },
                    {
                        data: 'account_detail_type',
                        name: 'account_detail_type'
                    },
                    {
                        data: 'debit',
                        name: 'debit'
                    },
                    {
                        data: 'credit',
                        name: 'credit'
                    },
                    {
                        data: 'created_by',
                        name: 'created_by'
                    },
                ],
                createdRow: function(row) {
                    $('td', row).eq(11).attr('style', 'text-align: right;');
                    $('td', row).eq(12).attr('style', 'text-align: right;');
                }
            });

            $(document).on('change', '#entity_type', function() {
                getCOA();
            });

            function getCOA() {
                var data = {
                    entity_type: $("#entity_type").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-coa',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#chart_of_account_id').html(result);
                    }
                });
            }

            $(document).on('change', '#journal_entry_list_filter_location_id', function() {
                getSites();
            });

            $(document).on('change', '#journal_entry_list_filter_site_id', function() {
                getUnits();
                getUnits('_checkbox');
            });

            $(document).on('click', '#btn-journal-entry', function() {
                journal_table.ajax.reload();
            });

            //Date range as a button
            $('#journal_entry_list_filter_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function(start, end) {
                    $('#journal_entry_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' +
                        end.format(moment_date_format));
                    // journal_table.ajax.reload();
                }
            );
            $('#journal_entry_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#journal_entry_list_filter_date_range').val('');
                journal_table.ajax.reload();
            });
        });

        function getSites() {
            var data = {
                entities_id: $("#journal_entry_list_filter_location_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#journal_entry_list_filter_site_id').html(result);
                }
            });
        }

        function getUnits(formType = null) {
            var data = {
                sites_id: $("#journal_entry_list_filter_site_id").val(),
                entities_id: $("#journal_entry_list_filter_location_id").val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#journal_entry_list_filter_unit_id').html(result);
                }
            });
        }
    </script>

    <script>
        /*  var app = new Vue({
                    el: '#vue-app',
                    data: {
                        // records: {{-- {!! json_encode($data) !!} --}},
                        // selectAll: false,
                        // selectedRecords: [],
                        // chart_of_accounts: {!! json_encode($chart_of_accounts) !!},
                        // chart_of_account_id: parseInt("{{ old('chart_of_account_id') }}"),
                        // start_date: "{{-- {{ Request::get('start_date') }} --}}",
                        // end_date: "{{-- {{ Request::get('end_date') }} --}}",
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

                    watch: {
                        // start_date(value) {

                        //     //If the end date has not been chosen set it to the value of the start_date
                        //     if (this.end_date == '') {
                        //         this.end_date = value;
                        //         return;
                        //     }

                        //     const start_date = new Date(value);
                        //     const end_date = new Date(this.end_date);

                        //     if (start_date > end_date) {
                        //         this.end_date = value;
                        //     }
                        // },
                    },
                });

                // $('.select2').select2(); */
    </script>
@endsection
