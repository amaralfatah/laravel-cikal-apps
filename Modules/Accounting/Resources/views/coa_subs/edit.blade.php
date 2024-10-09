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
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="edit-all-entities"
                            style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                            <input id="edit-all-entities" name="edit_all_entities" type="checkbox" style="margin: 0;"
                                @if (old('edit_all_entities')) checked @endif>
                            <span>{{ trans('accounting::general.all_entities') }}</span>
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div>
                            {!! Form::label('edit_business_entities_id', __('business.business_entities') . ':') !!}
                            <select name="edit_business_entities_id[]" id="edit_business_entities_id"
                                class="form-control select2 @error('edit_business_entities_id') is-invalid @enderror"
                                multiple>
                                @foreach ($businessEntities as $key => $entity)
                                    <option value="{{ $key }}"
                                        {{ !empty($selectedBusinessEntities) && in_array($key, $selectedBusinessEntities->pluck('id')->toArray()) ? 'selected' : '' }}>
                                        {{ $entity }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <div>
                            {!! Form::label('edit_business_sites_id', __('business.business_locations') . ':') !!}
                            <select name="edit_business_sites_id[]" id="edit_business_sites_id"
                                class="form-control select2 @error('edit_business_sites_id') is-invalid @enderror"
                                multiple>
                                @foreach ($businessSites as $key => $site)
                                    <option value="{{ $site->id }}"
                                        {{ !empty($selectedBusinessSites) && $selectedBusinessSites->contains('id', $site->id) ? 'selected' : '' }}>
                                        {{ $site->name }} - {{ $site->businessEntity->alias }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <div>
                    {!! Form::label('edit_categories_id', __('Department') . ':') !!}<span class="text-danger label-large">*</span>
                    {!! Form::select('edit_categories_id[]', $categories, $selectedDepartments, [
                        'class' => 'form-control select2',
                        'style' => 'width: 100%;',
                        'id' => 'edit_categories_id',
                        'placeholder' => __('Selected departments'),
                        'multiple' => 'multiple',
                    ]) !!}
                </div>
            </div>

            <div class="form-group">
                {!! Form::label('edit_coa_id', __('Charts Of Account') . ':') !!}
                <div>
                    {!! Form::select('edit_coa_id', $chartOfAccounts->pluck('name', 'id'), $coaSub->coa_id, [
                        'class' => 'form-control select2',
                        'style' => 'width: 100%;',
                        'required',
                        'placeholder' => __('Charts Of account'),
                        'id' => 'edit_coa_id',
                    ]) !!}
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('name', __('Sub Charts of account name') . ':') !!}
                        <div>
                            {!! Form::text('name', $coaSub->name, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'required',
                                'placeholder' => __('Sub chart of account name'),
                            ]) !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('description', __('Description') . ':') !!}
                        <div>
                            {!! Form::textArea('description', $coaSub->description, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'placeholder' => __('Sub Charts of accounts description'),
                            ]) !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        {!! Form::label('gl_code', __('GL Code')) !!}
                        <div>
                            {!! Form::text('gl_code', $coaSub->gl_code, [
                                'class' => 'form-control',
                                'required',
                                'placeholder' => __('Gl Code'),
                            ]) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        {!! Form::label('accounting_code', __('Accounting Code')) !!}
                        <div>
                            {!! Form::text('accounting_code', $coaSub->accounting_code, [
                                'class' => 'form-control',
                                'required',
                                'placeholder' => __('Accounting Code'),
                            ]) !!}
                        </div>
                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('edit_is_master', __('Master sub coa') . ':') !!}
                        <div>
                            {!! Form::select('edit_is_master', [1 => 'Yes', 0 => 'No'], $coaSub->is_master, [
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

        initBusinessEntities()
        initBusinessSites();
        $('#edit_business_units_id').select2();
        $('#edit_is_master').select2();
        $('#edit_coa_id').select2();
        $('#is_active').select2();
        initDepartments();

        $('#edit_business_entities_id').on('change', function() {
            initBusinessSites()
            filterSelectedEntitySites()
        })

        $('#edit-all-entities').on('change', function() {
            toggleHasAllEntities()
        });

        $(document).on('submit', '#sub-coa-edit-form', function(e) {
            e.preventDefault()
            var data = getPayload()
            $.ajax({
                method: 'PUT',
                url: $(this).attr('action'),
                dataType: 'json',
                data: data,
                beforeSend: function(xhr) {
                    __disable_submit_button($(this).find('button[type="submit"]'));
                },
                success: function(result) {
                    if (result.success == true) {
                        toastr.success(result.msg);
                        $('.edit-sub-coa-modal').modal('hide')
                        setTimeout(() => {
                            window.location.reload(true);
                        }, 1000);

                        $('.edit-sub-coa-modal').html('')
                    } else {
                        toastr.error(result.msg);
                    }
                    $('#sub-coa-edit-button').attr('disabled', false);

                },
            });
        });
    });


    function getPayload() {
        const payload = {
            all_entities: $('#sub-coa-edit-form').find('#edit-all-entities').is(':checked') ? 1 : 0,
            business_entities_id: $('#sub-coa-edit-form').find('#edit_business_entities_id')
                .val(),
            business_sites_id: $('#sub-coa-edit-form').find('#edit_business_sites_id').val(),
            coa_id: $('#sub-coa-edit-form').find('#edit_coa_id').val(),
            name: $('#sub-coa-edit-form').find('#name').val(),
            description: $('#sub-coa-edit-form').find('#description').val(),
            gl_code: $('#sub-coa-edit-form').find('#gl_code').val(),
            accounting_code: $('#sub-coa-edit-form').find('#accounting_code').val(),
            categories_id: $('#sub-coa-edit-form').find('#categories_id').val(),
            is_master: $('#sub-coa-edit-form').find('#edit_is_master').val(),
        }
        return payload;
    }

    function initDepartments() {
        $('#edit_categories_id').select2({
            width: '100%',
            placeholder: "Select Depaprtments",
            multiple: true,
            allowClear: true,
            ajax: {
                url: `/accounting/categories`,
                dataType: 'json',
                delay: 250,
                processResults: function(res, params) {
                    const filteredResults = res.data.filter(item => item.name.toLowerCase().includes(params
                        .term?.toLowerCase() || ''));
                    return {
                        results: filteredResults.map(item => ({
                            id: item.id,
                            text: item.name
                        }))
                    };

                }
            }
        });
    }

    function initBusinessSites() {
        const businessEntity = $('#edit_business_entities_id').val();

        $('#edit_business_sites_id').select2({
            width: '100%',
            placeholder: "Business Sites",
            multiple: true,
            allowClear: true,
            ajax: {
                url: `/accounting/business-entities/site-by-entities`,
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        business_entities: businessEntity
                    }
                },
                processResults: function(res, params) {
                    const filteredResults = res.data.filter(item => item.name.toLowerCase().includes(params
                        .term?.toLowerCase() || ''));
                    return {
                        results: filteredResults.map(item => ({
                            id: item.id,
                            text: item.name + " - " + item.business_entity.alias
                        }))
                    };


                }

            }
        })
    }

    function initBusinessEntities() {
        const businessEntity = $('#edit_business_entities_id').val();

        $('#edit_business_entities_id').select2({
            width: '100%',
            placeholder: "Business Entity",
            multiple: true,
            allowClear: true,
        })


    }

    function toggleHasAllEntities() {
        const isChecked = $('#edit-all-entities').is(':checked');

        @if (!empty($selectedBusinessEntities))
            let selectedBusinessEntities = @json($selectedBusinessEntities->pluck('name', 'id'));
        @else
            let selectedBusinessEntities = [];
        @endif

        @if (!empty($selectedBusinessSites))
            let businessSiteOptions = @json($selectedBusinessSites->pluck('name', 'id'));
        @else
            let businessSiteOptions = [];
        @endif

        if (isChecked) {
            initBusinessEntities()
            initBusinessSites()
            $('#edit_business_entities_id').select2({
                disabled: true,
            });
            $('#edit_business_sites_id').select2({
                disabled: true,
            });
            filterSelectedAllEntitiesAndSites()
        } else {
            $('#edit_business_entities_id').select2({
                disabled: false,
                data: Object.entries(selectedBusinessEntities).map(([id, name]) => ({
                    id,
                    text: name
                }))
            }).val(Object.keys(selectedBusinessEntities)).trigger('change');
            $('#edit_business_sites_id').select2({
                disabled: false,
                data: Object.entries(businessSiteOptions).map(([id, name]) => ({
                    id,
                    text: name
                }))
            }).val(Object.keys(businessSiteOptions)).trigger('change');
        }
    }

    function filterSelectedAllEntitiesAndSites() {
        $("#edit_business_entities_id > option").prop("selected", "selected")
        $("#edit_business_entities_id").trigger("change");
        let allSites = @json($businessSites->pluck('id'));
        $("#edit_business_sites_id > option").prop("selected", "selected");
        $("#edit_business_sites_id").trigger("change");
        $("#edit_business_sites_id").val(allSites).trigger("change");
    }

    function filterSelectedEntitySites() {
        @if (!empty($selectedBusinessSites))
            let businessSiteOptions = @json($selectedBusinessSites);
        @else
            let businessSiteOptions = [];
        @endif


        const businessEntityIds = $('#edit_business_entities_id').val();
        const businessSiteIds = $('#edit_business_sites_id').val();

        const filteredBusinessSiteIds = businessSiteOptions
            .filter((item) => businessSiteIds.includes(item.id.toString()))
            .filter((item) => businessEntityIds.includes(item.business_sites_id.toString()))
            .map((item) => item.id.toString());

        $('#edit_business_sites_id').val(filteredBusinessSiteIds).trigger('change');
    }
</script>
