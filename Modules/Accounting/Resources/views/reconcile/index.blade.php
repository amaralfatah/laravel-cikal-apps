@extends('accounting::layouts.app')
@section('title')
	{{ trans_choice('accounting::lang.reconcile', 1) }}
@endsection

@section('content')

	<!-- Content Header (Page header) -->
	@component('accounting::components.section_header')
		@slot('title')
			{{ trans_choice('accounting::lang.reconcile', 1) }}
		@endslot
		{{-- @slot('subtitle')
			{{ trans('accounting::lang.reconcile_subtitle') }}
		@endslot --}}
	@endcomponent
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
    <script type='text/javascript'>
        $(document).on('change', '#entity_type', function() {
            getCOA();
        });

        $(document).on('change', '#chart_of_account_id', function() {
            getCoaBalance();
            getSubAccounts($(this).val());
        });

        function getCOA() {
            var data = {
                entity_type: $('#entity_type').val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-coa',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#chart_of_account_id').html(result);
                },
            });
        }

        function getCoaBalance(formType = null) {
            var data = {
                coa_id: $('#opening_balance').val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-balance-coa',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('input#opening_balance').val(result);
                },
            });
        }

        function getSubAccounts(coaId) {
            if(coaId) {
                $.ajax({
                    url: '/business-units/get-sub-coa',
                    type: 'GET',
                    data: {
                        chart_of_account_id: coaId
                    },
                    success: function(response) {
                        if(response.success) {
                            var subAccounts = response.data;
                            var subAccountSelect = $('#chart_of_sub_account_id');

                            subAccountSelect.empty();
                            subAccountSelect.append(`<option value="" disabled selected>
                                {{ trans_choice('accounting::general.sub_account', 1) }}
                            </option>`);

                            subAccounts.forEach(function(item) {
                                subAccountSelect.append(`
                                    <option value="${item.id}">${item.name} (${item.gl_code})</option>
                                `);
                            });

                            subAccountSelect.trigger('change');
                        }
                    },
                    error: function(xhr) {
                        console.error('Error loading sub accounts:', xhr);
                        alert('Error loading sub accounts. Please try again.');
                    }
                });
            }
        }
    </script>
	<script>
        {{--const app = new Vue({--}}
        {{--    el: '#vue-app',--}}
        {{--    data: {--}}
        {{--        ending_balance: "{{ old('ending_balance') }}",--}}
        {{--        ending_date: "{{ old('ending_date') }}",--}}
        {{--        chart_of_accounts: {!! json_encode($chart_of_accounts) !!},--}}
        {{--        chart_of_account_id: parseInt("{{ old('chart_of_account_id') }}"),--}}
        {{--        entity_type: {!! json_encode($chart_of_accounts) !!},--}}
        {{--        location_id: {!! json_encode($business_locations) !!},--}}
        {{--        business_sites_id: {!! json_encode($businessSites) !!},--}}
        {{--        business_units_id: {!! json_encode($businessUnits) !!},--}}
        {{--    },--}}

        {{--    computed: {--}}
        {{--        chart_of_account() {--}}
        {{--            return !isNaN(this.chart_of_account_id) ?--}}
        {{--                this.chart_of_accounts.find(account => account.id == this.chart_of_account_id) : {};--}}
        {{--        },--}}
        {{--    },--}}

        {{--    methods: {--}}
        {{--        formatAmount(event) {--}}
        {{--            let value = event.target.value;--}}

        {{--            // Hapus semua karakter kecuali angka--}}
        {{--            let numericValue = value.replace(/[^\d]/g, '');--}}

        {{--            // Format angka ke format ribuan (pakai titik)--}}
        {{--            let formatted = numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');--}}

        {{--            // Update ending_balance--}}
        {{--            this.ending_balance = formatted;--}}
        {{--        },--}}

        {{--        unformatEndingBalance() {--}}
        {{--            // Hapus format sebelum submit--}}
        {{--            return this.ending_balance.replace(/\./g, '');--}}
        {{--        },--}}
        {{--        storeUndoReconciliation() {--}}
        {{--            const form = document.getElementById('undo_last_reconcile_form');--}}
        {{--            this.ending_balance = this.unformatEndingBalance();--}}
        {{--            swal({--}}
        {{--                title: `Undo last reconcilation for ${this.chart_of_account.name}?`,--}}
        {{--                text: 'This action may not be reversible',--}}
        {{--                icon: 'warning',--}}
        {{--                buttons: true,--}}
        {{--                dangerMode: true,--}}
        {{--            })--}}
        {{--                .then((clickedOk) => {--}}
        {{--                    if (clickedOk) {--}}
        {{--                        form.submit();--}}
        {{--                    }--}}
        {{--                });--}}
        {{--        },--}}
        {{--    },--}}
        {{--});--}}
	</script>
@endsection
