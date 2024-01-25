<div class="modal-dialog modal-sm" role="document">
	<div class="modal-content">

		{!! Form::open(['url' => action([\App\Http\Controllers\AccountabilityController::class, 'update'], ['id' => $id]), 'method' => 'put', 'id' => 'accountability_set' ]) !!}

		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
						aria-hidden="true">&times;</span></button>
			<h4 class="modal-title">Input Actual</h4>
		</div>

		<div class="modal-body">
			<div class="row">
				<div class="col-sm-12">
					<div class="form-group">
						<label class="control-label"
						       for="processing_date">Actual: </label>
						<input type="text" value='{{ $actual ?? '' }}'
						       class="form-control @error('settlement_date') is-invalid @enderror"
						       name="actual_br"
						       id="actual_br" autofocus required>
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