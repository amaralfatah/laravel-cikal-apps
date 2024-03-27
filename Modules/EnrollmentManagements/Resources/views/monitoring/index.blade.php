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

            function formatNumber(number, withCurrency = true) {
                if (withCurrency) {
                    return new Intl.NumberFormat("id-ID", {
                        style: "currency",
                        currency: "IDR"
                    }).format(number);
                } else {
                    return new Intl.NumberFormat("id-ID", {}).format(number);
                }

            };

            function getDiscountNameByCategoryName(rowData, categoryName){
                let discountCategoryName = rowData?.enrollment_detail?.product?.transaction_sell_line?.discount.category?.sub_category?.name ?? '-';
                let discountName = rowData?.enrollment_detail?.product?.transaction_sell_line?.discount?.name ?? '-';
                return  discountCategoryName == categoryName ? discountName : '-';
            }

            function getDiscountAmountByCategoryName(rowData, categoryName){
                    let discountCategoryName = rowData?.enrollment_detail?.product?.transaction_sell_line?.discount.category?.sub_category?.name ?? '-';
                    let discountAmount= rowData?.enrollment_detail?.product?.transaction_sell_line?.discount?.discount_amount ?? 0;
                    let data = discountCategoryName == categoryName ? discountAmount : 0;
                    return formatNumber(data)
            }

            var monitoringTable = $('#monitoring-table').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                "bProcessing": false,
                // "buttons": [],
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
                    {
                        name: 'ctm_discount_package', defaultContent: '0', orderable: false, 'searchable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountNameByCategoryName(rowData, 'CTM Discount')
                            }
                            return data;
                        },

                    },
                    {
                        name: 'ctm_discount_amount', defaultContent: '0', orderable: false, 'searchable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountAmountByCategoryName(rowData, 'CTM Discount')
                            }
                            return data;
                        },
                    },

                    { name: 'mkt_discount_1_package', defaultContent: '0', orderable: false, 'searchable': false ,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountNameByCategoryName(rowData, 'MKT Discount 1')
                            }
                            return data;
                        },
                    },
                    { name: 'mkt_discount_1_amount', defaultContent: '0', orderable: false, 'searchable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountAmountByCategoryName(rowData, 'MKT Discount 1')
                            }
                            return data;
                        },
                    },

                    { name: 'mkt_discount_2_package', defaultContent: '0', orderable: false, 'searchable': false ,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountNameByCategoryName(rowData, 'MKT Discount 2')
                            }
                            return data;
                        },
                    },
                    { name: 'mkt_discount_2_amount', defaultContent: '0', orderable: false, 'searchable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountAmountByCategoryName(rowData, 'MKT Discount 2')
                            }
                            return data;
                        },
                    },

                    { name: 'bd_discount_package', defaultContent: '0', orderable: false, 'searchable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountNameByCategoryName(rowData, 'BD Discount')
                            }
                            return data;
                        },
                    },
                    { name: 'bd_discount_amount', defaultContent: '0', orderable: false, 'searchable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountAmountByCategoryName(rowData, 'MKT Discount 2')
                            }
                            return data;
                        },
                    },

                    { name: 'special_discount_package', defaultContent: '0', orderable: false, 'searchable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountNameByCategoryName(rowData, 'Special Discount')
                            }
                            return data;
                        },
                    },
                    { name: 'special_discount_amount', defaultContent: '0', orderable: false, 'searchable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = getDiscountAmountByCategoryName(rowData, 'Special Discount')
                            }
                            return data;
                        },
                    },

                    { name: 'total_discount', defaultContent: '0', orderable: false, "searchable": false,
                        'render': function (data, type, rowData, meta) {
                            if (type === 'display') {
                                data = rowData?.enrollment_detail?.product?.transaction_sell_line?.transaction?.discount_amount ?? 0
                                data = formatNumber(data)
                            }
                            return data;
                        }
                    },
                    { name: 'enrollment_fee', defaultContent: '0', orderable: false, "searchable": false,
                        'render': function (data, type, rowData, meta) {
                            if (type === 'display') {
                                data = rowData?.enrollment_detail?.product?.transaction_sell_line?.unit_price_before_discount ?? 0
                                data = formatNumber(data)
                            }
                            return data;
                        }
                        },
                    {
                        name: 'total_be_paid', defaultContent: '0', orderable: false, "searchable": false,
                        'render': function (data, type, rowData, meta) {
                            if (type === 'display') {
                                data = rowData?.enrollment_detail?.product?.transaction_sell_line?.transaction?.final_total ?? 0
                                data = formatNumber(data)
                            }
                            return data;
                        }
                    },

                    // { data: 'action', name: 'action', orderable: false, "searchable": false },
                ]
            });
        });
    </script>
@stop