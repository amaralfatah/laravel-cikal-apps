@extends('layouts.app')
@section('title', __( 'tax_rate.tax_rates' ))

@section('content')
	@include('layouts.nav')
    <!-- Content Header (Page header) -->
    <section class="content-header no-print">
        <section class="content-header">
            <h1>@lang( 'tax_rate.tax_rates' )
                <small>@lang( 'tax_rate.dashboard' )</small>
            </h1>
        </section>
    </section>
	<!-- Main content -->
	<section class="content">
        <div class="row">

            <!-- ./col -->
            <div class="col-lg-6 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-green">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Tax Success</p>
                    </div>
                    <div class="icon">
                        <i>{{$countTransactionWithTaxId}}</i>
                    </div>
                </div>
            </div>
            <!-- ./col -->

            <div class="col-lg-6 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-orange">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Tax Pending</p>
                    </div>
                    <div class="icon">
                        <i>{{$countTransactionWithoutTaxId}}</i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="box box-warning">

                    <div class="box-body">

                        <div class="tab-container">
                            <ul class="nav nav-tabs nav-tabs-left nav-centered" role="tablist">
                                <li role="presentation" class="active">
                                    <a href="#dash-own" data-toggle="tab" role="tab">
                                        SUMMARY BUDGET REQUEST
                                    </a>
                                </li>
                                {{--<li role="presentation">
                                    <a href="#document" data-toggle="tab" role="tab">
                                        DOCUMENT
                                    </a>
                                </li>
                                <li role="presentation">
                                    <a href="#report" data-toggle="tab" role="tab">
                                        REPORT
                                    </a>
                                </li>--}}

                            </ul>
                            <div id="my_side_tabs" class="tab-content side-tabs side-tabs-left">
                                <div class="tab-pane fade in active" id="dash-own" role="tabpanel">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <h3>SUMMARY</h3>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="table-responsive tbl-own">
                                                <table id="table-tax-budget"
                                                       class="table table-striped table-condensed table-hover">
                                                    <thead>
                                                    <tr>
                                                        <th>Budget No</th>
                                                        <th>Date</th>
                                                        <th>Added By</th>
                                                        <th>Requiring attention</th>
                                                        <th>{{ __('Approve by creator') }}</th>
                                                        <th>{{ __('Approve by owner') }}</th>
                                                        <th>{{ __('Approve by controller') }}</th>
                                                        <th>{{ __('Tax Selection') }}</th>
                                                        <th>{{ __('Payment status')}}</th>
                                                        <th>Business Entities</th>
                                                        <th>Business Sites</th>
                                                        <th>Business Units</th>
                                                        <th>Description</th>
                                                        <th>Budget Type</th>
                                                        <th>CoA</th>
                                                        <th>Invoice</th>
                                                        <th>Amount</th>
                                                        {{--<th>Action</th>--}}
                                                    </tr>
                                                    </thead>
                                                    {{--<tbody>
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
                                                                <i class="fa fa-eye"
                                                                   class="text-primary"></i>
                                                            </a>
                                                            <a href="">
                                                                <i class="fa fa-edit"
                                                                   class="text-warning"></i>
                                                            </a>
                                                            <a href="">
                                                                <i class="fa fa-trash"
                                                                   class="text-danger"></i>
                                                            </a>
                                                        </td>
                                                    </tr>

                                                    </tbody>--}}
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="document" role="tabpanel">
                                    <h3>Budget Document</h3>
                                    <div class="row">
                                        <div class="table-responsive tbl-own">
                                            <table id="data-table-recent"
                                                   class="table table-striped table-condensed table-hover">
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
                                            <table id="data-table-recent"
                                                   class="table table-striped table-condensed table-hover">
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
    </section>

    <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>

@stop

@section('javascript')
    <script>
        $(document).ready(function() {
            budget_table = $('#table-tax-budget').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/tax-rates/budget-request-table',
                    data: function (d) {
                    },
                },
                columns: [
                    {data: 'budget_no', name: 'budget_no'},
                    {data: 'date', name: 'date'},
                    {data: 'added_by', name: 'added_by'},
                    {data: 'payment_type', name: 'budget_requests.payment_type'},
                    {data: 'approval_creator', name: 'approval_creator'},
                    {data: 'approval_owner', name: 'approval_owner'},
                    {data: 'approval_controller', name: 'approval_controller'},
                    {data: 'tax_rate_name', name: 'budget_requests.tax_rate_name'},
                    {data: 'status', name: 'budget_requests.status'},
                    {data: 'entities_name', name: 'entities_name'},
                    {data: 'sites_name', name: 'sites_name'},
                    {data: 'units_name', name: 'units_name'},
                    {data: 'desc', name: 'budget_requests.desc'},
                    {data: 'budget_type', name: 'budget_requests.budget_type'},
                    {data: 'coa_name', name: 'budget_requests.coa'},
                    {data: 'invoice_type', name: 'budget_requests.invoice_type'},
                    {data: 'amount', name: 'budget_requests.amount'},
                ],
            });


            $(document).on('click', '.edit_budget_status', function () {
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

            // @if(auth()->user()->can('budgeting.approval_as_creator'))
            // $(document).on('click', '.edit_budget_status_creator', function () {
            //     var url = $(this).data('href');
            //     $.ajax({
            //         method: 'GET',
            //         url: url,
            //         dataType: 'html',
            //         success: function (result) {
            //             $('#status_modal').html(result).modal('show');
            //         }
            //     });
            // });
            // @endif

            // @if(auth()->user()->can('budgeting.approval_as_owner'))
            // $(document).on('click', '.edit_budget_status_owner', function () {
            //     var url = $(this).data('href');
            //     $.ajax({
            //         method: 'GET',
            //         url: url,
            //         dataType: 'html',
            //         success: function (result) {
            //             $('#status_modal').html(result).modal('show');
            //         }
            //     });
            // });
            // @endif

            // @if(auth()->user()->can('budgeting.approval_as_controller'))
            // $(document).on('click', '.edit_budget_status_controller', function () {
            //     var url = $(this).data('href');
            //     $.ajax({
            //         method: 'GET',
            //         url: url,
            //         dataType: 'html',
            //         success: function (result) {
            //             $('#status_modal').html(result).modal('show');
            //         }
            //     });
            // });
            // @endif

            $(document).on('submit', 'form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ', function (e) {
                e.preventDefault();
                var data = $(this).serialize();
                var ladda = Ladda.create(document.querySelector('.ladda-button'));
                ladda.start();
                $.ajax({
                    method: $(this).attr("method"),
                    url: $(this).attr("action"),
                    dataType: "json",
                    data: data,
                    success: function (result) {
                        ladda.stop();
                        if (result.success == true) {
                            $('#status_modal').modal('hide');
                            if (result.msg) {
                                toastr.success(result.msg);
                            }
                            budget_table.ajax.reload();
                        } else {
                            toastr.error(result.msg);
                        }
                    }
                });
            });

        });
    </script>
@endsection

