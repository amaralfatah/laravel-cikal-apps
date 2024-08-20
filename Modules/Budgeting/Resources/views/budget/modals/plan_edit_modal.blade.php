<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h5 class="modal-title" id="editModalLabel">{{ __('Edit Budget Plan') }}</h5>
        </div>
        <div class="modal-body">
            <form id="editForm">
                <input type="hidden" name="textHidden" id="textHidden" value="{{ $businessUnits2 }}">
                <input type="hidden" name="statusEdit" id="statusEdit" value="0">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('editEntities', __('Entities') . ':') !!}
                                {!! Form::select('editEntities', $businessEntities, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('-'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('editSites', __('Sites') . ':') !!}
                                {!! Form::select('editSites', $businessSites2, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('-'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('editUnits', __('Units') . ':') !!}
                                {!! Form::select('editUnits', $businessUnits2, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('-'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <div>
                                {!! Form::label('editCoaId', __('COA') . ':') !!}
                                {!! Form::select('editCoaId', $coa, null, [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('-'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <div>
                                {!! Form::label('editSubCoaId', __('Sub COA') . ':') !!}
                                {!! Form::select('editSubCoaId', $coaSubs, null, [
                                    // {{-- {!! Form::select('editSubCoaId', $coaSubOnly, null, [ --}}
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('-'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <div>
                                {!! Form::label('edit_category_id', __('Department') . ':') !!}<span class="text-danger label-large">*</span>
                                {!! Form::select('edit_category_id', $categories, null, [
                                    'class' => 'form-control select2',
                                    'required',
                                    'style' => 'width: 100%;',
                                    'id' => 'edit_category_id',
                                    in_array(auth()->user()->roles[0]->id, [1, 4, 6]) ? 'enabled' : 'disabled',
                                    'placeholder' => __('Department'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group">
                            <div class="form-group">
                                {!! Form::label('edit_expense_id', __('expense.expense_category') . ':') !!}<span class="text-danger label-large">*</span>
                                {!! Form::select('edit_expense_id', $expanseCategories, null, [
                                    // {{-- {!! Form::select('expense_id', $keyExpanseCategories, null, [ --}}
                                    'class' => 'form-control select2',
                                    'required',
                                    'style' => 'width: 100%;',
                                    'id' => 'edit_expense_id',
                                    'placeholder' => __('expense.expense_category'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            {!! Form::label('editFinancialYear', __('Financial Year') . ':') !!}
                            <input type="text" class="form-control yearpicker" name="editFinancialYear"
                                id="editFinancialYear" autocomplete="off" {{-- value="{{ \Illuminate\Support\Carbon::now()->year }}" --}}
                                value="{{ null }}">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="month">{{ trans_choice('Financial Month', 1) }}</label>
                            <input type="text" class="form-control month-datepicker" name="editFinancialMonth"
                                id="editFinancialMonth" {{-- value="{{ \Illuminate\Support\Carbon::now()->format('m') }}" --}} value="{{ null }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="editAmount">{{ __('Amount') }}</label>
                            <input type="text" class="form-control" id="editAmount" name="amount"
                                value="{{ null }}">
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="editQty">{{ __('Qty') }}</label>
                            <input type="number" class="form-control" id="editQty" name="qty"
                                value="{{ null }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('note', __('Note') . ':') !!}
                            {!! Form::textarea('note', null, ['class' => 'form-control', 'rows' => 3]) !!}
                        </div>
                    </div>
                </div>

                <div class="clearfix"></div>

            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="saveChanges">{{ __('Save changes') }}</button>
            {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button> --}}
            <button type="button" class="btn btn-secondary" id="closeModal">{{ __('Close') }}</button>
        </div>
    </div>
</div>

<script text="text/javascript">
    $(document).ready(function() {
        $('#editEntities').select2();
        $('#editSites').select2();
        $('#editUnits').select2();
        $('#editCoaId').select2();
        $('#editSubCoaId').select2();
        $('#edit_category_id').select2();
        $('#edit_expense_id').select2();
    });
</script>
