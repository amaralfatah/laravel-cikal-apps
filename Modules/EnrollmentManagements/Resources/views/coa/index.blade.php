@extends('layouts.app')

@section('title', __('enrollmentmanagements::lang.coa_enrollment'))
@section("css")
<style>
    .select2 {
        width: 100% !important;
    }

    .select2-container--default {
        width: 100% !important;
    }
    .select2-container {
        width: 100% !important;
    }
    /* Form Styles */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #4a5568;
    }

    .form-control {
        width: 100%;
        padding: 0.5rem 0.75rem;
        line-height: 1.5;
        color: #2d3748;
        background-color: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 0.375rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
        outline: none;
    }

    .form-control[readonly] {
        background-color: #f7fafc;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none' stroke='%236b7280'%3e%3cpath d='M7 7l3-3 3 3m0 6l-3 3-3-3' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
    }

    /* Card Styles dalam Modal */
    .card {
        background: #fff;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 1rem;
    }

    /* Button Styles */
    .btn {
        padding: 0.5rem 1rem;
        font-weight: 500;
        border-radius: 0.375rem;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-default {
        background-color: #fff;
        border: 1px solid #d1d5db;
        color: #4b5563;
    }

    .btn-default:hover {
        background-color: #f3f4f6;
    }

    .btn-primary {
        background: linear-gradient(45deg, #4e73df, #224abe);
        border: none;
        color: #fff;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(78, 115, 223, 0.25);
    }

    /* Utility Classes */
    .shadow-sm {
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .mb-3 {
        margin-bottom: 1rem;
    }

    .mb-4 {
        margin-bottom: 1.5rem;
    }

    .mt-2 {
        margin-top: 0.5rem;
    }

    .me-2 {
        margin-right: 0.5rem;
    }

    .fw-bold {
        font-weight: 600;
    }

    .d-block {
        display: block;
    }

    /* Grid System */
    .row {
        display: flex;
        flex-wrap: wrap;
        margin: -0.5rem;
    }

    .g-3 {
        gap: 1rem;
    }

    .col-md-6 {
        flex: 0 0 calc(50% - 1rem);
        padding: 0.5rem;
    }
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
    .table-responsive {
        width: 100%;
        overflow-x: auto !important;
    }
    table.dataTable th,
    table.dataTable td {
        white-space: nowrap;
    }

    div.dataTables_wrapper div.dataTables_filter input {
        margin-left: 0 !important;
    }
    .box-body {
        overflow-x: unset !important;
    }
    .table-responsive>div.dataTables_wrapper div.dataTables_filter input {
        margin-left: 0 !important;
    }
</style>
@endsection
@section('content')
    @include('enrollmentmanagements::layouts.nav')
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content no-print">
        @component('components.widget', ['class' => 'box-solid', 'title' => 'Chart of Account Enrollment'])
            <div class='row'>
                <div class="col-md-12 text-right">
                    @slot('tool')
                        <div class="box-tools">
                            <button type="button" class="btn btn-primary btn-lg shadow-sm rounded-pill px-4 mb-4" 
                                data-toggle="modal" 
                                data-target="#coaEnrollmentModal">
                                <i class="fas fa-plus-circle me-2"></i> Add Coa Enrollment
                            </button>
                        </div>
                    @endslot
                </div>
            </div>
            <div class="table-responsive">
                <table id="coa-enrollment-table" class="table table-bordered table-striped nowrap" style="width: 2060px; white-space: nowrap;">
                    <thead class="bg-light">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Grade</th>
                            <th colspan="2" class="text-center">During Billing Upload</th>
                            <th colspan="2" class="text-center">During Revenue Formation</th>
                            <th rowspan="2">Revenue Recognition</th>
                        </tr>
                        <tr>
                            <th>Billing Debet</th>
                            <th>Billing Credit</th>
                            <th>Revenue Debet</th>
                            <th>Revenue Credit</th>
                        </tr>
                    </thead>
                </table>                            
            </div>
        @endcomponent
    </section>
    <!-- Modal -->
    <div class="modal fade" id="coaEnrollmentModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    <h4 class="modal-title">Add CoA Enrollment</h4>
                </div>
                <div class="modal-body">
                    <form id="coaEnrollmentForm">
                        <div class="form-group mb-4">
                            <label class="form-label fw-bold">Grade:</label>
                            <select class="form-control form-select select2 w-100" name="grade">
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label fw-bold mb-3 d-block">
                                <i class="fas fa-upload me-2"></i>Saat Upload Billing
                            </label>
                            <div class="card shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Account Code Debet:</label>
                                            <select class="form-control select2" name="debet_code"></select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Account Name Debet:</label>
                                            <input type="text" class="form-control" name="debet_name" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-2">
                                        <div class="col-md-6">
                                            <label class="form-label">Account Code Credit:</label>
                                            <select class="form-control select2" name="credit_code"></select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Account Name Credit:</label>
                                            <input type="text" class="form-control" name="credit_name" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label fw-bold mb-3 d-block">
                                <i class="fas fa-chart-line me-2"></i>Saat Pembentukan Revenue
                            </label>
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Account Code Debet:</label>
                                            <select class="form-control select2" name="revenue_debet_code"></select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Account Name Debet:</label>
                                            <input type="text" class="form-control" name="revenue_debet_name" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-2">
                                        <div class="col-md-6">
                                            <label class="form-label">Account Code Credit:</label>
                                            <select class="form-control select2" name="revenue_credit_code"></select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Account Name Credit:</label>
                                            <input type="text" class="form-control" name="revenue_credit_name" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4">
                            <label class="form-label fw-bold mb-3 d-block">
                                <i class="fas fa-file-alt me-2"></i>Pengakuan Revenue
                            </label>
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <textarea class="form-control" name="revenue_recognition" rows="3" placeholder="Masukkan keterangan pengakuan revenue"></textarea>
                                </div>
                            </div>
                        </div>     
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveCoaEnrollment">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- /.content -->
@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            $('select[name="grade"]').select2({
                dropdownParent: $('#coaEnrollmentModal'),
                ajax: {
                    url: '/enrollment/enrollment-managements/grades',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.data,
                            pagination: {
                                more: data.current_page < data.last_page
                            }
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                placeholder: 'Pilih Grade'
            });
            $('select[name="debet_code"]').select2({
                dropdownParent: $('#coaEnrollmentModal'),
                ajax: {
                    url: '/enrollment/enrollment-managements/charts',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.data,
                            pagination: {
                                more: data.current_page < data.last_page
                            }
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                placeholder: 'Pilih Kode COA'
            }).on('select2:select', function(e) {
                const selectedData = e.params.data;
                $('input[name="debet_name"]').val(selectedData.name);
            });
            $('select[name="credit_code"]').select2({
                dropdownParent: $('#coaEnrollmentModal'),
                ajax: {
                    url: '/enrollment/enrollment-managements/charts',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.data,
                            pagination: {
                                more: data.current_page < data.last_page
                            }
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                placeholder: 'Pilih Kode COA'
            }).on('select2:select', function(e) {
                const selectedData = e.params.data;
                $('input[name="credit_name"]').val(selectedData.name);
            });
            $('select[name="revenue_debet_code"]').select2({
                dropdownParent: $('#coaEnrollmentModal'),
                ajax: {
                    url: '/enrollment/enrollment-managements/charts',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.data,
                            pagination: {
                                more: data.current_page < data.last_page
                            }
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                placeholder: 'Pilih Kode COA'
            }).on('select2:select', function(e) {
                const selectedData = e.params.data;
                $('input[name="revenue_debet_name"]').val(selectedData.name);
            });
            $('select[name="revenue_credit_code"]').select2({
                dropdownParent: $('#coaEnrollmentModal'),
                ajax: {
                    url: '/enrollment/enrollment-managements/charts',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.data,
                            pagination: {
                                more: data.current_page < data.last_page
                            }
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                placeholder: 'Pilih Kode COA'
            }).on('select2:select', function(e) {
                const selectedData = e.params.data;
                $('input[name="revenue_credit_name"]').val(selectedData.name);
            });
            $('#coa-enrollment-table').DataTable({
                language: {
                    search: "",
                    searchPlaceholder: "Cari...",
                    lengthMenu: "_MENU_ data per halaman"
                },
                processing: true,
                serverSide: true,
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
                ],
                ajax: '{{ action([\Modules\EnrollmentManagements\Http\Controllers\EnrollmentCoaController::class, 'index']) }}',
                columns: [
                    { data: 'id', name: 'id', width: '50px' },
                    { data: 'grade_name', name: 'grade_name', width: '150px' },
                    { data: 'debet_code', name: 'debet_code', width: '200px' },
                    { data: 'credit_code', name: 'credit_code', width: '200px' },
                    { data: 'revenue_debet_code', name: 'revenue_debet_code', width: '200px' },
                    { data: 'revenue_credit_code', name: 'revenue_credit_code', width: '200px' },
                    { data: 'revenue_recognition', name: 'revenue_recognition', width: '300px' },
                ],
                scrollX: true,
                scrollCollapse: true,
                autoWidth: false,
            });

            $('#saveCoaEnrollment').click(function() {
                let formData = {
                    enrollment_student_grade_id: $('select[name="grade"]').val(),
                    debet_chart_id: $('select[name="debet_code"]').val(),
                    credit_chart_id: $('select[name="credit_code"]').val(),
                    revenue_debet_chart_id: $('select[name="revenue_debet_code"]').val(),
                    revenue_credit_chart_id: $('select[name="revenue_credit_code"]').val(),
                    revenue_recognition: $('textarea[name="revenue_recognition"]').val()
                };

                $.ajax({
                    type: 'POST',
                    url: '/enrollment/coa/store', 
                    data: formData,
                    success: function(response) {
                        $('#coaEnrollmentModal').modal('hide');
                        $('#coa-enrollment-table').DataTable().ajax.reload();
                        toastr.success('Data berhasil disimpan');
                        $('#coaEnrollmentForm')[0].reset();
                    },
                    error: function(xhr) {
                        toastr.error('Terjadi kesalahan');
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection
@stop
