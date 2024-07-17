@if ($approveBy == 'owner')
    {!! Form::label('owner', __('Set Budget Owner') . ':') !!}
    {!! Form::select('owner[]', $budgetOwner, $recipients ?? null, [
        'class' => 'form-control col-md-12 select2',
        'style' => 'width: 100%;',
        'multiple',
        'id' => 'owner',
    ]) !!}
@elseif($approveBy == 'creator')
    {!! Form::label('creator', __('Set Budget Creator') . ':') !!}
    {!! Form::select('creator[]', $budgetOwner, $recipients ?? null, [
        'class' => 'form-control col-md-12 select2',
        'style' => 'width: 100%;',
        'multiple',
        'id' => 'creator',
    ]) !!}
@else
    {!! Form::label('requester', __('Set Budget Requester') . ':') !!}
    {!! Form::select('requester[]', $budgetOwner, $recipients ?? null, [
        'class' => 'form-control col-md-12 select2',
        'style' => 'width: 100%;',
        'multiple',
        'id' => 'requester',
    ]) !!}
@endif
