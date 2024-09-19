<div class="btn-group">
    <button href="#" class="btn btn-info dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false"><i
            class="fas fa-navicon"></i>
        <span></span><span class="sr-only"></span>
    </button>
    <div class="dropdown-menu dropdown-menu-left">
        <a href="{{ url('accounting/chart_of_account/' . $row->id . '/show') }}" class="dropdown-item">
            <i class="fas fa-eye"></i>
            <span>{{ trans_choice('accounting::lang.detail', 2) }}</span>
        </a>
        @can('accounting.chart_of_accounts.edit')
            <a href="{{ url('accounting/chart_of_account/' . $row->id . '/edit') }}" class="dropdown-item">
                <i class="fas fa-edit"></i>
                <span>{{ trans_choice('accounting::lang.edit', 1) }}</span>
            </a>
            <a href="{{ url('accounting/sub-coa/show-all/' . $row->id) }}" class="dropdown-item">
                <i class="fas fa-plus"></i>
                <span>{{ 'Add sub coa' }}</span>
            </a>
        @endcan
        <div class="dropdown-divider"></div>
        @can('accounting.chart_of_accounts.destroy')
            <a data-href="{{ url('accounting/chart_of_account/destroy/' . $row->id) }}" class="dropdown-item confirm destroy">
                <i class="fas fa-trash"></i>
                <span>{{ trans_choice('accounting::lang.delete', 1) }}</span>
            </a>
        @endcan
    </div>
</div>
