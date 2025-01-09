@extends('layouts.app')
@section('title', __('lang_v1.tuition_dashboard'))

@section('content')
    @include('tuition.partials.nav')

    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <div class="box box-warning">
                    <div class="box-body">
                        <div class="tab-container">
                            <ul class="nav nav-tabs nav-tabs-left nav-centered" role="tablist">
                                <li role="presentation" class="active">
                                    <a href="#dash-own" data-toggle="tab" role="tab"></a>
                                </li>
                            </ul>
                            <div id="my_side_tabs" class="tab-content side-tabs side-tabs-left">
                                <div class="tab-pane fade in active" id="dash-own" role="tabpanel">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="table-responsive tbl-own" id="enrol">
                                                <table id="table-payment-budget" class="table table-striped table-condensed table-hover">
                                                    <thead>
                                                    <tr>
                                                        <th>{{ __('Student ID') }}</th>
                                                        <th>{{ __('accounting::core.name') }}</th>
                                                        <th>{{ __('Grade') }}</th>
                                                        <th>{{ __('Period') }}</th>
                                                        <th>{{ __('Discount CTM') }}</th>
                                                        <th>{{ __('Discount Siblings') }}</th>
                                                        <th>{{ __('Discount Annual') }}</th>
                                                        <th>{{ __('Discount Other') }}</th>
                                                        <th>{{ __('Type') }}</th>
                                                        <th>{{ __('Sell Date') }}</th>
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
            </div>
        </div>

        <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade view_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    </section>
@stop

@section('javascript')
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('#payment_list_filter_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function (start, end) {
                    $('#payment_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                    budget_table.ajax.reload();
                }
            );

            $('#payment_list_filter_date_range').on('cancel.daterangepicker', function() {
                $('#payment_list_filter_date_range').val('');
                budget_table.ajax.reload();
            });

            budget_table = $('#table-payment-budget').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                ajax: {
                    url: '/tuition',
                    data: function (d) {
                        if ($('#payment_list_filter_date_range').val()) {
                            var start = $('#payment_list_filter_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                            var end = $('#payment_list_filter_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }
                        d.business_sites_id = $('#payment_list_filter_site_id').val();
                        d.location_id = $('#payment_list_filter_location_id').val();
                        d.business_units_id = $('#payment_list_filter_unit_id').val();
                    },
                },
                columns: [
                    { data: 'student_id', name: 'student_id' },
                    { data: 'student_name', name: 'student_name' },
                    { data: 'grade', name: 'grade' },
                    { data: 'period', name: 'period' },
                    { data: 'discount_ctm', name: 'discount_ctm' },
                    { data: 'discount_sibling', name: 'discount_sibling' },
                    { data: 'discount_annual', name: 'discount_annual' },
                    { data: 'discount_other', name: 'discount_other' },
                    { data: 'invoice_type', name: 'invoice_type' },
                    { data: 'sale_date', name: 'sale_date' },
                ],
            });

            $(document).on('click', '.show_detail_budget', function () {
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function (result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });

            $(document).on('change', '#payment_list_filter_location_id', function () {
                getSites();
            });

            $(document).on('change', '#payment_list_filter_site_id', function () {
                getUnits();
            });

            $(document).on('change', '#payment_list_filter_unit_id', function () {
                budget_table.ajax.reload();
            });

            function getSites() {
                var data = { entities_id: $('#payment_list_filter_location_id').val() };
                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        $('#business_sites_id').html(result);
                    }
                });
            }

            function getUnits() {
                var data = {
                    sites_id: $('#payment_list_filter_site_id').val(),
                    entities_id: $('#payment_list_filter_location_id').val(),
                };
                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        $('#payment_list_filter_unit_id').html(result);
                    }
                });
            }
        });
    </script>
@endsection
