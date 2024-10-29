<!-- Add Budget Owner Modal -->
{{-- <div class="modal  fade budget_add_modal" role="document" aria-labelledby="gridSystemModalLabel" aria-hidden="true">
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
</div> --}}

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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('business_entities_id', __('Business Entities') . ':') !!}
                                        {!! Form::select('business_entities_id', $businessEntities, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'placeholder' => __('Business Entities'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('business_sites_id', __('Business Sites') . ':') !!}
                                        {!! Form::select('business_sites_id', $businessSites2, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'placeholder' => __('Business Sites'),
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('business_units_id', __('Business Units') . ':') !!}
                                        {!! Form::select('business_units_id', $businessUnits2, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'placeholder' => __('Business Units'),
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('category_id', __('Department') . ':') !!}
                                            {!! Form::select('category_id', $categories, null, [
                                                'class' => 'form-control select2',
                                                'required',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('Department name'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('coa', __('Chart of accounts') . ':') !!}
                                        {!! Form::select('coa', $coa, null, [
                                            'class' => 'form-control select2',
                                            'style' => 'width:100%',
                                            'placeholder' => __('Chart of accounts'),
                                        ]) !!}
                                    </div>
                                </div>
                                {{-- <div class="col-md-3">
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
                                </div> --}}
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
                        @if (auth()->user()->can('budgeting.create_budget_plan'))
                            <a href="{{ url('budget/plans') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> {{ trans_choice('budgeting::lang.add', 1) }}
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-box-body">
                    <div class="tbl-own">
                        <table id="data-table-budget-plan" class="table table-bordered table-striped">
                            <thead>
                                <th><input type="checkbox" id="select-all-checkbox" class="select-all-checkbox"
                                        data-table-id="data-table-budget-plan"></th>
                                <th>Entities id</th>
                                <th>Sites id</th>
                                <th>Units id</th>
                                <th>coa id</th>
                                <th>coa sub id</th>
                                <th>Business Entities</th>
                                <th>Business Sites</th>
                                <th>Business Units</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Year</th>
                                <th>Month</th>
                                {{-- <th>Expense</th> --}}
                                <th>Chart of Account</th>
                                <th>Sub Chart of Account</th>
                                <th>Amount</th>
                                <th>Quantity</th>
                                <th>total</th>
                                <th>Note</th>
                                <th>Action</th>
                            </thead>
                            <tfoot class="footerListBudgetPlan" hidden>
                                <tr>
                                    <th colspan="13"></th>
                                    <th colspan="2"></th>
                                    <th colspan="2"></th>
                                    <th></th>
                                    <th></th>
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

<div class="modal fade plan_edit_modal" role="dialog" aria-labelledby="gridSystemModalLabel" data-backdrop="static"
    data-keyboard="false">
</div>

<div class="modal fade" id="plan_edit_id" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
</div>

{{-- Modal for editing a row --}}
<div class="modal fade" id="editModal" role="dialog" aria-labelledby="editModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="modal-title" id="editModalLabel">
                    {{ __('Edit Budget Plan') }}
                </h5>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <input type="hidden" name="textHidden" id="textHidden" value="{{ $businessUnits2 }}">
                    <input type="hidden" name="statusEdit" id="statusEdit" value="0">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="editEntities">
                                    {{ trans_choice('business.business_entities', 1) }}:
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="editEntities" id="editEntities" class="form-control select2"
                                    style="width: 100%;">
                                    <!-- Select2 -->
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="editSites">
                                    {{ trans_choice('business.business_locations', 1) }}:
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="editSites" id="editSites" class="form-control select2"
                                    style="width: 100%;">
                                    <!-- Select2 -->
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="editUnits">
                                    {{ trans_choice('business.business_units', 1) }}:
                                </label>
                                <select name="editUnits" id="editUnits" class="form-control select2"
                                    style="width: 100%;">
                                    <!-- Select2 -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="edit_category_id">
                                    {{ trans_choice('Department', 1) }}:
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="edit_category_id" id="edit_category_id" class="form-control select2"
                                    style="width: 100%;" @if (!in_array(auth()->user()->roles[0]->id, [1, 4, 6])) disabled @endif>
                                    <option value="">{{ trans_choice('Department', 1) }}</option>
                                    @foreach ($categories as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- <div class="col-sm-6">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="edit_expense_id">
                                        {{ trans_choice('expense.expense_category', 1) }}:
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="edit_expense_id" id="edit_expense_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">
                                            {{ trans_choice('expense.expense_category', 1) }}
                                        </option>
                                        @foreach ($expanseCategories as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="editCoaId">
                                    {{ trans_choice('Chart of Account', 1) }}:
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="editCoaId" id="editCoaId" class="form-control select2"
                                    style="width: 100%;">
                                    <!-- Select2 -->
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="editSubCoaId">
                                    {{ trans_choice('Sub COA', 1) }}:
                                </label>
                                <select name="editSubCoaId" id="editSubCoaId" class="form-control select2"
                                    style="width: 100%;">
                                    <!-- Select2 -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="editFinancialYear">
                                    {{ trans_choice('Financial Year', 1) }}:
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control yearpicker" name="editFinancialYear"
                                    id="editFinancialYear" autocomplete="off" value="{{ null }}">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="month">
                                    {{ trans_choice('Financial Month', 1) }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control month-datepicker" name="editFinancialMonth"
                                    id="editFinancialMonth">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="editAmount">
                                    {{ trans_choice('Amount', 1) }}:
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control" id="editAmount" name="amount">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="editQty">
                                    {{ trans_choice('Qty', 1) }}:
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control" id="editQty" name="qty">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                {!! Form::label('note', __('Note') . ':') !!}
                                {!! Form::textarea('note', null, ['class' => 'form-control', 'rows' => 3]) !!}
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="saveChanges">{{ __('Save changes') }}</button>
                <button type="button" class="btn btn-secondary" id="closeModal">{{ __('Close') }}</button>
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
        function initEditBusinessEntitySelect2(rowData = null, setDefault = false) {
            $('#editEntities').select2({
                width: '100%',
                placeholder: "{{ __('business.business_entities') }}",
                allowClear: true,
                ajax: {
                    url: "/accounting/business-entity-options",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page,
                        };
                    },
                    processResults: function(res) {
                        const results = (res.data.data || []).map(function(item) {
                            return {
                                id: item.id,
                                text: item.label
                            };
                        });

                        return {
                            results: results
                        };
                    }
                }
            });

            if (rowData && setDefault) {
                const newOption = new Option(rowData.entities_name, rowData.entities_id, true, true);
                $('#editEntities').append(newOption).trigger('change');
            }
        }

        function initEditBusinessSiteSelect2(rowData = null, setDefault = false) {
            const entityId = $('#editEntities').val();

            if (entityId) {
                $('#editSites').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_locations') }}",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/business-site-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                business_location_id: entityId
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            return {
                                results: results
                            };
                        }
                    }
                });

                if (rowData && setDefault) {
                    const newOption = new Option(rowData.site_name, rowData.sites_id, true, true);
                    $('#editSites').append(newOption).trigger('change');
                }
            } else {
                $('#editSites').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_locations') }}",
                });
                $('#editSites').val(null).trigger('change');
            }
        }

        function initEditBusinessUnitSelect2(rowData = null, setDefault = false) {
            const entityId = $('#editEntities').val();
            const siteId = $('#editSites').val();

            if (entityId && editSites) {
                $('#editUnits').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
                    allowClear: true,
                    ajax: {
                        url: "/accounting/business-unit-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                business_location_id: entityId,
                                business_site_id: siteId
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            return {
                                results: results
                            };
                        }
                    }
                });

                if (rowData && setDefault && rowData.units_id) {
                    const newOption = new Option(rowData.unit_name, rowData.units_id, true, true);
                    $('#editUnits').append(newOption).trigger('change');
                }
            } else {
                $('#editUnits').select2({
                    width: '100%',
                    placeholder: "{{ __('business.business_units') }}",
                });
                $('#editUnits').val(null).trigger('change');
            }
        }

        function initEditChartOfAccountSelect2(rowData, setDefault = false) {
            const businessEntityId = rowData.business_entities_id;
            const businessSiteId = rowData.business_sites_id;
            const departmentId = rowData.category_id;
            const currentCoaId = rowData.coa_id;

            if (businessEntityId && businessSiteId) {
                $('#editCoaId').select2({
                    placeholder: "{{ __('Charts Of Accounts') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/accounting/chart_of_account/get-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
                                include_id: setDefault ? currentCoaId : null,
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            return {
                                results: results
                            };
                        },
                    },
                });

                if (setDefault) {
                    const newOption = new Option(rowData.coa_name, rowData.coa_id, true, true);
                    $('#editCoaId').append(newOption).trigger('change');
                }
            } else {
                $('#editCoaId').select2({
                    width: '100%',
                    placeholder: "{{ __('Charts Of Accounts') }}",
                });
                $('#editCoaId').val(null).trigger('change');
            }
        }

        function initEditSubChartOfAccountSelect2(rowData, setDefault = false) {
            const businessEntityId = rowData.business_entities_id;
            const businessSiteId = rowData.business_sites_id;
            const departmentId = rowData.category_id;
            const coaId = $('#editCoaId').val();
            const currentSubCoaId = rowData.coa_sub_id;

            if (businessEntityId && businessSiteId && coaId) {
                $('#editSubCoaId').select2({
                    placeholder: "{{ __('Sub COA') }}",
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "/accounting/sub-coa/get-sub-chart-of-account-options",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page,
                                chart_of_account_id: coaId,
                                business_entities_id: businessEntityId,
                                business_sites_id: businessSiteId,
                                department_id: departmentId,
                                include_id: setDefault ? currentSubCoaId : null,
                            };
                        },
                        processResults: function(res) {
                            const results = (res.data.data || []).map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.label
                                };
                            });

                            return {
                                results: results
                            };
                        }
                    },
                });

                if (setDefault) {
                    const newOption = new Option(rowData.coa_sub_name, rowData.coa_sub_id, true, true);
                    $('#editSubCoaId').append(newOption).trigger('change');
                }
            } else {
                $('#editSubCoaId').select2({
                    width: '100%',
                    placeholder: "{{ __('Sub COA') }}",
                });
                $('#editSubCoaId').val(null).trigger('change');
            }
        }

        $(document).ready(function() {
            let budgetRequestDetails = [];
            let groupData = [];
            let businessUnit = @json($businessUnits);
            let coa = @json($coa);
            let formCreateData = null;
            let tableData = [];
            let tableDataToEdit = null;

            initEditBusinessEntitySelect2();
            initEditBusinessSiteSelect2();
            initEditBusinessUnitSelect2();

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

            // @if (auth()->user()->can('budgeting.approval_as_creator'))
            //     $(document).on('click', '.edit_budget_status_creator', function() {
            //         var url = $(this).data('href');

            //         $.ajax({
            //             method: 'GET',
            //             url: url,
            //             dataType: 'html',
            //             success: function(result) {
            //                 console.log({
            //                     'resultStatusCreator': result
            //                 });
            //                 $('#status_modal').html(result).modal('show');
            //             },
            //             error: function(jqXHR, textStatus, errorThrown) {
            //                 console.error('Error:', textStatus, errorThrown);
            //                 console.error('Response Text:', jqXHR.responseText);
            //                 // Handle the error here
            //             }
            //         });
            //     });
            // @endif

            // @if (auth()->user()->can('budgeting.approval_as_owner'))
            //     $(document).on('click', '.edit_budget_status_owner', function() {
            //         var url = $(this).data('href');

            //         $.ajax({
            //             method: 'GET',
            //             url: url,
            //             dataType: 'html',
            //             success: function(result) {
            //                 $('#status_modal').html(result).modal('show');
            //             }
            //         });
            //     });
            // @endif

            // @if (auth()->user()->can('budgeting.approval_as_controller'))
            //     $(document).on('click', '.edit_budget_status_controller', function() {
            //         var url = $(this).data('href');
            //         $.ajax({
            //             method: 'GET',
            //             url: url,
            //             dataType: 'html',
            //             success: function(result) {
            //                 $('#status_modal').html(result).modal('show');
            //             }
            //         });
            //     });
            // @endif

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
                            reloadDataTable()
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
            })

            $(document).on('submit',
                'form#update_status_plan, form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ',
                function(e) {
                    e.preventDefault();
                    var data = $(this).serialize();
                    var ladda = Ladda.create(document.querySelector('.ladda-button'));
                    budget_table.ajax.reload();
                    // ladda.start();
                    // $.ajax({
                    //     method: $(this).attr("method"),
                    //     url: $(this).attr("action"),
                    //     dataType: "json",
                    //     data: data,
                    //     success: function(result) {
                    //         ladda.stop();
                    //         if (result.success == true) {
                    //             $('#status_modal').modal('hide');
                    //             if (result.msg) {
                    //                 toastr.success(result.msg);
                    //             }
                    //             budget_table.ajax.reload();
                    //         } else {
                    //             toastr.error(result.msg);
                    //         }
                    //     }
                    // });
                });

            function fetchData() {
                budget_table.ajax.reload();
            }

            $(document).on('change', '#business_entities_id', function() {
                getSites(true);
                getUnits(null, true);
                // getCoa();
                fetchData();
            });

            $(document).on('change', '#business_sites_id', function() {
                getUnits(null, true);
                // getUnits('_checkbox');
                // getCoa();
                fetchData();

                if ($('#business_entities_id').val().length && $('#business_sites_id').val().length) {
                    $('.footerListBudgetPlan').show();
                } else {
                    $('.footerListBudgetPlan').hide();
                }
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

                if (($('#category_id').val() && $('#category_id').val().length) || !$('#expense_id')
                .val()) {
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

            $('#editEntities').change(function() {
                if ($('#statusEdit').val() == '1') {
                    // Reset & refresh site options
                    $('#editSites').val(null).trigger('change');
                    $('#editSites').empty();
                    initEditBusinessSiteSelect2();

                    // Reset & refresh chart of accounts options
                    $('#editCoaId').val(null).trigger('change');
                    $('#editCoaId').empty();
                    initEditChartOfAccountSelect2(tableDataToEdit);
                }
            });

            $('#editSites').change(function() {
                if ($('#statusEdit').val() == '1') {
                    // Reset & refresh unit options
                    $('#editUnits').val(null).trigger('change');
                    $('#editUnits').empty();
                    initEditBusinessUnitSelect2();

                    // Reset & refresh chart of accounts options
                    $('#editCoaId').val(null).trigger('change');
                    $('#editCoaId').empty();
                    initEditChartOfAccountSelect2(tableDataToEdit);
                }
            });

            $('#edit_category_id').change(function() {
                if ($('#statusEdit').val() == '1') {
                    // Reset & refresh chart of accounts options
                    $('#editCoaId').val(null).trigger('change');
                    $('#editCoaId').empty();
                    initEditChartOfAccountSelect2(tableDataToEdit);

                    // Reset & refresh expense category options
                    // $.ajax({
                    //     method: 'get',
                    //     url: '/budget/get-expense-by-category',
                    //     dataType: 'html',
                    //     data: {
                    //         category_id: $('#edit_category_id').val(),
                    //     },
                    //     success: function(result) {
                    //         $('#edit_expense_id').html(result);
                    //     }
                    // });
                }
            });

            $('#editCoaId').change(function() {
                if ($('#statusEdit').val() == '1') {
                    // getCoaSubs();
                    $('#editSubCoaId').val(null).trigger('change');
                    $('#editSubCoaId').empty();
                    initEditSubChartOfAccountSelect2(tableDataToEdit);
                }
            });

            function getCoaSubs() {
                // var data = {
                //     business_sites_id: $("#business_sites_id").val(),
                //     business_units_id: $("#business_units_id").val(),
                //     business_entities_id: $("#business_entities_id").val(),
                //     coa_id: $("#coa").val(),
                //     'type': 'budget_request'
                // };

                var data = {
                    business_sites_id: $("#editSites").val(),
                    business_units_id: $("#editUnits").val(),
                    business_entities_id: $("#editEntities").val(),
                    coa_id: $("#editCoaId").val(),
                    // 'type': 'budget_request'
                    'type': 'budget'
                };

                $.ajax({
                    method: 'GET',
                    url: '/accounting/sub-coa/coa-sub',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#coa_sub').html(result);
                        $('select#editSubCoaId').html(result);

                        const payloadJSON = document.getElementById('textHidden').value;
                        const payload = JSON.parse(payloadJSON);

                        $('#editSubCoaId').val(payload.coa_sub_id);
                        var selectedSubCoa = $('#editSubCoaId').find('option:selected');
                        selectedSubCoa.text(payload.coa_sub_name);
                        $('#editSubCoaId').trigger('change');
                    }
                });
            }

            function getSites(dtTable = false) {
                const data = !dtTable ? {
                    entities_id: $('#editEntities').val()
                } : {
                    entities_id: $("#business_entities_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        if (dtTable) {
                            $('select#business_sites_id').html(result);
                        } else {
                            $('select#editSites').html(result);
                            const payloadJSON = document.getElementById('textHidden').value;
                            const payload = JSON.parse(payloadJSON);
                            $('#editSites').val(payload.sites_id);
                            var selectedSites = $('#editSites').find('option:selected');
                            selectedSites.text(payload.site_name);
                            $('#editSites').trigger('change');
                        }
                    }
                });
            }

            function getUnits(formType = null, dtTable = false) {
                // var data = {
                //     sites_id: $("#business_sites_id").val(),
                //     units_id: $("#business_units_id").val(),
                //     entities_id: $("#business_entities_id").val(),
                //     form_type: formType
                // };
                var data = dtTable ? {
                    // units_id: $('#business_units_id').val(),s
                    sites_id: $("#business_sites_id").val(),
                    entities_id: $("#business_entities_id").val(),
                } : {
                    sites_id: $("#editSites").val(),
                    units_id: $("#editUnits").val(),
                    entities_id: $("#editEntities").val(),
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
                            if (dtTable) {
                                $('select#business_units_id').html(result);
                            } else {
                                $('select#editUnits').html(result);

                                const payloadJSON = document.getElementById('textHidden').value;
                                const payload = JSON.parse(payloadJSON);
                                $('#editUnits').val(payload.units_id);
                                var selectedUnits = $('#editUnits').find('option:selected');
                                selectedUnits.text(payload.unit_name);
                                $('#editUnits').trigger('change');

                                getCoa();
                            }
                        }
                    }
                });
            }

            function getCoa() {
                var data = {
                    'sites_id': $("#editSites").val(),
                    'units_id': $("#editUnits").val(),
                    'entities_id': $("#editEntities").val(),
                    // 'type': 'budget_request'
                    'type': 'budget'
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-coa',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#coa').html(result);
                        $('select#editCoaId').html(result);

                        const payloadJSON = document.getElementById('textHidden').value;
                        const payload = JSON.parse(payloadJSON);
                        $('#editCoaId').val(payload.coa_id);
                        var selectedCoa = $('#editCoaId').find('option:selected');
                        selectedCoa.text(payload.coa_name);
                        $('#editCoaId').trigger('change');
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

            const budget_table = $('#data-table-budget-plan').DataTable({
                processing: true,
                serverSide: true,
                scrollCollapse: true,
                scrollX: true,
                pageLength: 25,
                orderable: [
                    ['business_entities_id', 'asc'],
                    ['business_sites_id', 'asc'],
                    ['business_units_id', 'asc'],
                    ['financial_year', 'desc'],
                    ['financial_month', 'desc'],
                ],
                ajax: {
                    url: '/budget/listBudgetPlan',
                    data: function(d) {
                        // d = __datatable_ajax_callback(d);
                        d.entities = $('#business_entities_id').val();
                        d.sites = $('#business_sites_id').val();
                        d.units = $('#business_units_id').val();
                        d.coa = $('#coa').val();
                        d.category = $('#category_id').val();
                        // d.expense = $('#expense_id').val();
                    },
                },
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
                        data: 'business_entities_id',
                        name: 'business_entities_id'
                    },
                    {
                        data: 'business_sites_id',
                        name: 'business_sites_id'
                    },
                    {
                        data: 'business_units_id',
                        name: 'business_units_id'
                    },
                    {
                        data: 'chart_of_account_id',
                        name: 'chart_of_account_id'
                    },
                    {
                        data: 'coa_sub_id',
                        name: 'coa_sub_id'
                    },
                    {
                        data: 'entities_name',
                        name: 'entities_name'
                    },
                    {
                        data: 'site_name',
                        name: 'site_name'
                    },
                    {
                        data: 'unit_name',
                        name: 'unit_name',
                        render: function(data, type, row, meta) {
                            return data ? data : 'Multiple Units';
                        }
                    },
                    {
                        data: 'department',
                        name: 'department'
                    },
                    {
                        data: 'status_controller',
                        name: 'status_controller'
                        // name: 'budget_details.status_id'
                    },
                    {
                        data: 'financial_year',
                        name: 'financial_year'
                    },
                    {
                        data: 'financial_month',
                        name: 'financial_month'
                    },
                    // {
                    //     data: 'expense',
                    //     name: 'expense'
                    // },
                    {
                        data: 'coa_name',
                        name: 'coa_name'
                    },
                    {
                        data: 'coa_sub_name',
                        name: 'coa_sub_name'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'quantity',
                        name: 'quantity'
                    },
                    {
                        data: 'total',
                        name: 'total'
                    },
                    {
                        data: 'note',
                        name: 'note'
                    },
                    {
                        "data": 'edit_right',
                        'name': 'edit_right',
                        "orderable": false,
                        "searchable": false,
                        // "render": function(data, type, rowData, meta) {
                        //     if (type === 'display') {
                        //         if (rowData.status == 1) {
                        //             return `<button class="btn btn-sm btn-primary edit-btn" style="width:100%" data-id="${rowData.id}" id="edit-btn" >Edit</button>`;
                        //         } else {
                        //             return null;
                        //         }
                        //     }
                        //     return data;
                        // }
                    }
                ],
                headerCallback: function(thead, data, start, end, display) {
                    if (!$('#select-all-checkbox').length) {
                        $(thead).find('th').eq(0).html(
                            '<input type="checkbox" id="select-all-checkbox">');
                    }
                },
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api(),
                        data;

                    // Remove the formatting to get integer data for summation
                    // i.replace(/[\$,]/g, '') * 1
                    // parseFloat(i.replace(/[^\d.-]/g, '')) 
                    // i.replace(/[Rp.\s]/g, '')
                    // var intVal = function(i) {
                    //     return typeof i === 'string' ?
                    //         parseFloat(i.replace(/[^0-9.-]+/g, '')) :
                    //         typeof i === 'number' ?
                    //         i : 0;
                    // };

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
                        .column(18)
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // Total over this page
                    pageTotal = api
                        .column(18, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    $(api.column(16).footer()).html(
                        //'Rp ' + pageTotal.toLocaleString() + 
                        ' Rp ' + total.toLocaleString()
                        // total.toLocaleString()
                    ).css('text-align', 'right');
                },
                columnDefs: [{
                        targets: [1, 2, 3, 4, 5],
                        visible: false,
                    },
                    {
                        'targets': 'no-sort',
                        'orderable': false,
                        'searchable': false,
                    }
                ],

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

            function populateEditModal(data) {
                // Save currently selected data
                tableDataToEdit = data;

                initEditBusinessEntitySelect2(tableDataToEdit, true);
                initEditBusinessSiteSelect2(tableDataToEdit, true);
                initEditBusinessUnitSelect2(tableDataToEdit, true);
                initEditChartOfAccountSelect2(tableDataToEdit, true);
                initEditSubChartOfAccountSelect2(tableDataToEdit, !!tableDataToEdit.coa_sub_id);

                $('#edit_category_id').val(data.category_id);
                var selectedCategory = $('#edit_category_id').find('option:selected');
                selectedCategory.text(data.department);
                $('#edit_category_id').trigger('change');

                // const optionExpense = document.createElement('option');
                // optionExpense.value = data.expense_id;
                // optionExpense.textContent = data.expense;

                // const selectElementExpense = document.querySelector('select[name="edit_expense_id"]');
                // selectElementExpense.appendChild(optionExpense);
                // selectElementExpense.value = data.expense_id;
                // $('#edit_expense_id').trigger('change');

                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = data.amount;
                const spanElement = tempDiv.querySelector('span.amount');
                const amountOrigin = spanElement.getAttribute('data-orig-value');

                $('#editFinancialYear').val(data.financial_year);
                $('#editFinancialMonth').val(data.financial_month);
                $('#editQty').val(data.quantity);
                $('#editAmount').val(amountOrigin);
                $('#note').val(data.note);

                // Populate other fields as needed
                $('#statusEdit').val('1');
            }

            $('#data-table-budget-plan tbody').on('click', '#edit-btn ', function(e) {
                e.preventDefault();
                $('#data-table-budget-plan tbody tr').removeClass('selected');
                $(this).closest('tr').addClass('selected');
                let data = budget_table.row($(this).closest('tr')).data();

                $('#textHidden').val(JSON.stringify(data));
                populateEditModal(data);

                $('#editModal').modal('show');

                // $.ajax({
                //     method: 'get',
                //     url: '/budget/plans/edit',
                //     // url: `/accounting/chart_of_account/edit-coa/1338`,
                //     dataType: 'json',
                //     success: function(result) {
                //         if (result.success) {

                //             // $('.plan_edit_modal').html(result.view).modal('show');
                //             // $('#edit_budget_plan').html(result.view).modal('show');
                //             $('#plan_edit_id').html(result.view).modal('show');

                //             // $('.plan_edit_modal').on('show.bs.modal', function() {
                //             //     $(this).removeAttr('aria-hidden');
                //             // });

                //         } else {
                //             swal({
                //                 title: 'edited failed',
                //                 text: result.msg,
                //                 icon: 'warning',
                //                 dangerMode: true,
                //             });
                //         }
                //     }
                // });
            });

            $('#editModal .close').on('click', function() {
                $('#statusEdit').val('0');
                $('#editModal').modal('hide');
            });

            $('#closeModal').on('click', function() {
                $('#statusEdit').val('0');
                $('#editModal').modal('hide');
            });

            $('#saveChanges').click(function() {
                swal({
                    title: `save changes`,
                    text: 'are you sure?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        $('#statusEdit').val('0');

                        let updatedData = $('#editForm')
                            .serializeArray()
                            .reduce(function(obj, item) {
                                obj[item.name] = item.value;
                                return obj;
                            }, {});

                        // Update the row data in DataTable
                        let rowIndex = budget_table.row('.selected').index();
                        let rowData = budget_table.row(rowIndex).data();

                        $.ajax({
                            method: 'put',
                            url: '/budget/plans/update-grid-row',
                            dataType: 'json',
                            contentType: 'application/json',
                            data: JSON.stringify({
                                id: rowData['budget_detail_id'],
                                business_entities_id: updatedData.editEntities,
                                business_sites_id: updatedData.editSites,
                                business_units_id: updatedData.editUnits,
                                chart_of_account_id: updatedData.editCoaId,
                                coa_sub_id: updatedData.editSubCoaId,
                                financial_year: updatedData.editFinancialYear,
                                financial_month: updatedData.editFinancialMonth,
                                quantity: updatedData.qty,
                                amount: updatedData.amount,
                                note: updatedData.note,
                                category_id: updatedData.edit_category_id,
                                // expense_id: updatedData.edit_expense_id,
                            }),
                            success: function(result) {
                                if (result.success == true) {
                                    budget_table.ajax.reload();
                                    toastr.success(result.msg);
                                    $('#editModal').modal('hide');
                                } else {
                                    toastr.error(result.msg);
                                }
                            },
                            error: function(e) {
                                console.error(e.responseText);
                            },
                        });

                        // budget_table.row(rowIndex).data(rowData).draw(false);
                        // budget_table.row(rowIndex).data(rowData).draw(false);
                        // budget_table.draw();
                    }
                });

            });

            $('#approved_all').on('click', function() {
                if (!checkAll.length) {
                    toastr.info('please select the budget plan');
                    return false;
                }

                swal({
                    title: 'Approve selected budget plan',
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        $.ajax({
                            method: 'post',
                            url: '/budget/plans/update-status',
                            dataType: 'json',
                            contentType: 'application/json',
                            data: JSON.stringify({
                                checkAll,
                                note: null,
                                type: 'approve',
                                status_id: '3',
                                budget_details: budgetDetails,
                            }),
                            success: function(result) {
                                budget_table.ajax.reload();
                            },
                            error: function(e) {
                                console.error(e.responseText);
                            },
                        });
                    }
                });
            });

            $('#rejected_all').on('click', function() {
                if (!checkAll.length) {
                    toastr.info('please select the budget plan');
                    return false;
                }

                swal({
                    title: 'Reject selected budget plan',
                    text: 'are you sure ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((result) => {
                    if (result) {
                        $.ajax({
                            method: 'post',
                            url: '/budget/plans/update-status',
                            dataType: 'json',
                            contentType: 'application/json',
                            data: JSON.stringify({
                                checkAll,
                                note: 'Reject Bulk',
                                type: 'reject',
                                status_id: '4',
                                budget_details: budgetDetails,
                            }),
                            success: function(result) {
                                budget_table.ajax.reload();
                            },
                            error: function(e) {
                                console.error(e.responseText);
                            },
                        });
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

            $('#editCoaId').select2();
        });

        let checkAll = [];
        let budgetDetails = [];
        let totalCheckboxes = 0;
        let checkedCheckboxes = 0;

        $(document).on('click', '#select-all-checkbox', function(e) {
            const table_id = $(this).data('table-id');
            const isChecked = $(this).is(':checked');
            const dataTableRecent = $('#data-table-budget-plan').DataTable();

            dataTableRecent.rows().every(function() {
                const data = this.data();
                const $row = $(this.node());
                const $checkbox = $row.find('.row-checkbox');

                if (data.status === '1') {
                    $checkbox.prop('checked', isChecked);

                    if (isChecked) {
                        if (!checkAll.length) {
                            checkAll.push(data.id);
                            budgetDetails.push(data);
                        }
                        if (!checkAll.find((id) => id === data.id)) {
                            checkAll.push(data.id);
                            budgetDetails.push(data);
                        }
                    };

                    if (!isChecked) {
                        checkAll = checkAll.filter((id) => id !== data.id);
                        budgetDetails = budgetDetails.filter((item) => item.id !== data.id);
                    }
                }
            });
        });

        //  Handle individual row checkbox click
        $(document).on('click', '.row-checkbox', function() {
            const dataTableRecent = $('#data-table-budget-plan').DataTable();
            const $row = $(this).closest('tr');
            const isChecked = $(this).is(':checked');
            // const $row = $(this.node());
            const $checkbox = $row.find('.row-checkbox');
            const data = dataTableRecent.row($row).data();

            if (data.status !== '1') {
                $checkbox.prop('checked', false);
                const budgetStatus = data.status === '3' ? 'Approved' : 'Rejected';
                toastr.info('Document is already ' + budgetStatus);
                return false;
            }

            $checkbox.prop('checked', isChecked);
            if (isChecked) {
                if (!checkAll.length) {
                    checkAll.push(data.id);
                    budgetDetails.push(data);
                }
                if (!checkAll.find((id) => id === data.id)) {
                    checkAll.push(data.id);
                    budgetDetails.push(data);
                }
            };
            if (!isChecked) {
                checkAll = checkAll.filter((id) => id !== data.id);
                budgetDetails = budgetDetails.filter((item) => item.id !== data.id);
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

        var currentYear = new Date().getFullYear();
        var currentMonth = new Date().getMonth();

        $('#editFinancialYear').datepicker({
            uiLibrary: 'bootstrap4',
            format: "yyyy", // Set the date format to show only the year
            startView: "years", // Set the starting view to years
            minViewMode: "years", // Set the minimum view to years
            autoclose: true,
            defaultViewDate: {
                year: currentYear
            }
        });

        $('#editFinancialMonth').datepicker({
            uiLibrary: 'bootstrap4',
            format: "mm", // Set the date format to show month and year
            startView: "months", // Set the starting view to months
            minViewMode: "months", // Set the minimum view to months
            autoclose: true,
            defaultViewDate: {
                year: currentYear,
                month: currentMonth,
            } // Adjust as needed
        });
    </script>
@endsection
