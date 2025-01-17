@extends('layouts.app')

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

        .mapping-item {
            padding: 1rem 0;
        }

        .mapping-item .mapping-item-title {
            margin: 0;
            margin-bottom: 0.75rem;
            font-weight: 600;
        }

        .transaction-title-column {
            font-size: 1.3rem;
        }

        .collapse {
            display: none;
        }

        .collapse.show {
            display: block;
        }

        .collapsing {
            position: relative;
            height: 0;
            overflow: hidden;
            transition: height 0.35s ease;
        }
        .accordion-header-btn {
            font-size: 20px;
            font-weight: bold;
            padding: 0;
            text-decoration: none !important;
            width: 100%;
            text-align: left;
        }

        .accordion-header-btn:hover, 
        .accordion-header-btn:focus {
            text-decoration: none !important;
            box-shadow: none;
        }

        .card-header {
            background-color: #ffffff;
            padding: 15px 20px;
        }
        .btn-accordion {
            background-color: #ffffff;
            border-width: 1px;
            border-color: #fea431;
            border-radius: 8px;
            padding: 9px 19px;
            width: 100%;
            text-align: left;
            transition: all 0.3s ease;
        }

        .btn-accordion:hover {
            background-color: #f8f9fa;
            border-color: #fea431;
        }

        .title-accordion > span {
            font-size: 14px;
            font-weight: 600;
            margin-right: 4px;
        }

        .btn-accordion:focus {
            outline: none;
        }

        .btn-accordion .fa-chevron-down {
            transition: transform 0.3s ease;
        }

        .btn-accordion[aria-expanded="true"] .fa-chevron-down {
            transform: rotate(180deg);
        }

        .card {
            border: none;
            border-radius: 10px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: transparent;
            border-bottom: none;
            padding: 0.5rem;
        }

        .card-body {
            border-top: 1px solid #e9ecef;
            padding: 1.5rem;
        }
    </style>
@endsection

