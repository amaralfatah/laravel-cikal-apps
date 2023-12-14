@extends('layouts.app')
@section('title', __( 'lang_v1.payment_dashboard' ))

@section('content')
	@include('layouts.nav_payment')
    <!-- Content Header (Page header) -->
    <section class="content-header no-print">
        <section class="content-header">
            <h1>Payment
                <small>Dashboard</small>
            </h1>
        </section>
    </section>
	<!-- Main content -->
	<section class="content">
        <div class="row">

            <!-- ./col -->
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-orange">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Payment Due</p>
                    </div>
                    <div class="icon">
                        <i>{{$countPaymentDue}}</i>
                    </div>
                </div>
            </div>
            <!-- ./col -->

            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-blue">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Payment Partial</p>
                    </div>
                    <div class="icon">
                        <i>{{$countPaymentPartial}}</i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-green">
                    <div class="inner">
                        <h4><strong><span class="no_charts_of_account">&nbsp;</span></strong></h4>
                        <p>Total Tax Paid</p>
                    </div>
                    <div class="icon">
                        <i>{{$countPaymentPaid}}</i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="box box-warning">

                    <div class="box-body">

                        <div class="tab-container">
                            <ul class="nav nav-tabs nav-tabs-left nav-centered" role="tablist">
                                <li role="presentation" class="active">
                                    <a href="#dash-own" data-toggle="tab" role="tab">
                                        LIST BUDGET REQUEST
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
                                                <h3>LIST</h3>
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
        <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
		<div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
		<div class="modal fade view_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
		<div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    </section>
@stop

