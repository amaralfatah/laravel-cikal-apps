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
                        <form action="{{ url('accounting/settings/account_subtypes/' . $account_subtype->id . '/update') }}"
                            method="post">
                            @csrf
                            <div class="card-box">
                                <div class="card-box-header">
                                    <h3 class="card-box-title" style="margin: 0; color: #000000;">
                                        {{ trans_choice('accounting::lang.parent_account', 1) }}
                                        #{{ $account_subtype->id }}
                                    </h3>
                                </div>
                                <div class="card-box-body" style="padding-top: 0;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="account_type"
                                                    class="control-label">{{ trans_choice('accounting::general.account', 1) }}
                                                    {{ trans_choice('accounting::lang.type', 1) }}</label>
                                                <select name="account_type" id="account_type" class="form-control">
                                                    @foreach ($account_types as $account_type)
                                                        <option value="{{ $account_type->id }}"
                                                            {{ $selected_account_type == $account_type->id ? 'selected' : '' }}>
                                                            {{ $account_type->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('account_type')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name">{{ trans('accounting::lang.name') }}</label>
                                                <input class="form-control" type="text" name="name"
                                                    value="{{ old('name', $account_subtype->name) }}">
                                                @error('name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="accounting_code">{{ trans('accounting::lang.account_code') }}</label>
                                                <input class="form-control" type="text" name="accounting_code"
                                                    value="{{ old('accounting_code', $account_subtype->accounting_code) }}">
                                                @error('accounting_code')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label
                                                    for="description">{{ trans('accounting::lang.description') }}</label>
                                                <textarea class="form-control" type="text" name="description">{{ old('description', $account_subtype->description) }}</textarea>
                                                @error('description')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="checkbox" style="margin: 0;">
                                                    <label style="display: flex; align-items: center; gap: 8px;">
                                                        <input class="input-icheck" name="active" type="checkbox"
                                                            {{ old('active', $account_subtype->active) ? 'checked' : '' }}>
                                                        {{ trans('accounting::lang.active') }}
                                                    </label>
                                                </div>
                                                @error('active')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-box-footer">
                                    <div style="display: flex; align-items: center; justify-content: end;">
                                        <button type="submit"
                                            class="btn btn-primary">{{ trans_choice('accounting::lang.save', 1) }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('javascript')
    <script>
        $(function() {
            $('#createAccountSubtypeModal #account_type').select2({
                width: '100%',
                placeholder: 'Account Type',
            });
        });
    </script>
@endsection
