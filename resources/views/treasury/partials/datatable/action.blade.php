<div class="btn-group">
	<button href="#" class="btn btn-info dropdown-toggle btn-xs"
	        data-toggle="dropdown"
	        aria-expanded="false">
		<i class="fal fa-bars"></i>
		<span></span><span class="sr-only"></span>
	</button>

	<div class="dropdown-menu dropdown-menu-left">
		<a class="btn btn-block btn-primary btn-modal"
		   data-href="{{ action([\App\Http\Controllers\TreasuryController::class, 'modalSetTreasury'], ['id' => $row->id, 'type' => 'treasury']) }}"
		   data-container=".treasury_add_modal">
			<i class="fa fa-plus"></i>
			Set Processing Date
		</a>
		<div class="dropdown-divider"></div>
		<a class="btn text-center btn-block btn-primary btn-modal"
		   data-href="{{ action([\App\Http\Controllers\TreasuryController::class, 'modalSetTreasury'], ['id' => $row->id, 'type' => 'due_date']) }}"
		   data-container=".treasury_add_modal">
			<i class="fa fa-plus"></i>
			Set Due Date
		</a>
		<div class="dropdown-divider"></div>
		<a class="btn text-center btn-block btn-primary btn-modal"
		   data-href="{{ action([\App\Http\Controllers\TreasuryController::class, 'modalSetTreasury'], ['id' => $row->id, 'type' => 'payment_schedule']) }}"
		   data-container=".treasury_add_modal">
			<i class="fa fa-plus"></i>
			Set Payment Schedule
		</a>
	</div>
</div>
