<div class="modal fade" id="createAccountSubtypeModal" role="dialog"
    aria-labelledby="createAccountSubtypeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createAccountSubtypeModalLabel">
                    {{ trans('accounting::lang.create') }} {{ trans_choice('accounting::lang.parent_account', 1) }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('accounting/settings/account_subtypes/store') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="account_type"
                            class="control-label">{{ trans_choice('accounting::general.account', 1) }}
                            {{ trans_choice('accounting::lang.type', 1) }} </label>
                        <select name="account_type" id="account_type">
                            @foreach ($account_types as $account_type)
                                <option value="{{ $account_type->id }}">{{ $account_type->name }}</option>
                            @endforeach
                        </select>
                        @error('account_type')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="name">{{ trans('accounting::lang.name') }}</label>
                        <input class="form-control" type="text" name="name" id="name">
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="accounting_code">{{ trans('accounting::lang.account_code') }}</label>
                        <input class="form-control" type="text" name="accounting_code" id="accounting_code">
                        @error('accounting_code')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="description">{{ trans('accounting::lang.description') }}</label>
                        <textarea class="form-control" type="text" name="description" id="description"></textarea>
                        @error('description')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <div class="checkbox" style="margin: 0;">
                            <label style="display: flex; align-items: center; gap: 8px;">
                                <input class="input-icheck" name="active" type="checkbox">
                                <span style="font-size: 14px;">{{ trans('accounting::lang.active') }}</span>
                            </label>
                        </div>
                        @error('active')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>