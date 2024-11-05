@extends('layouts.app')

@section('title', __('user.edit_user'))

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>@lang('user.edit_user')</h1>
    </section>

    <!-- Main content -->

    <section class="content">
        {!! Form::open([
            'url' => action([\App\Http\Controllers\ManageUserController::class, 'update'], [$user->id]),
            'method' => 'PUT',
            'id' => 'user_edit_form',
        ]) !!}

        <input type="hidden" name="activeHidden" id="activeHidden" value="{{ $is_checked_checkbox }}">
        <input type="hidden" name="allowLoginHidden" id="allowLoginHidden" value="{{ $user->allow_login }}">

        <div class="row">
            <div class="col-md-12" style="margin-bottom: 24px;">
                <div class="card-box">
                    <div class="card-box-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::label('first_name', __('business.first_name') . ':*') !!}
                                    {!! Form::text('first_name', $user->first_name, [
                                        'class' => 'form-control',
                                        'required',
                                        'placeholder' => __('business.first_name'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::label('last_name', __('business.last_name') . ':') !!}
                                    {!! Form::text('last_name', $user->last_name, [
                                        'class' => 'form-control',
                                        'placeholder' => __('business.last_name'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::label('email', __('business.email') . ':*') !!}
                                    {!! Form::text('email', $user->email, [
                                        'class' => 'form-control',
                                        'required',
                                        'placeholder' => __('business.email'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="checkbox" style="margin: 0; padding: 0;">
                                        <label style="margin: 0; padding: 0;">
                                            {!! Form::checkbox('is_active', $user->status, $is_checked_checkbox, [
                                                'class' => 'input-icheck status',
                                                // 'class' => 'form-check-input status',
                                                'id' => 'is_active',
                                            ]) !!} {{ __('lang_v1.status_for_user') }}
                                        </label>
                                        @show_tooltip(__('lang_v1.tooltip_enable_user_active'))
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12" style="margin-bottom: 24px;">
                <div class="card-box">
                    <div class="card-box-header">
                        <h3 class="card-box-title" style="margin: 0; color: #000000">
                            {{ __('lang_v1.roles_and_permissions') }}</h3>
                    </div>
                    <div class="card-box-body" style="padding-top: 0;">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="checkbox">
                                        <label>
                                            {!! Form::checkbox('allow_login', 1, !empty($user->allow_login), [
                                                'class' => 'input-icheck',
                                                // 'class' => 'form-check-input',
                                                'id' => 'allow_login',
                                            ]) !!} {{ __('lang_v1.allow_login') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="user_auth_fields @if (empty($user->allow_login)) hide @endif">
                                {{-- @if (empty($user->allow_login)) --}}
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('username', __('business.username') . ':') !!}
                                        @if (!empty($username_ext))
                                            <div class="input-group">
                                                {{-- {!! Form::text('username', null, ['class' => 'form-control', 'placeholder' => __('business.username')]) !!} --}}
                                                {!! Form::text('username', $username_ext, ['class' => 'form-control', 'placeholder' => __('business.username')]) !!}
                                                <span class="input-group-addon">{{ $username_ext }}</span>
                                            </div>
                                            <p class="help-block" id="show_username"></p>
                                        @else
                                            {{-- {!! Form::text('username', null, ['class' => 'form-control', 'placeholder' => __('business.username')]) !!} --}}
                                            {!! Form::text('username', $user->username, [
                                                'class' => 'form-control',
                                                'placeholder' => __('business.username'),
                                            ]) !!}
                                        @endif
                                        <p class="help-block">@lang('lang_v1.username_help')</p>
                                    </div>
                                </div>
                                {{-- @endif --}}
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('password', __('business.password') . ':') !!}
                                        {!! Form::password('password', [
                                            'class' => 'form-control',
                                            'placeholder' => __('business.password'),
                                            'required' => empty($user->allow_login) ? true : false,
                                        ]) !!}
                                        <p class="help-block">@lang('user.leave_password_blank')</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('confirm_password', __('business.confirm_password') . ':') !!}
                                        {!! Form::password('confirm_password', [
                                            'class' => 'form-control',
                                            'placeholder' => __('business.confirm_password'),
                                            'required' => empty($user->allow_login) ? true : false,
                                        ]) !!}

                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('role', __('user.role') . ':*') !!}
                                        @show_tooltip(__('lang_v1.admin_role_location_permission_help'))
                                        {!! Form::select('role', $roles, !empty($user->roles->first()->id) ? $user->roles->first()->id : null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="margin-bottom-20 mt-15 col-md-12 ">
                                <div class="col-md-3">
                                    <h4>@lang('role.access_entities')
                                        @show_tooltip(__('tooltip.access_locations_permission'))</h4>
                                </div>
                                <div class="col-md-9 no-padding permitted-locations">
                                    {{--                            @php --}}
                                    {{--                                $modifiedOptionsLocation = []; --}}
                                    {{--                                 if ($locations instanceof \Illuminate\Support\Collection) { --}}
                                    {{--                                     if ($locations->isNotEmpty()) { --}}
                                    {{--                                         $modifiedOptionsLocation = array_combine( --}}
                                    {{--                                             array_map(fn($value) => 'location.' . $value, $locations->keys()->all()), --}}
                                    {{--                                             $locations->all() --}}
                                    {{--                                         ); --}}
                                    {{--                                     } --}}
                                    {{--                                 } --}}
                                    {{--                                 $modifiedOptionsPermittedLocation = []; --}}
                                    {{--                                 if (is_array($permitted_locations) && !empty($permitted_locations)) { --}}
                                    {{--                                     $modifiedOptionsPermittedLocation = array_combine( --}}
                                    {{--                                         array_keys($permitted_locations), --}}
                                    {{--                                         array_map(fn($label) => 'location.' . $label, $permitted_locations) --}}
                                    {{--                                     ); --}}
                                    {{--                                 } --}}
                                    {{--                                 $modifiedOptionsLocationArray = $modifiedOptionsLocation; --}}
                                    {{--                                 $modifiedOptionsPermittedLocationArray = $modifiedOptionsPermittedLocation; --}}
                                    {{--                            @endphp --}}

                                    {{--                            {!! Form::select('location_permissions[]', (array)$modifiedOptionsLocationArray , --}}
                                    {{--                            $modifiedOptionsPermittedLocationArray, ['class' => 'form-control col-md-12 select2', 'style' => 'width: 100%;', --}}
                                    {{--                            'id' => 'location_permissions[]']); !!} --}}
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('business_entities_id', __('business.business_entities') . ':') !!}
                                            {!! Form::select('business_entities_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('business.business_entities'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="margin-bottom-20 col-md-12">
                                <div class="col-md-3">
                                    <h4>@lang('role.access_locations_sites')
                                        @show_tooltip(__('tooltip.access_locations_permission'))</h4>
                                </div>
                                <div class="col-md-9 no-padding permitted-locations">
                                    {{--                            @php --}}
                                    {{--                                $modifiedOptionsEntities = []; --}}
                                    {{--                                 if ($locationsEntities instanceof \Illuminate\Support\Collection) { --}}
                                    {{--                                     if ($locationsEntities->isNotEmpty()) { --}}
                                    {{--                                         $modifiedOptionsEntities = array_combine( --}}
                                    {{--                                             array_map(fn($value) => 'location_entities.' . $value, $locationsEntities->keys()->all()), --}}
                                    {{--                                             $locationsEntities->all() --}}
                                    {{--                                         ); --}}
                                    {{--                                     } --}}
                                    {{--                                 } --}}
                                    {{--                                 $modifiedOptionsPermittedEntities = []; --}}
                                    {{--                                 if (is_array($permitted_locations_entities) && !empty($permitted_locations_entities)) { --}}
                                    {{--                                     $modifiedOptionsPermittedEntities = array_combine( --}}
                                    {{--                                         array_keys($permitted_locations_entities), --}}
                                    {{--                                         array_map(fn($label) => 'location_entities.' . $label, $permitted_locations_entities) --}}
                                    {{--                                     ); --}}
                                    {{--                                 } --}}
                                    {{--                                 $modifiedOptionsEntitiesArray = $modifiedOptionsEntities; --}}
                                    {{--                                 $modifiedOptionsPermittedEntitiesArray = $modifiedOptionsPermittedEntities; --}}
                                    {{--                            @endphp --}}
                                    {{--                            {!! Form::select('location_entities_permissions[]', (array)$modifiedOptionsEntitiesArray , --}}
                                    {{--                            $modifiedOptionsPermittedEntitiesArray, ['class' => 'form-control col-md-12 select2', 'style' => 'width: 100%;', --}}
                                    {{--                            'id' => 'location_entities_permissions[]']); !!} --}}
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('business_sites_id', __('business.business_locations') . ':') !!}
                                            {!! Form::select('business_sites_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('business.business_locations'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="margin-bottom-20 col-md-12">
                                <div class="col-md-3">
                                    <h4>@lang('role.access_locations_units')
                                        @show_tooltip(__('tooltip.access_locations_permission'))</h4>
                                </div>
                                <div class="col-md-9 no-padding permitted-locations">
                                    {{--                            @php --}}
                                    {{--                                $modifiedOptionsUnits = []; --}}
                                    {{--                                if ($locationsUnits instanceof \Illuminate\Support\Collection) { --}}
                                    {{--                                    if ($locationsUnits->isNotEmpty()) { --}}
                                    {{--                                        $modifiedOptionsUnits = array_combine( --}}
                                    {{--                                            array_map(fn($value) => 'location_units.' . $value, $locationsUnits->keys()->all()), --}}
                                    {{--                                            $locationsUnits->all() --}}
                                    {{--                                        ); --}}
                                    {{--                                    } --}}
                                    {{--                                } --}}
                                    {{--                                $modifiedOptionsPermittedUnits = []; --}}
                                    {{--                                if (is_array($permitted_locations_units) || is_string($permitted_locations_units)) { --}}
                                    {{--                                $permitted_locations_units = is_array($permitted_locations_units) ? $permitted_locations_units : [$permitted_locations_units]; --}}

                                    {{--                                $modifiedOptionsPermittedUnits = array_combine( --}}
                                    {{--                                    array_keys($permitted_locations_units), --}}
                                    {{--                                    array_map(fn($label) => 'location_units.' . $label, $permitted_locations_units) --}}
                                    {{--                                ); --}}
                                    {{--                            } --}}
                                    {{--                                $modifiedOptionsUnitsArray = $modifiedOptionsUnits; --}}
                                    {{--                                $modifiedOptionsPermittedUnitsArray = $modifiedOptionsPermittedUnits; --}}
                                    {{--                            @endphp --}}
                                    {{--                            {!! Form::select('location_units_permissions[]', $modifiedOptionsUnitsArray , --}}
                                    {{--                            $modifiedOptionsPermittedUnits, ['class' => 'form-control col-md-12 select2', 'style' => 'width: 100%;', --}}
                                    {{--                            'id' => 'location_units_permissions[]']); !!} --}}
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('business_units_id', __('business.business_units') . ':') !!}
                                            {!! Form::select('business_units_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('business.business_units'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="col-md-offset-6 col-md-2">
                                    <button id="clear-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold  create-permission-location"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: darkgrey; border: none;letter-spacing: 2px"
                                        data-style="expand-right">
                                        <span class="ladda-label">@lang('Clear')</span>
                                    </button>
                                </div>
                                <div class=" col-md-2">
                                    <button id="delete-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold  create-permission-location"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: var(--cikal-red); border: none;letter-spacing: 2px"
                                        data-style="expand-right">
                                        <span class="ladda-label">@lang('Delete')</span>
                                    </button>
                                </div>
                                <div class="col-md-2">
                                    <button id="add-selection"
                                        class="btn  btn-primary ladda-button width-100 text-bold create-permission-location"
                                        style="padding: 15px 20px;margin: 0px;margin-top: 30px; background-color: var(--cikal-blue); border: none; letter-spacing: 2px"
                                        data-style="expand-right">
                                        <span class="ladda-label">@lang('Add')</span>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="user-locations">
                                    <table class="table width-100 dataTables_wrapper form-inline dt-bootstrap no-footer"
                                        id="user-locations">
                                        <thead>
                                            <tr>
                                                <td class=""> Business Entity</td>
                                                <td class=""> Business Site</td>
                                                <td class=""> Business Unit</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12" style="margin-bottom: 24px;">
                <div class="card-box">
                    <div class="card-box-header">
                        <h3 class="card-box-title" style="margin: 0; color: #000000">
                            {{ __('sale.sells') }}</h3>
                    </div>
                    <div class="card-box-body" style="padding-top: 0;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('cmmsn_percent', __('lang_v1.cmmsn_percent') . ':') !!}
                                    @show_tooltip(__('lang_v1.commsn_percent_help'))
                                    {!! Form::text('cmmsn_percent', !empty($user->cmmsn_percent) ? @num_format($user->cmmsn_percent) : 0, [
                                        'class' => 'form-control input_number',
                                        'placeholder' => __('lang_v1.cmmsn_percent'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('max_sales_discount_percent', __('lang_v1.max_sales_discount_percent') . ':') !!}
                                    @show_tooltip(__('lang_v1.max_sales_discount_percent_help'))
                                    {!! Form::text(
                                        'max_sales_discount_percent',
                                        !is_null($user->max_sales_discount_percent) ? @num_format($user->max_sales_discount_percent) : null,
                                        ['class' => 'form-control input_number', 'placeholder' => __('lang_v1.max_sales_discount_percent')],
                                    ) !!}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="checkbox" style="margin: 0; padding: 0;">
                                        <label style="margin: 0; padding: 0;">
                                            {!! Form::checkbox('selected_contacts', 1, $user->selected_contacts, [
                                                'class' => 'input-icheck',
                                                'id' => 'selected_contacts',
                                            ]) !!} {{ __('lang_v1.allow_selected_contacts') }}
                                        </label>
                                        @show_tooltip(__('lang_v1.allow_selected_contacts_tooltip'))
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 selected_contacts_div @if (!$user->selected_contacts) hide @endif">
                                <div class="form-group">
                                    {!! Form::label('user_allowed_contacts', __('lang_v1.selected_contacts') . ':') !!}
                                    <div class="form-group">
                                        {!! Form::select('selected_contact_ids[]', $contact_access, array_keys($contact_access), [
                                            'class' => 'form-control select2',
                                            'multiple',
                                            'style' => 'width: 100%;',
                                            'id' => 'user_allowed_contacts',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12" style="margin-bottom: 24px;">
                @include('user.edit_profile_form_part', [
                    'bank_details' => !empty($user->bank_details) ? json_decode($user->bank_details, true) : null,
                ])
            </div>
        </div>

        @if (!empty($form_partials))
            @foreach ($form_partials as $partial)
                {!! $partial !!}
            @endforeach
        @endif
        <div class="row">
            <div class="col-md-12 text-center">
                <button type="submit" class="btn btn-primary btn-big"
                    id="submit_user_button">@lang('messages.update')</button>
            </div>
        </div>
        {!! Form::close() !!}
    </section>


@stop

@section('css')
    <style>
        .not-from-db {
            background-color: navajowhite;
        }

        h4 {
            margin-left: 0%;
            margin-top: 14%;
        }

        .checkbox>label {
            margin-left: -6%;
        }
    </style>
@endsection

@section('javascript')
    <script type="text/javascript">
        function initBusinessEntitySelect2() {
            $('#business_entities_id').select2({
                width: '100%',
                placeholder: "{{ __('business.business_entities') }}",
                allowClear: true,
                ajax: {
                    url: "/accounting/business-entity-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            size: 15,
                        };
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
                            return {
                                id: item.id,
                                text: item.label
                            };
                        });

                        return {
                            results: results,
                            pagination: {
                                more: (res.data.current_page < res.data.last_page)
                            }
                        };
                    }
                }
            });
        }

        function initBusinessSiteSelect2() {
            const entityId = $('#business_entities_id').val();

            if (entityId) {
                $('#business_sites_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_locations') }}",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/business-site-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                business_location_id: entityId
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            results.unshift({
                                id: `all_sites_in_entity:${entityId}`,
                                text: "All Sites and Units"
                            });

                            return {
                                results: results
                            };
                        }
                    }
                });

                $('#business_sites_id').removeAttr('disabled');
            } else {
                $('#business_sites_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_locations') }}",
                });
                $('#business_sites_id').val(null).trigger('change');
                $('#business_sites_id').attr('disabled', 'disabled');
            }
        }

        function initBusinessUnitSelect2() {
            const entityId = $('#business_entities_id').val();
            const siteId = $('#business_sites_id').val();

            if (entityId && siteId && !siteId.includes('all_sites_in_entity')) {
                $('#business_units_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/business-unit-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                business_location_id: entityId,
                                business_site_id: siteId
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            results.unshift({
                                id: `all_units_in_site:${siteId}`,
                                text: "All Units"
                            });

                            return {
                                results: results
                            };
                        }
                    }
                });

                $('#business_units_id').removeAttr('disabled');
            } else {
                $('#business_units_id').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
                });
                $('#business_units_id').val(null).trigger('change');
                $('#business_units_id').attr('disabled', 'disabled');
            }
        }

        $(document).ready(function() {
            initBusinessEntitySelect2();
            initBusinessSiteSelect2();
            initBusinessUnitSelect2();

            let dataTable = [];
            let groupedData = [];
            let selections = [];
            let userPermittedLocations = @json($userPermittedLocations ?? []);
            dataTable = userPermittedLocations;
            console.log('userPermittedLocations', userPermittedLocations)

            // $('#is_active').change(function() {
            //     console.log('tests');
            //     $('#is_active').is(':checked') ? $('#activeHidden').val(1) : $('#activeHidden').val(
            //         0);
            // });

            // $('input.input-icheck .status').iCheck({
            //     checkboxClass: 'icheckbox_square-blue',
            //     radioClass: 'iradio_square-blue'
            // }).on('ifChanged', function(event) {
            //     $('#is_active').is(':checked') ? $('#activeHidden').val(1) : $('#activeHidden').val(0);
            // });

            $('#is_active').on('ifChecked', function(event) {
                $('#activeHidden').val(1);
            });
            $('#is_active').on('ifUnchecked', function(event) {
                $('#activeHidden').val(0);
            });

            let table = $('#user-locations').DataTable({
                data: dataTable,
                'searching': false,
                // 'paging': false,
                "pageLength": 15,
                "lengthMenu": [5, 10, 25, 50, 75, 100],
                'info': false,
                'createdRow': function(row, data, dataIndex) {
                    $(row).addClass(data.is_from_db ? 'from-db' : 'not-from-db');
                },
                "columns": [{
                        "data": "entity_name",
                        'orderable': false,
                    },
                    {
                        "data": "site_name",
                        'orderable': false
                    },
                    {
                        "data": "unit_name",
                        'orderable': false
                    },
                ],

                columnDefs: [{
                        // targets: [0, 1, 2],
                        // visible: false,
                    },
                    {
                        'targets': 'no-sort',
                        'orderable': false,
                        'searchable': false,
                    }
                ],
                order: [],
                dom: 'lfrtip',
                buttons: [
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5'
                ],
            });

            $(document).on('click', '.create-permission-location', function(e) {
                const id = this.id
                e.preventDefault();
                console.log(id);
                if (id == 'add-selection') {
                    let data = getSelectedLocationPermissions();
                    console.log(data);
                    if (data) {
                        dataTable.push(data);
                        groupedData = getGroupData(dataTable, ['business_entities_id', 'business_sites_id'])
                        dataTable = [];
                        Object.keys(groupedData).forEach(function(data) {
                            groupedData[data].forEach(function(d) {
                                dataTable.push(d)
                            })
                        })
                        console.log(data)
                        reloadTable();
                    }

                } else if (id == 'clear-selection') {
                    dataTable = [];
                    groupedData = [];
                    selections = [];
                    reloadTable()
                    // clearTableHtml()
                } else if (id == 'delete-selection') {

                    dataTable = removeDataTableBySelections()
                    console.log(dataTable)
                    reloadTable()

                }
            });

            $(document).on('change', '#business_entities_id', function() {
                $('#business_sites_id').val(null).trigger('change');
                $('#business_sites_id').empty();
                initBusinessSiteSelect2();
            });

            $(document).on('change', '#business_sites_id', function() {
                $('#business_units_id').val(null).trigger('change');
                $('#business_units_id').empty();
                initBusinessUnitSelect2();
            });

            table.on('click', 'tbody tr', function(e) {
                e.currentTarget.classList.toggle('selected');
            });

            function getSelectedLocationPermissions() {
                let site_name = ($('#business_sites_id  option:selected').text());
                let unit_name = ($('#business_units_id  option:selected').text());
                let entity_name = ($('#business_entities_id  option:selected').text());

                let values = {
                    'site_name': checkEmptyString(site_name, null),
                    'unit_name': checkEmptyString(unit_name, null),
                    'entity_name': checkEmptyString(entity_name, null),
                };

                $('.permitted-locations .form-control').each(function() {
                    let value = this.value;

                    if (this.name == 'business_sites_id') {
                        value = checkEmptyString(value, null)
                        values['site_name'] = value ? values['site_name'] : null;
                    } else if (this.name == 'business_units_from_id') {
                        value = checkEmptyString(value, null)
                        values['unit_name'] = value ? values['unit_from_name'] : null;
                    } else if (this.name == 'business_entities_id') {
                        value = checkEmptyString(value, null)
                        values['entity_name'] = value ? values['entity_name'] : null;
                    }

                    values[this.name] = value;
                });

                let isAllSite = $('#business_sites_id').val() && $('#business_sites_id').val().includes(
                    'all_sites_in_entity');
                let isAllUnit = $('#business_units_id').val() && $('#business_units_id').val().includes(
                    'all_units_in_site');

                if (!values['business_entities_id']) {
                    toastr.error('Please select the business entities');
                    return false;
                }

                if (!values['business_sites_id']) {
                    toastr.error('Please select the business sites');
                    return false;
                }

                if (!isAllSite && !values['business_units_id']) {
                    toastr.error('Please select the business units');
                    return false;
                }

                if (isAllSite) {
                    values['site_name'] = 'All Sites';
                    values['unit_name'] = 'All Units';

                    // Set all units as default
                    values['business_units_id'] = 'all_units_in_entity:' + values['business_entities_id'];
                }

                if (isAllUnit) {
                    values['unit_name'] = 'All Units';
                }

                return values;
            }

            function getSites() {
                var data = {
                    entities_id: $("#business_entities_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#business_sites_id').html(result);
                    }
                });
            }

            function getUnits(formType = null) {
                var data = {
                    sites_id: $("#business_sites_id").val(),
                    units_id: $("#business_units_id").val(),
                    entities_id: $("#business_entities_id").val(),
                    form_type: formType
                };

                let url = '/business-units/get-units';
                if (formType == '_checkbox') {
                    url = '/business-units/get-split-units';
                }
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        if (formType == '_checkbox') {
                            $('#split_business_units_checkbox').html(result);
                        } else {
                            $('select#business_units_id').html(result);
                            $('select#business_units_from_id').html(result);
                        }
                    }
                });
            }

            function getGroupData(dataTable, groupBys) {
                let updateKey = null
                groupedData = dataTable.reduce((result, item, i) => {
                    let key = ''
                    groupBys.forEach(function(d) {
                        key = key + (item[d] ?? '') + '-';

                    })

                    if (!result[key]) {
                        result[key] = [];
                    }

                    const existingItemIndex = result[key].findIndex(function(d) {
                        return d.financial_year == item.financial_year && d.financial_month == item
                            .financial_month && d.coa == item.coa && d.coa_sub == item.coa_sub && d
                            .business_sites_id == item.business_sites_id && d.business_units_id ==
                            item.business_units_id
                    });

                    if (existingItemIndex >= 0) {
                        result[key][existingItemIndex] = item;
                        updateKey = key

                    } else {
                        result[key].push(item);
                    }

                    if (existingItemIndex >= 0) {
                        if (result[key][i] ?? false) {
                            result[key][i]['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                        }
                    }
                    return result;
                }, []);

                if (updateKey) {
                    groupedData[updateKey].map(function(d) {
                        d['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                        return d
                    })
                }

                return groupedData;
            }

            function checkEmptyString(text, defaultValue) {
                if (typeof text === "string" && text.trim() !== "") {
                    return text;
                } else if (typeof text === 'number') {
                    return text * 1;
                } else {
                    return defaultValue;
                }
            }

            function reloadTable() {
                table.clear();
                console.log('dataTable', dataTable);
                table.rows.add(dataTable);
                table.draw();
            }

            function removeDataTableBySelections() {
                let selectionRows = table.rows('.selected').data().toArray();
                // let data = getSelectedLocationPermissions();
                if (selectionRows.length > 0) {
                    let filtered = [];
                    dataTable.forEach(function(d) {
                        // console.log(d.coa, data.coa, d.coa_sub, data.coa_sub, d.financial_year, data.financial_year, d.financial_month, data.financial_month)
                        let selectedRow = selectionRows.find(row => row.business_units_id == d
                            .business_units_id && row.business_entities_id == d.business_entities_id &&
                            row.business_sites_id == d.business_sites_id)
                        if (!selectedRow) {
                            filtered.push(d)
                        }
                        // if (!(d.business_sites_id == data.business_sites_id && d.business_units_id == data.business_units_id && d.coa == data.coa && d.coa_sub == data.coa_sub && d.financial_year == data.financial_year && d.financial_month == data.financial_month)) {
                        //     filtered.push(d)
                        // }
                    });
                    return filtered;
                } else {
                    return dataTable
                }
            }

            function getFormData(form) {
                var unindexed_array = $(form).serializeArray();
                var indexed_array = {};

                $.map(unindexed_array, function(n, i) {
                    indexed_array[n['name']] = n['value'];
                });

                return indexed_array;
            }

            __page_leave_confirmation('#user_edit_form');

            $('#selected_contacts').on('ifChecked', function(event) {
                $('div.selected_contacts_div').removeClass('hide');
            });
            $('#selected_contacts').on('ifUnchecked', function(event) {
                $('div.selected_contacts_div').addClass('hide');
            });
            $('#allow_login').on('ifChecked', function(event) {
                $('div.user_auth_fields').removeClass('hide');
                $('#allowLoginHidden').val(1);
            });
            $('#allow_login').on('ifUnchecked', function(event) {
                $('div.user_auth_fields').addClass('hide');
                $('#allowLoginHidden').val(0);
            });

            $('#user_allowed_contacts').select2({
                ajax: {
                    url: '/contacts/customers',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term, // search term
                            page: params.page,
                            all_contact: true
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                },
                templateResult: function(data) {
                    var template = '';
                    if (data.supplier_business_name) {
                        template += data.supplier_business_name + "<br>";
                    }
                    template += data.text + "<br>" + LANG.mobile + ": " + data.mobile;

                    return template;
                },
                minimumInputLength: 1,
                escapeMarkup: function(markup) {
                    return markup;
                },
            });

            $('form#user_edit_form').validate({
                rules: {
                    first_name: {
                        required: true,
                    },
                    email: {
                        email: true,
                        remote: {
                            url: "/business/register/check-email",
                            type: "post",
                            data: {
                                email: function() {
                                    return $("#email").val();
                                },
                                user_id: {{ $user->id }}
                            }
                        }
                    },
                    password: {
                        minlength: 5
                    },
                    confirm_password: {
                        equalTo: "#password",
                    },
                    // username: {
                    //     minlength: 5,
                    //     remote: {
                    //         url: "/business/register/check-username",
                    //         type: "post",
                    //         data: {
                    //             username: function() {
                    //                 return $("#username").val();
                    //             },
                    //             @if (!empty($username_ext))
                    //                 username_ext: "{{ $username_ext }}"
                    //             @endif
                    //         }
                    //     }
                    // }
                },
                messages: {
                    password: {
                        minlength: 'Password should be minimum 5 characters',
                    },
                    confirm_password: {
                        equalTo: 'Should be same as password'
                    },
                    // username: {
                    //     remote: 'Invalid username or User already exist'
                    // },
                    email: {
                        remote: '{{ __('validation.unique', ['attribute' => __('business.email')]) }}'
                    }
                },

                submitHandler: function(form) {
                    var formData = getFormData(form);
                    formData['location_permissions'] = Array.from(new Set(dataTable.map(data =>
                        'location.' + data.business_entities_id)));
                    formData['location_entities_permissions'] = Array.from(new Set(dataTable.map(data =>
                        'location_entities.' + data.business_sites_id)));
                    formData['location_units_permissions'] = Array.from(new Set(dataTable.map(data =>
                        'location_units.' + data.business_units_id)));
                    console.log(formData)
                    $.ajax({
                        method: $(form).attr('method'),
                        url: $(form).attr('action'),
                        dataType: 'json',
                        data: formData,
                        success: function(result) {
                            if (result.success == true) {
                                toastr.success(result.msg);
                                window.onbeforeunload = null;
                                window.location = result.redirect;
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                },
            });

        });
    </script>
@endsection
