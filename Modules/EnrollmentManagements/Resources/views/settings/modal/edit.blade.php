<div class="modal-dialog" role="document">
    <div class="modal-content">

        {!! Form::open(['url' => action([\Modules\EnrollmentManagements\Http\Controllers\SettingsController::class, 'update'], ['id' => $record->id] ), 'method' => 'put', 'id' => 'student-grade-update' ]) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang( 'Student grade' )</h4>
        </div>

        <div class="modal-body">
            <div class="form-group">
                {!! Form::text('name', $record->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'Input name' )]); !!}
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">@lang( 'messages.save' )</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->

