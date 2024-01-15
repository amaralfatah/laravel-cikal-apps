@extends('layouts.app')
@section('title', __('home.home'))

@section('content')
@section('css')
    <style>
        div.conten {
            max-width: 100%;
            margin-left: 20px;
        }

        div.conten.row {
            padding: 80px;
        }

        .info-box-icon {
            display: flex;
            align-items: center;
            justify-content: end;
        }

        .info-box a {
            text-decoration: none;
            color: #4d4d4d;
            font-size: 18px;
            font-weight: bold;
            border-bottom: 5px solid transparent;
            transition: border-bottom 0.3s;
        }

        .info-box a.white {
            color: #4d4d4d;
        }


        .info-box {
            padding: 20px
        }

        .info-box a:hover {
            color: #fea431;
            border-bottom: 2px solid #4d4d4d;

        }

        .info-box a+a {
            margin-left: 15px;
        }

        .info-box-number {
            margin-left: -40px;
            padding: 40px
        }

        .info-box-new-style .info-box-icon {
            float: right;
            width: auto;
            padding-right: 45px;
            padding-bottom: 45px;
        }



        .info-box a.active {
            border-bottom: 2px solid #4d4d4d;
            color: #fea431;

        }

        .info-box a.white.active {
            border-bottom: 2px solid #4d4d4d;
            color: #fea431;

        }

        /* .info-box a.white.active {
                border-bottom: 2px solid white;
            }

            .info-box a.white:hover {
                color: #fea431;
                border-bottom: 2px solid white;

            } */




        @media (max-width: 450px) {
            .info-box {
                width: 94%;
            }

            .info-box a {

                font-size: 10px;

            }

            .select2.select2-container.select2-container--default {
                width: 300px inherit;
            }


            .info-box a+a {
                margin-left: 10px;
            }

            .info-box-new-style .info-box-icon {
                width: 500px;
            }
        }

        @media (min-width: 1023px) and (max-width: 1200px) {

            .info-box a+a {
                margin-left: 20px;
            }

        }

        @media (min-width: 1023px) and (max-width: 1280px) {

            .info-box a+a {
                margin-left: 20px;
            }

            .info-box a {
                font-size: 12px;
            }

            .info-box-new-style .info-box-icon {
                float: right;
                width: auto;
                padding-right: 30px;
                padding-bottom: 30px;
            }
        }


        @media(max-width: 360px) {
            .info-box {
                font-size: -4px;
            }

            .info-box-new-style .info-box-icon {
                width: 300px;
            }

            .info-box a+a {
                margin-left: 3px;
            }
        }
    </style>
@endsection


<section class="content-header content-header-custom">

