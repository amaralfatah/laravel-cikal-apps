<div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">

        {!! Form::open([
            'url' => action([\App\Http\Controllers\FTAController::class, 'changeStatus'], ['id' => $id]),
            'method' => 'put',
            'id' => 'fta_set_status',
        ]) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Set Status: {{ $query->budget_no }}</h4>
        </div>

        <div class="modal-body">
            <div class="form-group">
                {!! Form::select('status', $status, $query->ftaStatuses->status_id, [
                    'class' => 'form-control select2',
                    'style' => 'width:100%',
                    'id' => 'status',
                    'placeholder' => 'All',
                ]) !!}
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">@lang('messages.save')</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
<script>
    $('#status').select2();
</script>
