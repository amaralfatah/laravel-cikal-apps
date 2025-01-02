@extends('layouts.app')

@section('title')
    {{ trans_choice('accounting::general.journal', 1) }} {{ trans_choice('accounting::lang.entry', 2) }}
@endsection

@section('content')
    <!-- Content Header (Page header) -->
{{--    @component('accounting::components.section_header')--}}
{{--        @slot('title')--}}
{{--            {{ trans_choice('accounting::general.accounting', 1) }}--}}
{{--        @endslot--}}
{{--        --}}{{-- @slot('subtitle') {{ trans_choice('accounting::general.journal', 1) }} {{ trans_choice('accounting::lang.entry', 2) }} @endslot --}}
{{--    @endcomponent--}}

    @include('accounting::layouts.nav')

    <!-- Main content -->
    <section class="content no-print" id="vue-app" style="margin-top: 24px;">
        @if (auth()->user()->can('product.view') || auth()->user()->can('accounting.journal_entries.index'))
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
                                    @if (empty($only) || in_array('chart_of_account_id', $only))
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {!! Form::label('chart_of_account_id', __('Accounts') . ':') !!}
                                                {!! Form::select('chart_of_account_id', [], null, [
                                                    'class' => 'form-control select2',
                                                    'style' => 'width:100%',
                                                    'data-placeholder' => __('All Accounts'),
                                                ]) !!}
                                            </div>
                                        </div>
                                    @endif
                                    @if (empty($only) || in_array('journal_entry_list_filter_entry_id', $only))
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {!! Form::label('journal_entry_list_filter_entry_id', trans_choice('accounting::lang.entry', 1) . " " . trans_choice('accounting::lang.id', 1) . ':') !!}
                                                <select id="journal_entry_list_filter_entry_id"
                                                name="journal_entry_list_filter_entry_id" class="form-control">
                                                    <!-- Select2 -->
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                    @if (empty($only) || in_array('journal_entry_list_filter_date_range', $only))
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {!! Form::label('journal_entry_list_filter_date_range', __('report.date_range') . ':') !!}
                                                {!! Form::text('journal_entry_list_filter_date_range', null, [
                                                    'placeholder' => __('lang_v1.select_a_date_range'),
                                                    'class' => 'form-control app-daterange-picker',
                                                    'readonly',
                                                ]) !!}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="row">
                                    @if (empty($only) || in_array('entity_type', $only))
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                {!! Form::label('entity_type', __('Entity type') . ':') !!}
                                                {!! Form::select(
                                                    'entity_type',
                                                    [
                                                        '' => __('All Entity type'),
                                                        \App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT,
                                                        \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN,
                                                    ],
                                                    $coa->entity_type ?? null,
                                                    [
                                                        'class' => 'form-control select2',
                                                        'style' => 'width: 100%;',
                                                        'required',
                                                        'data-placeholder' => __('All Entity type'),
                                                        'data-allow-clear' => 'true',
                                                    ],
                                                ) !!}
                                            </div>
                                        </div>
                                    @endif
                                    @if (empty($only) || in_array('journal_entry_list_filter_location_id', $only))
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="journal_entry_list_filter_location_id">{{ __('lang_v1.business_location') }}</label>
                                                <select id="journal_entry_list_filter_location_id"
                                                    name="journal_entry_list_filter_location_id" class="form-control">
                                                    <!-- Select2 -->
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                    @if (empty($only) || in_array('journal_entry_list_filter_site_id', $only))
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="journal_entry_list_filter_site_id">{{ __('lang_v1.business_site') }}</label>
                                                <select id="journal_entry_list_filter_site_id"
                                                    name="journal_entry_list_filter_site_id" class="form-control">
                                                    <!-- Select2 -->
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                    @if (empty($only) || in_array('journal_entry_list_filter_unit_id', $only))
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label
                                                    for="journal_entry_list_filter_unit_id">{{ __('lang_v1.business_unit') }}</label>
                                                <select id="journal_entry_list_filter_unit_id"
                                                    name="journal_entry_list_filter_unit_id" class="form-control">
                                                    <!-- Select2 -->
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card-box-footer">
                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                                    <div class="form-group @if (!count($_GET) > 0) d-none @endif" style="margin-bottom: 0px;">
                                        <a class="btn btn-success" href="{{ Request::url() }}">
                                            <i></i>
                                            {{ trans_choice('accounting::lang.clear', 1) }}
                                            {{ trans_choice('accounting::lang.filter', 2) }}
                                        </a>
                                    </div>
                                    <button id="btn-journal-entry" type="button"
                                        class="btn btn-primary" >{{ trans_choice('accounting::lang.filter', 1) }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 no-print">
                    <div class="card-box">
                        <div class="card-box-header">
                            <div style="display: flex; align-items: center; justify-content: end;">
                                @can('accounting.journal_entries.create')
                                    <a href="{{ url('accounting/journal-entry/create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> {{ trans_choice('accounting::lang.add', 1) }}
                                    </a>
                                @endcan
                            </div>
                        </div>
                        <div class="card-box-body" style="padding-top: 0;">
                            <table id="data-table" class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>
                                            {{ trans_choice('accounting::lang.entry', 1) }}
                                            {{ trans_choice('accounting::lang.id', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('business.business_entities', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('business.business_locations', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('business.business_units', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.transaction', 1) }}
                                            {{ trans_choice('accounting::lang.date', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.transaction', 1) }}#
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.type', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.account', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.account_subtype', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.account_detail_type', 1) }}
                                        </th>
                                        <th style="text-align: right">
                                            {{ trans_choice('accounting::general.debit', 1) }}
                                        </th>
                                        <th style="text-align: right">
                                            {{ trans_choice('accounting::general.credit', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.created_by', 1) }}
                                        </th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>
    <!-- ! Main Content -->
@endsection

@section('javascript')
    <script>
        function initFilterEntitySelect2() {
            $('#journal_entry_list_filter_location_id').select2({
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
            const entityId = $('#journal_entry_list_filter_location_id').val();

            $('#journal_entry_list_filter_site_id').select2({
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
            const entityId = $('#journal_entry_list_filter_location_id').val();
            const siteId = $('#journal_entry_list_filter_site_id').val();

            $('#journal_entry_list_filter_unit_id').select2({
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

        function initFilterentryIDSelect2() {
            $('#journal_entry_list_filter_entry_id').select2({
                width: '100%',
                placeholder: "All Entry ID",
                allowClear: true,
                ajax: {
                    url: "/accounting/journal-entry/get-journal-entryid-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        let start, end;
                        const dateRangeElement = $('#journal_entry_list_filter_date_range');

                        // Cek apakah ada nilai di #journal_entry_list_filter_date_range
                        if (dateRangeElement.val()) {
                            start = dateRangeElement.data('daterangepicker').startDate.format('YYYY-MM-DD');
                            end = dateRangeElement.data('daterangepicker').endDate.format('YYYY-MM-DD');
                        }

                        // Kirim parameter sesuai dengan kondisi
                        const requestData = {
                            search: params.term,
                            page: params.page,
                            size: 15
                        };

                       // Ambil nilai entityId, siteId, dan unitId
                        const entityId = $('#journal_entry_list_filter_location_id').val();
                        const siteId = $('#journal_entry_list_filter_site_id').val();
                        const unitId = $('#journal_entry_list_filter_unit_id').val();

                        if (start && end) {
                            requestData.start = start;
                            requestData.end = end;
                        }
                        if (entityId) {
                            requestData.entityId = entityId;
                        }
                        if (siteId) {
                            requestData.siteId = siteId;
                        }
                        if (unitId) {
                            requestData.unitId = unitId;
                        }
                        return requestData;
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
                            return {
                                id: item.transaction_number,
                                text: item.transaction_number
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

        function initChartOfAccountSelect2() {
            const entityType = $('#entity_type').val() || '';

            $('#chart_of_account_id').select2({
                width: '100%',
                placeholder: "All Accounts",
                allowClear: true,
                ajax: {
                    url: "/accounting/journal-entry/get-chart-of-account-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            size: 15,
                            entity_type: entityType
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

        function getSites() {
            let data = {
                entities_id: $("#journal_entry_list_filter_location_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#journal_entry_list_filter_site_id').html(result);
                }
            });
        }

        function getUnits(formType = null) {
            let data = {
                sites_id: $("#journal_entry_list_filter_site_id").val(),
                entities_id: $("#journal_entry_list_filter_location_id").val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#journal_entry_list_filter_unit_id').html(result);
                }
            });
        }

        function initDateRangePicker() {
            $('#journal_entry_list_filter_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function(start, end) {
                    $('#journal_entry_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' +
                        end.format(moment_date_format));
                }
            );
        }

        $(document).ready(function() {
            initChartOfAccountSelect2();
            initDateRangePicker();
            initFilterEntitySelect2();
            initFilterSiteSelect2();
            initFilterUnitSelect2();
            initFilterentryIDSelect2();

            const journal_table = $('#data-table').DataTable({
                width: '100%',
                processing: true,
                serverSide: true,
                pageLength: 10,
                scrollX: true,
                autoWidth: true,
                ajax: {
                    url: '/accounting/journal-entry',
                    method: 'GET',
                    data: function(d) {
                        if ($('#journal_entry_list_filter_date_range').val()) {
                            let start = $('#journal_entry_list_filter_date_range').data(
                                'daterangepicker').startDate.format('YYYY-MM-DD');
                            let end = $('#journal_entry_list_filter_date_range').data('daterangepicker')
                                .endDate.format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }

                        d.entity_type = $('#entity_type').val();
                        // d.business_sites_id = $('#journal_entry_list_filter_site_id').val();
                        if ($('#journal_entry_list_filter_site_id').val()) {
                            d.business_sites_id = $('#journal_entry_list_filter_site_id').val();
                        }
                        // d.location_id = $('#journal_entry_list_filter_location_id').val();
                        if ($("#journal_entry_list_filter_location_id").val()) {
                            d.location_id = $('#journal_entry_list_filter_location_id').val();
                        }
                        // d.business_units_id = $('#journal_entry_list_filter_unit_id').val();
                        if ($("#journal_entry_list_filter_unit_id").val()) {
                            d.business_units_id = $('#journal_entry_list_filter_unit_id').val();
                        }
                        if ($('#journal_entry_list_filter_entry_id').val()) {
                            d.entry_id = $('#journal_entry_list_filter_entry_id').val();
                        }
                        d.chart_of_account_id = $('#chart_of_account_id').val();

                        if ($('#journal_entry_list_filter_source').length) {
                            d.source = $('#journal_entry_list_filter_source').val();
                        }

                        d = __datatable_ajax_callback(d);
                    },
                },
                columns: [{
                        data: 'entry',
                        name: 'entry'
                    },
                    {
                        data: 'business_location',
                        name: 'business_location'
                    },
                    {
                        data: 'entities_name',
                        name: 'entities_name'
                    },
                    {
                        data: 'units_name',
                        name: 'units_name'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'transaction_number',
                        name: 'transaction_number'
                    },
                    {
                        data: 'accounts',
                        name: 'accounts'
                    },
                    {
                        data: 'account_name',
                        name: 'account_name'
                    },
                    {
                        data: 'account_subtype',
                        name: 'account_subtype'
                    },
                    {
                        data: 'account_detail_type',
                        name: 'account_detail_type'
                    },
                    {
                        data: 'debit',
                        name: 'debit'
                    },
                    {
                        data: 'credit',
                        name: 'credit'
                    },
                    {
                        data: 'created_by',
                        name: 'created_by'
                    },
                ],
                createdRow: function(row) {
                    $('td', row).eq(11).attr('style', 'text-align: right;');
                    $('td', row).eq(12).attr('style', 'text-align: right;');
                }
            });

            $('#entity_type').on('change', function() {
                $('#chart_of_account_id').val('').trigger('change');
                initChartOfAccountSelect2();
            });

            $(document).on('change', '#journal_entry_list_filter_location_id', function() {
                getSites();
            });

            $(document).on('change', '#journal_entry_list_filter_site_id', function() {
                getUnits();
                getUnits('_checkbox');
            });

            $(document).on('click', '#btn-journal-entry', function() {
                journal_table.ajax.reload();
            });

            $('#journal_entry_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
                $('#journal_entry_list_filter_date_range').val('');
                journal_table.ajax.reload();
            });
        });
    </script>
@endsection
