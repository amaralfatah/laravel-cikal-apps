<div class="modal-dialog" role="document">
    <div class="modal-content">
        {!! Form::open([
            'url' => action('\Modules\Budgeting\Http\Controllers\BudgetingController@saveAttachments', [$budgetRequestId]),
            'method' => 'post',
            'id' => 'upload_attachments',
        ]) !!}
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h3 class="modal-title">{{ __('Upload LPK') }}</h3>
            <div>
                <span style="font-size: 1.5rem; font-weight: 600;">
                    @if (isset($noteIncomplete))
                        notes: {{ $noteIncomplete }}
                    @endif
                </span>
            </div>

        </div>

        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <strong>
                        {{ __('Description') }}:
                    </strong>
                    <span>
                        Upload LPK
                    </span>
                </div>
            </div>
            {!! Form::file('attachments[]', [
                'id' => 'attachments',
                'multiple',
                'accept' => implode(',', array_keys(config('constants.document_upload_mimes_types'))),
            ]) !!}
        </div>
        <div class="modal-footer">
            {{-- @if ($job_sheet->status->is_completed_status != 1)
					<button type="submit" class="btn btn-danger ladda-button update_status_button hide mark-as-complete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.add_parts_and_mark_complete' )</button>
				@endif


				<button type="submit" class="btn btn-success ladda-button update_status_button mark-as-incomplete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.save_and_add_parts' )</button> --}}
            <button type="submit" class="btn btn-primary ladda-button" data-href="">@lang('messages.update')</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}
    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