</section>
<!-- Main content -->
<section class="row-0 content content-custom no-print">
    <br>
    @if (auth()->user()->can('dashboard.data'))
        @if ($is_admin)
            <div class="row" style="width:116%">
                <div class="col-md-3 col-xs-12">
                    @if (count($all_locations) > 1)
                        {!! Form::select('dashboard_location', $all_locations, null, [
                            'class' => 'form-control select2',
                            'placeholder' => __('Select Entiites'),
                            'id' => 'dashboard_location',
                        ]) !!}
                    @endif
                </div>
                <div class="col-md-3 col-xs-12">
                    @if (count($all_locations) > 1)
                        {!! Form::select('dashboard_sites', $businessSites, null, [
                            'class' => 'form-control select2',
                            'placeholder' => __('Select Sites'),
                            'id' => 'dashboard_sites',
                        ]) !!}
                    @endif
                </div>
                <div class="col-md-3 col-xs-12">
                    @if (count($all_locations) > 1)
                        {!! Form::select('dashboard_units', $businessUnits, null, [
                            'class' => 'form-control select2',
                            'placeholder' => __('Select Units'),
                            'id' => 'dashboard_units',
                        ]) !!}
                    @endif
                </div>
                <div class="col-md-3 col-xs-12">
                    {{-- <div class="form-group"> --}}
                    <div class="input-group">
                        <button type="button" class="btn btn-primary" id="dashboard_date_filter"
                            style="background-color: navy;border-color:navy">
                            <span>
                                <i class="fa fa-calendar" style="padding-right: 6px"></i>
                                {{ __('messages.filter_by_date') }}
                            </span>
                            <i class="fa fa-caret-down" style="padding-left: 10px"></i>
                        </button>
                        {{-- </div> --}}
                    </div>
                </div>



                <div class="col-md-12 col-xs-12">
                    <div class="qlok-filter">
                        <div class="qlok-left">
                            <div class="m-8 pull-left mt-15 hidden-xs" style="color: #fea431;">
                                {{ __('lang_v1.today_is') }}: <strong>{{ @format_date('now') }}</strong></div>
                        </div>
                        <div class="qlok-right">



                        </div>
                    </div>
                </div>


            </div>
            <div class="conten">
                <div class="row">
                    <div class="col-md-6" style="padding-left: 0%">
                        <div class="info-box  info-box-new-style"
                            style=" height: 225px;max-height: 225px;color: #4d4d4d; background-color: #ddd;">
                            <a href="#" onclick="toggle('salesContent')" class="white active">Sales</a>
                            <a href="#" onclick="toggle('netProfitContent')" class="white">Net Profit</a>
                            <a href="#" onclick="toggle('salesReturnContent')"class="white">Sales Return</a>
                            <a href="#" onclick="toggle('invoiceDueContent')"class="white">Invoice Due</a>
                            <div>
                                <div id="salesContent" class="additional-content active">
                                    <span class="info-box-number total_sell"><i
                                            class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                                    <span class="info-box-icon"><img src="/img/icons/sell.png"></span>
                                </div>


                            </div>
                            <div id="netProfitContent" class="additional-content">
                                {{-- <span class="info-box-text">{{ __('lang_v1.net') }}</span> --}}
                                <span class="info-box-number net"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                                <span class="info-box-icon">
                                    <img src="/img/icons/net-profit.png">
                                </span>
                            </div>

                            <div id="salesReturnContent" class="additional-content">
                                {{-- <span class="info-box-text">{{ __('lang_v1.total_sell_return') }}</span> --}}
                                <span class="info-box-number total_sell_return"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                                <span class="info-box-icon">
                                    <img src="/img/icons/product-return.png">
                                </span>
                            </div>

                            <div id="invoiceDueContent" class="additional-content">
                                {{-- <span class="info-box-text">{{ __('home.invoice_due') }}</span> --}}
                                <span class="info-box-number invoice_due"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                                <span class="info-box-icon">
                                    <img src="/img/icons/invoice-due.png">
                                </span>
                            </div>

                            <div id="salesReturnContent" class="additional-content">
                            </div>

                            <div id="invoiceDueContent" class="additional-content">
                            </div>
                        </div>


                    </div>
                    <div class="col-md-6"style="padding-left: 0%">
                        <div class="info-box info-box-new-style"
                            style="height: 225px;max-height: 225px;background-color: #ddd;">
                            <a href="#" onclick="toggleContent('expenseContent')" class="active">Expense</a>
                            <a href="#" onclick="toggleContent('purchaseContent')">Purchase</a>
                            <a href="#" onclick="toggleContent('purchaseDueContent')">Purchase Due</a>
                            <a href="#" onclick="toggleContent('purchaseReturnContent')">Purchase Return</a>
                            <div id="expenseContent" class="additional active">
                                {{-- <span class="info-box-text">{{ __('lang_v1.expense') }}</span> --}}
                                <span class="info-box-number total_expense"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                                <span class="info-box-icon">
                                    <img src="/img/icons/wallet.png">
                                </span>

                            </div>
                            <div id="purchaseContent" class="additional">
                                {{-- <span class="info-box-text">{{ __('home.total_purchase') }}</span> --}}
                                <span class="info-box-number total_purchase"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                                <span class="info-box-icon">
                                    <img src="/img/icons/purchase.png">
                                </span>
                            </div>
                            <div id="purchaseDueContent" class="additional">
                                {{-- <span class="info-box-text">{{ __('home.purchase_due') }}</span> --}}
                                <span class="info-box-number purchase_due"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                                <span class="info-box-icon">
                                    <img src="/img/icons/purchase-due.png">
                                </span>
                            </div>
                            <div id="purchaseReturnContent" class="additional">
                                {{-- <span class="info-box-text">{{ __('lang_v1.total_purchase_return') }}</span> --}}
                                <span class="info-box-number total_purchase_return"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                                <span class="info-box-icon">
                                    <img src="/img/icons/purchase-return.png">
                                </span>
                            </div>
                        </div>

                        <div id="expenseContent" class="additional">
                        </div>

                        <div id="purchaseContent" class="additional">
                        </div>

                        <div id="purchaseDueContent" class="additional">
                        </div>

                        <div id="purchaseReturnContent" class="additional">
                        </div>
                    </div>

                </div>
            </div>
            {{-- <div class="row">
                    <!-- /.col -->
                    <div class="col-md-3">
                        <div class="info-box info-box-new-style">
                            <span class="info-box-icon"><img src="/img/icons/sell.png"></span>

                            <div class="info-box-content">
                                <span class="info-box-text">{{ __('home.total_sell') }}</span>
                                <span class="info-box-number total_sell"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <div class="col-md-3">
                        <div class="info-box info-box-new-style">
                            <span class="info-box-icon">
                                <img src="/img/icons/net-profit.png">
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">{{ __('lang_v1.net') }}
                                </span>
                                <span class="info-box-number net"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <div class="col-md-3">
                        <div class="info-box info-box-new-style">
                            <span class="info-box-icon">
                                <img src="/img/icons/invoice-due.png">
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">{{ __('home.invoice_due') }}</span>
                                <span class="info-box-number invoice_due"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>

                    <div class="col-md-3">
                        <div class="info-box info-box-new-style">
                            <span class="info-box-icon">
                                <img src="/img/icons/product-return.png">
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">{{ __('lang_v1.total_sell_return') }}</span>
                                <span class="info-box-number total_sell_return"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                            </div>
                            <!-- /.info-box-content -->
                            <p class="mb-0 text-muted fs-10 mt-5">{{ __('lang_v1.total_sell_return') }}: <span
                                    class="total_sr"></span><br>
                                {{ __('lang_v1.total_sell_return_paid') }}<span class="total_srp"></span></p>
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="info-box info-box-new-style">
                            <span class="info-box-icon">
                                <img src="/img/icons/purchase.png">
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">{{ __('home.total_purchase') }}</span>
                                <span class="info-box-number total_purchase"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->

                    <div class="col-md-3">
                        <div class="info-box info-box-new-style">
                            <span class="info-box-icon">
                                <img src="/img/icons/purchase-due.png">
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">{{ __('home.purchase_due') }}</span>
                                <span class="info-box-number purchase_due"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                    <div class="col-md-3">
                        <div class="info-box info-box-new-style">
                            <span class="info-box-icon">
                                <img src="/img/icons/purchase-return.png">
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">{{ __('lang_v1.total_purchase_return') }}</span>
                                <span class="info-box-number total_purchase_return"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                            </div>
                            <!-- /.info-box-content -->
                            <p class="mb-0 text-muted fs-10 mt-5">{{ __('lang_v1.total_purchase_return') }}: <span
                                    class="total_pr"></span><br>
                                {{ __('lang_v1.total_purchase_return_paid') }}<span class="total_prp"></span></p>
                        </div>
                        <!-- /.info-box -->
                    </div>

                    <!-- expense -->
                    <div class="col-md-3">
                        <div class="info-box info-box-new-style">
                            <span class="info-box-icon">
                                <img src="/img/icons/wallet.png">
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">
                                    {{ __('lang_v1.expense') }}
                                </span>
                                <span class="info-box-number total_expense"><i
                                        class="fas fa-sync fa-spin fa-fw margin-bottom"></i></span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                </div> --}}
            @if (!empty($widgets['after_sale_purchase_totals']))
                @foreach ($widgets['after_sale_purchase_totals'] as $widget)
                    {!! $widget !!}
                @endforeach
            @endif
        @endif
        @if (auth()->user()->can('so.view_all') ||
                auth()->user()->can('so.view_own'))
            <div class="row" @if (!auth()->user()->can('dashboard.data')) style="margin-top: 190px !important;" @endif>
                <div class="col-sm-12">
                    @component('components.widget', ['class' => 'box-warning'])
                        @slot('icon')
                            {{-- <img src="/img/icons/sales-order.png"> --}}
                        @endslot
                        @slot('title')
                            {{ __('lang_v1.sales_order') }}
                        @endslot
                        <div class="row">
                            @if (count($all_locations) > 1)
                                <div class="col-md-4 col-sm-6 col-md-offset-6 mb-10">
                                    {!! Form::select('so_location', $all_locations, null, [
                                        'class' => 'form-control select2',
                                        'placeholder' => __('lang_v1.select_location'),
                                        'id' => 'so_location',
                                    ]) !!}
                                </div>
                            @endif
                            <div class="col-md-12">
                                <div class="table-responsive">

                                    <table class="table table-bordered table-striped ajax_view" id="sales_order_table"
                                        style="width: 100%">
                                        <thead>
                                            <tr>

                                                <th>@lang('messages.action')</th>
                                                <th>@lang('messages.date')</th>
                                                <th>@lang('restaurant.order_no')</th>
                                                <th>@lang('sale.customer_name')</th>
                                                <th>@lang('lang_v1.contact_no')</th>
                                                <th>@lang('sale.location')</th>
                                                <th>@lang('sale.status')</th>
                                                <th>@lang('lang_v1.shipping_status')</th>
                                                <th>@lang('lang_v1.quantity_remaining')</th>
                                                <th>@lang('lang_v1.added_by')</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endcomponent
                </div>
            </div>
        @endif


        <div class="row">
            @if (auth()->user()->can('sell.view') ||
                    auth()->user()->can('direct_sell.view'))
                <div class="col-sm-6">
                    @component('components.widget', ['class' => 'box-warning'])
                        @slot('icon')
                            {{-- <img src="/img/icons/payment-due.png"> --}}
                        @endslot
                        @slot('title')
                            {{ __('lang_v1.sales_payment_dues') }}
                        @endslot
                        <div class="row">
                            @if (count($all_locations) > 1)
                                <div class="col-md-6 col-sm-6 col-md-offset-6 mb-10">
                                    {!! Form::select('sales_payment_dues_location', $all_locations, null, [
                                        'class' => 'form-control select2',
                                        'placeholder' => __('lang_v1.select_location'),
                                        'id' => 'sales_payment_dues_location',
                                    ]) !!}
                                </div>
                            @endif
                            <div class="col-md-12">
                                <table class="table table-bordered table-striped" id="sales_payment_dues_table"
                                    style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>@lang('contact.customer')</th>
                                            <th>@lang('sale.invoice_no')</th>
                                            <th>@lang('home.due_amount')</th>
                                            <th>@lang('messages.action')</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    @endcomponent
                </div>
            @endif
            @can('purchase.view')
                <div class="col-sm-6">
                    @component('components.widget', ['class' => 'box-warning'])
                        @slot('icon')
                            {{-- <img src="/img/icons/payment-due.png"> --}}
                        @endslot
                        @slot('title')
                            {{ __('lang_v1.purchase_payment_dues') }}
                        @endslot
                        <div class="row">
                            @if (count($all_locations) > 1)
                                <div class="col-md-6 col-sm-6 col-md-offset-6 mb-10">
                                    {!! Form::select('purchase_payment_dues_location', $all_locations, null, [
                                        'class' => 'form-control select2',
                                        'placeholder' => __('lang_v1.select_location'),
                                        'id' => 'purchase_payment_dues_location',
                                    ]) !!}
                                </div>
                            @endif
                            <div class="col-md-12">
                                <table class="table table-bordered table-striped" id="purchase_payment_dues_table"
                                    style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>@lang('purchase.supplier')</th>
                                            <th>@lang('purchase.ref_no')</th>
                                            <th>@lang('home.due_amount')</th>
                                            <th>@lang('messages.action')</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    @endcomponent
                </div>
            @endcan
        </div>


        {{-- @if (!empty($common_settings['enable_purchase_requisition']) &&
    (auth()->user()->can('purchase_requisition.view_all') ||
        auth()->user()->can('purchase_requisition.view_own')))
            <div class="row" @if (!auth()->user()->can('dashboard.data')) style="margin-top: 190px !important;" @endif>
                <div class="col-sm-12">
                    @component('components.widget', ['class' => 'box-warning'])
                        @slot('icon')
                            <img src="/img/icons/purchase.png">
                        @endslot
                        @slot('title')
                            @lang('lang_v1.purchase_requisition')
                        @endslot
                        <div class="row">
                            @if (count($all_locations) > 1)
                                <div class="col-md-4 col-sm-6 col-md-offset-8 mb-10">
                                    {!! Form::select('pr_location', $all_locations, null, [
                                        'class' => 'form-control select2',
                                        'placeholder' => __('lang_v1.select_location'),
                                        'id' => 'pr_location',
                                    ]) !!}
                                </div>
                            @endif
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped ajax_view"
                                        id="purchase_requisition_table" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>@lang('messages.action')</th>
                                                <th>@lang('messages.date')</th>
                                                <th>@lang('purchase.ref_no')</th>
                                                <th>@lang('purchase.location')</th>
                                                <th>@lang('sale.status')</th>
                                                <th>@lang('lang_v1.required_by_date')</th>
                                                <th>@lang('lang_v1.added_by')</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endcomponent
                </div>
            </div>
        @endif

        @if (!empty($common_settings['enable_purchase_order']) &&
    (auth()->user()->can('purchase_order.view_all') ||
        auth()->user()->can('purchase_order.view_own')))
            <div class="row" @if (!auth()->user()->can('dashboard.data')) style="margin-top: 190px !important;" @endif>
                <div class="col-sm-12">
                    @component('components.widget', ['class' => 'box-warning'])
                        @slot('icon')
                            <img src="/img/icons/purchase.png">
                        @endslot
                        @slot('title')
                            @lang('lang_v1.purchase_order')
                        @endslot
                        <div class="row">
                            @if (count($all_locations) > 1)
                                <div class="col-md-4 col-sm-6 col-md-offset-8 mb-10">
                                    {!! Form::select('po_location', $all_locations, null, [
                                        'class' => 'form-control select2',
                                        'placeholder' => __('lang_v1.select_location'),
                                        'id' => 'po_location',
                                    ]) !!}
                                </div>
                            @endif
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped ajax_view" id="purchase_order_table"
                                        style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>@lang('messages.action')</th>
                                                <th>@lang('messages.date')</th>
                                                <th>@lang('purchase.ref_no')</th>
                                                <th>@lang('purchase.location')</th>
                                                <th>@lang('purchase.supplier')</th>
                                                <th>@lang('sale.status')</th>
                                                <th>@lang('lang_v1.quantity_remaining')</th>
                                                <th>@lang('lang_v1.added_by')</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endcomponent
                </div>
            </div>
        @endif
 --}}

        @if (auth()->user()->can('account.access') && config('constants.show_payments_recovered_today') == true)
            @component('components.widget', ['class' => 'box-warning'])
                @slot('icon')
                    <img src="/img/icons/wallet.png">
                @endslot
                @slot('title')
                    @lang('lang_v1.payment_recovered_today')
                @endslot
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="cash_flow_table">
                        <thead>
                            <tr>
                                <th>@lang('messages.date')</th>
                                <th>@lang('account.account')</th>
                                <th>@lang('lang_v1.description')</th>
                                <th>@lang('lang_v1.payment_method')</th>
                                <th>@lang('lang_v1.payment_details')</th>
                                <th>@lang('account.credit')</th>
                                <th>@lang('lang_v1.account_balance')</th>
                                <th>@lang('lang_v1.total_balance') </th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr class="bg-gray font-17 footer-total text-center">
                                <td colspan="5"><strong>@lang('sale.total'):</strong></td>
                                <td class="footer_total_credit"></td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endcomponent
        @endif

        @if (!empty($widgets['after_dashboard_reports']))
            @foreach ($widgets['after_dashboard_reports'] as $widget)
                {!! $widget !!}
            @endforeach
        @endif

    @endif
    <!-- can('dashboard.data') end -->
