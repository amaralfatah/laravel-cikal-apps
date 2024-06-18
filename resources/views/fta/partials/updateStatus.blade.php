    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">

            {{-- {!! Form::open([
            'url' => action([\App\Http\Controllers\FTAController::class, 'changeStatus'], ['id' => $id]),
            'method' => 'put',
            'id' => 'fta_set_status',
        ]) !!} --}}

            {!! Form::open([
                'url' => action('\App\Http\Controllers\FTAController@changeStatus', [$query->id]),
                'method' => 'put',
                'id' => 'fta_set_status',
            ]) !!}

            {{-- {!! Form::hidden('budget_request', json_encode($query), ['id' => 'budget_request']) !!} --}}
            {!! Form::text('budget_request', json_encode($status), ['id' => 'budget_request']) !!}
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Set Status: {{ $query->budget_no }}</h4>
            </div>

            @php
                $statuses = json_decode($status, true);
                $incompletedKey = array_search('Incompleted', $statuses);
                $needCorrection = array_search('Needs Correction', $statuses);
            @endphp
            <div class="modal-body">
                <div class="form-group">
                    {!! Form::label('status', __('sale.status') . ':*') !!}
                    {!! Form::select('status', $status, $query->ftaStatuses->status_id, [
                        'class' => 'form-control select2',
                        'style' => 'width:100%',
                        'id' => 'status',
                        'placeholder' => 'All',
                        // 'data-incompleted-id' => \App\Enums\FTAStatusEnum::Incompleted ?? 0,
                        'data-incompleted-id' => $incompletedKey ?? 0,
                        'data-need-correction-id' => $needCorrection ?? 0,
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

                <div class="form-group" id ="note_box_fta" hidden>
                    {!! Form::label('note_fta', __('Note') . ':*') !!}
                    {!! Form::textarea('note_fta', '', [
                        'style' => 'width: 100%;padding: 10px;border: 1px solid lightgrey;',
                        'cols' => 50,
                        'rows' => 10,
                    ]) !!}
                </div>

            </div>

            <div class="modal-footer">
                {{-- <button type="submit" class="btn btn-primary">@lang('messages.save')</button> --}}
                <button type="submit" class="btn btn-primary ladda-button" id="submitted-button" data-href="">
                    @lang('messages.update')
                </button>

                {{-- <button type="button" class="btn btn-primary ladda-button" id="submitted-button" data-href="">
                    @lang('messages.update')
                </button> --}}

                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
            </div>

            {!! Form::close() !!}

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    <script>
        $(document).ready(function() {

            $('#status').select2();


            // $('form#fta_set_status').submit(function(e) {
            // $('#submitted-button').click(function(e) {
            // $(document).on('submit', 'form#fta_set_status', function(e) {
            //     e.preventDefault();
            //     var form = $(this);
            //     var dataForm = form.serialize();
            //     let statusId = $('select#status').val();
            //     let note = $('#note').val() ?? null;
            //     const budgetRequest = JSON.parse($('#budget_request').val());
            //     // var selectedLabel1 = $(this).find('option:selected').text();
            //     // var selectedData = $(this).select2('title');
            //     // var selectedLabel2 = selectedData[0] ? selectedData[0].text : '';

            //     var ladda = Ladda.create(document.querySelector('.ladda-button'));
            //     ladda.start();
            //     $.ajax({
            //         method: 'PUT',
            //         url: $(this).attr('action'),
            //         // url: `/fta/update-status/${budgetRequest['id']}`,
            //         dataType: 'json',
            //         data: {
            //             note,
            //             type: null,
            //             statusId,
            //             budgetRequest,
            //         },
            //         beforeSend: function(xhr) {
            //             __disable_submit_button(form.find('button[type="submit"]'));
            //         },
            //         success: function(result) {
            //             ladda.stop();
            //             if (result.success == true) {
            //                 $(this).modal('hide');
            //                 $('#status_modal').modal('hide');
            //                 // const filteredArray = tableConfig.filter((element, index) => index < 4)
            //                 // checkApprove();
            //                 // reloadTable(filteredArray)
            //                 toastr.success(result.msg);
            //                 // location.reload();
            //             } else {
            //                 toastr.error(result.msg);
            //                 form.find('button[type="submit"]').attr('disabled', false);
            //             }
            //         },
            //     });

            // });

            $('select#status').change(function(e) {
                const value = $(this).val();
                const incompletedId = $(this).attr('data-incompleted-id');
                const needCorrectionId = $(this).attr('data-need-correction-id');
                console.log({
                    value,
                    incompletedId,
                    needCorrectionId
                });

                if (value == incompletedId) {
                    $('#note_box').show()
                    $('#note').show()
                } else {
                    $('#note_box').hide()
                    $('#note').hide()
                    $('#note').val('')
                }

                if (value == needCorrectionId) {
                    $('#note_box_fta').show()
                    $('#note_fta').show()
                } else {
                    $('#note_box_fta').hide()
                    $('#note_fta').hide()
                    $('#note_fta').val('')
                }

            });
        });
    </script>
