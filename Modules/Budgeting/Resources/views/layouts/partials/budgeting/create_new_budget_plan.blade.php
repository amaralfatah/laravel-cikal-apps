@extends('layouts.app')

@section('title', __('e-Budgeting'))

@section('content')
    @include('budgeting::layouts.nav')

    {{ ucfirst(Request::get('view')) }}

    <section class="content no-print">
        <div class="card-box">
            <div class="card-box-body">
                <div class="row form-add-budget">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="business_entities_id">
                                {{ __('business.business_entities') }}: <span class="text-danger">*</span>
                            </label>
                            <select name="business_entities_id" id="business_entities_id" class="form-control"
                                style="width: 100%;">
                                <!-- Select2 -->
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="business_sites_id">
                                {{ __('business.business_locations') }}: <span class="text-danger">*</span>
                            </label>
                            <select name="business_sites_id" id="business_sites_id" class="form-control"
                                style="width: 100%;">
                                <!-- Select2 -->
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="business_units_id">
                                {{ __('business.business_units') }}:
                            </label>
                            <select name="business_units_id" id="business_units_id" class="form-control"
                                style="width: 100%;">
                                <!-- Select2 -->
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row form-add-budget">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="category_id">
                                {{ __('Department') }}: <span class="text-danger">*</span>
                            </label>
                            <select name="category_id" id="category_id" class="form-control select2" style="width: 100%;">
                                <option value="">{{ __('Department') }}</option>
                                @foreach ($categories as $value => $label)
                                    <option value="{{ $value }}" @if ((auth()->user()->essentials_department_id ?? null) == $value) selected @endif>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    {{-- <div class="col-md-6">
                        <div class="form-group">
                            <div class="form-group">
                                <label for="expense_id">
                                    {{ __('expense.expense_category') }}: <span class="text-danger">*</span>
                                </label>
                                <select name="expense_id" id="expense_id" class="form-control select2" style="width: 100%;">
                                    <option value="">{{ __('expense.expense_category') }}</option>
                                    @foreach ($expanseCategories as $value => $label)
                                        <option value="{{ $value }}">
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div> --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="coa">
                                {{ __('Charts Of Accounts') }}: <span class="text-danger">*</span>
                            </label>
                            <select name="coa" id="coa" class="form-control select2" style="width: 100%;">
                                <!-- Select2 -->
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="coa_sub">
                                {{ __('Sub COA') }}:
                                <span class="text-danger coa-sub-required-mark" style="display: none;">*</span>
                            </label>
                            <select name="coa_sub" id="coa_sub" class="form-control select2" style="width: 100%;">
                                <!-- Select2 -->
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row form-add-budget">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="financial_year">
                                {{ trans_choice('budgeting::general.financial_year', 1) }}: <span
                                    class="text-danger">*</span>
                            </label>
                            <input type="text" id="financial_year" name="financial_year"
                                class="form-control year-datepicker" value="{{ \Illuminate\Support\Carbon::now()->year }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="financial_month">
                                {{ trans_choice('Financial Month', 1) }}: <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control month-datepicker" name="financial_month"
                                id="financial_month" value="{{ \Illuminate\Support\Carbon::now()->format('m') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="amount">{{ __('Amount') }}: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-amount" name="amount" id="amount"
                                style="margin-top: 0;">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="quantity">
                                {{ __('Quantity') }}: <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" name="quantity" id="quantity">
                        </div>
                    </div>
                </div>

                <div class="row form-add-budget">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="note">
                                {{ __('Note') }}:
                            </label>
                            <textarea name="note" id="note" rows="3" class="form-control" style="margin-top: 0; resize: vertical;"></textarea>
                        </div>
                    </div>
                </div>

                <div id="button-plan-config" class="form-add-budget" style="margin-top: 36px;">
                    <div class="row" id="create-selection"></div>
                    <div class="row">
                        <div class="col-md-10"></div>
                        <div class="col-md-2">
                            <button id="new-selection"
                                class="btn btn-primary ladda-button width-100 text-bold create-budget-plan"
                                style="padding: 15px 20px; margin: 0; background-color: var(--cikal-blue); border: none; letter-spacing: 2px;"
                                data-style="expand-right" data-toggle="tooltip" title="Add entry datatable">
                                <span class="ladda-label">@lang('Create')</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-box-body">
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="budget-table-div" id="budget-table-data">
                            <table id="budget-plan-table"
                                class="table width-100 dataTables_wrapper form-inline dt-bootstrap no-footer">
                                <thead class="thead-budget-table">
                                    <th>
                                        <input type="checkbox" id="select-all-checkbox" class="select-all-checkbox"
                                            data-table-id="data-table-budget-plan">
                                    </th>
                                    <th>COA code</th>
                                    <th>COA name</th>
                                    <th>Entities</th>
                                    <th>COA code</th>
                                    <th>COA name</th>
                                    <th>Detail</th>
                                    <th>Year</th>
                                    <th>Month</th>
                                    <th>Note</th>
                                    <th>Quantity</th>
                                    <th>Amount</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </thead>
                                <tbody id="table-budget-tbody"></tbody>
                                <tfoot id="table-budget-tfoot"></tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col">
                        {{-- <button class="btn btn-success" data-toggle="modal" data-target="#create_budget_modal">Create</button> --}}
                        <button class="btn btn-primary" id="saveAll">Save Selected</button>
                        <button class="btn btn-danger" style="background-color: var(--cikal-red); border: none;"
                            id="deleteAll">
                            Delete Selected
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('budgeting::budget.modals.budget_settings_modal')

    <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>

    <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

    <div class="modal fade view_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

    <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

    {{-- Modal for editing a row --}}
    <div class="modal fade" id="editModal" role="dialog" aria-labelledby="editModalLabel" data-backdrop="static"
        data-keyboard="false">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h5 class="modal-title" id="editModalLabel">{{ __('Edit Budget Plan') }}</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="textHidden" id="textHidden">
                    <form id="editForm">
                        <div class="form-group">
                            <div>
                                {!! Form::label('editCoaId', __('COA') . ':') !!}
                                {!! Form::select('editCoaId', [], null, [
                                    'class' => 'form-control',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('-'),
                                ]) !!}
                            </div>
                        </div>
                        <div class="form-group">
                            <div>
                                {!! Form::label('editSubCoaId', __('Sub COA') . ':') !!}
                                {!! Form::select('editSubCoaId', [], null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('-'),
                                ]) !!}
                            </div>
                        </div>
                        <div class="form-group">
                            {!! Form::label('editFinancialYear', __('Financial Year') . ':') !!}
                            <input type="text" class="form-control yearpicker" id="editFinancialYear"
                                name="financial_year" autocomplete="off" {{-- value="{{ \Illuminate\Support\Carbon::now()->year }}" --}}>
                        </div>
                        <div class="form-group">
                            <label for="month">{{ trans_choice('Financial Month', 1) }}</label>
                            <input type="text" class="form-control month-datepicker" name="editFinancialMonth"
                                id="editFinancialMonth" {{-- value="{{ \Illuminate\Support\Carbon::now()->format('m') }}" --}}>
                        </div>
                        <div class="form-group">
                            <label for="editQty">{{ __('Qty') }}</label>
                            <input type="number" class="form-control" id="editQty" name="qty">
                        </div>
                        <div class="form-group">
                            <label for="editAmount">{{ __('Amount') }}</label>
                            <input type="text" class="form-control" id="editAmount" name="amount">
                        </div>
                        <div class="form-group">
                            {!! Form::label('editNote', __('Note') . ':') !!}
                            {!! Form::textarea('editNote', null, ['class' => 'form-control', 'rows' => 3]) !!}
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="saveChanges">{{ __('Save changes') }}</button>
                    <button type="button" class="btn btn-secondary" id="closeModal">{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ Module::asset('budgeting:css/app.css') . '?version=' . rand(11, 99) }}">
    <style>
        .label-large {
            font-size: 1.50rem;
            /* Adjust as needed */
            font-weight: bold;
            /* Optional: Make the text bold */
            padding-left: 5px;
        }

        .text-danger {
            color: red;
        }

        .total-nominal {
            font-weight: normal;
        }

        .total-label {
            font-size: 12px;
            float: right;
            font-weight: 600;
            padding: 0px;
            margin-top: -23px;
        }

        .budget-table-div {
            width: 100%;
            margin-bottom: 20px;
            overflow-x: scroll;
            position: relative;
        }

        .budget-table {
            min-width: 100%;
            width: max-content;
            border-collapse: collapse;
        }

        .budget-table td {
            min-width: 150px;
        }

        .budget-table thead td {
            font-size: 12px;
            border: 1px solid black;
            text-align: center;
            vertical-align: middle !important;
        }

        .budget-table tbody td {
            font-size: 12px;
            padding: 0px 10px;
            border: 1px solid black;
            text-align: center;
            vertical-align: middle !important;
        }

        .bg-cikal-blue {
            border: 1px solid white !important;
            background-color: var(--cikal-blue);
            color: white;
        }
    </style>
