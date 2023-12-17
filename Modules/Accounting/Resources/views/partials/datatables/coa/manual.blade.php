@if ($row->allow_manual == 1)
<span class="label label-success btn-xs">{{ trans_choice('accounting::lang.yes', 1) }}</span>
@else
<span class="label label-danger btn-xs">{{ trans_choice('accounting::lang.no', 1) }}</span>
@endif