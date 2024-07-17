<option value="">@lang('messages.please_select')</option>
@if (!empty($expenseByCategories))
    @foreach ($expenseByCategories as $key => $value)
        <option value="{{ $key }}">{{ $value }}</option>
    @endforeach
@endif
