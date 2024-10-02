@extends('accounting::layouts.app')

@section('title')
    {{ trans_choice('accounting::lang.setting', 2) }}
@endsection

@section('css')
    <style>
        .settings-tab-container {
            display: flex;
            align-items: end;
            width: 100%;
            overflow-x: auto;
        }

        .settings-tab-item {
            flex: 1;
            min-width: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            min-height: 72px;
            position: relative;
        }

        .settings-tab-item:hover::after,
        .settings-tab-item.active::after {
            content: '';
            width: 100%;
            position: absolute;
            bottom: 0;
            border-bottom: 3px solid var(--cikal-orange);
        }

        .settings-tab-title {
            font-size: 16px;
            font-weight: normal;
            color: #555555;
            cursor: pointer;
        }

        .settings-tab-item:hover .settings-tab-title,
        .settings-tab-item.active .settings-tab-title {
            font-weight: 500;
            color: var(--cikal-orange);
        }
    </style>
@endsection

@section('content')
    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ trans_choice('accounting::general.accounting', 1) }} {{ trans_choice('accounting::lang.settings', 1) }}
        @endslot
    @endcomponent
    <!-- ! Content Header (Page header) -->

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    <!-- Main content -->
    <section class="content no-print">
        <div class="row">
            <div class="col-md-12">
                <div class="card-box">
                    <div class="card-box-header" style="padding-top: 8px; padding-bottom: 0;">
                        <div class="settings-tab-container">
                            <a href="/accounting/settings" class="settings-tab-item">
                                <label class="settings-tab-title">Accounting Settings / Map Transactions</label>
                            </a>
                            <a href="/accounting/settings/parent_accounts" class="settings-tab-item active">
                                <label class="settings-tab-title">Parent Accounts</label>
                            </a>
                            <a href="/accounting/settings/sub_parent_accounts" class="settings-tab-item">
                                <label class="settings-tab-title">Sub Parent Accounts</label>
                            </a>
                        </div>
                    </div>
                    <div class="card-box-body">
                        <div class="row">
                            @foreach ($account_types as $account_type)
                                <div class="col-md-12" style="margin-bottom: 24px;">
                                    <div id="{{ $account_type->id }}" class="card-box">
                                        <div class="card-box-header"
                                            style="display: flex; align-items: center; justify-content: space-between;">
                                            <div style="flex: 1" class="cursor-pointer" data-toggle="collapse"
                                                data-parent="{{ '#' . $account_type->id }}"
                                                href="{{ '#' . $account_type->id . '-collapse-filter' }}">
                                                <h3 class="card-box-title" style="margin: 0; color: #555555;">
                                                    {{ $account_type->name }}</h3>
                                            </div>
                                            <a href="/accounting/chart_of_account/create?account_type={{ $account_type->id }}"
                                                class="btn btn-primary">
                                                <i class="fas fa-plus"></i>
                                                {{ trans_choice('accounting::lang.add', 1) }}
                                            </a>
                                        </div>
                                        <div id="{{ $account_type->id . '-collapse-filter' }}"
                                            class="panel-collapse active collapse in" aria-expanded="true">
                                            <div class="card-box-body">
                                                <table id="{{ $account_type->id . '-data-table' }}"
                                                    class="table table-striped table-condensed table-hover data-table"
                                                    style="width: 100%">
                                                    <thead>
                                                        <th>Action</th>
                                                        <th>Group</th>
                                                        <th>Account Type</th>
                                                        <th style="min-width: 300px;">Name</th>
                                                        <th>Accounting Code</th>
                                                        <th>GL Code</th>
                                                        <th>Manual Entries Allowed</th>
                                                        <th>Active</th>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Page Modals -->
    <div class="modal fade coa_edit_modal" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true"data-backdrop="static" data-keyboard="false">
    </div>

    <div class="modal fade coa_delete_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    <!-- ! Page Modals -->
@endsection

@section('javascript')
    <script>
        function initDataTable(accountType) {
            const coa_table = $(`#${accountType}-data-table`).DataTable({
                width: '100%',
                processing: true,
                serverSide: true,
                paging: true,
                scrollX: true,
                pageLength: 10,
                order: [
                    [3, 'asc']
                ],
                ajax: {
                    url: '/accounting/settings/parent_accounts/table',
                    method: 'GET',
                    data: function(data) {
                        data.account_type = accountType;
                        return data;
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
                        name: 'account_type'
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
                        data: 'accounting_code',
                        name: 'accounting_code',
                        defaultContent: '-'
                    },
                    {
                        data: 'allow_manual',
                        name: 'allow_manual',
                        className: 'text-center',
                    },
                    {
                        data: 'active',
                        name: 'active',
                        className: 'text-center',
                    },
                ],
            });
        }

        $(function() {
            @foreach ($account_types as $account_type)
                initDataTable("{{ $account_type->id }}");
            @endforeach

            $('table.data-table').on('click', '.edit-btn', function(e) {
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
                                    window.location.reload();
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
        });
    </script>
@endsection
