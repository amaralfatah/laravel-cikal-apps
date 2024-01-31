<div class=" row col-md-12 sub-title split-units" data-id="title" hidden>
    Split bill
</div>

@if(!empty($unitWithBudget))
    @foreach($unitWithBudget ?? [] as $unit)
        <div class="row col-md-12 margin-bottom-20 split-units" data-id="{{$unit['id']}}" hidden>
            <div class="row col-md-12">
                <div class="row col-md-12 no-padding" style="margin-bottom: 40px;">
                    <div class="col-md-6">
                        <div class="col-md-12 no-padding">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('business_units_id', __('Request for unit') . ':') !!}
                                        {!! Form::select('business_units_id', [], null, ['class' => 'form-control select2 ','disabled', 'style' => 'width: 100%;', 'placeholder' => $unit['name']]); !!}
                                    </div>
                                </div>
                                <input type="hidden" data-id="{{$unit['id']}}" name="business_units_id"
                                       id="business_units_id" value="{{$unit['id']}}">
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('is_unplan', __('Is unplan') . ':') !!}
                                        {!! Form::select('is_unplan', [ '0' =>'No', '1' => 'Yes'], 0 , [
                                                'class' => 'form-control select2 is_unplan',
                                                'style' => 'width: 100%;',
                                                'data-id' => $unit['id'],
                                         ]); !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">

                            <div class="form-group">
                                <div>
                                    {!! Form::label('coa', __('COA Budget Plan') . ':') !!}
                                    {!! Form::select('coa', $unit['budget'] ?? [], null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'data-id' => $unit['id'],
                                        'required',
                                        'placeholder' => __('Charts Of Accounts'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('coa_sub', __('Budget Plan COA Detail') . ':') !!}
                                <div>
                                    {!! Form::select('coa_sub', [], null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'data-id' => $unit['id'],
                                        'placeholder' => __('Sub chart of account'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        <div class=" unplan-form" hidden>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('request_coa', __('Unplan COA') . ':') !!}
                                    <div>
                                        {!! Form::select('request_coa', $coa, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'data-id' => $unit['id'],
                                            'required',
                                            'placeholder' => __('Charts Of Accounts'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('request_coa_sub', __('Unplan COA detail') . ':') !!}
                                    <div>
                                        {!! Form::select('request_coa_sub', [], null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'data-id' => $unit['id'],
                                            'placeholder' => __('Sub chart of account'),
                                        ]) !!}
                                    </div>
                                </div>


                            </div>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('amount', __('Amount') . ':') !!}
                                    {!! Form::number('amount', '', [
                                        'class' => 'form-control',
                                        'style' => 'width: 100%;',
                                        'required',
                                        'placeholder' => __('Amount'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('quantity', __('Quantity') . ':') !!}
                                {!! Form::text('quantity', null, ['class' => 'form-control', 'required', 'placeholder' => __('Quantity')]) !!}

                            </div>
                        </div>
                        <div class=" col-md-12">
                            <div class="form-group">
                                {!! Form::label('desc', __('Description') . ':') !!}
                                <div style="height: 100px">
                                    {!! Form::textarea('desc', '', [
                                        'class' => 'form-control',
                                        'style' => 'width: 100%; height:100px;',
                                        'placeholder' => __('Description'),
                                    ]) !!}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif
