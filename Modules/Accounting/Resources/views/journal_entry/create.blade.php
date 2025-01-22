@extends('layouts.app')
@section('title')
	{{ trans_choice('accounting::lang.add', 1) }} {{ trans_choice('accounting::general.journal', 1) }}
	{{ trans_choice('accounting::lang.entry', 1) }}
@endsection

@section('content')

	<!-- Content Header (Page header) -->
{{--	@component('accounting::components.section_header')--}}
{{--		@slot('title')--}}
{{--			{{ trans_choice('accounting::general.accounting', 1) }}--}}
{{--		@endslot--}}
{{--		@slot('subtitle')--}}
{{--			{{ trans_choice('accounting::lang.add', 1) }} {{ trans_choice('accounting::general.journal', 1) }}--}}
{{--			{{ trans_choice('accounting::lang.entry', 1) }}--}}
{{--		@endslot--}}
{{--	@endcomponent--}}
<link rel="stylesheet" href="{{ asset('css/vue-select.css') }}">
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

    /* Tambahkan di bagian <style> */
    select[readonly].select2-hidden-accessible + .select2-container {
        pointer-events: none;
        touch-action: none;
    }

    select[readonly].select2-hidden-accessible + .select2-container .select2-selection {
        background: #e9ecef;
        box-shadow: none;
    }

    .select2-container--default.select2-container--disabled .select2-selection--single {
        background-color: #e9ecef !important;
    }

    input[readonly],
    select[readonly],
    .select2-container--default.select2-container--disabled .select2-selection--single,
    select[readonly].select2-hidden-accessible + .select2-container .select2-selection {
        background-color: #e9ecef !important;
        opacity: 1;
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/vue-select@3.20.2/dist/vue-select.css">
	@include('accounting::layouts.nav')


	<!-- Main content -->
	<section class="content no-print" id="vue-app">
		@if (auth()->user()->can('product.view') ||
			auth()->user()->can('accounting.journal_entries.create'))
			<div class="row">

				@component('accounting::components.box', ['title' => __('accounting::lang.add') . ' ' . __('accounting::lang.journal')])
					@slot('body')
						<section class="content">
							<form method="post" action="{{ url('accounting/journal-entry/store') }}" @submit.prevent="prepareDataBeforeSubmit($event)">
								{{ csrf_field() }}
								<div class="card card-bordered card-preview">
									<div class="card-body">
										<div class="row gy-4">

											{{-- <div class="col-md-4">
												<div class="form-group">
													<label for="location_id"
													       class="control-label">{{ trans_choice('accounting::lang.business_location', 1) }}</label>
													<select class="form-control @error('location_id') is-invalid @enderror"
													        name="location_id"
													        id="location_id" v-model="location_id" required>
														<option value="" disabled
														        selected>{{ trans_choice('accounting::lang.select', 1) }}
														</option>
														@foreach ($business_locations as $key)
															<option value="{{ $key->id }}">{{ $key->name }}</option>
														@endforeach
													</select>
													@error('location_id')
													<span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
													@enderror
												</div>
											</div> --}}

											{{-- <div class="col-md-4">
												<div class="form-group">
													<label for="currency_id"
													       class="control-label">{{ trans_choice('accounting::lang.currency', 1) }}</label>
													<v-select label="currency" :options="currencies"
													          :reduce="currency => currency.id"
													          v-model="currency_id">
														<template #search="{attributes, events}">
															<input autocomplete="off"
															       class="vs__search @error('currency_id') is-invalid @enderror"
															       :required="!currency_id" v-bind="attributes"
															       v-on="events" />
														</template>
													</v-select>
													<input type="hidden" name="currency_id" v-model="currency_id">
													@error('currency_id')
													<span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
													@enderror
												</div>
											</div> --}}

											<div class="col-md-12">
												<div class="form-group">
													<div>
														{!! Form::mylabel('journal_entries_transaction_number', 'Journal Entries' . ':') !!}
														{!! Form::select('journal_entries_transaction_number',
                                                            $journal_entries,
                                                            null,
                                                            [
                                                                'class' => 'form-control select2',
                                                                'required',
                                                                'style' => 'width: 100%;',
                                                                'placeholder' => 'Journal Entries'
                                                            ]
                                                        ) !!}
													</div>
												</div>
											</div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <div>
                                                        <label for="location_id">Business Entities:</label>
                                                        <select name="location_id"
                                                                id="location_id"
                                                                class="form-control select2"
                                                                required
                                                                style="width: 100%;"
                                                                readonly>
                                                            <option value="">Select Business Entities</option>
                                                            @foreach($business_locations as $key => $value)
                                                                <option value="{{ $key }}">{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <div>
                                                        <label for="business_sites_id">Business Locations:</label>
                                                        <select name="business_sites_id"
                                                                id="business_sites_id"
                                                                class="form-control select2"
                                                                required
                                                                style="width: 100%;"
                                                                readonly>
                                                            <option value="">Select Business Locations</option>
                                                            @foreach($businessSites as $key => $value)
                                                                <option value="{{ $key }}">{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <div>
                                                        <label for="business_units_id">Business Units:</label>
                                                        <select name="business_units_id"
                                                                id="business_units_id"
                                                                class="form-control select2"
                                                                required
                                                                style="width: 100%;"
                                                                readonly>
                                                            <option value="">Select Business Units</option>
                                                            @foreach($businessSites as $key => $value)
                                                                <option value="{{ $key }}">{{ $value }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

											<input type="hidden" value="54" name="currency_id">

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="date_transaction">Date:</label>
                                                    <input type="text"
                                                           id="date_transaction"
                                                           name="date"
                                                           v-model="date"
                                                           class="form-control datepicker @error('date') is-invalid @enderror"
                                                           required
                                                           readonly>
                                                    @error('date')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>
											<div class="col-md-12">
												<div class="form-group">
													<label for="payment_type_id"
													       class="control-label">{{ trans_choice('accounting::lang.payment', 1) }}
														{{ trans_choice('accounting::lang.type', 1) }}</label>
													<select class="form-control" name="payment_type_id"
													        id="payment_type_id">
														@foreach ($payment_types as $payment_type)
															<option value="{{ $payment_type->id }}">{{ $payment_type->name }}</option>
														@endforeach
													</select>
													@error('payment_type_id')
													<span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
													@enderror
												</div>
											</div>

											{{-- Dynamic table start --}}

											<div class="col-md-12">
												<div class="table-responsive">
													<table class="table table-bordered">
														<thead>
														<th>{{ trans('accounting::lang.debit') }}</th>
														<th>{{ trans('accounting::lang.credit') }}</th>
														<th>{{ trans('accounting::lang.amount') }}</th>
														<th>{{ trans('accounting::lang.description') }}</th>
														<th>{{ trans_choice('accounting::lang.action', 1) }}</th>
														</thead>
														<tbody>
														<tr v-for="(data, index) in journal_entry_data" :id="index">
															<td>
																<div class="form-group">
																	<label for="debit"
																	       class="control-label">{{ trans_choice('accounting::general.chart_of_account', 1) }}</label>
																	<v-select label="name_with_accounting_code"
																	          :options="chart_of_accounts"
																	          :reduce="account => account.id"
																	          v-model="journal_entry_data[index].debit">
																		<template #search="{attributes, events}">
																			<input autocomplete="off"
																			       class="vs__search @error('debit') is-invalid @enderror"
																			       v-bind="attributes"
																			       v-bind:required="!journal_entry_data[index].debit"
																			       v-on="events" />
																		</template>
																	</v-select>
																	<input type="hidden"
																	       :name="`journal_entry_data[${index}][debit]`"
																	       v-model="journal_entry_data[index].debit">
																	@error('debit')
																	<span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $message }}</strong>
                                                                            </span>
																	@enderror
																</div>
															</td>
															<td>
																<div class="form-group">
																	<label for="credit"
																	       class="control-label">{{ trans_choice('accounting::general.chart_of_account', 1) }}</label>
																	<v-select label="name_with_accounting_code"
																	          :options="chart_of_accounts"
																	          :reduce="account => account.id"
																	          v-model="journal_entry_data[index].credit">
																		<template #search="{attributes, events}">
																			<input autocomplete="off"
																			       class="vs__search @error('credit') is-invalid @enderror"
																			       v-bind="attributes"
																			       v-bind:required="!journal_entry_data[index].credit"
																			       v-on="events" />
																		</template>
																	</v-select>
																	<input type="hidden"
																	       :name="`journal_entry_data[${index}][credit]`"
																	       v-model="journal_entry_data[index].credit">
																	@error('credit')
																	<span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $message }}</strong>
                                                                            </span>
																	@enderror
																</div>
															</td>
															<td>
																<div class="form-group">
																	<label for="amount"
																	       class="control-label">{{ trans_choice('accounting::lang.amount', 1) }}</label>
																	<input type="text"
																	       :name="`journal_entry_data[${index}][amount]`"
																		   :value="number_format(journal_entry_data[index].amount)"
																		   @input="handle_input(index, $event.target.value)"
																	       id="amount"
																	       class="form-control numeric @error('amount') is-invalid @enderror"
																	       required>
																</div>
																@error('amount')
																<span class="invalid-feedback" role="alert">
                                                                            <strong>{{ $message }}</strong>
                                                                        </span>
																@enderror
															</td>
															<td>
																<div class="form-group">
																	<label for="notes"
																	       class="control-label">{{ trans_choice('accounting::lang.note', 2) }}</label>
																	<textarea type="text"
																	          :name="`journal_entry_data[${index}][notes]`"
																	          v-model="journal_entry_data[index].notes"
																	          class="form-control @error('notes') is-invalid @enderror">                                                                                                         </textarea>
																	@error('notes')
																	<span class="invalid-feedback" role="alert">
                                                                                <strong>{{ $message }}</strong>
                                                                            </span>
																	@enderror
																</div>
															</td>
															<td>
																<div class="btn-group">
																	<div v-if="journal_entry_data.length > 1"
																	     class="btn btn-xs btn-danger"
																	     @click="remove_row(index)">
																		<i class="fa fa-times"></i>
																	</div>
																	<div v-if="index == journal_entry_data.length - 1"
																	     class="btn btn-xs btn-primary"
																	     @click="add_row">
																		<i class="fa fa-plus"></i>
																	</div>
																</div>
															</td>
														</tr>
														<tr class="bg-grand-total">
															<td colspan="2">
																{{ trans('sale.total') }}
															</td>
															<td>@{{ number_format(amount_total) }}</td>
															<td colspan="2"></td>
														</tr>
														</tbody>
													</table>
												</div>
											</div>

											{{-- Dynamic table end --}}
										</div>
									</div>

									<div class="card-footer btn-group float-right">
										<a href="{{ url('accounting/journal-entry') }}"
										   class="btn btn-danger confirm">{{ trans_choice('accounting::lang.cancel', 1) }}</a>
										<button type="submit"
										        class="btn btn-primary">{{ trans_choice('accounting::lang.save', 1) }}</button>
									</div>
								</div><!-- .card-preview -->
							</form>
						</section>
					@endslot
				@endcomponent

			</div>
		@endif
	</section>

