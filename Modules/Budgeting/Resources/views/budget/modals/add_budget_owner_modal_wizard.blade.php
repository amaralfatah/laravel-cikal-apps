<!-- Add Budget Owner Modal -->
<div class="modal  fade budget_add_modal" role="document" aria-labelledby="gridSystemModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="width: 60%;">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="budgetOwnerLabel">
                    {{ __('Create Budget Owner - Requests') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <br>
            <div class="modal-body">
                <div class="row ">
                    {!! Form::open(['url' => action([Modules\Budgeting\Http\Controllers\BudgetingController::class, 'store']), 'method' => 'post', 'id' => 'budgeting_add_form' ]) !!}
                        <div class="row col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('business_entities_id', __('business.business_entities') . ':') !!}
                                            {!! Form::select('business_entities_id', $businessEntities, null, ['class' => 'form-control select2','required', 'style' => 'width: 100%;', 'placeholder' => __('business.business_entities')]); !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('business_sites_id', __('business.business_locations') . ':') !!}
                                            {!! Form::select('business_sites_id', $businessSites, null, ['class' => 'form-control select2','required', 'style' => 'width: 100%;', 'placeholder' => __('business.business_locations')]); !!}
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('business_units_id', __('business.business_units') . ':') !!}
                                            {!! Form::select('business_units_id', $businessSites, null, ['class' => 'form-control select2','required', 'style' => 'width: 100%;', 'placeholder' => __('business.business_units')]); !!}
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('category_id', __('Department') . ':') !!}
                                            {!! Form::select('category_id', $categories, null, ['class' => 'form-control select2', 'required','style' => 'width: 100%;', 'placeholder' => __('Department')]); !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="form-group">
                                            {!! Form::mylabel('expense_id', __('expense.expense_category').':') !!}
                                            {!! Form::select('expense_id', $expanseCategories, null, ['class' => 'form-control select2','required','style' => 'width: 100%;',  'placeholder' => __('expense.expense_category')]); !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">

                                    <div class="form-group">
                                        {!! Form::mylabel('budget_type', __('Budget Type') . ':') !!}
                                        <div>
                                            {!! Form::select('budget_type', [
                                            'vendor_payment' => 'Vendor Payment',
                                            'advance' => 'Advance',
                                            'reimbursement' => 'Reimbursement',
                                            'runds_receipt' => 'Funds Receipt',
                                            'lpj' => 'LPJ',
                                            ],
                                            null, ['class' => 'form-control select2','required', 'style' => 'width: 100%;', 'placeholder' => __('Budget type')]); !!}
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::mylabel('payment_type', __('Payment Type') . ':') !!}
                                        <div>
                                            {!! Form::select('payment_type', [
                                            'standard' => 'Standard Payment',
                                            'urgent' => 'Urgent Payment',
                                            ],
                                            null, ['class' => 'form-control select2','required', 'style' => 'width: 100%;', 'placeholder' => __('Payment type')]); !!}
                                        </div>
                                    </div>
                                </div>
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::mylabel('coa', __('Charts Of Accounts') . ':') !!}
                                        <div>
                                            {!! Form::select('coa', $coa,
                                            null, ['class' => 'form-control select2', 'style' => 'width: 100%;','required', 'placeholder' => __('Charts Of Accounts')]); !!}
                                        </div>
                                    </div>
                                </div>

                            </div>
                            {{-- <hr> --}}
                            <div class="row">
                               
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::mylabel('amount', __('Amount') . ':') !!}
                                            {!! Form::number('amount', '', ['class' => 'form-control', 'style' => 'width: 100%;','required', 'placeholder' => __('Amount')]); !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::mylabel('quantity', __('Quantity') . ':') !!}
                                        {!! Form::text('quantity', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'Quantity' )]); !!}

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <!-- Invoice Type -->

                                        <div class="form-group">
                                            {!! Form::mylabel('invoice_type', __('Invoice Type') . ':') !!}                                            <div>
                                                {!! Form::select('invoice_type', [
                                                'all' => 'All',
                                                'split' => 'Split Bill',
                                                ],
                                                null, ['class' => 'form-control select2', 'style' => 'width: 100%;','required', 'placeholder' => __('Invoice Type')]); !!}
                                            </div>
                                        </div>

                                </div>
                                <div class="col-md-12">

                                    <div class="form-group">
                                        <div class="qlok-form" id="split_business_units_checkbox">
                                            @foreach($businessUnits as $key => $businessUnit)
                                                <div class="checkbox">
                                                    <label>
                                                        {!! Form::checkbox(name: 'split_business_units[]', value: $key,options:[ 'class' => 'input-icheck']); !!} {{ $businessUnit }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        {!! Form::mylabel('desc', __('Description') . ':') !!}
                                        <div style="height: 100px">
                                            {!! Form::textarea('desc', '', ['class' => 'form-control', 'style' => 'width: 100%; height:100px;', 'placeholder' => __('Description')]); !!}
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Create</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    {!! Form::close() !!}
                    <div class="row col-md-12" style="margin-top: 30px">
                        {!! Form::open(['url' => action([Modules\Budgeting\Http\Controllers\BudgetingController::class, 'store']), 'method' => 'post', 'id' => 'budgeting_create_form' ]) !!}
                        <div class="col-md-12">
                            <table style="margin-right: -80px;">
                                <thead>
                                <tr>
                                    <th>
                                        coa
                                    </th>
                                    <th style="margin-left: 12px">
                                        qty
                                    </th>
                                    <th>
                                        price
                                    </th>
                                    <th>
                                        total
                                    </th>
                                </tr>
                                </thead>

                                <tbody id="budget-request-list">
                                </tbody>
                            </table>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Create</button>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>

        </div>


    </div>
</div>

@section('css')
    <style>
        .select2-selection--multiple {
            overflow: hidden !important;
            height: auto !important;
        }


    </style>
@endsection




@section('javascript')
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    <script type='text/javascript'>
        $(document).ready(function () {
            let budgetRequestDetails = [];
            let businessUnit = @json($businessUnits);
            let coa = @json($coa);
            let formCreateData =null;
            let tableData =[];

            @if(auth()->user()->can('budgeting.change_status'))
            $(document).on('click', '.edit_budget_status', function () {
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function (result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });

            $(document).on('click', '.show_detail_budget', function () {
                console.log('aa');
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function (result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });

            $(document).on('click', '.view_payment_modal ', function () {
                $('#status_modal').modal('hide');
            });

            @endif

            @if(auth()->user()->can('budgeting.approval_as_creator'))
            $(document).on('click', '.edit_budget_status_creator', function () {
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function (result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });
            @endif

            @if(auth()->user()->can('budgeting.approval_as_owner'))
            $(document).on('click', '.edit_budget_status_owner', function () {
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function (result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });
            @endif

            @if(auth()->user()->can('budgeting.approval_as_controller'))
            $(document).on('click', '.edit_budget_status_controller', function () {
                var url = $(this).data('href');
                $.ajax({
                    method: 'GET',
                    url: url,
                    dataType: 'html',
                    success: function (result) {
                        $('#status_modal').html(result).modal('show');
                    }
                });
            });
            @endif

            $(document).on('submit', 'form#upload_attachments', function (e) {
                e.preventDefault();
                var form = $(this);
                var data = form.serialize();
                var url = $(this).attr('action');

                // Use form data
                var formData = new FormData(form[0]);  // Create FormData object from the form

                // Additional data can be appended to formData if needed
                // formData.append('key', 'value');

                // Access the file input element
                var inputFile = form.find('input[type="file"]')[0];

                // Check if a file is selected
                if (inputFile.files.length > 0) {
                    formData.append('document', inputFile.files[0]);  // 'document' should match the name attribute of your file input
                }


                $.ajax({
                    method: 'POST',
                    url: $(this).attr('action'),
                    dataType: 'json',
                    data: formData,
                    contentType: false,
                    processData: false,
                    beforeSend: function (xhr) {
                        __disable_submit_button(form.find('button[type="submit"]'));
                    },
                    success: function (result) {
                        if (result.success == true) {
                            $('div.payment_modal').modal('hide');
                            $('div.edit_payment_modal').modal('hide');
                            $('div.brands_modal').modal('hide');
                            toastr.success(result.msg);
                            reloadDataTable()
                            var evt = new CustomEvent('brandAdded', {detail: result.data});
                            window.dispatchEvent(evt);
                            //event can be listened as
                            //window.addEventListener("brandAdded", function(evt) {}

                        } else {
                            toastr.error(result.msg);
                        }
                    }
                });
                $('#status_modal').modal('hide');
                budget_table.ajax.reload();
                console.log(url);
            })
            $(document).on('submit', 'form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ', function (e) {
                e.preventDefault();
                var data = $(this).serialize();
                var ladda = Ladda.create(document.querySelector('.ladda-button'));
                ladda.start();
                $.ajax({
                    method: $(this).attr("method"),
                    url: $(this).attr("action"),
                    dataType: "json",
                    data: data,
                    success: function (result) {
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

            // console.log("Document is ready!");
            $(document).on('change', '#business_entities_id', function () {
                getSites();
                getCoa();
            });

            $(document).on('change', '#business_sites_id', function () {
                getUnits();
                getUnits('_checkbox');
                getCoa();
            });
            $(document).on('change', '#business_units_id', function () {
                getCoa();
            });


            function getSites() {
                var data = {
                    entities_id: $("#business_entities_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        $('select#business_sites_id').html(result);
                    }
                });
            }

            function getSites() {
                var data = {
                    entities_id: $("#business_entities_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        $('select#business_sites_id').html(result);
                    }
                });
            }

            function getUnits(formType = null) {
                var data = {
                    sites_id: $("#business_sites_id").val(),
                    units_id: $("#business_units_id").val(),
                    entities_id: $("#business_entities_id").val(),
                    form_type: formType
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        if (formType == '_checkbox') {
                            $('#split_business_units_checkbox').html(result);
                        } else {
                            $('select#business_units_id').html(result);
                        }
                    }
                });
            }

            function getCoa() {
                var data = {
                    sites_id: $("#business_sites_id").val(),
                    units_id: $("#business_units_id").val(),
                    entities_id: $("#business_entities_id").val(),
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-coa',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        $('select#coa').html(result);

                    }
                })
            }

            function getSitesSplit() {
                var data = {
                    entities_id: $("#split_business_entities_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        $('select#split_business_sites_id').html(result);
                    }
                });
            }

            function getUnitsSplit(formType = '') {
                var data = {
                    sites_id: $("#split_business_sites_id").val(),
                    form_type: formType
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        if (formType == 'checkbox') {
                            $('#split_business_units_checkbox').html(result);
                        } else {
                            $('select#split_business_units_id').html(result);
                        }
                    }
                });
            }


            budget_table = $('#data-table-recent').DataTable({
                processing: true,
                serverSide: true,
                fixedColumns: {
                    left: 1,
                    right: 1
                },
                scrollCollapse: true,
                scrollX: true,
                ajax: {
                    url: '/budget/requests',
                    data: function (d) {
                    },
                },
                columns: [
                    {data: 'budget_no', name: 'budget_no'},
                    {data: 'date', name: 'date'},
                    {data: 'added_by', name: 'added_by'},
                    {data: 'payment_type', name: 'budget_requests.payment_type'},
                    {data: 'approval_creator', name: 'approval_creator'},
                    {data: 'approval_owner', name: 'approval_owner'},
                    {data: 'approval_controller', name: 'approval_controller'},
                    {data: 'reported_document', name: 'budget_requests.reported_document'},
                    {data: 'status', name: 'budget_requests.status'},
                    {data: 'entities_name', name: 'entities_name'},
                    {data: 'sites_name', name: 'sites_name'},
                    {data: 'units_name', name: 'units_name'},
                    {data: 'desc', name: 'budget_requests.desc'},
                    {data: 'budget_type', name: 'budget_requests.budget_type'},
                    {data: 'coa_name', name: 'budget_requests.coa'},
                    {data: 'invoice_type', name: 'budget_requests.invoice_type'},
                    {data: 'amount', name: 'budget_requests.amount'},
                ],
            });


            // --saving data

            $('.budget_add_modal').on('shown.bs.modal', function (e) {
                $('form#budgeting_add_form')
                    .submit(function (e) {
                        e.preventDefault();
                    })
                    .validate({
                        submitHandler: function (form) {
                            e.preventDefault();
                            var data = $(form).serialize();
                            formCreateData = data;
                            const result = urlEncodedStringToJson(data);
                            budgetRequestDetails.push(result)
                            var tbody = document.getElementById('budget-request-list');
                            tbody.innerHTML = '';
                            [result].forEach(function (item) {
                                var coa = $('#coa option:selected').text()
                                var qty = item.quantity * 1;
                                var amount = item.amount* 1;
                                var total = qty * amount;

                                tableData.push([
                                    coa, qty, amount, total
                                ])
                                console.log(tableData)
                                // row.appendChild(cell.textContent = ();
                                // row.appendChild(cell.textContent = ($('#amount').text()));
                                // row.appendChild(cell.textContent = (($('#amount').text() * 1) * ($('#quantity').text() * 1)));

                                // amount
                                // budget_type
                                // business_entities_id
                                // business_sites_id
                                // business_units_id
                                // category_id
                                // coa
                                // desc
                                // expense_id
                                // invoice_type
                                // payment_type
                                // quantity
                                // split_business_units
                                // Create and append cells
                                tableData.forEach(function (item) {
                                    console.log(item)
                                    var row = document.createElement('tr');
                                    item.forEach(function (value) {
                                        var cell = document.createElement('td');
                                        cell.textContent = value;
                                        row.appendChild(cell);
                                        tbody.appendChild(row);
                                    })

                                });


                            });
                            console.log(budgetRequestDetails, businessUnit)
                            // // console.log(JSON.stringify(result, null, 2));
                            // // console.log(data, $(form))
                            // $.ajax({
                            //     method: 'POST',
                            //     url: $(form).attr('action'),
                            //     dataType: 'json',
                            //     data: data,
                            //     beforeSend: function (xhr) {
                            //         __disable_submit_button($(form).find('button[type="submit"]'));
                            //     },
                            //     success: function (result) {
                            //         if (result.success == true) {
                            //             $('div.budget_add_modal').modal('hide');
                            //             // $('div.location_edit_modal').modal('hide');
                            //             toastr.success(result.msg);
                            //             budget_table.ajax.reload();
                            //         } else {
                            //             toastr.error(result.msg);
                            //         }
                            //     },
                            // });
                        },
                    });
            });

            $('.budget_add_modal').on('shown.bs.modal', function (e) {
                $('form#budgeting_create_form')
                    .submit(function (e) {
                        e.preventDefault();
                    })
                    .validate({
                        submitHandler: function (form) {
                            e.preventDefault();
                            var data = formCreateData
                            const result = urlEncodedStringToJson(data);

                            // console.log(JSON.stringify(result, null, 2));
                            // console.log(data, $(form))
                            $.ajax({
                                method: 'POST',
                                url: $(form).attr('action'),
                                dataType: 'json',
                                data: data,
                                beforeSend: function (xhr) {
                                    __disable_submit_button($(form).find('button[type="submit"]'));
                                },
                                success: function (result) {
                                    if (result.success == true) {
                                        var tbody = document.getElementById('budget-request-list');
                                        tbody.innerHTML = '';
                                        $('div.budget_add_modal').modal('hide');
                                        // $('div.location_edit_modal').modal('hide');
                                        toastr.success(result.msg);
                                        budget_table.ajax.reload();
                                    } else {
                                        toastr.error(result.msg);
                                    }
                                },
                            });
                        },
                    });
            });

        });

        $(document).on('change', '#show_all_entities', function () {
            var entitiesDropdown = $('#business_entities_id');
            entitiesDropdown.prop('disabled', $(this).is(':checked'));
        });

        $(document).on('change', '#show_all_sites', function () {
            var sitesDropdown = $('#business_sites_id');
            sitesDropdown.prop('disabled', $(this).is(':checked'));
        });

        $(document).on('change', '#show_all_units', function () {
            var unitsDropdown = $('#business_units_id');
            unitsDropdown.prop('disabled', $(this).is(':checked'));
        });


        $(document).ready(function () {
            $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id, #split_business_units_checkbox').closest('.qlok-form').hide();

            $(document).on('change', '#invoice_type', function () {
                var selectedInvoiceType = $(this).val();
                if (selectedInvoiceType === 'split') {
                    $('#split_business_units_checkbox').closest('.qlok-form').show();
                    // $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id').closest('.qlok-form').show();
                }
                if (selectedInvoiceType === 'all') {

                    $('#split_business_units_checkbox').closest('.qlok-form').hide();
                    // $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id').closest('.qlok-form').hide();
                }
            });

        });


        function urlEncodedStringToJson(urlEncodedString) {
            // Decoding URL-encoded string
            const decodedString = decodeURIComponent(urlEncodedString);

            // Extracting query parameters
            const parameters = new URLSearchParams(decodedString);

            // Converting to JSON
            const jsonData = {};
            parameters.forEach((value, key) => {
                if (key.endsWith('[]')) {
                    const arrayKey = key.slice(0, -2); // Remove the [] suffix
                    if (!jsonData[arrayKey]) {
                        jsonData[arrayKey] = [];
                    }
                    jsonData[arrayKey].push(value);
                } else {
                    jsonData[key] = value;
                }
            });

            return jsonData;
        }
    </script>
@endsection
