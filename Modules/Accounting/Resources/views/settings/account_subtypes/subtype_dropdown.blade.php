<option value="">@lang('messages.please_select')</option>
@if (!empty($account_subtypes))
    @foreach ($account_subtypes as $key => $value)
        <option value="{{ $key }}">{{ $value }}</option>
    @endforeach
@endif
