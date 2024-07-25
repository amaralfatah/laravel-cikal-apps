<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h5 class="modal-title" style="color: black; font-weight: bold;" id="editModalLabel">
                {{ __('Edit Chart of Account ID') . ' : ' . '#' . $coa['id'] }}
            </h5>
        </div>
        <div class="modal-body">
            <form id="editForm">
                <input type="hidden" name="coa_id" id="coa_id" value="{{ $coa['id'] }}">
                <input type="hidden" name="allow_manual" id="allow_manual" value="{{ $coa['allow_manual'] }}">
                <input type="hidden" name="parent_id" id="parent_id" value="{{ $coa['parent_id'] }}">
                <input type="hidden" name="opening_balance" id="opening_balance" value="{{ $coa['opening_balance'] }}">
                <di class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="coa_name">{{ __('Coa Name') }}</label>
                            <input type="text" class="form-control" id="coa_name" name="coa_name"
                                value="{{ $coa['name'] }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="gl_code">{{ __('GL code') }}</label>
                            <input type="text" class="form-control" id="gl_code" name="gl_code"
                                value="{{ $coa['gl_code'] }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="acc_code">{{ __('Accounting code') }}</label>
                            <input type="text" class="form-control" id="acc_code" name="acc_code"
                                value="{{ $coa['accounting_code'] }}">
                        </div>
                    </div>

                </di>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('account_type', __('Account Type') . ':') !!}
                                {!! Form::select('account_type', $account_types, $coa['account_type'], [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Account Type'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('account_sub_type', __('Account Sub Type') . ':') !!}
                                {!! Form::select('account_sub_type', $account_subtypes, $coa['account_subtype_id'], [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Account Sub Type'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('account_detail_type', __('Account Detail Type') . ':') !!}
                                {!! Form::select('account_detail_type', $account_detail_types, $coa['detail_type_id'], [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Account Detail Type'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('currency', __('Currency') . ':') !!}
                                {!! Form::select('currency', $currencies, $coa['currency_id'], [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Currency'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('payment_type', __('Payment Type') . ':') !!}
                                {!! Form::select('payment_type', $payment_types, $coa['payment_type_id'], [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Payment Type'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('entity_type', __('Entity Type') . ':') !!}
                                {!! Form::select(
                                    'entity_type',
                                    [\App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT, \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN],
                                    $coa->entity_type ?? null,
                                    [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'required',
                                        'placeholder' => __('Entity type'),
                                    ],
                                ) !!}
                            </div>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('groupCoa', __('Group') . ':') !!}
                                {!! Form::select('groupCoa', $group, $coa['group'], [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'id' => 'groupCoa',
                                    'placeholder' => __('Group'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="form-check">
                                {!! Form::checkbox('active', $coa['active'] == 1 ? 1 : 0, $coa->active == 1 ? true : false, [
                                    'class' => 'form-check-input',
                                    'id' => 'active',
                                    'enabled',
                                ]) !!}
                                {!! Form::label('active', __('Active'), ['class' => 'form-check-label']) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6s">
                        <div class="form-group">
                            {!! Form::label('note', __('Note') . ':') !!}
                            {!! Form::textarea('note', $coa['notes'], ['class' => 'form-control', 'rows' => 3]) !!}
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="saveChanges">{{ __('Save changes') }}</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
            {{-- <button type="button" class="btn btn-secondary" id="closeModal">{{ __('Close') }}</button> --}}
        </div>
    </div>
</div>

<script text="text/javascript">
    $(document).ready(function() {
        $('#saveChanges').click(function(e) {
            e.preventDefault();
            const form = $('#editForm'),
                data = form.serialize(),
                payload = {
                    coaId: $('#coa_id').val(),
                    parent_id: $('#parent_id').val(),
                    name: $('#coa_name').val(),
                    group: $('#groupCoa').val(),
                    gl_code: $('#gl_code').val(),
                    accounting_code: $('#acc_code').val(),
                    account_type: $('#account_type').val(),
                    account_subtype_id: $('#account_sub_type').val(),
                    detail_type_id: $('#account_detail_type').val(),
                    currency_id: $('#currency').val(),
                    opening_balance: $('#opening_balance').val(),
                    payment_type_id: $('#payment_type').val(),
                    allow_manual: $('#allow_manual').val(),
                    active: $('#active').is(':checked') ? 1 : 0,
                    entity_type: $('#entity_type').val(),
                    notes: $('#note').val(),
                    business_entities_id: null,
                    business_sites_id: null,
                    business_units_id: null,
                },
                coaId = payload.coaId;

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
        });

        $('#account_type').change(function() {
            const payload = {
                account_type: $('#account_type').val(),
            }

            $.ajax({
                url: `/accounting/settings/account_subtypes/search/${payload.account_type}`,
                method: 'GET',
                dataType: 'html',
                contentType: 'application/json',
                success: function(result) {
                    $('#account_sub_type').html(result)
                }
            });
        });

        $('#account_sub_type').change(function() {
            const payload = {
                id: $('#account_sub_type').val(),
            }

            $.ajax({
                url: `/accounting/settings/detail_types/search/${payload.id}`,
                method: 'GET',
                dataType: 'html',
                contentType: 'application/json',
                success: function(result) {
                    $('#account_detail_type').html(result)
                }
            });
        });

        $('#account_type').select2();
        $('#payment_type').select2();
        $('#account_sub_type').select2();
        $('#account_detail_type').select2();
        $('#currency').select2();
        $('#groupCoa').select2();
        $('#entity_type').select2();
    });
</script>
