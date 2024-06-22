<div class="modal-dialog" role="document">
    <div class="modal-content">
        {!! Form::open([
            'url' => action([\Modules\Budgeting\Http\Controllers\BudgetingController::class, 'updateStatusPlan']),
            'method' => 'POST',
            'id' => 'update_status_plan',
        ]) !!}
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">{{ __('Edit Status') }}</h4>
        </div>

        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <strong>
                        {{ __('Description') }}:
                    </strong>
                    <span>
                        {{--							@if ($budgetApprovalHistories->count() == 1) --}}
                        {{--								{{$budgetApprovalHistories->desc}} --}}
                        {{--							@endif --}}
                    </span>
                </div>
            </div>
            <div class="row mt-15">
                <div class="col-md-12">
                    @if ($budgetApprovalHistories->count() == 1)
                        @foreach ($budgetApprovalHistories as $budgetApprovalHistory)
                            <div class="form-group">
                                {!! Form::label('status_id', __('sale.status') . ':*') !!}
                                {!! Form::select('status_id', $status, $budgetApprovalHistory->approval_by_budget_controller, [
                                    'class' => 'form-control select2',
                                    'data-rejected-id' => \App\Enums\ApprovalStatusEnum::REJECTED ?? 0,
                                    'required',
                                    'style' => 'width:100%',
                                    'placeholder' => __('messages.please_select'),
                                    'required',
                                    'id' => 'status_id',
                                ]) !!}
                            </div>

                            <div class="form-group" id ="note_box"
                                {{ $budgetApprovalHistory->approval_by_budget_controller == \App\Enums\ApprovalStatusEnum::REJECTED ? 'block' : 'hidden' }}>
                                {!! Form::label('note', __('Note') . ':*') !!}
                                {!! Form::textarea(
                                    'note',
                                    $budgetApprovalHistory->approval_by_budget_controller == \App\Enums\ApprovalStatusEnum::REJECTED
                                        ? $budgetApprovalHistory->note_history
                                        : '',
                                    [
                                        'style' => 'width: 100%;padding: 10px;border: 1px solid lightgrey;',
                                        'cols' => 50,
                                        'rows' => 10,
                                    ],
                                ) !!}
                            </div>
                        @endforeach
                    @else
                        <div class="form-group">
                            {!! Form::label('status_id', __('sale.status') . ':*') !!}
                            {!! Form::select('status_id', $status, null, [
                                'class' => 'form-control select2',
                                'data-rejected-id' => \App\Enums\ApprovalStatusEnum::REJECTED ?? 0,
                                'required',
                                'style' => 'width:100%',
                                'placeholder' => __('messages.please_select'),
                                'required',
                                'id' => 'status_id',
                            ]) !!}
                        </div>

                        <div class="form-group" id ="note_box" hidden>
                            {!! Form::label('note', __('Note') . ':*') !!}
                            {!! Form::textarea('note', '', [
                                'style' => 'width: 100%;padding: 10px;border: 1px solid lightgrey;',
                                'cols' => 50,
                                'rows' => 10,
                            ]) !!}
                        </div>
                    @endif

                </div>
            </div>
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

<script>
    $(document).ready(function() {

        $('form#update_status_plan').submit(function(e) {
            e.preventDefault();
            let updatedData = $('#update_status_plan').serializeArray().reduce(function(obj, item) {
                obj[item.name] = item.value;
                return obj;
            }, {});

            var form = $(this);
            let statusId = $('select#status_id').val();
            let note = $('#note').val();
            var data = form.serialize();
            let budgetApprovalHistories = @json($budgetApprovalHistories);
            const payload = {
                note: updatedData.note,
                type: null,
                status_id: statusId,
                budget_details: budgetApprovalHistories
            };

            $.ajax({
                method: 'POST',
                url: $(this).attr('action'),
                dataType: 'json',
                data: payload,
                beforeSend: function(xhr) {
                    __disable_submit_button(form.find('button[type="submit"]'));
                },
                success: function(result) {
                    if (result.success == true) {
                        $(this).modal('hide');
                        $('#status_modal').modal('hide');
                        // const filteredArray = tableConfig.filter((element, index) => index < 4)
                        // checkApprove();
                        // reloadTable(filteredArray)
                        toastr.success(result.msg);
                        // location.reload();
                    } else {
                        toastr.error(result.msg);
                        form.find('button[type="submit"]').attr('disabled', false);
                    }
                },
            });
        });

        $('select#status_id').change(function(e) {
            const value = $(this).val();
            const rejectedId = $(this).attr('data-rejected-id');

            if (value == rejectedId) {
                $('#note_box').show()
                $('#note').show()
            } else {
                $('#note_box').hide()
                $('#note').hide()
                $('#note').val('')
                $(this).val();
            }
        });
    });
</script>
