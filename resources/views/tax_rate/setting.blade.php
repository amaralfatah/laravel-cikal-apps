@extends('layouts.app')
@section('title', __('tax_rate.tax_rates'))

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- Content Header (Page header) -->
        <h1 style="margin-left: 0px">@lang('tax_rate.tax_system')
            <small>@lang('tax_rate.manage_your_tax_rates')</small>
        </h1>
    </section>
    @include('layouts.nav')


    <!-- Main content -->
    <section class="content">
        @component('components.widget', ['class' => 'box-primary', 'title' => __('tax_rate.all_your_tax_rates')])
            @can('tax_rate.create')
                @slot('tool')
                    <div class="box-tools">
                        <button type="button" class="btn btn-block btn-primary btn-modal"
                            data-href="{{ action([\App\Http\Controllers\TaxRateController::class, 'create']) }}"
                            data-container=".tax_rate_modal">
                            <i class="fa fa-plus"></i> @lang('messages.add')</button>
                    </div>
                @endslot
            @endcan
            @can('tax_rate.view')
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="tax_rates_table">
                        <thead>
                            <tr>
                                <th>@lang('tax_rate.tax_object_description')</th>
                                <th>@lang('tax_rate.tax_object_code')</th>
                                <th>@lang('tax_rate.tax_rate_npwp')</th>
                                <th>@lang('tax_rate.tax_rate_non_npwp')</th>
                                <th>@lang('tax_rate.wht_art')</th>
                                <th>@lang('Coa Name')</th>
                                <th>@lang('Coa Code')</th>
                                <th>@lang('messages.action')</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            @endcan
        @endcomponent

        @component('components.widget', ['class' => 'box-primary'])
            @slot('title')
                @lang('tax_rate.tax_groups') ( @lang('lang_v1.combination_of_taxes') ) @show_tooltip(__('tooltip.tax_groups'))
            @endslot
            @can('tax_rate.create')
                @slot('tool')
                    <div class="box-tools">
                        <button type="button" class="btn btn-block btn-primary btn-modal"
                            data-href="{{ action([\App\Http\Controllers\GroupTaxController::class, 'create']) }}"
                            data-container=".tax_group_modal">
                            <i class="fa fa-plus"></i> @lang('messages.add')</button>
                    </div>
                @endslot
            @endcan
            @can('tax_rate.view')
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="tax_groups_table">
                        <thead>
                            <tr>
                                <th>@lang('tax_rate.name')</th>
                                <th>@lang('tax_rate.rate')</th>
                                <th>@lang('tax_rate.sub_taxes')</th>
                                <th>@lang('messages.action')</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            @endcan
        @endcomponent

        <div class="modal fade tax_rate_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
        </div>
        <div class="modal fade tax_group_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
        </div>

    </section>
    <!-- /.content -->
@endsection

@section('css')
    <style>
        .no-print {
            margin-left: 34px;
        }

        @media (min-width:768px) {
            .navbar {
                margin-left: 37px;
                border-radius: 10px;
                min-height: 69px;
            }
        }
    </style>

@endsection
