{{--accounting::partials.datatables.coa_sub.coa_name--}}
@if ($row->coa)
    <a href="{{ url('accounting/chart_of_account/' . $row->coa_id . '/show') }}">
        <span>{{ $row->coa->name }} ({{ $row->coa->accounting_code ?? '-' }})</span> <i class="fas fa-external-link-alt"></i>
    </a>
@endif