@stop
@section('javascript')
	<script src="https://unpkg.com/vue-select@3.20.2"></script>
	<script>
		Vue.component('v-select', VueSelect.VueSelect);
		const dateRangeSettingsCreate = {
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
        var app = new Vue({
            el: '#vue-app',
            data: {
                location_id: "{{ old('location_id') }}",
                currency_id: parseInt("{{ old('currency_id') }}"),
                reference: "{{ old('reference') }}",
                date: "{{ old('date', date('Y-m-d')) }}",
                payment_type_id: "{{ old('payment_type_id') }}",
                receipt: "{{ old('receipt') }}",
                notes: "{{ old('notes') }}",
                currencies: {!! json_encode($currencies) !!},
                chart_of_accounts: {!! json_encode($chart_of_accounts) !!},
                journal_entry_data: {!! json_encode(old('journal_entry_data', []), JSON_NUMERIC_CHECK) !!},
				journal_entries_transaction_number: {!! json_encode($journal_entries) !!},
            },

            mounted() {
				console.log('v-select registered:', !!Vue.options.components['v-select']);
				this.add_default_row();
				this.initDatepicker();
				this.initJournalEntrySelect();
            },

            computed: {
                amount_total() {
                    let sum = 0;
                    for (const el of this.journal_entry_data) {
                        const amount = el.amount == '' || isNaN(el.amount) ? 0 : parseInt(el.amount);
                        sum += amount;
                    }
                    return sum;
                },
            },

            methods: {
                add_default_row() {
                    if (this.journal_entry_data.length == 0) {
                        this.add_row();
                    }
                },

                initDatepicker() {
                    // Jika input readonly, tidak perlu inisialisasi daterangepicker
                    if (!$('.datepicker').prop('readonly')) {
                        $('.datepicker').daterangepicker(
                            dateRangeSettingsCreate,
                            (start, end) => {
                                this.date = start.format('YYYY-MM-DD');
                            }
                        );

                        $('.datepicker').on('cancel.daterangepicker', () => {
                            this.date = '';
                        });
                    }
                },

				validateAndFormatDate() {
					if(this.date) {
						// Validate date format
						const dateRegex = /^\d{4}-\d{2}-\d{2}$/;
						if(!dateRegex.test(this.date)) {
							// If format is not YYYY-MM-DD, try to convert it
							const parsedDate = moment(this.date);
							if(parsedDate.isValid()) {
								this.date = parsedDate.format('YYYY-MM-DD');
							} else {
								// If conversion fails, set to today's date
								this.date = moment().format('YYYY-MM-DD');
							}
						}
					} else {
						// If no date, set to today
						this.date = moment().format('YYYY-MM-DD');
					}
				},

				prepareDataBeforeSubmit(e) {
					this.validateAndFormatDate();
					const inputs = document.querySelectorAll('input[name^="journal_entry_data["]'); // Select all input fields related to journal_entry_data

					inputs.forEach(input => {
						// Bersihkan separator koma dari value input
						input.value = input.value.replace(/,/g, '');
					});

					// Submit form setelah data diproses
					this.$nextTick(() => {
						e.target.submit();
					});
				},

				handle_input(index, value) {
					// Hapus semua karakter non-angka
					const raw_value = value.replace(/[^\d]/g, ''); // Hanya angka

					if (!isNaN(raw_value) && raw_value !== '') {
						// Simpan angka mentah (tanpa separator) ke data
						this.$set(this.journal_entry_data, index, {
							...this.journal_entry_data[index],
							amount: parseInt(raw_value),
						});
					} else {
						// Kosongkan jika input tidak valid
						this.$set(this.journal_entry_data, index, {
							...this.journal_entry_data[index],
							amount: '',
						});
					}
				},


                add_row() {
                    this.journal_entry_data.push({
                        debit: '',
                        credit: '',
                        amount: '',
                        notes: '',
                    });
                },

                remove_row(index) {
                    this.journal_entry_data.splice(index, 1);
                },

                number_format(number) {
                    return new Intl.NumberFormat().format(number);
                },

				initJournalEntrySelect() {
					$('#journal_entries_transaction_number').on('change', (e) => {
						const transactionNumber = e.target.value;
						if (transactionNumber) {
							this.fetchJournalEntryDetails(transactionNumber);
						}
					});
				},

				fetchJournalEntryDetails(transactionNumber) {
					if (!transactionNumber) return;

					$.ajax({
						url: `/accounting/journal-entry/get_journal_entry_details/${transactionNumber}`,
						method: 'GET',
						success: (response) => {
							if (response && response.length > 0) {
								const entry = response[0];

								// Update Vue data
								this.location_id = entry.location_id;
								this.business_sites_id = entry.business_sites_id;
								this.business_units_id = entry.business_units_id;
								this.date = entry.date;

								// Pertama update location_id dan trigger change-nya
								$('#location_id').val(entry.location_id).trigger('change');

								// Tunggu proses getSites() selesai dengan setTimeout
								setTimeout(() => {
									$('#business_sites_id').val(entry.business_sites_id).trigger('change');

									// Tunggu proses getUnits() selesai
									setTimeout(() => {
										$('#business_units_id').val(entry.business_units_id).trigger('change');
									}, 500);
								}, 500);

								// Update datepicker
								if (entry.date) {
									$('.datepicker').data('daterangepicker').setStartDate(moment(entry.date));
									$('.datepicker').data('daterangepicker').setEndDate(moment(entry.date));
								}
							}
						},
						error: (error) => {
							console.error('Error fetching journal entry details:', error);
						}
					});
				},
            },
        });
	</script>

<script>
	$(document).on('change', '#location_id', function () {
		getSites(function() {
			// Callback setelah sites diupdate
			if (app.business_sites_id) {
				$('#business_sites_id').val(app.business_sites_id).trigger('change');
			}
		});
	});

	$(document).on('change', '#business_sites_id', function () {
		getUnits(null, function() {
			// Callback setelah units diupdate
			if (app.business_units_id) {
				$('#business_units_id').val(app.business_units_id).trigger('change');
			}
		});
	});

	function getSites(callback) {
		var data = {
			entities_id: $("#location_id").val()
		};

		$.ajax({
			method: 'GET',
			url: '/business-entities/get-entities',
			dataType: 'html',
			data: data,
			success: function (result) {
				$('select#business_sites_id').html(result);
				if (typeof callback === 'function') {
					callback();
				}
			}
		});
	}

	function getUnits(formType = null, callback) {
		var data = {
			sites_id: $("#business_sites_id").val(),
			entities_id: $("#location_id").val(),
		};

		$.ajax({
			method: 'GET',
			url: '/business-units/get-units',
			dataType: 'html',
			data: data,
			success: function (result) {
				$('select#business_units_id').html(result);
				if (typeof callback === 'function') {
					callback();
				}
			}
		});
	}

	$(document).ready(function() {
		// Inisialisasi select2 untuk journal entries
		$('#journal_entries_transaction_number').select2({
			width: '100%'
		}).on('select2:select', function (e) {
			const transactionNumber = e.target.value;
			if (transactionNumber) {
				// Trigger Vue method
				if (window.app) {
					window.app.fetchJournalEntryDetails(transactionNumber);
				}
			}
		});

        $('#location_id, #business_sites_id, #business_units_id, #date_transaction').on('select2:opening', function (e) {
            e.preventDefault();
        });
	});
</script>
@endsection
