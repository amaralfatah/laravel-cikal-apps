@extends('accounting::layouts.app')

@section('title')
    {{ trans_choice('accounting::lang.add', 1) }} {{ trans_choice('accounting::lang.account', 1) }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ Module::asset('accounting:css/plugins/vue.custom.css') }}">
@endsection

@section('content')
    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ 'Sub chart of accounts : ' }}
        @endslot
        @slot('subtitle')
            {{ 'Update sub chart of accounts' }}
        @endslot
    @endcomponent

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    <!-- Main Content -->
    @can('product.view')
        <section class="content no-print">
            <div class="row">
                <div class="col-md-12">
                    <div class="card-box">
                        <div class="card-box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
                                                {!! Form::select('business_entities_id', $businessEntities, null, [
                                                    'class' => 'form-control select2',
                                                    'required',
                                                    'style' => 'width: 100%;',
                                                    'placeholder' => __('business.business_entities'),
                                                ]) !!}
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}
                                                {!! Form::select(
                                                    'business_sites_id',
                                                    $businessIdentityDefault ? $businessIdentityDefault->default_dropdown_sites ?? $businessSites : $businessSites,
                                                    null,
                                                    [
                                                        'class' => 'form-control select2',
                                                        'required',
                                                        'style' => 'width: 100%;',
                                                        'placeholder' => __('business.business_locations'),
                                                    ],
                                                ) !!}
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {!! Form::label('business_units_id', __('business.business_units') . ':') !!}
                                                {!! Form::select(
                                                    'business_units_id',
                                                    $businessIdentityDefault ? $businessIdentityDefault->default_dropdown_units ?? $businessUnits : $businessUnits,
                                                    null,
                                                    [
                                                        'class' => 'form-control select2',
                                                        'required',
                                                        'style' => 'width: 100%;',
                                                        'placeholder' => __('business.business_units'),
                                                    ],
                                                ) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label for="coa_id">{{ __('Charts Of Accounts') . ':' }}</label>
                                                <select name="coa_id" id="coa_id" class="form-control select2">
                                                    @if (!empty($coa))
                                                        <option value="{{ $coa->id }}">{{ $coa->name }}
                                                            ({{ $coa->gl_code }})</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <button id="create-sub-coa" class="btn  btn-primary ladda-button width-100 "
                                                    style="padding: 15px 20px;margin: 0px;margin-top: 20px;  border:none"
                                                    data-style="expand-right">
                                                    <span class="ladda-label">@lang('Create sub coa')</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table id="data-table-sub-coa" class="table table-striped table-condensed table-hover">
                                        <thead>
                                            <tr>
                                                <th style="font-size: 13px;">Action</th>
                                                <th style="font-size: 13px;">COA Name</th>
                                                <th style="font-size: 13px;">Sub COA Name</th>
                                                <th style="font-size: 13px;">Accounting Code</th>
                                                <th style="font-size: 13px;">GL Code</th>
                                                <th style="font-size: 13px;">Active</th>
                                                <th style="font-size: 13px;">Entities</th>
                                                <th style="font-size: 13px;">Sites</th>
                                                <th style="font-size: 13px;">Departments</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endcan
    <!-- ! Main Content -->

    <!-- Create Sub COA Modal -->
    <div class="modal fade create-sub-coa-modal" role="dialog" aria-labelledby="gridSystemModalLabel">
        <div class="modal-dialog modal-lg" role="document" style="width: 60%">
            <div class="modal-content">
                {!! Form::open([
                    'url' => action([\Modules\Accounting\Http\Controllers\CoaSubController::class, 'store']),
                    'method' => 'POST',
                    'id' => 'sub-coa-create-form',
                ]) !!}

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">@lang('Create sub coa')</h4>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('add_business_entities_id', __('business.business_entities') . ':') !!}
                                    {!! Form::select('add_business_entities_id', $addBusinessEntities, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'id' => 'add_business_entities_id',
                                        'placeholder' => __('business.business_entities'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('add_business_sites_id', __('business.business_locations') . ':') !!}
                                    {!! Form::select('add_business_sites_id', $addBusinessSites, null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'id' => 'add_business_sites_id',
                                        'placeholder' => __('business.business_locations'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('add_business_units_id', __('business.business_units') . ':') !!}
                                    {!! Form::select('add_business_units_id', $addBusinessUnits, null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'id' => 'add_business_units_id',
                                        'placeholder' => __('business.business_units'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        {!! Form::label('name', __('Sub chart of account name') . ':*') !!}
                        <div>
                            {!! Form::text('name', null, ['class' => 'form-control', 'required', 'placeholder' => __('sub coa name')]) !!}
                        </div>
                    </div>
                    <div class="form-group">
                        {!! Form::label('description', __('Sub chart of account description') . ':') !!}
                        <div>
                            {!! Form::textarea('description', null, ['class' => 'form-control', 'placeholder' => __('description')]) !!}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('add_coa_id', __('Charts of account name') . ':') !!}
                                <div>
                                    {!! Form::select('add_coa_id', [optional($coa)->id => optional($coa)->name], optional($coa)->id ?? null, [
                                        'class' => 'form-control select2',
                                        'disabled',
                                        'style' => 'width: 100%;',
                                        'required',
                                        'placeholder' => __('Charts Of account name'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::label('add_entity_type', __('Entity type') . ':') !!}
                                <div>
                                    {!! Form::select(
                                        'add_entity_type',
                                        [\App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT, \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN],
                                        optional($coa)->entity_type ?? null,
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
                                    {!! Form::select('is_master', [1 => 'Yes', 0 => 'No'], '1', [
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
                    <button type="submit" id="sub-coa-create-form-btn" class="btn btn-primary">@lang('messages.save')</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
                </div>

                {!! Form::close() !!}
            </div>
        </div><!-- /.modal-content -->
    </div>
    <!-- ! Create Sub COA Modal -->

    <!-- Edit Sub COA Modal -->
    <div class="modal fade edit-sub-coa-modal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true" data-backdrop="static" data-keyboard="false"> </div>
    <!-- ! Edit Sub COA Modal -->
@endsection

@section('javascript')
    <script>
        $(document).ready(function() {
            let coa = @json($coa);
            let coaSubTable = $('#data-table-sub-coa').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: true,
                order: [3, 'asc'],
                fixedColumns: {
                    left: 1
                },
                scrollX: true,
                ajax: {
                    method: 'get',
                    dataType: 'json',
                    data: function(d) {
                        return Object.assign({}, d, getAllInput());
                    },
                    url: '/accounting/sub-coa/table-coa-sub',
                },
                columns: [{
                        data: 'action',
                        name: 'action',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'chart_of_account',
                        name: 'chart_of_account'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'accounting_code',
                        name: 'accounting_code'
                    },
                    {
                        data: 'gl_code',
                        name: 'gl_code'
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
                        className: 'text-center'
                    },
                    {
                        data: 'business_locations',
                        name: 'business_locations',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'business_sites',
                        name: 'business_sites',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'departments',
                        name: 'departments',
                        searchable: false,
                        orderable: false
                    },
                ],
            });

            $(document).on('click', '#create-sub-coa', function() {
                const coaId = $('#coa_id').val();
                if (coaId) {
                    $('.create-sub-coa-modal').modal('show')
                } else {
                    swal({
                        title: 'Sub chart of account',
                        text: 'Please select chart of account',
                        icon: 'warning',
                        dangerMode: true,
                    });
                }
            });

            $(document).on('submit', '#sub-coa-create-form', function(e) {
                e.preventDefault()
                var data = getAllInput()
                console.log(data);
                $.ajax({
                    method: 'post',
                    url: $(this).attr('action'),
                    dataType: 'json',
                    data: data,
                    beforeSend: function(xhr) {
                        __disable_submit_button($(this).find('button[type="submit"]'));
                    },
                    success: function(result) {
                        if (result.success == true) {
                            $('div.account_model').modal('hide');
                            toastr.success(result.msg);
                            coaSubTable.ajax.reload();
                            $('.create-sub-coa-modal').modal('hide')
                            $('#name').val(null);
                            $('#description').val(null);
                        } else {
                            // toastr.error(result.msg);
                            swal({
                                title: 'Sub chart of account',
                                text: result.msg,
                                icon: "warning",
                                // buttons: true,
                                dangerMode: true,
                            });
                        }
                        $('#sub-coa-create-form-btn').attr('disabled', false);

                    },
                });
            });

            $(document).on('submit', '#sub-coa-edit-form', function(e) {
                e.preventDefault()
                var data = $(this).serialize();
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

                            coaSubTable.ajax.reload();
                            $('.edit-sub-coa-modal').html('')
                        } else {
                            toastr.error(result.msg);
                        }
                        $('#sub-coa-edit-button').attr('disabled', false);

                    },
                });
            });

            $(document).on('change', '#business_entities_id', function() {
                getSites();
                getUnits();
                coaSubTable.ajax.reload();
            });

            $(document).on('change', '#business_sites_id', function() {
                getUnits();
                getUnits('_checkbox');
                coaSubTable.ajax.reload();
            });

            $(document).on('change', '#business_units_id', function() {
                coaSubTable.ajax.reload();
            });

            $(document).on('change', '#add_business_entities_id', function() {
                getSitesAdd();
            });

            $(document).on('change', '#add_business_sites_id', function() {
                getUnitsAdd();
            });

            $(document).on('change', '#coa_id', function() {
                const payload = {
                    id: $('#coa_id').val(),
                };

                $.ajax({
                    url: `/accounting/chart_of_account/get-coa-by-id/${payload.id}`,
                    method: 'get',
                    dataType: 'json',
                    success: function(result) {
                        const option = document.createElement('option');
                        option.value = result.id;
                        option.textContent = result.name
                        // const selectElement = document.getElementById('add_coa_id');
                        const selectElement = document.querySelector(
                            'select[name="add_coa_id"]');
                        selectElement.appendChild(option);
                        selectElement.value = result.id;
                        $('#add_coa_id').trigger('change');
                        // $(selectElement).select2().trigger('change');

                        const opt = document.createElement('option');
                        opt.value = result.entity_type;
                        opt.textContent = result.entity_type;
                        const selectEntity = document.querySelector(
                            'select[name="add_entity_type"]');
                        selectEntity.appendChild(opt);
                        selectEntity.value = result.entity_type;
                        $('#add_entity_type').trigger('change');

                    }
                });
                const newUrl = `/accounting/sub-coa/show-all/${payload.id || 0}`;
                history.pushState(null, '', newUrl);
                coaSubTable.ajax.reload();
            });

            $(document).on('change', '#entity_type', function() {
                getCoa();
                coaSubTable.ajax.reload();
            });

            $(document).on('change', '#is_active', function() {
                coaSubTable.ajax.reload();
            });

            $(document).on('change', '#is_master', function() {
                coaSubTable.ajax.reload();
            });

            $(document).on('click', '.table-button', function() {
                let id = this.getAttribute('data-id')
                let type = this.getAttribute('data-button-type')
                if (type == 'delete') {
                    swal({
                        title: LANG.sure,
                        text: LANG.confirm_delete_barcode,
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    }).then((willDelete) => {
                        if (willDelete) {
                            var href = '/accounting/sub-coa/delete/' + id
                            var data = $(this).serialize();

                            $.ajax({
                                method: "DELETE",
                                url: href,
                                dataType: "json",
                                data: data,
                                success: function(result) {
                                    if (result.success === true) {
                                        toastr.success(result.msg);
                                        coaSubTable.ajax.reload();
                                    } else {
                                        // toastr.error(result.msg);
                                        swal({
                                            title: 'Coa Sub',
                                            text: result.msg,
                                            icon: "warning",
                                            // buttons: true,
                                            dangerMode: true,
                                        });
                                    }
                                }
                            });
                        }
                    });
                }

                if (type == 'edit') {
                    $.ajax({
                        method: 'put',
                        url: '/accounting/sub-coa/edit/' + id,
                        success: function(result) {
                            if (result) {
                                // toastr.success(result.msg);
                                coaSubTable.ajax.reload();
                                $('.edit-sub-coa-modal').html(result).modal('show');
                                // $('.edit-sub-coa-modal').html(result)
                                // $('.edit-sub-coa-modal').modal('show')
                            } else {
                                toastr.error(result.msg);
                            }


                        },
                    });


                }

            });

            initChartOfAccountSelect2();
        });

        function getAllInput() {
            var values = {};
            const urlObject = new URL(window.location.href),
                pathSegments = urlObject.pathname.split('/'),
                param = pathSegments[pathSegments.length - 1];

            $('.form-control').each(function() {
                values[this.name] = this.value;
            });
            values['coa_id'] = param;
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

        function getSitesAdd() {
            var data = {
                entities_id: $("#add_business_entities_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#add_business_sites_id').html(result);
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

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    if (formType == '_checkbox') {
                        $('#split_business_units_checkbox').html(result);
                    } else {
                        $('select#business_units_id').html(result);
                    }
                }
            });
        }

        function getUnitsAdd() {
            var data = {
                sites_id: $("#add_business_sites_id").val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#add_business_units_id').html(result);
                }
            });
        }

        function getCoa() {
            var data = {
                sites_id: $("#business_sites_id").val(),
                units_id: $("#business_units_id").val(),
                entities_id: $("#business_entities_id").val(),
                entity_type: $("#entity_type").val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-coa',
                dataType: 'html',
                data: data,
                success: function(result) {
                    console.log('result', result)
                    $('select#coa_id').html(result);

                }
            })
        }

        function initChartOfAccountSelect2() {
            $('select#coa_id').select2({
                placeholder: "{{ __('Charts Of Accounts') }}",
                allowClear: true,
                width: '100%',
                ajax: {
                    url: "/accounting/sub-coa/get-chart-of-account-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            // entity_type: '', // @note: add if needed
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
                            id: '',
                            text: "{{ __('Charts Of Accounts') }}"
                        });

                        return {
                            results: results
                        };
                    }
                },
            });
        }
    </script>
@endsection

@section('css')
    <style>
        .mw-20 {
            max-width: 20px;
            width: 20px;
        }
    </style>
@endsection
