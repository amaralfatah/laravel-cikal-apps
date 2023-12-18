<div class="btn-group">
<button href="#" class="btn btn-info dropdown-toggle btn-xs"
    data-toggle="dropdown"
    aria-expanded="false">{{ trans_choice('accounting::lang.action', 1) }}
<span class="caret"></span><span class="sr-only"></span>
</button>
<div class="dropdown-menu dropdown-menu-left">
<a href="{{ url('accounting/journal_entry/' . $row->transaction_number . '/show') }}"
   class="dropdown-item">
	<i class="fas fa-eye"></i>
	<span>{{ trans_choice('accounting::lang.detail', 2) }}</span>
</a>
</div>
</div>