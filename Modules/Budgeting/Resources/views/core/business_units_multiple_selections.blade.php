<option value="" disabled>@lang("messages.please_select")</option>
@if(!empty($units))

        <div class="checkbox">
            <label>
                {!! Form::select('split_units[]', $units,  null, ['class' => 'form-control select2', 'multiple', 'required', 'style' => 'width: 100%;', 'id' => 'split_units']); !!}
            </label>
        </div>

@endif