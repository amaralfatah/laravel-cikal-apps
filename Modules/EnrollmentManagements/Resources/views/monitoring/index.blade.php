@extends('layouts.app')

@section('title', __('enrollmentmanagements::lang.monitoring_enrollment'))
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
.table-responsive {
    width: 100%;
    overflow-x: unset !important;
}
div.dataTables_wrapper div.dataTables_filter input {
    margin-left: 0 !important;
}
</style>
@endsection
@section('content')
    @include('enrollmentmanagements::layouts.nav')
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content no-print">
        @component('components.widget', ['class' => 'box-solid', 'title' => 'Monitoring', 'tool' => 'Enrollment Monitoring'])
            <div class="row">
                <div class="col-md-12" style="margin-bottom: 24px;">
                    <div id="filter-card" class="card-box">
                        <div class="card-box-header cursor-pointer" data-toggle="collapse" href="#collapseFilter">
                            <h3 class="card-box-title" style="margin: 0;">{{ __('report.filters') }}</h3>
                        </div>
                        <div id="collapseFilter" class="panel-collapse active collapse in">
                            <div class="card-box-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('progress', __('Progress') . ':') !!}
                                            {!! Form::select('progress', 
                                                $progressList,
                                                null, 
                                                ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => 'All Progress']
                                            ) !!}
                                        </div>
                                    </div>                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('package', __('Package') . ':') !!}
                                            {!! Form::select('package', $packages, null, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => 'Pilih Package'
                                            ]) !!}
                                        </div>
                                    </div>                                
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    @slot('tool')
                        <div class="box-tools">

                        </div>
                    @endslot
                    @include('enrollmentmanagements::monitoring.partials.monitoring-table')

                </div>
            </div>
            <div class="modal fade whatsapp_add_modal" role="dialog" aria-labelledby="gridSystemModalLabel">
            </div>
            <div class="modal fade whatsapp_edit_modal" role="dialog" aria-labelledby="gridSystemModalLabel">
            </div>

            <div class="modal fade" id="enrollment_invoice_modal" tabindex="-1" role="dialog" aria-labelledby="enrollmentInvoiceModalLabel">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <h4 class="modal-title" id="enrollmentInvoiceModalLabel">Enrollment Invoice Details</h4>
                        </div>
                        <div class="modal-body">
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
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

            function formatCurrency(amount) {
                if (!amount) return 'Rp 0';
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(amount);
            }

            // Helper function to format date
            function formatDate(date) {
                if (!date) return '-';
                return new Date(date).toLocaleDateString('id-ID', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
            }

            function getDiscountNameByCategoryName(rowData, categoryName){
                let discountCategoryName = rowData?.enrollment_detail?.product?.transaction_sell_line?.discount?.category?.name ?? '-';
                let discountName = rowData?.enrollment_detail?.product?.transaction_sell_line?.discount?.name ?? '-';
                return  discountCategoryName == categoryName ? discountName : '-';
            }

            function getDiscountAmountByCategoryName(rowData, categoryName){
                let discountCategoryName = rowData?.enrollment_detail?.product?.transaction_sell_line?.discount?.category?.name ?? '-';
                    let discountAmount= rowData?.enrollment_detail?.product?.transaction_sell_line?.discount?.discount_amount ?? 0;
                    let data = discountCategoryName == categoryName ? discountAmount : 0;
                    return formatNumber(data)
            }

            $('#monitoring-table').on('click', '.show-invoice-details', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                
                // Make AJAX call to get invoice details
                $.ajax({
                    url: '/enrollment/monitoring/get-invoice-details/' + id,
                    method: 'GET',
                    success: function(response) {
                        // Clear existing table content
                        $('#enrollment_invoice_modal .modal-body').html(`
                            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                                <table class="table table-bordered table-striped" id="monitoring-invoice-table" style="width: 100%">
                                    <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                                        <tr>
                                            <th>Registration ID</th>
                                            <th>Academic Year</th>
                                            <th>School Info</th>
                                            <th>Student Info</th>
                                            <th>Package Details</th>
                                            <th>Discounts</th>
                                            <th>Invoice Details</th>
                                            <th>Payment Info</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        `);

                        // Add data rows
                        const tbody = $('#enrollment_invoice_modal table tbody');
                        if (Array.isArray(response)) {
                            response.forEach(function(invoice) {
                                tbody.append(`
                                    <tr>
                                        <td>
                                            <strong>ID:</strong> ${invoice.registration_id || '-'}<br>
                                        </td>
                                        <td>${invoice.academic_year || '-'}</td>
                                        <td>
                                            <strong>Location:</strong> ${invoice.school_location || '-'}<br>
                                            <strong>Alias:</strong> ${invoice.alias_school || '-'}<br>
                                            <strong>BU:</strong> ${invoice.bu || '-'}
                                        </td>
                                        <td>
                                            <strong>Name:</strong> ${invoice.student_name || '-'}<br>
                                            <strong>Status:</strong> ${invoice.student_status || '-'}<br>
                                            <strong>PIC:</strong> ${invoice.pic_membership || '-'}
                                        </td>
                                        <td>
                                            <strong>Grade:</strong> ${invoice.apply_for_grade || '-'}<br>
                                            <strong>Package:</strong> ${invoice.package || '-'}<br>
                                            <strong>Total Enrollment:</strong> ${formatCurrency(invoice.total_enrollment)}
                                        </td>
                                        <td>
                                            <strong>CTM:</strong> ${invoice.ctm_discount || '-'} (${formatCurrency(invoice.ctm_discount_amount)})<br>
                                            <strong>MKT 1:</strong> ${invoice.mkt_discount_1 || '-'} (${formatCurrency(invoice.mkt_discount_1_amount)})<br>
                                            <strong>MKT 2:</strong> ${invoice.mkt_discount_2 || '-'} (${formatCurrency(invoice.mkt_discount_2_amount)})<br>
                                            <strong>Other:</strong> ${invoice.other_discount || '-'} (${formatCurrency(invoice.other_discount_amount)})
                                        </td>
                                        <td>
                                            <strong>Invoice No:</strong> ${invoice.invoice_no || '-'}<br>
                                            <strong>Date:</strong> ${formatDate(invoice.invoice_date)}<br>
                                            <strong>Due Date:</strong> ${formatDate(invoice.due_date)}
                                        </td>
                                        <td>
                                            <strong>Amount:</strong> ${formatCurrency(invoice.invoice_amount)}<br>
                                            <strong>To be Paid:</strong> ${formatCurrency(invoice.total_to_be_paid)}<br>
                                            <strong>Installment:</strong> ${invoice.installment || '-'}
                                        </td>
                                    </tr>
                                `);
                            });
                        } else {
                            tbody.append('<tr><td colspan="8" class="text-center">No invoice records found</td></tr>');
                        }
                        
                        // Show the modal
                        $('#enrollment_invoice_modal').modal('show');
                    },
                    error: function(xhr) {
                        toastr.error('Error fetching invoice details');
                    }
                });
            });

            $('#monitoring-invoice-table').DataTable({
                processing: true,
                serverSide: true,
                dom: '<"row text-right"<"col-sm-6"l><"col-sm-6 d-flex justify-content-end"<"me-3"f>B>r>tip',
                "bProcessing": false,
                scrollX: true, 
                "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    $('td:eq(0)', nRow).html(iDisplayIndexFull + 1);
                }
            })

            var monitoringTable = $('#monitoring-table').DataTable({
                processing: true,
                serverSide: true,
                dom: '<"row text-right"<"col-sm-6"l><"col-sm-6 d-flex justify-content-end"<"me-3"f>B>r>tip',
                "bProcessing": false,
                scrollX: true, 
                "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    $('td:eq(0)', nRow).html(iDisplayIndexFull + 1);
                },
                ajax: {
                url: '/enrollment/monitoring',
                    data: function(d) {
                        d.progress = $('#progress').val();
                        d.package = $('#package').val(); 
                        // Tambahkan filter lain jika diperlukan
                    }
                },
                columnDefs: [
                    {
                        orderable: false,
                        searchable: false,
                    },
                ],
                dataSrc: function(json) {
                    console.log(json); // Periksa data yang diterima
                    return json.data || [];
                },
                columns: [
                    {data: 'registration_no', name: 'registration_no', orderable: false, "searchable": false},
                    {
                        data: 'registration_no',
                        name: 'registration_no',
                        defaultContent: 1,
                        orderable: false,
                        "searchable": false,
                        render: function(data, type, row) {
                            if (type === 'display') {
                                return '<a href="#" class="show-invoice-details" data-id="' + row.id + '">' + data + '</a>';
                            }
                            return data;
                        },
                    },
                    {
                        data: 'enrollment_detail.contact.first_name',
                        name: 'student_name',
                        render: function(data, type, row) {
                            return data || '-';
                        },
                        orderable: false,
                        searchable: false,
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
                        data : "enrollment_detail.enrolment_student_registration.pic_membership", name: 'pic_membership', colSpan: 1, orderable: false, "searchable": false,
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


            $('#progress, #package').change(function() {
                monitoringTable.ajax.reload();
            });
        });
    </script>
@stop