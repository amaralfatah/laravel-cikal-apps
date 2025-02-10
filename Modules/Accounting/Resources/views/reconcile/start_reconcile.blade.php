@extends('layouts.app')
@section('title')
    {{ trans_choice('accounting::lang.reconcile', 1) }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ Module::asset('accounting:css/plugins/money-fields.css') }}">
@endsection

@section('content')

    @include('accounting::layouts.nav')
    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ trans_choice('accounting::lang.reconcile', 1) }} {{ $chart_of_account->name }}
        @endslot
    @endcomponent

    <!-- Main content -->
    <section class="content no-print" id="vue-app">
        @if(session('status'))
            <div class="alert alert-{{ session('status.success') ? 'success' : 'danger' }} alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                {!! session('status.msg') !!}
            </div>
        @endif
        <form method="post" id="store_reconcile_form" action="{{ url('accounting/reconcile/store') }}">
            @csrf
            <input type="hidden" name="ending_balance" id="ending_balance" v-model="ending_balance">
            <input type="hidden" name="difference" id="difference" v-model="difference">
            <input type="hidden" name="chart_of_account_id" id="chart_of_account_id" v-model="chart_of_account_id">
        </form>

        <div class="row">
            @component('accounting::components.box')
                @slot('body')
                    @include('accounting::reconcile.partials.reconcile_form')
                    @include('accounting::reconcile.partials.undo_reconcile_form')
                @endslot
            @endcomponent
        </div>

        <div class="row">
            @component('accounting::components.box')
                @slot('header')
                    <div class="box-tools d-flex justify-content-between align-items-center">
                        <a href="{{ url('accounting/reconcile') }}" class="btn btn-danger confirm me-1">
                            {{ trans('accounting::lang.cancel') }}
                        </a>
                        <a href="#" @click="storeReconciliation" class="btn btn-primary">
                            {{ trans('accounting::general.finish_now') }}
                        </a>
                    </div>
                @endslot

                @slot('body')
                    <div style="display: flex; flex-direction: column; gap: 32px;">
                        <div class="integrations-banking-reconcile-ui ">
                            <div class="reconcile-stage table-responsive no-scrollbar">
                                <table class="stage-expanded-section table">
                                    <tbody>
                                    <tr>
                                        <td>
                                            <table class="equation-top w-100">
                                                <tbody>
                                                <tr>
                                                    <td class="col-12 col-md-4 text-center text-md-start">
                                                        <div class="automationID-StatementEndingBalance">
                                                            <div class="money-field">
                                                                <div class="d-inline-block">
                                                                    <div class="ha-numeral medium">{{ $currency_code }} {{ number_format($ending_balance) }}</div>
                                                                    <div class="ha-numeral description">
                                                                        <span>{{ strtoupper(trans('accounting::general.statement_ending_balance')) }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="operator d-none d-md-table-cell">-</td>
                                                    <td colspan="2" class="col-12 col-md-4 text-center text-md-start">
                                                        <div class="automationID-ClearedBalance">
                                                            <div class="money-field">
                                                                <div class="d-inline-block">
                                                                    <div class="ha-numeral medium"
                                                                         id="cleared_balance_amount">
                                                                        {{ $currency_code }} {{ number_format($chart_of_account->current_balance) }}</div>
                                                                    <div class="ha-numeral description">
                                                                        <span>{{ strtoupper(trans('accounting::general.cleared_balance')) }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="spacer-large"></td>
                                                </tr>
                                                <tr class="brace d-none d-md-table-row">
                                                    <td colspan="3" class="brace-head"></td>
                                                    <td colspan="2"></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <table class="equation-bottom w-100">
                                                <tbody>
                                                <tr>
                                                    <td class="spacer-large"></td>
                                                    <td class="col-12 col-md text-center text-md-start">
                                                        <div class="automationID-BeginningBalance">
                                                            <div class="money-field">
                                                                <div class="d-inline-block">
                                                                    <div class="ha-numeral"
                                                                         id="beginning_balance_amount">{{ $currency_code }} {{ number_format($opening_balance) }}</div>
                                                                    <div class="ha-numeral description">
                                                                        <span>{{ strtoupper(trans('accounting::general.beginning_balance')) }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="operator d-none d-md-table-cell">-</td>
                                                    <td class="col-12 col-md text-center text-md-start">
                                                        <div class="automationID-Payments">
                                                            <div class="money-field">
                                                                <div class="d-inline-block">
                                                                    <div class="ha-numeral"
                                                                         id="payment_amount">{{ $currency_code }} {{ number_format($total_debit) }}</div>
                                                                    <div class="ha-numeral description">
                                                                        <span id="count_payments">{{ $currency_code }} {{ $no_debit }} {{ strtoupper(trans_choice('accounting::lang.payment', 2)) }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="operator d-none d-md-table-cell">+</td>
                                                    <td class="col-12 col-md text-center text-md-start">
                                                        <div class="automationID-Deposits">
                                                            <div class="money-field">
                                                                <div class="d-inline-block">
                                                                    <div class="ha-numeral"
                                                                         id="deposit_amount">{{ $currency_code }} {{ number_format($total_credit) }}</div>
                                                                    <div class="ha-numeral description">
                                                                        <span id="count_deposit">{{ $currency_code }} {{ $no_credit }} {{ strtoupper(trans_choice('accounting::lang.deposit', 2)) }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="spacer"></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td class="difference">
                                            <div class="automationID-Difference">
                                                <div class="difference-icon"><i
                                                            class="hidden-xs ha-round-badge ha-warn"></i></div>
                                                <div class="money-field text-center text-md-start">
                                                    <div class="d-inline-block">
                                                        <div class="ha-numeral medium"
                                                             id="difference_amount">{{ $currency_code }} {{ number_format($difference) }}</div>
                                                        <div class="ha-numeral description">
                                                            <span class="tool-tipped">{{ strtoupper(trans_choice('accounting::general.difference', 1)) }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="table-responsive no-scrollbar">
                            <table id="journal_entries_table" class="table table-hover">
                                <thead>
                                <tr>
                                    <th class="px-2 py-1">{{ trans_choice('accounting::lang.date', 1) }}</th>
                                    <th class="px-2 py-1">{{ trans_choice('accounting::lang.doc_number', 1) }}</th>
                                    <th class="px-2 py-1">{{ trans_choice('accounting::general.gl_code', 1) }}</th>
                                    <th class="px-2 py-1">{{ trans_choice('accounting::lang.description', 1) }}</th>
                                    <th class="px-2 py-1 text-end">{{ trans_choice('accounting::general.debit', 1) }}</th>
                                    <th class="px-2 py-1 text-end">{{ trans_choice('accounting::general.credit', 1) }}</th>
                                    <th class="px-2 py-1 text-end">{{ trans_choice('accounting::general.balance', 1) }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php
                                    $total_debit = 0;
                                    $total_credit = 0;
                                @endphp
                                @foreach ($chart_of_account->journal_entries_not_reversed as $key)
                                    @php
                                        $total_debit += $key->debit;
                                        $total_credit += $key->credit;
                                    @endphp
                                    <tr>
                                        <td class="text-nowrap">{{ $key->date }}</td>
                                        <td>{{ $key->transaction_number }}</td>
                                        <td>{{ $chart_of_account->gl_code }}</td>
                                        <td>{{ $key->notes }}</td>
                                        <td class="text-end">{{ number_format($key->debit, 2) }}</td>
                                        <td class="text-end">{{ number_format($key->credit, 2) }}</td>
                                        <td class="text-end">{{ number_format($total_credit - $total_debit, 2) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td colspan="4"><b>{{ trans_choice('accounting::lang.total', 1) }}
                                            ({{ $currency_code }}
                                            )</b></td>
                                    <td class="text-end"><b>{{ number_format($total_debit, 2) }}</b></td>
                                    <td class="text-end"><b>{{ number_format($total_credit, 2) }}</b></td>
                                    <td class="text-end"><b>{{ number_format($total_credit - $total_debit, 2) }}</b>
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endslot
            @endcomponent
        </div>

    </section>

@stop

@section('javascript')
    <script>
        const app = new Vue({
            el: '#vue-app',
            data: {
                opening_balance: "{{ $opening_balance }}",
                ending_balance: "{{ $ending_balance }}",
                ending_date: "{{ $ending_date }}",
                difference: "{{ $difference }}",
                chart_of_account_id: parseInt("{{ $chart_of_account_id }}"),
                chart_of_accounts: {!! json_encode($chart_of_accounts) !!},
                chart_of_account: {!! $chart_of_account !!},
                chart_of_account_name: '',
                subAccounts: [],
                chart_of_sub_account_id: '',
                last_opening_balance: '', // add this
                entity_type: {!! json_encode($chart_of_accounts) !!},
                location_id: {!! json_encode($business_locations) !!},
                business_sites_id: {!! json_encode($businessSites) !!},
                business_units_id: {!! json_encode($businessUnits) !!},
            },

            computed: {
                chart_of_account() {
                    if (isNaN(this.chart_of_account_id)) return {};
                    const account = this.chart_of_accounts.find(account => account.id == this.chart_of_account_id);
                    return account || {};
                },
            },

            watch: {
                'chart_of_account': {
                    handler(newVal) {
                        this.chart_of_account_name = newVal.name || '';
                        this.last_opening_balance = newVal.last_opening_balance || '';
                    },
                    deep: true,
                    immediate: true
                }
            },

            mounted() {
                $('.select2').select2();

                $('#chart_of_account_id').on('select2:select', (e) => {
                    const id = e.params.data.id;
                    this.onAccountChange(id);
                });

                $('#chart_of_sub_account_id').on('select2:select', (e) => {
                    const id = e.params.data.id;
                    this.chart_of_sub_account_id = id;
                });
            },

            methods: {
                onAccountChange(id) {
                    this.chart_of_account_id = id;
                    const selectedAccount = this.chart_of_accounts.find(acc => acc.id == id);
                    if (selectedAccount) {
                        this.chart_of_account_name = selectedAccount.name || '';
                    }

                    this.getCoaBalance();
                    this.getSubAccounts(id);
                },

                getCoaBalance() {
                    if (!this.chart_of_account_id) return;

                    axios.get('/business-units/get-balance-coa', {
                        params: {
                            coa_id: this.chart_of_account_id  // using chart_of_account_id
                        }
                    })
                        .then(response => {
                            this.last_opening_balance = response.data; // update last_opening_balance
                            this.opening_balance = response.data;      // update opening_balance
                        })
                        .catch(error => {
                            console.error('Error getting COA balance:', error);
                            this.last_opening_balance = '';
                            this.opening_balance = '';
                        });
                },

                getSubAccounts(coaId) {
                    if (coaId) {
                        // Reset sub account selection when parent account changes
                        this.chart_of_sub_account_id = '';

                        axios.get('/business-units/get-sub-coa', {
                            params: {
                                chart_of_account_id: coaId
                            }
                        })
                            .then(response => {
                                if (response.data.success) {
                                    this.subAccounts = response.data.data;
                                    // Trigger select2 update
                                    this.$nextTick(() => {
                                        $('#chart_of_sub_account_id').select2('destroy');
                                        $('#chart_of_sub_account_id').select2();
                                    });
                                }
                            })
                            .catch(error => {
                                console.error('Error getting sub accounts:', error);
                                this.subAccounts = [];
                            });
                    } else {
                        this.subAccounts = [];
                        this.chart_of_sub_account_id = '';
                    }
                },

                formatAmount(event) {
                    let value = event.target.value;
                    let numericValue = value.replace(/[^\d]/g, '');
                    let formatted = numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    this.ending_balance = formatted;
                },

                unformatEndingBalance() {
                    return this.ending_balance.replace(/\./g, '');
                },

                storeReconciliation() {
                    const form = document.getElementById('store_reconcile_form');

                    if (this.difference != 0) {
                        swal({
                            title: 'Hold on',
                            text: 'The difference is not zero. Proceed?',
                            icon: 'warning',
                            buttons: true,
                            dangerMode: true,
                        })
                            .then((clickedOk) => {
                                if (clickedOk) {
                                    form.submit();
                                }
                            });
                    } else {
                        form.submit();
                    }
                },

                storeUndoReconciliation() {
                    const form = document.getElementById('undo_last_reconcile_form');
                    this.ending_balance = this.unformatEndingBalance();
                    swal({
                        title: `Undo last reconciliation for ${this.chart_of_account.name || ''}?`,
                        text: 'This action may not be reversible',
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    })
                        .then((clickedOk) => {
                            if (clickedOk) {
                                form.submit();
                            }
                        });
                },
            },
        });
    </script>
    <script>
        $('#journal_entries_table').DataTable({
            'ordering': false,
        });
    </script>
@endsection

