@extends('layouts.app')

@section('title')
    @yield('tab-title')
@endsection

@section('content')
    <!-- Content Header (Page header) -->
{{--    @component('accounting::components.section_header')--}}
{{--        @slot('title')--}}
{{--            @yield('tab-title')--}}
{{--        @endslot--}}
{{--    @endcomponent--}}
    <!-- ! Content Header (Page header) -->

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    {{-- Main content --}}
    <section class="content" style="margin-top: 24px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card-box" style="margin-bottom: 24px;">
                    <div class="card-box-header" style="padding-top: 8px; padding-bottom: 0;">
                        <div class="transactions-tab-container no-scrollbar">
                            @php
                                $nav_items = [
                                    'accounting/transactions/sales?type=invoice' => trans_choice(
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

                            @foreach ($nav_items as $url => $label)
                                <a href="{{ url($url) }}"
                                    class="transactions-tab-item @if (isActiveTab($url)) active @endif">
                                    <label class="transactions-tab-title">{{ $label }}</label>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                {{-- Tab Content --}}
                @yield('tab-content')
                {{-- ! Tab Content --}}

                {{-- Modal Content --}}
                @yield('modal-content')
                {{-- ! Modal Content --}}
            </div>
        </div>
    </section>
    {{-- /.content --}}
@endsection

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
        .transactions-tab-container {
            display: flex;
            align-items: end;
            width: 100%;
            overflow-x: auto;
        }

        .transactions-tab-item {
            min-width: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            min-height: 72px;
            position: relative;
        }

        .transactions-tab-item:hover::after,
        .transactions-tab-item.active::after {
            content: '';
            width: 100%;
            position: absolute;
            bottom: 0;
            border-bottom: 3px solid var(--cikal-orange);
        }

        .transactions-tab-title {
            font-size: 16px;
            font-weight: normal;
            color: #555555;
            cursor: pointer;
        }

        .transactions-tab-item:hover .transactions-tab-title,
        .transactions-tab-item.active .transactions-tab-title {
            font-weight: 500;
            color: var(--cikal-orange);
        }
    </style>
@endsection
