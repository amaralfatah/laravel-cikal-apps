<option value="">@lang("messages.please_select")</option>
@if(!empty($units))
	@foreach($units as $key => $value)
		<div class="checkbox">
			<label>
				{!! Form::checkbox(name: 'split_business_units[]', value: $key,options:[ 'class' => 'input-icheck']); !!} {{ $value }}
			</label>
		</div>
	@endforeach
@endif