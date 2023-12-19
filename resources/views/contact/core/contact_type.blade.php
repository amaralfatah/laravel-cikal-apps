<option value="">Add Vendor</option>
@if(!empty($vendor))
	@foreach($vendor as $key => $value)
		<option value="{{$key}}">{{$value}}</option>
	@endforeach
@endif