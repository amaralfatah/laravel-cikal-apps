@extends('layouts.qlok.app')
@section('title', __('home.home'))
@section('content')

                <!-- Page Content-->
                <div class="page-content-tab content-custom no-print">
                <div class="container-fluid">
                    <!-- Page-Title -->
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-title-box">
                                <h4 class="page-title">@lang('home.home')</h4>
                            </div><!--end page-title-box-->
                        </div><!--end col-->
                    </div>
                    <!-- end page title end breadcrumb -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="d-flex justify-content-between mb-3">
                                <div class="align-self-center">
                                    @if(count($all_locations) > 1)
                                        {!! Form::select('dashboard_location', $all_locations, null, ['class' => 'form-select form-control select-sm', 'placeholder' => __('lang_v1.select_location'), 'id' => 'dashboard_location']); !!}
                                    @endif
                                </div><!--end /div-->
                                <div class="media">
                                    <div class="media-body align-self-center">
                                        <div class="input-group">
                                            <button type="button" class="btn btn-outline-warning btn-round btn-sm"
                                                    id="dashboard_date_filter">
                                          <span>
                                            <i class="ti ti-calendar"></i> {{ __('messages.filter_by_date') }}
                                          </span>
                                                <i class="ti ti-arrows-up-down"></i>
                                            </button>
                                        </div>
                                    </div><!--end media-body-->
                                </div><!--end media-->
                            </div><!--end /div-->
                        </div>
                        <div class="col-md-4 col-xs-12">

                        </div>

                    </div>
                      <div class="row justify-content-center">
                          <div class="col-12">
                              <div class="card overflow-hidden">
                                  <div class="row g-0">
                                      <div class="col-md-6 col-lg-3 border-b border-e border-bo">
                                          <div class="card-body">
                                              <div class="row d-flex justify-content-center">
                                                  <div class="col">
                                                      <div class="media">
                                                          <div class="bg-light-alt d-flex justify-content-center align-items-center thumb-md  rounded-circle">
                                                              <i data-feather="shopping-bag"
                                                                 class="align-self-center text-warning icon-sm"></i>
                                                          </div>
                                                          <div class="media-body align-self-center ms-2">
                                                              <p class="text-dark mb-1 fw-semibold">{{ __('home.total_sell') }}</p>
                                                              <h4 class="mb-0 text-truncate text-muted total_sell"></h4>
                                                          </div><!--end media body-->
                                                      </div><!--end media-->
                                                  </div><!--end col-->
                                                  <!--end col-->
                                              </div><!--end row-->
                                          </div><!--end card-body-->
                                      </div> <!--end col-->
                                      <div class="col-md-6 col-lg-3 border-b border-e border-bo">
                                          <div class="card-body">
                                              <div class="row d-flex justify-content-center">
                                                  <div class="col">
                                                      <div class="media">
                                                          <div class="bg-light-alt d-flex justify-content-center align-items-center thumb-md  rounded-circle">
                                                              <i data-feather="package"
                                                                 class="align-self-center text-warning icon-sm"></i>
                                                          </div>
                                                          <div class="media-body align-self-center ms-2">
                                                              <p class="text-dark mb-1 fw-semibold">{{ __('home.purchase_due') }}</p>
                                                              <h4 class="mb-0 text-truncate purchase_due text-muted"></h4>
                                                          </div><!--end media body-->
                                                      </div><!--end media-->
                                                  </div><!--end col-->
                                                  <!--end col-->
                                              </div><!--end row-->
                                          </div><!--end card-body-->
                                      </div> <!--end col-->
                                      <div class="col-md-6 col-lg-3 border-b border-e">
                                          <div class="card-body">
                                              <div class="row d-flex justify-content-center">
                                                  <div class="col">
                                                      <div class="media">
                                                          <div class="bg-light-alt d-flex justify-content-center align-items-center thumb-md  rounded-circle">
                                                              <i data-feather="credit-card"
                                                                 class="align-self-center text-warning icon-sm"></i>
                                                          </div>
                                                          <div class="media-body align-self-center ms-2">
                                                              <p class="text-dark mb-1 fw-semibold">{{ __('lang_v1.net') }}</p>
                                                              <h4 class="mb-0 net text-truncate text-muted"></h4>
                                                          </div><!--end media body-->
                                                      </div><!--end media-->
                                                  </div><!--end col-->
                                                  <!--end col-->
                                              </div><!--end row-->
                                          </div><!--end card-body-->
                                      </div> <!--end col-->
                                      <div class="col-md-6 col-lg-3 ps-lg-0">
                                          <div class="card-body">
                                              <div class="row d-flex justify-content-center">
                                                  <div class="col">
                                                      <div class="media">
                                                          <div class="bg-light-alt d-flex justify-content-center align-items-center thumb-md  rounded-circle">
                                                              <i data-feather="file-minus"
                                                                 class="align-self-center text-warning icon-sm"></i>
                                                          </div>
                                                          <div class="media-body align-self-center ms-2">
                                                              <p class="text-dark mb-1 fw-semibold">{{ __('home.invoice_due') }}</p>
                                                              <h4 class="mb-0 invoice_due text-truncate text-muted"></h4>
                                                          </div><!--end media body-->
                                                      </div><!--end media-->
                                                  </div><!--end col-->
                                                  <!--end col-->
                                              </div><!--end row-->
                                          </div><!--end card-body-->
                                      </div> <!--end col-->
                                  </div><!--end row-->
                              </div><!--end card-->
                          </div><!--end col-->
                      </div>
                    <div class="row justify-content-center">
                        <div class="col-12">
                            <div class="card overflow-hidden">
                                <div class="row g-0">
                                    <div class="col-md-6 col-lg-3 border-b border-e border-bo">
                                        <div class="card-body">
                                            <div class="row d-flex justify-content-center">
                                                <div class="col">
                                                    <div class="media">
                                                        <div class="bg-light-alt d-flex justify-content-center align-items-center thumb-md  rounded-circle">
                                                            <i data-feather="shopping-cart"
                                                               class="align-self-center text-warning icon-sm"></i>
                                                        </div>
                                                        <div class="media-body align-self-center ms-2">
                                                            <p class="text-dark mb-1 fw-semibold">{{ __('home.total_purchase') }}</p>
                                                            <h4 class="mb-0 text-truncate text-muted total_purchase"></h4>
                                                        </div><!--end media body-->
                                                    </div><!--end media-->
                                                </div><!--end col-->
                                                <!--end col-->
                                            </div><!--end row-->
                                        </div><!--end card-body-->
                                    </div> <!--end col-->
                                    <div class="col-md-6 col-lg-3 border-b border-e border-bo">
                                        <div class="card-body">
                                            <div class="row d-flex justify-content-center">
                                                <div class="col">
                                                    <div class="media">
                                                        <div class="bg-light-alt d-flex justify-content-center align-items-center thumb-md  rounded-circle">
                                                            <i data-feather="package"
                                                               class="align-self-center text-warning icon-sm"></i>
                                                        </div>
                                                        <div class="media-body align-self-center ms-2">
                                                            <p class="text-dark mb-1 fw-semibold">{{ __('home.purchase_due') }}</p>
                                                            <h4 class="mb-0 text-truncate text-muted purchase_due"></h4>
                                                        </div><!--end media body-->
                                                    </div><!--end media-->
                                                </div><!--end col-->
                                                <!--end col-->
                                            </div><!--end row-->
                                        </div><!--end card-body-->
                                    </div> <!--end col-->
                                    <div class="col-md-6 col-lg-3 border-b border-e">
                                        <div class="card-body">
                                            <div class="row d-flex justify-content-center">
                                                <div class="col">
                                                    <div class="media">
                                                        <div class="bg-light-alt d-flex justify-content-center align-items-center thumb-md  rounded-circle">
                                                            <i data-feather="zap"
                                                               class="align-self-center text-warning icon-sm"></i>
                                                        </div>
                                                        <div class="media-body align-self-center ms-2">
                                                            <p class="text-dark mb-1 fw-semibold">{{ __('lang_v1.total_purchase_return') }}</p>

                                                        </div><!--end media body-->
                                                    </div><!--end media-->
                                                </div><!--end col-->
                                                <!--end col-->
                                            </div><!--end row-->
                                        </div><!--end card-body-->
                                    </div> <!--end col-->
                                    <div class="col-md-6 col-lg-3 ps-lg-0">
                                        <div class="card-body">
                                            <div class="row d-flex justify-content-center">
                                                <div class="col">
                                                    <div class="media">
                                                        <div class="bg-light-alt d-flex justify-content-center align-items-center thumb-md  rounded-circle">
                                                            <i data-feather="lock"
                                                               class="align-self-center text-warning icon-sm"></i>
                                                        </div>
                                                        <div class="media-body align-self-center ms-2">
                                                            <p class="text-dark mb-1 fw-semibold">{{ __('lang_v1.expense') }}</p>
                                                            <h4 class="mb-0 text-truncate total_expense text-muted"></h4>
                                                        </div><!--end media body-->
                                                    </div><!--end media-->
                                                </div><!--end col-->
                                                <!--end col-->
                                            </div><!--end row-->
                                        </div><!--end card-body-->
                                    </div> <!--end col-->
                                </div><!--end row-->
                            </div><!--end card-->
                        </div><!--end col-->
                    </div>
                </div>
                </div><!-- container -->

            <!-- end page content -->

    <div class="modal fade payment_modal" tabindex="-1" role="dialog"
    aria-labelledby="gridSystemModalLabel">
    </div>
    <div class="modal fade edit_pso_status_modal" tabindex="-1" role="dialog"></div>
    <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog"
        aria-labelledby="gridSystemModalLabel">
    </div>
