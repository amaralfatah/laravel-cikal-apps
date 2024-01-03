<option value="">@lang("messages.please_select")</option>
@if(!empty($data))
    @foreach($data as $key => $value)
        <option value="{{$key}}">{{$value}}</option>
    @endforeach
@endif