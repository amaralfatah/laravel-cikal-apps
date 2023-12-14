<div class="row mt-15">
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('status_id',  __('sale.status') . ':*') !!}
            {!! Form::select('status_id', $status, $query->approval_creator, [
                'class' => 'form-control select2', 'required',
                'style' => 'width:100%', 'placeholder' => __('messages.please_select'),
                'required',
                'data-rejected-id' => ($rejectedStatus->id ?? 0),
                'id' => 'status_id']);
            !!}
        </div>
        <div class="form-group" id ="note_box" {{($query->approval_creator??false) &&( ($rejectedStatus->id ?? false) == ($query->approval_creator??false)) ? 'block':'hidden'}}>
                {!! Form::label('note',  __('Note') . ':*') !!}
                {!!
                          Form::textarea('note',
                          ($query->note ?? ''),
                          [($query->approval_creator??false) &&( ($rejectedStatus->id ?? false) == ($query->approval_creator??false)) ? 'block':'hidden',
                          'style' =>'width: 100%;padding: 10px;border: 1px solid lightgrey;',
                          'cols' => 50, 'rows' =>10]);
                !!}
        </div>

    </div>
</div>

<script>
    $(document).ready(function () {
        $('select#status_id').change(function (e) {
            const value = $(this).val();
            const rejectedId = $(this).attr('data-rejected-id');
            if(value == rejectedId){
                $('#note_box').show()
                $('#note').show()
            } else{
                $('#note_box').hide()
                $('#note').hide()
                $('#note').val('')
                $(this).val();
            }
        });
    });
</script>

