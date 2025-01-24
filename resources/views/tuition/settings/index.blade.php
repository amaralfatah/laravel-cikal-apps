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
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table id="table-tuition-setting"
                               class="table table-striped table-condensed table-hover">
                            <thead>
                            <tr>
                                <th style="display: none">Created At</th>
                                <th>Invoice Type</th>
                                <th>Grade</th>
                                <th>Payment Term</th>
                                <th>Discount Type</th>
                                <th>Category</th>
                                <th>Billing Type</th>
                                <th>Account Code</th>
                                <th>Account Name</th>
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
                                    <td>{{toTitleCase($cmt->category)}}</td>
                                    <td>{{toTitleCase($cmt->billing_type)}}</td>
                                    <td>{{toTitleCase($cmt->chartOfAccount->gl_code)}}</td>
                                    <td>{{toTitleCase($cmt->chartOfAccount->name)}}</td>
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
            </div>
        @endcomponent
    </section>

    <!-- Add Modal -->
    <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post" id="fund_transfer_form" action="{{ route('tuition.settings.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title">COA Mapping</h4>
                    </div>

                    <div class="modal-body row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="invoice_type">Invoice Type</label>
                                <select name="invoice_type" id="invoice_type" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select invoice type</option>
                                    @foreach($invoice_types as $it)
                                        <option value="{{$it}}">{{toTitleCase($it)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="grade">Grade</label>
                                <select name="grade" id="grade" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select grade</option>
                                    @foreach($grades as $grade)
                                        <option value="{{$grade}}">{{toUpperCase($grade)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_term" class="form-label">Payment Term</label>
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
                                <label for="discount_type">Discount Type</label>
                                <select name="discount_type" id="discount_type" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select discount type</option>
                                    @foreach($discount_types as $dt)
                                        <option value="{{$dt}}">{{toTitleCase($dt)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="category">Category</label>
                                <select name="category" id="category" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select category</option>
                                    <option value="uploading_billing">Uploading Billing</option>
                                    <option value="revenue_is_formed">Revenue is formed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="billing_type">Billing Type</label>
                                <select name="billing_type" id="billing_type" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select billing type</option>
                                    @foreach($billing_types as $bt)
                                        <option value="{{$bt}}">{{toTitleCase($bt)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="coa_id">Account</label>
                                <select name="coa_id" id="coa_id" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select account</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
                        <button type="submit" class="btn btn-primary" id="submit_btn">{{ trans_choice('accounting::lang.save', 1) }}</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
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

                    <div class="modal-body row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_invoice_type">Invoice Type</label>
                                <select name="invoice_type" id="edit_invoice_type" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select invoice type</option>
                                    @foreach($invoice_types as $it)
                                        <option value="{{$it}}">{{toTitleCase($it)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_grade">Grade</label>
                                <select name="grade" id="edit_grade" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select grade</option>
                                    @foreach($grades as $grade)
                                        <option value="{{$grade}}">{{toUpperCase($grade)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_payment_term">Payment Term</label>
                                <select class="form-control select2" name="payment_term" id="edit_payment_term" style="width: 100%;">
                                    <option value="" selected disabled>Select payment term</option>
                                    @foreach($payment_terms as $pt)
                                        <option value="{{$pt}}">{{toTitleCase($pt)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_discount_type">Discount Type</label>
                                <select name="discount_type" id="edit_discount_type" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select discount type</option>
                                    @foreach($discount_types as $dt)
                                        <option value="{{$dt}}">{{toTitleCase($dt)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_category">Category</label>
                                <select name="category" id="edit_category" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select category</option>
                                    <option value="uploading_billing">Uploading Billing</option>
                                    <option value="revenue_is_formed">Revenue is formed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_billing_type">Billing Type</label>
                                <select name="billing_type" id="edit_billing_type" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select billing type</option>
                                    @foreach($billing_types as $bt)
                                        <option value="{{$bt}}">{{toTitleCase($bt)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_coa_id">Account</label>
                                <select name="coa_id" id="edit_coa_id" class="form-control select2" style="width: 100%;">
                                    <option value="" selected disabled>Select account</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
                        <button type="submit" class="btn btn-primary">@lang('messages.update')</button>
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

            // init datatable table-tuition-setting
            $('#table-tuition-setting').DataTable({
                "order": [[ 0, "desc" ]],
                "scrollX": true,
            });

            $('.edit-btn').click(function () {
                var id = $(this).data('id');

                // Ambil data item dengan ID
                $.ajax({
                    url: `/tuition/settings/${id}/edit`,
                    type: 'GET',
                    success: function (response) {
                        // Isi modal dengan data yang didapat
                        $('#edit_form').attr('action', `/tuition/settings/${id}`);

                        // Set nilai pada setiap field dropdown
                        $('#edit_invoice_type').val(response.invoice_type).trigger('change');
                        $('#edit_grade').val(response.grade).trigger('change');
                        $('#edit_payment_term').val(response.payment_term).trigger('change');
                        $('#edit_discount_type').val(response.discount_type).trigger('change');
                        $('#edit_category').val(response.category).trigger('change');
                        $('#edit_billing_type').val(response.billing_type).trigger('change');

                        // Set dropdown untuk COA
                        let html = '<option value="" selected disabled>Select account</option>';
                        response.coa_options.forEach(function (coa) {
                            html += `<option value="${coa.id}" ${coa.id == response.coa_id ? 'selected' : ''}>${coa.name}</option>`;
                        });
                        $('#edit_coa_id').html(html).trigger('change');

                        // Tampilkan modal
                        $('#editModal').modal('show');
                    },
                });
            });

            // Delete button
            $('.delete-btn').click(function() {
                var id = $(this).data('id');
                $('#delete_form').attr('action', `{{ url('tuition/settings') }}/${id}`);
            });

            $('#category, #billing_type').on('change', function() {
                if ($('#category').val() && $('#billing_type').val()) {
                    $.ajax({
                        url: '/tuition/settings/get-coa',
                        type: 'GET',
                        data: {
                            category: $('#category').val(),
                            billing_type: $('#billing_type').val()
                        },
                        success: function(response) {
                            let html = '<option value="" selected disabled>Select account</option>';
                            response.forEach(function(coa) {
                                html += `<option value="${coa.id}">${coa.name}</option>`;
                            });
                            $('#coa_id').html(html);
                        }
                    });
                }
            });

        });
    </script>
@endsection


