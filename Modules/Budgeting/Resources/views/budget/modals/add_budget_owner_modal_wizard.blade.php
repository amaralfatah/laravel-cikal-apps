<!-- Add Budget Owner Modal -->
<div class="modal fade budget_add_modal" role="document" aria-labelledby="gridSystemModalLabel" aria-hidden="true">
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
                    {!! Form::open([
                        'url' => action([Modules\Budgeting\Http\Controllers\BudgetingController::class, 'store']),
                        'method' => 'post',
                        'id' => 'budgeting_add_form',
                    ]) !!}
                    <div class="row col-md-12">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::mylabel('add_business_entities_id', __('business.business_entities') . ':') !!}
                                        {!! Form::select('add_business_entities_id', $businessEntities, null, [
                                            'class' => 'form-control select2',
                                            'required',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('business.business_entities'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::mylabel('add_business_sites_id', __('business.business_locations') . ':') !!}
                                        {!! Form::select('add_business_sites_id', $businessSites, null, [
                                            'class' => 'form-control select2',
                                            'required',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('business.business_locations'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::mylabel('add_business_units_id', __('business.business_units') . ':') !!}
                                        {!! Form::select('add_business_units_id', $businessSites, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('business.business_units'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::mylabel('add_category_id', __('Department') . ':') !!}
                                        {!! Form::select('add_category_id', $categories, null, [
                                            'class' => 'form-control select2',
                                            'required',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Department'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="form-group">
                                        {!! Form::mylabel('add_expense_id', __('expense.expense_category') . ':') !!}
                                        {!! Form::select('add_expense_id', $expanseCategories, null, [
                                            'class' => 'form-control select2',
                                            'required',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('expense.expense_category'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::mylabel('add_budget_type', __('Budget Type') . ':') !!}
                                    <div>
                                        {!! Form::select(
                                            'add_budget_type',
                                            [
                                                'vendor_payment' => 'Vendor Payment',
                                                'reimbursement' => 'Reimbursement',
                                                'runds_receipt' => 'Funds Receipt',
                                            ],
                                            null,
                                            ['class' => 'form-control select2', 'required', 'style' => 'width: 100%;', 'placeholder' => __('Budget type')],
                                        ) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::mylabel('add_payment_type', __('Payment Type') . ':') !!}
                                    <div>
                                        {!! Form::select(
                                            'add_payment_type',
                                            [
                                                'standard' => 'Standard Payment',
                                                'urgent' => 'Urgent Payment',
                                            ],
                                            null,
                                            ['class' => 'form-control select2', 'required', 'style' => 'width: 100%;', 'placeholder' => __('Payment type')],
                                        ) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::mylabel('add_coa', __('Charts Of Accounts') . ':') !!}
                                    <div>
                                        {!! Form::select('add_coa', $coa, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'required',
                                            'placeholder' => __('Charts Of Accounts'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::mylabel('add_coa_sub', __('Sub coa') . ':') !!}
                                    <div>
                                        {!! Form::select('add_coa_sub', $coaSubs, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Sub chart of account'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::mylabel('add_amount', __('Amount') . ':') !!}
                                        {!! Form::number('add_amount', '', [
                                            'class' => 'form-control',
                                            'style' => 'width: 100%;',
                                            'required',
                                            'placeholder' => __('Amount'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::mylabel('add_quantity', __('Quantity') . ':') !!}
                                    {!! Form::text('add_quantity', null, ['class' => 'form-control', 'required', 'placeholder' => __('Quantity')]) !!}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::mylabel('add_invoice_type', __('Invoice Type') . ':') !!}
                                    <div>
                                        {!! Form::select(
                                            'add_invoice_type',
                                            [
                                                'all' => 'All',
                                                'split' => 'Split Bill',
                                            ],
                                            null,
                                            ['class' => 'form-control select2', 'style' => 'width: 100%;', 'required', 'placeholder' => __('Invoice Type')],
                                        ) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="qlok-form" id="split_business_units_checkbox">
                                        @foreach ($businessUnits as $key => $businessUnit)
                                            <div class="checkbox">
                                                <label>
                                                    {!! Form::checkbox(name: 'split_business_units[]', value: $key, options: ['class' => 'input-icheck']) !!} {{ $businessUnit }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    {!! Form::mylabel('add_desc', __('Description') . ':') !!}
                                    <div style="height: 100px">
                                        {!! Form::textarea('add_desc', '', [
                                            'class' => 'form-control',
                                            'style' => 'width: 100%; height:100px;',
                                            'placeholder' => __('Description'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Create</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {!! Form::close() !!}

                    <div class="row col-md-12" style="margin-top: 30px">
                        {!! Form::open([
                            'url' => action([Modules\Budgeting\Http\Controllers\BudgetingController::class, 'store']),
                            'method' => 'post',
                            'id' => 'budgeting_create_form',
                        ]) !!}
                        <div class="col-md-12">
                            <table style="margin-right: -80px;">
                                <thead>
                                    <tr>
                                        <th>Acc Code</th>
                                        <th> Chart of account name</th>
                                        <th> Description</th>
                                        <th> Entity</th>
                                        <th> Amount</th>
                                        <th>Qty</th>
                                        <th> Total</th>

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
        function getCoaSubs() {
            let data = {
                business_sites_id: $("#business_sites_id").val(),
                business_units_id: $("#business_units_id").val(),
                business_entities_id: $("#business_entities_id").val(),
                coa_id: $("#coa").val(),
                'type': 'budget_request'
            };

            $.ajax({
                method: 'GET',
                url: '/accounting/sub-coa/coa-sub',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#coa_sub').html(result);
                }
            })
        }

        function getSites() {
            let data = {
                entities_id: $("#business_entities_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#business_sites_id').html(result);
                }
            });
        }

        function getUnits(formType = null) {
            let data = {
                sites_id: $("#business_sites_id").val(),
                units_id: $("#business_units_id").val(),
                entities_id: $("#business_entities_id").val(),
                form_type: formType
            };

            let url = '/business-units/get-units';
            if (formType == '_checkbox') {
                url = '/business-units/get-split-units';
            }

            $.ajax({
                method: 'GET',
                url: url,
                dataType: 'html',
                data: data,
                success: function(result) {
                    if (formType == '_checkbox') {
                        $('#split_business_units_checkbox').html(result);
                    } else {
                        $('select#business_units_id').html(result);
                    }
                }
            });
        }

        function getCoa() {
            let data = {
                'sites_id': $("#business_sites_id").val(),
                'units_id': $("#business_units_id").val(),
                'entities_id': $("#business_entities_id").val(),
                'type': 'budget_request'
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-coa',
                dataType: 'html',
                data: data,
                success: function(result) {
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
                success: function(result) {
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
                success: function(result) {
                    if (formType == 'checkbox') {
                        $('#split_business_units_checkbox').html(result);
                    } else {
                        $('select#split_business_units_id').html(result);
                    }
                }
            });
        }

        $(document).ready(function() {
            let budgetRequestDetails = [];
            let groupData = [];
            let businessUnit = @json($businessUnits);
            let coa = @json($coa);
            let formCreateData = null;
            let tableData = [];

            $(document).on('change', '#invoice_type', function() {
                getUnits();
            });

            // --saving data

            $('.budget_add_modal').on('shown.bs.modal', function(e) {
                $('form#budgeting_add_form')
                    .submit(function(e) {
                        e.preventDefault();
                    })
                    .validate({
                        submitHandler: function(form) {
                            e.preventDefault();
                            var data = $(form).serialize();
                            formCreateData = data;
                            const result = urlEncodedStringToJson(data);
                            let coa_name = ($('#coa  option:selected').text())
                            let site_name = ($('#business_sites_id  option:selected').text())
                            let unit_name = ($('#business_units_id  option:selected').text())
                            let coa_sub = ($('#coa_sub  option:selected').text())
                            let gl_code = '-'
                            const match = coa_name.match(/\(([^)]+)\)/);
                            coa_name = coa_name.replace(/\([^)]+\)/g, '').trim();

                            if (match) {
                                gl_code = match[1].trim();
                            }
                            result['coa_name'] = coa_name;
                            result['gl_code'] = gl_code;
                            result['coa_sub_name'] = coa_sub;
                            result['site_name'] = (checkEmptyString(result['business_sites_id'],
                                null)) ? site_name : null;
                            result['unit_name'] = (checkEmptyString(result['business_units_id'],
                                null)) ? unit_name : null;

                            budgetRequestDetails.push(result)
                            groupData = getGroupData(budgetRequestDetails, ['coa_sub',
                                'business_sites_id', 'business_units_id'
                            ])
                            tableData = [];
                            budgetRequestDetails = [];

                            Object.keys(groupData).forEach(function(data) {
                                groupData[data].forEach(function(d) {
                                    budgetRequestDetails.push(d)
                                    tableData.push(d)
                                })
                            });

                            var tbody = document.getElementById('budget-request-list');
                            tbody.innerHTML = '';
                            tableData.forEach(function(item) {
                                var row = document.createElement('tr');
                                appendTd(tbody, row, item.gl_code ?? '-')
                                appendTd(tbody, row, item.coa_name ?? '-')
                                appendTd(tbody, row, item.coa_sub_name ?? '-')
                                appendTd(tbody, row, item.unit_name ?? item.site_name ??
                                    '-')
                                appendTd(tbody, row, formatNumber(item.amount ?? 0))
                                appendTd(tbody, row, item.quantity)
                                appendTd(tbody, row, formatNumber(item.quantity * item
                                    .amount))
                            });
                        },
                    });
            });

            function formatNumber(number) {
                return new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR"
                }).format(number);
            }

            function appendTd(tbody, row, value) {
                var cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
                tbody.appendChild(row);
            }

            function checkEmptyString(text, defaultValue) {
                if (typeof text === "string" && text.trim() !== "") {
                    return text;
                } else if (typeof text === 'number') {
                    return text * 1;
                } else {
                    return defaultValue;
                }
            }

            function getGroupData(dataTable, groupBys) {
                let updateKey = null
                groupedData = dataTable.reduce((result, item, i) => {
                    let key = ''
                    groupBys.forEach(function(d) {
                        key = key + (item[d] ?? '') + '-';
                    });

                    if (!result[key]) {
                        result[key] = [];
                    }

                    const existingItemIndex = result[key].findIndex(function(d) {
                        return d.coa == item.coa && d.coa_sub == item.coa_sub && d
                            .business_sites_id == item.business_sites_id && d
                            .business_units_id ==
                            item.business_units_id
                    });

                    if (existingItemIndex >= 0) {
                        result[key][existingItemIndex] = item;
                        updateKey = key

                    } else {
                        result[key].push(item);
                    }

                    return result;
                }, []);

                return groupedData;
            }

            $('.budget_add_modal').on('shown.bs.modal', function(e) {
                $('form#budgeting_create_form')
                    .submit(function(e) {
                        e.preventDefault();
                    })
                    .validate({
                        submitHandler: function(form) {
                            e.preventDefault();
                            var data = formCreateData
                            const result = urlEncodedStringToJson(data);

                            $.ajax({
                                method: 'POST',
                                url: $(form).attr('action'),
                                dataType: 'json',
                                data: {
                                    'budget_requests': budgetRequestDetails
                                },
                                beforeSend: function(xhr) {
                                    __disable_submit_button($(form).find(
                                        'button[type="submit"]'));
                                },
                                success: function(result) {
                                    if (result.success == true) {
                                        var tbody = document.getElementById(
                                            'budget-request-list');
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

        let checkAll = [];
        let totalCheckboxes = 0;
        let checkedCheckboxes = 0;

        $(document).on('click', '#select-all-checkbox', function(e) {
            const table_id = $(this).data('table-id');
            const isChecked = $(this).is(':checked');
            const dataTableRecent = $('#data-table-recent').DataTable();

            dataTableRecent.rows().every(function() {
                const data = this.data();
                const $row = $(this.node());
                const $checkbox = $row.find('.row-checkbox');

                if (data.approval_name_creator === 'Waiting Approval') {
                    $checkbox.prop('checked', isChecked);
                    if (isChecked) {
                        if (!checkAll.length) checkAll.push(data.id);
                        if (!checkAll.find((id) => id === data.id)) checkAll.push(data.id);
                    };
                    if (!isChecked) checkAll = checkAll.filter((id) => id !== data.id);
                }

                if (data.approval_name_owner === 'Waiting Approval') {
                    $checkbox.prop('checked', isChecked);
                    if (isChecked) {
                        if (!checkAll.length) checkAll.push(data.id);
                        if (!checkAll.find((id) => id === data.id)) checkAll.push(data.id);
                    };
                    if (!isChecked) checkAll = checkAll.filter((id) => id !== data.id);
                }

                if (data.approval_name_controller === 'Waiting Approval') {
                    $checkbox.prop('checked', isChecked);
                    if (isChecked) {
                        if (!checkAll.length) checkAll.push(data.id);
                        if (!checkAll.find((id) => id === data.id)) checkAll.push(data.id);
                    };
                    if (!isChecked) checkAll = checkAll.filter((id) => id !== data.id);
                }
            });
        });

        //  Handle individual row checkbox click
        $(document).on('click', '.row-checkbox', function() {
            const dataTableRecent = $('#data-table-recent').DataTable();
            const $row = $(this).closest('tr');
            const isChecked = $(this).is(':checked');
            // const $row = $(this.node());
            const $checkbox = $row.find('.row-checkbox');
            const data = dataTableRecent.row($row).data();
            @if (!$is_user_admin):
            if (data.approval_name_creator !== 'Waiting Approval' && data.approval_name_owner !==
                'Waiting Approval' && data
                .approval_name_controller !== 'Waiting Approval') {
                $checkbox.prop('checked', false);
                toastr.info('The creator approval is already ' + JSON.stringify({
                    creator: data.approval_name_creator,
                    owner: data.approval_name_owner,
                    controller: data.approval_name_controller
                }));
                return false;
            }
            @endif

            $checkbox.prop('checked', isChecked);
            if (isChecked) {
                if (!checkAll.length) checkAll.push(data.id);
                if (!checkAll.find((id) => id === data.id)) checkAll.push(data.id);
            };
            if (!isChecked) {
                checkAll = checkAll.filter((id) => {
                    return id !== data.id
                });
            }

            // $('#select-all-checkbox').prop('checked',
            //     totalCheckboxes === $('.row-checkbox:checked').length);

        });

        $(document).on('change', '#show_all_entities', function() {
            var entitiesDropdown = $('#business_entities_id');
            entitiesDropdown.prop('disabled', $(this).is(':checked'));
        });

        $(document).on('change', '#show_all_sites', function() {
            var sitesDropdown = $('#business_sites_id');
            sitesDropdown.prop('disabled', $(this).is(':checked'));
        });

        $(document).on('change', '#show_all_units', function() {
            var unitsDropdown = $('#business_units_id');
            unitsDropdown.prop('disabled', $(this).is(':checked'));
        });

        $(document).ready(function() {
            $('#split_business_entities_id, #split_business_sites_id, #split_business_units_id, #split_business_units_checkbox')
                .closest('.qlok-form').hide();

            $(document).on('change', '#invoice_type', function() {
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
