@extends('layouts.app')

@section('title', __('enrollmentmanagements::lang.monitoring_enrollment'))

@section('content')
    @include('enrollmentmanagements::layouts.nav')
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content no-print">
        @component('components.widget', ['class' => 'box-solid', 'title' => 'Monitoring', 'tool' => 'Enrollment Monitoring'])
            <div class="row">
                <div class="col-md-12">
                    @slot('tool')
                        <div class="box-tools">

                        </div>
                    @endslot
                    @include('enrollmentmanagements::monitoring.partials.monitoring-table')

                </div>
            </div>
            <div class="modal fade whatsapp_add_modal" role="dialog"
                 aria-labelledby="gridSystemModalLabel">
            </div>
            <div class="modal fade whatsapp_edit_modal" role="dialog"
                 aria-labelledby="gridSystemModalLabel">
            </div>
        @endcomponent
    </section>
    <!-- /.content -->
@stop

@section('javascript')
    <script>
        $(document).ready(function () {
            var monitoringTable = $('#monitoring-table').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                "bProcessing": false,
                "buttons": [],
                "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    $('td:eq(0)', nRow).html(iDisplayIndexFull + 1);
                },
                ajax: '/enrollment/monitoring',
                columnDefs: [
                    {
                        orderable: false,
                        searchable: false,
                    },
                ],
                columns: [
                    {data: 'registration_no', name: 'registration_no', orderable: false, "searchable": false},
                    {
                        data: 'registration_no',
                        name: 'registration_no',
                        defaultContent: 1,
                        orderable: false,
                        "searchable": false
                    },
                    {
                        name: 'student_name', defaultContent: 1, orderable: false, "searchable": false,
                        'render': function (data, type, rowData, meta) {
                            if (type === 'display') {
                                data = rowData?.enrollment_detail?.contact.first_name ?? ''
                            }
                            return data;
                        }
                    },
                    {data: 'progress', name: 'progress', defaultContent: 1, orderable: false, "searchable": false},
                    {
                        name: 'academic_year', defaultContent: 1, orderable: false, "searchable": false,
                        'render': function (data, type, rowData, meta) {
                            if (type === 'display') {
                                data = rowData?.enrollment_detail?.academic_year ?? ''
                            }
                            return data;
                        }
                    },
                    {
                        name: 'grade', defaultContent: 1, orderable: false, "searchable": false,
                        'render': function (data, type, rowData, meta) {
                            if (type === 'display') {
                                data = rowData?.enrollment_student_grade?.name ?? ''
                            }
                            return data;
                        }
                    },
                    {
                        name: 'package', defaultContent: 1, orderable: false, "searchable": false,
                        'render': function (data, type, rowData, meta) {
                            if (type === 'display') {
                                data = rowData?.enrollment_detail?.product?.name ?? ''
                            }
                            return data;
                        }
                    },
                    {
                        name: 'student_status', defaultContent: 1, orderable: false, "searchable": false,
                        'render': function (data, type, rowData, meta) {
                            if (type === 'display') {
                                data = rowData?.enrollment_detail?.enrolment_student_registration?.student_status ?? ''
                            }
                            return data;
                        }
                    },
                    {
                        name: 'pic_membership', colSpan: 1, orderable: false, "searchable": false,
                        'render': function (data, type, rowData, meta) {
                            if (type === 'display') {
                                data = rowData?.enrollment_detail?.enrolment_student_registration?.pic_membership ?? ''
                            }
                            return data;
                        }
                    },
                    { name: 'ctm_discount_package', defaultContent: 'TBD', orderable: false, "searchable": false},
                    { name: 'ctm_discount_level', defaultContent: 'TBD', orderable: false, "searchable": false},

                    { name: 'mkt_discount_2_package', defaultContent: 'TBD', orderable: false, "searchable": false},
                    { name: 'mkt_discount_2_level', defaultContent: 'TBD', orderable: false, "searchable": false},

                    { name: 'bd_discount_package', defaultContent: 'TBD', orderable: false, "searchable": false},
                    { name: 'bd_discount_level', defaultContent: 'TBD', orderable: false, "searchable": false},

                    { name: 'special_discount_package', defaultContent: 'TBD', orderable: false, "searchable": false},
                    { name: 'special_discount_level', defaultContent: 'TBD', orderable: false, "searchable": false},

                    { name: 'total_discount', defaultContent: 'TBD', orderable: false, "searchable": false},
                    { name: 'enrollment_fee', defaultContent: 'TBD', orderable: false, "searchable": false},
                    { name: 'total_be_paid', defaultContent: 'TBD', orderable: false, "searchable": false},

                    // { data: 'action', name: 'action', orderable: false, "searchable": false },
                ]
            });
        });
    </script>
@stop