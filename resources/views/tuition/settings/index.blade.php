@extends('layouts.app')
@section('title', __( 'lang_v1.tuition_dashboard' ))

@section('content')

    @include('tuition.partials.nav')

    <!-- Main content -->
    <section class="content">
        @component('components.widget')
            <div class="row">
                <div class="col-sm-12">
                    <button type="button" class="btn btn-primary btn-modal pull-right" data-toggle="modal" data-target="#formModal">
                        <i class="fa fa-plus"></i> @lang('messages.add')
                    </button>
                </div>
                <div class="col-sm-12" style="margin-top: 28px;">
                    <table id="table-tuition-setting"
                           class="table table-striped table-condensed table-hover">
                        <thead>
                        <tr>
                            <th style="display: none">Created At</th>
                            <th>Invoice Type</th>
                            <th>Grade</th>
                            <th>Payment Term</th>
                            <th>Discount Type</th>
                            <th>Billing Debet</th>
                            <th>Billing Credit</th>
                            <th>Revenue Debet</th>
                            <th>Revenue Credit</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($coaMappingTuitions as $cmt)
                            <tr>
                                <td style="display:none;">{{ $cmt->created_at }}</td>
                                <td>{{toTitleCase($cmt->invoice_type)}}</td>
                                <td>{{toUpperCase($cmt->grade)}}</td>
                                <td>{{toTitleCase($cmt->payment_term)}}</td>
                                <td>{{toTitleCase($cmt->discount_type)}}</td>
                                <td>{{toTitleCase($cmt->billingDebitAccount->gl_code ?? '')}} - {{toTitleCase($cmt->billingDebitAccount->name ?? '')}}</td>
                                <td>{{toTitleCase($cmt->billingCreditAccount->gl_code ?? '')}} - {{toTitleCase($cmt->billingCreditAccount->name ?? '')}}</td>
                                <td>{{toTitleCase($cmt->revenueDebitAccount->gl_code ?? '')}} - {{toTitleCase($cmt->revenueDebitAccount->name ?? '')}}</td>
                                <td>{{toTitleCase($cmt->revenueCreditAccount->gl_code ?? '')}} - {{toTitleCase($cmt->revenueCreditAccount->name ?? '')}}</td>
                                <td>
                                    <button type="button" class="btn btn-xs btn-primary edit-btn" data-toggle="modal" data-target="#editModal" data-id="{{ $cmt->id }}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-xs btn-danger delete-btn" data-toggle="modal" data-target="#deleteModal" data-id="{{ $cmt->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endcomponent
    </section>

    <!-- Add Modal -->
    <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form method="post" id="fund_transfer_form" action="{{ route('tuition.settings.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title">COA Mapping</h4>
                    </div>

                    <div class="modal-body">
                        <!-- Main Information Section -->
                        <div class="panel panel-default">
                            <div class="panel-heading" style="padding-left: 28px;">
                                <h4 class="panel-title">Main Information</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="invoice_type" class="control-label">Invoice Type <span class="text-danger">*</span></label>
                                            <select name="invoice_type" id="invoice_type" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select invoice type</option>
                                                @foreach($invoice_types as $it)
                                                    <option value="{{$it}}">{{toTitleCase($it)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="grade" class="control-label">Grade <span class="text-danger">*</span></label>
                                            <select name="grade" id="grade" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select grade</option>
                                                @foreach($grades as $grade)
                                                    <option value="{{$grade}}">{{toUpperCase($grade)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payment_term" class="control-label">Payment Term <span class="text-danger">*</span></label>
                                            <select class="form-control select2" style="width: 100%;" name="payment_term" id="payment_term" required>
                                                <option value="" selected disabled>Select payment term</option>
                                                @foreach($payment_terms as $pt)
                                                    <option value="{{$pt}}">{{toTitleCase($pt)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="discount_type" class="control-label">Discount Type</label>
                                            <select name="discount_type" id="discount_type" class="form-control select2" style="width: 100%;">
                                                <option value="" selected disabled>Select discount type</option>
                                                @foreach($discount_types as $dt)
                                                    <option value="{{$dt}}">{{toTitleCase($dt)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Uploading Billing Section -->
                        <div class="panel panel-default">
                            <div class="panel-heading" style="padding-left: 28px;">
                                <h4 class="panel-title">Uploading Billing</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="billing_debet_coa_id" class="control-label">Debet Account <span class="text-danger">*</span></label>
                                            <select name="billing_debet_coa_id" id="billing_debet_coa_id" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select account</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="billing_credit_coa_id" class="control-label">Credit Account <span class="text-danger">*</span></label>
                                            <select name="billing_credit_coa_id" id="billing_credit_coa_id" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select account</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Revenue Section -->
                        <div class="panel panel-default">
                            <div class="panel-heading" style="padding-left: 28px;">
                                <h4 class="panel-title">Revenue</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="revenue_debet_coa_id" class="control-label">Debet Account <span class="text-danger">*</span></label>
                                            <select name="revenue_debet_coa_id" id="revenue_debet_coa_id" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select account</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="revenue_credit_coa_id" class="control-label">Credit Account <span class="text-danger">*</span></label>
                                            <select name="revenue_credit_coa_id" id="revenue_credit_coa_id" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select account</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">
                            <i class="fa fa-times"></i> @lang('messages.close')
                        </button>
                        <button type="submit" class="btn btn-primary" id="submit_btn">
                            <i class="fa fa-save"></i> {{ trans_choice('accounting::lang.save', 1) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form method="post" id="edit_form" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title">Edit COA Mapping</h4>
                    </div>

                    <div class="modal-body">
                        <!-- Main Information Section -->
                        <div class="panel panel-default">
                            <div class="panel-heading" style="padding-left: 28px;">
                                <h4 class="panel-title">Main Information</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="edit_invoice_type" class="control-label">Invoice Type <span class="text-danger">*</span></label>
                                            <select name="invoice_type" id="edit_invoice_type" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select invoice type</option>
                                                @foreach($invoice_types as $it)
                                                    <option value="{{$it}}">{{toTitleCase($it)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="edit_grade" class="control-label">Grade <span class="text-danger">*</span></label>
                                            <select name="grade" id="edit_grade" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select grade</option>
                                                @foreach($grades as $grade)
                                                    <option value="{{$grade}}">{{toUpperCase($grade)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="edit_payment_term" class="control-label">Payment Term <span class="text-danger">*</span></label>
                                            <select class="form-control select2" style="width: 100%;" name="payment_term" id="edit_payment_term" required>
                                                <option value="" selected disabled>Select payment term</option>
                                                @foreach($payment_terms as $pt)
                                                    <option value="{{$pt}}">{{toTitleCase($pt)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="edit_discount_type" class="control-label">Discount Type</label>
                                            <select name="discount_type" id="edit_discount_type" class="form-control select2" style="width: 100%;">
                                                <option value="" selected disabled>Select discount type</option>
                                                @foreach($discount_types as $dt)
                                                    <option value="{{$dt}}">{{toTitleCase($dt)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Uploading Billing Section -->
                        <div class="panel panel-default">
                            <div class="panel-heading" style="padding-left: 28px;">
                                <h4 class="panel-title">Uploading Billing</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="edit_billing_debet_coa_id" class="control-label">Debet Account <span class="text-danger">*</span></label>
                                            <select name="billing_debet_coa_id" id="edit_billing_debet_coa_id" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select account</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="edit_billing_credit_coa_id" class="control-label">Credit Account <span class="text-danger">*</span></label>
                                            <select name="billing_credit_coa_id" id="edit_billing_credit_coa_id" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select account</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Revenue Section -->
                        <div class="panel panel-default">
                            <div class="panel-heading" style="padding-left: 28px;">
                                <h4 class="panel-title">Revenue</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="edit_revenue_debet_coa_id" class="control-label">Debet Account <span class="text-danger">*</span></label>
                                            <select name="revenue_debet_coa_id" id="edit_revenue_debet_coa_id" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select account</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="edit_revenue_credit_coa_id" class="control-label">Credit Account <span class="text-danger">*</span></label>
                                            <select name="revenue_credit_coa_id" id="edit_revenue_credit_coa_id" class="form-control select2" style="width: 100%;" required>
                                                <option value="" selected disabled>Select account</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">
                            <i class="fa fa-times"></i> @lang('messages.close')
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> @lang('messages.update')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post" id="delete_form">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        <h4 class="modal-title">Delete Confirmation</h4>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this mapping?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('javascript')
    <script>
        $(document).ready(function() {
            // Init datatable
            $('#table-tuition-setting').DataTable({
                "order": [[ 0, "desc" ]],
                "scrollX": true,
            });

            // Initially disable all COA fields
            function disableCoaFields() {
                $('#billing_debet_coa_id, #billing_credit_coa_id, #revenue_debet_coa_id, #revenue_credit_coa_id').prop('disabled', true);
            }

            // Enable COA fields if all required fields are filled
            function checkAndEnableCoaFields() {
                const invoiceType = $('#invoice_type').val();
                const grade = $('#grade').val();
                const paymentTerm = $('#payment_term').val();
                const discountType = $('#discount_type').val();

                const shouldEnable = invoiceType && grade && paymentTerm && discountType;

                $('#billing_debet_coa_id, #billing_credit_coa_id, #revenue_debet_coa_id, #revenue_credit_coa_id')
                    .prop('disabled', !shouldEnable);
            }

            // Initialize fields state
            disableCoaFields();

            // Add change event listeners to required fields
            $('#invoice_type, #grade, #payment_term, #discount_type').on('change', function() {
                checkAndEnableCoaFields();
            });

            // Function to load COA options
            function loadCoaOptions() {
                // Load billing debit options (uploading_billing + debit)
                $.ajax({
                    url: '/tuition/settings/get-coa',
                    type: 'GET',
                    data: {
                        category: 'uploading_billing',
                        billing_type: 'debit'
                    },
                    success: function(response) {
                        let html = '<option value="" selected disabled>Select account</option>';
                        response.forEach(function(coa) {
                            html += `<option value="${coa.id}">${coa.name}</option>`;
                        });
                        $('#billing_debet_coa_id, #edit_billing_debet_coa_id').html(html);
                    }
                });

                // Load billing credit options (uploading_billing + credit)
                $.ajax({
                    url: '/tuition/settings/get-coa',
                    type: 'GET',
                    data: {
                        category: 'uploading_billing',
                        billing_type: 'credit'
                    },
                    success: function(response) {
                        let html = '<option value="" selected disabled>Select account</option>';
                        response.forEach(function(coa) {
                            html += `<option value="${coa.id}">${coa.name}</option>`;
                        });
                        $('#billing_credit_coa_id, #edit_billing_credit_coa_id').html(html);
                    }
                });

                // Load revenue debit options (revenue_is_formed + debit)
                $.ajax({
                    url: '/tuition/settings/get-coa',
                    type: 'GET',
                    data: {
                        category: 'revenue_is_formed',
                        billing_type: 'debit'
                    },
                    success: function(response) {
                        let html = '<option value="" selected disabled>Select account</option>';
                        response.forEach(function(coa) {
                            html += `<option value="${coa.id}">${coa.name}</option>`;
                        });
                        $('#revenue_debet_coa_id, #edit_revenue_debet_coa_id').html(html);
                    }
                });

                // Load revenue credit options (revenue_is_formed + credit)
                $.ajax({
                    url: '/tuition/settings/get-coa',
                    type: 'GET',
                    data: {
                        category: 'revenue_is_formed',
                        billing_type: 'credit'
                    },
                    success: function(response) {
                        let html = '<option value="" selected disabled>Select account</option>';
                        response.forEach(function(coa) {
                            html += `<option value="${coa.id}">${coa.name}</option>`;
                        });
                        $('#revenue_credit_coa_id, #edit_revenue_credit_coa_id').html(html);
                    }
                });
            }

            // Load COA options when page loads
            loadCoaOptions();

            // Reset form and disable COA fields when modal is shown
            $('#formModal').on('shown.bs.modal', function () {
                disableCoaFields();
                loadCoaOptions();
            });

            // Handle edit button click
            $('.edit-btn').click(function () {
                var id = $(this).data('id');

                // First load the COA options
                loadCoaOptions();

                $.ajax({
                    url: `/tuition/settings/${id}/edit`,
                    type: 'GET',
                    success: function (response) {
                        $('#edit_form').attr('action', `/tuition/settings/${id}`);

                        // Set basic fields
                        $('#edit_invoice_type').val(response.invoice_type).trigger('change');
                        $('#edit_grade').val(response.grade).trigger('change');
                        $('#edit_payment_term').val(response.payment_term).trigger('change');
                        $('#edit_discount_type').val(response.discount_type).trigger('change');

                        // Set COA fields after a short delay to ensure options are loaded
                        setTimeout(function() {
                            $('#edit_billing_debet_coa_id').val(response.billing_debet_coa_id).trigger('change');
                            $('#edit_billing_credit_coa_id').val(response.billing_credit_coa_id).trigger('change');
                            $('#edit_revenue_debet_coa_id').val(response.revenue_debet_coa_id).trigger('change');
                            $('#edit_revenue_credit_coa_id').val(response.revenue_credit_coa_id).trigger('change');
                        }, 1000); // Increased delay to ensure options are loaded

                        $('#editModal').modal('show');
                    },
                    error: function(xhr, status, error) {
                        // Show error message
                        toastr.error('Error loading data');
                    }
                });
            });

            // Handle delete button
            $('.delete-btn').click(function() {
                var id = $(this).data('id');
                $('#delete_form').attr('action', `{{ url('tuition/settings') }}/${id}`);
            });
        });
    </script>
@endsection


