<option value="">@lang("messages.please_select")</option>
@if(!empty($entities))
	@foreach($entities as $key => $value)
		<option value="{{$key}}">{{$value}}</option>
	@endforeach
@endif