@stop
@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            sales_order_table = $('#sales_order_table').DataTable({
                processing: true,
                serverSide: true,
                scrollY: '75vh',
                scrollX: true,
                scrollCollapse: true,
                aaSorting: [[1, 'desc']],
                'ajax': {
                    'url': '{{action([\App\Http\Controllers\SellController::class, 'index'])}}?sale_type=sales_order',
                    'data': function(d) {
                        d.for_dashboard_sales_order = true;

                        if ($('#so_location').length > 0) {
                            d.location_id = $('#so_location').val();
                        }
                    },
                },
                columnDefs: [{
                    'targets': 7,
                    'orderable': false,
                    'searchable': false,
                }],
                columns: [
                    { data: 'action', name: 'action' },
                    { data: 'transaction_date', name: 'transaction_date' },
                    { data: 'invoice_no', name: 'invoice_no' },
                    { data: 'conatct_name', name: 'conatct_name' },
                    { data: 'mobile', name: 'contacts.mobile' },
                    { data: 'business_location', name: 'bl.name' },
                    { data: 'status', name: 'status' },
                    { data: 'shipping_status', name: 'shipping_status' },
                    { data: 'so_qty_remaining', name: 'so_qty_remaining', 'searchable': false },
                    { data: 'added_by', name: 'u.first_name' },
                ],
            });

            @if(auth()->user()->can('account.access') && config('constants.show_payments_recovered_today') == true)

            // Cash Flow Table
            cash_flow_table = $('#cash_flow_table').DataTable({
                processing: true,
                serverSide: true,
                'ajax': {
                    'url': "{{action([\App\Http\Controllers\AccountController::class, 'cashFlow'])}}",
                    'data': function(d) {
                        d.type = 'credit';
                        d.only_payment_recovered = true;
                    },
                },
                'ordering': false,
                'searching': false,
                columns: [
                    { data: 'operation_date', name: 'operation_date' },
                    { data: 'account_name', name: 'account_name' },
                    { data: 'sub_type', name: 'sub_type' },
                    { data: 'method', name: 'TP.method' },
                    { data: 'payment_details', name: 'payment_details', searchable: false },
                    { data: 'credit', name: 'amount' },
                    { data: 'balance', name: 'balance' },
                    { data: 'total_balance', name: 'total_balance' },
                ],
                'fnDrawCallback': function(oSettings) {
                    __currency_convert_recursively($('#cash_flow_table'));
                },
                'footerCallback': function(row, data, start, end, display) {
                    var footer_total_credit = 0;

                    for (var r in data) {
                        footer_total_credit += $(data[r].credit).data('orig-value') ? parseFloat($(data[r].credit).data('orig-value')) : 0;
                    }
                    $('.footer_total_credit').html(__currency_trans_from_en(footer_total_credit));
                },
            });
            @endif

            $('#so_location').change(function() {
                sales_order_table.ajax.reload();
            });
            @if(!empty($common_settings['enable_purchase_order']))
            //Purchase table
            purchase_order_table = $('#purchase_order_table').DataTable({
                processing: true,
                serverSide: true,
                aaSorting: [[1, 'desc']],
                scrollY: '75vh',
                scrollX: true,
                scrollCollapse: true,
                ajax: {
                    url: '{{action([\App\Http\Controllers\PurchaseOrderController::class, 'index'])}}',
                    data: function(d) {
                        d.from_dashboard = true;

                        if ($('#po_location').length > 0) {
                            d.location_id = $('#po_location').val();
                        }
                    },
                },
                columns: [
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                    { data: 'transaction_date', name: 'transaction_date' },
                    { data: 'ref_no', name: 'ref_no' },
                    { data: 'location_name', name: 'BS.name' },
                    { data: 'name', name: 'contacts.name' },
                    { data: 'status', name: 'transactions.status' },
                    { data: 'po_qty_remaining', name: 'po_qty_remaining', 'searchable': false },
                    { data: 'added_by', name: 'u.first_name' },
                ],
            });

            $('#po_location').change(function() {
                purchase_order_table.ajax.reload();
            });
            @endif

            @if(!empty($common_settings['enable_purchase_requisition']))
            //Purchase table
            purchase_requisition_table = $('#purchase_requisition_table').DataTable({
                processing: true,
                serverSide: true,
                aaSorting: [[1, 'desc']],
                scrollY: '75vh',
                scrollX: true,
                scrollCollapse: true,
                ajax: {
                    url: '{{action([\App\Http\Controllers\PurchaseRequisitionController::class, 'index'])}}',
                    data: function(d) {
                        d.from_dashboard = true;

                        if ($('#pr_location').length > 0) {
                            d.location_id = $('#pr_location').val();
                        }
                    },
                },
                columns: [
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                    { data: 'transaction_date', name: 'transaction_date' },
                    { data: 'ref_no', name: 'ref_no' },
                    { data: 'location_name', name: 'BS.name' },
                    { data: 'status', name: 'status' },
                    { data: 'delivery_date', name: 'delivery_date' },
                    { data: 'added_by', name: 'u.first_name' },
                ],
            });

            $('#pr_location').change(function() {
                purchase_requisition_table.ajax.reload();
            });

            $(document).on('click', 'a.delete-purchase-requisition', function(e) {
                e.preventDefault();
                swal({
                    title: LANG.sure,
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(willDelete => {
                    if (willDelete) {
                        var href = $(this).attr('href');
                        $.ajax({
                            method: 'DELETE',
                            url: href,
                            dataType: 'json',
                            success: function(result) {
                                if (result.success == true) {
                                    toastr.success(result.msg);
                                    purchase_requisition_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                            },
                        });
                    }
                });
            });
            @endif

                    sell_table = $('#shipments_table').DataTable({
                processing: true,
                serverSide: true,
                aaSorting: [[1, 'desc']],
                scrollY: '75vh',
                scrollX: true,
                scrollCollapse: true,
                'ajax': {
                    'url': '{{action([\App\Http\Controllers\SellController::class, 'index'])}}',
                    'data': function(d) {
                        d.only_pending_shipments = true;
                        if ($('#pending_shipments_location').length > 0) {
                            d.location_id = $('#pending_shipments_location').val();
                        }
                    },
                },
                columns: [
                    { data: 'action', name: 'action', searchable: false, orderable: false },
                    { data: 'transaction_date', name: 'transaction_date' },
                    { data: 'invoice_no', name: 'invoice_no' },
                    { data: 'conatct_name', name: 'conatct_name' },
                    { data: 'mobile', name: 'contacts.mobile' },
                    { data: 'business_location', name: 'bl.name' },
                    { data: 'shipping_status', name: 'shipping_status' },
                        @if(!empty($custom_labels['shipping']['custom_field_1']))
                    {
                        data: 'shipping_custom_field_1', name: 'shipping_custom_field_1',
                    },
                        @endif
                        @if(!empty($custom_labels['shipping']['custom_field_2']))
                    {
                        data: 'shipping_custom_field_2', name: 'shipping_custom_field_2',
                    },
                        @endif
                        @if(!empty($custom_labels['shipping']['custom_field_3']))
                    {
                        data: 'shipping_custom_field_3', name: 'shipping_custom_field_3',
                    },
                        @endif
                        @if(!empty($custom_labels['shipping']['custom_field_4']))
                    {
                        data: 'shipping_custom_field_4', name: 'shipping_custom_field_4',
                    },
                        @endif
                        @if(!empty($custom_labels['shipping']['custom_field_5']))
                    {
                        data: 'shipping_custom_field_5', name: 'shipping_custom_field_5',
                    },
                        @endif
                    {
                        data: 'payment_status', name: 'payment_status',
                    },
                    {
                        data: 'waiter',
                        name: 'ss.first_name',
                        @if(empty($is_service_staff_enabled)) visible: false @endif },
                ],
                'fnDrawCallback': function(oSettings) {
                    __currency_convert_recursively($('#sell_table'));
                },
                createdRow: function(row, data, dataIndex) {
                    $(row).find('td:eq(4)').attr('class', 'clickable_td');
                },
            });

            $('#pending_shipments_location').change(function() {
                sell_table.ajax.reload();
            });
        });
    </script>
    <script type="text/javascript" src="{{ asset('js/home.js?v=' . $asset_v) }}"></script>
    <script type="text/javascript" src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    @includeIf('sales_order.common_js')
    @includeIf('purchase_order.common_js')
@endsection

