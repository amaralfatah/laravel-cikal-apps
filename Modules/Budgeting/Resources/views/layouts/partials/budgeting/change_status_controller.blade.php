<div class="modal-dialog" role="document">
	<div class="modal-content">
		{!! Form::open(['url' => action('\Modules\Budgeting\Http\Controllers\BudgetingController@updateStatusController', [$query->id]), 'method' => 'put', 'id' => 'update_status_form_controller']) !!}
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">{{ __('Edit Status') }}</h4>
			</div>

			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<strong>
							{{ __('Description') }}:
						</strong>
						<span>
							{{$query->desc}}
						</span>
						@php
							$jid = collect($query->transactions)->pluck('journal_entry_id')->join('');
						@endphp
						{!! Form::hidden('journal_id', $query->id) !!}
					</div>
				</div>
				@include('budgeting::layouts.partials.budgeting.edit_status_form_controller')
			</div>
			<div class="modal-footer">
				{{-- @if($job_sheet->status->is_completed_status != 1)
					<button type="submit" class="btn btn-danger ladda-button update_status_button hide mark-as-complete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.add_parts_and_mark_complete' )</button>
				@endif


				<button type="submit" class="btn btn-success ladda-button update_status_button mark-as-incomplete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.save_and_add_parts' )</button> --}}
				<button type="submit" class="btn btn-primary ladda-button" data-href="">@lang( 'messages.update' )</button>
				<button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
			</div>

		{!! Form::close() !!}
	</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->