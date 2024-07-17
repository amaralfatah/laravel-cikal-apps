<div class="pos-tab-content active">
    <div class="row">
        <div class="col-xs-4">
            <div class="form-group">
                <div class="form-group">
                    {!! Form::mylabel('business_entities_id', __('business.business_entities') . ':') !!}
                    {!! Form::select('business_entities_id', $businessEntities, null, [
                        'class' => 'form-control select2',
                        'style' => 'width: 100%;',
                        'placeholder' => __('business.business_entities'),
                    ]) !!}
                </div>
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::mylabel('business_sites_id', __('business.business_locations') . ':') !!}
                {!! Form::select('business_sites_id', $businessSites, null, [
                    'class' => 'form-control select2',
                    'style' => 'width: 100%;',
                    'placeholder' => __('business.business_locations'),
                ]) !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::mylabel('business_units_id', __('business.business_units') . ':') !!}
                {!! Form::select('business_units_id', $businessUnits, null, [
                    'class' => 'form-control select2',
                    'style' => 'width: 100%;',
                    'placeholder' => __('business.business_units'),
                ]) !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('owner', __('Set Budget Owner') . ':') !!}
                {!! Form::select('owner[]', $budgetOwner, null, [
                    'class' => 'form-control col-md-12 select2',
                    'style' => 'width: 100%;',
                    'multiple',
                    'id' => 'owner',
                ]) !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class='form-group'>
                {!! Form::label('creator', __('Set Budget Creator') . ':') !!}
                {!! Form::select('creator[]', $budgetOwner, null, [
                    'class' => 'form-control col-md-12 select2',
                    'style' => 'width: 100%;',
                    'multiple',
                    'id' => 'creator',
                ]) !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('requester', __('Set Budget Requester') . ':') !!}
                {!! Form::select('requester[]', $budgetOwner, null, [
                    'class' => 'form-control col-md-12 select2',
                    'style' => 'width: 100%;',
                    'multiple',
                    'id' => 'requester',
                ]) !!}
            </div>
        </div>
        {{-- <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('mail_encryption', __('lang_v1.mail_encryption') . ':') !!}
                {!! Form::text('email_settings[mail_encryption]', $email_settings['mail_encryption'], ['class' => 'form-control','placeholder' => __('lang_v1.mail_encryption_place'), 'id' => 'mail_encryption']); !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('mail_from_address', __('lang_v1.mail_from_address') . ':') !!}
                {!! Form::email('email_settings[mail_from_address]', $email_settings['mail_from_address'], ['class' => 'form-control','placeholder' => __('lang_v1.mail_from_address'), 'id' => 'mail_from_address' ]); !!}
            </div>
        </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('mail_from_name', __('lang_v1.mail_from_name') . ':') !!}
                {!! Form::text('email_settings[mail_from_name]', $email_settings['mail_from_name'], ['class' => 'form-control','placeholder' => __('lang_v1.mail_from_name'), 'id' => 'mail_from_name']); !!}
            </div>
        </div> --}}

        {{-- <div class="col-xs-12 test_email_btn @if (!empty($email_settings['use_superadmin_settings'])) hide @endif">
            <button type="button" class="btn btn-success pull-right" id="test_email_btn">@lang('lang_v1.test_email_configuration')</button>
        </div> --}}
    </div>
</div>
