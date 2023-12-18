@if ($row->account_type == 'asset')
	<span>{{ trans_choice('accounting::general.asset', 1) }}</span>
@elseif ($row->account_type == 'expense')
	<span>{{ trans_choice('accounting::general.expense', 1) }}</span>
@elseif ($row->account_type == 'equity')
	<span>{{ trans_choice('accounting::general.equity', 1) }}</span>
@elseif ($row->account_type == 'liability')
	<span>{{ trans_choice('accounting::general.liability', 1) }}</span>
@elseif ($row->account_type == 'income')
	<span>{{ trans_choice('accounting::general.income', 1) }}</span>
@elseif ($row->account_type == 'revenue')
	<span>{{ trans_choice('Revenue', 1) }}</span>
@elseif ($row->account_type == 'cost_of_revenue')
	<span>{{ trans_choice('Cost of Revenue', 1) }}</span>
@elseif ($row->account_type == 'other_incomes')
	<span>{{ trans_choice('Other Income', 1) }}</span>
@elseif ($row->account_type == 'other_expense')
	<span>{{ trans_choice('Other Expenses', 1) }}</span>
@endif