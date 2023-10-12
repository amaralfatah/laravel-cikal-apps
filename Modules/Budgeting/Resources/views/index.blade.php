@extends('budgeting::layouts.app')
@section('title')
{{ ucfirst(Request::get('view')) }}
{{ trans_choice('budgeting::general.budget', 1) }} - {{ $financial_year }}
@endsection

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<style>
{!! file_get_contents(Module::find('Budgeting')->getPath() . '/Resources/assets/sass/app.css'); !!}
</style>
{{-- @include('budgeting::layouts.nav') --}}
<!-- Content Header (Page header) -->
@component('budgeting::components.section_header')
@slot('title')
{{ ucfirst(Request::get('view')) }}
{{ trans_choice('budgeting::general.budget', 1) }} - {{ $financial_year }}
@endslot
@endcomponent


<!-- Main content -->

<section class="content no-print" id="vue-app">
	<div class="col-md-12">
		<form action="{{ Request::url() }}" id="financial_year_form">
			<input type="hidden" name="view" value="{{ Request::get('view') }}">
			<div class="form-group">
				<label for="year">{{ trans_choice('budgeting::general.financial_year', 1) }}</label>
				<input style="width: 20rem" type="text" class="form-control year-datepicker" name="year" id="financial_year"
					v-model="financial_year">
			</div>
		</form>
	</div>
	<div class="row">
		<div class="col-sm-4">
			<div class="box box-warning">
				
				<div class="box-body">
					<div class="row">
						<div class="col-sm-4">
							<span class="title-income">Income</span>
						</div>
						<div class="col-sm-4">
							
						</div>
						<div class="col-sm-4">
							<label class="label-income">Financial Year</label>
							<span class="val-income">2023</span>
						</div>
					</div>

					<div class="progress yellow">
						<span class="progress-left">
							<span class="progress-bar"></span>
						</span>
						<span class="progress-right">
							<span class="progress-bar"></span>
						</span>
						<div class="progress-value">75%</div>
					</div>

					<div class="row">
						<div class="col-sm-4">
							<label class="label-income">Income Budget</label>
							<span class="val-income">100.000.000</span>
						</div>
						<div class="col-sm-4">
							<label class="label-income">Actual Income</label>
							<span class="val-income">74.000.000</span>
						</div>
						<div class="col-sm-4">
							<label class="label-income">Diffence</label>
							<span class="val-income">-25.000.000</span>
						</div>
					</div>

				</div>
			</div>
		</div>
		<div class="col-sm-4">
			<div class="box box-warning">
				<div class="box-body">
					<div class="row">
						<div class="col-sm-4">
							<span class="title-income">Expense</span>
						</div>
						<div class="col-sm-4"></div>
						<div class="col-sm-4">
							<label class="label-income">Financial Year</label>
							<span class="val-income">2023</span>
						</div>
					</div>
						<div class="progress yellow">
							<span class="progress-left">
								<span class="progress-bar"></span>
							</span>
							<span class="progress-right">
								<span class="progress-bar"></span>
							</span>
							<div class="progress-value">85%</div>
						</div>
						
						<div class="row">
							<div class="col-sm-4">
								<label class="label-income">Income Budget</label>
								<span class="val-income">100.000.000</span>
							</div>
							<div class="col-sm-4">
								<label class="label-income">Actual Income</label>
								<span class="val-income">74.000.000</span>
							</div>
							<div class="col-sm-4">
								<label class="label-income">Diffence</label>
								<span class="val-income">-25.000.000</span>
							</div>
						</div>
					
				</div>
			</div>
		</div>
		<div class="col-sm-4">
			<div class="box box-warning" style="height: 21rem">
				
				<div class="box-body">
					<canvas id="Chart"></canvas>
				</div>
			</div>
		</div>
		
	</div>
	<div class="row">
		@component('budgeting::components.box')
		@slot('header')
		
		<div class="box-tools">
			<form action="{{ Request::url() }}" id="financial_year_form">
				<input type="hidden" name="view" value="{{ Request::get('view') }}">
				<div class="form-group">
					<select class="form-control" name="approval" id="approval">
                              <option selected>All Branches</option>
                              <option value="0">Lebak Bulus</option>
                            </select>
				</div>
			</form>
		</div>

		
		@endslot

		@slot('body')
		<div class="nav-tabs-custom">
			<ul class="nav nav-tabs nav-justified">
				<li class="@if (Request::get('view') == 'monthly') active @endif">
					<a href="{{ request()->view != 'monthly' ? $url->monthly : '#' }}" aria-expanded="true">
						<i class="fas fa-calendar" aria-hidden="true"></i>
						{{ trans_choice('budgeting::lang.monthly', 1) }}
					</a>
				</li>
				<li class="@if (Request::get('view') == 'quarterly') active @endif">
					<a href="{{ request()->view != 'quarterly' ? $url->quarterly : '#' }}" aria-expanded="true">
						<i class="fas fa-calendar" aria-hidden="true"></i>
						{{ trans_choice('budgeting::lang.quarterly', 1) }}
					</a>
				</li>
				<li class="@if (Request::get('view') == 'semester') active @endif">
					<a href="{{ request()->view != 'semester' ? $url->semester : '#' }}" aria-expanded="true">
						<i class="fas fa-calendar" aria-hidden="true"></i>
						{{ trans_choice('budgeting::lang.semester', 1) }}
					</a>
				</li>
				<li class="@if (Request::get('view') == 'yearly') active @endif">
					<a href="{{ request()->view != 'yearly' ? $url->yearly : '#' }}" aria-expanded="true">
						<i class="fas fa-calendar" aria-hidden="true"></i>
						{{ trans_choice('budgeting::lang.yearly', 2) }}
					</a>
				</li>
			</ul>

			<div class="tab-content">
				<div class="tab-pane active">

					{{-- Conditional views --}}

					@if (!empty($chart_of_accounts) && count($chart_of_accounts) > 0)
					@switch(Request::get('view'))
					@case('monthly')
					@include('budgeting::budget.b_controller.monthly_view')
					@break

					@case('quarterly')
					@include('budgeting::budget.b_controller.quarterly_view')
					@break

					@case('yearly')
					@include('budgeting::budget.b_controller.yearly_view')
					@break

					@default
					<div class="alert alert-info text-center">
						{{ trans('budgeting::lang.an_error_occurred') }}
					</div>
					@endswitch
					@else
					<div class="alert alert-info text-center">
						{{ trans('budgeting::lang.chart_of_account_needed_to_budget') }}
						{{ trans('budgeting::lang.add') }}
						<a href="{{ url('accounting/chart_of_account/create') }}">
							{{ trans('budgeting::lang.here') }}
						</a>
					</div>
					@endif

				</div>
			</div>
		</div>
		
		{{-- table budget --}}

		<div class="row">
			<div class="col-sm-8">
					<div class="box box-warning">
						<div class="box-header">
							<span class="title-income">Unreported Budget</span>
						</div>
						<div class="box-body">
							<div class="table-responsive">
								<table id="data-table" class="table table-striped table-condensed table-hover">
									<thead>
										<tr>
											<th>Name</th>
											<th>Branch</th>
											<th>Business Unit</th>
											<th>Late</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>Alfian</td>
											<td>Lebak Bulus</td>
											<td>SMP Cikal</td>
											<td>2 days</td>
											<td>
												<div class="btn-group">
													<button href="#" class="btn btn-danger dropdown-toggle btn-sm" data-toggle="dropdown"
														aria-expanded="false">Notify
													
													</button>
													
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
			</div>

			<div class="col-sm-4">
					<div class="box box-warning">
						<div class="box-header">
							<span class="title-income">Top Ten Budget</span>
						</div>
						<div class="box-body">
							<div class="table-responsive">
								<table id="data-table" class="table table-striped table-condensed table-hover">
									<thead>
										<tr>
											<th>Name</th>
											<th>Branch</th>
											<th>Business Unit</th>
											<th>Budget</th>
									
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>Alfian</td>
											<td>Lebak Bulus</td>
											<td>SMP Cikal</td>
											<td>20.000.000</td>
											
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
			</div>
		</div>
		<div class="row">
			
			<div class="col-sm-12">
					<div class="box box-warning">
						<div class="box-header">
							<span class="title-income">Propose Budget</span>
							<div class="box-tools">
								<button type="button" class="btn btn-success" data-toggle="modal" data-target="#budgetOwner">
									<i class="fas fa-plus"></i> Budget Owner
								</button>
							</div>
						</div>
						<div class="box-body">
							<div class="table-responsive">
								<table id="propose-budget" class="table table-striped table-condensed table-hover">
									<thead>
										<tr>
											<th></th>
											<th>Date</th>
											<th>Budget Owner</th>
											<th>Branch</th>
											<th>Biz Unit</th>
											<th>Department</th>
											<th>Amount</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td></td>
											<td>1-Jul-23</td>
											<td>
												<div>
													<input type="checkbox" aria-label="" />
													<label class="col-form-label" for="approval">Iwan Kurniawan</label>
												</div>
											</td>
											<td>Serpong</td>
											<td>TK Cikal</td>
											<td>HR</td>
											<td>100.000.000</td>
											<td>
												<div class="btn-group">
													<a href="#" 
														aria-expanded="false">View Detail
													
													</a>
													
												</div>
											</td>
										</tr>
									
									</tbody>
								</table>
							</div>
						</div>
					</div>
			</div>
		</div>


		@include('budgeting::budget.modals.budget_settings_modal')
		@include('budgeting::budget.modals.add_budget_owner_modal')
		@endslot
		@endcomponent
	</div>
