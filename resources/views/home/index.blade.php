@extends('layouts.qlok.app')
@section('title', __('home.home'))
@section('content')
                <!-- Page Content-->
            <div class="page-content-tab">
                <div class="container-fluid">
                    <!-- Page-Title -->
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Dashboard</h4>
                            </div><!--end page-title-box-->
                        </div><!--end col-->
                    </div>
                    <!-- end page title end breadcrumb -->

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
                                                            <i data-feather="tag"
                                                               class="align-self-center text-warning icon-sm"></i>
                                                        </div>
                                                        <div class="media-body align-self-center ms-2">
                                                            <p class="text-dark mb-1 fw-semibold">{{ __('home.total_sell') }}</p>
                                                            <p class="mb-0 text-truncate text-muted">From Average Yesterday</p>
                                                        </div><!--end media body-->
                                                    </div><!--end media-->
                                                </div><!--end col-->
                                                <div class="col-auto align-self-center">
                                                    <h4 class="my-1 total_sell">155</h4>
                                                </div><!--end col-->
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
                                                            <p class="mb-0 text-truncate text-muted">From Average Yesterday</p>
                                                        </div><!--end media body-->
                                                    </div><!--end media-->
                                                </div><!--end col-->
                                                <div class="col-auto align-self-center">
                                                    <h4 class="my-1 purchase_due">102</h4>
                                                </div><!--end col-->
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
                                                            <p class="text-dark mb-1 fw-semibold">On Hold</p>
                                                            <p class="mb-0 text-truncate text-muted">From Average Yesterday</p>
                                                        </div><!--end media body-->
                                                    </div><!--end media-->
                                                </div><!--end col-->
                                                <div class="col-auto align-self-center">
                                                    <h4 class="my-1">14</h4>
                                                </div><!--end col-->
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
                                                            <p class="text-dark mb-1 fw-semibold">Unassigned</p>
                                                            <p class="mb-0 text-truncate text-muted">From Average Yesterday</p>
                                                        </div><!--end media body-->
                                                    </div><!--end media-->
                                                </div><!--end col-->
                                                <div class="col-auto align-self-center">
                                                    <h4 class="my-1">75</h4>
                                                </div><!--end col-->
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
@endsection


@section('javascript')
    <script src="{{ asset('js/home.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('qlok/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('qlok/js/pages/ecommerce-index.init.js') }}"></script>
    @includeIf('sales_order.common_js')
    @includeIf('purchase_order.common_js')
@endsection