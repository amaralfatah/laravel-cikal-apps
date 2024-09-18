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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::mylabel('group', __('Group') . ':') !!}
                                        {!! Form::select(
                                            'group',
                                            [
                                                \App\Enums\COAEnum::GROUP_PL => \App\Enums\COAEnum::GROUP_PL,
                                                \App\Enums\COAEnum::GROUP_NERACA => \App\Enums\COAEnum::GROUP_NERACA,
                                            ],
                                            null,
                                            ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Group')],
                                        ) !!}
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
                                        <th>{{ trans_choice('accounting::lang.action', 1) }}</th>
                                        <th>{{ trans_choice('group', 1) }}</th>
                                        <th style='width: 30% !important;'>
                                            {{ trans_choice('accounting::lang.name', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::general.gl_code', 2) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('depreciation period', 2) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting code', 2) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.account', 1) }}
                                            {{ trans_choice('accounting::lang.type', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::general.account_subtype', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.account', 1) }}
                                            {{ trans_choice('accounting::general.detail_type', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.active', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::general.manual_entries_allowed', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('accounting::lang.currency', 1) }}
                                        </th>
                                        <th>
                                            {{ trans_choice('account.opening_balance', 1) }}
                                        </th>
                                        <th>
                                            {{ trans('accounting::lang.current') }}
                                            {{ trans_choice('accounting::lang.balance', 1) }}
                                        </th>
                                        <th>Action</th>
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
        function getSites() {
            var data = {
                entities_id: $("#coa_list_filter_location_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#coa_list_filter_site_id').html(result);
                }
            });

            coa_table.ajax.reload();
        }

        function getUnits(formType = null) {
            var data = {
                sites_id: $("#coa_list_filter_site_id").val(),
                entities_id: $("#coa_list_filter_location_id").val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#coa_list_filter_unit_id').html(result);
                }
            });

            coa_table.ajax.reload();
        }

        function getAllInput() {
            var values = {};

            $('.form-control').each(function() {
                values[this.name] = this.value;
            });

            return values;
        }

        $(document).ready(function() {
            const coa_table = $('#data-table').DataTable({
                processing: true,
                serverSide: true,
                paging: true,
                scrollX: true,
                autoWidth: false,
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
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'gl_code',
                        name: 'gl_code',
                        defaultContent: '-'
                    },
                    {
                        data: 'depreciation_period',
                        name: 'depreciation_period',
                        defaultContent: '-'
                    },
                    {
                        data: 'accounting_code',
                        name: 'accounting_code',
                        defaultContent: '-'
                    },
                    {
                        data: 'account_type',
                        name: 'account_type',
                        defaultContent: '-'
                    },
                    {
                        data: 'subtype_account_name',
                        name: 'subtype_account_name',
                        defaultContent: '-'
                    },
                    {
                        data: 'account_detail_name',
                        name: 'account_detail_name',
                        defaultContent: '-'
                    },
                    {
                        data: 'active',
                        name: 'active',
                        defaultContent: '-'
                    },
                    {
                        data: 'manual',
                        name: 'manual',
                        defaultContent: '-'
                    },
                    {
                        data: 'currency_code',
                        name: 'currency_code',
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
                        "data": null,
                        "orderable": false,
                        "render": function(data, type, rowData, meta) {
                            if (type === 'display') {
                                @can('accounting.chart_of_accounts.edit')
                                    return `<button class="btn btn-sm btn-primary edit-btn" style="width:90%" data-id="${rowData.coa_id}" >Edit</button>`;
                                @endcan
                                return '<span></span>'
                            }
                            return data;
                        }
                    }
                ],
            });

            $(document).on('change', '#entity_type', function() {
                coa_table.ajax.reload();
            });

            $(document).on('change', '#business_entities_id', function() {
                getSites();
            });

            $(document).on('change', '#business_sites_id', function() {
                getUnits();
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
        });
    </script>
@endsection