@endsection

@section('javascript')
    <script src="{{ Module::asset('budgeting:js/app.js') . '?version=' . config('budgeting.module_version') }}"></script>
    <script type='text/javascript'>
        let table = null;
        let dataTable = [];
        let dataTableClone = [];
        let dataTableRowToEdit = null;

        let monthsArray = [];
        let period = [];
        let listPeriods = [];
        let groupedData = [];
        let selections = [];

        let budgetPlans = [];
        let currentYear = new Date().getFullYear();
        let currentMonth = new Date().getMonth();

        let checkAll = [];
        let itemBudgetPlan = [];

        let isCoaHasSub = false;
        let isEditedCoaHasSub = false;

        function formatNumber(number) {
            return new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR"
            }).format(number);
        }

        function formatCurrency(value) {
            // Format number as currency
            return value.toLocaleString('id-ID', {
                style: 'currency',
                currency: 'IDR', // Adjust to your desired currency
                minimumFractionDigits: 0,
                // minimumFractionDigits: 2
            });
        };

        function checkEmptyString(text, defaultValue) {
            if (typeof text === "string" && text.trim() !== "") {
                return text;
            } else if (typeof text === 'number') {
                return text * 1;
            } else {
                return defaultValue;
            }
        }

        function cleanValue(formattedValue) {
            return formattedValue.replace(/[^\d]/g, '');
        };

        function initBusinessEntitySelect2() {
            $('#business_entities_id').select2({
                width: '100%',
                placeholder: "{{ __('business.business_entities') }}",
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

        function initBusinessSiteSelect2() {
            const entityId = $('#business_entities_id').val();

            if (entityId) {
                $('#business_sites_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_locations') }}",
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
            } else {
                $('#business_sites_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_locations') }}",
                });
                $('#business_sites_id').val(null).trigger('change');
            }
        }

        function initBusinessUnitSelect2() {
            const entityId = $('#business_entities_id').val();
            const siteId = $('#business_sites_id').val();

            if (entityId && siteId) {
                $('#business_units_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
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
            } else {
                $('#business_units_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
                });
                $('#business_units_id').val(null).trigger('change');
            }
        }

        function initChartOfAccountSelect2() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();

            if (businessEntityId && businessSiteId) {
                $('select#coa').select2({
                    placeholder: "{{ __('Charts Of Accounts') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/accounting/chart_of_account/get-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
                                // business_units_id: $("#business_units_id").val(),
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
                    },
                });
            } else {
                $('select#coa').select2({
                    width: '100%',
                    placeholder: "{{ __('Charts Of Accounts') }}",
                });
                $('select#coa').val(null).trigger('change');
            }
        }

        function initSubChartOfAccountSelect2() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();
            const coaId = $('#coa').val();

            if (businessEntityId && businessSiteId && coaId) {
                $('select#coa_sub').select2({
                    placeholder: "{{ __('Sub COA') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/accounting/sub-coa/get-sub-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                chart_of_account_id: coaId,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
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
                    },
                });
            } else {
                $('select#coa_sub').select2({
                    width: '100%',
                    placeholder: "{{ __('Sub COA') }}",
                });
                $('select#coa_sub').val(null).trigger('change');
            }
        }

        function getDefaultSubCoaOption() {
            const coaId = $('#coa').val();

            if (coaId) {
                $.ajax({
                    method: 'GET',
                    url: '/accounting/sub-coa/get-coa-default-sub-option',
                    dataType: 'json',
                    data: {
                        chart_of_account_id: coaId,
                    },
                }).then(function(res) {
                    const coaSub = res.data;
                    if (coaSub) {
                        const option = new Option(coaSub.label, coaSub.id, true, true);
                        $('#coa_sub').append(option).trigger('change');

                        // Mark the coa as has sub
                        isCoaHasSub = true;
                        $('.coa-sub-required-mark').show();
                    } else {
                        // Mark the coa as has no sub
                        isCoaHasSub = false;
                        $('.coa-sub-required-mark').hide();
                    }
                });
            }
        }

        function initEditChartOfAccountSelect2(rowData, setDefault = false) {
            const businessEntityId = rowData.business_entities_id;
            const businessSiteId = rowData.business_sites_id;
            const departmentId = rowData.category_id;
            const currentCoaId = rowData.coa;

            if (businessEntityId && businessSiteId) {
                $('#editCoaId').select2({
                    placeholder: "{{ __('Charts Of Accounts') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/accounting/chart_of_account/get-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
                                include_id: setDefault ? currentCoaId : null,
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
                        },
                    },
                });

                if (setDefault) {
                    const newOption = new Option(rowData.coa_name, rowData.coa, true, true);
                    $('#editCoaId').append(newOption).trigger('change');
                }
            } else {
                $('#editCoaId').select2({
                    width: '100%',
                    placeholder: "{{ __('Charts Of Accounts') }}",
                });
                $('#editCoaId').val(null).trigger('change');
            }
        }

        function initEditSubChartOfAccountSelect2(rowData, setDefault = false) {
            const businessEntityId = rowData.business_entities_id;
            const businessSiteId = rowData.business_sites_id;
            const departmentId = rowData.category_id;
            const coaId = $('#editCoaId').val();
            const currentSubCoaId = rowData.coa_sub;

            if (businessEntityId && businessSiteId && coaId) {
                $('#editSubCoaId').select2({
                    placeholder: "{{ __('Sub COA') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/accounting/sub-coa/get-sub-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                chart_of_account_id: coaId,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
                                include_id: setDefault ? currentSubCoaId : null,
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
                    },
                });

                if (setDefault) {
                    const newOption = new Option(rowData.coa_sub_name, rowData.coa_sub, true, true);
                    $('#editSubCoaId').append(newOption).trigger('change');
                }
            } else {
                $('#editSubCoaId').select2({
                    width: '100%',
                    placeholder: "{{ __('Sub COA') }}",
                });
                $('#editSubCoaId').val(null).trigger('change');
            }
        }

        function getDefaultEditSubCoaOption() {
            const coaId = $('#editCoaId').val();

            if (coaId) {
                $.ajax({
                    method: 'GET',
                    url: '/accounting/sub-coa/get-coa-default-sub-option',
                    dataType: 'json',
                    data: {
                        chart_of_account_id: coaId,
                    },
                }).then(function(res) {
                    const coaSub = res.data;
                    if (coaSub) {
                        const option = new Option(coaSub.label, coaSub.id, true, true);
                        $('#coa_sub').append(option).trigger('change');

                        // Mark the coa as has sub
                        isEditedCoaHasSub = true;
                    } else {
                        // Mark the coa as has no sub
                        isEditedCoaHasSub = false;
                    }
                });
            }
        }

        function initBudgetPlansDataTable() {
            const groupColumn = [2, 3];
            table = $('#budget-plan-table').DataTable({
                data: dataTable.sort((a, b) => {
                    // Compare financial_year first
                    if (a.financial_year !== b.financial_year) {
                        return a.financial_year - b.financial_year;
                    }

                    // If financial_year is the same, compare financial_month
                    return a.financial_month - b.financial_month;
                }),
                searching: false,
                paging: false,
                info: false,
                buttons: [],
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return '<input type="checkbox" class="row-checkbox" value="' + row.id + '">';
                        }
                    },
                    {
                        data: "coa"
                    },
                    {
                        data: "business_units_id"
                    },
                    {
                        data: "unit_name",
                        render: function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = data ?? rowData.site_name
                            }

                            return data;
                        }
                    },
                    {
                        data: "gl_code",
                        orderable: false
                    },
                    {
                        data: "coa_name",
                        orderable: false
                    },
                    {
                        data: "coa_sub_name",
                        orderable: false
                    },
                    {
                        data: "financial_year",
                        orderable: false
                    },
                    {
                        data: "financial_month",
                        orderable: false
                    },
                    {
                        data: "note",
                        orderable: false,
                        defaultContent: '-'
                    },
                    {
                        data: "quantity",
                        orderable: false
                    },
                    {
                        data: "amount",
                        orderable: false,
                        render: function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = formatNumber(data)
                            }

                            return data;
                        }
                    },
                    {
                        data: "amount",
                        orderable: false,
                        render: function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = formatNumber(rowData.amount * rowData.quantity)
                            }

                            return data;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, rowData, meta) {
                            if (type === 'display') {
                                return `<button class="btn btn-sm btn-success insert-btn" style="margin-right: 0.25rem" data-id="${rowData.id}" id="insert-btn" ><i class="fas fa-plus"></i> Save</button>
                                            <button class="btn btn-sm btn-primary edit-btn" style="width:30%" data-id="${rowData.id}" id="edit-btn" >Edit</button>
                                            <button class="btn btn-sm btn-danger delete-btn" style="background-color: var(--cikal-red); border: none;" data-id="${rowData.id}" id="delete-btn" >Delete</button>
                                        `;
                            }

                            return data;
                        }
                    }
                ],
                headerCallback: function(thead, data, start, end, display) {
                    if (!$('#select-all-checkbox').length) {
                        $(thead).find('th').eq(0).html('<input type="checkbox" id="select-all-checkbox">');
                    }
                },
                columnDefs: [{
                        targets: [1, 2, 3],
                        visible: false,
                    },
                    {
                        targets: 'no-sort',
                        orderable: false,
                        searchable: false,
                    }
                ],
                order: [],
                stripeClasses: [],
                drawCallback: function(settings) {
                    let api = this.api();
                    let rows = api.rows({
                        page: 'current'
                    }).nodes();

                    let last = null;
                    let tbodyData = this.api().data();

                    api.columns(groupColumn, {
                        page: "current"
                    }).every(function(groupIndex) {
                        this.data().each(function(group, i) {
                            if (last !== group) {
                                if (groupIndex == groupColumn[groupColumn.length - 1]) {
                                    let total = tbodyData.reduce(function(s, a) {
                                        if (a.unit_name == group) {
                                            return s + (a.quantity * a.amount);
                                        } else {
                                            return s;
                                        }
                                    }, 0);

                                    $(rows)
                                        .eq(i)
                                        .before(
                                            `<tr class="group bg-cikal-blue">
                                                <td colspan="9">${(group ?? tbodyData[i]['site_name'])} | ${tbodyData[i]['financial_year']} ${tbodyData[i]['financial_month']}</td>
                                                <td colspan="9">${formatNumber(total)}</td>
                                            </tr>`
                                        );
                                }
                                last = group;
                            }
                        });
                    });
                },
            });
        }

        function reloadTable() {
            table.clear();
            table.rows.add(dataTable);
            table.draw();
        }

        function addSelection() {
            groupedData = getGroupData(dataTable, ['financial_year', 'financial_month', 'category_id',
                'expense_id', 'coa_sub',
                'business_sites_id',
                'business_units_id'
            ]);

            dataTable = [];
            Object.keys(groupedData).forEach(function(data) {
                groupedData[data].forEach(function(d) {
                    dataTable.push(d)
                })
            });

            reloadTable();
        }

        function deleteBySelections(dataTable) {
            let filtered = [];

            if (selections.length > 0) {
                selections.forEach(function(data) {
                    dataTable.forEach(function(d) {
                        const isDataSelected = d.business_sites_id == data.business_sites_id &&
                            d.business_units_id == data.business_units_id &&
                            d.coa == data.coa && d.coa_sub == data.coa_sub &&
                            d.financial_year == data.financial_year;

                        if (!isDataSelected) {
                            filtered.push(d);
                        }
                    });
                });

                dataTable = filtered;
                monthsArray = [];
                period = [];
                listPeriods = [];
                groupedData = [];
            }

            return dataTable;
        }

        function getAllInput(check = false) {
            let coa_name = $('#coa option:selected').text();
            let site_name = $('#business_sites_id option:selected').text();
            let unit_name = $('#business_units_id option:selected').text();
            let coa_sub = $('#coa_sub option:selected').text();
            let gl_code = '-';

            const match = coa_name.match(/\(([^)]+)\)/);
            coa_name = coa_name.replace(/\([^)]+\)/g, '').trim();

            if (match) {
                gl_code = match[1].trim();
            }

            let values = {
                'coa_name': coa_name,
                'gl_code': gl_code,
                'coa_sub_name': coa_sub,
                'site_name': checkEmptyString(site_name, null),
                'unit_name': checkEmptyString(unit_name, null),
                'is_approve': 0
            };

            $('.form-add-budget .form-control').each(function() {
                let value = this.value;
                if (this.name == 'quantity') {
                    value = checkEmptyString(value, 1) * 1;
                } else if (this.name == 'amount') {
                    value = checkEmptyString(cleanValue(value), 0) * 1;
                } else if (this.name == 'business_units_id') {
                    value = checkEmptyString(value, null);
                    values['unit_name'] = value ? values['unit_name'] : null;
                } else if (this.name == 'business_sites_id') {
                    value = checkEmptyString(value, null);
                    values['site_name'] = value ? values['site_name'] : null;
                } else if (this.name == 'coa_sub') {
                    value = checkEmptyString(value, null);
                    values['coa_sub_name'] = value ? values['coa_sub_name'] : null;
                } else if (this.name == 'coa') {
                    value = checkEmptyString(value, null);
                    values['coa_name'] = value ? values['coa_name'] : null;
                } else {
                    value = checkEmptyString(value, null);
                }
                values[this.name] = value;
            });

            if (check) {
                if (
                    (!values['business_sites_id']) ||
                    (!values['coa']) || (!values['coa_sub']) ||
                    (!values['business_entities_id'])
                ) {
                    toastr.error('Wrong data format please check again');
                    return false;
                }
            }

            return values;
        }

        function clearFormEntry() {
            $('#coa').val(null).trigger('change');
            $('#coa_sub').val(null).trigger('change');
            $('#amount').val('');
            $('#quantity').val('');
            $('#note').val('');
        }

        function getApprovalData() {
            let selectionRows = table.rows('.selected').data().toArray();
            return selectionRows.length ? selectionRows : dataTable;
        }

        function removeDataTableBySelections() {
            let selectionRows = table.rows('.selected').data().toArray();
            if (selectionRows.length > 0) {
                let filtered = [];

                dataTable.forEach(function(d) {
                    let selectedRow = selectionRows.find(row => {
                        return row.coa == d.coa &&
                            row.coa_sub == d.coa_sub &&
                            row.financial_year == d.financial_year &&
                            row.financial_month == d.financial_month
                    });

                    if (!selectedRow) {
                        filtered.push(d)
                    }
                });

                return filtered;
            } else {
                return dataTable;
            }
        }

        function clearTableHtml() {
            $('.thead-budget-table .each-year').each(function() {
                $(this).remove();
            });

            $('.thead-budget-table .each-month').each(function() {
                $(this).remove();
            });

            $('tbody tr').each(function() {
                $(this).remove();
            });
        }

        function reloadTableAjax(data) {
            if (data) {
                $.ajax({
                    method: 'GET',
                    url: '/budget/plans',
                    dataType: 'json',
                    data: data,
                    success: function(result) {
                        let budgetPlans = result['budgetPlans'];

                        if (result ? result['isCanCreateBudget'] : false) {
                            // $('#button-plan-config').css('display', 'block')
                        }

                        dataTable = [];
                        if (budgetPlans) {
                            budgetPlans.forEach(function(d) {
                                if (d.budget_details) {
                                    d.budget_details.forEach(function(d) {
                                        d.coa_sub_name = d.chart_of_account_sub ? d
                                            .chart_of_account_sub.name : null
                                        d.coa_sub = d.coa_sub_id ?? null
                                        d.coa = d.chart_of_account_id ?? null
                                        d.coa_name = d.chart_of_account ? d
                                            .chart_of_account.name : null
                                        d.gl_code = d.chart_of_account ? d
                                            .chart_of_account.gl_code : null
                                        d.unit_name = d.business_unit ? d
                                            .business_unit.name : null
                                        d.site_name = d.business_site ? d
                                            .business_site.name : null
                                        d.financial_month = d.financial_month ? (d
                                            .financial_month < 10 ?
                                            `0${d.financial_month}` : d
                                            .financial_month) : null
                                        dataTable.push(d);
                                    })
                                }
                            });

                            reloadTable();
                        }
                    }
                });
            }
        }

        function appendTd(tbody, row, value) {
            let cell = document.createElement('td');
            cell.textContent = value;
            row.appendChild(cell);
            tbody.appendChild(row);
        }

        function appendCheckBox(tbody, row, item) {
            let cell = document.createElement('td');
            cell.innerHTML = `<td>
                        <input data-coa="${item.coa}"
                               data-financial-year="${item.financial_year}"
                               data-financial-month="${item.financial_month}"
                               data-coa-sub="${item.coa_sub}"
                               data-coa="${item.coa}"
                               class="checkbox-table" type="checkbox" id="sindicate-345">
                    </td>`;

            row.appendChild(cell);
            tbody.appendChild(row);
        }

        function appendTdWithChild(tbody, row, value) {
            let cell = document.createElement('td');
            cell.innerHTML = `<td class="r_head">
                                                <i class="icon-right-dir collapsed" data-collapse="hides"
                                                   onclick="collapseRow(this)"></i>
                                                <span class="acc-name">${value}</span>
                                                <i class="icon-chart-bar acc-chart hidden md:block"></i>
                                            </td>`;
            row.appendChild(cell);
            tbody.appendChild(row);
        }

        function addTbodyRowWithChild() {
            appendTdWithChild(tbody, row, (item.coa_name ?? '') + ' (' + (item.gl_code ?? '') + ')')
        }

        function addTbodyRow(tbody, groupedData, key) {
            let item = groupedData[key][0]
            let row = document.createElement('tr');
            let total = groupedData[key].reduce(function(s, a) {
                return s + (a.quantity * a.amount);
            }, 0);

            appendCheckBox(tbody, row, item);
            appendTd(tbody, row, item.gl_code ?? '-');
            appendTd(tbody, row, item.coa_name ?? '-');
            appendTd(tbody, row, item.unit_name ?? item.site_name ?? '-');
            appendTd(tbody, row, item.coa_sub_name ?? '-');
            appendTd(tbody, row, formatNumber(item.amount ?? 1));
            appendTd(tbody, row, formatNumber(total));

            period.forEach(function(value) {
                let cellValue = 0;
                let cellQty = 0;
                let note = '-';

                groupedData[key].forEach(function(item) {
                    if (value == `${item.financial_year}-${item.financial_month}`) {
                        cellValue = item.quantity * item.amount;
                        cellQty = item.quantity
                        note = item.note ?? '-'
                    }
                });

                appendTd(tbody, row, cellQty);
                appendTd(tbody, row, formatNumber(cellValue));
                appendTd(tbody, row, note);
            })
        }

        function getGroupData(dataTable, groupBys) {
            let updateKey = null
            groupedData = dataTable.reduce((result, item, i) => {
                let key = '';

                groupBys.forEach(function(d) {
                    key = key + (item[d] ?? '') + '-';
                });

                listPeriods[`${item.financial_year}-${item.financial_month}`] = null;
                if (!result[key]) {
                    result[key] = [];
                }

                const existingItemIndex = result[key].findIndex(function(d) {
                    return d.financial_year == item.financial_year &&
                        d.financial_month == item.financial_month &&
                        d.coa == item.coa && d.coa_sub == item.coa_sub &&
                        d.business_sites_id == item.business_sites_id &&
                        d.business_units_id == item.business_units_id;
                });

                if (existingItemIndex >= 0) {
                    result[key][existingItemIndex] = item;
                    updateKey = key;
                } else {
                    result[key].push(item);
                }

                if (existingItemIndex >= 0) {
                    if (result[key][i] ?? false) {
                        result[key][i]['amount'] = dataTable[dataTable.length - 1].amount ?? 0;
                    }
                }

                return result;
            }, []);

            if (updateKey) {
                groupedData[updateKey].map(function(d) {
                    d['amount'] = dataTable[dataTable.length - 1].amount ?? 0;
                    return d;
                });
            }

            return groupedData;
        }

        function getAllMonths(start, end) {
            const months = [];

            let currentDate = new Date(start);
            const endDate = new Date(end);

            while (currentDate <= endDate) {
                const year = currentDate.getFullYear();
                const month = (currentDate.getMonth() + 1)
                    .toString()
                    .padStart(2, '0');

                months.push(`${year}-${month}`);
                currentDate.setMonth(currentDate.getMonth() + 1);
            }

            return months;
        }

        function getRejectedBudgetPlans() {
            const entityId = $('#business_entities_id').val();
            const businessSiteId = $('#business_sites_id').val()

            if (entityId) {
                const payload = {
                    created_by: {{ $userId }},
                    business_entities_id: entityId,
                    business_sites_id: businessSiteId,
                    business_units_id: null,
                }

                // Check for existing rejected budget plans from the selected entity & site
                checkGridRejected(payload);
            }
        }

        function checkGridRejected(payload) {
            $.ajax({
                method: 'GET',
                url: '/budget/plans/reload-rejected',
                dataType: 'json',
                data: payload,
                success: function(result) {
                    dataTable = [];

                    if (result['data'].length) {
                        result['data'].forEach((item) => {
                            newItem = {
                                business_entities_id: item.business_entities_id,
                                business_sites_id: item.business_sites_id,
                                business_units_id: item.business_units_id,
                                coa_sub_name: item.coa_sub_name ?? null,
                                coa_name: item.coa_name,
                                gl_code: item.gl_code,
                                coa: item.coa_id,
                                coa_sub: item.coa_sub_id ? item.coa_sub_id : null,
                                unit_name: item.units_name,
                                site_name: item.sites_name,
                                financial_month: item.month < 10 ? `0${item.month}` : item.month,
                                financial_year: item.year,
                                quantity: item.qty,
                                amount: item.amount,
                                total: item.amount * item.qty,
                                note: item.note,
                                is_approve: 0,
                                category_id: item.category_id,
                                // expense_id: item.expense_id,
                            }

                            dataTable.push(newItem);
                        });

                        addSelection();
                    }
                },
            });
        }

        $(document).ready(function() {
            $('.select2').select2();
            $('[data-toggle="tooltip"]').tooltip();

            initBusinessEntitySelect2();
            initBusinessSiteSelect2();
            initBusinessUnitSelect2();
            initChartOfAccountSelect2();
            initSubChartOfAccountSelect2();
            initBudgetPlansDataTable();

            $('#financial_year').datepicker({
                uiLibrary: 'bootstrap4',
                format: "yyyy", // Set the date format to show only the year
                startView: "years", // Set the starting view to years
                minViewMode: "years", // Set the minimum view to years
                autoclose: true,
                defaultViewDate: {
                    year: currentYear
                }
            });

            $('#financial_month').datepicker({
                uiLibrary: 'bootstrap4',
                format: "mm", // Set the date format to show month and year
                startView: "months", // Set the starting view to months
                minViewMode: "months", // Set the minimum view to months
                autoclose: true,
                defaultViewDate: {
                    year: currentYear,
                    month: '04'
                }
            });

            let $businessEntitiesSelect = $('#business_entities_id');
            let previousEntitiValue = $('#business_entities_id').val();
            $businessEntitiesSelect.on('change', function(e) {
                // If the table is not empty, show a warning
                if (dataTable.length) {
                    swal({
                        title: 'change business entities, list of data table will disappear',
                        text: 'are you sure ?',
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((result) => {
                        // If the changes confirmed, reset the table
                        if (result) {
                            dataTable = [];
                            previousEntitiValue = $businessEntitiesSelect.val();
                            $('#business_sites_id').val(null).trigger('change');
                            $('#business_sites_id').empty();
                            $('#coa').val(null).trigger('change');
                            $('#coa').empty();
                            reloadTable();
                            clearFormEntry();
                            initBusinessSiteSelect2();
                            initChartOfAccountSelect2();
                        } else {
                            // If it's canceled, set back to the previous value
                            $businessEntitiesSelect.val(previousEntitiValue).trigger(
                                'change.select2');
                        }
                    });
                } else {
                    previousEntitiValue = $businessEntitiesSelect.val();

                    $('#business_sites_id').val(null).trigger('change');
                    $('#business_sites_id').empty();
                    initBusinessSiteSelect2();

                    $('#coa').val(null).trigger('change');
                    $('#coa').empty();
                    initChartOfAccountSelect2();
                }
            });

            let $businessSitesSelect = $('#business_sites_id');
            let previousSiteValue = $('#business_sites_id option:selected').text();
            $businessSitesSelect.on('change', function(e) {
                // If the table is not empty, show a warning
                if (dataTable.length) {
                    swal({
                        title: 'change business sites, list of data table will disappear',
                        text: 'are you sure ?',
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((result) => {
                        // If the changes confirmed, reset the table
                        if (result) {
                            dataTable = [];
                            previousSiteValue = $businessSitesSelect.val();

                            $('#business_units_id').val(null).trigger('change');
                            $('#business_units_id').empty();
                            reloadTable();
                            clearFormEntry();
                            initBusinessUnitSelect2();

                            $('#coa').val(null).trigger('change');
                            $('#coa').empty();
                            initChartOfAccountSelect2();

                            getRejectedBudgetPlans();
                        } else {
                            // If it's canceled, set back to the previous value
                            $businessSitesSelect.val(previousSiteValue).trigger('change.select2');
                        }
                    });
                } else {
                    previousSiteValue = $businessSitesSelect.val();

                    $('#business_units_id').val(null).trigger('change');
                    $('#business_units_id').empty();
                    initBusinessUnitSelect2();

                    $('#coa').val(null).trigger('change');
                    $('#coa').empty();
                    initChartOfAccountSelect2();

                    getRejectedBudgetPlans();
                }
            });

            let $businessUnitsSelect = $('#business_units_id');
            let previousUnitValue = $('#business_units_id option:selected').text();
            $businessUnitsSelect.on('change', function(e) {
                // Do something
            });

            $('#coa').on('change', function() {
                // Reset & refresh sub chart of accounts options
                $('#coa_sub').val(null).trigger('change');
                $('#coa_sub').empty();
                initSubChartOfAccountSelect2();
                getDefaultSubCoaOption();
            });

            $('#editCoaId').on('change', function() {
                // Reset & refresh sub chart of accounts options
                $('#editSubCoaId').val(null).trigger('change');
                $('#editSubCoaId').empty();
                initEditSubChartOfAccountSelect2(dataTableRowToEdit);
                getDefaultEditSubCoaOption();
            });

            $('#category_id').change(function() {
                // Reset & refresh chart of accounts options
                $('#coa').val(null).trigger('change');
                $('#coa').empty();
                initChartOfAccountSelect2();

                // Reset & refresh expense category options
                /* $.ajax({
                    method: 'get',
                    url: '/budget/get-expense-by-category',
                    dataType: 'html',
                    data: {
                        category_id: $('#category_id').val()
                    },
                    success: function(result) {
                        $('#expense_id').html(result);
                    }
                }); */
            });

            $(document).on('click', '#select-all-checkbox', function(e) {
                const table_id = $(this).data('table-id');
                const isChecked = $(this).is(':checked');
                const dataTableRecent = $('#budget-plan-table').DataTable();

                dataTableRecent.rows().every(function() {
                    const data = this.data();
                    const $row = $(this.node());
                    const $checkbox = $row.find('.row-checkbox');
                    $checkbox.prop('checked', isChecked);

                    if (isChecked) {
                        if (!checkAll.length) {
                            checkAll.push({
                                coa: data.coa,
                                category_id: data.category_id,
                                // expense_id: data.expense_id,
                                business_units_id: data.business_units_id,
                                year: data.financial_year,
                                month: data.financial_month
                            });
                            itemBudgetPlan.push(data);
                        }

                        const dataExists = checkAll.find((item) => {
                            return item.coa === data.coa &&
                                item.category_id === data.category_id &&
                                // item.expense_id === data.expense_id &&
                                item.business_units_id === data.business_units_id &&
                                item.year === data.financial_year &&
                                item.month === data.financial_month
                        });

                        if (!dataExists) {
                            checkAll.push({
                                coa: data.coa,
                                category_id: data.category_id,
                                // expense_id: data.expense_id,
                                business_units_id: data.business_units_id,
                                year: data.financial_year,
                                month: data.financial_month
                            });
                            itemBudgetPlan.push(data);
                        }
                    };

                    if (!isChecked) {
                        checkAll = checkAll.filter((item) => {
                            return item.coa !== data.coa &&
                                item.category_id !== data.category_id &&
                                // item.expense_id !== data.expense_id &&
                                item.business_units_id !== data.business_units_id &&
                                item.year !== data.financial_year &&
                                item.month !== data.financial_month;
                        });

                        itemBudgetPlan = itemBudgetPlan.filter((item) => {
                            return item.coa !== data.coa &&
                                item.category_id !== data.category_id &&
                                // item.expense_id !== data.expense_id &&
                                item.business_units_id !== data.business_units_id &&
                                item.financial_year !== data.financial_year &&
                                item.financial_month !== data.financial_month;
                        });
                    }
                });
            });

            $(document).on('click', '.row-checkbox', function() {
                const dataTableRecent = $('#budget-plan-table').DataTable();
                const $row = $(this).closest('tr');
                const isChecked = $(this).is(':checked');
                const $checkbox = $row.find('.row-checkbox');
                const data = dataTableRecent.row($row).data();
                $checkbox.prop('checked', isChecked);

                if (isChecked) {
                    if (!checkAll.length) {
                        checkAll.push({
                            coa: data.coa,
                            category_id: data.category_id,
                            // expense_id: data.expense_id,
                            business_units_id: data.business_units_id,
                            year: data.financial_year,
                            month: data.financial_month
                        });
                        itemBudgetPlan.push(data);
                    }

                    if (!checkAll.find((item) => item.coa === data.coa &&
                            item.category_id === data.category_id &&
                            // item.expense_id === data.expense_id &&
                            item.business_units_id === data.business_units_id &&
                            item.year === data.financial_year &&
                            item.month === data.financial_month
                        )) {
                        checkAll.push(data.coa);
                        itemBudgetPlan.push(data);
                    }
                };
                if (!isChecked) {
                    checkAll = checkAll.filter((item) => item.coa !== data.coa &&
                        item.category_id !== data.category_id &&
                        // item.expense_id !== data.expense_id &&
                        item.business_units_id !== data.business_units_id &&
                        item.year !== data.financial_year &&
                        item.month !== data.financial_month
                    );

                    itemBudgetPlan = itemBudgetPlan.filter((item) => item.coa !== data.coa &&
                        item.category_id !== data.category_id &&
                        // item.expense_id !== data.expense_id &&
                        item.business_units_id !== data.business_units_id &&
                        item.financial_year !== data.financial_year &&
                        item.financial_month !== data.financial_month
                    );
                }
            });

            $('#budget-plan-table tbody').on('click', '#insert-btn ', function(e) {
                e.preventDefault();
                swal({
                    title: `save new item`,
                    text: ' are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        $(this).closest('tr').addClass('selected');
                        let data = table.row($(this).closest('tr')).data();

                        const payload = {
                            quantity: data.quantity,
                            amount: data.amount,
                            business_entities_id: data.business_entities_id,
                            business_sites_id: data.business_sites_id,
                            business_units_id: data.business_units_id,
                            chart_of_account_id: data.coa,
                            coa_sub_id: data.coa_sub,
                            financial_month: data.financial_month,
                            financial_year: data.financial_year,
                            note: data.note,
                            is_approve: 0,
                            category_id: data.category_id,
                            // expense_id: parseInt(data.expense_id),
                        };

                        $.ajax({
                            method: 'post',
                            url: '/budget/plans/insert-one',
                            dataType: 'json',
                            contentType: 'application/json',
                            data: JSON.stringify(payload),
                            success: function(result) {
                                if (result.success) {
                                    const newDataTable = dataTable.filter((item) => {
                                        return !(item.coa === data.coa &&
                                            item.category_id ===
                                            data.category_id &&
                                            // item.expense_id === data.expense_id &&
                                            item.business_units_id ===
                                            data.business_units_id &&
                                            item.financial_year ===
                                            data.financial_year &&
                                            item.financial_month ===
                                            data.financial_month
                                        );
                                    });
                                    dataTable = newDataTable;
                                    addSelection();
                                    toastr.success('save succeeded');
                                } else {
                                    toastr.error(result.msg);
                                }
                            },
                            error: function(e) {
                                console.error(e.responseText);
                            },
                        });
                    }
                });
            });

            $('#budget-plan-table tbody').on('click', '#edit-btn ', function(e) {
                // Add selected classes
                $('#budget-plan-table tbody tr').removeClass('selected');
                $(this).closest('tr').addClass('selected');

                // Get and save currently selected data
                dataTableRowToEdit = table.row($(this).closest('tr')).data();
                $('#textHidden').val(JSON.stringify(dataTableRowToEdit));

                initEditChartOfAccountSelect2(dataTableRowToEdit, dataTableRowToEdit.coa);
                initEditSubChartOfAccountSelect2(dataTableRowToEdit, dataTableRowToEdit.coa_sub);

                /* const optionSubCoa = document.createElement('option');
                optionSubCoa.value = data.coa_sub;
                optionSubCoa.textContent = data.coa_sub_name; */

                /* const selectElementSubCoa = document.querySelector('select[name="editSubCoaId"]');
                selectElementSubCoa.appendChild(optionSubCoa);
                selectElementSubCoa.value = data.coa_sub; */

                // $('#editSubCoaId').trigger('change');
                $('#editFinancialYear').val(dataTableRowToEdit.financial_year);
                $('#editFinancialMonth').val(dataTableRowToEdit.financial_month);
                $('#editQty').val(dataTableRowToEdit.quantity);
                $('#editAmount').val(dataTableRowToEdit.amount);
                $('#editNote').val(dataTableRowToEdit.note);

                dataTableClone = dataTable.filter((item) => {
                    return !(
                        item.coa === dataTableRowToEdit.coa &&
                        // item.expense_id === dataTableRowToEdit.expense_id &&
                        item.category_id === dataTableRowToEdit.category_id &&
                        item.business_units_id === dataTableRowToEdit.business_units_id &&
                        item.financial_year === dataTableRowToEdit.financial_year &&
                        item.financial_month === dataTableRowToEdit.financial_month
                    );
                });

                $('#editModal').modal('show');
            });

            $('#editModal .close').on('click', function() {
                $('#editModal').modal('hide');
            });

            $('#closeModal').on('click', function() {
                $('#editModal').modal('hide');
            });

            $('.form-add-budget').on('input', '.form-amount', function() {
                // On input, display the plain numeric value
                const cleanedValue = cleanValue($(this).val());
                $(this).val(cleanedValue);
            });

            $('.form-add-budget').on('focus', '.form-amount', function() {
                // On focus, remove currency formatting to allow plain numeric input
                const cleanedValue = cleanValue($(this).val());
                $(this).val(cleanedValue);
            });

            $('.form-add-budget').on('blur', '.form-amount', function() {
                // On blur, format as currency
                const cleanedValue = parseFloat(cleanValue($(this).val())) || 0;
                const formattedValue = formatCurrency(cleanedValue);
                $(this).val(formattedValue);
            });

            $('#saveChanges').click(function() {
                let updatedData = $('#editForm').serializeArray().reduce(function(obj, item) {
                    obj[item.name] = item.value;
                    return obj;
                }, {});

                let dataOld = JSON.parse($('#textHidden').val());
                dataOld.amount = updatedData.amount;
                dataOld.coa = updatedData.editCoaId;
                dataOld.financial_year = updatedData.financial_year;
                dataOld.financial_month = updatedData.editFinancialMonth;
                dataOld.quantity = updatedData.qty;
                dataOld.coa_sub = updatedData.editSubCoaId;
                dataOld.note = updatedData.editNote;

                let rowIndex = table.row('.selected').index(); // this return undefned
                let rowData = table.row(rowIndex).data();
                let coaName = '';
                let glCode = '';

                const coaNameGlCode = $('#editCoaId').select2('data')[0].text;
                const matches = coaNameGlCode.match(/^(.+?)\s*\(([^)]+)\)$/);

                if (matches) {
                    coaName = matches[1].trim();
                    glCode = matches[2].trim();
                }

                if (isEditedCoaHasSub && !updatedData.editSubCoaId) {
                    swal({
                        title: 'Please select sub COA',
                        text: '',
                        icon: 'info',
                        dangerMode: true,
                    });
                    return false;
                }

                const coaAlreadyExists = dataTableClone.find((item) => {
                    return (
                        item.coa === updatedData['editCoaId'] &&
                        item.financial_year === updatedData['editFinancialYear'] &&
                        item.financial_month === updatedData['editFinancialMonth']
                    )
                });

                if (coaAlreadyExists) {
                    swal({
                        title: `Cannot change to this coa, ${coaName} coa already exist`,
                        text: '',
                        icon: 'warning',
                        dangerMode: true,
                    })
                    return false;
                }

                dataTableClone.push(dataOld);

                let formattedAmount = new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format($('#editAmount').val());

                dataTable = dataTableClone;

                dataTable.sort((x, y) => {
                    // Sort by month if years are the same
                    if (x.financial_year === y.financial_year) {
                        return x.financial_month - y
                            .financial_month;
                    }
                    // Otherwise sort by year
                    return x.financial_year - y.financial_year;
                });

                addSelection();

                $('#editModal').modal('hide');
            });

            $('#budget-plan-table tbody').on('click', '#delete-btn ', function(e) {
                e.preventDefault();

                $(this).closest('tr').addClass('selected');
                let data = table.row($(this).closest('tr')).data();
                const unitOrSite = data.unit_name ?? data.site_name;

                swal({
                    title: `delete coa ${data.coa_name} - ${data.financial_year} - ${data.financial_month} - ${unitOrSite}`,
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        const newDataTable = dataTable.filter((item) => {
                            return !(
                                item.coa === data.coa &&
                                item.category_id === data.category_id &&
                                // item.expense_id === data.expense_id &&
                                item.business_units_id === data.business_units_id &&
                                item.financial_year === data.financial_year &&
                                item.financial_month === data.financial_month
                            );
                        });

                        dataTable = newDataTable;
                        addSelection();
                    }
                });
            });

            $('#saveAll').click(function(e) {
                e.preventDefault();

                if (!checkAll.length) {
                    toastr.info('please select item budget plan');
                    return false;
                }

                swal({
                    title: 'save selected budget plan',
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        // @note: To be confirmed, can we have multiple departments at one creation
                        /* itemBudgetPlans = itemBudgetPlan.map((item) => {
                            item['category_id'] = $('#category_id').val();
                            return item;
                        }); */

                        itemBudgetPlans = itemBudgetPlan;

                        $.ajax({
                            method: 'post',
                            url: '/budget/plans/insert-bulk',
                            dataType: 'json',
                            contentType: 'application/json',
                            data: JSON.stringify({
                                budget_details: itemBudgetPlans
                            }),
                            success: function(result) {
                                const data = dataTable.filter((item) =>
                                    !itemBudgetPlan.some((other) => {
                                        return (
                                            other.coa == item.coa &&
                                            other.category_id ==
                                            item.category_id &&
                                            // other.expense_id == item.expense_id &&
                                            other.financial_year ==
                                            item.financial_year &&
                                            other.financial_month ==
                                            item.financial_month
                                        );
                                    })
                                );

                                dataTable = (dataTable.length == itemBudgetPlan
                                    .length) ? [] : data;

                                reloadTable();

                                itemBudgetPlan = [];
                                toastr.success('save succeeded');
                            },
                            error: function(e) {
                                console.error(e.responseText);
                            },
                        });
                    }
                });
            });

            $('#deleteAll').click(function(e) {
                if (!checkAll.length) {
                    toastr.info('please select item budget plan');
                    return false;
                }

                e.preventDefault();

                swal({
                    title: 'delete selected budget plan',
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        const data = dataTable.filter((item) =>
                            !itemBudgetPlan.some((other) => {
                                return (
                                    other.coa == item.coa &&
                                    other.category_id == item.category_id &&
                                    // other.expense_id == item.expense_id &&
                                    other.financial_year == item.financial_year &&
                                    other.financial_month == item.financial_month
                                );
                            })
                        );

                        dataTable = data;
                        addSelection();
                    }
                });
            });

            if (budgetPlans) {
                budgetPlans.forEach(function(d) {
                    if (d.budget_details) {
                        d.budget_details.forEach(function(d) {
                            d.coa_sub_name = d.chart_of_account_sub ?
                                d.chart_of_account_sub.name : null;
                            d.coa_sub = d.coa_sub_id ?? null;
                            d.coa = d.chart_of_account_id ?? null;
                            d.coa_name = d.chart_of_account ? d.chart_of_account.name : null;
                            d.gl_code = d.chart_of_account ? d.chart_of_account.gl_code : null;
                            d.unit_name = d.business_unit ? d.business_unit.name : null;
                            d.site_name = d.business_site ? d.business_site.name : null;
                            d.financial_month = d.financial_month ?
                                (d.financial_month < 10 ?
                                    `0${d.financial_month}` :
                                    d.financial_month) :
                                null;
                            dataTable.push(d);
                        });
                    }
                });

                $('#budget-plan-table').on('click', 'tr.group', function() {
                    $(this).nextUntil('.group').toggle();
                    table.draw(false);
                });

                table.on('click', 'tbody tr', function(e) {
                    e.currentTarget.classList.toggle('selected');
                });
            }

            $(document).on('click', '.create-budget-plan', function(e) {
                const id = this.id
                if (id == 'add-selection') {
                    let data = getAllInput();
                    if (data) {
                        dataTable.push(data);
                        addSelection();
                        toastr.info('Add budget plan successfully');
                    }
                } else if (id == 'new-selection') {
                    let year = $('#financial_year').val();
                    let month = $('#financial_month').val();

                    if (!$('#business_entities_id ').val().length ||
                        // !$('#expense_id').val().length ||
                        !$('#business_sites_id ').val().length ||
                        !$('#coa ').val().length || !cleanValue($('#amount').val()).length ||
                        !$('#quantity').val().length
                    ) {
                        swal({
                            title: 'Please fill entities, sites, units, expense, coa, amount, qty completed',
                            text: '',
                            icon: 'info',
                            dangerMode: true,
                        });
                        return false;
                    }

                    if (isCoaHasSub && !$('#coa_sub').val()) {
                        swal({
                            title: 'Please select sub COA',
                            text: '',
                            icon: 'info',
                            dangerMode: true,
                        });
                        return false;
                    }

                    $.ajax({
                        method: 'GET',
                        url: '/budget/plans/already-insert',
                        dataType: 'json',
                        contentType: 'application/json',
                        data: {
                            business_entities_id: $('#business_entities_id ').val(),
                            business_sites_id: $('#business_sites_id').val(),
                            business_units_id: $('#business_units_id').val(),
                            chart_of_account_id: $('#coa').val(),
                            coa_sub_id: $('#coa_sub').val(),
                            // category_id: $('#categoryId').val(),
                            category_id: $('#category_id').val(),
                            // expense_id: $('#expense_id').val(),
                            financial_year: year,
                            financial_month: month,
                        },
                        success: function(result) {
                            if (result.data) {
                                swal({
                                    title: `${$('#coa option:selected').text() } already input`,
                                    text: '',
                                    icon: 'info',
                                    dangerMode: true,
                                });
                            } else {
                                let data = getAllInput();
                                data.category_id = $('#category_id').val();

                                if (data) {
                                    dataTable.push(data);
                                    addSelection();
                                    toastr.info('Add budget plan successfully');
                                }
                            }
                        },
                    });
                } else if (id == 'clear-selection') {
                    dataTable = [];
                    reloadTable()
                    toastr.info('Clear budget plan successfully');
                } else if (id == 'delete-selection') {
                    dataTable = removeDataTableBySelections();
                    reloadTable();
                    toastr.info('Delete budget plan successfully');
                } else if (id == 'submit-selection') {
                    $.ajax({
                        method: 'POST',
                        url: '/budget/plans/create',
                        dataType: 'json',
                        data: {
                            'budget_details': dataTable
                        },
                        beforeSend: function(xhr) {
                            // __disable_submit_button(form.find('button[type="submit"]'));
                        },
                        success: function(result) {
                            if (result.success == true) {
                                toastr.success(result.msg);
                                location.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                }
            });

            $(document).on('click', '#approve-budget', function(e) {
                let url = "/budget/plans/show/modal/update-status";
                $.ajax({
                    method: 'POST',
                    url: url,
                    data: {
                        'budget_details': getApprovalData()
                    },
                    dataType: 'html',
                    success: function(result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });

            $(document).on('change', '.checkbox-table', function() {
                if (this.checked) {
                    let coa = $(this).data('coa');
                    let financialYear = $(this).data('financial-year');
                    let financialMonth = $(this).data('financial-month');
                    let coaSub = $(this).data('coa-sub');
                }
            });

            $('.yearpicker').datepicker({
                uiLibrary: 'bootstrap4',
                format: "yyyy", // Set the date format to show only the year
                startView: "years", // Set the starting view to years
                minViewMode: "years", // Set the minimum view to years
                autoclose: true,
                defaultViewDate: {
                    year: currentYear
                }
            });

            $('.month-datepicker').datepicker({
                uiLibrary: 'bootstrap4',
                format: "mm", // Set the date format to show month and year
                startView: "months", // Set the starting view to months
                minViewMode: "months", // Set the minimum view to months
                autoclose: true,
                defaultViewDate: {
                    year: currentYear,
                    month: '04'
                } // Adjust as needed
            });
        });
    </script>
@endsection
