@extends('layouts.app')

@section('title', 'Transfers')

@section('content')
    <!-- Content Header (Page header) -->
{{--    @component('accounting::components.section_header')--}}
{{--        @slot('title')--}}
{{--            {{ trans_choice('accounting::general.accounting', 1) }}--}}
{{--        @endslot--}}
{{--    @endcomponent--}}
    <!-- ! Content Header (Page header) -->

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    @if (auth()->user()->can('account.access') || auth()->user()->can('accounting.transfers.index'))
        <section class="content no-print" style="margin-top: 24px;">
            <div class="row">
                <div class="col-md-12" style="margin-bottom: 24px;">
                    <div id="accordion" class="card-box">
                        <div class="card-box-header cursor-pointer" data-toggle="collapse" data-parent="#accordion"
                            href="#collapseFilter">
                            <h3 class="card-box-title" style="margin: 0;">
                                {{ __('report.filters') }}
                            </h3>
                        </div>
                        <div id="collapseFilter" class="panel-collapse active collapse in" aria-expanded="true">
                            <div class="card-box-body" style="padding-top: 0; padding-bottom: 0;">
                                <div class="row">
                                    @if (empty($only) || in_array('transfer_list_filter_location_id', $only))
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="transfer_list_filter_location_id">{{ __('lang_v1.business_location') }}</label>
                                                <select id="transfer_list_filter_location_id"
                                                    name="transfer_list_filter_location_id" class="form-control">
                                                    <!-- Select2 -->
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                    @if (empty($only) || in_array('transfer_list_filter_site_id', $only))
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="transfer_list_filter_site_id">{{ __('lang_v1.business_site') }}</label>
                                                <select id="transfer_list_filter_site_id"
                                                    name="transfer_list_filter_site_id" class="form-control">
                                                    <!-- Select2 -->
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                    @if (empty($only) || in_array('transfer_list_filter_unit_id', $only))
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="transfer_list_filter_unit_id">{{ __('lang_v1.business_unit') }}</label>
                                                <select id="transfer_list_filter_unit_id"
                                                    name="transfer_list_filter_unit_id" class="form-control">
                                                    <!-- Select2 -->
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                    @if (empty($only) || in_array('transfer_list_filter_date_range', $only))
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                {!! Form::label('transfer_list_filter_date_range', __('report.date_range') . ':') !!}
                                                {!! Form::text('transfer_list_filter_date_range', null, [
                                                    'placeholder' => __('lang_v1.select_a_date_range'),
                                                    'class' => 'form-control app-daterange-picker',
                                                    'readonly',
                                                ]) !!}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card-box-footer">
                                <div style="display: flex; align-items: center; justify-content: end;">
                                    <button id="btn-transfer" type="button"
                                        class="btn btn-primary">{{ trans_choice('accounting::lang.filter', 1) }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card-box">
                        <div class="nav-tabs-custom">
                            <ul class="nav nav-tabs">
                                <li class="nav-tab-item active">
                                    <a href="#transfers" data-toggle="tab" class="nav-tab-link">
                                        <i class="fa fa-book"></i><strong>Transfer</strong>
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content" style="padding: 0; margin: 0;">
                                <div class="tab-pane active" id="transfers">
                                    <div class="card-box-body" style="padding-top: 0;">
                                        <div style="display: flex; align-items: center; justify-content: end;">
                                            @can('accounting.transfers.create')
                                                <button data-href="{{ url('accounting/transfers/create') }}"
                                                    class="btn btn-primary btn-modal pull-right"
                                                    data-container=".account_model">
                                                    <i class="fa fa-plus"></i> @lang('messages.add')</button>
                                            @endcan
                                        </div>
                                    </div>
                                    <div class="card-box-body">
                                        <table class="table table-bordered table-striped" id="transfers_table">
                                            <thead>
                                                <tr>
{{--                                                    <th>ID</th>--}}
                                                    <th>Journal Entry</th>
                                                    <th>Transfer from</th>
                                                    <th></th>
                                                    <th>Transfer To</th>
                                                    <th>Transfer By</th>
                                                    <th>Amount</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <div class="modal fade account_model" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

    <div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel" id="account_type_modal">
    </div>
    <!-- /.content -->
@endsection

@section('javascript')
    <script>
        function initFilterEntitySelect2() {
            $('#transfer_list_filter_location_id').select2({
                width: '100%',
                placeholder: "All Entities",
                allowClear: true,
                ajax: {
                    url: "/accounting/business-entity-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            size: 15,
                        };
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
                            return {
                                id: item.id,
                                text: item.label
                            };
                        });

                        return {
                            results: results,
                            pagination: {
                                more: (res.data.current_page < res.data.last_page)
                            }
                        };
                    }
                }
            });
        }

        function initFilterSiteSelect2() {
            const entityId = $('#transfer_list_filter_location_id').val();

            $('#transfer_list_filter_site_id').select2({
                width: '100%',
                placeholder: "All Sites",
                allowClear: true,
                ajax: {
                    url: "/accounting/business-site-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            size: 15,
                            business_location_id: entityId
                        };
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
                            return {
                                id: item.id,
                                text: item.label
                            };
                        });

                        return {
                            results: results,
                            pagination: {
                                more: (res.data.current_page < res.data.last_page)
                            }
                        };
                    }
                }
            });
        }

        function initFilterUnitSelect2() {
            const entityId = $('#transfer_list_filter_location_id').val();
            const siteId = $('#transfer_list_filter_site_id').val();

            $('#transfer_list_filter_unit_id').select2({
                width: '100%',
                placeholder: "All Units",
                allowClear: true,
                ajax: {
                    url: "/accounting/business-unit-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            size: 15,
                            business_location_id: entityId,
                            business_site_id: siteId
                        };
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
                            return {
                                id: item.id,
                                text: item.label
                            };
                        });

                        return {
                            results: results,
                            pagination: {
                                more: (res.data.current_page < res.data.last_page)
                            }
                        };
                    }
                }
            });
        }

        $(document).ready(function() {
            initFilterEntitySelect2();
            initFilterSiteSelect2();
            initFilterUnitSelect2();

            $('#transfer_list_filter_date_range').daterangepicker(dateRangeSettingsMonthly);

            $('#transfer_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#transfer_list_filter_date_range').val('');
            });

            const transfers_table = $('#transfers_table').DataTable({
                width: '100%',
                processing: true,
                serverSide: true,
                autoWidth: true,
                scrollX: true,
                ajax: {
                    url: '/accounting/transfers',
                    data: function(d) {
                        if ($('#transfer_list_filter_date_range').val()) {
                            let start = $('#transfer_list_filter_date_range').data('daterangepicker')
                                .startDate.format('YYYY-MM-DD');
                            let end = $('#transfer_list_filter_date_range').data('daterangepicker')
                                .endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }

                        d.is_direct_sale = 1;
                        d.business_sites_id = $('#transfer_list_filter_site_id').val();
                        d.location_id = $('#transfer_list_filter_location_id').val();
                        d.business_units_id = $('#transfer_list_filter_unit_id').val();
                        d = __datatable_ajax_callback(d);
                    },
                },
                columns: [
                    // {
                    //     data: 'id',
                    //     name: 'id',
                    // },
                    {
                        data: 'journal_entry',
                        name: 'journal_entry',
                    },
                    {
                        data: 'transfer_from',
                        name: 'transfer_from',
                    },
                    {
                        data: 'arrow_right',
                        name: 'arrow_right',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'transfer_to',
                        name: 'transfer_to',
                    },
                    {
                        data: 'transfer_by',
                        name: 'transfer_by',
                    },
                    {
                        data: 'amount',
                        name: 'amount',
                        render: function(data, type, row) {
                            // Format angka ke rupiah tanpa "Rp"
                            if (type === 'display' || type === 'filter') {
                                return data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                            }
                            return data;
                        },
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                    },
                ],
            });

            $('#transfer_list_filter_location_id').on('change', function() {
                $('#transfer_list_filter_site_id').val(null).trigger('change');
                initFilterSiteSelect2();
            });

            $('#transfer_list_filter_site_id').on('change', function() {
                $('#transfer_list_filter_unit_id').val(null).trigger('change');
                initFilterUnitSelect2();
            });

            $(document).on('click', '#btn-transfer', function() {
                transfers_table.ajax.reload();
            });

            function getSites() {
                let data = {
                    entities_id: $("#transfer_list_filter_location_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#transfer_list_filter_site_id').html(result);
                    }
                });
            }

            function getUnits(formType = null) {
                let data = {
                    sites_id: $("#transfer_list_filter_site_id").val(),
                    entities_id: $("#transfer_list_filter_location_id").val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#transfer_list_filter_unit_id').html(result);
                    }
                });
            }

            $(document).on('submit', 'form#fund_transfer_form', function(e) {
                e.preventDefault();
                let form = $(this)[0];
                let formData = new FormData(form);

                // Bersihkan amount (hapus Rp dan titik)
                let rawAmount = formData.get('amount').replace(/[^0-9]/g, ''); // Hapus non-angka
                formData.set('amount', rawAmount); // Set ulang value amount di FormData
                $.ajax({
                    method: 'post',
                    url: $(this).attr('action'),
                    dataType: 'json',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(result) {
                        if (result.success == true) {
                            $('div.account_model').modal('hide');
                            toastr.success(result.msg);
                            transfers_table.ajax.reload();
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                });
            });
        });
    </script>
@endsection
