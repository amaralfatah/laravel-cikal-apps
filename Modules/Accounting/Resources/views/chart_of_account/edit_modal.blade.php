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

                {{-- <input type="hidden" name="opening_balance" id="opening_balance" value="{{ $coa->opening_balance }}"> --}}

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

                {{-- Account Sub Type & Account Sub Type --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="account-subtype" class="control-label">
                                {{ trans_choice('accounting::general.account_subtype', 1) }}
                            </label>
                            <select name="account_subtype_id" id="account-subtype"
                                class="form-control select2 @error('account_subtype_id') is-invalid @enderror" required>
                                @if (!empty($selected_account_subtype))
                                    <option value="{{ $selected_account_subtype->id }}" selected>
                                        {{ $selected_account_subtype->name }}
                                    </option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="account-detail-type" class="control-label">
                                {{ trans_choice('accounting::general.account', 1) }}
                                {{ trans_choice('accounting::general.detail_type', 1) }}
                            </label>
                            <select name="detail_type_id" id="account-detail-type"
                                class="form-control select2 @error('detail_type_id') is-invalid @enderror" required>
                                @if (!empty($selected_account_detail_type))
                                    <option value="{{ $selected_account_detail_type->id }}" selected>
                                        {{ $selected_account_detail_type->name }}
                                    </option>
                                @endif
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Parent & Name --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="parent-account"
                                class="control-label">{{ trans_choice('accounting::lang.parent', 1) }}</label>
                            <select name="parent_id" id="parent-account"
                                class="form-control select2 @error('parent_id') is-invalid @enderror">
                                @if (!empty($selected_parent_account))
                                    <option value="{{ $selected_parent_account->id }}" selected>
                                        {{ $selected_parent_account->name }}
                                    </option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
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
                <div class="row">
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
                </div>

                {{-- Entity Type & Manual Entry --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="entity-type" class="control-label">Entity Type</label>
                            <select name="entity_type" id="entity-type"
                                class="form-control select2 @error('entity_type') is-invalid @enderror">
                                <option value="">Entity Type</option>
                                <option value="{{ \App\Enums\COAEnum::PT }}"
                                    @if (old('entity_type', $coa->entity_type) == \App\Enums\COAEnum::PT) selected @endif>
                                    {{ \App\Enums\COAEnum::PT }}</option>
                                <option value="{{ \App\Enums\COAEnum::YAYASAN }}"
                                    @if (old('entity_type', $coa->entity_type) == \App\Enums\COAEnum::YAYASAN) selected @endif>
                                    {{ \App\Enums\COAEnum::YAYASAN }}</option>
                            </select>
                            @error('entity_type')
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

                {{-- Currency --}}
                <div class="row">
                    <div class="col-md-12">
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
                </div>

                {{-- <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('payment_type', __('Payment Type') . ':') !!}
                                {!! Form::select('payment_type', $payment_types, $coa->payment_type_id, [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Payment Type'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div> --}}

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
            {{-- <button type="button" class="btn btn-secondary" id="closeModal">{{ __('Close') }}</button> --}}
        </div>
    </div>
</div>

<script text="text/javascript">
    function initAccountSubtypeSelect2() {
        const accountType = $('#account-type').val(); // @note: the 'ID' here is a key. e.g. 'asset', 'expense', etc

        if (accountType) {
            $('#account-subtype').select2({
                width: '100%',
                placeholder: "Account Sub Type",
                ajax: {
                    url: "/accounting/chart_of_account/get-account-subtype-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            account_type: accountType
                        };
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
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
            $('#account-subtype').prop('disabled', false);
        } else {
            $('#account-subtype').select2({
                width: '100%'
            });
            $('#account-subtype').val(null).trigger('change');
            $('#account-subtype').prop('disabled', true);
        }
    }

    function initAccountDetailTypeSelect2() {
        const accountSubtypeId = $('#account-subtype').val();

        if (accountSubtypeId) {
            $('#account-detail-type').select2({
                width: '100%',
                placeholder: "Account Detail Type",
                ajax: {
                    url: "/accounting/chart_of_account/get-account-detail-type-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            account_subtype_id: accountSubtypeId,
                        };
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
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
            $('#account-detail-type').prop('disabled', false);
        } else {
            $('#account-detail-type').select2({
                width: '100%'
            });
            $('#account-detail-type').val(null).trigger('change');
            $('#account-detail-type').prop('disabled', true);
        }
    }

    function initParentAccountSelect2() {
        const accountSubtypeId = $('#account-subtype').val();

        if (accountSubtypeId) {
            $('#parent-account').select2({
                width: '100%',
                placeholder: "Parent Account",
                allowClear: true,
                ajax: {
                    url: "/accounting/chart_of_account/get-parent-account-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            account_subtype_id: accountSubtypeId,
                        };
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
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
            $('#parent-account').prop('disabled', false);
        } else {
            $('#parent-account').select2({
                width: '100%'
            });
            $('#parent-account').val(null).trigger('change');
            $('#parent-account').prop('disabled', true);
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

    function submitForm() {
        const form = $('#edit-form');
        const coaId = $('#coa_id').val();
        const payload = {
            coaId: coaId,
            parent_id: $('#edit-form').find('#parent-account').val(),
            name: $('#edit-form').find('#name').val(),
            group: $('#edit-form').find('#group').val(),
            gl_code: $('#edit-form').find('#gl-code').val(),
            accounting_code: $('#edit-form').find('#accounting-code').val(),
            account_type: $('#edit-form').find('#account-type').val(),
            account_subtype_id: $('#edit-form').find('#account-subtype').val(),
            detail_type_id: $('#edit-form').find('#account-detail-type').val(),
            currency_id: $('#edit-form').find('#currency-id').val(),
            allow_manual: $('#edit-form').find('#allow-manual').val(),
            active: $('#edit-form').find('#active').is(':checked') ? 1 : 0,
            entity_type: $('#edit-form').find('#entity-type').val(),
            notes: $('#edit-form').find('#notes').val(),

            // @note: To be confirmed
            // opening_balance: $('#opening_balance').val(),
            // payment_type_id: $('#payment_type').val(),

            // @note: removed
            // business_entities_id: null,
            // business_sites_id: null,
            // business_units_id: null,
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
                        title: 'updated failed',
                        text: result.msg,
                        icon: 'warning',
                        dangerMode: true,
                    });
                }
            }
        });
    }

    $(document).ready(function() {
        initAccountSubtypeSelect2();
        initAccountDetailTypeSelect2();
        initParentAccountSelect2();
        toggleHasOpeningBalance();

        $('#account-type').on('change', function() {
            $('#account-subtype').val(null).trigger('change');
            initAccountSubtypeSelect2();
        });

        $('#account-subtype').on('change', function(event) {
            $('#account-detail-type').val(null).trigger('change');
            $('#parent-account').val(null).trigger('change');
            initAccountDetailTypeSelect2();
            initParentAccountSelect2();
        });

        $('#has-opening-balance').on('change', toggleHasOpeningBalance);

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
