@extends('layouts.app')
@section('title', __('e-Budgeting'))
@section('content')
{{ ucfirst(Request::get('view')) }}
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
		@component('budgeting::components.box')
		@slot('header')
		
		{{-- <div class="box-tools">
			<form action="{{ Request::url() }}" id="financial_year_form">
				<input type="hidden" name="view" value="{{ Request::get('view') }}">
				<div class="form-group">
					<button type="button" class="btn btn-success" data-toggle="modal" data-target="#budgetOwner">
						<i class="fas fa-plus"></i> Create Budget
					</button>
				</div>
			</form>
		</div> --}}

		
		@endslot

		@slot('body')
	
		
				<div class="row">
					<div class="col-sm-12">
						<div class="box box-warning">
							
							<div class="box-body">

							<div class="tab-container">
								<ul class="nav nav-tabs nav-tabs-left nav-centered" role="tablist">
									<li role="presentation" class="active">
										<a href="#dash-own" data-toggle="tab" role="tab">
											BUDGET DASHBOARD
										</a>
									</li>
									<li role="presentation">
										<a href="#document" data-toggle="tab" role="tab">
											DOCUMENT
										</a>
									</li>
									<li role="presentation">
										<a href="#report" data-toggle="tab" role="tab">
											REPORT
										</a>
									</li>
									
								</ul>
								<div id="my_side_tabs" class="tab-content side-tabs side-tabs-left">
									<div class="tab-pane fade in active" id="dash-own" role="tabpanel">
										<div class="col-sm-12">
											<div class="row">
												<div class="col-md-4">
													<h3>Recent Budget</h3>
												</div>
												<div class="col-md-8">
													<div style="float: right">
														<button type="button" class="btn btn-success" data-toggle="modal" data-target="#budgetOwner">
															<i class="fas fa-plus"></i> Create Budget
														</button>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="table-responsive tbl-own" >
													<table id="data-table-recent" class="table table-striped table-condensed table-hover">
														<thead>
															<tr>
																<th>ID</th>
																<th>Date</th>
																<th>Description</th>
																<th>Budget Type</th>
																<th>CoA</th>
																<th>Invoice</th>
																<th>Amount</th>
																<th>Status</th>
																<th>Action</th>
															</tr>
														</thead>
														<tbody>
															<tr>
																<td>INV-123123</td>
																<td>18-Oct-23</td>
																<td>Pembelian alat peraga</td>
																<td>Advace</td>
																<td>Expense</td>
																<td>All</td>
																<td>50.000.000</td>
																<td>
																	<span class="text-primary">On Process</span>
																</td>
																<td>
																	<a href="">
																		<i class="fa fa-eye" class="text-primary"></i>
																	</a>
																	<a href="">
																		<i class="fa fa-edit" class="text-warning"></i>
																	</a>
																	<a href="">
																		<i class="fa fa-trash" class="text-danger"></i>
																	</a>
																</td>
															</tr>
															
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>

									<div class="tab-pane fade" id="document" role="tabpanel">
										<h3>Budget Document</h3>
										<div class="row">
											<div class="table-responsive tbl-own">
												<table id="data-table-recent" class="table table-striped table-condensed table-hover">
													<thead>
														<tr>
															<th>ID</th>
															<th>Date</th>
															<th>Description</th>
															<th>Budget Type</th>
															<th>CoA</th>
															<th>Payment Date</th>
															<th>Amount</th>
															<th>Status</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<tr>
															<td>INV-123123</td>
															<td>18-Oct-23</td>
															<td>Pembelian alat peraga</td>
															<td>Advance</td>
															<td>Expense</td>
															<td>19-Oct-23</td>
															<td>50.000.000</td>
															<td>Not Reported</td>
															<td>
																<b>Upload</b>
															</td>
														</tr>
										
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<div class="tab-pane fade" id="report" role="tabpanel">
										<h3>Budget Document</h3>
										<div class="row">
											<div class="table-responsive tbl-own">
												<table id="data-table-recent" class="table table-striped table-condensed table-hover">
													<thead>
														<tr>
															<th>ID</th>
															<th>Date</th>
															<th>Description</th>
															<th>Budget Type</th>
															<th>CoA</th>
															<th>Invoice</th>
															<th>Amount</th>
															<th>Status</th>
														</tr>
													</thead>
													<tbody>
														<tr>
															<td>INV-123123</td>
															<td>18-Oct-23</td>
															<td>Pembelian alat peraga</td>
															<td>Advance</td>
															<td>Expense</td>
															<td>19-Oct-23</td>
															<td>50.000.000</td>
															<td>
																<span class="text-success">Paid</span>
															</td>
														</tr>
														<tr>
															<td>INV-123123</td>
															<td>18-Oct-23</td>
															<td>Pembelian alat peraga</td>
															<td>Advance</td>
															<td>Expense</td>
															<td>19-Oct-23</td>
															<td>50.000.000</td>
															<td>
																<span class="text-success">Paid</span>
															</td>
														</tr>
										
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>


		{{-- tab  --}}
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
					@include('budgeting::budget.b_owner.monthly_view')
					@break

					@case('quarterly')
					@include('budgeting::budget.b_owner.quarterly_view')
					@break

					@case('yearly')
					@include('budgeting::budget.b_owner.yearly_view')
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
			<div class="col-sm-12">
					<div class="box box-warning">
						<div class="box-header">
							<span class="title-income">My Budget Request</span>
						</div>
						<div class="box-body">
							<div class="table-responsive">
								<table id="data-table" class="table table-striped table-condensed table-hover">
									<thead>
										<tr>
											<th>ID</th>
											<th>Budget Item</th>
											<th>Date</th>
											<th>Type</th>
											<th>Amount</th>
											<th>Status</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>BR-1283192</td>
											<td>Pembelian Modul Buku pembelajaran</td>
											<td>3-Okt-23</td>
											<td>Asset</td>
											<td>140.000.000</td>
											<td>
												<span class="text-primary">On Process</span>
											</td>
											<td>
												<a href="">
													<i class="fa fa-eye" class="text-primary"></i>
												</a>
												<a href="">
													<i class="fa fa-edit" class="text-warning"></i>
												</a>
												<a href="">
													<i class="fa fa-trash" class="text-danger"></i>
												</a>
											</td>
										</tr>
										<tr>
											<td>BR-1231323</td>
											<td>Pembelian Alat Peraga Sekolah</td>
											<td>20-Okt-23</td>
											<td>Asset</td>
											<td>120.000.000</td>
											<td>
												<span class="text-success">Paid</span>
											</td>
											<td>
												<a href="">
													<i class="fa fa-eye" class="text-primary"></i>
												</a>
												<a href="">
													<i class="fa fa-edit" class="text-warning"></i>
												</a>
												<a href="">
													<i class="fa fa-trash" class="text-danger"></i>
												</a>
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
		{{-- @include('budgeting::budget.modals.add_budget_owner_modal') --}}
		@include('budgeting::budget.modals.add_budget_owner_modal_wizard')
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

