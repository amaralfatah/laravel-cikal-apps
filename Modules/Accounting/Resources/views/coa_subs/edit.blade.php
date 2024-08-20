<div class="modal-dialog modal-lg" role="document" style="width: 60%">
    <div class="modal-content">

        {!! Form::open([
            'url' => action([\Modules\Accounting\Http\Controllers\CoaSubController::class, 'update'], [$coaSub->id]),
            'method' => 'PUT',
            'id' => 'sub-coa-edit-form',
        ]) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang('Edit sub coa')</h4>
        </div>

        <div class="modal-body">

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <div>
                            {!! Form::label('edit_business_entities_id', __('business.business_entities') . ':') !!}
                            {!! Form::select('edit_business_entities_id', $businessEntities, $coaSub->business_entities_id, [
                                'class' => 'form-control select2',
                                'required',
                                'style' => 'width: 100%;',
                                'id' => 'edit_business_entities_id',
                                'placeholder' => __('business.business_entities'),
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <div>
                            {!! Form::label('edit_business_sites_id', __('business.business_locations') . ':') !!}
                            {!! Form::select('edit_business_sites_id', $businessSites, $coaSub->business_sites_id, [
                                'class' => 'form-control select2',
                                'required',
                                'style' => 'width: 100%;',
                                'id' => 'edit_business_sites_id',
                                'placeholder' => __('business.business_locations'),
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <div>
                            {!! Form::label('edit_business_units_id', __('business.business_units') . ':') !!}
                            {!! Form::select('edit_business_units_id', $businessUnits, $coaSub->business_units_id, [
                                'class' => 'form-control select2',
                                'required',
                                'style' => 'width: 100%;',
                                'id' => 'edit_business_units_id',
                                'placeholder' => __('business.business_units'),
                            ]) !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="row col-md-12">
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('name', __('Sub Charts of account') . ':') !!}
                        <div>
                            {!! Form::text('name', $coaSub->name, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'required',
                                'placeholder' => __('Sub Charts Of Accounts'),
                            ]) !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="row col-md-12">
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('description', __('Sub Charts of accounts description') . ':') !!}
                        <div>
                            {!! Form::textArea('description', $coaSub->description, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                // 'required',
                                'placeholder' => __('Sub Charts of accounts description'),
                            ]) !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="row col-md-12">
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('coa_id', __('Charts of account name') . ':') !!}
                        <div>
                            {!! Form::select('coa_id', [$coaSub->coa->id => $coaSub->coa->name], $coaSub->coa->id ?? null, [
                                'class' => 'form-control select2',
                                'disabled',
                                'style' => 'width: 100%;',
                                'required',
                                'placeholder' => __('Charts Of Accounts'),
                            ]) !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="row col-md-12">
                <div class="col-md-6">
                    <div class="form-group">
                        {!! Form::label('entity_type', __('Entity type') . ':') !!}
                        <div>
                            {!! Form::select(
                                'entity_type',
                                [\App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT, \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN],
                                $coaSub->coa->entity_type ?? null,
                                [
                                    'class' => 'form-control select2',
                                    'disabled',
                                    'style' => 'width: 100%;',
                                    'required',
                                    'placeholder' => __('Entity type'),
                                ],
                            ) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('is_master', __('Master sub coa') . ':') !!}
                        <div>
                            {!! Form::select('is_master', [1 => 'Yes', 0 => 'No'], $coaSub->is_master, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'required',
                                'placeholder' => __('All'),
                            ]) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('is_active', __('Active') . ':') !!}
                        <div>
                            {!! Form::select('is_active', [1 => 'Yes', 0 => 'No'], $coaSub->is_active, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'required',
                                'placeholder' => __('All'),
                            ]) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="sub-coa-edit-button">@lang('messages.update')</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}
    </div>
</div><!-- /.modal-content -->

<script type="text/javascript">
    $(document).ready(function() {
        $('#edit_business_entities_id').change(function() {
            const payload = {
                entities_id: $('#edit_business_entities_id').val(),
            }

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: payload,
                success: function(result) {
                    $('select#edit_business_sites_id').html(result);
                }
            });
        });

        $('#edit_business_sites_id').change(function() {
            const payload = {
                sites_id: $('#edit_business_sites_id').val(),
            }

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: payload,
                success: function(result) {
                    $('select#edit_business_units_id').html(result);
                }
            });
        });

        $('#edit_business_entities_id').select2();
        $('#edit_business_sites_id').select2();
        $('#edit_business_units_id').select2();
        $('#is_master').select2();
        $('#is_active').select2();
    });
</script>
