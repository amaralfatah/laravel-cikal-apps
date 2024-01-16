@extends('layouts.app')
@section('title', __('lang_v1.customer_groups_report'))

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>{{ __('lang_v1.customer_groups_report') }}</h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                @component('components.filters', ['title' => __('report.filters')])
                    {!! Form::open([
                        'url' => action([\App\Http\Controllers\ReportController::class, 'getCustomerGroup']),
                        'method' => 'get',
                        'id' => 'cg_report_filter_form',
                    ]) !!}
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('cg_customer_group_id', __('lang_v1.customer_group_name') . ':') !!}
                            {!! Form::select('cg_customer_group_id', $customer_group, null, [
                                 'placeholder' => __('lang_v1.customer_group_name'),
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'id' => 'cg_customer_group_id',
                            ]) !!}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('cg_location_id', __('Business Entities') . ':') !!}
                            {!! Form::select('cg_location_id', $business_locations, null, [
                             'placeholder' => __('Business Entities'),

                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('cg_site_id', __('Business Sites') . ':') !!}
                            {!! Form::select('cg_site_id', $businessSites, null, [
                             'placeholder' => __('Business Sites'),
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('cg_unit_id', __('Business Units') . ':') !!}
                            {!! Form::select('cg_unit_id', $businessUnits, null, [
                                                             'placeholder' => __('Business Units'),

                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                            ]) !!}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('cg_date_range', __('report.date_range') . ':') !!}
                            {!! Form::text('date_range', null, [
                                'placeholder' => __('lang_v1.select_a_date_range'),
                                'class' => 'form-control',
                                'id' => 'cg_date_range',
                                'readonly',
                            ]) !!}
                        </div>
                    </div>

                    {!! Form::close() !!}
                @endcomponent
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                @component('components.widget', ['class' => 'box-primary'])
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="cg_report_table">
                            <thead>
                                <tr>
                                    <th>@lang('lang_v1.customer_group')</th>
                                    <th>@lang('report.total_sell')</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                @endcomponent
            </div>
        </div>
    </section>
    <!-- /.content -->

@endsection

@section('javascript')

    <script type="text/javascript">
        $(document).ready(function() {

            $(document).on('change', '#cg_location_id', function() {
                getSites();
            });

            $(document).on('change', '#cg_site_id', function() {
                getUnits();
            });
        });


        function getSites() {

            var data = {
                entities_id: $("#cg_location_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    console.log(data, result);
                    $('select#cg_site_id').html(result);
                }
            });
        }

        function getUnits() {
            var data = {
                sites_id: $("#cg_site_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#cg_unit_id').html(result);
                }
            });
        }

        $(document).ready(function() {
            if ($('#cg_date_range').length == 1) {
                $('#cg_date_range').daterangepicker(
                    dateRangeSettings,
                    function(start, end) {
                        $('#cg_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(
                            moment_date_format));
                        cg_report_table.ajax.reload();
                    }
                );

                $('#cg_date_range').on('cancel.daterangepicker', function(ev, picker) {
                    $(this).val('');
                    cg_report_table.ajax.reload();
                });
            }

            cg_report_table = $('#cg_report_table').DataTable({
                processing: true,
                serverSide: true,
                "ajax": {
                    "url": "/reports/customer-group",
                    "data": function(d) {
                        d.location_id = $('#cg_location_id').val();
                        d.business_sites_id = $('#cg_site_id').val();
                        d.business_unit_id = $('#cg_unit_id').val();
                        d.customer_group_id = $('#cg_customer_group_id').val();
                        d.start_date = $('#cg_date_range').data('daterangepicker').startDate.format(
                            'YYYY-MM-DD');
                        d.end_date = $('#cg_date_range').data('daterangepicker').endDate.format(
                            'YYYY-MM-DD');
                    }
                },
                columns: [{
                        data: 'name',
                        name: 'CG.name'
                    },
                    {
                        data: 'total_sell',
                        name: 'total_sell',
                        searchable: false
                    }
                ],
                "fnDrawCallback": function(oSettings) {
                    __currency_convert_recursively($('#cg_report_table'));
                }
            });
            //Customer Group report filter
            $('select#cg_location_id, #cg_site_id,#cg_unit_id,select#cg_customer_group_id, #cg_date_range').change(function() {
                cg_report_table.ajax.reload();
            });
        })
    </script>
@endsection
