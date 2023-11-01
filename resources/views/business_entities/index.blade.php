@extends('layouts.app')
@section('title', __('business.business_locations'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
  
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary', 'title' => __( 'ALL ENTITIES' )])
        @slot('tool')
            <div class="box-tools">
                <button type="button" class="btn btn-block btn-primary btn-modal" 
                    data-href="{{action([\App\Http\Controllers\BusinessEntitiesController::class, 'create'])}}" 
                    data-container=".location_add_modal">
                    <i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
            </div>
        @endslot
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="business_entities_table">
                <thead>
                    <tr>
                        <th>Entitie Name</th>
                        <th>@lang( 'lang_v1.location_id' )</th>
                        <th>@lang( 'business.landmark' )</th>
                        <th>@lang( 'business.city' )</th>
                        <th>@lang( 'business.zip_code' )</th>
                        <th>@lang( 'business.state' )</th>
                        <th>@lang( 'business.country' )</th>
                        <th>@lang( 'messages.action' )</th>
                    </tr>
                </thead>
                <tbody>
                    <td>YAYASAN CIKAL</td>
                    <td>ID</td>
                    <td>JAKARTA</td>
                    <td>JAKARTA</td>
                    <td>12440</td>
                    <td>DKI</td>
                    <td>INDONESIA</td>
                    <td>
                        <button type="button" data-href=""
                            class="btn btn-xs btn-primary btn-modal" data-container=".location_edit_modal"><i
                                class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        <a href="" class="btn btn-success btn-xs"><i class="fa fa-wrench"></i></a>
                        
                       
                    </td>
                </tbody>
            </table>
        </div>
    @endcomponent

    <div class="modal fade location_add_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
    <div class="modal fade location_edit_modal" tabindex="-1" role="dialog" 
        aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
