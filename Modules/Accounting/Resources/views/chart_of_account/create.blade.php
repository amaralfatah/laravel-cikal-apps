@extends('accounting::layouts.app')

@section('title')
    {{ trans_choice('accounting::lang.add', 1) }} {{ trans_choice('accounting::lang.account', 1) }}
@endsection

@section('content')
    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ trans_choice('accounting::general.accounting', 1) }}
        @endslot
        @slot('subtitle')
            {{ trans_choice('accounting::lang.add', 1) }} {{ trans_choice('accounting::lang.account', 1) }}
        @endslot
    @endcomponent
    <!-- ! Content Header (Page header) -->

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    <!-- Main content -->
    <section class="content no-print">
        @if (auth()->user()->can('product.view') || auth()->user()->can('accounting.chart_of_accounts.create'))
            <form method="post" action="{{ url('accounting/chart_of_account/store') }}">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card-box">
                            <div class="card-box-body">
                                {{ csrf_field() }}

                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>

                                {{-- Group & Account Type --}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="group" class="control-label">Group</label>
                                            <select name="group" id="group"
                                                class="form-control select2 @error('group') is-invalid @enderror">
                                                <option value="NERACA" @if (old('group') == 'NERACA') selected @endif>
                                                    NERACA</option>
                                                <option value="P & L" @if (old('group') == 'P & L') selected @endif>P &
                                                    L</option>
                                            </select>
                                            @error('group')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="account-type" class="control-label">
                                                {{ trans_choice('accounting::lang.account', 1) }}
                                                {{ trans_choice('accounting::lang.type', 1) }}
                                            </label>
                                            <select name="account_type" id="account-type"
                                                class="form-control select2 @error('account_type') is-invalid @enderror">
                                                @foreach ($account_types as $account_type)
                                                    <option value="{{ $account_type->id }}"
                                                        @if (!empty($selected_account_type) && $selected_account_type == $account_type->id) selected @endif>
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
                                </div>

                                {{-- Parent & Sub Parent --}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="parent-account" class="control-label">Parent Account</label>
                                            <select name="parent_id" id="parent-account"
                                                class="form-control select2 @error('parent_id') is-invalid @enderror">
                                                @if (!empty($selected_parent_account))
                                                    <option value="{{ $selected_parent_account->id }}" selected>
                                                        {{ $selected_parent_account->name }}
                                                        ({{ $selected_parent_account->accounting_code }})
                                                    </option>
                                                @endif
                                            </select>
                                            @error('parent_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="sub-parent-account" class="control-label">Sub Parent Account</label>
                                            <select name="sub_parent_id" id="sub-parent-account"
                                                class="form-control select2 @error('parent_id') is-invalid @enderror">
                                                @if (!empty($selected_sub_parent_account))
                                                    <option value="{{ $selected_sub_parent_account->id }}" selected>
                                                        {{ $selected_sub_parent_account->name }}
                                                        ({{ $selected_sub_parent_account->accounting_code }})
                                                    </option>
                                                @endif
                                            </select>
                                            @error('sub_parent_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>


                                {{-- Name & Gl Code  --}}
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="name" class="control-label">
                                                {{ trans_choice('accounting::lang.name', 1) }}
                                            </label>
                                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                                class="form-control @error('name') is-invalid @enderror" required>
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="accounting_code"
                                                class="control-label">{{ trans_choice('accounting::general.accounting_code', 1) }}</label>
                                            <input type="text" name="accounting_code" id="accounting_code"
                                                value="{{ old('accounting_code') }}"
                                                class="form-control @error('accounting_code') is-invalid @enderror"
                                                required>
                                            @error('accounting_code')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="gl_code"
                                                class="control-label">{{ trans_choice('accounting::general.gl_code', 1) }}</label>
                                            <input type="text" name="gl_code" id="gl_code"
                                                value="{{ old('gl_code') }}"
                                                class="form-control @error('gl_code') is-invalid @enderror" required>
                                            @error('gl_code')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{--  Has All Entities --}}
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="all-entities"
                                                style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                                <input id="all-entities" name="all_entities" type="checkbox"
                                                    style="margin: 0;" @if (old('all_entities')) checked @endif>
                                                <span>{{ trans('accounting::general.all_entities') }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                {{-- Business Entities & Business Sites --}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="business_entities"
                                                class="control-label">{{ trans_choice('accounting::general.business_entities', 1) }}</label>
                                            <select name="business_entity[]" id="business-entity"
                                                class="form-control select2 @error('business_entity') is-invalid @enderror"
                                                @if (old('all_entities')) disabled @endif multiple>
                                                @foreach ($business_entities as $key => $business_entity)
                                                    <option value="{{ $key }}"
                                                        @if (old('business_entity') == $business_entity) selected @endif>
                                                        {{ $business_entity }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('business_entity')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6"">
                                        <div class="form-group">
                                            <label for="business_sites"
                                                class="control-label">{{ trans_choice('accounting::general.business_sites', 1) }}</label>
                                            <select name="business_sites[]" id="business-sites"
                                                class="form-control select2 @error('business_sites') is-invalid @enderror"
                                                @if (old('all_entities')) disabled @endif multiple>

                                            </select>
                                            @error('business_sites')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="name" class="control-label">
                                                {{ trans_choice('accounting::general.departments', 1) }}
                                            </label>
                                            <select name="departments[]" id="departments"
                                                class="form-control select2 @error('business_entity') is-invalid @enderror"
                                                multiple>
                                                <option value="" disabled> Departments </option>
                                                @foreach ($departments as $key => $department)
                                                    <option value="{{ $key }}" multiple=""
                                                        @if (old('departments') == $department) selected @endif>
                                                        {{ $department }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                </div>

                                {{-- Currency & Manuel entry allowed --}}
                                <div class="row" style="margin-top: 5px">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="currency_id" class="control-label">
                                                {{ trans_choice('accounting::lang.currency', 1) }}
                                            </label>
                                            <select name="currency_id" id="currency-id"
                                                class="form-control select2 @error('currency_id') is-invalid @enderror"
                                                required>
                                                @php
                                                    $defaultId = '54';
                                                @endphp
                                                @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}"
                                                        @if (old('currency_id', $defaultId) == $currency->id) selected @endif>
                                                        {{ $currency->currency }}</option>
                                                @endforeach
                                            </select>
                                            @error('currency_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Active --}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="allow_manual" class="control-label">
                                                {{ trans_choice('accounting::general.manual_entries_allowed', 1) }}
                                            </label>
                                            <select name="allow_manual" id="allow_manual"
                                                class="form-control select2 @error('allow_manual') is-invalid @enderror">
                                                <option value="0" @if (old('allow_manual', 1) == 0) selected @endif>
                                                    {{ trans_choice('accounting::lang.no', 1) }}
                                                </option>
                                                <option value="1" @if (old('allow_manual', 1) == 1) selected @endif>
                                                    {{ trans_choice('accounting::lang.yes', 1) }}
                                                </option>
                                            </select>
                                            @error('allow_manual')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="active" class="control-label">
                                                {{ trans_choice('accounting::lang.active', 1) }}
                                            </label>
                                            <select name="active" id="active"
                                                class="form-control select2 @error('active') is-invalid @enderror"
                                                required>
                                                <option value="0" @if (old('active', 1) == 0) selected @endif>
                                                    {{ trans_choice('accounting::lang.no', 1) }}
                                                </option>
                                                <option value="1" @if (old('active', 1) == 1) selected @endif>
                                                    {{ trans_choice('accounting::lang.yes', 1) }}
                                                </option>
                                            </select>
                                            @error('active')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Notes --}}
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="notes"
                                                class="control-label">{{ trans_choice('accounting::lang.note', 2) }}</label>
                                            <textarea type="text" name="notes" rows="3" id="notes"
                                                class="form-control @error('notes') is-invalid @enderror" style="margin-top: 0; resize: vertical;">{{ old('notes') }}</textarea>
                                            @error('notes')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Has Opening Balance --}}
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="has-opening-balance"
                                                style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                                <input id="has-opening-balance" name="has_opening_balance"
                                                    type="checkbox" style="margin: 0;"
                                                    @if (old('has_opening_balance')) checked @endif>
                                                <span>{{ trans('accounting::general.has_opening_balance') }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div id="has-opening-balance-row" class="row" style="display: none;">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="opening-balance"
                                                class="control-label">{{ trans_choice('account.opening_balance', 1) }}</label>
                                            <input type="number" name="opening_balance" id="opening-balance"
                                                value="{{ old('opening_balance') }}"
                                                class="form-control @error('opening_balance') is-invalid @enderror">
                                            @error('opening_balance')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="payment-type" class="control-label">
                                                {{ trans_choice('accounting::lang.payment', 1) }}
                                                {{ trans_choice('accounting::lang.type', 1) }}
                                            </label>
                                            <select
                                                class="form-control select2 @error('payment_type') is-invalid @enderror""
                                                name="payment_type_id" id="payment-type">
                                                @foreach ($payment_types as $payment_type)
                                                    <option value="{{ $payment_type->id }}">
                                                        {{ $payment_type->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('payment_type_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-box-footer border-top">
                                <div style="display: flex; align-items: center; justify-content: end;">
                                    <button type="submit"
                                        class="btn btn-primary">{{ trans_choice('accounting::lang.save', 1) }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </section>
    <!-- ! Main content -->
@stop

@section('css')
    <style>
        .select2-container {
            width: 100% !important;
            max-width: 100%;
        }

        .select2-container .select2-selection--single .select2-selection__clear {
            padding: 0 1rem;
            height: 100%;
            font-size: 1.5rem;
        }

        .select2-container .select2-selection--multiple {
            min-height: 42px;
        }
    </style>
@endsection

@section('javascript')
    <script>
        let businessSiteOptions = [];

        function initParentAccountSelect2() {
            const accountType = $('#account-type').val();

            if (accountType) {
                $('#parent-account').select2({
                    width: '100%',
                    placeholder: "Parent Account",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/chart_of_account/get-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                account_type: accountType,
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
                                results: results
                            };
                        }
                    }
                });
            } else {
                $('#parent-account').select2({
                    width: '100%'
                });
                $('#parent-account').val(null).trigger('change');
            }
        }

        function initSubParentAccountSelect2() {
            const accountType = $('#account-type').val();
            const parentAccountId = $('#parent-account').val();

            if (accountType && parentAccountId) {
                $('#sub-parent-account').select2({
                    width: '100%',
                    placeholder: "Sub Parent Account",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/chart_of_account/get-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                account_type: accountType,
                                parent_id: parentAccountId,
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
                                results: results
                            };
                        }
                    }
                });
            } else {
                $('#sub-parent-account').select2({
                    width: '100%',
                    placeholder: "Sub Parent Account",
                });
                $('#sub-parent-account').val(null).trigger('change');
            }
        }

        function toggleHasOpeningBalance() {
            const isChecked = $('#has-opening-balance').is(':checked');

            if (isChecked) {
                $('#has-opening-balance-row').slideDown();
            } else {
                $('#has-opening-balance-row').slideUp();
                $('#opening-balance').val(null).trigger('change');
                $('#payment-type').val(null).trigger('change');
            }
        }

        function toggleHasAllEntities() {
            const isChecked = $('#all-entities').is(':checked');
            if (isChecked) {
                $('#business-entity').select2({
                    disabled: true,
                    closeOnSelect: false,
                })
                $('#business-sites').select2({
                    disabled: true,
                    closeOnSelect: false,
                })
            } else {
                $('#business-entity').select2({
                    disabled: false,
                    closeOnSelect: false,
                })
                $('#business-sites').select2({
                    disabled: false,
                    closeOnSelect: false,
                })
            }
        }

        function getSiteByEntities() {
            const businessEntity = $('#business-entity').val();
            if (businessEntity) {
                $('#business-sites').select2({
                    width: '100%',
                    placeholder: "Business Sites",
                    allowClear: true,
                    closeOnSelect: false,
                    ajax: {
                        url: `/accounting/business-entities/site-by-entities`,
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                business_entities: businessEntity
                            };
                        },
                        processResults: function(res) {
                            const data = res.data || [];
                            businessSiteOptions = data;

                            const results = data.map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.name + ' ' + `(${item.business_entity.alias})`
                                };
                            });

                            return {
                                results: results
                            };
                        }
                    }
                });
            }
        }

        function filterSelectedEntitySites() {
            const businessEntityIds = $('#business-entity').val();
            const businessSiteIds = $('#business-sites').val();
            const filteredBusinessSiteIds = businessSiteOptions
                .filter((item) => businessSiteIds.includes(item.id.toString()))
                .filter((item) => businessEntityIds.includes(item.business_sites_id.toString()))
                .map((item) => item.id.toString());

            $('#business-sites').val(filteredBusinessSiteIds).trigger('change');
            $('#business-units').val(null).trigger('change');
        }

        function getUnitBySites() {
            const businessSites = $('#business-sites').val();
            if (businessSites) {
                $('#business-units').select2({
                    width: '100%',
                    placeholder: "Business Units",
                    allowClear: true,
                    ajax: {
                        url: `/business-units/unit-by-site/${businessSites}`,
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                            };
                        },
                        processResults: function(res) {
                            const results = Object.entries(res).map(([key, value]) => {
                                return {
                                    id: key,
                                    text: value
                                };
                            });

                            return {
                                results: results
                            };
                        }
                    }
                });
            }
        }

        $(document).ready(function() {
            initParentAccountSelect2();
            initSubParentAccountSelect2();
            toggleHasOpeningBalance();

            $('#account-type').on('change', function() {
                $('#parent-account').val(null).trigger('change');
                initParentAccountSelect2();
            });

            $('#parent-account').on('change', function(event) {
                $('#sub-parent-account').val(null).trigger('change');
                initSubParentAccountSelect2();
            });

            $('#business-entity').on('change', function() {
                filterSelectedEntitySites();
                getSiteByEntities();
            })

            $('#business-sites').on('change', function() {
                const businessUnits = $('#business-units').val(null);
                getUnitBySites();
            })

            $('#account-subtype').on('change', function(event) {
                $('#account-detail-type').val(null).trigger('change');
                $('#parent-account').val(null).trigger('change');
                initAccountDetailTypeSelect2();
                initParentAccountSelect2();
            });

            $('#has-opening-balance').on('change', toggleHasOpeningBalance);
            $('#all-entities').on('change', toggleHasAllEntities);

            $('#departments').select2({
                width: '100%',
                closeOnSelect: false,
            })
        });
    </script>
@endsection