</section>
<!-- /.content -->
<div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
</div>
<div class="modal fade edit_pso_status_modal" tabindex="-1" role="dialog"></div>
<div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
</div>
@stop
@section('javascript')

<script src="{{ asset('js/home.js?v=' . $asset_v) }}"></script>
<script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
@includeIf('sales_order.common_js')
@includeIf('purchase_order.common_js')
@if (!empty($all_locations))
    {!! $sells_chart_1->script() !!}
    {!! $sells_chart_2->script() !!}
@endif

<script type="text/javascript">
    $(document).ready(function() {
        $('.info-box a.white, .info-box a').click(function() {
            $('.info-box a').removeClass('active');
            // $('.info-box a.white').removeClass('active');

            $(this).addClass('active');
        });


        var salesLink = $('#salesLink');
        if (salesLink) {
            salesLink.click();
        }

        $(document).ready(function() {
            document.querySelectorAll('.additional-content').forEach(function(content) {
                content.style.display = 'none';
                content.classList.remove('active');
            });

            var salesContentElement = document.getElementById('salesContent');
            if (salesContentElement) {
                salesContentElement.style.display = 'block';
                salesContentElement.classList.add('active');
            }

            function toggle(contentId) {
                document.querySelectorAll('.additional-content').forEach(function(content) {
                    content.style.display = 'none';
                    content.classList.remove('active');
                });

                var contentElement = document.getElementById(contentId);
                if (contentElement) {
                    setTimeout(function() {
                        contentElement.style.display = contentElement.style.display === 'none' ?
                            'block' : 'none';
                        contentElement.classList.toggle('active');

                        if (contentId === 'salesContent') {
                            contentElement.style.borderBottom = contentElement.classList
                                .contains('active');
                        }
                    }, 100);
                }
            }
        });
    });

    document.querySelectorAll('.additional-content').forEach(function(content) {
        content.style.display = 'none';
    });
    document.getElementById('salesContent').style.display = 'block';


    function toggle(contentId) {
        document.querySelectorAll('.additional-content').forEach(function(content) {
            content.style.display = 'none';
        });


        var contentElement = document.getElementById(contentId);
        if (contentElement) {
            setTimeout(function() {
                contentElement.style.display = contentElement.style.display === 'none' ? 'block' : 'none';
            }, 100);
        }
    }


    document.querySelectorAll('.additional').forEach(function(content) {
        content.style.display = 'none';
    });

    document.getElementById('expenseContent').style.display = 'block';


    function toggleContent(contentId) {
        document.querySelectorAll('.additional').forEach(function(content) {
            content.style.display = 'none';
        });



        var contentElement = document.getElementById(contentId);
        if (contentElement) {
            setTimeout(function() {
                contentElement.style.display = contentElement.style.display === 'none' ? 'block' : 'none';
            }, 100);
        }
    }





    $(document).ready(function() {
        sales_order_table = $('#sales_order_table').DataTable({
            processing: true,
            serverSide: true,
            scrollY: "75vh",
            scrollX: true,
            scrollCollapse: true,
            aaSorting: [
                [1, 'desc']
            ],
            "ajax": {
                "url": '{{ action([\App\Http\Controllers\SellController::class, 'index']) }}?sale_type=sales_order',
                "data": function(d) {
                    d.for_dashboard_sales_order = true;

                    if ($('#so_location').length > 0) {
                        d.location_id = $('#so_location').val();
                    }
                }
            },
            columnDefs: [{
                "targets": 7,
                "orderable": false,
                "searchable": false
            }],
            columns: [{
                    data: 'action',
                    name: 'action'
                },
                {
                    data: 'transaction_date',
                    name: 'transaction_date'
                },
                {
                    data: 'invoice_no',
                    name: 'invoice_no'
                },
                {
                    data: 'conatct_name',
                    name: 'conatct_name'
                },
                {
                    data: 'mobile',
                    name: 'contacts.mobile'
                },
                {
                    data: 'business_location',
                    name: 'bl.name'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'shipping_status',
                    name: 'shipping_status'
                },
                {
                    data: 'so_qty_remaining',
                    name: 'so_qty_remaining',
                    "searchable": false
                },
                {
                    data: 'added_by',
                    name: 'u.first_name'
                },
            ]
        });

        @if (auth()->user()->can('account.access') && config('constants.show_payments_recovered_today') == true)

            // Cash Flow Table
            cash_flow_table = $('#cash_flow_table').DataTable({
                processing: true,
                serverSide: true,
                "ajax": {
                    "url": "{{ action([\App\Http\Controllers\AccountController::class, 'cashFlow']) }}",
                    "data": function(d) {
                        d.type = 'credit';
                        d.only_payment_recovered = true;
                    }
                },
                "ordering": false,
                "searching": false,
                columns: [{
                        data: 'operation_date',
                        name: 'operation_date'
                    },
                    {
                        data: 'account_name',
                        name: 'account_name'
                    },
                    {
                        data: 'sub_type',
                        name: 'sub_type'
                    },
                    {
                        data: 'method',
                        name: 'TP.method'
                    },
                    {
                        data: 'payment_details',
                        name: 'payment_details',
                        searchable: false
                    },
                    {
                        data: 'credit',
                        name: 'amount'
                    },
                    {
                        data: 'balance',
                        name: 'balance'
                    },
                    {
                        data: 'total_balance',
                        name: 'total_balance'
                    },
                ],
                "fnDrawCallback": function(oSettings) {
                    __currency_convert_recursively($('#cash_flow_table'));
                },
                "footerCallback": function(row, data, start, end, display) {
                    var footer_total_credit = 0;

                    for (var r in data) {
                        footer_total_credit += $(data[r].credit).data('orig-value') ? parseFloat($(
                            data[r].credit).data('orig-value')) : 0;
                    }
                    $('.footer_total_credit').html(__currency_trans_from_en(footer_total_credit));
                }
            });
        @endif

        $('#so_location').change(function() {
            sales_order_table.ajax.reload();
        });
        @if (!empty($common_settings['enable_purchase_order']))
            //Purchase table
            purchase_order_table = $('#purchase_order_table').DataTable({
                processing: true,
                serverSide: true,
                aaSorting: [
                    [1, 'desc']
                ],
                scrollY: "75vh",
                scrollX: true,
                scrollCollapse: true,
                ajax: {
                    url: '{{ action([\App\Http\Controllers\PurchaseOrderController::class, 'index']) }}',
                    data: function(d) {
                        d.from_dashboard = true;

                        if ($('#po_location').length > 0) {
                            d.location_id = $('#po_location').val();
                        }
                        if ($('#po_sites').length > 0) {
                            d.businesssSite = $('#po_sites').val();
                        }
                        if ($('#po_units').length > 0) {
                            d.businessUnits = $('#po_units').val();
                        }
                    },
                },
                columns: [{
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'transaction_date',
                        name: 'transaction_date'
                    },
                    {
                        data: 'ref_no',
                        name: 'ref_no'
                    },
                    {
                        data: 'location_name',
                        name: 'BS.name'
                    },
                    {
                        data: 'business_location_sites_id',
                        name: 'BA.name'
                    },
                    {
                        data: 'business_units',
                        name: 'BI.name'
                    },
                    {
                        data: 'contact_name',
                        name: 'contacts.name'
                    },
                    {
                        data: 'name',
                        name: 'contacts.name'
                    },
                    {
                        data: 'status',
                        name: 'transactions.status'
                    },
                    {
                        data: 'po_qty_remaining',
                        name: 'po_qty_remaining',
                        "searchable": false
                    },
                    {
                        data: 'added_by',
                        name: 'u.first_name'
                    }
                ]
            })

            $('#po_location').change(function() {
                purchase_order_table.ajax.reload();
            });
            $('#po_sites').change(function() {
                purchase_order_table.ajax.reload();
            });
            $('#po_units').change(function() {
                purchase_order_table.ajax.reload();
            });
        @endif

        @if (!empty($common_settings['enable_purchase_requisition']))
            //Purchase table
            purchase_requisition_table = $('#purchase_requisition_table').DataTable({
                processing: true,
                serverSide: true,
                aaSorting: [
                    [1, 'desc']
                ],
                scrollY: "75vh",
                scrollX: true,
                scrollCollapse: true,
                ajax: {
                    url: '{{ action([\App\Http\Controllers\PurchaseRequisitionController::class, 'index']) }}',
                    data: function(d) {
                        d.from_dashboard = true;

                        if ($('#pr_location').length > 0) {
                            d.location_id = $('#pr_location').val();
                        }
                    },
                },
                columns: [{
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'transaction_date',
                        name: 'transaction_date'
                    },
                    {
                        data: 'ref_no',
                        name: 'ref_no'
                    },
                    {
                        data: 'location_name',
                        name: 'BS.name'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'delivery_date',
                        name: 'delivery_date'
                    },
                    {
                        data: 'added_by',
                        name: 'u.first_name'
                    },
                ]
            })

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
            aaSorting: [
                [1, 'desc']
            ],
            scrollY: "75vh",
            scrollX: true,
            scrollCollapse: true,
            "ajax": {
                "url": '{{ action([\App\Http\Controllers\SellController::class, 'index']) }}',
                "data": function(d) {
                    d.only_pending_shipments = true;
                    if ($('#pending_shipments_location').length > 0) {
                        d.location_id = $('#pending_shipments_location').val();
                    }
                }
            },
            columns: [{
                    data: 'action',
                    name: 'action',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'transaction_date',
                    name: 'transaction_date'
                },
                {
                    data: 'invoice_no',
                    name: 'invoice_no'
                },
                {
                    data: 'conatct_name',
                    name: 'conatct_name'
                },
                {
                    data: 'mobile',
                    name: 'contacts.mobile'
                },
                {
                    data: 'business_location',
                    name: 'bl.name'
                },
                {
                    data: 'shipping_status',
                    name: 'shipping_status'
                },
                @if (!empty($custom_labels['shipping']['custom_field_1']))
                    {
                        data: 'shipping_custom_field_1',
                        name: 'shipping_custom_field_1'
                    },
                @endif
                @if (!empty($custom_labels['shipping']['custom_field_2']))
                    {
                        data: 'shipping_custom_field_2',
                        name: 'shipping_custom_field_2'
                    },
                @endif
                @if (!empty($custom_labels['shipping']['custom_field_3']))
                    {
                        data: 'shipping_custom_field_3',
                        name: 'shipping_custom_field_3'
                    },
                @endif
                @if (!empty($custom_labels['shipping']['custom_field_4']))
                    {
                        data: 'shipping_custom_field_4',
                        name: 'shipping_custom_field_4'
                    },
                @endif
                @if (!empty($custom_labels['shipping']['custom_field_5']))
                    {
                        data: 'shipping_custom_field_5',
                        name: 'shipping_custom_field_5'
                    },
                @endif {
                    data: 'payment_status',
                    name: 'payment_status'
                },
                {
                    data: 'waiter',
                    name: 'ss.first_name',
                    @if (empty($is_service_staff_enabled))
                        visible: false
                    @endif
                }
            ],
            "fnDrawCallback": function(oSettings) {
                __currency_convert_recursively($('#sell_table'));
            },
            createdRow: function(row, data, dataIndex) {
                $(row).find('td:eq(4)').attr('class', 'clickable_td');
            }
        });

        $('#pending_shipments_location').change(function() {
            sell_table.ajax.reload();
        });

        $(document).on('change', '#dashboard_location', function() {
            getSites();
        });

        $(document).on('change', '#dashboard_sites', function() {
            getUnits();
        });

        function getSites() {
            var data = {
                entities_id: $("#dashboard_location").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#dashboard_sites').html(result);
                }
            });
        }

        function getUnits() {
            var data = {
                sites_id: $("#dashboard_sites").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#dashboard_units').html(result);
                }
            });
        }
    });
</script>
@endsection
