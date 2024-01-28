<div class="btn-group">
	<button href="#" class="btn btn-info dropdown-toggle btn-xs"
	        data-toggle="dropdown"
	        aria-expanded="false">
		<i class="fal fa-bars"></i>
		<span></span><span class="sr-only"></span>
	</button>

	<div class="dropdown-menu dropdown-menu-left">
		<a class="btn btn-block btn-primary btn-modal"
		   data-href="{{ action([\App\Http\Controllers\AccountabilityController::class, 'create'], ['id' => $row->id]) }}"
		   data-container=".accountability_modal">
			<i class="fa fa-plus"></i>
			Set Actual
		</a>
		@if(!blank($row->attachments))
			<div class="dropdown-divider"></div>
			<a class="btn text-center btn-block btn-primary"
			   href="{{ action([\App\Http\Controllers\AccountabilityController::class, 'downloads'], ['id' => $row->id]) }}"
			   target='_blank'
			>
				<i class="fa fa-plus"></i>
				Download Report
			</a>
		@endif
	</div>
</div>
