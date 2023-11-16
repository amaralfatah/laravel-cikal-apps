<option value="">@lang("messages.please_select")</option>
@if(!empty($units))
	@foreach($units as $key => $value)
		<option value="{{$key}}">{{$value}}</option>
	@endforeach
@endif