<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

	    {!! Form::open(['url' => action([\App\Http\Controllers\TreasuryController::class, 'update'], ['id' => $id, 'type' => $type]), 'method' => 'post', 'id' => 'treasury_set' ]) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	        <h4 class="modal-title">Set
		        @if($type == 'treasury')
                    Processing
		        @elseif($type == 'due_date_at')
                    Due
		        @elseif($type == 'payment_schedule')
			        Payment Schedule
                @endif Date</h4>
        </div>

        <div class="modal-body">
            <div class="row">
                <div class="col-sm-12">
                    @if($type == 'treasury')
                        <div class="form-group">
                        <label class="control-label"
                        for="processing_date">Processing Date At: </label>
	                        <input type="text"
                                class="form-control datepicker @error('processing_date') is-invalid @enderror"
                                name="processing_date"
                                id="processing_date" required>
                    </div>
                    @elseif($type == 'due_date')
                        <div class="form-group">
                            <label class="control-label"
                                   for="due_date_at">Due Date At: </label>
	                        <input type="text"
                                   class="form-control datepicker @error('due_date_at') is-invalid @enderror"
                                   name="due_date_at"
                                   id="due_date_at" required>
                        </div>
	                @elseif($type == 'payment_schedule')
		                <div class="form-group">
			                <label class="control-label"
			                       for="payment_schedule">Payment Schedule: </label>
			                <input type="text"
			                       class="form-control datepicker @error('payment_schedule') is-invalid @enderror"
			                       name="payment_schedule"
			                       id="payment_schedule" required>
                        </div>
                    @endif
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