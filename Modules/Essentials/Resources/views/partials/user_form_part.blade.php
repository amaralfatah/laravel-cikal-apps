<div class="row">
    <div class="col-md-12" style="margin-bottom: 24px;">
        <div class="card-box">
            <div class="card-box-header">
                <h3 class="card-box-title" style="margin: 0; color: #000000;">{{ __('essentials::lang.hrm_details') }}
                </h3>
            </div>
            <div class="card-box-body" style="padding-top: 0;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('essentials_department_id', __('essentials::lang.department') . ':') !!}
                            {!! Form::select(
                                'essentials_department_id',
                                $departments,
                                !empty($user->essentials_department_id) ? $user->essentials_department_id : null,
                                ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('messages.please_select')],
                            ) !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('essentials_designation_id', __('essentials::lang.designation') . ':') !!}
                            {!! Form::select(
                                'essentials_designation_id',
                                $designations,
                                !empty($user->essentials_designation_id) ? $user->essentials_designation_id : null,
                                ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('messages.please_select')],
                            ) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12" style="margin-bottom: 24px;">
        <div class="card-box">
            <div class="card-box-header">
                <h3 class="card-box-title" style="margin: 0; color: #000000;">
                    {{ __('essentials::lang.payroll') }}
                </h3>
            </div>
            <div class="card-box-body" style="padding-top: 0;">
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                            {!! Form::label('location_id', __('lang_v1.primary_work_location') . ':') !!}
                            {!! Form::select('location_id', $locations, !empty($user->location_id) ? $user->location_id : null, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%',
                                'placeholder' => __('messages.please_select'),
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                            {!! Form::label('essentials_salary', __('essentials::lang.salary') . ':') !!}
                            <div class="multi-input" style="display: flex; align-items: center; gap: 1rem;">
                                {!! Form::number('essentials_salary', !empty($user->essentials_salary) ? $user->essentials_salary : null, [
                                    'class' => 'form-control',
                                    'placeholder' => __('essentials::lang.salary'),
                                ]) !!}
                                {!! Form::select(
                                    'essentials_pay_period',
                                    [
                                        'month' => __('essentials::lang.per') . ' ' . __('lang_v1.month'),
                                        'week' => __('essentials::lang.per') . ' ' . __('essentials::lang.week'),
                                        'day' => __('essentials::lang.per') . ' ' . __('lang_v1.day'),
                                    ],
                                    !empty($user->essentials_pay_period) ? $user->essentials_pay_period : null,
                                    ['class' => 'form-control'],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4">
                        <div class="form-group">
                            {!! Form::label('pay_components', __('essentials::lang.pay_components') . ':') !!}
                            {!! Form::select(
                                'pay_components[]',
                                $pay_comoponenets,
                                !empty($allowance_deduction_ids) ? $allowance_deduction_ids : [],
                                ['class' => 'form-control select2', 'multiple', 'style' => 'width: 100%'],
                            ) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
