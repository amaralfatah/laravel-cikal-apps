@extends('layouts.app')
@section('title')
    {{ trans_choice('accounting::lang.reconcile', 1) }}
@endsection

@section('content')

    <!-- Content Header (Page header) -->
    {{--    @component('accounting::components.section_header')--}}
    {{--        @slot('title')--}}
    {{--            {{ trans_choice('accounting::lang.reconcile', 1) }}--}}
    {{--        @endslot--}}
    {{--        --}}{{-- @slot('subtitle')--}}
    {{--			{{ trans('accounting::lang.reconcile_subtitle') }}--}}
    {{--		@endslot --}}
    {{--    @endcomponent--}}
    @include('accounting::layouts.nav')


    <!-- Main content -->
    <section class="content no-print" id="vue-app">

        <div class="row">

            @component('accounting::components.box')
                @slot('body')
                    <section class="content">
                        @include('accounting::reconcile.partials.reconcile_form')
                        @include('accounting::reconcile.partials.undo_reconcile_form')
                    </section>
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
                ending_balance: "{{ old('ending_balance') }}",
                ending_date: "{{ old('ending_date') }}",
                chart_of_accounts: {!! json_encode($chart_of_accounts) !!},
                chart_of_account_id: parseInt("{{ old('chart_of_account_id') }}") || null,
                chart_of_account_name: '',
                subAccounts: [],
                chart_of_sub_account_id: '',
                opening_balance: '',
                last_opening_balance: '', // tambahkan ini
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
                        // hapus set last_opening_balance di sini karena akan diset dari response getCoaBalance
                    }

                    this.getCoaBalance();
                    this.getSubAccounts(id);
                },

                getCoaBalance() {
                    if (!this.chart_of_account_id) return;

                    axios.get('/business-units/get-balance-coa', {
                        params: {
                            coa_id: this.chart_of_account_id  // menggunakan chart_of_account_id
                        }
                    })
                        .then(response => {
                            this.last_opening_balance = response.data; // update last_opening_balance
                            this.opening_balance = response.data;      // update opening_balance juga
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

                storeUndoReconciliation() {
                    const form = document.getElementById('undo_last_reconcile_form');
                    this.ending_balance = this.unformatEndingBalance();
                    swal({
                        title: `Undo last reconcilation for ${this.chart_of_account.name || ''}?`,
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
@endsection
