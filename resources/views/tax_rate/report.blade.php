@extends('layouts.app')
@section('title', __('tax_rate.tax_rates'))
@section("css")
<style>
.card-box {
    position: relative;
    width: 100%;
}

.table-responsive {
    width: 100%;
    margin-bottom: 20px;
    overflow-x: auto;
    position: relative;
}

.table {
    margin-bottom: 0;
    white-space: nowrap;
}
#table-tax-budget-report_wrapper {
    width: 100%;
    overflow-x: unset !important;
}
</style>
@endsection
@section('content')
    @include('tax_rate.partials.nav')

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="row">
                <div class="col-md-12" style="margin-bottom: 24px;">
                    <div id="filter-card" class="card-box">
                        <div class="card-box-header cursor-pointer" data-toggle="collapse" data-parent="#filter-card" href="#collapseFilter">
                            <h3 class="card-box-title" style="margin: 0;">
                                {{ __('report.filters') }}
                            </h3>
                        </div>
                        <div id="collapseFilter" class="panel-collapse active collapse in" aria-expanded="true">
                            <div class="card-box-body" style="padding-top: 0;">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_location_id', __('Business Entities') . ':') !!}
                                            {!! Form::select('tax_list_filter_location_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('Business Entities'),
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_site_id', __('Business Sites') . ':') !!}
                                            {!! Form::select('tax_list_filter_site_id', [], null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('Business Sites'),
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('tax_list_filter_date_range', __('report.date_range') . ':') !!}
                                            {!! Form::text('tax_list_filter_date_range', null, [
                                                'placeholder' => __('lang_v1.select_a_date_range'),
                                                'class' => 'form-control app-daterange-picker',
                                                'readonly',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="box box-warning">

                    <div class="box-body">

                        <div class="tab-container">
                            <ul class="nav nav-tabs nav-tabs-left nav-centered" role="tablist">
                                <li role="presentation" class="active">
                                    <a href="#dash-own" data-toggle="tab" role="tab">
                                        TAX REPORT
                                    </a>
                                </li>
                                {{-- <li role="presentation">
                                    <a href="#document" data-toggle="tab" role="tab">
                                        DOCUMENT
                                    </a>
                                </li>
                                <li role="presentation">
                                    <a href="#report" data-toggle="tab" role="tab">
                                        REPORT
                                    </a>
                                </li> --}}

                            </ul>
                            <div id="my_side_tabs" class="tab-content side-tabs side-tabs-left">
                                <div class="tab-pane fade in active" id="dash-own" role="tabpanel">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            {{-- <div class="col-md-4">
                                                <h3>LIST</h3>
                                            </div> --}}
                                        </div>
                                        <div class="tab-pane active" id="product_list_tab">
                                            <button class="btn btn-success pull-right" id="showDownloadModal">
                                                <i class="fa fa-download"></i> {{ __('Download Tax Form') }}
                                            </button>
                                            <br><br>
                                        </div>
                                        <br>
                                        <div class="row mt-5">
                                            <div class="table-responsive tbl-own">
                                                <table id="table-tax-budget-report"
                                                    class="table table-striped table-condensed table-hover" style="overflow-x: unset !important;">
                                                    <thead>
                                                        <tr>
                                                            <th>Budget No</th>
                                                            <th>Amount</th>
                                                            <th>{{ __('Tax Selection') }}</th>
                                                            <th>Chart of Account</th>
                                                            <th>Date</th>
                                                            <th>Requiring attention</th>
                                                            <th>{{ __('Payment status') }}</th>
                                                            <th>Business Entities</th>
                                                            <th>Business Sites</th>
                                                            <th>Business Units</th>
                                                            <th>Budget Type</th>
                                                            <th>{{ __('Approve creator') }}</th>
                                                            <th>{{ __('Approve owner') }}</th>
                                                            <th>{{ __('Approve controller') }}</th>
                                                            <th>{{ __('Reported Documents') }}</th>
                                                            <th>Added By</th>
                                                            <th>{{ __('Vendor Name') }}</th>
                                                            <th>{{ __('Vendor Email') }}</th>
                                                            <th>{{ __('Vendor Phone Number') }}</th>
                                                            <th>{{ __('Vendor Tax Number') }}</th>
                                                            <th>{{ __('Vendor Bank Name') }}</th>
                                                            <th>{{ __('Vendor Bank No') }}</th>
                                                            <th>{{ __('Vendor Bank Account Holder') }}</th>
                                                            <th>Invoice</th>
                                                            <th>Description</th>
                                                        </tr>
                                                    </thead>
                                                    {{-- <tbody>
                                                    <tr>
                                                        <td>INV-123123</td>
                                                        <td>18-Oct-23</td>
                                                        <td>Pembelian alat peraga</td>
                                                        <td>Advace</td>
                                                        <td>Expense</td>
                                                        <td>All</td>
                                                        <td>50.000.000</td>
                                                        <td>
                                                            <span class="text-primary">On Process</span>
                                                        </td>
                                                        <td>
                                                            <a href="">
                                                                <i class="fa fa-eye"
                                                                    class="text-primary"></i>
                                                            </a>
                                                            <a href="">
                                                                <i class="fa fa-edit"
                                                                    class="text-warning"></i>
                                                            </a>
                                                            <a href="">
                                                                <i class="fa fa-trash"
                                                                    class="text-danger"></i>
                                                            </a>
                                                        </td>
                                                    </tr>

                                                    </tbody> --}}
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="document" role="tabpanel">
                                    <h3>Budget Document</h3>
                                    <div class="row">
                                        <div class="table-responsive tbl-own">
                                            <table id="data-table-recent"
                                                class="table table-striped table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Date</th>
                                                        <th>Description</th>
                                                        <th>Budget Type</th>
                                                        <th>CoA</th>
                                                        <th>Payment Date</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>INV-123123</td>
                                                        <td>18-Oct-23</td>
                                                        <td>Pembelian alat peraga</td>
                                                        <td>Advance</td>
                                                        <td>Expense</td>
                                                        <td>19-Oct-23</td>
                                                        <td>50.000.000</td>
                                                        <td>Not Reported</td>
                                                        <td>
                                                            <b>Upload</b>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="report" role="tabpanel">
                                    <h3>Budget Document</h3>
                                    <div class="row">
                                        <div class="table-responsive tbl-own">
                                            <table id="data-table-recent"
                                                class="table table-striped table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Date</th>
                                                        <th>Description</th>
                                                        <th>Budget Type</th>
                                                        <th>CoA</th>
                                                        <th>Invoice</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>INV-123123</td>
                                                        <td>18-Oct-23</td>
                                                        <td>Pembelian alat peraga</td>
                                                        <td>Advance</td>
                                                        <td>Expense</td>
                                                        <td>19-Oct-23</td>
                                                        <td>50.000.000</td>
                                                        <td>
                                                            <span class="text-success">Paid</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>INV-123123</td>
                                                        <td>18-Oct-23</td>
                                                        <td>Pembelian alat peraga</td>
                                                        <td>Advance</td>
                                                        <td>Expense</td>
                                                        <td>19-Oct-23</td>
                                                        <td>50.000.000</td>
                                                        <td>
                                                            <span class="text-success">Paid</span>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="status_modal" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
    <div class="modal fade" id="downloadTaxFormModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title">Download Tax Form</h4>
                </div>
                <div class="modal-body">
                    <form id="downloadTaxFormFilter">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('download_filter_location_id', __('Business Entities') . ':') !!}
                                    {!! Form::select('download_filter_location_id', [], null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width:100%',
                                        'placeholder' => __('Business Entities'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('download_filter_site_id', __('Business Sites') . ':') !!}
                                    {!! Form::select('download_filter_site_id', [], null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width:100%',
                                        'placeholder' => __('Business Sites'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('download_filter_unit_id', __('Business Units') . ':') !!}
                                    {!! Form::select('download_filter_unit_id', [], null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width:100%',
                                        'placeholder' => __('Business Units'),
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('download_vat_filter', __('VAT') . ':') !!}
                                    {!! Form::select('download_vat_filter', 
                                        [
                                            '' => __('All VAT'),
                                            'yes' => 'Yes',
                                            'no' => 'No'
                                        ],
                                        null,
                                        [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'data-placeholder' => __('All VAT'),
                                            'data-allow-clear' => 'true'
                                        ]
                                    ) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('download_withholding_tax_id', __('Withholding Tax') . ':') !!}
                                    {!! Form::select(
                                        'download_withholding_tax_id',
                                        ['' => __('All Withholding Tax')] + $withholding_taxes,
                                        null,
                                        [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'placeholder' => __('Select Withholding Tax'),
                                        ]
                                    ) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('download_date_range', __('Date Range') . ':') !!}
                                    {!! Form::text('download_date_range', null, [
                                        'placeholder' => __('Select Date Range'),
                                        'class' => 'form-control app-daterange-picker',
                                        'readonly',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="checkingAlert" style="display:none;" class="alert text-center">
                                        <i class="fa fa-spinner fa-spin"></i> Checking data availability...
                                    </div>
                                    <div id="dataStatusAlert" style="display:none;" class="alert">
                                        <i class="fa"></i> <span class="status-text"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="downloadWithFilters">Download</button>
                </div>
            </div>
        </div>
    </div>

@stop

@section('javascript')
    <script>
        $(document).ready(function() {

            if ($.fn.select2 !== undefined) {
                $.fn.modal.Constructor.prototype.enforceFocus = function() {};
            }
            
            // Inisialisasi select2 dengan opsi tambahan
            $('.select2').select2({
                dropdownParent: $('#downloadTaxFormModal')
            });

            // Atau jika ingin lebih spesifik:
            $('#download_filter_location_id, #download_filter_site_id, #download_filter_unit_id, #download_vat_filter, #download_withholding_tax_id').select2({
                dropdownParent: $('#downloadTaxFormModal'),
                width: '100%'
            });
            $('#showDownloadModal').click(function() {
                $('#downloadWithFilters').prop('disabled', true);
                $('#downloadTaxFormModal').modal('show');
            });

            function checkDataAvailability() {
                let formData = $('#downloadTaxFormFilter').serialize();
                
                // Show checking animation
                $('#checkingAlert').show();
                $('#dataStatusAlert').hide();
                
                $.ajax({
                    url: '/tax-rates/check-data-availability',
                    type: 'GET',
                    data: formData,
                    success: function(response) {
                        $('#checkingAlert').hide();
                        $('#dataStatusAlert').show();
                        
                        if (response.hasData) {
                            $('#dataStatusAlert')
                                .removeClass('alert-danger')
                                .addClass('alert-success');
                            $('#dataStatusAlert i')
                                .removeClass('fa-times-circle')
                                .addClass('fa-check-circle');
                            $('#dataStatusAlert .status-text')
                                .text('Data available and ready for export');
                            
                            // Enable download button
                            $('#downloadWithFilters').prop('disabled', false);
                        } else {
                            $('#dataStatusAlert')
                                .removeClass('alert-success')
                                .addClass('alert-danger');
                            $('#dataStatusAlert i')
                                .removeClass('fa-check-circle')
                                .addClass('fa-times-circle');
                            $('#dataStatusAlert .status-text')
                                .text('No data available for selected filters');
                            
                            // Disable download button
                            $('#downloadWithFilters').prop('disabled', true);
                        }
                    },
                    error: function() {
                        $('#checkingAlert').hide();
                        $('#dataStatusAlert')
                            .show()
                            .removeClass('alert-success')
                            .addClass('alert-danger');
                        $('#dataStatusAlert i')
                            .removeClass('fa-check-circle')
                            .addClass('fa-times-circle');
                        $('#dataStatusAlert .status-text')
                            .text('Error checking data availability');
                        
                        // Disable download button
                        $('#downloadWithFilters').prop('disabled', true);
                    }
                });
            }

            // Initialize select2 for modal filters
            function initModalFilterEntitySelect2() {
                $('#downloadTaxFormModal #download_filter_location_id').select2({
                    width: '100%',
                    placeholder: "All Entities",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/business-entity-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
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

            function initModalFilterSiteSelect2() {
                const entityId = $('#download_filter_location_id').val();
                $('#downloadTaxFormModal #download_filter_site_id').select2({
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

            function initModalFilterUnitSelect2() {
                const entityId = $('#download_filter_location_id').val();
                const siteId = $('#download_filter_site_id').val();
                console.log('entityId:', entityId);
                console.log('siteId:', siteId);
                const $unitSelect = $('#downloadTaxFormModal #download_filter_unit_id');
                $unitSelect.empty();
                
                $unitSelect.select2({
                    width: '100%',
                    placeholder: "All Units",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/business-unit-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
                                business_location_id: entityId,
                                business_site_id: siteId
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
                        },
                        cache: true // Menambahkan cache untuk performa
                    }
                });
                
                if (!entityId || !siteId) {
                    $unitSelect.prop('disabled', true);
                } else {
                    $unitSelect.prop('disabled', false);
                }
            }

            // Initialize datepicker for modal
            $('#download_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function(start, end) {
                    $('#download_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                }
            );

            $('#downloadTaxFormFilter select, #download_date_range').on('change', function() {
                checkDataAvailability();
            });

            // Handle download with filters
            $('#downloadWithFilters').click(function() {
                var formData = $('#downloadTaxFormFilter').serialize();
                console.log("{{ action([\App\Http\Controllers\TaxRateController::class, 'downloadExcel']) }}?" + formData)
                window.location.href = "{{ action([\App\Http\Controllers\TaxRateController::class, 'downloadExcel']) }}?" + formData;
            });

            // Initialize all select2 and other components when modal is shown
            $('#downloadTaxFormModal').on('shown.bs.modal', function() {
                initModalFilterEntitySelect2();
                initModalFilterSiteSelect2();
                checkDataAvailability();
            });

            // Handle entity change

            $('#download_filter_location_id').on('change', function() {
                $('#download_filter_site_id').val(null).trigger('change');
                $('#download_filter_site_id').empty();
                $('#download_filter_unit_id').val(null).trigger('change'); // Reset unit dropdown
                $('#download_filter_unit_id').empty();
                initModalFilterSiteSelect2();
                initModalFilterUnitSelect2();
            });

            $('#download_filter_site_id').on('change', function() {
                // Reset dan kosongkan unit dropdown
                $('#download_filter_unit_id').val(null).trigger('change');
                $('#download_filter_unit_id').empty();
                
                initModalFilterUnitSelect2();
            });


            function getCurrentFinancialYear() {
                const currentDate = new Date();
                const currentYear = currentDate.getFullYear();
                const startYear = currentDate.getMonth() >= 3 ? currentYear : currentYear - 1;
                const endYear = startYear + 1;

                return {
                    start: moment(`${startYear}-01-01`, "YYYY-MM-DD"),
                    end: moment(`${endYear}-12-01`, "YYYY-MM-DD").endOf('month')
                };
            }

            // Hitung tahun fiskal
            const financialYeardaterange = getCurrentFinancialYear();

            function initFilterEntitySelect2() {
                $('#filter-card #tax_list_filter_location_id').select2({
                    width: '100%',
                    placeholder: "All Entities",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/business-entity-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                size: 15,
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

            function initFilterSiteSelect2() {
                const entityId = $('#tax_list_filter_location_id').val();

                $('#filter-card #tax_list_filter_site_id').select2({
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

            $('#tax_list_filter_date_range').daterangepicker(
                dateRangeSettingsMonthly,
                function(start, end) {
                    $('#tax_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(
                        moment_date_format));
                    budget_table.ajax.reload();
                }
            );

            $('#tax_list_filter_date_range').data('daterangepicker').setStartDate(financialYeardaterange.start);
            $('#tax_list_filter_date_range').data('daterangepicker').setEndDate(financialYeardaterange.end);


             // Initialize select2 for Business Entities
            initFilterEntitySelect2();
            // Initialize select2 for Business Sites
            initFilterSiteSelect2();

            budget_table = $('#table-tax-budget-report').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                scrollCollapse: true,
                dom: '<"row text-right"<"col-sm-6"l><"col-sm-6 d-flex justify-content-end"<"me-3"f>B>r>tip',
                buttons: [
                    {
                        extend: 'csv',
                        text: '<img src="/img/export_cvs.svg" alt="File Icon">',
                        className: 'btn-sm',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'excel',
                        text: '<img src="/img/export_xls.svg" alt="File Icon">',
                        className: 'btn-sm',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'pdf',
                        text: '<img src="/img/export_pdf.svg" alt="File Icon">',
                        className: 'btn-sm',
                        orientation: 'landscape',
                        pageSize: 'A3',
                        action: function(e, dt, button, config) {
                            // Filter hanya data dengan status PAID
                            let filteredData = dt.rows().data().filter(function(item) {
                                return $(item.status).text().trim().toLowerCase() === 'paid';
                            });
                            
                            // Buat temporary table untuk data yang sudah difilter
                            let $tempTable = $('<table>').append(dt.table().header().cloneNode(true));
                            filteredData.each(function(item) {
                                $tempTable.append(
                                    $('<tr>').append(
                                        // Budget No - Extract text from <a> tag
                                        $('<td>').text($(item.budget_no).text().trim()),
                                        
                                        // Amount - Get original value from data attribute
                                        $('<td>').text(function() {
                                            let amount = $(item.amount).data('orig-value');
                                            return 'Rp ' + parseFloat(amount).toLocaleString();
                                        }),
                                        
                                        // Tax Rate - Extract text from span
                                        $('<td>').text($(item.tax_rate_name).text().trim()),
                                        
                                        // COA Name
                                        $('<td>').text(item.coa_name),
                                        
                                        // Date
                                        $('<td>').text(item.date),
                                        
                                        // Payment Type
                                        $('<td>').text(item.payment_type),
                                        
                                        // Status - Extract text from span
                                        $('<td>').text($(item.status).text().trim()),
                                        
                                        // Entities Name
                                        $('<td>').text(item.entities_name),
                                        
                                        // Sites Name
                                        $('<td>').text(item.sites_name),
                                        
                                        // Units Name
                                        $('<td>').text(item.units_name || 'Multiple Units'),
                                        
                                        // Budget Type
                                        $('<td>').text(item.budget_type_name),
                                        
                                        // Approve Creator - Extract text from span inside <a>
                                        $('<td>').text($(item.approval_creator).find('span').text().trim()),
                                        
                                        // Approve Owner - Extract text from span inside <a>
                                        $('<td>').text($(item.approval_owner).find('span').text().trim()),
                                        
                                        // Approve Controller - Extract text from span inside <a>
                                        $('<td>').text($(item.approval_controller).find('span').text().trim())
                                    )
                                );
                            });
                            
                            // Update config sebelum export
                            config.exportOptions = {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13],
                                format: {
                                    body: function(data, row, column, node) {
                                        // Parse HTML content jika ada
                                        if (typeof data === 'string' && data.includes('<')) {
                                            let parsed = $(data);
                                            if (column === 1) { // Amount column
                                                return 'Rp ' + parseFloat(parsed.data('orig-value')).toLocaleString();
                                            }
                                            return parsed.text().trim();
                                        }
                                        return data || '';
                                    }
                                }
                            };

                            // Jalankan export PDF
                            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                        },
                        customize: function(doc) {
                            // Style settings
                            doc.defaultStyle.fontSize = 6;
                            doc.styles.tableHeader = {
                                fontSize: 7,
                                bold: true,
                                fillColor: '#4a6fa5',
                                color: '#ffffff',
                                alignment: 'center'
                            };
                            
                            doc.pageMargins = [10, 10, 10, 10];
                            
                            // Column widths
                            doc.content[1].table.widths = [
                                '6%',    // Budget No
                                '7%',    // Amount
                                '7%',    // Tax Selection
                                '10%',   // Chart of Account
                                '7%',    // Date
                                '7%',    // Requiring attention
                                '7%',    // Payment status
                                '9%',    // Business Entities
                                '9%',    // Business Sites
                                '8%',    // Business Units
                                '7%',    // Budget Type
                                '7%',    // Approve creator
                                '5%',    // Approve owner
                                '4%'     // Approve controller
                            ];

                            // Enable table split across pages
                            doc.content[1].table.headerRows = 1;
                            doc.content[1].table.splitByPage = true;
                            doc.content.splice(0, 1)
                            // Add header
                            doc.content.splice(0, 0, {
                                text: 'Tax Report - PAID Transactions Only',
                                style: {
                                    fontSize: 12,
                                    bold: true
                                },
                                alignment: 'center',
                                margin: [0, 0, 0, 8]
                            });

                            // Optimize table layout
                            doc.content[1].layout = {
                                hLineWidth: function(i, node) { return 0.5; },
                                vLineWidth: function(i, node) { return 0.5; },
                                paddingLeft: function(i) { return 3; },
                                paddingRight: function(i) { return 3; },
                                paddingTop: function(i) { return 2; },
                                paddingBottom: function(i) { return 2; }
                            };

                            // Add footer
                            doc.footer = function(currentPage, pageCount) {
                                return {
                                    text: 'Page ' + currentPage.toString() + ' of ' + pageCount + ' - Generated on ' + new Date().toLocaleString(),
                                    alignment: 'center',
                                    fontSize: 6,
                                    margin: [0, 5, 0, 0]
                                };
                            };
                        }
                    },
                    {
                        extend: 'print',
                        text: '<img src="/img/export_printf.svg" alt="File Icon">',
                        className: 'btn-sm',
                        exportOptions: {
                            columns: ':visible',
                            stripHtml: true
                        }
                    },
                    {
                        extend: 'colvis',
                        text: '<img src="/img/column2.svg" alt="File Icon">',
                        className: 'btn-sm'
                    }
                ],
                ajax: {
                    url: '/tax-rates/list-report-budget-request',
                    data: function(d) {
                        if ($('#tax_list_filter_date_range').val()) {
                            var start = $('#tax_list_filter_date_range').data('daterangepicker')
                                .startDate.format('YYYY-MM-DD');
                            var end = $('#tax_list_filter_date_range').data('daterangepicker').endDate
                                .format('YYYY-MM-DD');
                            d.start_date = start;
                            d.end_date = end;
                        }
                        d.business_sites_id = $('#tax_list_filter_site_id').val();
                        d.location_id = $('#tax_list_filter_location_id').val();
                    },
                },
                columns: [{
                        data: 'budget_no',
                        name: 'budget_no'
                    },
                    {
                        data: 'amount',
                        name: 'budget_requests.amount'
                    },
                    {
                        data: 'tax_rate_name',
                        name: 'tr.tax_object_desc'
                        // name: 'budget_requests.tax_rate_name'
                    },
                    {
                        data: 'coa_name',
                        name: 'budget_requests.coa'
                    },
                    {
                        data: 'date',
                        name: 'budget_requests.created_at'
                    },
                    {
                        data: 'payment_type',
                        name: 'budget_requests.payment_type'
                    },
                    {
                        data: 'status',
                        name: 'budget_requests.status'
                    },
                    {
                        data: 'entities_name',
                        name: 'bl.name',
                    },
                    {
                        data: 'sites_name',
                        name: 'bls.name'
                    },
                    {
                        data: 'units_name',
                        name: 'bu.name',
                        render: function(data, type, row, meta) {
                            return data ? data : 'Multiple Units';
                        }

                    },
                    {
                        data: 'budget_type_name',
                        name: 'bt.name'
                    },
                    {
                        data: 'approval_creator',
                        name: 'approval_creator',
                        searchable: false,
                    },
                    {
                        data: 'approval_owner',
                        name: 'approval_owner',
                        searchable: false,
                    },
                    {
                        data: 'approval_controller',
                        name: 'approval_controller',
                        searchable: false,
                    },
                    {
                        data: 'report_documents',
                        name: 'report_documents',
                        searchable: false,
                    },
                    {
                        data: 'added_by',
                        name: 'users.surname'
                        // name: 'added_by'
                        // searchable: false,
                    },
                    {
                        data: 'vendor_name',
                        name: 'vendor_name'
                    },
                    {
                        data: 'vendor_email',
                        name: 'vendor_email'
                    },
                    {
                        data: 'vendor_phone_number',
                        name: 'vendor_phone_number'
                    },
                    {
                        data: 'vendor_tax_number',
                        name: 'vendor_tax_number'
                    },
                    {
                        data: 'vendor_bank_name',
                        name: 'vendor_bank_name'
                    },
                    {
                        data: 'vendor_bank_accounts',
                        name: 'vendor_bank_accounts'
                    },
                    {
                        data: 'vendor_bank_account_holder',
                        name: 'vendor_bank_account_holder'
                    },
                    {
                        data: 'invoice_type_name',
                        name: 'it.name'
                    },
                    {
                        data: 'desc',
                        name: 'budget_requests.desc'
                    },
                ],
            });

            $('#filter-card').on('change', '#tax_list_filter_location_id', function() {
                $('#filter-card #tax_list_filter_site_id').val(null).trigger('change');
                $('#filter-card #tax_list_filter_site_id').empty();
                initFilterSiteSelect2();
                budget_table.ajax.reload();
            });

            $('#filter-card').on('change', '#tax_list_filter_site_id', function() {
                budget_table.ajax.reload();
            });

            $(document).on('click', '.edit_budget_status', function() {
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function(result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });

            // @if (auth()->user()->can('budgeting.approval_as_creator'))
            // $(document).on('click', '.edit_budget_status_creator', function () {
            //     var url = $(this).data('href');
            //     $.ajax({
            //         method: 'GET',
            //         url: url,
            //         dataType: 'html',
            //         success: function (result) {
            //             $('#status_modal').html(result).modal('show');
            //         }
            //     });
            // });
            // @endif

            // @if (auth()->user()->can('budgeting.approval_as_owner'))
            // $(document).on('click', '.edit_budget_status_owner', function () {
            //     var url = $(this).data('href');
            //     $.ajax({
            //         method: 'GET',
            //         url: url,
            //         dataType: 'html',
            //         success: function (result) {
            //             $('#status_modal').html(result).modal('show');
            //         }
            //     });
            // });
            // @endif

            // @if (auth()->user()->can('budgeting.approval_as_controller'))
            // $(document).on('click', '.edit_budget_status_controller', function () {
            //     var url = $(this).data('href');
            //     $.ajax({
            //         method: 'GET',
            //         url: url,
            //         dataType: 'html',
            //         success: function (result) {
            //             $('#status_modal').html(result).modal('show');
            //         }
            //     });
            // });
            // @endif
            // $(document).on('submit', 'form#upload_attachments', function (e) {
            //     e.preventDefault();
            //     var form = $(this);
            //     var data = form.serialize();
            //     var url = $(this).attr('action');

            //     // Use form data
            //     var formData = new FormData(form[0]);  // Create FormData object from the form

            //     // Additional data can be appended to formData if needed
            //     // formData.append('key', 'value');

            //     // Access the file input element
            //     var inputFile = form.find('input[type="file"]')[0];

            //     // Check if a file is selected
            //     if (inputFile.files.length > 0) {
            //         formData.append('document', inputFile.files[0]);  // 'document' should match the name attribute of your file input
            //     }


            //     $.ajax({
            //         method: 'POST',
            //         url: $(this).attr('action'),
            //         dataType: 'json',
            //         data: formData,
            //         contentType: false,
            //         processData: false,
            //         beforeSend: function(xhr) {
            //             __disable_submit_button(form.find('button[type="submit"]'));
            //         },
            //         success: function(result ) {
            //             if (result.success == true) {
            //                 $('div.payment_modal').modal('hide');
            //                 $('div.edit_payment_modal').modal('hide');
            //                 $('div.brands_modal').modal('hide');
            //                 toastr.success(result.msg);
            //                 reloadDataTable()
            //                 var evt = new CustomEvent('brandAdded', { detail: result.data });
            //                 window.dispatchEvent(evt);
            //                 //event can be listened as
            //                 //window.addEventListener("brandAdded", function(evt) {}

            //             } else {
            //                 toastr.error(result.msg);
            //             }
            //         }
            //     });
            //     $('#status_modal').modal('hide');
            //     budget_table.ajax.reload();
            //     console.log(url);
            // });

            $(document).on('submit',
                'form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ',
                function(e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    var ladda = Ladda.create(document.querySelector('.ladda-button'));
                    ladda.start();
                    $.ajax({
                        method: $(this).attr("method"),
                        url: $(this).attr("action"),
                        dataType: "json",
                        data: data,
                        success: function(result) {
                            ladda.stop();
                            if (result.success == true) {
                                $('#status_modal').modal('hide');
                                if (result.msg) {
                                    toastr.success(result.msg);
                                }
                                budget_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                });

        });
    </script>
@endsection
