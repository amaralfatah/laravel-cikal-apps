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
                            <a href="/accounting/settings/account_subtypes" class="settings-tab-item active">
                                <label class="settings-tab-title">Parent Accounts</label>
                            </a>
                            <a href="/accounting/settings/detail_types" class="settings-tab-item">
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
                                            <a href="#" class="btn btn-primary" data-toggle="modal"
                                                data-target="#createAccountSubtypeModal" class="btn btn-primary"
                                                onclick="setSelectedAccountTypeOption('{{ $account_type->id }}')">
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
                                                        <th style="width: 35%;">Name</th>
                                                        <th style="width: 30%;">Account Code</th>
                                                        <th>Active</th>
                                                        <th style="width: 36px;">Action</th>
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

    @include('accounting::settings.account_subtypes.create_modal')
@endsection

@section('javascript')
    <script>
        function initDataTable(accountType) {
            $(`#${accountType}-data-table`).DataTable({
                width: '100%',
                processing: true,
                serverSide: true,
                paging: true,
                scrollX: true,
                pageLength: 10,
                order: [
                    [1, 'asc'],
                    [0, 'asc'],
                ],
                ajax: {
                    url: '/accounting/settings/account_subtypes/table',
                    method: 'GET',
                    data: function(data) {
                        data.account_type = accountType;
                        return data;
                    },
                },
                columns: [{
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

        function setSelectedAccountTypeOption(accountType) {
            $('#createAccountSubtypeModal #account_type').val(accountType).trigger('change');
        }

        $(function() {
            @foreach ($account_types as $account_type)
                initDataTable("{{ $account_type->id }}");
            @endforeach

            $('#createAccountSubtypeModal #account_type').select2({
                width: '100%',
                placeholder: 'Account Type',
            });
        });
    </script>
@endsection
