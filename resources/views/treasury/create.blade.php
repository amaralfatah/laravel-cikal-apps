<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

        {!! Form::open(['url' => action([\App\Http\Controllers\TreasuryController::class, 'create'], ['id' => $id]), 'method' => 'post', 'id' => 'treasury_set' ]) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Set Processing Date</h4>
        </div>

        <div class="modal-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label class="control-label"
                        for="processing_date">Processing Date At: </label>
                        <input type="text" value="{{ date('Y-m-d') }}"
                                class="form-control datepicker @error('processing_date') is-invalid @enderror"
                                name="processing_date"
                                id="processing_date" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">@lang( 'messages.save' )</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->

<script src="{{ Module::asset('accounting:js/plugins/datepicker.custom.js') }}"></script>
<script>
    // $('#processing_date').datepicker();
</script>