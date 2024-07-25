@extends('layouts.app')
@section('title', __('business.business_units'))

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>@lang('business.business_units')
            <small>@lang('business.manage_your_business_units')</small>
        </h1>
        <!-- <ol class="breadcrumb">
                                                                            <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
                                                                            <li class="active">Here</li>
                                                                        </ol> -->
    </section>

    <!-- Main content -->
    <section class="content">
        @component('components.widget', ['class' => 'box-primary', 'title' => __('business.business_units_manage')])
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-block btn-primary btn-modal"
                        data-href="{{ action([\App\Http\Controllers\BusinessUnitController::class, 'create']) }}"
                        data-container=".units_add_modal">
                        <i class="fa fa-plus"></i> @lang('messages.add')</button>
                </div>
            @endslot
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="business_units_table">
                    <thead>
                        <tr>
                            <th>{{ __('Entitas Name') }}</th>
                            <th> Entitas alias</th>
                            <th>{{ __('Site Name') }}</th>
                            <th> Sites alias</th>
                            {{-- <th style='width: 20% !important;'>@lang('invoice.name_new_units')</th> --}}
                            <th style='width: 20% !important;'>Unit name</th>
                            <th> Type</th>
                            <th> Share rate</th>
                            <th> Active</th>
                            {{-- <th>@lang('business.landmark')</th>
                            <th>@lang('business.city')</th>
                            <th>@lang('business.zip_code')</th>
                            <th>@lang('business.state')</th>
                            <th>@lang('business.country')</th> --}}
                            {{-- <th>@lang('lang_v1.price_group')</th>
                            <th>@lang('invoice.invoice_scheme')</th>
                            <th>@lang('lang_v1.invoice_layout_for_pos')</th>
                            <th>@lang('lang_v1.invoice_layout_for_sale')</th> --}}
                            <th>@lang('messages.action')</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcomponent

        <div class="modal fade units_add_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
        </div>
        <div class="modal fade units_edit_modal" role="dialog" aria-labelledby="gridSystemModalLabel">
        </div>

    </section>
    <!-- /.content -->

@endsection
@section('javascript')

    <script src="{{ asset('js/business_units.js?v=' . $asset_v) }}"></script>

@endsection
