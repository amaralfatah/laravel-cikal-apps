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
            <div class="row">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::label('tax_object_code', __('tax_rate.tax_object_code') . ':*') !!}
                                {!! Form::text('tax_object_code', null, [
                                    'class' => 'form-control',
                                    'required',
                                    'placeholder' => __('tax_rate.tax_object_code'),
                                    'id' => 'tax_object_code',
                                ]) !!}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::label('wht_art_name', __('tax_rate.wht_art') . ':*') !!}
                                {!! Form::text('wht_art_name', null, [
                                    'class' => 'form-control',
                                    'required',
                                    'placeholder' => __('tax_rate.wht_art'),
                                ]) !!}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('coa_id', __('Chart Of Account') . ':') !!}
                                    {!! Form::select('coa_id', $coa, null, [
                                        'class' => 'form-control select2',
                                        'required',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Chart Of Account'),
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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

        <div class="modal fade tax_rate_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
        <div class="modal fade tax_group_modal" role="dialog" aria-labelledby="gridSystemModalLabel">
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

@section('javascript')
    <script>
        $(document).ready(function() {
            //Tax Rates table
            var tax_rates_table = $('#tax_rates_table').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 25,
                // ajax: '/tax-rates/setting',
                ajax: {
                    url: '/tax-rates/setting',
                    data: function(d) {
                        // d.tax_desc = $('#tax_object_desc').val();
                        d.tax_code = $('#tax_object_code').val();
                        d.wht_art = $('#wht_art_name').val();
                        d.coa_id = $('#coa_id').val();
                    },
                },
                columns: [{
                        data: 'tax_object_desc',
                    },
                    {
                        data: 'tax_object_code',
                    },
                    {
                        data: 'amount',
                        render: function(data, type, row) {
                            // Convert decimal to percentage
                            var percentage = (parseFloat(data) * 100).toFixed(2).replace(/\.?0+$/, '') + '%';
                            return percentage;
                        },
                    },
                    {
                        data: 'amount_non_npwp',
                        render: function(data, type, row) {
                            // Convert decimal to percentage
                            var percentage = (parseFloat(data) * 100).toFixed(2).replace(/\.?0+$/, '') + '%';
                            return percentage;
                        },
                    },
                    {
                        data: 'name',
                    },
                    {
                        data: 'coa_name',
                        searchable: false,
                    },
                    {
                        data: 'coa_code',
                        searchable: false,
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false,
                    },
                ],
                columnDefs: [{
                    targets: 2,
                    orderable: false,
                    searchable: false,
                }, ],
            });


            $(document).on('change', '#tax_object_desc', function() {
                fetchDataTaxRate();
            });
            $(document).on('change', '#tax_object_code', function() {
                fetchDataTaxRate();
            });
            $(document).on('change', '#wht_art_name', function() {
                fetchDataTaxRate();
            });
            $(document).on('change', '#coa_id', function() {
                fetchDataTaxRate();
            });

            function fetchDataTaxRate() {
                tax_rates_table.ajax.reload();
            }

            $(document).on('click', 'button.delete_tax_rate_button', function() {
                swal({
                    title: LANG.sure,
                    text: LANG.confirm_delete_tax_rate,
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        var href = $(this).data('href');
                        var data = $(this).serialize();

                        $.ajax({
                            method: 'DELETE',
                            url: href,
                            dataType: 'json',
                            data: data,
                            success: function(result) {
                                if (result.success == true) {
                                    toastr.success(result.msg);
                                    tax_rates_table.ajax.reload();
                                    tax_groups_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                            },
                        });
                    }
                });
            });
        });
    </script>
@endsection