</section>
@stop

@section('javascript')
<script>
	
	$(function() {
            $('.apply_for_all').on('click', function() {
                const id = $(this).attr('input_id')
                const value = $('#' + id).val();
                const view = "{{ Request::get('view') }}";

                switch (view) {
                    case 'monthly':
                        $("[id^=month_]").val(value);
                        break;

                    case 'quarterly':
                        $("[id^=quarter_]").val(value);
                        break;

                    default:
                        break;
                }

            });

            $('#financial_year').on('change', function() {
                document.getElementById('financial_year_form').submit();
            })
        })

        new Vue({
            el: '#vue-app',
            data() {
                return {
                    financial_year_start: "{{ $financial_year_start }}",
                    financial_year: "{{ $financial_year }}",
                    business_id: "{{ session('business.id') }}",
                    view: "{{ Request::get('view') }}",
                    chart_of_account_id: '',
                    chart_of_accounts: {!! json_encode($chart_of_accounts) !!},
                    months: [],
                    quarters: [],
                    yearly_budget: 0,
                    eliminate_decimals: true
                }
            },

            computed: {
                chart_of_account() {
                    const chart_of_account = this.chart_of_accounts.find(account => account.id == this.chart_of_account_id);
                    const default_chart_of_account = {
                        name: ''
                    };

                    return chart_of_account ?
                        chart_of_account :
                        default_chart_of_account;
                }
            },

            methods: {
                onClickEditBudget(e) {
                    this.chart_of_account_id = e.target.getAttribute('chart_of_account_id');

                    switch (this.view) {
                        case 'monthly':
                            !this.chart_of_account || this.chart_of_account.budget == null ?
                                this.setMonthlyBudget({}) :
                                this.setMonthlyBudget(this.chart_of_account.budget);
                            break;

                        case 'quarterly':
                            !this.chart_of_account || this.chart_of_account.budget == null ?
                                this.setQuarterlyBudget({}) :
                                this.setQuarterlyBudget(this.chart_of_account.budget);
                            break;

                        case 'yearly':
                            this.yearly_budget = !this.chart_of_account || this.chart_of_account.budget == null ?
                                0 :
                                this.chart_of_account.budget.yearly;
                            break;

                        default:
                            throw 'No view type found'
                            break;
                    }
                },

                setMonthlyBudget(budget) {
                    if (!Object.keys(budget).length > 0) {
                        for (let i = 1; i <= 12; i++) {
                            this.months[i] = 0;
                        }

                    } else {
                        for (let i = 1; i <= 12; i++) {
                            const month = `month_${i}`;
                            this.months[i] = budget[month];
                        }
                    }
                },

                setQuarterlyBudget(budget) {
                    if (!Object.keys(budget).length > 0) {
                        for (let i = 1; i <= 4; i++) {
                            this.quarters[i] = 0;
                        }

                    } else {
                        for (let i = 1; i <= 4; i++) {
                            this.quarters[i] = budget.quarterly[i];
                        }
                    }
                },
            },
        });

		const ctx = document.getElementById('Chart');

		new Chart(ctx, {
			type: 'bar',
			data: {
			labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
			datasets: [{
				label: 'Weekly',
				data: [12, 19, 3, 5, 2, 3],
				borderWidth: 1
			}]
			},
			options: {
			scales: {
				y: {
				beginAtZero: true
				}
			}
			}
		});


        $(document).ready(function() {
            $('#data-table').DataTable();
        });
        // $(document).ready(function() {
        //     $('#propose-budget').DataTable(){
		// 		select: {
		// 			style: 'os',
		// 			blurable: true
		// 			}
		// 	};
        // });
		
</script>
@endsection