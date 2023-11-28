<!-- Add Budget Owner Modal -->
<div class="modal  fade budget_add_modal" tabindex="-1" role="document" aria-labelledby="gridSystemModalLabel"
     aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			 {!! Form::open(['url' => action([Modules\Budgeting\Http\Controllers\BudgetingController::class, 'store']), 'method' => 'post', 'id' => 'budgeting_add_form' ]) !!}
			<div class="modal-header">
				<h5 class="modal-title" id="budgetOwnerLabel">
					{{-- {{ trans('accounting::lang.settings') }} --}}
					Create Budget Owner - Requests
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>


				<div class="modal-body">
               {{-- <div class="form-check">
                    {!! Form::checkbox('show_all_entities', 1, false, ['class' => 'form-check-input', 'id' => 'show_all_entities']) !!}
                    {!! Form::label('show_all_entities', 'Show All Entities', ['class' => 'form-check-label']) !!}
                </div>

                <div class="form-check">
                    {!! Form::checkbox('show_all_sites', 1, false, ['class' => 'form-check-input', 'id' => 'show_all_sites']) !!}
                    {!! Form::label('show_all_sites', 'Show All Sites', ['class' => 'form-check-label']) !!}
                </div>

                <div class="form-check">
                    {!! Form::checkbox('show_all_units', 1, false, ['class' => 'form-check-input', 'id' => 'show_all_units']) !!}
                    {!! Form::label('show_all_units', 'Show All Units', ['class' => 'form-check-label']) !!}
                </div>
--}}
					<div class="form-group">
						<div>
							{!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
							{!! Form::select('business_entities_id', $businessEntities, null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('business.business_entities')]); !!}
						</div>
					</div>

					<div class="form-group">
						<div>
							{!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}
							{!! Form::select('business_sites_id', $businessSites, null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('business.business_locations')]); !!}
						</div>
					</div>

					<div class="form-group">
						{!! Form::label('business_units_id', __('business.business_units') . ':') !!}
						<div>
							{!! Form::select('business_units_id', $businessUnits, null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('business.business_units')]); !!}
						</div>
					</div>
					@if( auth()->user()->can('budgeting.approval_as_controller') )
						<div class="form-group">
						{!! Form::label('creator', __('Set Budget Creator') . ':') !!}
                        {!! Form::select('creator[]', $budgetOwner , null, ['class' => 'form-control col-md-12 select2', 'style' => 'width: 100%;', 'multiple', 'id' => 'user_id']); !!}
					</div>

					<div class="form-group">
						{!! Form::label('owner', __('Set Budget Owner') . ':') !!}
                        {!! Form::select('recipient_owner[]', $budgetOwner , null, ['class' => 'form-control col-md-12 select2', 'style' => 'width: 100%;', 'multiple', 'id' => 'user_id']); !!}
					</div>

					<div class="form-group">
						{!! Form::label('controller', __('Set Budget Controller') . ':') !!}
                        {!! Form::select('controller[]', $budgetOwner , null, ['class' => 'form-control col-md-12 select2', 'style' => 'width: 100%;', 'multiple', 'id' => 'user_id']); !!}
					</div>

					@endif

					<div class="form-group">
						{!! Form::label('budget_type', __('Budget Type') . ':') !!}
						<div>
							{!! Form::select('budget_type', [
                            'vendor_payment' => 'Vendor Payment',
                            'advance' => 'Advance',
                            'reimbursement' => 'Reimbursement',
                            'runds_receipt' => 'Funds Receipt',
                            'lpj' => 'LPJ',
                            ],
                            null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('Budget type')]); !!}
						</div>
					</div>

					<div class="form-group">
						{!! Form::label('invoice_type', __('Invoice Type') . ':') !!}
						<div>
							{!! Form::select('invoice_type', [
                            'all' => 'All',
                            'split' => 'Split Bill',
                            ],
                            null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('Invoice Type')]); !!}
						</div>
					</div>

					<div class="form-group">
						{!! Form::label('amount', __('Amount') . ':') !!}
						<div>
							{!! Form::number('amount', '', ['class' => 'form-control', 'style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
						</div>
					</div>

					<div class="form-group">
						{!! Form::label('coa', __('Charts Of Accounts') . ':') !!}
						<div>
							{!! Form::select('coa', $coa,
                            null, ['class' => 'form-control select2', 'style' => 'width: 100%;', 'placeholder' => __('Charts Of Accounts')]); !!}
						</div>
					</div>

					<div class="form-group">
						{!! Form::label('desc', __('Description') . ':') !!}
						<div>
							{!! Form::textarea('desc', '', ['class' => 'form-control', 'style' => 'width: 100%;', 'placeholder' => __('Description')]); !!}
						</div>
					</div>


				</div>
               

				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Create</button>
				</div>
			  {!! Form::close() !!}

		</div>
	</div>
</div>

@section('css')
    <style>
	    .select2-selection--multiple{
    overflow: hidden !important;
    height: auto !important;
}

    </style>
@endsection

@section('javascript')
    <script type='text/javascript'>
        $(document).ready(function(){
            @if(auth()->user()->can('budgeting.change_status'))
                $(document).on('click', '.edit_budget_status', function () {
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

            @if(auth()->user()->can('budgeting.approval_as_creator'))
                $(document).on('click', '.edit_budget_status_creator', function () {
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

            @if(auth()->user()->can('budgeting.approval_as_owner'))
                $(document).on('click', '.edit_budget_status_owner', function () {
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

            @if(auth()->user()->can('budgeting.approval_as_controller'))
                $(document).on('click', '.edit_budget_status_controller', function () {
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

	          $(document).on('submit', 'form#update_status_form, form#update_status_form_creator, form#update_status_form_owner,form#update_status_form_controller ', function(e){
                e.preventDefault();
                var data = $(this).serialize();
                 var ladda = Ladda.create(document.querySelector('.ladda-button'));
                ladda.start();
                $.ajax({
                    method: $(this).attr("method"),
                    url: $(this).attr("action"),
                    dataType: "json",
                    data: data,
                    success: function(result){
                        ladda.stop();
                        if(result.success == true){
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
             $(document).on('change', '#business_entities_id', function() {
                // console.log('clicked business_entities')
                getSites();
            });

             $(document).on('change', '#business_sites_id', function() {
               //  console.log('clicked business_sites_id')
                getUnits();
            });

             function getSites() {
                var data = {
                    entities_id : $("#business_entities_id").val()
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

            function getUnits() {
                var data = {
                    sites_id : $("#business_sites_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#business_units_id').html(result);
                    }
                });
            }
	        budget_table = $('#data-table-recent').DataTable({
	        processing: true,
	        serverSide: true,
	        ajax: {
	            url: '/budget/owner',
	            data: function(d) {
	            },
	        },
	        columns: [
	            { data: 'action', name: 'action' },
	            { data: 'date', name: 'date' },
	            { data: 'added_by', name: 'added_by' },
	            { data: 'approval_creator', name: 'approval_creator' },
	            { data: 'approval_owner', name: 'approval_owner' },
	            { data: 'approval_controller', name: 'approval_controller' },
	            { data: 'entities_name', name: 'entities_name' },
	            { data: 'sites_name', name: 'sites_name' },
	            { data: 'units_name', name: 'units_name' },
	            { data: 'desc', name: 'budget_requests.desc' },
	            { data: 'budget_type', name: 'budget_requests.budget_type'},
	            { data: 'coa_name', name: 'budget_requests.coa' },
	            { data: 'invoice_type', name: 'budget_requests.invoice_type' },
	            { data: 'amount', name: 'budget_requests.amount' },
	            { data: 'status', name: 'budget_requests.status' },
	        ],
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
                   // console.log(data)
                    $.ajax({
                        method: 'POST',
                        url: $(form).attr('action'),
                       dataType: 'json',
                        data: data,
                        beforeSend: function(xhr) {
                            __disable_submit_button($(form).find('button[type="submit"]'));
                        },
                        success: function(result) {
                            if (result.success == true) {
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
    </script>
@endsection