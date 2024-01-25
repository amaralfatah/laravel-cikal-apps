<div class="btn-group">
	<button href="#" class="btn btn-info dropdown-toggle btn-xs"
	        data-toggle="dropdown"
	        aria-expanded="false">
		<i class="fal fa-bars"></i>
		<span></span><span class="sr-only"></span>
	</button>

	<div class="dropdown-menu dropdown-menu-left">
		<a class="btn btn-block btn-primary btn-modal"
		   data-href="{{ action([\App\Http\Controllers\FTAController::class, 'create'], ['id' => $row->id]) }}"
		   data-container=".fta_modal">
			<i class="fa fa-plus"></i>
			Set Settlements
		</a>
	</div>
</div>
