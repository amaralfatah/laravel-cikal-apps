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

<section class="content no-print">
    <div class="row">
        <div class="col-md-12" style="margin-bottom: 24px;">
            <div class="card-box">
                <div id="accordion" class="card-box">
                    <div class="card-box-header cursor-pointer" data-toggle="collapse" data-parent="#accordion"
                        href="#collapseFilter">
                        <h3 class="card-box-title" style="margin: 0;">
                            {{ __('report.filters') }}
                        </h3>
                    </div>
                    <div id="collapseFilter" class="panel-collapse active collapse in" aria-expanded="true">
                        <div class="card-box-body" style="padding-top: 0;">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('business_entities_id', __('Business Entities') . ':') !!}
                                        {!! Form::select('business_entities_id', $businessEntities, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'placeholder' => __('Business Entities'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('business_sites_id', __('Business Sites') . ':') !!}
                                        {!! Form::select('business_sites_id', $businessSites2, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'placeholder' => __('Business Sites'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('business_units_id', __('Business Units') . ':') !!}
                                        {!! Form::select('business_units_id', $businessUnits2, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'placeholder' => __('Business Units'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('coa', __('Chart of accounts') . ':') !!}
                                        {!! Form::select('coa', $coa, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'placeholder' => __('Chart of accounts'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        {!! Form::label('budget_range_dashboard', __('report.date_range') . ':') !!}
                                        {!! Form::text('budget_range_dashboard', null, [
                                            'placeholder' => __('lang_v1.select_a_date_range'),
                                            'class' => 'form-control',
                                            'readonly',
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div>
                                            {{-- {!! Form::label('category_id', __('category.category_name') . ':') !!} --}}
                                            {!! Form::label('category_id', __('Department') . ':') !!}
                                            {!! Form::select('category_id', $categories, null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                                // 'placeholder' => __('category.category_name'),
                                                'placeholder' => __('Department name'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('expense_id', __('lang_v1.expense') . ':') !!}
                                            {!! Form::select('expense_id', $expense, null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('lang_v1.expense'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card-box">
                <div class="card-box-header">
                    <div style="display: flex; align-items: center; justify-content: end;">
                        @if (auth()->user()->can('budgeting.create'))
                            <a href="{{ url('budget/create-budget-request') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> {{ trans_choice('budgeting::lang.add', 1) }}
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-box-body">
                    <div class="tbl-own">
                        <table id="data-table-recent" class="table table-bordered table-striped">
                            <thead>
                                <th><input type="checkbox" id="select-all-checkbox" class="select-all-checkbox"
                                        data-table-id="data-table-recent"></th>
                                <th style="font-size: 13px;">Budget No</th>
                                <th style="font-size: 13px;">Date</th>
                                <th style="font-size: 13px;">Chart of Account</th>
                                <th style="font-size: 13px;">Expense</th>
                                <th style="font-size: 13px;">{{ __('Reported Documents') }}</th>
                                <th style="font-size: 13px;">{{ __('creator approval') }}</th>
                                <th style="font-size: 13px;">{{ __('owner approval') }}</th>
                                <th style="font-size: 13px;">{{ __('controller approval') }}</th>
                                <th style="font-size: 13px;">{{ __('Payment status') }}</th>
                                <th style="font-size: 13px;">Business Entities</th>
                                <th style="font-size: 13px;">Business Sites</th>
                                <th style="font-size: 13px;">Business Units</th>
                                <th style="font-size: 13px;">priority</th>
                                <th style="font-size: 13px;">Budget Type</th>
                                <th style="font-size: 13px;">Department</th>
                                <th style="font-size: 13px;">Added By</th>
                                <th style="font-size: 13px;">Description</th>
                                <th style="font-size: 13px;">Invoice Type</th>
                                <th style="font-size: 13px;">Amount</th>
                            </thead>
                            <tfoot class="footerListBudgetPlan" hidden>
                                <tr>
                                    <th colspan="17"></th>
                                    <th colspan="2"></th>
                                    {{-- <th></th> --}}
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-box-footer" style="padding-top: 0;">
                    <button class="btn btn-primary" id="approved_all">Approve Selected</button>
                    <button class="btn btn-danger" id="rejected_all">Reject Selected</button>
                </div>
            </div>
        </div>
    </div>
</section>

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
        $(document).ready(function() {
            let budgetRequestDetails = [];
            let groupData = [];
            let businessUnit = @json($businessUnits);
            let coa = @json($coa);
            let formCreateData = null;
            let tableData = [];

            $('#budget_range_dashboard').daterangepicker(
                dateRangeSettings,
                function(start, end) {
                    $('#budget_range_dashboard').val(start.format(moment_date_format) + ' ~ ' + end.format(
                        moment_date_format));
                    budget_table.ajax.reload();
                },
            );
            $('#budget_range_dashboard').on('cancel.daterangepicker', function(ev, picker) {
                $('#budget_range_dashboard').val('');
                budget_table.ajax.reload();
            });

            $('#budget_range_dashboard').change(function() {
                fetchData();
            });

            @if (auth()->user()->can('budgeting.change_status'))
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

                $(document).on('click', '.show_detail_budget', function() {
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

                $(document).on('click', '.view_payment_modal ', function() {
                    $('#status_modal').modal('hide');
                });
            @endif

            @if (auth()->user()->can('budgeting.approval_as_creator'))
                $(document).on('click', '.edit_budget_status_creator', function() {
                    var url = $(this).data('href');

                    $.ajax({
                        method: 'GET',
                        url: url,
                        dataType: 'html',
                        success: function(result) {
                            $('#status_modal').html(result).modal('show');
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error('Error:', textStatus, errorThrown);
                            console.error('Response Text:', jqXHR.responseText);
                            // Handle the error here
                        }
                    });
                });
            @endif

            @if (auth()->user()->can('budgeting.approval_as_owner'))
                $(document).on('click', '.edit_budget_status_owner', function() {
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
            @endif

            @if (auth()->user()->can('budgeting.approval_as_controller'))
                $(document).on('click', '.edit_budget_status_controller', function() {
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
            @endif

            @if (auth()->user()->can('budgeting.create_budget_requests') || auth()->user()->can('budgeting.approval_as_controller'))
                $(document).on('click', '.upload_document', function() {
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
            @endif

            @if (auth()->user()->can('budgeting.approval_as_controller'))
                $(document).on('click', '.edit_budget_status_controller', function() {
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
            @endif

            $(document).on('submit', 'form#upload_attachments', function(e) {
                e.preventDefault();
                var form = $(this);
                var data = form.serialize();
                var url = $(this).attr('action');

                // Use form data
                var formData = new FormData(form[0]); // Create FormData object from the form

                // Additional data can be appended to formData if needed
                // formData.append('key', 'value');

                // Access the file input element
                var inputFile = form.find('input[type="file"]')[0];

                // Check if a file is selected
                if (inputFile.files.length > 0) {
                    formData.append('document', inputFile.files[
                        0]); // 'document' should match the name attribute of your file input
                }


                $.ajax({
                    method: 'POST',
                    url: $(this).attr('action'),
                    dataType: 'json',
                    data: formData,
                    contentType: false,
                    processData: false,
                    beforeSend: function(xhr) {
                        __disable_submit_button(form.find('button[type="submit"]'));
                    },
                    success: function(result) {
                        if (result.success == true) {
                            $('div.payment_modal').modal('hide');
                            $('div.edit_payment_modal').modal('hide');
                            $('div.brands_modal').modal('hide');
                            toastr.success(result.msg);
                            // reloadDataTable()
                            budget_table.ajax.reload();
                            var evt = new CustomEvent('brandAdded', {
                                detail: result.data
                            });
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
                            console.log({
                                'resultApprove': result
                            });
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
            $('#waiting_upload').click(function(e) {
                e.preventDefault();
                console.log('test');
            });

            function fetchData() {
                budget_table.ajax.reload();
            }

            $(document).on('change', '#business_entities_id', function() {
                getSites();
                getUnits();
                // getCoa();
                fetchData();
            });

            $(document).on('change', '#business_sites_id', function() {
                getUnits();
                // getUnits('_checkbox');
                // getCoa();
                fetchData();

                if ($('#business_entities_id').val().length && $('#business_sites_id').val().length) {
                    $('.footerListBudgetPlan').show();
                } else {
                    $('.footerListBudgetPlan').hide();
                }
            });

            $(document).on('change', '#invoice_type', function() {
                getUnits();
                // getUnits('_checkbox');
                // getCoa();
            });

            $(document).on('change', '#business_units_id', function() {
                // getCoa();
                fetchData();
            });

            $('#coa').on('change', function() {
                // getCoaSubs();
                fetchData();
            });

            $('#category_id').change(function() {
                fetchData();

                if ($('#category_id').val().length || !$('#expense_id').val().length) {
                    $('.footerListBudgetPlan').show();
                } else {
                    $('.footerListBudgetPlan').hide();
                }
            });

            $('#expense_id').change(function() {
                fetchData();

                if ($('#expense_id').val().length || !$('#category_id').val().length) {
                    $('.footerListBudgetPlan').show();
                } else {
                    $('.footerListBudgetPlan').hide();
                }
            });


            function getCoaSubs() {
                var data = {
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
                        console.log(result)
                        $('select#coa_sub').html(result);

                    }
                })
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
                    success: function(result) {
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
                // getCoa();
            }

            function getCoa() {
                var data = {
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


            const budget_table = $('#data-table-recent').DataTable({
                processing: true,
                serverSide: true,
                scrollCollapse: true,
                scrollX: true,
                pageLength: 25,
                ajax: {
                    url: '/budget/requests',
                    data: function(d) {
                        // d = __datatable_ajax_callback(d);
                        const start = $('#budget_range_dashboard').data('daterangepicker').startDate
                            .format('YYYY-MM-DD');
                        const end = $('#budget_range_dashboard').data('daterangepicker').endDate.format(
                            'YYYY-MM-DD');
                        d.entities = $('#business_entities_id').val();
                        d.sites = $('#business_sites_id').val();
                        d.units = $('#business_units_id').val();
                        d.coa = $('#coa').val();
                        d.category = $('#category_id').val();
                        d.expense = $('#expense_id').val();
                        d.start_date = start;
                        d.end_date = end;
                    },
                },
                // columnDefs: [{
                //     targets: 8, // Assuming the 'reported_document' column is the 9th column (index 8)
                //     className: 'dt-center',
                // }, ],
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return '<input type="checkbox" class="row-checkbox" value="' + row.id +
                                '">';
                        }
                    },
                    {
                        data: 'budget_no',
                        name: 'budget_no'
                    },
                    {
                        data: 'date',
                        name: 'budget_requests.created_at'
                    },
                    {
                        data: 'coa_name',
                        name: 'budget_requests.coa'
                    },
                    {
                        data: 'expense',
                        name: 'ec.code'
                    },
                    {
                        data: 'reported_document',
                        name: 'tc.document',
                    },
                    {
                        data: 'approval_creator',
                        name: 'budget_approvals.approval_by_budget_creator'
                    },
                    {
                        data: 'approval_owner',
                        name: 'budget_approvals.approval_by_budget_owner'
                    },
                    {
                        data: 'approval_controller',
                        name: 'budget_approvals.approval_by_budget_controller'
                    },
                    {
                        data: 'status',
                        name: 'budget_requests.status'
                    },
                    {
                        data: 'entities_name',
                        name: 'bl.name'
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
                        data: 'payment_type',
                        name: 'budget_requests.payment_type'
                    },
                    {
                        data: 'budget_type_name',
                        name: 'bt.name',
                        orderable: false,
                        // searchable: false,
                    },
                    {
                        data: 'department',
                        name: 'cat.name'
                    },
                    {
                        data: 'added_by',
                        name: 'users.first_name'
                    },
                    {
                        data: 'desc',
                        name: 'budget_requests.desc'
                    },
                    {
                        data: 'invoice_type_name',
                        name: 'it.name',
                        orderable: false,
                        // searchable: false,
                    },
                    {
                        data: 'amount',
                        name: 'budget_requests.amount'
                    },
                ],
                // headerCallback: function(thead, data, start, end, display) {
                //     if (!$('#select-all-checkbox').length) {
                //         $(thead).find('th').eq(0).html(
                //             '<input type="checkbox" id="select-all-checkbox">');
                //     }
                // },
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api(),
                        data;
                    var intVal = function(i) {
                        if (typeof i === 'string') {
                            var wrapper = document.createElement('div');
                            wrapper.innerHTML = i;
                            var span = wrapper.querySelector('.amount');
                            return span ? parseFloat(span.getAttribute('data-orig-value')) : 0;
                        }
                        return typeof i === 'number' ? i : 0;
                    };

                    // Total over all pages
                    total = api
                        .column(19)
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // Total over this page
                    pageTotal = api
                        .column(19, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                    // console.log('Page Total: ', pageTotal);
                    // console.log('Total: ', total);
                    // Update footer
                    // $(api.column(16).footer()).html(
                    //     'Rp ' + pageTotal
                    //     .toLocaleString() //+ ' (Rp ' + total.toLocaleString() +' total)'
                    // );
                    $(api.column(18).footer()).html(
                        // 'Rp ' + pageTotal.toLocaleString() +
                        // ' (Rp ' + total.toLocaleString() + ')'
                        'Rp ' + total.toLocaleString()
                        // total.toLocaleString()
                    ).css('text-align', 'right');
                },
                // createdRow: function(row, data, dataIndex) {
                //     // if ($('input#is_rack_enabled').val() == 1) {
                //     //     var target_col = 0;
                //     //     @can('product.delete')
                //     //         target_col = 1;
                //     //     @endcan
                //     //     $(row).find('td:eq(' + target_col + ') div').prepend(
                //     //         '<i style="margin:auto;" class="fa fa-plus-circle text-success cursor-pointer no-print rack-details" title="' +
                //     //         LANG.details + '"></i>&nbsp;&nbsp;');
                //     // }
                //     // $(row).find('td:eq(0)').attr('class', 'selectable_td');
                // },
                // fnDrawCallback: function(oSettings) {
                //     __currency_convert_recursively($('#data-table-recent'));
                // },

            });

            $('#approved_all').on('click', function() {
                if (!checkAll.length) {
                    toastr.info('please select the budget request');
                    return false;
                }

                swal({
                    title: 'Approve selected budget request',
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        @if (auth()->user()->can('budgeting.approval_as_creator'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/creator',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'approve',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif

                        @if (auth()->user()->can('budgeting.approval_as_owner'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/owner',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'approve',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif

                        @if (auth()->user()->can('budgeting.approval_as_controller'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/controller',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'approve',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif
                    }
                });
            });

            $('#rejected_all').on('click', function() {
                if (!checkAll.length) {
                    toastr.info('please select the budget requests selected');
                    return false;
                }

                swal({
                    title: 'Reject selected budget request',
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        @if (auth()->user()->can('budgeting.approval_as_creator'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/creator',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'reject',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif

                        @if (auth()->user()->can('budgeting.approval_as_owner'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/owner',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'reject',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif

                        @if (auth()->user()->can('budgeting.approval_as_controller'))
                            $.ajax({
                                method: 'post',
                                url: '/budget/request/approveReject/bulk/controller',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    type: 'reject',
                                    checkAll
                                }),
                                success: function(result) {
                                    budget_table.ajax.reload();
                                },
                                error: function(e) {
                                    console.error(e.responseText);
                                },
                            });
                        @endif
                    }
                });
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
                            console.log(groupData, tableData, budgetRequestDetails);
                            Object.keys(groupData).forEach(function(data) {
                                groupData[data].forEach(function(d) {
                                    budgetRequestDetails.push(d)
                                    tableData.push(d)
                                })
                            })
                            console.log('-----------------');
                            console.log(groupData, tableData, budgetRequestDetails);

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
                            // console.log(budgetRequestDetails, businessUnit)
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

                    })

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

                    // if (existingItemIndex >= 0) {
                    //     if (result[key][i] ?? false) {
                    //         result[key][i]['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                    //     }
                    //     console.log('asllll', result, key, i)
                    // }
                    return result;
                }, []);

                // if (updateKey) {
                //     groupedData[updateKey].map(function (d) {
                //         d['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                //         return d
                //     })
                // }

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

                            // console.log(JSON.stringify(result, null, 2));
                            // console.log(data, $(form))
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
