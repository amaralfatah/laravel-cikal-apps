<a href="{{ action([Modules\Accounting\Http\Controllers\JournalEntryController::class, 'show'], ['id' => $row->transaction_number]) }}">
	<span>{{ $row->transaction_number }}</span> <i
			class="fas fa-external-link-alt"></i>
</a>