@section('content')
    <!-- Content Header (Page header) -->
    {{--    @component('accounting::components.section_header') --}}
    {{--        @slot('title') --}}
    {{--            {{ trans_choice('accounting::general.accounting', 1) }} {{ trans_choice('accounting::lang.settings', 1) }} --}}
    {{--        @endslot --}}
    {{--    @endcomponent --}}
    <!-- ! Content Header (Page header) -->

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    <!-- Main Content -->
    <section class="content no-print" style="margin-top: 24px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card-box">
                    <div class="card-box-header" style="padding-top: 8px; padding-bottom: 0;">
                        <div class="settings-tab-container no-scrollbar">
                            <a href="/accounting/settings" class="settings-tab-item active">
                                <label class="settings-tab-title">Accounting Settings / Map Transactions</label>
                            </a>
                            <a href="/accounting/settings/account_subtypes" class="settings-tab-item">
                                <label class="settings-tab-title">Parent Accounts</label>
                            </a>
                            <a href="/accounting/settings/detail_types" class="settings-tab-item">
                                <label class="settings-tab-title">Sub Parent Accounts</label>
                            </a>
                        </div>
                    </div>
                    <div class="card-box-body">
                        <form
                            action="{{ action([\Modules\Accounting\Http\Controllers\SettingsController::class, 'saveSettings']) }}"
                            method="POST">
                            @csrf

                            <!-- Reset Data -->
                            {{-- <div class="row">
                                <div class="col-md-12">
                                    <button class="btn btn-danger accounting_reset_data"
                                        data-href="{{ action([\Modules\Accounting\Http\Controllers\SettingsController::class, 'resetData']) }}">
                                        Reset Data
                                    </button>
                                </div>
                            </div> --}}
                            <!-- ! Reset Data -->

                            <!-- Prefixes -->
                            <div class="row">
                                <div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="journal_entry_prefix">Journal Entry Prefix:</label>
                                        <input type="text" name="journal_entry_prefix" id="journal_entry_prefix"
                                            value="{{ !empty($accounting_settings['journal_entry_prefix']) ? $accounting_settings['journal_entry_prefix'] : '' }}"
                                            class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <div class="form-group">
                                        <label for="transfer_prefix">Transfer Prefix:</label>
                                        <input type="text" name="transfer_prefix" id="transfer_prefix"
                                            value="{{ !empty($accounting_settings['transfer_prefix']) ? $accounting_settings['transfer_prefix'] : '' }}"
                                            class="form-control">
                                    </div>
                                </div>
                            </div>
                            <!-- ! Prefixes -->

                            <hr>

                            <!-- Accounts Mapping -->
                            <div class="row" style="margin-top: 28px;">

                                <!-- Map Transactions Label -->
                                <div class="col-md-12">
                                    <h3 style="margin: 0; margin-bottom: 28px; margin-top: 14px;">
                                        Map Transactions @show_tooltip(__('accounting::lang.map_transactions_help'))
                                    </h3>
                                </div>
                                <!-- ! Map Transactions Label -->

                                @foreach ($business_locations as $business_location)
                                    <div class="col-12 mb-4">
                                        <div id="{{ $business_location->id }}" class="card">
                                            <div class="card-header" id="heading-{{ $business_location->id }}">
                                                <h3 class="mb-0">
                                                    <button class="btn btn-accordion w-100" 
                                                            data-toggle="collapse" 
                                                            data-target="#collapse-{{ $business_location->id }}" 
                                                            aria-expanded="false" 
                                                            aria-controls="collapse-{{ $business_location->id }}" 
                                                            type="button">
                                                        <div class="d-flex justify-content-between align-items-center title-accordion">
                                                            <span>{{ $business_location->name }}</span>
                                                            <i class="fas fa-chevron-down"></i>
                                                        </div>
                                                    </button>
                                                </h3>
                                            </div>
                                            <div id="collapse-{{ $business_location->id }}" 
                                                class="collapse" 
                                                aria-labelledby="heading-{{ $business_location->id }}"
                                                data-parent="#accordion">
                                                <div class="card-body">

                                                    @php
                                                        $default_map = json_decode(
                                                            $business_location->accounting_default_map,
                                                            true,
                                                        );

                                                        $sale_payment_account = isset(
                                                            $default_map['sale']['payment_account'],
                                                        )
                                                            ? \App\Account::find(
                                                                $default_map['sale']['payment_account'],
                                                            )
                                                            : null;

                                                        $sale_deposit_to = isset($default_map['sale']['deposit_to'])
                                                            ? \App\Account::find($default_map['sale']['deposit_to'])
                                                            : null;

                                                        $sales_payments_payment_account = isset(
                                                            $default_map['sell_payment']['payment_account'],
                                                        )
                                                            ? \App\Account::find(
                                                                $default_map['sell_payment']['payment_account'],
                                                            )
                                                            : null;

                                                        $sales_payments_deposit_to = isset(
                                                            $default_map['sell_payment']['deposit_to'],
                                                        )
                                                            ? \App\Account::find(
                                                                $default_map['sell_payment']['deposit_to'],
                                                            )
                                                            : null;

                                                        $purchases_payment_account = isset(
                                                            $default_map['purchases']['payment_account'],
                                                        )
                                                            ? \App\Account::find(
                                                                $default_map['purchases']['payment_account'],
                                                            )
                                                            : null;

                                                        $purchases_deposit_to = isset(
                                                            $default_map['purchases']['deposit_to'],
                                                        )
                                                            ? \App\Account::find(
                                                                $default_map['purchases']['deposit_to'],
                                                            )
                                                            : null;

                                                        $purchase_payments_payment_account = isset(
                                                            $default_map['purchase_payments']['payment_account'],
                                                        )
                                                            ? \App\Account::find(
                                                                $default_map['purchase_payments']['payment_account'],
                                                            )
                                                            : null;

                                                        $purchase_payments_deposit_to = isset(
                                                            $default_map['purchase_payments']['deposit_to'],
                                                        )
                                                            ? \App\Account::find(
                                                                $default_map['purchase_payments']['deposit_to'],
                                                            )
                                                            : null;

                                                        $expense_payment_account = isset(
                                                            $default_map['expense']['payment_account'],
                                                        )
                                                            ? \App\Account::find(
                                                                $default_map['expense']['payment_account'],
                                                            )
                                                            : null;

                                                        $expense_deposit_to = isset(
                                                            $default_map['expense']['deposit_to'],
                                                        )
                                                            ? \App\Account::find($default_map['expense']['deposit_to'])
                                                            : null;
                                                    @endphp

                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead>
                                                                <tr>
                                                                    <th class="align-middle">Transaction</th>
                                                                    <th class="align-middle" style="width: 30%;">Payment
                                                                        Account
                                                                    </th>
                                                                    <th class="align-middle" style="width: 30%;">Deposit
                                                                        To
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <th class="transaction-title-column align-middle">
                                                                        Sales
                                                                    </th>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'payment_account',
                                                                            !is_null($sale_payment_account)
                                                                                ? [$sale_payment_account->id => "$sale_payment_account->name ($sale_payment_account->account_bank_codes)"]
                                                                                : [],
                                                                            $sale_payment_account->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Payment Account',
                                                                                'data-placeholder' => 'Payment Account',
                                                                                'name' => "accounting_default_map[$business_location->id][sale][payment_account]",
                                                                                'id' => $business_location->id . 'sale_payment_account',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'deposit_to',
                                                                            !is_null($sale_deposit_to)
                                                                                ? [$sale_deposit_to->id => "$sale_deposit_to->name ($sale_deposit_to->account_bank_codes)"]
                                                                                : [],
                                                                            $sale_deposit_to->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Deposit to',
                                                                                'data-placeholder' => 'Deposit to',
                                                                                'name' => "accounting_default_map[$business_location->id][sale][deposit_to]",
                                                                                'id' => $business_location->id . '_sale_deposit_to',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th class="transaction-title-column align-middle">Sales
                                                                        Payment
                                                                    </th>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'payment_account',
                                                                            !is_null($sales_payments_payment_account)
                                                                                ? [
                                                                                    $sales_payments_payment_account->id => "$sales_payments_payment_account->name ($sales_payments_payment_account->account_bank_codes)",
                                                                                ]
                                                                                : [],
                                                                            $sales_payments_payment_account->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Payment Account',
                                                                                'data-placeholder' => 'Payment Account',
                                                                                'name' => "accounting_default_map[$business_location->id][sell_payment][payment_account]",
                                                                                'id' => $business_location->id . 'sales_payments_payment_account',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'deposit_to',
                                                                            !is_null($sales_payments_deposit_to)
                                                                                ? [
                                                                                    $sales_payments_deposit_to->id => "$sales_payments_deposit_to->name ($sales_payments_deposit_to->account_bank_codes)",
                                                                                ]
                                                                                : [],
                                                                            $sales_payments_deposit_to->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Deposit to',
                                                                                'data-placeholder' => 'Deposit to',
                                                                                'name' => "accounting_default_map[$business_location->id][sell_payment][deposit_to]",
                                                                                'id' => $business_location->id . 'sales_payments_deposit_to',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th class="transaction-title-column align-middle">
                                                                        Purchases
                                                                    </th>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'payment_account',
                                                                            !is_null($purchases_payment_account)
                                                                                ? [
                                                                                    $purchases_payment_account->id => "$purchases_payment_account->name ($purchases_payment_account->account_bank_codes)",
                                                                                ]
                                                                                : [],
                                                                            $purchases_payment_account->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Payment Account',
                                                                                'data-placeholder' => 'Payment Account',
                                                                                'name' => "accounting_default_map[$business_location->id][purchases][payment_account]",
                                                                                'id' => $business_location->id . 'purchases_payment_account',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'deposit_to',
                                                                            !is_null($purchases_deposit_to)
                                                                                ? [$purchases_deposit_to->id => "$purchases_deposit_to->name ($purchases_deposit_to->account_bank_codes)"]
                                                                                : [],
                                                                            $purchases_deposit_to->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Deposit to',
                                                                                'data-placeholder' => 'Deposit to',
                                                                                'name' => "accounting_default_map[$business_location->id][purchases][deposit_to]",
                                                                                'id' => $business_location->id . '_purchases_deposit_to',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th class="transaction-title-column align-middle">
                                                                        Purchase Payments
                                                                    </th>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'payment_account',
                                                                            !is_null($purchase_payments_payment_account)
                                                                                ? [
                                                                                    $purchase_payments_payment_account->id => "$purchase_payments_payment_account->name ($purchase_payments_payment_account->account_bank_codes)",
                                                                                ]
                                                                                : [],
                                                                            $purchase_payments_payment_account->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Payment Account',
                                                                                'data-placeholder' => 'Payment Account',
                                                                                'name' => "accounting_default_map[$business_location->id][purchase_payment][payment_account]",
                                                                                'id' => $business_location->id . 'purchase_payments_payment_account',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'deposit_to',
                                                                            !is_null($purchase_payments_deposit_to)
                                                                                ? [
                                                                                    $purchase_payments_deposit_to->id => "$purchase_payments_deposit_to->name ($purchase_payments_deposit_to->account_bank_codes)",
                                                                                ]
                                                                                : [],
                                                                            $purchase_payments_deposit_to->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Deposit to',
                                                                                'data-placeholder' => 'Deposit to',
                                                                                'name' => "accounting_default_map[$business_location->id][purchase_payment][deposit_to]",
                                                                                'id' => $business_location->id . '_purchase_payments_deposit_to',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th class="transaction-title-column align-middle">
                                                                        Expense
                                                                    </th>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'payment_account',
                                                                            !is_null($expense_payment_account)
                                                                                ? [
                                                                                    $expense_payment_account->id => "$expense_payment_account->name ($expense_payment_account->account_bank_codes)",
                                                                                ]
                                                                                : [],
                                                                            $expense_payment_account->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Payment Account',
                                                                                'data-placeholder' => 'Payment Account',
                                                                                'name' => "accounting_default_map[$business_location->id][expense][payment_account]",
                                                                                'id' => $business_location->id . 'expense_payment_account',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                    <td class="p-2">
                                                                        {!! Form::select(
                                                                            'deposit_to',
                                                                            !is_null($expense_deposit_to)
                                                                                ? [$expense_deposit_to->id => "$expense_deposit_to->name ($expense_deposit_to->account_bank_codes)"]
                                                                                : [],
                                                                            $expense_deposit_to->id ?? null,
                                                                            [
                                                                                'style' => 'width: 100%',
                                                                                'class' => 'form-control accounts-dropdown width-100',
                                                                                'placeholder' => 'Deposit to',
                                                                                'data-placeholder' => 'Deposit to',
                                                                                'name' => "accounting_default_map[$business_location->id][expense][deposit_to]",
                                                                                'id' => $business_location->id . '_expense_deposit_to',
                                                                            ],
                                                                        ) !!}
                                                                    </td>
                                                                </tr>
                                                                @foreach ($expence_categories as $expence_category)
                                                                    @php
                                                                        $dynamic_variable_payment_account = isset(
                                                                            $default_map[
                                                                                'expense_' . $expence_category->id
                                                                            ]['payment_account'],
                                                                        )
                                                                            ? \App\Account::find(
                                                                                $default_map[
                                                                                    'expense_' . $expence_category->id
                                                                                ]['payment_account'],
                                                                            )
                                                                            : null;

                                                                        $dynamic_variable_deposit_to = isset(
                                                                            $default_map[
                                                                                'expense_' . $expence_category->id
                                                                            ]['deposit_to'],
                                                                        )
                                                                            ? \App\Account::find(
                                                                                $default_map[
                                                                                    'expense_' . $expence_category->id
                                                                                ]['deposit_to'],
                                                                            )
                                                                            : null;
                                                                    @endphp
                                                                    <tr>
                                                                        <th class="transaction-title-column align-middle">
                                                                            Expense:
                                                                            {{ $expence_category->name }}</th>
                                                                        <td class="p-2">
                                                                            {!! Form::select(
                                                                                'payment_account',
                                                                                !is_null($dynamic_variable_payment_account)
                                                                                    ? [
                                                                                        $dynamic_variable_payment_account->id => "$dynamic_variable_payment_account->name ($dynamic_variable_payment_account->account_bank_codes)",
                                                                                    ]
                                                                                    : [],
                                                                                $dynamic_variable_payment_account->id ?? null,
                                                                                [
                                                                                    'style' => 'width: 100%',
                                                                                    'class' => 'form-control accounts-dropdown width-100',
                                                                                    'placeholder' => 'Payment Account',
                                                                                    'data-placeholder' => 'Payment Account',
                                                                                    'name' => "accounting_default_map[$business_location->id][expense_$expence_category->id][payment_account]",
                                                                                    'id' => $business_location->id . 'expense_' . $expence_category->id . '_payment_account',
                                                                                ],
                                                                            ) !!}
                                                                        </td>
                                                                        <td class="p-2">
                                                                            {!! Form::select(
                                                                                'deposit_to',
                                                                                !is_null($dynamic_variable_deposit_to)
                                                                                    ? [
                                                                                        $dynamic_variable_deposit_to->id => "$dynamic_variable_deposit_to->name ($dynamic_variable_deposit_to->account_bank_codes)",
                                                                                    ]
                                                                                    : [],
                                                                                $dynamic_variable_deposit_to->id ?? null,
                                                                                [
                                                                                    'style' => 'width: 100%',
                                                                                    'class' => 'form-control accounts-dropdown width-100',
                                                                                    'placeholder' => 'Deposit to',
                                                                                    'data-placeholder' => 'Deposit to',
                                                                                    'name' => "accounting_default_map[$business_location->id][expense_$expence_category->id][deposit_to]",
                                                                                    'id' => $business_location->id . '_expense_deposit_to',
                                                                                ],
                                                                            ) !!}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <!-- ! Accounts Mapping -->

                            <!-- Update Button -->
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <div class="form-group">
                                        {{ Form::submit(__('messages.update'), ['class' => 'btn btn-primary btn-big']) }}
                                    </div>
                                </div>
                            </div>
                            <!-- ! Update Button -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ! Main Content -->
@stop

@section('javascript')
    <script>
        $(function() {
            $('.accounts-dropdown').select2({
                width: '100%',
                placeholder: $(this).data('placeholder'),
                allowClear: true,
                ajax: {
                    url: '/accounting/payment-account-options',
                    dataType: 'json',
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
                                text: item.bank_label,
                            };
                        });

                        return {
                            results: results,
                            pagination: {
                                more: (res.data.current_page < res.data.last_page),
                            },
                        };
                    },
                },
            });
        });
    </script>
@endsection
