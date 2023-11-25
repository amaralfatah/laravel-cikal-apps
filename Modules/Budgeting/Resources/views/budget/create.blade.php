<!-- Add Budget Owner Modal -->
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			 {!! Form::open(['url' => action([Modules\Budgeting\Http\Controllers\BudgetingController::class, 'store']), 'method' => 'post', 'id' => 'budgeting_add_form' ]) !!}
			<div class="modal-header">
				<h5 class="modal-title">
					{{-- {{ trans('accounting::lang.settings') }} --}}
					Create Budget Owner
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>


				<div class="modal-body">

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

					<div class='col-md-12'>
						<div class="form-group">
						{!! Form::label('user_id', __('Set Budget Owner') . ':') !!}
                        {!! Form::select('user_id[]', $budgetOwner , null, ['class' => 'form-control select2 col-md-12', 'multiple', 'id' => 'user_id']); !!}
						</div>
					</div>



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

@section('javascript')
    <script type='text/javascript'>
        $(document).ready(function(){
            // Your JavaScript code goes here
            console.log("Document is ready!");
             $(document).on('change', '#business_entities_id', function() {
                 console.log('clicked business_entities')
                getSites();
            });

             $(document).on('change', '#business_sites_id', function() {
                 console.log('clicked business_sites_id')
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
                    console.log(data)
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
                               // $('div.budget_add_modal').modal('hide');
                               // $('div.location_edit_modal').modal('hide');
                                toastr.success(result.msg);
                               // business_locations.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                },
            });
    });
        });
    </script>
@endsection