@section('css')
 <style>
	.btn-secondary{
		padding: 12px 20px;
	}
	#regForm {
	padding: 40px;
	}
	
	/* Style the input fields */
	input {
	padding: 10px;
	width: 100%;
	font-size: 17px;
	font-family: Raleway;
	border: 1px solid #aaaaaa;
	}
	
	/* Mark input boxes that gets an error on validation: */
	input.invalid {
	background-color: #ffdddd;
	}
	
	/* Hide all steps by default: */
	.tab {
	display: none;
	}
	
	/* Make circles that indicate the steps of the form: */
	.step {
	height: 15px;
	width: 15px;
	margin: 0 2px;
	background-color: #bbbbbb;
	border: none;
	border-radius: 50%;
	display: inline-block;
	opacity: 0.5;
	}
	
	/* Mark the active step: */
	.step.active {
	opacity: 1;
	}
	
	/* Mark the steps that are finished and valid: */
	.step.finish {
	background-color: #04AA6D;
	}

	.tbl-own{
		background-color: #fff;
		padding:10px
	}

	/* budget owner */
	.tab-container {
	/* background: #344152; */
	padding: 0;
	/* border: solid 1px #444; */
	/* height: 440px; */
	overflow: hidden;
	width: 100%;
	}
	.nav-tabs.nav-tabs-left {
	float: left;
	border-right: 0;
	}
	.nav-tabs.nav-tabs-left li a {
	margin-right: 0;
		border-radius: 0;
	border-right: none;
	}
	.nav-tabs.nav-tabs-left {
	border-bottom: 0;
	max-width: 33%;
	}
	.nav-tabs.nav-tabs-left li {
	float: none;
	margin: 0;
		text-align: left;
	}
	.nav-tabs.nav-tabs-left li a,
	.nav-tabs.nav-tabs-right li a {
	/* background-color: #344152; */
	color: #000;
	}
	.nav-tabs.nav-tabs-left li a:hover,
	.nav-tabs.nav-tabs-right li a:hover {
		background-color: #f5faff;
		border-color: #f54f37;
		color: #444;
	}
	.nav-tabs.nav-tabs-left li.active a,
	.nav-tabs.nav-tabs-right li.active a,
	.nav-tabs.nav-tabs-left li.active .glyphicon,
	.nav-tabs.nav-tabs-right li.active .glyphicon {
		background-color: #f5faff;
	color: #333;
	}
	.nav-tabs.nav-tabs-left li.active a:hover,
	.nav-tabs.nav-tabs-right li.active a:hover,
	.nav-tabs.nav-tabs-left li.active .glyphicon:hover,
	.nav-tabs.nav-tabs-right li.active .glyphicon:hover {
	color: #444;
	}
	.nav-tabs.nav-tabs-left li.active a,
	.nav-tabs.nav-tabs-right li.active a,
	.nav-tabs.nav-tabs-left li.active a:hover,
	.nav-tabs.nav-tabs-right li.active a:hover,
	.nav-tabs.nav-tabs-left li.active a:focus,
	.nav-tabs.nav-tabs-right li.active a:focus {
	background-color: #f5faff;
	}
	.nav-tabs.nav-tabs-left li:not(:last-of-type),
	.nav-tabs.nav-tabs-right li:not(:last-of-type) {
	margin-bottom: -1px;
	}
	.tab-content {
		background: #fff;
		height: 440px;
		overflow-y: scroll;
	}
	.tab-content.side-tabs .tab-pane {
		display: none;
		padding: 20px;
		overflow-y: auto;
	}
	.tab-content.side-tabs-left {
		margin-left: 45px;
	}
	.tab-content.side-tabs-left .tab-pane {
		border-radius: 0;
	}
	.tab-content.side-tabs-left .tab-pane.active {
		display: block;
		background-color: #f5faff;
		border-color: #fff;
		color: #333;
		font-weight: 300;
		letter-spacing: 0.1em;
	}
	.tab-content.side-tabs-right {
		margin-right: 45px;
	}
	.tab-content.side-tabs-right .tab-pane {
		border-radius: 4px 0 0 4px;
	}
	main > .row:not(:first-of-type) {
		margin-top: 1.1em;
	}
		col.time,
		col.repname {
		width: 12em;
	}
	col.did {
		width: 9em;
	}
	.nav-tabs>li>a,.nav-tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover {
		border: none;
	}

</style>	
@endsection

@section('css')
<link rel="stylesheet"
	href="{{  Module::asset('budgeting:css/app.css').'?version='.config('budgeting.module_version') }}">
@endsection
@section('javascript')
<script src="{{ Module::asset('budgeting:js/app.js').'?version='.config('budgeting.module_version') }}"></script>
@endsection
