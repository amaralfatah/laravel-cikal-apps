@extends('layouts.app')
@section('title', __('tax_rate.tax_rates'))

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header no-print" style="margin-left: 20px">
        <section class="content-header">
            <h1 style="margin-left: -37px">@lang('tax_rate.tax_system')
                {{-- <small>@lang( 'tax_rate.report_tax' )</small> --}}
            </h1>
        </section>
        @include('layouts.nav')

    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <div class="box box-warning">

                    <div class="box-body">

                        <div class="tab-container">
                            <ul class="nav nav-tabs nav-tabs-left nav-centered" role="tablist">
                                <li role="presentation" class="active">
                                    <a href="#dash-own" data-toggle="tab" role="tab">
                                        TAX REPORT
                                    </a>
                                </li>
                                {{-- <li role="presentation">
                                    <a href="#document" data-toggle="tab" role="tab">
                                        DOCUMENT
                                    </a>
                                </li>
                                <li role="presentation">
                                    <a href="#report" data-toggle="tab" role="tab">
                                        REPORT
                                    </a>
                                </li> --}}

                            </ul>
                            <div id="my_side_tabs" class="tab-content side-tabs side-tabs-left">
                                <div class="tab-pane fade in active" id="dash-own" role="tabpanel">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            {{-- <div class="col-md-4">
                                                <h3>LIST</h3>
                                            </div> --}}
                                        </div>
                                        <div class="tab-pane active" id="product_list_tab">
                                            <a class="btn btn-success pull-right"
                                                href="{{ action([\App\Http\Controllers\TaxRateController::class, 'downloadExcel']) }}"><i
                                                    class="fa fa-download"></i> {{ __('Download Tax Form') }}</a>
                                            <br><br>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="table-responsive tbl-own">
                                                <table id="table-tax-budget-report"
                                                    class="table table-striped table-condensed table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Budget No</th>
                                                            <th>Amount</th>
                                                            <th>{{ __('Tax Selection') }}</th>
                                                            <th>Chart of Account</th>
                                                            <th>Date</th>
                                                            <th>Requiring attention</th>
                                                            <th>{{ __('Payment status') }}</th>
                                                            <th>Business Entities</th>
                                                            <th>Business Sites</th>
                                                            <th>Business Units</th>
                                                            <th>Budget Type</th>
                                                            <th>{{ __('Approve creator') }}</th>
                                                            <th>{{ __('Approve owner') }}</th>
                                                            <th>{{ __('Approve controller') }}</th>
                                                            <th>{{ __('Reported Documents') }}</th>
                                                            <th>Added By</th>
                                                            <th>Invoice</th>
                                                            <th>Description</th>
                                                        </tr>
                                                    </thead>
                                                    {{-- <tbody>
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

                                                    </tbody> --}}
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
            budget_table = $('#table-tax-budget-report').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/tax-rates/list-report-budget-request',
                    data: function(d) {},
                },
                columns: [{
                        data: 'budget_no',
                        name: 'budget_no'
                    },
                    {
                        data: 'amount',
                        name: 'budget_requests.amount'
                    },
                    {
                        data: 'tax_rate_name',
                        name: 'tr.tax_object_desc'
                        // name: 'budget_requests.tax_rate_name'
                    },
                    {
                        data: 'coa_name',
                        name: 'budget_requests.coa'
                    },
                    {
                        data: 'date',
                        name: 'budget_requests.created_at'
                    },
                    {
                        data: 'payment_type',
                        name: 'budget_requests.payment_type'
                    },
                    {
                        data: 'status',
                        name: 'budget_requests.status'
                    },
                    {
                        data: 'entities_name',
                        name: 'bl.name',
                    },
                    {
                        data: 'sites_name',
                        name: 'bls.name'
                    },
                    {
                        data: 'units_name',
                        name: 'bu.name',
                        render: function(data, type, row, meta) {
                            return data ? data : 'Multiple Units';
                        }

                    },
                    {
                        data: 'budget_type_name',
                        name: 'bt.name'
                    },
                    {
                        data: 'approval_creator',
                        name: 'approval_creator',
                        searchable: false,
                    },
                    {
                        data: 'approval_owner',
                        name: 'approval_owner',
                        searchable: false,
                    },
                    {
                        data: 'approval_controller',
                        name: 'approval_controller',
                        searchable: false,
                    },
                    {
                        data: 'report_documents',
                        name: 'report_documents',
                        searchable: false,
                    },
                    {
                        data: 'added_by',
                        name: 'users.surname'
                        // name: 'added_by'
                        // searchable: false,
                    },
                    {
                        data: 'invoice_type_name',
                        name: 'it.name'
                    },
                    {
                        data: 'desc',
                        name: 'budget_requests.desc'
                    },
                ],
            });


            $(document).on('click', '.edit_budget_status', function() {
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function(result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });

            // @if (auth()->user()->can('budgeting.approval_as_creator'))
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

            // @if (auth()->user()->can('budgeting.approval_as_owner'))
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

            // @if (auth()->user()->can('budgeting.approval_as_controller'))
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
            // $(document).on('submit', 'form#upload_attachments', function (e) {
            //     e.preventDefault();
            //     var form = $(this);
            //     var data = form.serialize();
            //     var url = $(this).attr('action');

            //     // Use form data
            //     var formData = new FormData(form[0]);  // Create FormData object from the form

            //     // Additional data can be appended to formData if needed
            //     // formData.append('key', 'value');

            //     // Access the file input element
            //     var inputFile = form.find('input[type="file"]')[0];

            //     // Check if a file is selected
            //     if (inputFile.files.length > 0) {
            //         formData.append('document', inputFile.files[0]);  // 'document' should match the name attribute of your file input
            //     }


            //     $.ajax({
            //         method: 'POST',
            //         url: $(this).attr('action'),
            //         dataType: 'json',
            //         data: formData,
            //         contentType: false,
            //         processData: false,
            //         beforeSend: function(xhr) {
            //             __disable_submit_button(form.find('button[type="submit"]'));
            //         },
            //         success: function(result ) {
            //             if (result.success == true) {
            //                 $('div.payment_modal').modal('hide');
            //                 $('div.edit_payment_modal').modal('hide');
            //                 $('div.brands_modal').modal('hide');
            //                 toastr.success(result.msg);
            //                 reloadDataTable()
            //                 var evt = new CustomEvent('brandAdded', { detail: result.data });
            //                 window.dispatchEvent(evt);
            //                 //event can be listened as
            //                 //window.addEventListener("brandAdded", function(evt) {}

            //             } else {
            //                 toastr.error(result.msg);
            //             }
            //         }
            //     });
            //     $('#status_modal').modal('hide');
            //     budget_table.ajax.reload();
            //     console.log(url);
            // });

            $(document).on('submit',
                'form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ',
                function(e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    var ladda = Ladda.create(document.querySelector('.ladda-button'));
                    ladda.start();
                    $.ajax({
                        method: $(this).attr("method"),
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function(result) {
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
