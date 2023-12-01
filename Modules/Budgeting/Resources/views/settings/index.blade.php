@extends('layouts.app')
@section('title', __('Settings e-Budgeting'))

@section('content')
	@include('budgeting::layouts.nav')

<!-- Main content -->
<section class="content">
{!! Form::open(['url' => action([\Modules\Budgeting\Http\Controllers\BudgetingController::class, 'storeSettings']), 'method' => 'post', 'id' => 'bussiness_edit_form',
           'files' => true ]) !!}
    <div class="row">
        <div class="col-xs-12">
       <!--  <pos-tab-container> -->
        <div class="col-xs-12 pos-tab-container">
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 pos-tab-menu">
                <div class="list-group">
                    <a href="#" class="list-group-item text-center active">{{ __('Settings Budget Permissions') }}</a>
                </div>
            </div>
            <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10 pos-tab">
                <!-- tab 1 start -->
               @include('budgeting::settings.partials.set_permissions_user')
            </div>
        </div>
        <!--  </pos-tab-container> -->
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12 text-center">
            <button class="btn btn-danger btn-big" type="submit">@lang('business.update_settings')</button>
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
            });

             $(document).on('change', '#business_sites_id', function() {
               //  console.log('clicked business_sites_id')
                getUnits();
            });


             function getSites() {
                var data = {
                    entities_id : $("#business_entities_id").val()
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

            function getUnits() {
                var data = {
                    sites_id : $("#business_sites_id").val()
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
</script>
@endsection