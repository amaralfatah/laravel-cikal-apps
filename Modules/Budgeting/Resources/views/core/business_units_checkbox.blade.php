<div class="margin-top-20">
    <div id="title_split_bill" class="d-flex align-items-center margin-top-20">
        <div class="row col-md-12 sub-title split-units" data-id="title" hidden>
            Split bill
            <div class="row split-units" style="margin-top: 10px" id="total_amount_split" hidden><span
                    id="total_amount_span">Total Split Bill</span> </div>
        </div>
    </div>

    {{-- @if (!empty($unitWithBudget)) --}}
    {{-- @foreach ($unitWithBudget ?? [] as $unit) --}}
    @if (!empty($unitsPerSite))
        <div id="units-container">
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
                                        <input type="hidden" class="count_business_units" data-id="{{ $unit['id'] }}"
                                            name="count_business_units" id="count_business_units"
                                            value="{{ count($unitsPerSite) }}">
                                        <input type="hidden" class="business_unit_id" data-id="{{ $unit['id'] }}"
                                            name="business_units_id" id="business_units_id_{{ $unit['id'] }}"
                                            value="{{ $unit['id'] }}">
                                        <input type="hidden" class="share_rate_orig" data-id="{{ $unit['id'] }}"
                                            data-share_rate="{{ $unit['share_rate_orig'] }}"
                                            name="share_rate_orig_{{ $unit['id'] }}" id="share_rate_orig"
                                            value="{{ $unit['share_rate_orig'] }}">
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
                                                'disabled',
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
                                                    'disabled',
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

                                {{-- <div class="col-md-2" hidden>
                                    <div class="form-group" style="margin: 0px; margin-top: -12px; float: right ">
                                        <br>
                                        <label>
                                            {!! Form::checkbox('is_unplan', false, false, ['class' => 'form-control input-icheck', 'id' => 'is_unplan']) !!} {{ __('is unplan?') }}
                                        </label>
                                        @show_tooltip('Unplan budget request')
                                    </div>
                                </div> --}}


                            </div>
                            <div class="col-md-6">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('amount', __('Amount') . ':') !!}
                                            {{-- {!! Form::number('amount', '', [ --}}
                                            {!! Form::text('amount', '', [
                                                'class' => 'form-control form-amount',
                                                'style' => 'width: 100%; ',
                                                'required',
                                                'placeholder' => __('Amount'),
                                                'data-unit-id' => $unit['id'],
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 share_rate_dynamic_form" id="share_rate_dynamic" hidden>
                                    <div class="form-group">
                                        {!! Form::label('share_rate', __('Actual rate') . ':') !!}
                                        {!! Form::text('share_rate', $unit['share_rate'], [
                                            'class' => 'form-control form-share_rate_dynamic',
                                            'required',
                                            'disabled',
                                            'placeholder' => __('Actual rate'),
                                            'data-unit-id' => $unit['id'],
                                            'data-share_rate' => $unit['share_rate_orig'],
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-2 share_rate_form" id="share_rate_el" hidden>
                                    <div class="form-group">
                                        {!! Form::label('share_rate', __('Share rate') . ':') !!}
                                        {!! Form::text('share_rate', $unit['share_rate'], [
                                            'class' => 'form-control form-share_rate',
                                            'required',
                                            'disabled',
                                            'placeholder' => __('share_rate'),
                                            'data-unit-id' => $unit['id'],
                                            'data-share_rate' => $unit['share_rate_orig'],
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        {!! Form::label('quantity', __('Quantity') . ':') !!}
                                        {!! Form::text('quantity', null, [
                                            'class' => 'form-control form-quantity',
                                            'required',
                                            'disabled',
                                            'placeholder' => __('Quantity'),
                                            'data-unit-id' => $unit['id'],
                                        ]) !!}
                                    </div>
                                </div>
                                <div class=" col-md-10">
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
        </div>
    @endif
</div>

<script src="{{ asset('js/app.js?v=' . $asset_v) }}"></script>
{{-- <script src="{{ asset('css/app.css?v=' . $asset_v) }}"></script> --}}
<script type="text/javascript">
    $(document).ready(function() {
        // $('.request-item').each(function(indexDiv, div) {
        //     console.log($(div).find('.input#is_unplan'))
        //     $(div).find('.input-icheck').each(function(index, el) {
        //         $(el).on('ifChecked', function(event) {
        //             getRequestCoa()
        //             $(div).find('.unplan-form').show();
        //         });
        //         $(el).on('ifUnchecked', function(event) {
        //             $(div).find('.unplan-form').hide();
        //         });
        //     });
        // });

        $('#units-container').on('input change', '.form-amount', function() {
            const unitId = $(this).data('unit-id'),
                newValue = $(this).val(),
                amountHeader = cleanValue($('.form-amount-header').val())
            // console.log(`New Value for unit ${unitId}: ${newValue}`);
            let allAmountDetil = 0;

            $('#units-container .split-units').each(function() {
                const unitDiv = $(this),
                    unitId = unitDiv.data('id');

                if (!unitDiv.is(':visible')) {
                    return;
                }

                const countBusinessUnits = parseInt(
                    unitDiv.find(
                        '.count_business_units[data-id="' + unitId +
                        '"]').val()) || 0;
                const shareRateInput = unitDiv.find(
                        '.share_rate_orig[data-id="' + unitId + '"]'),
                    shareRate = parseFloat(shareRateInput.val()) || 0;

                const shareRateEl = unitDiv.find(
                        '.form-share_rate[data-unit-id="' + unitId +
                        '"]'),
                    amountInputEl = unitDiv.find(
                        '.form-amount[data-unit-id="' + unitId + '"]');

                const newAmountDetil = parseFloat(cleanValue(amountInputEl.val()));
            });

        });

        $('#units-container').on('input', '.form-amount', function() {
            // On input, display the plain numeric value            
            const cleanedValue = cleanValue($(this).val());
            $(this).val(cleanedValue);
        });

        $('#units-container').on('focus', '.form-amount', function() {
            // On focus, remove currency formatting to allow plain numeric input
            const cleanedValue = cleanValue($(this).val());
            $(this).val(cleanedValue);
        });

        $('#units-container').on('blur', '.form-amount', function() {
            const unitId = $(this).data('unit-id');
            let allAmountDetil = 0;

            $('#units-container .split-units').each(function() {
                const unitDiv = $(this),
                    unitId = unitDiv.data('id');

                if (!unitDiv.is(':visible')) {
                    return;
                }

                const countBusinessUnits = parseInt(
                    unitDiv.find(
                        '.count_business_units[data-id="' + unitId +
                        '"]').val()) || 0;
                const shareRateInput = unitDiv.find(
                        '.share_rate_orig[data-id="' + unitId + '"]'),
                    shareRate = parseFloat(shareRateInput.val()) || 0;

                const shareRateEl = unitDiv.find(
                        '.form-share_rate[data-unit-id="' + unitId +
                        '"]'),
                    amountInputEl = unitDiv.find(
                        '.form-amount[data-unit-id="' + unitId + '"]');

                const newAmountDetil = parseFloat(cleanValue(amountInputEl.val()));
                allAmountDetil += newAmountDetil;
            });

            const amountHeader = parseFloat(cleanValue($('.form-amount-header').val()));
            $('#total_amount_split').text(formatCurrency(allAmountDetil));

            if (allAmountDetil !== amountHeader) {
                $('#total_amount_split').css('color', 'red');
            } else {
                console.log('same');
                $('#total_amount_split').css('color', 'green');
            }

            // On blur, format as currency
            const cleanedValue = parseFloat(cleanValue($(this).val())) || 0;
            const formattedValue = formatCurrency(cleanedValue);
            $(this).val(formattedValue);
        });

        // const formatCurrency = (value) => {
        //     // Format number as currency
        //     return value.toLocaleString('id-ID', {
        //         style: 'currency',
        //         currency: 'IDR', // Adjust to your desired currency
        //         // minimumFractionDigits: 0,
        //         minimumFractionDigits: 2
        //     });
        // };

        function formatCurrency(value) {
            const number = parseFloat(value);
            if (isNaN(number)) return '';
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(number);
        }

        const cleanValue = (formattedValue) => {
            const cleanedString = formattedValue.replace(/[Rp.\s]/g, '');
            //.replace(/\./g, '').replace(',','.');
            return cleanedString;
            // return formattedValue.replace(/[^\d]/g, '');
            // let cleanedValue = formattedValue.replace(/[^\d,.-]/g, '');
            // if (cleanedValue.includes(',')) {
            //     cleanedValue = cleanedValue.replace(/,/g, '.').replace(/(?<=\.\d+)\./g, ',');
            // }
            // return cleanedValue.replace(/\.(?=\d{3,})/g, '');            
            // Remove any formatting to get a plain numeric value
            // return value.replace(/[^0-9,.-]/g, '').replace(',', '').replace('.', '');
        };



    });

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