{{-- @section('javascript')
    <script>
        $(document).ready(function() {

            @if(auth()->user()->can('budgeting.change_status'))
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

            $(document).on('click', '.view_payment_modal ', function () {
                $('#status_modal').modal('hide');
            });

            @endif
            budget_table = $('#table-tax-budget').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/payment-dashboard/list-budget-request',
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


            // $(document).on('click', '.edit_budget_status', function () {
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

            // $(document).ready(function () {
            //     @if(auth()->user()->can('budgeting.change_status'))
            //     $(document).on('click', '.edit_budget_status', function () {
            //         var url = $(this).data('href');
            //         $.ajax({
            //             method: 'GET',
            //             url: url,
            //             dataType: 'html',
            //             success: function (result) {
            //                 $('#status_modal').html(result).modal('show');
            //             }
            //         });
            //     });

            //     $(document).on('click', '.view_payment_modal ', function () {
            //         $('#status_modal').modal('hide');
            //     });

            //     @endif
            // });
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

        $(document).ready(function () {
            @if(auth()->user()->can('budgeting.change_status'))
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

            $(document).on('click', '.view_payment_modal ', function () {
                $('#status_modal').modal('hide');
            });

            @endif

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

            // $(document).on('submit', 'form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ', function (e) {
            //     e.preventDefault();
            //     var data = $(this).serialize();
            //     var ladda = Ladda.create(document.querySelector('.ladda-button'));
            //     ladda.start();
            //     $.ajax({
            //         method: $(this).attr("method"),
            //         url: $(this).attr("action"),
            //         dataType: "json",
            //         data: data,
            //         success: function (result) {
            //             ladda.stop();
            //             if (result.success == true) {
            //                 $('#status_modal').modal('hide');
            //                 if (result.msg) {
            //                     toastr.success(result.msg);
            //                 }
            //                 budget_table.ajax.reload();
            //             } else {
            //                 toastr.error(result.msg);
            //             }
            //         }
            //     });
            // });

            // console.log("Document is ready!");
            // $(document).on('change', '#business_entities_id', function () {
            //     getSites();
            // });

            // $(document).on('change', '#business_sites_id', function () {
            //     getUnits();
            //     getUnits('_checkbox');
            // });


            // function getSites() {
            //     var data = {
            //         entities_id: $("#business_entities_id").val()
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-entities/get-entities',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //             $('select#business_sites_id').html(result);
            //         }
            //     });
            // }

            // function getUnits(formType = null) {
            //     var data = {
            //         sites_id: $("#business_sites_id").val(),
            //         form_type: formType
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-units/get-units',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //             if (formType == '_checkbox') {
            //                 $('#split_business_units_checkbox').html(result);
            //             } else {
            //                 $('select#business_units_id').html(result);
            //             }
            //         }
            //     });
            // }

            // function getSitesSplit() {
            //     var data = {
            //         entities_id: $("#split_business_entities_id").val()
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-entities/get-entities',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //             $('select#split_business_sites_id').html(result);
            //         }
            //     });
            // }

            // function getUnitsSplit(formType = '') {
            //     var data = {
            //         sites_id: $("#split_business_sites_id").val(),
            //         form_type: formType
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-units/get-units',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //             if (formType == 'checkbox') {
            //                 $('#split_business_units_checkbox').html(result);
            //             } else {
            //                 $('select#split_business_units_id').html(result);
            //             }
            //         }
            //     });
            // }


            // budget_table = $('#data-table-recent').DataTable({
            //     processing: true,
            //     serverSide: true,
            //     ajax: {
            //         url: '/budget/requests',
            //         data: function (d) {
            //         },
            //     },
            //     columns: [
            //         {data: 'budget_no', name: 'budget_no'},
            //         {data: 'date', name: 'date'},
            //         {data: 'added_by', name: 'added_by'},
            //         {data: 'payment_type', name: 'budget_requests.payment_type'},
            //         {data: 'approval_creator', name: 'approval_creator'},
            //         {data: 'approval_owner', name: 'approval_owner'},
            //         {data: 'approval_controller', name: 'approval_controller'},
            //         {data: 'tax_rate_name', name: 'budget_requests.tax_rate_name'},
            //         {data: 'status', name: 'budget_requests.status'},
            //         {data: 'entities_name', name: 'entities_name'},
            //         {data: 'sites_name', name: 'sites_name'},
            //         {data: 'units_name', name: 'units_name'},
            //         {data: 'desc', name: 'budget_requests.desc'},
            //         {data: 'budget_type', name: 'budget_requests.budget_type'},
            //         {data: 'coa_name', name: 'budget_requests.coa'},
            //         {data: 'invoice_type', name: 'budget_requests.invoice_type'},
            //         {data: 'amount', name: 'budget_requests.amount'},
            //     ],
            // });


            // --saving data

            // $('.budget_add_modal').on('shown.bs.modal', function (e) {
            //     $('form#budgeting_add_form')
            //         .submit(function (e) {
            //             e.preventDefault();
            //         })
            //         .validate({
            //             submitHandler: function (form) {
            //                 e.preventDefault();
            //                 var data = $(form).serialize();
            //                 // const result = urlEncodedStringToJson(data);
            //                 // console.log(JSON.stringify(result, null, 2));
            //                 // console.log(data, $(form))
            //                 $.ajax({
            //                     method: 'POST',
            //                     url: $(form).attr('action'),
            //                     dataType: 'json',
            //                     data: data,
            //                     beforeSend: function (xhr) {
            //                         __disable_submit_button($(form).find('button[type="submit"]'));
            //                     },
            //                     success: function (result) {
            //                         if (result.success == true) {
            //                             $('div.budget_add_modal').modal('hide');
            //                             // $('div.location_edit_modal').modal('hide');
            //                             toastr.success(result.msg);
            //                             budget_table.ajax.reload();
            //                         } else {
            //                             toastr.error(result.msg);
            //                         }
            //                     },
            //                 });
            //             },
            //         });
            // });

        });
    </script>
@endsection --}}

@section('javascript')
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    <script type='text/javascript'>


        $(document).ready(function () {

            budget_table = $('#table-tax-budget').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/payment-dashboard/list-budget-request',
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
            // $(document).on('click', '.show_detail_budget', function () {
            //     console.log('aa');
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

            @if(auth()->user()->can('budgeting.change_status'))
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

            $(document).on('click', '.view_payment_modal ', function () {
                $('#status_modal').modal('hide');
            });

            @endif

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

            // console.log("Document is ready!");
            // $(document).on('change', '#business_entities_id', function () {
            //     getSites();
            // });

            // $(document).on('change', '#business_sites_id', function () {
            //     getUnits();
            //     getUnits('_checkbox');
            // });


            // function getSites() {
            //     var data = {
            //         entities_id: $("#business_entities_id").val()
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-entities/get-entities',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //             $('select#business_sites_id').html(result);
            //         }
            //     });
            // }

            // function getUnits(formType = null) {
            //     var data = {
            //         sites_id: $("#business_sites_id").val(),
            //         form_type: formType
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-units/get-units',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //             if (formType == '_checkbox') {
            //                 $('#split_business_units_checkbox').html(result);
            //             } else {
            //                 $('select#business_units_id').html(result);
            //             }
            //         }
            //     });
            // }

            // function getSitesSplit() {
            //     var data = {
            //         entities_id: $("#split_business_entities_id").val()
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-entities/get-entities',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //             $('select#split_business_sites_id').html(result);
            //         }
            //     });
            // }

            // function getUnitsSplit(formType = '') {
            //     var data = {
            //         sites_id: $("#split_business_sites_id").val(),
            //         form_type: formType
            //     };

            //     $.ajax({
            //         method: 'GET',
            //         url: '/business-units/get-units',
            //         dataType: 'html',
            //         data: data,
            //         success: function (result) {
            //             if (formType == 'checkbox') {
            //                 $('#split_business_units_checkbox').html(result);
            //             } else {
            //                 $('select#split_business_units_id').html(result);
            //             }
            //         }
            //     });
            // }


            // budget_table = $('#data-table-recent').DataTable({
            //     processing: true,
            //     serverSide: true,
            //     ajax: {
            //         url: '/budget/requests',
            //         data: function (d) {
            //         },
            //     },
            //     columns: [
            //         {data: 'budget_no', name: 'budget_no'},
            //         {data: 'date', name: 'date'},
            //         {data: 'added_by', name: 'added_by'},
            //         {data: 'payment_type', name: 'budget_requests.payment_type'},
            //         {data: 'approval_creator', name: 'approval_creator'},
            //         {data: 'approval_owner', name: 'approval_owner'},
            //         {data: 'approval_controller', name: 'approval_controller'},
            //         {data: 'tax_rate_name', name: 'budget_requests.tax_rate_name'},
            //         {data: 'status', name: 'budget_requests.status'},
            //         {data: 'entities_name', name: 'entities_name'},
            //         {data: 'sites_name', name: 'sites_name'},
            //         {data: 'units_name', name: 'units_name'},
            //         {data: 'desc', name: 'budget_requests.desc'},
            //         {data: 'budget_type', name: 'budget_requests.budget_type'},
            //         {data: 'coa_name', name: 'budget_requests.coa'},
            //         {data: 'invoice_type', name: 'budget_requests.invoice_type'},
            //         {data: 'amount', name: 'budget_requests.amount'},
            //     ],
            // });


            // --saving data

            $('.budget_add_modal').on('shown.bs.modal', function (e) {
                $('form#budgeting_add_form')
                    .submit(function (e) {
                        e.preventDefault();
                    })
                    .validate({
                        submitHandler: function (form) {
                            e.preventDefault();
                            var data = $(form).serialize();
                            // const result = urlEncodedStringToJson(data);
                            // console.log(JSON.stringify(result, null, 2));
                            // console.log(data, $(form))
                            $.ajax({
                                method: 'POST',
                                url: $(form).attr('action'),
                                dataType: 'json',
                                data: data,
                                beforeSend: function (xhr) {
                                    __disable_submit_button($(form).find('button[type="submit"]'));
                                },
                                success: function (result) {
                                    if (result.success == true) {
                                        $('div.budget_add_modal').modal('hide');
                                        // $('div.location_edit_modal').modal('hide');
                                        toastr.success(result.msg);
                                        budget_table.ajax.reload();
                                    } else {
                                        toastr.error(result.msg);
                                    }
                                },
                            });
                        },
                    });
            });

        });

        $(document).on('change', '#show_all_entities', function () {
            var entitiesDropdown = $('#business_entities_id');
            entitiesDropdown.prop('disabled', $(this).is(':checked'));
        });

        $(document).on('change', '#show_all_sites', function () {
            var sitesDropdown = $('#business_sites_id');
            sitesDropdown.prop('disabled', $(this).is(':checked'));
        });

        $(document).on('change', '#show_all_units', function () {
            var unitsDropdown = $('#business_units_id');
            unitsDropdown.prop('disabled', $(this).is(':checked'));
        });


        $(document).ready(function () {
            $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id, #split_business_units_checkbox').closest('.qlok-form').hide();

            $(document).on('change', '#invoice_type', function () {
                var selectedInvoiceType = $(this).val();
                if (selectedInvoiceType === 'split') {
                    $('#split_business_units_checkbox').closest('.qlok-form').show();
                    // $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id').closest('.qlok-form').show();
                }
                if (selectedInvoiceType === 'all') {

                    $('#split_business_units_checkbox').closest('.qlok-form').hide();
                    // $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id').closest('.qlok-form').hide();
                }
            });

        });


        function urlEncodedStringToJson(urlEncodedString) {
            // Decoding URL-encoded string
            const decodedString = decodeURIComponent(urlEncodedString);

            // Extracting query parameters
            const parameters = new URLSearchParams(decodedString);

            // Converting to JSON
            const jsonData = {};
            parameters.forEach((value, key) => {
                if (key.endsWith('[]')) {
                    const arrayKey = key.slice(0, -2); // Remove the [] suffix
                    if (!jsonData[arrayKey]) {
                        jsonData[arrayKey] = [];
                    }
                    jsonData[arrayKey].push(value);
                } else {
                    jsonData[key] = value;
                }
            });

            return jsonData;
        }

    </script>
@endsection

