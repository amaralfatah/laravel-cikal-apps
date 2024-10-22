<div class="row mt-15">
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label('status_id',  __('sale.status') . ':*') !!}
    		{!! Form::select('status_id', $status, $query ?  $query->status : null, ['class' => 'form-control select2', 'required', 'style' => 'width:100%', 'placeholder' => __('messages.please_select'), 'required', 'id' => 'status_id']); !!}
		</div>
	</div>
</div>
