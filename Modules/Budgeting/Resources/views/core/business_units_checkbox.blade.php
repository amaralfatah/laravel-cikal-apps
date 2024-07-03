<div>
    <div class=" row col-md-12 sub-title split-units" data-id="title" hidden>
        Split bill
    </div>

    {{-- @if (!empty($unitWithBudget)) --}}
    {{-- @foreach ($unitWithBudget ?? [] as $unit) --}}
    @if (!empty($unitsPerSite))
        @foreach ($unitsPerSite ?? [] as $unit)
            <div class="row col-md-12 margin-bottom-20 split-units" data-id="{{ $unit['id'] }}" hidden>
                <div class="row col-md-12">
                    <div class="row col-md-12 no-padding" style="margin-bottom: 40px;">
                        <div class="col-md-6">
                            <div class="col-md-12 no-padding">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('business_units_id', __('Request for unit') . ':') !!}
                                            {!! Form::select('business_units_id', [], null, [
                                                'class' => 'form-control select2 ',
                                                'disabled',
                                                'style' => 'width: 100%;',
                                                'placeholder' => $unit['name'],
                                            ]) !!}
                                        </div>
                                    </div>
                                    <input type="hidden" data-id="{{ $unit['id'] }}" name="business_units_id"
                                        id="business_units_id" value="{{ $unit['id'] }}">
                                </div>
                            </div>
                            <div class="col-md-6">

                                <div class="form-group">
                                    <div>
                                        {!! Form::label('coa', __('COA Budget Plan') . ':') !!}
                                        {{-- {!! Form::select('coa', $unit['budgets'] ?? [], null, [ --}}
                                        {{-- {!! Form::select('coa', $unit['budgets'] ?? [], $unit['coa_id'], [ --}}
                                        {{-- {!! Form::select('coa', $coaAllSite ?? [], count($coaAll) == 1 ? $coaAll[0]['id'] : $unit['coa_id'], [ --}}
                                        {!! Form::select('coa', $coaAllSite ?? [], count($coaAll) == 1 ? $coaAll[0]['id'] : $unit['coa_id'], [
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
                                        {!! Form::select(
                                            'coa_sub',
                                            $coaSubAllSite,
                                            count($coaSubAllSite) == 1 ? $coaSubAll[0]['id'] : $unit['coa_sub_id'],
                                            [
                                                'class' => 'form-control select2',
                                                'style' => 'width: 100%;',
                                                'data-id' => $unit['id'],
                                                'placeholder' => __('Sub chart of account'),
                                            ],
                                        ) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="unplan-form" hidden>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('request_coa', __('Unplan COA') . ':') !!}
                                        <div>
                                            {{-- {!! Form::select('request_coa', $coa, null, [ --}}
                                            {!! Form::select('request_coa', $coaAllSite, null, [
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
                                            'class' => 'form-control form-amount',
                                            'style' => 'width: 100%; ',
                                            'required',
                                            'placeholder' => __('Amount'),
                                            'data-unit-id' => $unit['id'],
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('quantity', __('Quantity') . ':') !!}
                                    {!! Form::text('quantity', null, [
                                        'class' => 'form-control',
                                        'required',
                                        'placeholder' => __('Quantity'),
                                        'data-unit-id' => $unit['id'],
                                    ]) !!}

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
                                            'data-unit-id' => $unit['id'],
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
</div>

<script src="{{ asset('js/app.js?v=' . $asset_v) }}"></script>
{{-- <script src="{{ asset('css/app.css?v=' . $asset_v) }}"></script> --}}
<script>
    $('.request-item').each(function(indexDiv, div) {
        console.log($(div).find('.input#is_unplan'))
        $(div).find('.input-icheck').each(function(index, el) {
            $(el).on('ifChecked', function(event) {
                getRequestCoa()
                $(div).find('.unplan-form').show();
            });
            $(el).on('ifUnchecked', function(event) {
                $(div).find('.unplan-form').hide();
            });

        });
    })

    // document.addEventListener('DOMContentLoaded', function() {
    //     // Correct the selector to include the dot (.) for class selection
    //     document.querySelectorAll('.form-amount').forEach((element) => {
    //         const unitId = element.getAttribute('data-unit-id');
    //         element.addEventListener('change', function() {
    //             console.log(`New Value for unit ${unitId}: ${element.value}`);
    //         });
    //     });
    // });
</script>
