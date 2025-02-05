@extends('layouts.app')
@section('title', __('lang_v1.create_import_tuition'))

@section('content')
    @include('tuition.partials.nav')

    <section class="content no-print">
        <div class='row'>
            {!! Form::open(['url' => action([\App\Http\Controllers\Tuition\ImportController::class, 'store']), 'method' => 'post', 'files' => true, 'id' => 'tuitionForm']) !!}
            <div class='col-md-12'>
                @component('components.widget', ['class' => 'box-solid', 'title' => 'Location'])
                    <div class="row">
                        @if (empty($only) || in_array('payment_list_filter_location_id', $only))
                            <div class="col-md-3">
                                <div class="form-group">
                                    {!! Form::label('payment_list_filter_location_id', __('Business Entities') . ':') !!}
                                    {!! Form::select('payment_list_filter_location_id', [], null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width:100%',
                                    ]) !!}
                                </div>
                            </div>
                        @endif
                        @if (empty($only) || in_array('payment_list_filter_site_id', $only))
                            <div class="col-md-3">
                                <div class="form-group">
                                    {!! Form::label('payment_list_filter_site_id', __('Business Sites') . ':') !!}
                                    {!! Form::select('payment_list_filter_site_id', [], null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width:100%',
                                    ]) !!}
                                </div>
                            </div>
                        @endif
                        @if (empty($only) || in_array('payment_list_filter_unit_id', $only))
                            <div class="col-md-3">
                                <div class="form-group">
                                    {!! Form::label('payment_list_filter_unit_id', __('Business Units') . ':') !!}
                                    {!! Form::select('payment_list_filter_unit_id', [], null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width:100%',
                                    ]) !!}
                                </div>
                            </div>
                        @endif

                        <div class="col-md-3">
                            <div class="form-group">
                                {!! Form::label('tuition_files', __('lang_v1.upload_documents')) !!}
                                {!! Form::file('tuition_files', ['class' => 'form-control-file']) !!}
                            </div>
                            {!! Form::submit('Upload', ['class' => 'btn btn-primary']) !!}
                            <a href="{{ asset('files/import_tuition_template.xlsx') }}" class="btn btn-success">
                                <i class="fa fa-download"></i> @lang('lang_v1.download_template_file')
                            </a>
                        </div>
                    </div>
                @endcomponent
            </div>
            {!! Form::close() !!}
        </div>

        <div class='row'>
            <div class='col-md-6'>
                @component('components.widget', ['class' => 'box-solid', 'title' => 'Import'])
                    <div class="table-responsive">
                        <table id="table-payment-budget" class="table table-striped table-condensed">
                            <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Academic Year</th>
                                <th>School Location</th>
                                <th>Alias School</th>
                                <th>BU</th>
                                <th>Grade</th>
                                <th>Payment Term</th>
                                <th>Discounts CTM</th>
                                <th>Discounts Siblings</th>
                                <th>Discounts Marketing</th>
                                <th>Discounts Annual</th>
                                <th>Discounts Others</th>
                                <th>Invoice Date</th>
                                <th>Invoice Number</th>
                                <th>Due Date</th>
                                <th>Invoice Amount</th>
                                <th>Invoice Type</th>
                                <th>Period</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($tuitions as $tuition)
                                <tr>
                                    <td>{{ $tuition->student_id ?? '-' }}</td>
                                    <td>{{ $tuition->student_name ?? '-' }}</td>
                                    <td>{{ toTitleCase($tuition->academic_year) ?? '-' }}</td>
                                    <td>{{ $tuition->school_location ?? '-' }}</td>
                                    <td>{{ $tuition->alias_school ?? '-' }}</td>
                                    <td>{{ $tuition->bu ?? '-' }}</td>
                                    <td>{{ $tuition->grade ?? '-' }}</td>
                                    <td>{{ $tuition->payment_term ?? '-' }}</td>
                                    <td>{{ number_format($tuition->discounts_ctm, 2) }}</td>
                                    <td>{{ number_format($tuition->discounts_siblings, 2) }}</td>
                                    <td>{{ number_format($tuition->discounts_marketing, 2) }}</td>
                                    <td>{{ number_format($tuition->discounts_annual, 2) }}</td>
                                    <td>{{ number_format($tuition->discounts_others, 2) }}</td>
                                    <td>{{ $tuition->invoice_date ? \Carbon\Carbon::parse($tuition->invoice_date)->format('Y-m-d') : '-' }}</td>
                                    <td>{{ $tuition->invoice_number ?? '-' }}</td>
                                    <td>{{ $tuition->due_date ? \Carbon\Carbon::parse($tuition->due_date)->format('Y-m-d') : '-' }}</td>
                                    <td>{{ number_format($tuition->invoice_amount, 2) }}</td>
                                    <td>{{ toTitleCase($tuition->invoice_type) ?? '-' }}</td>
                                    <td>{{ $tuition->period ?? '-' }}</td>
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                @endcomponent
            </div>

            <div class='col-md-6'>
                @include('tuition.partials.import_instructions')
            </div>

        </div>
    </section>
