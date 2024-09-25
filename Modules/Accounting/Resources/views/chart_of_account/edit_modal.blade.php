<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h5 class="modal-title" style="color: black; font-weight: bold;" id="editModalLabel">
                {{ __('Edit Chart of Account ID') . ' : ' . '#' . $coa->id }}
            </h5>
        </div>
        <div class="modal-body">
            <form id="edit-form">
                {{-- COA ID --}}
                <input type="hidden" name="coa_id" id="coa_id" value="{{ $coa->id }}">

                {{-- Group & Account Type --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="group" class="control-label">Group</label>
                            <select name="group" id="group"
                                class="form-control select2 @error('group') is-invalid @enderror">
                                <option value="NERACA" @if (old('group', $coa->group) == 'NERACA') selected @endif>
                                    NERACA
                                </option>
                                <option value="P & L" @if (old('group', $coa->group) == 'P & L') selected @endif>
                                    P & L
                                </option>
                            </select>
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
                                        @if (old('account_type', $coa->account_type) == $account_type->id) selected @endif>
                                        {{ $account_type->name }}
                                    </option>
                                @endforeach
                            </select>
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
                        </div>
                    </div>
                </div>

                {{-- Name & Business Entity --}}
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name" class="control-label">
                                {{ trans_choice('accounting::lang.name', 1) }}
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $coa->name) }}"
                                class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Gl Code & Accounting Code --}}
                <div class="row" style="margin-top: 5px">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="accounting-code"
                                class="control-label">{{ trans_choice('accounting::general.accounting_code', 1) }}</label>
                            <input type="text" name="accounting_code" id="accounting-code"
                                value="{{ old('accounting_code', $coa->accounting_code) }}"
                                class="form-control @error('accounting_code') is-invalid @enderror" required>
                            @error('accounting_code')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="gl-code"
                                class="control-label">{{ trans_choice('accounting::general.gl_code', 1) }}</label>
                            <input type="text" name="gl_code" id="gl-code"
                                value="{{ old('gl_code', $coa->gl_code) }}"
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
                                <input id="all-entities" name="all_entities" type="checkbox" style="margin: 0;"
                                    @if (old('all_entities')) checked @endif>
                                <span>{{ trans('accounting::general.all_entities') }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="business_entities"
                                class="control-label">{{ trans_choice('accounting::general.business_entities', 1) }}</label>
                            <select name="business_entity[]" id="business-entity"
                                class="form-control select2 @error('business_entity') is-invalid @enderror" multiple>
                                @if (!empty($selected_business_entities))
                                    @foreach ($selected_business_entities as $selected_entity)
                                        <option value="{{ $selected_entity->id }}" selected>
                                            {{ $selected_entity->name }} - ({{ $selected_entity->alias }})
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="business_sites"
                                class="control-label">{{ trans_choice('accounting::general.business_sites', 1) }}</label>
                            <select name="business_sites[]" id="business-sites"
                                class="form-control select2 @error('business_sites') is-invalid @enderror" multiple>
                                @if (!empty($selected_business_sites))
                                    @foreach ($selected_business_sites as $selected_site)
                                        <option value="{{ $selected_site->id }}" selected>
                                            {{ $selected_site->name }} - ({{ $selected_site->alias }})
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Business Site & Dapartment --}}
                <div class="row" style="margin-top: 5px">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name" class="control-label">
                                {{ trans_choice('accounting::general.departments', 1) }}
                            </label>
                            <select name="departments[]" id="departments"
                                class="form-control select2 @error('business_entity') is-invalid @enderror" multiple>
                                @if (!empty($selected_departments))
                                    @foreach ($selected_departments as $selected_department)
                                        <option value="{{ $selected_department->id }}" selected>
                                            {{ $selected_department->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Entity Type & Manual Entry --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="currency-id" class="control-label">
                                {{ trans_choice('accounting::lang.currency', 1) }}
                            </label>
                            <select name="currency_id" id="currency-id"
                                class="form-control select2 @error('currency_id') is-invalid @enderror" required>
                                @php
                                    $defaultId = $coa->currency_id ?? '54';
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
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="allow-manual" class="control-label">
                                {{ trans_choice('accounting::general.manual_entries_allowed', 1) }}
                            </label>
                            <select name="allow_manual" id="allow-manual"
                                class="form-control select2 @error('allow_manual') is-invalid @enderror">
                                <option value="0" @if (old('allow_manual', $coa->allow_manual) == 0) selected @endif>
                                    {{ trans_choice('accounting::lang.no', 1) }}
                                </option>
                                <option value="1" @if (old('allow_manual', $coa->allow_manual) == 1) selected @endif>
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
                </div>

                {{-- Active --}}
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="form-check">
                                {!! Form::checkbox('active', $coa->active == 1 ? 1 : 0, $coa->active == 1 ? true : false, [
                                    'class' => 'form-check-input',
                                    'id' => 'active',
                                    'enabled',
                                ]) !!}
                                {!! Form::label('active', __('Active'), ['class' => 'form-check-label']) !!}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="notes"
                                class="control-label">{{ trans_choice('accounting::lang.note', 2) }}</label>
                            <textarea type="text" name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror"
                                style="margin-top: 0; resize: vertical;">{{ old('notes', $coa->notes) }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="save-changes">{{ __('Save changes') }}</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
        </div>
    </div>
</div>

<script text="text/javascript">
    @if (!empty($selected_business_sites))
        let businessSiteOptions = @json($selected_business_sites);
    @else
        let businessSiteOptions = [];
    @endif

    function initParentAccountSelect2() {
        const coaId = $('#coa_id').val();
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
                            exclude_id: coaId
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
        const coaId = $('#coa_id').val();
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
                            exclude_id: coaId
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

    function initBusinessEntity() {
        const businessEntity = $('#business-entity').val();
        const coaId = {{ $coa->id }};

        $('#business-entity').select2({
            width: '100%',
            placeholder: "Business Entity",
            multiple: true,
            allowClear: true,
            ajax: {
                url: `/accounting/business-entities/all`,
                dataType: 'json',
                method: 'GET',
                delay: 250,
                data: function(params) {
                    return {
                        coaId: coaId,
                    };
                },
                processResults: function(res) {
                    const results = (res.data || []).map(function(item) {
                        return {
                            id: item.id,
                            text: item.name
                        };
                    });

                    return {
                        results: results
                    };
                }
            }
        })

        initBusinessSites()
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

    function initBusinessSites() {
        const businessEntity = $('#business-entity').val();

        $('#business-sites').select2({
            width: '100%',
            placeholder: "Business Sites",
            multiple: true,
            allowClear: true,
            ajax: {
                url: `/accounting/business-entities/site-by-entities`,
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        business_entities: businessEntity,
                    };
                },
                processResults: function(res) {
                    const data = res.data || [];
                    businessSiteOptions = data;

                    const results = data.map(function(item) {
                        return {
                            id: item.id,
                            text: item.name + ' ' + `(${item.business_entity?.alias})`
                        };
                    });

                    return {
                        results: results
                    };
                }
            }
        })

        initBusinessUnits();
    }

    function initBusinessUnits() {
        const businessSites = $('#business-sites').val();
        if (businessSites) {
            $('#business-units').select2({
                width: '100%',
                placeholder: "Business Units",
                allowClear: true,
                multiple: true,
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

    function initDepartments() {
        $('#departments').select2({
            width: '100%',
            placeholder: "Departments",
            multiple: true,
            allowClear: true,
            ajax: {
                url: `/accounting/categories`,
                dataType: 'json',
                delay: 250,
                processResults: function(res) {
                    const results = (res.data || []).map(function(item) {
                        return {
                            id: item.id,
                            text: item.name
                        };
                    });

                    return {
                        results: results
                    };

                }
            }
        });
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
                disabled: true
            })
            $('#business-sites').select2({
                disabled: true
            })
        } else {
            $('#business-entity').select2({
                disabled: false
            })
            $('#business-sites').select2({
                disabled: false
            })
        }
    }

    function submitForm() {
        const form = $('#edit-form');
        const coaId = $('#coa_id').val();
        const payload = {
            coaId: coaId,
            group: $('#edit-form').find('#group').val(),
            account_type: $('#edit-form').find('#account-type').val(),
            parent_id: $('#edit-form').find('#parent-account').val(),
            sub_parent_id: $('#edit-form').find('#sub-parent-account').val(),
            name: $('#edit-form').find('#name').val(),
            gl_code: $('#edit-form').find('#gl-code').val(),
            accounting_code: $('#edit-form').find('#accounting-code').val(),
            currency_id: $('#edit-form').find('#currency-id').val(),
            allow_manual: $('#edit-form').find('#allow-manual').val(),
            active: $('#edit-form').find('#active').is(':checked') ? 1 : 0,
            notes: $('#edit-form').find('#notes').val(),
            business_entity: $('#edit-form').find('#business-entity').val(),
            business_sites: $('#edit-form').find('#business-sites').val(),
            business_units: $('#edit-form').find('#business-units').val(),
            departments: $('#edit-form').find('#departments').val(),
            all_entities: $('#edit-form').find('#all-entities').is(':checked') ? 1 : 0,

        };

        $.ajax({
            url: `/accounting/chart_of_account/${coaId}/update`,
            method: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function(result) {
                if (result.success) {
                    $('.coa_edit_modal').modal('hide');
                    window.location.href =
                        "{{ route('accounting.chart_of_account.index') }}";
                } else {
                    swal({
                        title: 'Update failed',
                        text: result.msg,
                        icon: 'warning',
                        dangerMode: true,
                    });
                }
            }
        });
    }

    $(document).ready(function() {
        initParentAccountSelect2();
        initSubParentAccountSelect2();
        initBusinessEntity()
        initDepartments();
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
            initBusinessSites()
        })

        $('#business-sites').on('change', function() {
            const businessUnits = $('#business-units').val(null);
            initBusinessUnits();
        })

        $('#has-opening-balance').on('change', toggleHasOpeningBalance);

        $('#all-entities').on('change', toggleHasAllEntities);

        $('#save-changes').click(function(e) {
            e.preventDefault();
            submitForm();
        });

        $('#edit-form').on('submit', function(e) {
            e.preventDefault();
            submitForm();
        });
    });
</script>
