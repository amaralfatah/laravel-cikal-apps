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
                            <a href="/accounting/settings/account_subtypes" class="settings-tab-item">
                                <label class="settings-tab-title">Parent Accounts</label>
                            </a>
                            <a href="/accounting/settings/detail_types" class="settings-tab-item active">
                                <label class="settings-tab-title">Sub Parent Accounts</label>
                            </a>
                        </div>
                    </div>
                    <div class="card-box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card-box">
                                    <div class="card-box-header">
                                        <div style="display: flex; align-items: center; justify-content: space-between;">
                                            <h3 class="card-box-title" style="margin: 0; color: #555555;">
                                                Sub Parent Accounts
                                            </h3>
                                            <a href="#" class="btn btn-primary" data-toggle="modal"
                                                data-target="#createAccountDetailModal" class="btn btn-primary">
                                                <i class="fas fa-plus"></i>
                                                {{ trans_choice('accounting::lang.add', 1) }}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-box-body">
                                        <table id="account-detail-type-data-table"
                                            class="table table-striped table-condensed table-hover data-table"
                                            style="width: 100%">
                                            <thead>
                                                <th>Parent Account</th>
                                                <th style="min-width: 250px;">Name</th>
                                                <th style="min-width: 100px;">Account Code</th>
                                                <th>Active</th>
                                                <th style="width: 36px;">Action</th>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('accounting::settings.detail_types.create_modal')
@endsection

@section('javascript')
    <script>
        function initDataTable() {
            const coa_table = $(`#account-detail-type-data-table`).DataTable({
                width: '100%',
                processing: true,
                serverSide: true,
                paging: true,
                scrollX: true,
                pageLength: 10,
                order: [
                    [2, 'asc'],
                    [1, 'asc'],
                ],
                ajax: {
                    url: '/accounting/settings/detail_types/table',
                    method: 'GET',
                },
                columns: [{
                        data: 'account_subtype',
                        name: 'account_subtype'
                    },
                    {
                        data: 'name',
                        name: 'name',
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
                        className: 'text-center',
                    },
                    {
                        data: 'action',
                        name: 'action',
                        className: 'text-center',
                        sortable: false
                    },
                ],
            });
        }

        $(function() {
            initDataTable();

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

            $('#createAccountDetailModal #account_subtype_id').select2({
                width: '100%',
                placeholder: "Parent Account",
                ajax: {
                    url: "/accounting/settings/account_subtypes/get-account-subtype-options",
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
        });
    </script>
@endsection
