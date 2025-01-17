@extends('layouts.app')
@section('title', __('Settings e-Budgeting'))
@section('css')

    <style>
        .select2-container--default .select2-selection--multiple {
            padding: 4px 8px;
            /*min-height: 34px;*/
        }
    </style>
@endsection
@section('content')
    @include('budgeting::layouts.nav')

    <!-- Main content -->
    <section class="content">
        {!! Form::open([
            'url' => action([\Modules\Budgeting\Http\Controllers\BudgetingController::class, 'setting']),
            'method' => 'post',
            'id' => 'bussiness_edit_form',
            'files' => true,
        ]) !!}
        <div class="row">
            <div class="col-xs-12" style="margin-top: 20px; margin-left: -10px">
                <!--  <pos-tab-container> -->
                <div class="col-xs-12 pos-tab-container">
                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 pos-tab-menu" style="margin-top: 0 !important;margin-bottom: 21px;">
                        <div class="list-group">
                            <a href="#"
                                class="list-group-item text-center active">{{ __('Settings Budget Permissions') }}</a>
                        </div>
                    </div>
                    <div class="col-lg-10 col-md-12 col-sm-12 col-xs-12 pos-tab" style="margin-top: 0 !important;">
                        <!-- tab 1 start -->
                        @include('budgeting::settings.partials.set_permissions_user')
                    </div>
                </div>
                <!--  </pos-tab-container> -->
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12 text-center">
                <button class="btn btn-danger btn-big" id="submit-bussiness-edit-form"
                    type="submit">@lang('business.update_settings')</button>
            </div>
        </div>
        {!! Form::close() !!}
    </section>
    <!-- /.content -->
@stop
@section('javascript')
    <script type="text/javascript">

        $(document).on('change', '#business_entities_id', function() {
            // console.log('clicked business_entities')
            getSites();
            getApproveBy();
        });

        $(document).on('change', '#business_sites_id', function() {
            //  console.log('clicked business_sites_id')
            getUnits();
            getApproveBy();
        });

        $(document).on('change', '#business_units_id', function() {
            //  console.log('clicked business_sites_id')
            getApproveBy();
        });

        function getApproveBy() {
            approveBy('owner');
            approveBy('creator');
            approveBy('requester');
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

        function approveBy(approveBy = 'owner') {
            var data = {
                entities_id: $("#business_entities_id").val(),
                site_id: $("#business_sites_id").val(),
                unit_id: $("#business_units_id").val(),
                approve_by: approveBy
            };

            $.ajax({
                method: 'POST',
                url: '/business-entities/approve-by',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#' + approveBy).html(result);
                }
            });
        }

        function getUnits() {
            var data = {
                sites_id: $("#business_sites_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#business_units_id').html(result);
                }
            });
        }

        $(document).ready(function() {

            $('.select2').select2({
                allowClear: true,
                placeholder: function() {
                    return $(this).data('placeholder');
                },
                width: '100%',
                selectionCssClass: 'select2-selection--default'
            });

            $('form#bussiness_edit_form')
                .submit(function(e) {
                    e.preventDefault();
                    // const data = Object.fromEntries(new FormData(e.target).entries());
                    const formData = new FormData(e.target),
                        business_entities_id = $('#business_entities_id').val(),
                        business_sites_id = $('#business_sites_id').val(),
                        business_units_id = $('#business_units_id').val(),
                        selectedOwners = $('#owner').val(),
                        selectedCreators = $('#creator').val(),
                        selectedRequesters = $('#requester').val(),
                        owner = selectedOwners.filter((id) => id !== ''),
                        creator = selectedCreators.filter((id) => id !== ''),
                        requester = selectedRequesters.filter((id) => id !== ''),
                        data = {
                            business_entities_id,
                            business_sites_id,
                            business_units_id,
                            owner,
                            creator,
                            requester,
                        };

                    // formData.set('owners[]', owners);
                    // formData.set('creators[]', creators);
                    // formData.set('requesters[]', requesters);
                    // const data = Object.fromEntries(formData.entries());

                    const action = this.action

                    $.ajax({
                        method: 'POST',
                        url: action,
                        dataType: 'json',
                        data: data,
                        beforeSend: function(xhr) {
                            // __disable_submit_button($(this).find('button[type="submit"]'));
                            // $('#submit-bussiness-edit-form').attr('disabled', false);
                        },
                        success: function(result) {
                            if (result.success == true) {
                                // $('div.location_edit_modal').modal('hide');
                                $(this).attr('disable', false);
                                toastr.success(result.msg);
                            } else {
                                $(this).attr('disable', false);
                                toastr.error(result.msg);
                            }
                            $('#submit-bussiness-edit-form').attr('disabled', false);
                        },
                    });

                });

        });
    </script>
@endsection
