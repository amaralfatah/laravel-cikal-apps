<div class="pos-tab-content active">
    <div class="row">
        <div class="col-md-6 col-lg-4 col-sm-12 mb-3">
            <div class="form-group">
                {!! Form::mylabel('business_entities_id', __('business.business_entities') . ':') !!}
                {!! Form::select('business_entities_id', $businessEntities, null, [
                    'class' => 'form-control select2',
                    'style' => 'width: 100%;',
                    'placeholder' => __('business.business_entities'),
                ]) !!}
            </div>
        </div>
        <div class="col-md-6 col-lg-4 col-sm-12 mb-3">
            <div class="form-group">
                {!! Form::mylabel('business_sites_id', __('business.business_locations') . ':') !!}
                {!! Form::select('business_sites_id', $businessSites, null, [
                    'class' => 'form-control select2',
                    'style' => 'width: 100%;',
                    'placeholder' => __('business.business_locations'),
                ]) !!}
            </div>
        </div>
        <div class="col-md-6 col-lg-4 col-sm-12 mb-3">
            <div class="form-group">
                {!! Form::mylabel('business_units_id', __('business.business_units') . ':') !!}
                {!! Form::select('business_units_id', $businessUnits, null, [
                    'class' => 'form-control select2',
                    'style' => 'width: 100%;',
                    'placeholder' => __('business.business_units'),
                ]) !!}
            </div>
        </div>
        <div class="col-md-6 col-lg-4 col-sm-12 mb-3">
            <div class="form-group">
                {!! Form::label('owner', __('Set Budget Owner') . ':') !!}
                {!! Form::select('owner[]', $budgetOwner, null, [
                    'class' => 'form-control select2',
                    'style' => 'width: 100%;',
                    'multiple',
                    'id' => 'owner',
                    'data-placeholder' => __('Select Budget Owner'),
                ]) !!}
            </div>
        </div>
        <div class="col-md-6 col-lg-4 col-sm-12 mb-3">
            <div class='form-group'>
                {!! Form::label('creator', __('Set Budget Creator') . ':') !!}
                {!! Form::select('creator[]', $budgetOwner, null, [
                    'class' => 'form-control select2',
                    'style' => 'width: 100%;',
                    'multiple',
                    'id' => 'creator',
                    'data-placeholder' => __('Select Budget Creator'),
                ]) !!}
            </div>
        </div>
        <div class="col-md-6 col-lg-4 col-sm-12 mb-3">
            <div class="form-group">
                {!! Form::label('requester', __('Set Budget Requester') . ':') !!}
                {!! Form::select('requester[]', $budgetOwner, null, [
                    'class' => 'form-control select2',
                    'style' => 'width: 100%;',
                    'multiple',
                    'id' => 'requester',
                    'data-placeholder' => __('Select Budget Requester')
                ]) !!}
            </div>
        </div>
    </div>
</div>