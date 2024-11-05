@extends('accounting::layouts.app')

@section('title')
    {{ trans_choice('accounting::general.chart_of_account', 2) }}
@endsection

@section('content')
    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ trans_choice('accounting::general.accounting', 1) }}
        @endslot
        {{-- @slot('subtitle') @lang('accounting::lang.view_charts_of_accounts') @endslot --}}
    @endcomponent
    <!-- ! Content Header (Page header) -->

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    <!-- Page Content -->
    <section class="content">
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
                        <div class="card-box-body" style="padding-top: 0;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="group">{{ trans_choice('accounting::lang.group', 1) }}:</label>
                                        <select name="group" id="group" class="form-control select2"
                                            style="width: 100%;"
                                            data-placeholder="All {{ trans_choice('accounting::lang.group', 1) }}"
                                            data-allow-clear="true">
                                            <option value="">
                                                All {{ trans_choice('accounting::lang.group', 1) }}
                                            </option>
                                            <option value="{{ \App\Enums\COAEnum::GROUP_PL }}">
                                                {{ \App\Enums\COAEnum::GROUP_PL }}
                                            </option>
                                            <option value="{{ \App\Enums\COAEnum::GROUP_NERACA }}">
                                                {{ \App\Enums\COAEnum::GROUP_NERACA }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            for="account_type">{{ trans_choice('accounting::lang.account_type', 1) }}:</label>
                                        <select name="account_type" id="account_type" class="form-control select2"
                                            data-placeholder="All {{ trans_choice('accounting::lang.account_type', 1) }}"
                                            data-allow-clear="true" style="width: 100%;">
                                            <option value="">
                                                All {{ trans_choice('accounting::lang.account_type', 1) }}
                                            </option>
                                            @foreach ($account_types as $account_type)
                                                <option value="{{ $account_type->id }}">{{ $account_type->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @if (!empty($sources))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::mylabel('', __('lang_v1.sources') . ':') !!}
                                            {!! Form::select('', $sources, null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('lang_v1.sources'),
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="business_entities_id">
                                            {{ trans_choice('accounting::general.business_entities', 1) }}:
                                        </label>
                                        <select name="business_entities_id" id="business_entities_id"
                                            class="form-control select2" style="width: 100%;">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="business_sites_id">
                                            {{ trans_choice('accounting::general.business_sites', 1) }}:
                                        </label>
                                        <select name="business_sites_id" id="business_sites_id" class="form-control select2"
                                            style="width: 100%;">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="department_id">
                                            {{ trans_choice('Departments', 1) }}:
                                        </label>
                                        <select name="department_id" id="department_id" class="form-control select2"
                                            style="width: 100%;">
                                            <option value="">
                                                {{ trans_choice('Departments', 1) }}
                                            </option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if (auth()->user()->can('product.view') || auth()->user()->can('accounting.chart_of_accounts.index'))
                <div class="col-md-12 no-print">
                    <div class="card-box">
                        <div class="card-box-header">
                            <div style="display: flex; align-items: center; justify-content: end;">
                                @can('accounting.chart_of_accounts.create')
                                    <a href="{{ url('accounting/chart_of_account/create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> {{ trans_choice('accounting::lang.add', 1) }}
                                    </a>
                                @endcan
                            </div>
                        </div>
                        <div class="card-box-body" style="padding-top: 0;">
                            <table id="data-table" class="table table-striped table-condensed table-hover">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Group</th>
                                        <th>Account Type</th>
                                        <th>Name</th>
                                        <th>Parent Account</th>
                                        <th>Sub Parent Account</th>
                                        <th>GL Code</th>
                                        <th>Accounting Code</th>
                                        <th>Active</th>
                                        <th>Manual Entries Allowed</th>
                                        <th>Currency</th>
                                        <th>Depreciation Period</th>
                                        <th>Opening Balance</th>
                                        <th>Current Balance</th>
                                        <th>Entities</th>
                                        <th>Sites</th>
                                        <th>Departments</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
    <!-- ! Page Content -->

    <!-- Page Modals -->
    <div class="modal fade coa_edit_modal" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true"data-backdrop="static" data-keyboard="false">
    </div>

    <div class="modal fade coa_delete_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    <!-- ! Page Modals -->
@stop

@section('css')
    <style>
        .dropdown-menu {
            margin: 0 !important;
        }
    </style>
@endsection

@section('javascript')
    <script>
        function getAllInput() {
            var values = {};

            $('.form-control').each(function() {
                values[this.name] = this.value;
            });

            return values;
        }

        function initFilterEntitySelect2() {
            $('#business_entities_id').select2({
                width: '100%',
                placeholder: "{{ trans_choice('accounting::general.business_entities', 1) }}",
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
            const entityId = $('#business_entities_id').val();

            $('#business_sites_id').select2({
                width: '100%',
                placeholder: "{{ trans_choice('accounting::general.business_sites', 1) }}",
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

        $(document).ready(function() {
            initFilterEntitySelect2();
            initFilterSiteSelect2();

            const coa_table = $('#data-table').DataTable({
                processing: true,
                serverSide: true,
                paging: true,
                scrollX: true,
                buttons: [{
                    text: 'CSV',
                    action: function(e, dt, node, config) {
                        window.open('/accounting/chart_of_account/export?type=csv', '_blank');
                    }
                }, {
                    text: 'Excel',
                    action: function(e, dt, node, config) {
                        window.open('/accounting/chart_of_account/export?type=excel', '_blank');
                    }
                }, {
                    text: 'Excel 2007',
                    action: function(e, dt, node, config) {
                        window.open('/accounting/chart_of_account/export?type=excel_2007',
                            '_blank');
                    }
                }, ],
                order: [
                    [2, 'asc']
                ],
                ajax: {
                    url: '/accounting/chart_of_account/search-coa',
                    method: 'GET',
                    data: function(d) {
                        let input = getAllInput()
                        input.input_search = d.search.value
                        d.search.value = ''
                        return Object.assign({}, d, input);
                    },
                },
                columns: [{
                        data: 'action',
                        name: 'action'
                    },
                    {
                        data: 'group',
                        name: 'group'
                    },
                    {
                        data: 'account_type',
                        name: 'account_type',
                        defaultContent: '-'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'account_subtype',
                        name: 'account_subtype',
                        defaultContent: '-'
                    },
                    {
                        data: 'account_detail_type',
                        name: 'account_detail_type',
                        defaultContent: '-'
                    },
                    {
                        data: 'gl_code',
                        name: 'gl_code',
                        defaultContent: '-'
                    },
                    {
                        data: 'accounting_code',
                        name: 'accounting_code',
                        defaultContent: '-'
                    },
                    {
                        data: 'active',
                        name: 'active',
                        defaultContent: '-',
                        className: "text-center",
                    },
                    {
                        data: 'allow_manual',
                        name: 'allow_manual',
                        defaultContent: '-',
                        className: "text-center",
                    },
                    {
                        data: 'currency_code',
                        name: 'currency_code',
                        defaultContent: '-'
                    },
                    {
                        data: 'depreciation_period',
                        name: 'depreciation_period',
                        defaultContent: '-'
                    },
                    {
                        data: 'opening_balance',
                        name: 'opening_balance',
                        defaultContent: '-'
                    },
                    {
                        data: 'current_balance',
                        name: 'current_balance',
                        defaultContent: '-'
                    },
                    {
                        data: 'business_locations',
                        name: 'business_locations',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'business_sites',
                        name: 'business_sites',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'departments',
                        name: 'departments',
                        searchable: false,
                        orderable: false
                    },
                ],
            });

            $(document).on('change', '#entity_type', function() {
                coa_table.ajax.reload();
            });

            $(document).on('change', '#coa_list_filter_unit_id,#business_units_id', function() {
                coa_table.ajax.reload();
            });

            $(document).on('click', '.destroy', function() {
                swal({
                    title: `Delete this chart of account`,
                    text: 'Are you sure?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        var url = $(this).data('href');
                        $.ajax({
                            url: url,
                            method: 'POST',
                            dataType: 'json',
                            success: function(result) {
                                // $('.coa_delete_modal').html(result).modal('show');
                                if (result.success) {
                                    window.location.href =
                                        "{{ route('accounting.chart_of_account.index') }}";
                                } else {
                                    swal({
                                        title: 'deleted failed',
                                        text: result.msg,
                                        icon: 'warning',
                                        dangerMode: true,
                                    });
                                }
                            }
                        });
                    }
                });
            });

            $("#accordion").on('change', '#group', function() {
                coa_table.ajax.reload();
            });

            $("#accordion").on('change', '#account_type', function() {
                coa_table.ajax.reload();
            });

            $("#accordion").on('change', '#department_id', function() {
                coa_table.ajax.reload();
            });

            $('#data-table tbody').on('click', '.edit-btn ', function(e) {
                e.preventDefault();
                const coaId = $(this).data('id');
                $.ajax({
                    url: `/accounting/chart_of_account/edit-coa/${coaId}`,
                    method: 'GET',
                    dataType: 'json',
                    success: function(result) {
                        if (result.success) {
                            $('.coa_edit_modal').html(result.view).modal('show');
                        } else {
                            swal({
                                title: 'edited failed',
                                text: result.msg,
                                icon: 'warning',
                                dangerMode: true,
                            });
                        }
                    }
                });
            });

            $('#data-table tbody').on('click', '#delete-btn ', function(e) {
                alert('delete');
            });

            $('#business_entities_id').on('change', function() {
                $('#business_sites_id').val(null).trigger('change');
                $('#business_sites_id').empty();
                initFilterSiteSelect2();
            });

            $('#business_sites_id').on('change', function() {
                coa_table.ajax.reload();
            });
        });
    </script>
@endsection
