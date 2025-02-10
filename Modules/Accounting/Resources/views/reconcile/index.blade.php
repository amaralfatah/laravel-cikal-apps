@extends('layouts.app')
@section('title')
    {{ trans_choice('accounting::lang.reconcile', 1) }}
@endsection
<style>
    /* Styling untuk dropdown bulan dan tahun */
	.daterangepicker .calendar-table {
		padding: 0;
	}

	.daterangepicker select.monthselect,
	.daterangepicker select.yearselect {
		height: 32px;
		padding: 4px 8px;
		border: 1px solid #ddd;
		border-radius: 4px;
		font-size: 13px;
		color: #333;
		background-color: #fff;
		cursor: pointer;
		-webkit-appearance: none;
		-moz-appearance: none;
		appearance: none;
		background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 8.825L1.175 4 2.238 2.937 6 6.7l3.762-3.763L10.825 4z'/%3E%3C/svg%3E");
		background-repeat: no-repeat;
		background-position: right 8px center;
		background-size: 10px;
		padding-right: 24px;
	}

	/* Hover state */
	.daterangepicker select.monthselect:hover,
	.daterangepicker select.yearselect:hover {
		border-color: #b3b3b3;
		background-color: #f8f9fa;
	}

	/* Focus state */
	.daterangepicker select.monthselect:focus,
	.daterangepicker select.yearselect:focus {
		border-color: #80bdff;
		outline: 0;
		box-shadow: 0 0 0 0.2rem rgba(0,123,255,.15);
	}

	/* Layout perbaikan untuk container dropdown */
	.daterangepicker .drp-calendar {
		border-radius: 4px;
		box-shadow: 0 2px 6px rgba(0,0,0,0.05);
		background: #fff;
		padding: 8px;
	}

	.daterangepicker .drp-calendar .calendar-table {
		background-color: transparent;
	}

	/* Spacing untuk dropdown containers */
	.daterangepicker .calendar-table .month {
		margin: 8px 0;
	}

	/* Grid tanggal */
	.daterangepicker td {
		width: 34px;
		height: 34px;
		border-radius: 4px;
		border: 1px solid transparent;
		font-size: 13px;
		color: #333;
		transition: all 0.2s ease;
	}

	/* Hover state untuk tanggal */
	.daterangepicker td:hover {
		background-color: #f0f0f0;
	}

	/* Selected state */
	.daterangepicker td.active {
		background-color: #007bff !important;
		color: white !important;
	}

	/* Today state */
	.daterangepicker td.today {
		position: relative;
		font-weight: bold;
	}

	.daterangepicker td.today:before {
		content: '';
		position: absolute;
		bottom: 4px;
		left: 50%;
		transform: translateX(-50%);
		width: 4px;
		height: 4px;
		border-radius: 50%;
		background-color: #007bff;
	}

	/* Header bulan dan navigasi */
	.daterangepicker .month {
		padding: 8px 0;
		text-align: center;
		font-weight: 600;
		font-size: 14px;
	}

	/* Tombol prev/next bulan */
	.daterangepicker .prev,
	.daterangepicker .next {
		position: relative;
		font-size: 0;
		padding: 8px;
	}

	.daterangepicker .prev:before,
	.daterangepicker .next:before {
		content: '';
		width: 8px;
		height: 8px;
		border: solid #333;
		border-width: 2px 2px 0 0;
		display: inline-block;
		position: absolute;
		top: 50%;
		left: 50%;
	}

	.daterangepicker .prev:before {
		transform: translate(-25%, -50%) rotate(-135deg);
	}

	.daterangepicker .next:before {
		transform: translate(-75%, -50%) rotate(45deg);
	}

	/* Hover state untuk tombol prev/next */
	.daterangepicker .prev:hover,
	.daterangepicker .next:hover {
		background-color: #f0f0f0;
		border-radius: 4px;
	}

	/* Container untuk selectors */
	.daterangepicker .drp-calendar .calendar-table thead tr:first-child {
		height: 40px;
	}

	/* Spacing khusus untuk dropdown container */
	.daterangepicker .drp-calendar .calendar-table thead tr:nth-child(2) {
		height: 30px;
		font-size: 12px;
		color: #666;
	}

	/* Custom width untuk masing-masing dropdown */
	.daterangepicker select.monthselect {
		width: 110px;
		margin-right: 5px;
	}

	.daterangepicker select.yearselect {
		width: 90px;
	}
</style>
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
        @if(session('status'))
            <div class="alert alert-{{ session('status.success') ? 'success' : 'danger' }} alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                {!! session('status.msg') !!}
            </div>
        @endif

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
                this.initDatepicker();
            },

            methods: {
                initDatepicker() {
                    const dateRangeSettings = {
                        ranges: {
                            'Today': [moment(), moment()],
                            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                            'This Month': [moment().startOf('month'), moment().endOf('month')],
                            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                        },
                        startDate: moment().startOf('month'),
                        endDate: moment().endOf('month'),
                        locale: {
                            cancelLabel: 'Clear',
                            applyLabel: 'Apply',
                            customRangeLabel: 'Custom Range',
                            format: 'YYYY-MM-DD',
                            toLabel: "To",
                            firstDay: 1
                        },
                        singleDatePicker: true,
                        showDropdowns: true,
                        drops: 'down',
                        autoApply: false,
                        autoUpdateInput: true,
                        opens: 'center',
                        buttonClasses: 'btn btn-sm',
                        applyButtonClasses: 'btn-primary',
                        cancelButtonClasses: 'btn-default'
                    };

                    $('.datepicker').daterangepicker(
                        dateRangeSettings,
                        (start, end) => {
                            this.ending_date = start.format('YYYY-MM-DD');
                        }
                    );

                    // Handle cancel event
                    $('.datepicker').on('cancel.daterangepicker', () => {
                        this.ending_date = '';
                    });
                },

                validateAndFormatDate() {
                    if(this.ending_date) {
                        const dateRegex = /^\d{4}-\d{2}-\d{2}$/;
                        if(!dateRegex.test(this.ending_date)) {
                            const parsedDate = moment(this.ending_date);
                            if(parsedDate.isValid()) {
                                this.ending_date = parsedDate.format('YYYY-MM-DD');
                            } else {
                                this.ending_date = moment().format('YYYY-MM-DD');
                            }
                        }
                    } else {
                        this.ending_date = moment().format('YYYY-MM-DD');
                    }
                },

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
