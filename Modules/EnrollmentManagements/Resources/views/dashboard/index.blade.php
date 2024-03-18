@extends('layouts.app')

@section('title', __('enrollmentmanagements::lang.view_enrollment'))

@section('content')
	@include('enrollmentmanagements::layouts.nav')
	<!-- Content Header (Page header) -->
	<!-- Main content -->
	<section class="content no-print">
		@component('components.widget', ['class' => 'box-solid', 'title' => 'Summary Dashboard'])
			<div class="row">
				<div class="col-md-3">
					{!! $chart->container() !!}

				</div>
				<div class="col-md-9">
					{!! $highCart->container() !!}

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
	@section('css')
		<style>
            .highcharts-figure,
            .highcharts-data-table table {
                min-width: 320px;
                max-width: 800px;
                margin: 1em auto;
            }

            .highcharts-data-table table {
                font-family: Verdana, sans-serif;
                border-collapse: collapse;
                border: 1px solid #ebebeb;
                margin: 10px auto;
                text-align: center;
                width: 100%;
                max-width: 500px;
            }

            .highcharts-data-table caption {
                padding: 1em 0;
                font-size: 1.2em;
                color: #555;
            }

            .highcharts-data-table th {
                font-weight: 600;
                padding: 0.5em;
            }

            .highcharts-data-table td,
            .highcharts-data-table th,
            .highcharts-data-table caption {
                padding: 0.5em;
            }

            .highcharts-data-table thead tr,
            .highcharts-data-table tr:nth-child(even) {
                background: #f8f8f8;
            }

            .highcharts-data-table tr:hover {
                background: #f1f7ff;
            }

            input[type="number"] {
                min-width: 50px;
            }
		</style>
	@endsection
	@section('javascript')
		<script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/6.0.6/highcharts.js" charset="utf-8"></script>
		{!! $chart->script() !!}
		{!! $highCart->script() !!}
	@endsection
@stop