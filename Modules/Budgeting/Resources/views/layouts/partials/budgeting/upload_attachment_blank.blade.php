<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" style="font-size: 1.25em;">{{ __('Upload LPK') }}</h4>
        </div>

        <div class="modal-body">
            <div class="row">
                <div class="col-md-12" style="font-size: 1.25em;">
                    <span>
                        <strong>
                            Please upload documents first
                        </strong>
                    </span>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            {{-- <button type="submit" class="btn btn-primary ladda-button" data-href="">@lang( 'messages.update' )</button> --}}
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
