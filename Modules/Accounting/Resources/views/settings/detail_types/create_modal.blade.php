<div class="modal fade" id="createAccountDetailModal" role="dialog" aria-labelledby="createAccountDetailModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createAccountDetailModalLabel">
                    {{ trans('accounting::lang.create') }} {{ trans_choice('accounting::lang.sub_parent_account', 1) }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('accounting/settings/detail_types/store') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="account_subtype_id"
                            class="control-label">{{ trans_choice('accounting::lang.parent_account', 1) }}</label>
                        <select name="account_subtype_id" id="account_subtype_id">
                            <!-- Select2 -->
                        </select>
                        @error('account_subtype_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="name">{{ trans('accounting::lang.name') }}</label>
                        <input class="form-control" type="text" name="name" id="name">
                    </div>
                    <div class="form-group">
                        <label for="accounting_code">{{ trans('accounting::lang.account_code') }}</label>
                        <input class="form-control" type="text" name="accounting_code" id="accounting_code">
                    </div>
                    <div class="form-group">
                        <label for="description">{{ trans('accounting::lang.description') }}</label>
                        <textarea class="form-control" type="text" name="description" id="description"></textarea>
                    </div>
                    <div class="form-group">
                        <div class="checkbox" style="margin: 0;">
                            <label style="display: flex; align-items: center; gap: 8px;">
                                <input class="input-icheck" name="active" type="checkbox">
                                {{ trans('accounting::lang.active') }}
                            </label>
                        </div>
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
