@extends('layouts.app')

@section('title', __('assetmanagement::lang.assets'))

@section('content')
    @includeIf('assetmanagement::layouts.nav')
    <!-- Main content -->
    <section class="content no-print">
        <div class="row">
            <div class="{{ $is_admin ? 'col-md-4' : 'col-md-12' }}">
                <div class="info-box bg-gray">
                    <div class="info-box-content">
                        <div class="info-box-text">@lang('assetmanagement::lang.total_assets_allocated_to_you')</div>
                        <div class="info-box-number">{{ @num_format($total_assets_allocated) }}</div>
                    </div>
                    <!-- /.info-box-content -->
                </div>
            </div>
            @if ($is_admin)
                <div class="col-md-4">
                    <div class="info-box bg-gray">
                        <div class="info-box-content">
                            <div class="info-box-text">@lang('assetmanagement::lang.total_assets')</div>
                            <div class="info-box-number">{{ @num_format($total_assets) }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-gray">
                        <div class="info-box-content">
                            <div class="info-box-text">@lang('assetmanagement::lang.total_assets_allocated')</div>
                            <div class="info-box-number">{{ @num_format($total_assets_allocated_for_all_users) }}</div>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                </div>
            @endif
        </div>

        <div class="row">
            @if ($is_admin)
                <div class="col-md-4">
                    <div class="box box-solid">
                        <div class="box-header">
                            <h3 class="box-title">@lang('assetmanagement::lang.assets_by_category')</h3>
                        </div>
                        <div class="box-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>@lang('product.category')</th>
                                        <th>@lang('assetmanagement::lang.total_assets')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($assets_by_category as $asset)
                                        <tr>
                                            <td>{{ $asset->category }}</td>
                                            <td>{{ @num_format($asset->total_quantity) }}</td>
                                        </tr>
                                    @endforeach
                                    @if (count($assets_by_category) == 0)
                                        <tr>
                                            <td colspan="2" class="text-center">@lang('lang_v1.no_data')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="box box-solid">
                        <div class="box-header">
                            <h3 class="box-title">@lang('assetmanagement::lang.expired_or_expiring_in_one_month')</h3>
                        </div>
                        <div class="box-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>@lang('assetmanagement::lang.assets')</th>
                                        <th>@lang('assetmanagement::lang.warranty_status')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($expiring_assets as $asset)
                                        <tr>
                                            <td>{{ $asset->name }} - {{ $asset->asset_code }}</td>
                                            <td>
                                                @if (empty($asset->max_end_date))
                                                    <span class="label bg-red">@lang('report.expired')</span>
                                                @else
                                                    @if (\Carbon\Carbon::parse($asset->max_end_date)->lessThan(\Carbon\Carbon::today()))
                                                        <span class="label bg-red">@lang('report.expired'):
                                                            {{ @format_date($asset->max_end_date) }}</span>
                                                    @else
                                                        <span class="label bg-yellow">@lang('assetmanagement::lang.expiring_on'):
                                                            {{ @format_date($asset->max_end_date) }}</span>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach

                                    @if (count($expiring_assets) == 0)
                                        <tr>
                                            <td colspan="2" class="text-center">@lang('lang_v1.no_data')</td>
                                        </tr>
                                    @endif

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-4 cat {{ $is_admin ? 'col-md-4' : 'col-md-12' }}">
                <div class="box box-solid">
                    <div class="box-header" style="height: 8.5rem">
                        <h3 class="box-title">
                            {{-- @lang('assetmanagement::lang.expired_or_expiring_in_one_month') --}}
                        </h3>
                    </div>
                    <div class="box-body" style="height: 11rem">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>@lang('product.category')</th>
                                    <th>@lang('assetmanagement::lang.total_assets_allocated_to_you')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($asset_allocation_by_category as $asset)
                                    <tr>
                                        <td>{{ $asset->category }}</td>
                                        <td>{{ @num_format($asset->total_quantity_allocated) }}</td>
                                    </tr>
                                @endforeach

                                @if (count($asset_allocation_by_category) == 0)
                                    <tr>
                                        <td colspan="2" class="text-center">@lang('lang_v1.no_data')</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('css')
    <style>
        .info-box {
            display: flex !important;
            flex-direction: column !important;
            padding: 14px !important;
        }

        .info-box .info-box-content {
            margin: 0 !important;
        }

        .info-box-text {
            color: var(--font-color-black);
        }
    </style>
@endsection
