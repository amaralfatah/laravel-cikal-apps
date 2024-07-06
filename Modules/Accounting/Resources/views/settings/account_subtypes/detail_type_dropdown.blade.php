<option value="">@lang('messages.please_select')</option>
@if (!empty($account_detail_types))
    @foreach ($account_detail_types as $key => $value)
        <option value="{{ $key }}">{{ $value }}</option>
    @endforeach
@endif
