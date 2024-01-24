@extends('layouts.app')

@section('title', __('e-Budgeting'))
@section('content')
    @include('budgeting::layouts.nav')
    {{ ucfirst(Request::get('view')) }}

    <div class="row">
        @component('budgeting::components.box')


            @slot('body')

                <div class="row">
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-md-4 ">
                                <h3> {{ __('List Budget Requests') }} </h3>
                            </div>
                            <div class="col-md-8"><br>
{{--                                <div style="float: right">--}}
{{--                                    @if( auth()->user()->can('budgeting.request') )--}}
{{--                                        <button type="button" class="btn btn-success"--}}
{{--                                                data-toggle="modal"--}}
{{--                                                data-target=".budget_add_modal"--}}
{{--                                                data-container=".budget_add_modal">--}}
{{--                                            <i class="fas fa-plus"></i> {{ __('Request Budget') }}--}}
{{--                                        </button>--}}
{{--                                    @endif--}}

{{--                                </div>--}}
                            </div>
                        </div>
                        <br>
                        <div class="row">

                            <div class="table-responsive tbl-own">
                                <table id="data-table-recent"
                                       class="table table-striped table-condensed table-hover">
                                    <thead>
                                    <tr>
                                        <th style="font-size: 13px;">Budget No</th>
                                        <th style="font-size: 13px;">Date</th>
                                        <th style="font-size: 13px;">Added By</th>
                                        <th style="font-size: 13px;">priority</th>
                                        <th style="font-size: 13px;">{{ __('creator approval') }}</th>
                                        <th style="font-size: 13px;">{{ __('owner approval') }}</th>
                                        <th style="font-size: 13px;">{{ __('controller approval') }}</th>
                                        <th style="font-size: 13px;">{{ __('Reported Documents') }}</th>
                                        <th style="font-size: 13px;">{{ __('Payment status')}}</th>
                                        <th style="font-size: 13px;">Business Entities</th>
                                        <th style="font-size: 13px;">Business Sites</th>
                                        <th style="font-size: 13px;">Business Units</th>
                                        <th style="font-size: 13px;">Description</th>
                                        <th style="font-size: 13px;">Budget Type</th>
                                        <th style="font-size: 13px;">CoA</th>
                                        <th style="font-size: 13px;">Invoice</th>
                                        <th style="font-size: 13px;">Amount</th>
                                    </tr>
                                    </thead>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>




                @include('budgeting::budget.modals.budget_settings_modal')
                {{-- @include('budgeting::budget.modals.add_budget_owner_modal') --}}
                @include('budgeting::budget.modals.add_budget_owner_modal_wizard')
            @endslot
        @endcomponent

        <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade view_payment_modal" tabindex="-1" role="dialog"
             aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog"
             aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade" id="edit_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade" id="create_budget_plan" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        @stop


        @section('javascript')
            <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>

            <script>

                $(function () {
                    $('.apply_for_all').on('click', function () {
                        const id = $(this).attr('input_id');
                        const value = $('#' + id).val();
                        const view = "{{ Request::get('view') }}";

                        switch (view) {
                            case 'monthly':
                                $('[id^=month_]').val(value);
                                break;

                            case 'quarterly':
                                $('[id^=quarter_]').val(value);
                                break;

                            default:
                                break;
                        }

                    });

                });

                new Vue({
                    el: '#vue-app',
                    data() {
                        return {
                            financial_year_start: "{{ $financial_year_start }}",
                            financial_year: "{{ $financial_year }}",
                            business_id: "{{ session('business.id') }}",
                            view: "{{ Request::get('view') }}",
                            chart_of_account_id: '',
                            chart_of_accounts: {!! json_encode($chart_of_accounts) !!},
                            months: [],
                            quarters: [],
                            yearly_budget: 0,
                            eliminate_decimals: true,
                        };
                    },

                    computed: {
                        chart_of_account() {
                            const chart_of_account = this.chart_of_accounts.find(account => account.id == this.chart_of_account_id);
                            const default_chart_of_account = {
                                name: '',
                            };

                            return chart_of_account ?
                                chart_of_account :
                                default_chart_of_account;
                        },
                    },

                    methods: {
                        onClickEditBudget(e) {
                            this.chart_of_account_id = e.target.getAttribute('chart_of_account_id');

                            switch (this.view) {
                                case 'monthly':
                                    !this.chart_of_account || this.chart_of_account.budget == null ?
                                        this.setMonthlyBudget({}) :
                                        this.setMonthlyBudget(this.chart_of_account.budget);
                                    break;

                                case 'quarterly':
                                    !this.chart_of_account || this.chart_of_account.budget == null ?
                                        this.setQuarterlyBudget({}) :
                                        this.setQuarterlyBudget(this.chart_of_account.budget);
                                    break;

                                case 'yearly':
                                    this.yearly_budget = !this.chart_of_account || this.chart_of_account.budget == null ?
                                        0 :
                                        this.chart_of_account.budget.yearly;
                                    break;

                                default:
                                    throw 'No view type found';
                                    break;
                            }
                        },

                        setMonthlyBudget(budget) {
                            if (!Object.keys(budget).length > 0) {
                                for (let i = 1; i <= 12; i++) {
                                    this.months[i] = 0;
                                }

                            } else {
                                for (let i = 1; i <= 12; i++) {
                                    const month = `month_${i}`;
                                    this.months[i] = budget[month];
                                }
                            }
                        },

                        setQuarterlyBudget(budget) {
                            if (!Object.keys(budget).length > 0) {
                                for (let i = 1; i <= 4; i++) {
                                    this.quarters[i] = 0;
                                }

                            } else {
                                for (let i = 1; i <= 4; i++) {
                                    this.quarters[i] = budget.quarterly[i];
                                }
                            }
                        },
                    },
                });

                const ctx = document.getElementById('Chart');

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                        datasets: [{
                            label: 'Weekly',
                            data: [12, 19, 3, 5, 2, 3],
                            borderWidth: 1,
                        }],
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                            },
                        },
                    },
                });


                document.addEventListener('DOMContentLoaded', () => {
                    $('#data-table').DataTable();
                });

                // $(document).ready(function() {
                //     $('#propose-budget').DataTable(){
                // 		select: {
                // 			style: 'os',
                // 			blurable: true
                // 			}
                // 	};
                // });

            </script>
        @endsection

        @section('css')
        <style>
            .total-nominal {
                font-weight: normal;
            }

            .total-label {
                font-size: 12px;
                float: right;
                font-weight: 600;
                padding: 0px;
                margin-top: -23px;
            }

            .budget-table-div {
                width: 100%;
                margin-bottom: 20px;
                overflow-x: scroll;
                position: relative;
            }

            .budget-table {
                min-width: 100%;
                width: max-content;
                border-collapse: collapse;
            }


            /*.budget-table tr>td:nth-child(1)*/
            /*{*/
            /*    border-left: 0px;*/
            /*    left: 0px;*/
            /*    width: max-content;*/
            /*    position: sticky;*/
            /*    white-space: nowrap;*/
            /*    overflow: hidden;*/
            /*    text-overflow: ellipsis;*/
            /*}*/
            /*.budget-table tr>td:nth-child(2)*/
            /*{*/
            /*    border-left: 0px;*/
            /*    left: 150px;*/
            /*    width: max-content;*/
            /*    position: sticky;*/
            /*    white-space: nowrap;*/
            /*    overflow: hidden;*/
            /*    text-overflow: ellipsis;*/
            /*}*/
            /*.budget-table tr>td:nth-child(3)*/
            /*{*/
            /*    border-left: 0px;*/
            /*    left: 300px;*/
            /*    width: max-content;*/
            /*    position: sticky;*/
            /*    white-space: nowrap;*/
            /*    overflow: hidden;*/
            /*    text-overflow: ellipsis;*/
            /*}*/
            /*.budget-table tr>td:nth-child(4)*/
            /*{*/
            /*    border-left: 0px;*/
            /*    left: 450px;*/
            /*    width: max-content;*/
            /*    position: sticky;*/
            /*    white-space: nowrap;*/
            /*    overflow: hidden;*/
            /*    text-overflow: ellipsis;*/
            /*}*/
            .budget-table td {
                min-width: 150px;
            }

            .budget-table thead td {
                font-size: 12px;
                border: 1px solid black;
                text-align: center;
                vertical-align: middle !important;
            }

            .budget-table tbody td {
                font-size: 12px;
                padding: 0px 10px;
                border: 1px solid black;
                text-align: center;
                vertical-align: middle !important;
            }

            .bg-cikal-blue {
                border: 1px solid white !important;
                background-color: var(--cikal-blue);
                color: white;
            }

        </style>
        @endsection





        @section('css')
            <link rel="stylesheet"
                  href="{{  Module::asset('budgeting:css/app.css').'?version='.rand(11,99) }}">

        @endsection
        @section('javascript')
            <script src="{{ Module::asset('budgeting:js/app.js').'?version='.config('budgeting.module_version') }}"></script>
@endsection
