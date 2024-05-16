@extends('accounting::layouts.app')
@section('title')
    @yield('tab-title')
@endsection

@section('content')

    {{-- Content Header (Page header) --}}
    <section class="content-header">
        <div class="toRelative">
            <h1 class="toFixed">
                @yield('tab-title')
            </h1>
            @include('accounting::layouts.nav')
        </div>

    </section>


    {{-- Main content --}}
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="nav-tabs-custom">
                    {{-- <div class="nav nav-tabs nav-justified"> --}}

                    {{-- <pos-tab-container> --}}
                    <div class="col-xs-12 pos-tab-container"style="margin-top: -20px">
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 pos-tab-menu">
                            {{-- <div class="list-group"> --}}
                            <div class="list-group-link"
                                style="display: flex ;margin-left:20px;margin-top:-20px; font-size: 16px;gap:4rem;color:#eee">
                                @php
                                    $nav_items = [
                                        'accounting/transactions/sales?type=payment' => trans_choice(
                                            'accounting::general.sales',
                                            2,
                                        ),
                                        'accounting/transactions/expenses' => trans_choice(
                                            'accounting::general.expense',
                                            2,
                                        ),
                                        'accounting/transactions/payments' => trans_choice(
                                            'accounting::general.payment',
                                            2,
                                        ),
                                        // 'accounting/transactions/purchases?type=purchase_order' => trans_choice('accounting::general.purchase', 2),
                                    ];

                                    function isActiveTab($url)
                                    {
                                        $first_two_segments =
                                            request()->segment(1) .
                                            '/' .
                                            request()->segment(2) .
                                            '/' .
                                            request()->segment(3);
                                        return $first_two_segments == getUrlWithoutParams($url);
                                    }
                                @endphp

                                {{-- Loop through the nav items to print the side nav --}}
                                @foreach ($nav_items as $url => $label)
                                    <a href="{{ url($url) }}"
                                        class="list-group-item text-center @if (isActiveTab($url)) active @endif">
                                        {{ $label }}
                                    </a>
                                @endforeach

                            </div>
                        </div>

                        {{-- </div> --}}
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="col-xs-12 pos-tab-container">

                            <div class="col-lg-12 col-md-10 col-sm-10 col-xs-10 pos-tab">
                                @yield('tab-content')
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </pos-tab-container> --}}
                @yield('modal-content')
            </div>
        </div>
    </section>
    {{-- /.content --}}
@stop
@section('javascript')
    @yield('tab-javascript')
    <script>
        const hello = new Vue({
            el: '#mapTransactionsModal',
            data() {
                return {
                    chart_of_accounts: {!! json_encode($chart_of_accounts) !!},
                    chart_of_account_id: '{{ old('chart_of_account_id') }}',
                };
            },
        });
    </script>
@endsection
@section('css')
    <style>
        .container-fluid .nav>li>a {
            float: left;
            padding-left: 20px;
            /* padding: 10px 50px; */
            padding-bottom: 10px;
            position: relative;
            /* margin-left: -100px; */

        }

        div .container-fluid .nav>li>a {
            padding-left: 0px;
            margin-left: 20px;
        }
    </style>

@endsection
