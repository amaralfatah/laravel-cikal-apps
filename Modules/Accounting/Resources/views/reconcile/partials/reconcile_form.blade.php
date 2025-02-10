{{--accounting::reconcile.partials.reconcile_form--}}
<form action="{{ url('accounting/reconcile/start') }}" method="post">
    @csrf
    <input type="hidden"
           name="chart_of_account_name"
           v-model="chart_of_account_name"
           readonly
           class="form-control"
    >

    <div class="row">
        <div class="form-group col-4 pl-1">
            <strong>{{ trans('accounting::lang.which_account_to_reconcile') }}</strong>
            <small class="text-muted d-block">
                {{ trans('accounting::lang.only_balance_sheet_accounts') }}
            </small>
        </div>
    </div>

    <div class="row">
        @if (empty($only) || in_array('entity_type', $only))
            <div class="col-md-4">
                <div class="form-group">
                    {!! Form::mylabel('entity_type', __('Entity type') . ':') !!}
                    <div>
                        {!! Form::select(
                            'entity_type',
                            [\App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT, \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN],
                            $coa->entity_type ?? null,
                            ['class' => 'form-control select2', 'style' => 'width: 100%;', 'required', 'placeholder' => __('Entity type')],
                        ) !!}
                    </div>
                </div>
            </div>
        @endif
        <div class="form-group col-md-4">
            <select
                    class="form-control select2"
                    name="chart_of_account_id"
                    id="chart_of_account_id"
                    v-model="chart_of_account_id"
                    @change="onAccountChange($event.target.value)"
                    required
            >
                <option value="" disabled selected>{{ trans_choice('accounting::general.account', 1) }}</option>
                @foreach(['asset', 'liability', 'equity'] as $account_type)
                    <optgroup label="{{ ucfirst($account_type) }}">
                        @foreach ($chart_of_accounts->where('account_type', $account_type) as $key)
                            <option value="{{ $key->id }}">{{ $key->name }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            @error('chart_of_account_id')
            <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="form-group col-md-4">
            <select class="form-control select2 @error('chart_of_sub_account_id') is-invalid @enderror"
                    name="chart_of_sub_account_id"
                    id="chart_of_sub_account_id"
                    v-model="chart_of_sub_account_id"
            >
                <option value="" disabled selected>{{ trans_choice('accounting::general.sub_account', 1) }}</option>
                <template v-for="subAcc in subAccounts">
                    <option :value="subAcc.id" :key="subAcc.id"
                            v-html="subAcc.name + ' (' + subAcc.gl_code + ')'"></option>
                </template>
            </select>
            @error('chart_of_sub_account_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    </div>

    <div class="row">
        <div class="form-group col-4 pl-1">
            <label>{{ trans('accounting::lang.add_the_following_information') }}</label>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-4">
            <label for="opening_balance" class="control-label">{{ trans_choice('account.opening_balance', 1) }}</label>
            <input
                    class="form-control"
                    v-model="last_opening_balance"
                    type="text"
                    name="opening_balance"
                    id="opening_balance"
                    readonly
            >
            @error('opening_balance')
            <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="form-group col-md-4">
            <label for="ending_balance"
                   class="control-label">{{ trans_choice('accounting::lang.ending_balance', 1) }}</label>
            <input class="form-control" v-model="ending_balance" type="text" name="ending_balance" @input="formatAmount"
                   id="ending_balance">
            @error('ending_balance')
            <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="form-group col-md-4">
            <label for="ending_date"
                   class="control-label">{{ trans_choice('accounting::lang.ending_date', 1) }}</label>
            <input class="form-control datepicker" v-model="ending_date" type="text" name="ending_date"
                   id="ending_date">
            @error('ending_date')
            <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="form-group">
        <div class="btn-group float-right">
            <button type="button" class="btn btn-danger" @click="storeUndoReconciliation"
                    :disabled="chart_of_account.last_reconcile_transaction_id == null">
                {{ trans('accounting::lang.undo_last_reconciliation') }}
            </button>
            <button type="submit" class="btn btn-primary">
                {{ trans('accounting::lang.reconcile') }}
            </button>
        </div>
    </div>
</form>

