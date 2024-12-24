{{--accounting::partials.datatables.coa_sub.action--}}
<div class="btn-group">
<button href="#" class="btn btn-info dropdown-toggle btn-xs"
        data-toggle="dropdown"
        aria-expanded="false"><i class="fas fa-pencil-alt"></i>
	<span></span><span class="sr-only"></span>
</button>
<div class="dropdown-menu dropdown-menu-left">
	@can('accounting.chart_of_accounts.edit')
		<a href="#"
		   class="dropdown-item  edit table-button"
		   data-id = "{{$row->id}}"
				   data-button-type = "edit"
		>
			<i class="fas fa-edit"></i>
			<span>{{ trans_choice('accounting::lang.edit', 1) }}</span>
		</a>
	@endcan
	<div class="dropdown-divider"></div>
	@can('accounting.chart_of_accounts.destroy')
		<a href="#"
		   class="dropdown-item confirm delete table-button"
		   data-id = "{{$row->id}}"
		   data-button-type = "delete"
		>
			<i class="fas fa-trash"></i>
			<span>{{ trans_choice('accounting::lang.delete', 1) }}</span>
		</a>
	@endcan
</div>
</div>