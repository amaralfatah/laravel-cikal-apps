@extends('layouts.app')
@section('title', __('report.stock_report'))
@section('content')


    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>{{ __('report.stock_report') }}</h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                @component('components.filters', ['title' => __('report.filters')])
                    {!! Form::open([
                        'url' => action([\App\Http\Controllers\ReportController::class, 'getStockReport']),
                        'method' => 'get',
                        'id' => 'stock_report_filter_form',
                    ]) !!}
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('location_id', __('Business Entities') . ':') !!}
                            {!! Form::select('location_id', $business_locations, null, [
                                                                'placeholder' => __('Business Entities'),
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'id' => 'location_id',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('site_id', __('Business Sites') . ':') !!}
                            {!! Form::select('site_id', $businessSites, null, [
                            'placeholder' => __('Business Sites'),
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'id' => 'site_id',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('unit_id', __('Business Units') . ':') !!}
                            {!! Form::select('unit_id', $businessUnits, null, [
                                                                'placeholder' => __('Business Units'),

                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'id' => 'unit_id',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('category_id', __('category.category') . ':') !!}
                            {!! Form::select('category', $categories, null, [
                                'placeholder' => __('category.category'),
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'id' => 'category_id',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('sub_category_id', __('product.sub_category') . ':') !!}
                            {!! Form::select('sub_category', [], null, [
                                'placeholder' => __('product.sub_category'),
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'id' => 'sub_category_id',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('brand', __('product.brand') . ':') !!}
                            {!! Form::select('brand', $brands, null, [
                                'placeholder' => __('product.brand'),
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::mylabel('unit', __('product.unit') . ':') !!}
                            {!! Form::select('unit', $units, null, [
                                'placeholder' => __('product.unit'),
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                            ]) !!}
                        </div>
                    </div>
                    @if ($show_manufacturing_data)
                        <div class="col-md-3">
                            <div class="form-group">
                                <br>
                                <div class="checkbox">
                                    <label>
                                        {!! Form::checkbox('only_mfg', 1, false, ['class' => 'input-icheck', 'id' => 'only_mfg_products']) !!} {{ __('manufacturing::lang.only_mfg_products') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endif
                    {!! Form::close() !!}
                @endcomponent
            </div>
        </div>
        @can('view_product_stock_value')
            <div class="row">
                <div class="col-md-12">
                    @component('components.widget', ['class' => 'box-solid'])
                        <table class="table no-border">
                            <tr>
                                <td>@lang('report.closing_stock') (@lang('lang_v1.by_purchase_price'))</td>
                                <td>@lang('report.closing_stock') (@lang('lang_v1.by_sale_price'))</td>
                                <td>@lang('lang_v1.potential_profit')</td>
                                <td>@lang('lang_v1.profit_margin')</td>
                            </tr>
                            <tr>
                                <td>
                                    <h3 id="closing_stock_by_pp" class="mb-0 mt-0"></h3>
                                </td>
                                <td>
                                    <h3 id="closing_stock_by_sp" class="mb-0 mt-0"></h3>
                                </td>
                                <td>
                                    <h3 id="potential_profit" class="mb-0 mt-0"></h3>
                                </td>
                                <td>
                                    <h3 id="profit_margin" class="mb-0 mt-0"></h3>
                                </td>
                            </tr>
                        </table>
                    @endcomponent
                </div>
            </div>
        @endcan
        <div class="row">
            <div class="col-md-12">
                @component('components.widget', ['class' => 'box-solid'])
                    @include('report.partials.stock_report_table')
                @endcomponent
            </div>
        </div>
    </section>
    <!-- /.content -->

@endsection

@section('javascript')
    <script src="{{ asset('js/report.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/laravel.js') }}"></script>
        <script type="text/javascript">
        $(document).ready(function() {
            getSites();

            $(document).on('change', '#location_id', function() {
                getSites();
            });

            $(document).on('change', '#site_id', function() {
                getUnits();
            });
        });

        function getSites() {
            var data = {
                entities_id: $("#location_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    console.log("Data dari server:", result);
                    $('select#site_id').html(result);
                },
                error: function(xhr, status, error) {
                    console.error("Kesalahan AJAX:", status, error);
                }
            });
        }

        function getUnits() {
            var data = {
                sites_id: $("#site_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    console.log("Data dari server:", result);
                    $('select#unit_id').html(result);
                },
                error: function(xhr, status, error) {
                    console.error("Kesalahan AJAX:", status, error);
                }
            });
        }
    </script>


@endsection