@endsection

@section('javascript')
    <script>

        function initSelect2(selector, url, placeholder) {
            $(selector).select2({
                width: '100%',
                placeholder: placeholder,
                allowClear: true,
                ajax: {
                    url: url,
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        const query = {
                            search: params.term,
                            page: params.page,
                            size: 15
                        };
                        if (selector === '#payment_list_filter_site_id') {
                            query.business_location_id = $('#payment_list_filter_location_id').val();
                        } else if (selector === '#payment_list_filter_unit_id') {
                            query.business_location_id = $('#payment_list_filter_location_id').val();
                            query.business_site_id = $('#payment_list_filter_site_id').val();
                        }
                        return query;
                    },
                    processResults: function (res) {
                        const results = (res.data.data || []).map(item => ({ id: item.id, text: item.label }));
                        return {
                            results: results,
                            pagination: { more: (res.data.current_page < res.data.last_page) }
                        };
                    }
                }
            });
        }


        function setupFilterChangeHandlers() {
            $('#payment_list_filter_location_id').change(function () {
                $('#payment_list_filter_site_id').val(null).trigger('change').empty();
                initSelect2('#payment_list_filter_site_id', '/accounting/business-site-options', 'All Sites');
            });

            $('#payment_list_filter_site_id').change(function () {
                $('#payment_list_filter_unit_id').val(null).trigger('change').empty();
                initSelect2('#payment_list_filter_unit_id', '/accounting/business-unit-options', 'All Units');
            });
        }


        function initializeFilters() {
            initSelect2('#payment_list_filter_location_id', '/accounting/business-entity-options', 'All Entities');
            initSelect2('#payment_list_filter_site_id', '/accounting/business-site-options', 'All Sites');
            initSelect2('#payment_list_filter_unit_id', '/accounting/business-unit-options', 'All Units');
        }


        $(document).ready(function () {
            initializeFilters();
            setupFilterChangeHandlers();


            $('#tuitionForm').submit(function (event) {
                let isValid = true;
                let requiredFields = ['tuition_files'];


                requiredFields.forEach(function(fieldId) {
                    if (!$('#' + fieldId).val()) {
                        isValid = false;
                        $('#' + fieldId).closest('.form-group').addClass('has-error');
                    } else {
                        $('#' + fieldId).closest('.form-group').removeClass('has-error');
                    }
                });


                if (!isValid) {
                    event.preventDefault();
                    alert('Please fill all required fields before submitting.');
                }
            });
        });
    </script>

@endsection

@section('css')
    <style>
        .table-slim {
            margin-bottom: 0;
        }

        .table-slim td,
        .table-slim th {
            padding: 4px 8px !important;
            word-wrap: break-word;
            white-space: normal !important;
            max-width: 250px;
        }

        .number-column {
            width: 15px !important; /* Kolom nomor dibuat lebih kecil */
            padding-right: 0 !important;
        }

        .instruction-box {
            margin-bottom: 20px;
        }
    </style>
@endsection
