@extends('layouts.app')

@section('title')
    {{ trans_choice('accounting::lang.add', 1) }} {{ trans_choice('accounting::lang.account', 1) }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ Module::asset('accounting:css/plugins/vue.custom.css') }}">
@endsection

@section('content')

{{--    @component('accounting::components.section_header')--}}
{{--        @slot('title')--}}
{{--            {{ 'Sub chart of accounts : ' }}--}}
{{--        @endslot--}}
{{--        @slot('subtitle')--}}
{{--            {{ 'Update sub chart of accounts' }}--}}
{{--        @endslot--}}
{{--    @endcomponent--}}

    @include('accounting::layouts.nav')

    <!-- Main Content -->
@can('accounting.view')
    <section class="content no-print" style="margin-top: 24px;">
            <div class="row">
                <div class="col-md-12">
                    <div class="card-box">
                        <div class="card-box-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div style="display: flex; width:100%; align-items: center; justify-content: flex-end;">
                                            <button id="create-sub-coa" class="btn btn-primary ladda-button"
                                                style="padding: 15px 20px; margin: 20px 0 0 0; border:none;"
                                                data-style="expand-right">
                                                <span class="ladda-label">@lang('Create sub coa')</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
                                                {!! Form::select(
                                                    'business_entities_id',
                                                    array_merge(['' => 'All Entities'], $businessEntities->toArray()),
                                                    null,
                                                    [
                                                        'class' => 'form-control select2',
                                                        'style' => 'width: 100%;',
                                                        'data-placeholder' => 'All Entities',
                                                        'data-allow-clear' => 'true',
                                                    ],
                                                ) !!}
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}
                                                {!! Form::select('business_sites_id', [], null, [
                                                    'class' => 'form-control select2',
                                                    'style' => 'width: 100%;',
                                                ]) !!}
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                {!! Form::label('category_id', __('Departments') . ':') !!}
                                                {!! Form::select('category_id', [], null, [
                                                    'class' => 'form-control select2',
                                                    'style' => 'width: 100%;',
                                                    'placeholder' => __('All departments'),
                                                    'id' => 'category_id',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                {!! Form::label('coa_id', __('Chart Of Accounts') . ':') !!}
                                                {!! Form::select('coa_id', [], null, [
                                                    'class' => 'form-control select2',
                                                    'style' => 'width: 100%;',
                                                    'placeholder' => __('Chart Of Accounts'),
                                                    'id' => 'coa_id',
                                                ]) !!}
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
@else
    <div class="alert alert-danger">
        Not Authorized to access this feature
    </div>
@endcan
    <!-- ! Main Content -->

    <!-- Create Sub COA Modal -->
    <div class="modal fade create-sub-coa-modal" id="modalCreateSubCoa" role="dialog"
        aria-labelledby="gridSystemModalLabel">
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
                        {{--  Has All Entities --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="all-entities"
                                    style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                    <input id="all-entities" name="all_entities" type="checkbox" style="margin: 0;"
                                        @if (old('all_entities')) checked @endif>
                                    <span>All Entities</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('add_business_entities_id', __('business.business_entities') . ':') !!}
                                    {!! Form::select('add_business_entities_id', $addBusinessEntities, null, [
                                        'class' => 'form-control select2',
                                        'multiple',
                                        'style' => 'width: 100%;',
                                        'id' => 'add_business_entities_id',
                                    ]) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('add_business_sites_id', __('Business Sites') . ':') !!}
                                {!! Form::select('add_business_sites_id', $addBusinessSites, null, [
                                    'class' => 'form-control select2',
                                    'multiple',
                                    'style' => 'width: 100%;',
                                    'id' => 'add_business_sites_id',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div>
                            {!! Form::label('categories_id', __('Department') . ':') !!}<span class="text-danger label-large">*</span>
                            {!! Form::select('categories_id[]', $categories, null, [
                                'class' => 'form-control select2',
                                'required',
                                'multiple',
                                'style' => 'width: 100%;',
                                'id' => 'categories_id',
                                in_array(auth()->user()->roles[0]->id, [1, 4, 6]) ? 'enabled' : 'disabled',
                            ]) !!}
                        </div>
                    </div>


                    <div class="form-group">
                        {!! Form::label('add_coa_id', __('Charts Of Account') . ':') !!}
                        <div>
                            {!! Form::select('add_coa_id', $chartOfAccounts->pluck('name', 'id'), null, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'required',
                                'placeholder' => __('Charts Of account'),
                            ]) !!}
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
                                {!! Form::label('gl_code', __('GL Code')) !!}
                                <div>
                                    {!! Form::text('gl_code', null, ['class' => 'form-control', 'required', 'placeholder' => __('Gl Code')]) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('accounting_code', __('Accounting Code')) !!}
                                <div>
                                    {!! Form::text('accounting_code', null, [
                                        'class' => 'form-control',
                                        'required',
                                        'placeholder' => __('Accounting Code'),
                                    ]) !!}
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
    <div class="modal fade edit-sub-coa-modal" id="edit-sub-coa-modal" role="dialog" aria-labelledby="editModalLabel">
    </div>
    <!-- ! Edit Sub COA Modal -->
@endsection

@section('javascript')
    <script>
        let businessSiteOptions = [];
        $(document).ready(function() {
            initSites();

            let coa = @json($coa);
            let coaSubTable = $('#data-table-sub-coa').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                searching: true,
                ordering: false,
                order: [3, 'asc'],
                scrollX: true,
                buttons: [{
                    text: 'CSV',
                    action: function(e, dt, node, config) {
                        window.open('/accounting/sub-coa/export?type=csv', '_blank');
                    }
                }, {
                    text: 'Excel',
                    action: function(e, dt, node, config) {
                        window.open('/accounting/sub-coa/export?type=excel', '_blank');
                    }
                }, {
                    text: 'Excel 2007',
                    action: function(e, dt, node, config) {
                        window.open('/accounting/sub-coa/export?type=excel_2007',
                            '_blank');
                    }
                }, ],
                ajax: {
                    method: 'get',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            search: params.search.value,
                            business_entities_id: $('#business_entities_id').val(),
                            business_sites_id: $('#business_sites_id').val(),
                            category_id: $('#category_id').val(),
                            coa_id: $('#coa_id').val(),
                        }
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

            getSites();
            initDepartments()
            initCoa()

            $("#business_entities_id").on('change', function() {
                $("#business_sites_id").val(null).trigger('change');
                $("#business_sites_id").empty();
                initSites();
            });

            $('#business_sites_id').on('change', function() {
                $('#coa_id').val(null).trigger('change');
                $('#coa_id').empty();
                initCoa();
            })

            $('#category_id').on('change', function() {
                $('#coa_id').val(null).trigger('change');
                $('#coa_id').empty();
                initCoa();
            });

            $(document).on('change', '#coa_id',
                function() {
                    initCoa()
                    coaSubTable.ajax.reload()
                });

            $(document).on('click', '#create-sub-coa', function() {
                $('.create-sub-coa-modal').modal('show')
            });

            $(document).on('submit', '#sub-coa-create-form', function(e) {
                e.preventDefault()
                var data = getPayload()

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

            });

            $(document).on('change', '#add_business_entities_id, #add_business_sites_id, #categories_id', function(
                e) {
                getCoa()
            });

            $(document).on('change', '#business_units_id', function() {
                coaSubTable.ajax.reload();
            });

            $(document).on('change', '#add_business_entities_id', function() {
                getSites();
                filterSelectedEntitySites()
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

            $(document).on('change', '#all-entities', function() {
                const isChecked = $('#all-entities').is(':checked');
                const businessEntity = $('#add_business_entities_id').val();
                const businessSite = $('#add_business_sites_id').val();
                if (isChecked) {
                    $('#add_business_entities_id').select2({
                        disabled: true
                    })
                    $('#add_business_sites_id').select2({
                        disabled: true
                    })
                    filterSelectedAllEntitiesAndSites();

                } else {
                    $('#add_business_entities_id').select2({
                        disabled: false
                    })
                    $('#add_business_sites_id').select2({
                        disabled: false
                    })
                    $('#add_business_entities_id').val(null).change();
                    $('#add_business_sites_id').val(null).change();
                }
            });

            // $('.export-btn').on('click', function(e) {
            //     e.preventDefault();
            //     const type = $(this).data('type');
            //     window.location.href = `/accounting/sub-coa/export?type=${type}`;
            // });
        });

        function getPayload() {
            const payload = {
                all_entities: $('#sub-coa-create-form').find('#all-entities').is(':checked') ? 1 : 0,
                business_entities_id: $('#sub-coa-create-form').find('#add_business_entities_id')
                    .val(),
                business_sites_id: $('#sub-coa-create-form').find('#add_business_sites_id').val(),
                coa_id: $('#sub-coa-create-form').find('#add_coa_id').val(),
                name: $('#sub-coa-create-form').find('#name').val(),
                description: $('#sub-coa-create-form').find('#description').val(),
                gl_code: $('#sub-coa-create-form').find('#gl_code').val(),
                accounting_code: $('#sub-coa-create-form').find('#accounting_code').val(),
                categories_id: $('#sub-coa-create-form').find('#categories_id').val(),
                is_master: $('#sub-coa-create-form').find('#is_master').val(),
            }
            return payload;
        }

        function initSites() {
            const entityId = $('#business_entities_id').val();

            $('#business_sites_id').select2({
                width: '100%',
                placeholder: "All Sites",
                allowClear: true,
                ajax: {
                    url: "/accounting/business-site-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            size: 15,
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

        function initDepartments() {
            $('#category_id').select2({
                width: '100%',
                placeholder: "Select Departments",
                allowClear: true,
                closeOnSelect: true,
                ajax: {
                    url: `/accounting/categories`,
                    dataType: 'json',
                    delay: 250,
                    processResults: function(res, params) {
                        const filteredResults = res.data.filter(
                            item => item.name.toLowerCase().includes(params.term?.toLowerCase() || '') &&
                            item.name.toLowerCase() !== 'all function');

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

        function initCoa() {
            const businessEntityId = $("#business_entities_id").val();
            const businessSiteId = $("#business_sites_id").val();
            const departmentId = $('#category_id').val();

            $('select#coa_id').select2({
                placeholder: "{{ __('Charts Of Accounts') }}",
                allowClear: true,
                width: '100%',
                ajax: {
                    url: "/accounting/chart_of_account/get-chart-of-account-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                            size: 15,
                            business_entities_id: businessEntityId,
                            business_sites_id: businessSiteId,
                            department_id: departmentId,
                            // business_units_id: $("#business_units_id").val(),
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
                },
            });
        }

        function filterSelectedAllEntitiesAndSites() {
            $("#add_business_entities_id > option").prop("selected", "selected")
            $("#add_business_entities_id").trigger("change");
            getSites();
            filterSelectedEntitySites()
            $("#add_business_sites_id > option").prop("selected", "selected")
            $("#add_business_sites_id").trigger("change");
        }

        function filterSelectedEntitySites() {
            const businessEntityIds = $('#add_business_entities_id').val();
            const businessSiteIds = $('#add_business_sites_id').val();
            const filteredBusinessSiteIds = businessSiteOptions
                .filter((item) => businessEntityIds.includes(item.business_entity.id.toString()))
                .filter((item) => businessSiteIds.includes(item.id.toString()))
                .map((item) => item.id.toString());

            $('#add_business_sites_id').val(filteredBusinessSiteIds).trigger('change');
        }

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
            const businessEntity = $('#add_business_entities_id').val();
            if (businessEntity.length > 0) {
                $('#add_business_sites_id').select2({
                    width: '100%',
                    placeholder: "Business Sites",
                    allowClear: true,
                    closeOnSelect: false,
                    ajax: {
                        url: `/accounting/business-entities/site-by-entities`,
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                business_entities: businessEntity
                            };
                        },
                        processResults: function(res) {
                            const data = res.data || [];
                            businessSiteOptions = data;

                            const results = data.map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.name + ' ' +
                                        `(${item.business_entity.alias})`
                                };
                            });

                            return {
                                results: results
                            };
                        }
                    }
                });
            }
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
            const entities = $('#add_business_entities_id').val() ?? null;
            const sites = $('#add_business_sites_id').val() ?? null;
            const category = $('#category_id').val() ?? null;
            let data;

            if (entities || sites || category) {
                data = {
                    business_entities_id: entities,
                    business_sites_id: sites,
                    category_id: category
                };
            }
            $('#add_coa_id').select2({
                width: '100%',
                dropdownParent: $('#modalCreateSubCoa'),
                placeholder: "Chart of Accounts",
                allowClear: true,
                ajax: {
                    url: "/budget/coa-lists",
                    dataType: 'json',
                    delay: 250,
                    data: data,
                    processResults: function(res, params) {
                        const filteredResults = res.filter(item => item.name.toLowerCase().includes(params
                            .term?.toLowerCase() || ''));
                        return {
                            results: filteredResults.map(item => ({
                                id: item.id,
                                text: item.name
                            }))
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
