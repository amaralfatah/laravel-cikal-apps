@extends('layouts.app')

@section('title')
    {{ $page_title }}
@endsection

@section('css')
    @include('accounting::report.partials.report_css')
@endsection

@section('content')

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ $page_title }}
        @endslot
    @endcomponent
    <!-- ! Content Header (Page header) -->

    <!-- Main content -->
    <section class="content no-print" id="vue-app" style="margin-top: 24px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card-box">
                    <div class="nav-tabs-custom">
                        <div class="card-box-header">
                            <div style="display: flex; align-items: center; justify-content: end;">
                                @component('accounting::components.download_action_button', [
                                    'url' => Request::url(),
                                    'filters' => http_build_query($filters),
                                    'options' => ['pdf'],
                                ])
                                @endcomponent
                            </div>
                        </div>
                        <div class="card-box-body" style="padding-top: 0; padding-bottom: 0;">
                            <form action="{{ Request::url() }}" id="financial_year_form">
                                <input type="hidden" name="view" value="{{ Request::get('view') }}">
                                <div class="row">
                                    {{-- @if (empty($only) || in_array('bo_list_filter_location_id', $only))
									<div class="col-md-3">
										<div class="form-group">
											{!! Form::label('bo_list_filter_location_id', __('Business Entities') . ':') !!}
											{!! Form::select('bo_list_filter_location_id', $business_locations, null, [
												'class' => 'form-control select2',
												'style' => 'width:100%',
												'placeholder' => __('lang_v1.all'),
											]) !!}
										</div>
									</div>
								@endif --}}
                                    {{-- @if (empty($only) || in_array('bo_list_filter_site_id', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('bo_list_filter_site_id', __('Business Sites') . ':') !!}
                                            {!! Form::select('bo_list_filter_site_id', $businessSites, null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('lang_v1.all'),
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif --}}
                                    {{-- @if (empty($only) || in_array('bo_list_filter_unit_id', $only))
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            {!! Form::label('bo_list_filter_unit_id', __('Business Units') . ':') !!}
                                            {!! Form::select('bo_list_filter_unit_id', $businessUnits, null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('lang_v1.all'),
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif --}}
                                    @if (empty($only) || in_array('entity_type', $only))
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                {!! Form::label('entity_type', __('Entity type') . ':') !!}
                                                <div>
                                                    {!! Form::select(
                                                        'entity_type',
                                                        [\App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT, \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN],
                                                        $coa->entity_type ?? null,
                                                        ['class' => 'form-control select2', 'style' => 'width: 100%;', 'required', 'placeholder' => __('Entity type')],
                                                    ) !!}
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label
                                                for="year">{{ trans_choice('accounting::general.financial_year', 1) }}</label>
                                            <input type="text" class="form-control year-datepicker" name="year"
                                                id="financial_year" v-model="financial_year">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div style="display: flex; align-items: center; justify-content: end;">
                                            <div class="filter-btn-row">
                                                <span class="input-group-btn">
                                                    <button type="submit"
                                                        class="btn bg-olive btn-flat">{{ trans_choice('accounting::lang.submit', 1) }}
                                                    </button>
                                                </span>
                                                <span class="input-group-btn">
                                                    <a href="{{ url('report/accounting/budget_overview?view=monthly&year=' . date('Y')) }}"
                                                        class="btn btn-danger btn-flat pull-right">{{ trans_choice('accounting::lang.clear', 1) }}!</a>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <ul class="nav nav-tabs" style="padding: 0 28px;">
                            <li class="nav-tab-item @if (Request::get('view') == 'monthly') active @endif">
                                <a href="{{ request()->view != 'monthly' ? $url->monthly : '#' }}" aria-expanded="true">
                                    <i class="fas fa-calendar" aria-hidden="true"></i>
                                    {{ trans_choice('accounting::lang.monthly', 1) }}
                                </a>
                            </li>
                            <li class="nav-tab-item @if (Request::get('view') == 'quarterly') active @endif">
                                <a href="{{ request()->view != 'quarterly' ? $url->quarterly : '#' }}"
                                    aria-expanded="true">
                                    <i class="fas fa-calendar" aria-hidden="true"></i>
                                    {{ trans_choice('accounting::lang.quarterly', 1) }}
                                </a>
                            </li>
                        </ul>
                        <div class="card-box-body">
                            <div class="tab-content">
                                <div class="tab-pane active">
                                    @switch(Request::get('view'))
                                        @case('monthly')
                                            @include('accounting::report.budget.partials.monthly_view')
                                        @break
                                        @case('quarterly')
                                            @include('accounting::report.budget.partials.quarterly_view')
                                        @break
                                        @default
                                            <div class="alert alert-info">
                                                {{ trans('accounting::lang.an_error_occurred') }}
                                            </div>
                                    @endswitch
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@stop

@section('javascript')
    @include('accounting::report.partials.report_js')
    <script>
        $(function() {
            $('#financial_year').on('change', function() {
                // document.getElementById('financial_year_form').submit();
            });
        });

        new Vue({
            el: '#vue-app',
            data() {
                return {
                    financial_year_start: "{{ $financial_year_start }}",
                    financial_year: "{{ $financial_year }}",
                    business_id: "{{ session('business.id') }}",
                    view: "{{ Request::get('view') }}",
                };
            },
        });
    </script>

    <script>
        $(document).on('change', '#bo_list_filter_location_id', function() {
            getSites();
        });

        $(document).on('change', '#bo_list_filter_site_id', function() {
            getUnits();
            getUnits('_checkbox');
        });

        function getSites() {
            var data = {
                entities_id: $("#bo_list_filter_location_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#bo_list_filter_site_id').html(result);
                }
            });
        }

        function getUnits(formType = null) {
            var data = {
                sites_id: $("#bo_list_filter_site_id").val(),
                entities_id: $("#bo_list_filter_location_id").val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#bo_list_filter_unit_id').html(result);
                }
            });
        }
    </script>
@endsection
